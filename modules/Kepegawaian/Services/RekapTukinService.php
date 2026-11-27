<?php

namespace Modules\Kepegawaian\Services;

use CodeIgniter\Database\BaseConnection;
use Modules\Kepegawaian\Models\{
    RekapKehadiranBulananModel,
    RekapTukinBulananModel,
    PegawaiTunjanganModel,
    PegawaiTunjanganRiwayatModel,
    PeriodePenggajianModel
};

/**
 * Service Rekap Tunjangan Kinerja (TUKIN)
 *
 * Mengacu pada Keputusan Sekretaris Jenderal Komisi Pemilihan Umum
 * Nomor 1090 Tahun 2025 tentang Perubahan atas Keputusan Sekjen KPU
 * Nomor 326 Tahun 2022 tentang Petunjuk Teknis Pelaksanaan Pemberian Tunjangan Kinerja.
 *
 * - Komposisi: 50% TKH (Tunjangan Kehadiran) + 50% TPK (Tunjangan Prestasi Kerja).
 * - TPK dihitung berdasarkan persentase akumulasi pengisian laporan kinerja harian secara elektronik:
 *     100%: potongan 0%
 *     51% - 70%: dipotong 5%
 *     11% - 50%: dipotong 7,5%
 *     4% - 10%: dipotong 10%
 *     0% / tidak mengisi: tidak diberikan TPK (dipotong 100%).
 * - Pengurangan Kehadiran (TKH):
 *     Alpa/Mangkir: 5% per hari
 *     TL (tanpa ganti waktu): 2,5% per hari
 *     PSW: 2,5% per hari
 *     TL + PSW pada hari yang sama: 5% per hari
 *     Lupa/lalai absen datang atau pulang: 2,5% per hari
 * - Tukin Harian Prorata: 5% / hari kerja dari Tukin sesuai Kelas Jabatan.
 * - Penyesuaian Pelaksana Tugas (Plt) & Tugas Belajar.
 * - Penanganan Cuti Besar (potong 5%/hari atau 0 jika sebulan penuh) & CLTN (0 rupiah).
 */
class RekapTukinService
{
    protected BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Hitung persentase potongan Tunjangan Prestasi Kerja (TPK)
     * berdasarkan Juknis Bab II Huruf B.4.e.3
     */
    public static function hitungPersenPotonganPrestasi(?float $persenLaporan, ?int $laporanCount = null): float
    {
        // b) Pegawai yang tidak mengisi laporan kinerja dalam 1 bulan tidak diberikan TPK
        if ($persenLaporan === null || $persenLaporan <= 0.0) {
            return 100.0;
        }

        if ($laporanCount !== null && $laporanCount === 0) {
            return 100.0;
        }

        // 71% - 100%: 0% potongan
        if ($persenLaporan >= 71.0) {
            return 0.0;
        }

        // (1) 51% - 70% -> dipotong 5%
        if ($persenLaporan >= 51.0) {
            return 5.0;
        }

        // (2) 11% - 50% -> dipotong 7,5%
        if ($persenLaporan >= 11.0) {
            return 7.5;
        }

        // (3) 4% - 10% -> dipotong 10%
        if ($persenLaporan >= 4.0) {
            return 10.0;
        }

        // < 4% (jika ada laporan terisi minimal 1)
        return 10.0;
    }

    /**
     * Hitung penyesuaian Pokok Tukin untuk Plt (Pelaksana Tugas)
     * Juknis Bab II Huruf B.1.d - f
     */
    public static function hitungPokokTukinPlt(int $pokokDefinitif, int $kelasDefinitif, string $pltTipe, ?int $pltKelas): array
    {
        if ($pltTipe === 'none' || empty($pltKelas)) {
            return [$pokokDefinitif, null];
        }

        $tukinDirangkap = PegawaiTunjanganModel::KELAS_JABATAN_MAP[$pltKelas] ?? $pokokDefinitif;

        if ($pltTipe === 'diatas') {
            // Menerima Tukin pada jabatan yang dirangkapnya, definitif tidak diterima
            $pokokBaru = $tukinDirangkap;
            $catatan = sprintf('Plt Kls %d (di atas definitif Kls %d)', $pltKelas, $kelasDefinitif);
        } elseif ($pltTipe === 'setingkat') {
            // Tambahan 20% dari Tukin jabatan yang dirangkap
            $tambahan = (int) round($tukinDirangkap * 0.20);
            $pokokBaru = $pokokDefinitif + $tambahan;
            $catatan = sprintf('Definitif Kls %d + Plt Setingkat Kls %d (+20%%: Rp %s)', $kelasDefinitif, $pltKelas, number_format($tambahan, 0, ',', '.'));
        } elseif ($pltTipe === 'dibawah') {
            // Tambahan 20% dari Tukin jabatan yang dirangkap
            $tambahan = (int) round($tukinDirangkap * 0.20);
            $pokokBaru = $pokokDefinitif + $tambahan;
            $catatan = sprintf('Definitif Kls %d + Plt di bawah Kls %d (+20%%: Rp %s)', $kelasDefinitif, $pltKelas, number_format($tambahan, 0, ',', '.'));
        } else {
            $pokokBaru = $pokokDefinitif;
            $catatan = null;
        }

        return [$pokokBaru, $catatan];
    }

    /**
     * Hitung penyesuaian Pokok Tukin untuk Tugas Belajar
     * Juknis Bab II Huruf B.4.e.1.d
     */
    public static function hitungPokokTukinTugasBelajar(int $pokokTukin, string $statusTubel): array
    {
        if ($statusTubel === 'sepenuh_waktu') {
            // Ditetapkan sebesar 80% dari total TK
            $pokokTubel = (int) round($pokokTukin * 0.80);
            $catatan = 'Tugas Belajar Sepenuh Waktu (80% Tukin)';
            return [$pokokTubel, $catatan];
        }

        if ($statusTubel === 'perpanjangan') {
            // Diberikan sebesar 50% dari total TK
            $pokokTubel = (int) round($pokokTukin * 0.50);
            $catatan = 'Perpanjangan Tugas Belajar (50% Tukin)';
            return [$pokokTubel, $catatan];
        }

        return [$pokokTukin, null];
    }

    /**
     * Analisis Cuti Khusus (Cuti Besar & Cuti di Luar Tanggungan Negara)
     */
    protected function analisisCutiKhusus(int $pegawaiId, string $startDate, string $endDate, int $pokokTukin): array
    {
        $result = [
            'is_cltn' => false,
            'is_cuti_besar_full' => false,
            'hari_cuti_besar' => 0,
            'potongan_cuti_besar' => 0,
            'catatan' => null,
        ];

        $cutiList = $this->db
            ->table('riwayat_cuti rc')
            ->select('rc.*, cj.nama AS nama_jenis_cuti')
            ->join('cuti_jenis cj', 'cj.id = rc.jenis_cuti_id', 'left')
            ->where('rc.pegawai_id', $pegawaiId)
            ->where('rc.status', 'disetujui')
            ->groupStart()
                ->where('rc.tanggal_mulai <=', $endDate)
                ->where('rc.tanggal_selesai >=', $startDate)
            ->groupEnd()
            ->get()
            ->getResultArray();

        if (empty($cutiList)) {
            return $result;
        }

        $totalHariKerja = $this->hitungHariKerjaRentang($startDate, $endDate);

        foreach ($cutiList as $cuti) {
            $namaJenis = strtolower(trim($cuti['nama_jenis_cuti'] ?? ''));

            // 1. Cuti di Luar Tanggungan Negara (Bab II A.2.d) -> Tukin tidak diberikan
            if (str_contains($namaJenis, 'luar tanggungan')) {
                $result['is_cltn'] = true;
                $result['catatan'] = 'Tidak berhak TUKIN (Cuti di Luar Tanggungan Negara)';
                return $result;
            }

            // 2. Cuti Besar (Bab II A.2.d & Tabel 3 No 5)
            if (str_contains($namaJenis, 'besar')) {
                $tStart = max($startDate, $cuti['tanggal_mulai']);
                $tEnd   = min($endDate, $cuti['tanggal_selesai']);
                $hkCutiBesar = $this->hitungHariKerjaRentang($tStart, $tEnd);
                $result['hari_cuti_besar'] += $hkCutiBesar;
            }
        }

        if ($result['hari_cuti_besar'] >= $totalHariKerja && $totalHariKerja > 0) {
            $result['is_cuti_besar_full'] = true;
            $result['catatan'] = 'Tidak berhak TUKIN (Cuti Besar satu bulan penuh)';
            return $result;
        }

        if ($result['hari_cuti_besar'] > 0) {
            // Potongan 5% per hari kerja dari total Tukin Pokok (Tabel 3 No 5)
            $pot = (int) round($pokokTukin * 0.05 * $result['hari_cuti_besar']);
            $result['potongan_cuti_besar'] = $pot;
            $result['catatan'] = sprintf('Potongan Cuti Besar %d hari (5%%/hr: Rp %s)', $result['hari_cuti_besar'], number_format($pot, 0, ',', '.'));
        }

        return $result;
    }

    /**
     * Hitung jumlah laporan harian terisi pada rentang tanggal
     */
    protected function hitungLaporanHarianTerisi(int $pegawaiId, string $startDate, string $endDate): int
    {
        $row = $this->db
            ->table('laporan_harian')
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->select('COUNT(DISTINCT tanggal) AS jml')
            ->get()
            ->getRow();

        return (int) ($row->jml ?? 0);
    }

    /**
     * Generate rekap TUKIN
     */
    public function generate(int $periodeId, ?int $pegawaiId = null): void
    {
        $periode = (new PeriodePenggajianModel())->find($periodeId);

        if (!$periode) {
            throw new \RuntimeException('Periode penggajian tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            throw new \RuntimeException('Periode sudah dikunci');
        }

        $rekapKehadiranModel = new RekapKehadiranBulananModel();
        $rekapTukinModel     = new RekapTukinBulananModel();
        $tunjanganModel      = new PegawaiTunjanganModel();
        $riwayatModel        = new PegawaiTunjanganRiwayatModel();

        // =========================
        // RESET DATA LAMA
        // =========================
        if ($pegawaiId === null) {
            $rekapTukinModel
                ->where('periode_id', $periodeId)
                ->delete();
        }

        // =========================
        // AMBIL SNAPSHOT KEHADIRAN
        // =========================
        $builder = $rekapKehadiranModel
            ->select('rekap_kehadiran_bulanan.*')
            ->join('pegawai', 'pegawai.id = rekap_kehadiran_bulanan.pegawai_id')
            ->where('rekap_kehadiran_bulanan.periode_id', $periodeId);

        if ($pegawaiId) {
            $builder->where('rekap_kehadiran_bulanan.pegawai_id', $pegawaiId);
        }

        $rekapList = $builder->findAll();

        foreach ($rekapList as $rekap) {
            $pId = (int) $rekap['pegawai_id'];

            // Cek riwayat tunjangan yang bersinggungan dengan periode penggajian
            $riwayatList = $riwayatModel->getRiwayatPeriode(
                $pId,
                $periode['tanggal_mulai'],
                $periode['tanggal_selesai']
            );

            // Fallback jika belum tercatat di tabel riwayat: gunakan master single
            if (empty($riwayatList)) {
                $tunjangan = $tunjanganModel
                    ->where('pegawai_id', $pId)
                    ->first();

                if (!$tunjangan) {
                    log_message(
                        'warning',
                        '[GENERATE TUKIN] Skip pegawai_id={id} karena master tunjangan tidak ditemukan',
                        ['id' => $pId]
                    );
                    continue;
                }

                $this->hitungDanSimpanSingle(
                    $rekap,
                    $tunjangan,
                    $periode,
                    $rekapTukinModel
                );
                continue;
            }

            // Cek apakah riwayat berstatus prorata (multi-tarif atau mulai/berakhir di tengah periode)
            $isProrata = count($riwayatList) > 1;
            if (!$isProrata) {
                $r0 = $riwayatList[0];
                if ($r0['tmt_mulai'] > $periode['tanggal_mulai'] || (!empty($r0['tmt_selesai']) && $r0['tmt_selesai'] < $periode['tanggal_selesai'])) {
                    $isProrata = true;
                }
            }

            if (!$isProrata) {
                $this->hitungDanSimpanSingle(
                    $rekap,
                    $riwayatList[0],
                    $periode,
                    $rekapTukinModel
                );
            } else {
                $this->hitungDanSimpanProrata(
                    $rekap,
                    $riwayatList,
                    $periode,
                    $rekapTukinModel
                );
            }
        }
    }

    /**
     * Hitung & simpan tukin tunggal (satu bulan penuh tanpa mutasi tengah bulan)
     */
    protected function hitungDanSimpanSingle(
        array $rekap,
        array $tunjangan,
        array $periode,
        RekapTukinBulananModel $model
    ): void {
        $pId = (int) $rekap['pegawai_id'];
        $catatanList = [];

        $tukinPokok = (int) $tunjangan['pokok_tukin'];

        // 1. Penyesuaian Plt (Pelaksana Tugas)
        [$tukinPokok, $catPlt] = self::hitungPokokTukinPlt(
            $tukinPokok,
            (int) $tunjangan['kelas_jabatan'],
            (string) ($tunjangan['plt_tipe'] ?? 'none'),
            isset($tunjangan['plt_kelas_jabatan']) ? (int) $tunjangan['plt_kelas_jabatan'] : null
        );
        if ($catPlt) {
            $catatanList[] = $catPlt;
        }

        // 2. Penyesuaian Tugas Belajar
        [$tukinPokok, $catTubel] = self::hitungPokokTukinTugasBelajar(
            $tukinPokok,
            (string) ($tunjangan['status_tugas_belajar'] ?? 'none')
        );
        if ($catTubel) {
            $catatanList[] = $catTubel;
        }

        // 3. Analisis Cuti Khusus (CLTN & Cuti Besar)
        $cutiKhusus = $this->analisisCutiKhusus(
            $pId,
            $periode['tanggal_mulai'],
            $periode['tanggal_selesai'],
            $tukinPokok
        );

        if ($cutiKhusus['catatan']) {
            $catatanList[] = $cutiKhusus['catatan'];
        }

        // =========================
        // KOMPOSISI 50 : 50
        // =========================
        $tukinKehadiran = (int) round($tukinPokok * 0.5);
        $tukinPrestasi  = $tukinPokok - $tukinKehadiran;

        // Jika CLTN atau Cuti Besar sebulan penuh -> tidak diberikan TUKIN
        if ($cutiKhusus['is_cltn'] || $cutiKhusus['is_cuti_besar_full']) {
            $model->insert([
                'pegawai_id'         => $pId,
                'periode_id'         => $periode['id'],
                'kelas_jabatan'      => $tunjangan['kelas_jabatan'],
                'tukin_pokok'        => $tukinPokok,
                'tukin_kehadiran'    => $tukinKehadiran,
                'tukin_prestasi'     => $tukinPrestasi,
                'potongan_kehadiran' => $tukinKehadiran,
                'potongan_prestasi'  => $tukinPrestasi,
                'potongan_lain'      => 0,
                'rapel'              => 0,
                'tukin_diterima'     => 0,
                'status_snapshot'    => 'draft',
                'catatan'            => implode('; ', $catatanList) ?: null,
            ]);
            return;
        }

        // =========================
        // POTONGAN PRESTASI KERJA (TPK)
        // Sesuai Juknis Bab II Huruf B.4.e.3
        // =========================
        $hariKerja = max(1, (int) $rekap['hari_kerja']);
        $cutiHari  = (int) ($rekap['cuti'] ?? 0);
        $targetHariLaporan = max(1, $hariKerja - $cutiHari);

        $laporanTerisi = $this->hitungLaporanHarianTerisi(
            $pId,
            $periode['tanggal_mulai'],
            $periode['tanggal_selesai']
        );

        $persenLaporan = round(($laporanTerisi / $targetHariLaporan) * 100, 1);
        $persenPotonganPrestasi = self::hitungPersenPotonganPrestasi($persenLaporan, $laporanTerisi);

        $potonganPrestasi = (int) round(
            $tukinPrestasi * ($persenPotonganPrestasi / 100)
        );

        // =========================
        // POTONGAN KEHADIRAN (TKH)
        // Sesuai Juknis Bab II Huruf B.4.e.2
        // =========================
        $bobotKehadiran =
            ((int) ($rekap['alpa'] ?? 0) * 5) +
            (($rekap['hari_tl'] ?? 0) * 2.5) +
            (($rekap['hari_psw'] ?? 0) * 2.5) +
            (($rekap['hari_tl_psw'] ?? 0) * 5) +
            (($rekap['hari_absen_tidak_lengkap'] ?? 0) * 2.5);

        $bobotKehadiran = min(100, $bobotKehadiran);

        $potonganKehadiran = (int) round(
            $tukinKehadiran * ($bobotKehadiran / 100)
        );

        // Potongan Cuti Besar sebagian hari (jika ada)
        $potonganCutiBesar = (int) ($cutiKhusus['potongan_cuti_besar'] ?? 0);

        // =========================
        // TOTAL DITERIMA
        // =========================
        $diterimaKehadiran = max(0, $tukinKehadiran - $potonganKehadiran);
        $diterimaPrestasi  = max(0, $tukinPrestasi  - $potonganPrestasi);

        $tukinDiterima = max(0, ($diterimaKehadiran + $diterimaPrestasi) - $potonganCutiBesar);

        // =========================
        // SIMPAN SNAPSHOT
        // =========================
        $model->insert([
            'pegawai_id'         => $pId,
            'periode_id'         => $periode['id'],
            'kelas_jabatan'      => $tunjangan['kelas_jabatan'],
            'tukin_pokok'        => $tukinPokok,
            'tukin_kehadiran'    => $tukinKehadiran,
            'tukin_prestasi'     => $tukinPrestasi,
            'potongan_kehadiran' => $potonganKehadiran,
            'potongan_prestasi'  => $potonganPrestasi,
            'potongan_lain'      => $potonganCutiBesar,
            'rapel'              => 0,
            'tukin_diterima'     => $tukinDiterima,
            'status_snapshot'    => 'draft',
            'catatan'            => implode('; ', $catatanList) ?: null,
        ]);
    }

    /**
     * Hitung & simpan tukin prorata / harian (multi-TMT atau perubahan status di tengah periode)
     * Mengacu pada Juknis Bab II Huruf B.4.d.2:
     * Besaran penghitungan Tunjangan Kinerja harian adalah flat 5%/hari kerja dari Tukin Kelas Jabatan.
     */
    protected function hitungDanSimpanProrata(
        array $rekap,
        array $riwayatList,
        array $periode,
        RekapTukinBulananModel $model
    ): void {
        $pId            = (int) $rekap['pegawai_id'];
        $periodeMulai   = $periode['tanggal_mulai'];
        $periodeSelesai = $periode['tanggal_selesai'];
        $n              = count($riwayatList);

        // Parse detail tanggal pelanggaran kehadiran
        $alpaDates               = json_decode($rekap['detail_alpa'] ?? '[]', true) ?: [];
        $tlDates                 = json_decode($rekap['detail_tl'] ?? '[]', true) ?: [];
        $pswDates                = json_decode($rekap['detail_psw'] ?? '[]', true) ?: [];
        $tlPswDates              = json_decode($rekap['detail_tl_psw'] ?? '[]', true) ?: [];
        $absenTidakLengkapDates  = json_decode($rekap['detail_absen_tidak_lengkap'] ?? '[]', true) ?: [];

        // 1. Pecah periode menjadi segmen-segmen non-overlapping sesuai TMT
        $segments = [];
        for ($i = 0; $i < $n; $i++) {
            $r = $riwayatList[$i];

            if ($i === 0) {
                $segStart = max($periodeMulai, $r['tmt_mulai']);
            } else {
                $segStart = max($periodeMulai, $r['tmt_mulai']);
            }

            if ($i < $n - 1) {
                $nextR  = $riwayatList[$i + 1];
                $segEnd = date('Y-m-d', strtotime($nextR['tmt_mulai'] . ' -1 day'));
                $segEnd = min($periodeSelesai, $segEnd);
                if (!empty($r['tmt_selesai'])) {
                    $segEnd = min($segEnd, $r['tmt_selesai']);
                }
            } else {
                $segEnd = min($periodeSelesai, $r['tmt_selesai'] ?? $periodeSelesai);
            }

            if ($segStart > $segEnd) {
                continue;
            }

            $hariKerjaSegmen = $this->hitungHariKerjaRentang($segStart, $segEnd);

            $segments[] = [
                'start'      => $segStart,
                'end'        => $segEnd,
                'hari_kerja' => $hariKerjaSegmen,
                'riwayat'    => $r,
            ];
        }

        $totalTukinPokok        = 0;
        $totalTukinKehadiran    = 0;
        $totalTukinPrestasi     = 0;
        $totalPotonganKehadiran = 0;
        $totalPotonganPrestasi  = 0;
        $catatanProrata         = [];

        $totalHariKerjaPeriode = max(1, $this->hitungHariKerjaRentang($periodeMulai, $periodeSelesai));
        $totalHariKerjaSegmen  = array_sum(array_column($segments, 'hari_kerja'));
        $isFullPeriodCovered   = $totalHariKerjaSegmen >= $totalHariKerjaPeriode;
        $sisaProporsi          = 1.0;

        // 2. Hitung tukin & potongan untuk setiap segmen
        foreach ($segments as $seg) {
            $hk = $seg['hari_kerja'];
            $r  = $seg['riwayat'];

            if ($hk <= 0) {
                continue;
            }

            // Penyesuaian Plt pada segmen ini
            $pokokBase = (int) $r['pokok_tukin'];
            [$pokokBase, $catPltSeg] = self::hitungPokokTukinPlt(
                $pokokBase,
                (int) $r['kelas_jabatan'],
                (string) ($r['plt_tipe'] ?? 'none'),
                isset($r['plt_kelas_jabatan']) ? (int) $r['plt_kelas_jabatan'] : null
            );

            // Penyesuaian Tugas Belajar pada segmen ini
            [$pokokBase, $catTubelSeg] = self::hitungPokokTukinTugasBelajar(
                $pokokBase,
                (string) ($r['status_tugas_belajar'] ?? 'none')
            );

            // Proporsi segmen:
            // Jika penuh 1 periode tercover, bagi proporsional hari kerja agar total tepat 100%.
            // Jika tidak penuh 1 periode, gunakan tarif harian 5%/hari kerja (maks sisa proporsi <= 100%).
            if ($isFullPeriodCovered) {
                $proporsiSegmen = $hk / $totalHariKerjaPeriode;
            } else {
                $proporsiSegmen = min($sisaProporsi, $hk * 0.05);
            }
            $sisaProporsi    = max(0.0, $sisaProporsi - $proporsiSegmen);
            $pokokSegmen     = (int) round($pokokBase * $proporsiSegmen);
            $kehadiranSegmen = (int) round($pokokSegmen * 0.5);
            $prestasiSegmen  = $pokokSegmen - $kehadiranSegmen;

            // Alokasikan pelanggaran absensi ke segmen ini
            $alpaSegmen              = $this->countDatesInRange($alpaDates, $seg['start'], $seg['end']);
            $tlSegmen                = $this->countDatesInRange($tlDates, $seg['start'], $seg['end']);
            $pswSegmen               = $this->countDatesInRange($pswDates, $seg['start'], $seg['end']);
            $tlPswSegmen             = $this->countDatesInRange($tlPswDates, $seg['start'], $seg['end']);
            $absenTidakLengkapSegmen = $this->countDatesInRange($absenTidakLengkapDates, $seg['start'], $seg['end']);

            // Potongan Prestasi Segmen berdasarkan laporan harian pada segmen ini (Juknis B.4.e.3)
            $laporanSegmen = $this->hitungLaporanHarianTerisi($pId, $seg['start'], $seg['end']);
            $persenSegmen  = round(($laporanSegmen / max(1, $hk)) * 100, 1);
            $persenPotonganPrestasiSeg = self::hitungPersenPotonganPrestasi($persenSegmen, $laporanSegmen);
            $potPrestasiSegmen = (int) round($prestasiSegmen * ($persenPotonganPrestasiSeg / 100));

            // Potongan Kehadiran Segmen (Juknis B.4.e.2)
            $bobotSegmen =
                ($alpaSegmen * 5) +
                ($tlSegmen * 2.5) +
                ($pswSegmen * 2.5) +
                ($tlPswSegmen * 5) +
                ($absenTidakLengkapSegmen * 2.5);
            $bobotSegmen = min(100, $bobotSegmen);

            $potKehadiranSegmen = (int) round($kehadiranSegmen * ($bobotSegmen / 100));

            $totalTukinPokok        += $pokokSegmen;
            $totalTukinKehadiran    += $kehadiranSegmen;
            $totalTukinPrestasi     += $prestasiSegmen;
            $totalPotonganKehadiran += $potKehadiranSegmen;
            $totalPotonganPrestasi  += $potPrestasiSegmen;

            $persenLabel = $isFullPeriodCovered
                ? sprintf('%.1f%%', $proporsiSegmen * 100)
                : '5%/hr';
            $catatanItem = sprintf(
                '%d hr (%s) Kls %s (Rp %s)',
                $hk,
                $persenLabel,
                $r['kelas_jabatan'],
                number_format($pokokSegmen, 0, ',', '.')
            );
            if ($catPltSeg) {
                $catatanItem .= " [{$catPltSeg}]";
            }
            if ($catTubelSeg) {
                $catatanItem .= " [{$catTubelSeg}]";
            }
            $catatanProrata[] = $catatanItem;
        }

        // Cek cuti khusus periode
        $cutiKhusus = $this->analisisCutiKhusus(
            $pId,
            $periodeMulai,
            $periodeSelesai,
            $totalTukinPokok
        );

        $potonganCutiBesar = (int) ($cutiKhusus['potongan_cuti_besar'] ?? 0);
        if ($cutiKhusus['catatan']) {
            $catatanProrata[] = $cutiKhusus['catatan'];
        }

        // 3. Akumulasi Total
        if ($cutiKhusus['is_cltn'] || $cutiKhusus['is_cuti_besar_full']) {
            $diterimaKehadiran = 0;
            $diterimaPrestasi  = 0;
            $tukinDiterima     = 0;
        } else {
            $diterimaKehadiran = max(0, $totalTukinKehadiran - $totalPotonganKehadiran);
            $diterimaPrestasi  = max(0, $totalTukinPrestasi  - $totalPotonganPrestasi);
            $tukinDiterima     = max(0, ($diterimaKehadiran + $diterimaPrestasi) - $potonganCutiBesar);
        }

        $latestRiwayat = end($riwayatList);
        $catatanText   = 'Prorata: ' . implode(' + ', $catatanProrata);

        $model->insert([
            'pegawai_id'         => $pId,
            'periode_id'         => $periode['id'],
            'kelas_jabatan'      => $latestRiwayat['kelas_jabatan'],
            'tukin_pokok'        => $totalTukinPokok,
            'tukin_kehadiran'    => $totalTukinKehadiran,
            'tukin_prestasi'     => $totalTukinPrestasi,
            'potongan_kehadiran' => $totalPotonganKehadiran,
            'potongan_prestasi'  => $totalPotonganPrestasi,
            'potongan_lain'      => $potonganCutiBesar,
            'rapel'              => 0,
            'tukin_diterima'     => $tukinDiterima,
            'status_snapshot'    => 'draft',
            'catatan'            => $catatanText,
        ]);
    }

    /**
     * Hitung jumlah hari kerja dalam rentang tanggal tertentu (eksklusif Sabtu/Minggu & Hari Libur)
     */
    protected function hitungHariKerjaRentang(string $startDate, string $endDate): int
    {
        $current = strtotime($startDate);
        $end     = strtotime($endDate);

        if ($current > $end) {
            return 0;
        }

        $count = 0;
        while ($current <= $end) {
            $tanggal   = date('Y-m-d', $current);
            $dayOfWeek = (int) date('N', $current);

            // 6 = Sabtu, 7 = Minggu
            if ($dayOfWeek < 6 && !$this->isHariLibur($tanggal)) {
                $count++;
            }

            $current = strtotime('+1 day', $current);
        }

        return $count;
    }

    /**
     * Periksa apakah tanggal tertentu merupakan hari libur nasional
     */
    protected function isHariLibur(string $tanggal): bool
    {
        return (bool) $this->db
            ->table('hari_libur')
            ->where('tanggal', $tanggal)
            ->countAllResults();
    }

    /**
     * Hitung berapa tanggal dalam array yang masuk dalam rentang [start, end]
     */
    protected function countDatesInRange(array $dates, string $start, string $end): int
    {
        $count = 0;
        foreach ($dates as $date) {
            if ($date >= $start && $date <= $end) {
                $count++;
            }
        }
        return $count;
    }
}
