<?php

namespace Modules\Kepegawaian\Services;

use CodeIgniter\Database\BaseConnection;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\PeriodePenggajianModel;
use Modules\Kepegawaian\Models\RekapKehadiranBulananModel;
use Modules\Absensi\Models\ShiftModel;

/**
 * Service Rekap Kehadiran Bulanan
 *
 * - Menghasilkan snapshot kehadiran per pegawai per periode
 * - Tidak menghitung tukin
 * - Tidak menghitung uang makan
 * - Mengikuti decision tree kehadiran ASN
 */
class RekapKehadiranService
{
    protected BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Generate rekap kehadiran untuk 1 periode
     *
     * @param int      $periodeId
     * @param int|null $pegawaiId  Jika null → semua pegawai aktif
     */
    public function generate(
        int $periodeId,
        ?int $pegawaiId = null,
        ?array $jabatanIds = null,
        ?array $jenisKepegawaian = null
    ): void
    {
        $periode = (new PeriodePenggajianModel())->find($periodeId);

        if (!$periode) {
            throw new \RuntimeException('Periode penggajian tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            throw new \RuntimeException('Periode sudah dikunci');
        }

        $pegawaiModel = new PegawaiModel();

        $builder = $pegawaiModel
            ->where('status', 'aktif');

        // filter pegawai tertentu
        if ($pegawaiId !== null) {
            $builder->where('id', $pegawaiId);
        }

        // filter jabatan (jika dipilih)
        if (!empty($jabatanIds) && is_array($jabatanIds)) {
            $builder->whereIn('jabatan_id', $jabatanIds);
        }

        // filter jenis kepegawaian (jika dipilih)
        if (!empty($jenisKepegawaian)) {
            $builder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
            $builder->where('pegawai.jenis_kepegawaian IS NOT NULL', null, false);
        }

        $pegawaiList = $builder->findAll();

        if (empty($pegawaiList)) {
            throw new \RuntimeException('Tidak ada pegawai sesuai filter generate');
        }

        foreach ($pegawaiList as $pegawai) {
            $this->prosesPegawai($pegawai, $periode);
        }
    }


    /**
     * Proses rekap untuk satu pegawai
     */
    protected function prosesPegawai(
        array $pegawai,
        array $periode,
        bool $forceReset = false
    ): void

    {
        $tanggalMulai   = $periode['tanggal_mulai'];
        $tanggalSelesai = $periode['tanggal_selesai'];

        // =========================
        // Counter snapshot
        // =========================
        $counter = [
            'hari_kerja' => 0,
            'hadir_kantor' => 0,
            'cuti' => 0,
            'spd_luar' => 0,
            'spd_dalam' => 0,
            'alpa' => 0,
            'libur' => 0,

            'hari_tl' => 0,
            'hari_psw' => 0,
            'hari_tl_psw' => 0,
            'hari_absen_tidak_lengkap' => 0,
            'hari_tidak_absen' => 0,
        ];

        // =========================
        // DETAIL SNAPSHOT 
        // =========================
        $detailAlpa = [];
        $detailCuti = [];
        $detailSpdDalam = [];
        $detailSpdLuar = [];
        $detailAbsenTidakLengkap = [];
        $detailTl = [];
        $detailPsw = [];
        $detailTlPsw = [];



        $current = strtotime($tanggalMulai);
        $end     = strtotime($tanggalSelesai);

        while ($current <= $end) {
            $tanggal = date('Y-m-d', $current);

            // 1. Weekend
            if ($this->isWeekend($tanggal)) {
                $counter['libur']++;
                $current = strtotime('+1 day', $current);
                continue;
            }

            // 2. Hari libur nasional
            if ($this->isHariLibur($tanggal)) {
                $counter['libur']++;
                $current = strtotime('+1 day', $current);
                continue;
            }

            $counter['hari_kerja']++;

            // 3. Cuti
            if ($this->isCuti($pegawai['id'], $tanggal)) {
                $counter['cuti']++;
                $detailCuti[] = $tanggal;
                $current = strtotime('+1 day', $current);
                continue;
            }

            // 4. SPD
            $spd = $this->getSpd($pegawai['id'], $tanggal);
            if ($spd) {

                $jenis = strtoupper(trim($spd['jenis_formulir']));

                if ($jenis === 'SPD') {
                    $counter['spd_luar']++;
                    $detailSpdLuar[] = $tanggal;

                } elseif ($jenis === 'LK') {
                    $counter['spd_dalam']++;
                    $detailSpdDalam[] = $tanggal;
                    // LK (dalam kota) dianggap hadir agar tidak mengurangi kolom "Hadir"
                    $counter['hadir_kantor']++;
                }

                $current = strtotime('+1 day', $current);
                continue;
            }

            // 5. Absensi
            $absensi = $this->getAbsensi($pegawai['id'], $tanggal);
            if (!empty($absensi)) {
                $hasil = $this->evaluateAbsensi($absensi, $pegawai['id'], $tanggal);

                $counter['hadir_kantor']++;

                if ($hasil['absen_tidak_lengkap']) {
                    $counter['hari_absen_tidak_lengkap']++;
                    $detailAbsenTidakLengkap[] = $tanggal;
                }

                if ($hasil['tl'] && $hasil['psw']) {
                    $counter['hari_tl_psw']++;
                    $detailTlPsw[] = $tanggal;
                } elseif ($hasil['tl']) {
                    $counter['hari_tl']++;
                    $detailTl[] = $tanggal;
                } elseif ($hasil['psw']) {
                    $counter['hari_psw']++;
                    $detailPsw[] = $tanggal;
                }


                $current = strtotime('+1 day', $current);
                continue;
            }



            // 6. ALPA
            $counter['alpa']++;
            $detailAlpa[] = $tanggal;
            $current = strtotime('+1 day', $current);
        }

        // Hitung dampak kehadiran
        // $totalPotongan = $this->hitungPotonganTKH($counter);
        // $adaAlpa = $counter['alpa'] > 0 ? 1 : 0;
        

        // Simpan snapshot
        $rekapModel = new RekapKehadiranBulananModel();

        $data = [
            'pegawai_id' => $pegawai['id'],
            'periode_id' => $periode['id'],

            'hari_kerja' => $counter['hari_kerja'],
            'hadir_kantor' => $counter['hadir_kantor'],
            'cuti' => $counter['cuti'],
            'spd_luar' => $counter['spd_luar'],
            'spd_dalam' => $counter['spd_dalam'],
            'alpa' => $counter['alpa'],
            'libur' => $counter['libur'],

            'hari_tl' => $counter['hari_tl'],
            'hari_psw' => $counter['hari_psw'],
            'hari_tl_psw' => $counter['hari_tl_psw'],
            'hari_absen_tidak_lengkap' => $counter['hari_absen_tidak_lengkap'],
            'hari_tidak_absen' => 0,

            'detail_alpa' => json_encode($detailAlpa),
            'detail_cuti' => json_encode($detailCuti),
            'detail_spd_dalam' => json_encode($detailSpdDalam),
            'detail_spd_luar' => json_encode($detailSpdLuar),
            'detail_absen_tidak_lengkap' => json_encode($detailAbsenTidakLengkap),
            'detail_tl' => json_encode($detailTl),
            'detail_psw' => json_encode($detailPsw),
            'detail_tl_psw' => json_encode($detailTlPsw),

            'status_snapshot' => 'draft',
        ];

        $rekapModel->insert($data);

    }


    // ======================================================
    // Helper methods
    // ======================================================

    protected function isWeekend(string $tanggal): bool
    {
        $day = date('N', strtotime($tanggal)); // 6 = Sabtu, 7 = Minggu
        return in_array($day, [6, 7]);
    }

    protected function isHariLibur(string $tanggal): bool
    {
        return (bool) $this->db
            ->table('hari_libur')
            ->where('tanggal', $tanggal)
            ->countAllResults();
    }

    public function getCuti(int $pegawaiId, string $tanggal): ?array
    {
        return $this->db
            ->table('riwayat_cuti rc')
            ->select('rc.*, cj.nama AS jenis_cuti')
            ->join('cuti_jenis cj', 'cj.id = rc.jenis_cuti_id', 'left')
            ->where('rc.pegawai_id', $pegawaiId)
            ->where('rc.status', 'disetujui')
            ->where("'$tanggal' BETWEEN rc.tanggal_mulai AND rc.tanggal_selesai", null, false)
            ->get()
            ->getRowArray();
    }

    protected function isCuti(int $pegawaiId, string $tanggal): bool
    {
        return $this->getCuti($pegawaiId, $tanggal) !== null;
    }

    protected function getSpd(int $pegawaiId, string $tanggal): ?array
    {
        return $this->db
            ->table('spd s')
            ->join('surat_tugas st', 'st.id = s.surat_tugas_id')
            ->join(
                'surat_tugas_pegawai stp',
                'stp.surat_tugas_id = s.surat_tugas_id AND stp.pegawai_id = s.pegawai_id',
                'inner'
            )
            ->where('s.pegawai_id', $pegawaiId)
            ->where("'$tanggal' BETWEEN st.tanggal_berangkat AND st.tanggal_pulang", null, false)
            ->get()
            ->getRowArray();
    }

    protected function getAbsensi(int $pegawaiId, string $tanggal): array
    {
        return $this->db
            ->table('absensi')
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', $tanggal)
            ->get()
            ->getResultArray();
    }

    /**
     * Evaluasi absensi harian
     */
    protected function evaluateAbsensi(array $absensi, int $pegawaiId, string $tanggal): array
    {
        $result = [
            'tl' => false,
            'psw' => false,
            'absen_tidak_lengkap' => false,
        ];

        $masuk = null;
        $pulang = null;

        foreach ($absensi as $row) {
            if ($row['tipe'] === 'masuk') {
                $masuk = $row;
            }
            if ($row['tipe'] === 'pulang') {
                $pulang = $row;
            }
        }

        // ===============================
        // Data absensi tidak valid (tidak ada masuk & pulang)
        // -> disatukan ke kategori "absen tidak lengkap"
        // ===============================
        if (!$masuk && !$pulang) {
            $result['absen_tidak_lengkap'] = true;
            return $result;
        }

        // ===============================
        // Absen tidak lengkap
        // ===============================
        if (!$masuk || !$pulang) {
            $result['absen_tidak_lengkap'] = true;
        }

        $shift = $this->getShift($pegawaiId, $tanggal);
        if (!$shift) {
            return $result;
        }

        $toleransiMasuk  = (int) ($shift['toleransi_masuk'] ?? 0);
        $toleransiPulang = (int) ($shift['toleransi_pulang'] ?? 0);

        // ===============================
        // TL (walaupun pulang tidak ada)
        // ===============================
        if ($masuk) {

            $menitTelat = (int) ($masuk['menit_telat'] ?? 0);

            if ($menitTelat > 0) {

                if ($menitTelat > $toleransiMasuk) {

                    $result['tl'] = true;

                } else {

                    // Jika ada pulang, cek apakah diganti
                    if ($pulang) {

                        $jamShiftPulang  = strtotime($shift['jam_pulang']);
                        $jamPulangAktual = strtotime($pulang['jam']);
                        $minimalPulang   = $jamShiftPulang + ($menitTelat * 60);

                        if ($jamPulangAktual < $minimalPulang) {
                            $result['tl'] = true;
                        }
                    } else {
                        // Tidak ada pulang → otomatis TL
                        $result['tl'] = true;
                    }
                }
            }
        }

        // ===============================
        // PSW (hanya jika pulang ada)
        // ===============================
        if ($pulang) {

            $batasPulang = strtotime($shift['jam_pulang'] . " -{$toleransiPulang} minutes");

            if (strtotime($pulang['jam']) < $batasPulang) {
                $result['psw'] = true;
            }
        }

        return $result;
    }



    protected function getShift(int $pegawaiId, string $tanggal): ?array
    {
        $shiftModel = new ShiftModel();
        return $shiftModel->resolveShift($pegawaiId, $tanggal);
    }


    protected function hitungPotonganTKH(array $c): float
    {
        if ($c['hari_kerja'] === 0) {
            return 0;
        }

        $potongan = 0;

        // =========================
        // 1. ALPA → 5% per hari
        // =========================
        if ($c['alpa'] > 0) {
            $potongan += $c['alpa'] * 5;
        }

        // =========================
        // 2. ATURAN EXISTING (JANGAN DIUBAH)
        // =========================
        $potongan +=
            ($c['hari_tl'] * 2.5) +
            ($c['hari_psw'] * 2.5) +
            ($c['hari_tl_psw'] * 5) +
            ($c['hari_absen_tidak_lengkap'] * 2.5);

        // =========================
        // 3. SAFEGUARD
        // =========================
        return round(min($potongan, 100), 2);
    }

}
