<?php

namespace Modules\Core\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\Kepegawaian\Models\{
    PegawaiModel,
    BerkasPegawaiModel,
    UnitKerjaModel,
    JabatanModel,
    RiwayatSkModel,
    RiwayatCutiModel,
    RiwayatPendidikanModel,
    RiwayatPelatihanModel,
    LaporanHarianModel
};

use Modules\AgendaKegiatan\Models\AgendaKegiatanModel;

use Modules\User\Models\UserModel;

use Modules\SuratKeluar\Models\SuratKeluarModel;
use Modules\SuratMasuk\Models\SuratMasukModel;

use Modules\Arsip\Models\ArsipGudangModel;
use Modules\ProdukHukum\Models\ProdukHukumModel;
use Modules\Perjadin\Models\SuratTugasModel;
use Modules\Core\Models\AktivitasModel;
use Modules\JadwalPiket\Models\JadwalPiketModel;

use Modules\Absensi\Models\DeviceModel;
use Modules\Absensi\Models\ShiftModel;
use Modules\Absensi\Models\AbsensiModel;
use Modules\Kepegawaian\Services\KepatuhanLaporanService;
use Modules\Kepegawaian\Models\CutiApprovalModel;
use Modules\Kepegawaian\Models\HariLiburModel;
use Modules\SuratMasuk\Models\SuratDisposisiModel;
class Pages extends BaseController
{
    protected $pegawaiModel;
    protected $arsipModel;
    protected $suratModel;
    protected $suratMasukModel;
    protected $suratKeluarModel;
    protected $produkHukumModel;
    protected $perjadinModel;
    protected $kegiatanModel;
    protected $laporanModel;
    protected $kepatuhanLaporanService;
    protected $cutiApprovalModel;
    protected $suratDisposisiModel;
    protected $hariLiburModel;
    protected $jadwalPiketModel;

    public function __construct()
    {
        helper(['tanggal']);

        $this->pegawaiModel      = new PegawaiModel();
        $this->arsipModel        = new ArsipGudangModel();
        $this->suratModel        = new SuratMasukModel();   // tergantung struktur aplikasi
        $this->suratMasukModel   = new SuratMasukModel();
        $this->suratKeluarModel  = new SuratKeluarModel();
        $this->produkHukumModel  = new ProdukHukumModel();
        $this->perjadinModel     = new SuratTugasModel();
        $this->kegiatanModel     = new AgendaKegiatanModel();
        $this->laporanModel      = new LaporanHarianModel();

        $this->pegawaiModel    = new PegawaiModel();
        $this->unitKerjaModel  = new UnitKerjaModel();
        $this->deviceModel     = new DeviceModel();
        $this->shiftModel      = new ShiftModel();
        $this->absensiModel    = new AbsensiModel();
        $this->laporanModel    = new LaporanHarianModel();
        $this->kepatuhanLaporanService = new KepatuhanLaporanService();
        $this->cutiApprovalModel = new CutiApprovalModel();
        $this->suratDisposisiModel = new SuratDisposisiModel();
        $this->hariLiburModel = new HariLiburModel();
        $this->jadwalPiketModel = new JadwalPiketModel();

    }

    public function index()
    {
        // Jika belum login (pegawai atau admin)
        if (!session('logged_in')) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login terlebih dahulu.');
        }


        $pegawaiId = session('pegawai_id');
        $userId = (int) (session('user_id') ?? 0);
        $pegawai = $pegawaiId ? $this->pegawaiModel->find($pegawaiId) : null;
        $unitId = $pegawai['unit_id'] ?? null;

        // Cek laporan hari ini
        $today = date('Y-m-d');

        $laporanHariIni = $this->laporanModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', $today)
            ->first();

        // TOTAL CARD SUMMARY
        $totalSuratMasuk  = $this->suratMasukModel->countAllResults();
        $totalSuratKeluar = $this->suratKeluarModel->countAllResults();
        $totalSurat       = $totalSuratMasuk + $totalSuratKeluar;
        $totalArsip       = $this->arsipModel->countAllResults();
        $totalPegawai     = $this->pegawaiModel->countAllResults();
        $totalProdukHukum = $this->produkHukumModel->countAllResults();
        $totalPerjadin    = $this->perjadinModel->countAllResults();
        $totalKegiatan    = $this->kegiatanModel->countAllResults();
        $agendaTerdekatTotal = (int) $this->kegiatanModel
            ->where('tanggal >=', $today)
            ->countAllResults();
        $agendaTerdekatDates = $this->kegiatanModel
            ->select('tanggal')
            ->where('tanggal >=', $today)
            ->orderBy('tanggal', 'ASC')
            ->groupBy('tanggal')
            ->findAll(2);
        $agendaTerdekatDates = array_values(array_filter(array_map(
            static fn(array $row): string => (string) ($row['tanggal'] ?? ''),
            $agendaTerdekatDates
        )));
        $agendaTerdekatList = [];
        if (!empty($agendaTerdekatDates)) {
            $agendaTerdekatList = $this->kegiatanModel
                ->whereIn('tanggal', $agendaTerdekatDates)
                ->orderBy('tanggal', 'ASC')
                ->findAll();
        }
        $agendaTerdekat = $agendaTerdekatList[0] ?? null;
        $hadirHariIniKelompok = $this->buildHadirHariIniPerKelompok();
        $hariLiburTerdekat = $this->hariLiburModel
            ->where('tanggal >=', $today)
            ->orderBy('tanggal', 'ASC')
            ->first();
        $piketAktif = $this->buildPiketAktifHariIni();
        $piketPersonalReminder = $this->buildPiketPersonalReminder((int) $pegawaiId);
        $nunggakLaporan = $this->buildNunggakLaporan();
        $kepatuhanLaporanPegawai = $this->buildKepatuhanLaporanPerPegawai(date('Y-m-01'), date('Y-m-d'));
        $absensiHariIni = $this->buildAbsensiHariIni();
        $absensiHariIniMap = [];
        foreach ($absensiHariIni as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            if ($pegawaiId <= 0) {
                continue;
            }
            $absensiHariIniMap[$pegawaiId] = [
                'masuk' => $row['masuk'] ?? null,
                'pulang' => $row['pulang'] ?? null,
            ];
        }

        $ringkasanAbsensiPegawai = [];
        foreach ($kepatuhanLaporanPegawai as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            $todayAbsensi = $absensiHariIniMap[$pegawaiId] ?? ['masuk' => null, 'pulang' => null];
            $row['masuk'] = $todayAbsensi['masuk'];
            $row['pulang'] = $todayAbsensi['pulang'];
            $ringkasanAbsensiPegawai[] = $row;
        }

        $ringkasanAbsensiHadirAll = [];
        $ringkasanAbsensiBelumHadirAll = [];
        foreach ($ringkasanAbsensiPegawai as $row) {
            if (!empty($row['masuk']) || !empty($row['pulang'])) {
                $ringkasanAbsensiHadirAll[] = $row;
            } else {
                $ringkasanAbsensiBelumHadirAll[] = $row;
            }
        }

        $dinasLuarMap = $this->buildDinasLuarHariIniMap(
            array_map(static fn(array $row): int => (int) ($row['pegawai_id'] ?? 0), $ringkasanAbsensiBelumHadirAll),
            $today
        );
        $cutiMap = $this->buildCutiFinalHariIniMap(
            array_map(static fn(array $row): int => (int) ($row['pegawai_id'] ?? 0), $ringkasanAbsensiBelumHadirAll),
            $today
        );
        foreach ($ringkasanAbsensiBelumHadirAll as &$row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            if ($pegawaiId > 0 && !empty($dinasLuarMap[$pegawaiId])) {
                $row['hari_ini_status'] = 'Dinas luar';
            } elseif ($pegawaiId > 0 && !empty($cutiMap[$pegawaiId])) {
                $row['hari_ini_status'] = 'Cuti';
            }
        }
        unset($row);

        $ringkasanHadirTotal = count($ringkasanAbsensiHadirAll);
        $ringkasanBelumHadirTotal = count($ringkasanAbsensiBelumHadirAll);

        $absensiTab = strtolower((string) ($this->request->getGet('tab_absensi') ?? 'hadir'));
        if (!in_array($absensiTab, ['hadir', 'belum', 'piket'], true)) {
            $absensiTab = 'hadir';
        }

        $pageHadir = max(1, (int) ($this->request->getGet('page_hadir') ?? 1));
        $pageBelumHadir = max(1, (int) ($this->request->getGet('page_belum_hadir') ?? 1));
        $perPage = 10;
        $ringkasanPaginationHadir = $this->paginateArray($ringkasanAbsensiHadirAll, $pageHadir, $perPage);
        $ringkasanPaginationBelumHadir = $this->paginateArray($ringkasanAbsensiBelumHadirAll, $pageBelumHadir, $perPage);
        $unitPegawai = $unitId ? $this->unitKerjaModel->find($unitId) : null;
        $chartTrenSurat = $this->buildChartTrenSurat((int) date('Y'));
        $chartPegawaiPerUnit = $this->buildChartPegawaiPerUnit();
        $pendingCutiCount = (int) $this->cutiApprovalModel
            ->where('approver_id', $pegawaiId)
            ->where('status', 'menunggu')
            ->countAllResults();
        $disposisiBaruCount = 0;
        if ($userId > 0) {
            $newWindowStart = $this->getHomeNewWindowStart();
            $disposisiBaruCount = (int) $this->suratDisposisiModel
                ->where('ke_user_id', $userId)
                ->where('status_baca', 'belum')
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();
        }


        $data = [
            'laporanHariIni'    => $laporanHariIni,
            'pegawai'           => $pegawai,
            'totalSurat'        => $totalSurat,
            'totalSuratMasuk'   => $totalSuratMasuk,
            'totalSuratKeluar'  => $totalSuratKeluar,
            'totalArsip'        => $totalArsip,
            'totalPegawai'      => $totalPegawai,
            'totalProdukHukum'  => $totalProdukHukum,
            'totalPerjadin'     => $totalPerjadin,
            'totalKegiatan'     => $totalKegiatan,
            'hadirHariIniKelompok' => $hadirHariIniKelompok,
            'agendaTerdekat'    => $agendaTerdekat,
            'agendaTerdekatList' => $agendaTerdekatList,
            'agendaTerdekatTotal' => $agendaTerdekatTotal,
            'hariLiburTerdekat' => $hariLiburTerdekat,
            'piketAktif' => $piketAktif,
            'piketPersonalReminder' => $piketPersonalReminder,
            'nunggakLaporanTotal' => (int) ($nunggakLaporan['total_hari'] ?? 0),
            'nunggakLaporanPegawaiCount' => (int) ($nunggakLaporan['pegawai_count'] ?? 0),
            'nunggakLaporanList' => $nunggakLaporan['items'] ?? [],
            'ringkasanAbsensiHadirRows' => $ringkasanPaginationHadir['items'],
            'ringkasanAbsensiBelumHadirRows' => $ringkasanPaginationBelumHadir['items'],
            'ringkasanPaginationHadir' => $ringkasanPaginationHadir,
            'ringkasanPaginationBelumHadir' => $ringkasanPaginationBelumHadir,
            'ringkasanAbsensiHadirTotal' => $ringkasanHadirTotal,
            'ringkasanAbsensiBelumHadirTotal' => $ringkasanBelumHadirTotal,
            'ringkasanAbsensiActiveTab' => $absensiTab,
            'unitPegawai'       => $unitPegawai,
            'chartTrenSurat' => $chartTrenSurat,
            'chartPegawaiPerUnit' => $chartPegawaiPerUnit,
            'pendingCutiCount' => $pendingCutiCount,
            'disposisiBaruCount' => $disposisiBaruCount,
        ];

        return view('Modules\Core\Views\pages\dashboard', $data);
    }

    public function home()
    {
        $pegawaiId = session()->get('pegawai_id');
        $userId = (int) (session()->get('user_id') ?? 0);

        if (!$pegawaiId) {
            return redirect()->to('/dashboard')->with('info', 'Akun ini tidak memiliki profil pegawai. Dialihkan ke dashboard.');
        }

        $pegawai = $this->pegawaiModel->find($pegawaiId);

        // ========================================
        // LAPORAN HARIAN
        // ========================================
        $laporanHariIni = $this->laporanModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', date('Y-m-d'))
            ->first();

        $newWindowStart = $this->getHomeNewWindowStart();
        $newWindowDate = substr($newWindowStart, 0, 10);

        $pendingCutiCount = (int) $this->cutiApprovalModel
            ->where('approver_id', $pegawaiId)
            ->where('status', 'menunggu')
            ->countAllResults();

        $disposisiBaruCount = 0;
        $suratMasukNewCount = (int) $this->suratMasukModel
            ->where('tanggal_diterima >=', $newWindowDate)
            ->countAllResults();
        $suratKeluarNewCount = (int) $this->suratKeluarModel
            ->where('created_at >=', $newWindowStart)
            ->countAllResults();
        if ($userId > 0) {
            $disposisiBaruCount = (int) $this->suratDisposisiModel
                ->where('ke_user_id', $userId)
                ->where('status_baca', 'belum')
                ->where('created_at >=', $newWindowStart)
                ->countAllResults();
        }

        // ========================================
        // KIRIM DATA KE VIEW
        // ========================================
        $data = [
            'pegawai'        => $pegawai,

            'hariIni'        => hari_tanggal(date('Y-m-d')),
            'laporanHariIni' => $laporanHariIni,
            'pendingCutiCount' => $pendingCutiCount,
            'disposisiBaruCount' => $disposisiBaruCount,
            'suratMasukNewCount' => $suratMasukNewCount,
            'suratKeluarNewCount' => $suratKeluarNewCount,
        ];

        // dd($shiftToday);
        return view('Modules\Core\Views\pages\home', $data);
    }

    private function getHomeNewWindowStart(): string
    {
        $now = new \DateTime('now');
        $dayOfWeek = (int) $now->format('N'); // 1=Mon ... 7=Sun

        // Senin: item Sabtu dan Minggu tetap dihitung baru.
        if ($dayOfWeek === 1) {
            $start = (clone $now)->modify('-2 days')->setTime(0, 0, 0);
            return $start->format('Y-m-d H:i:s');
        }

        // Hari lain: NEW hanya dari hari ini.
        $start = (clone $now)->setTime(0, 0, 0);
        return $start->format('Y-m-d H:i:s');
    }

    private function buildRekapUnitHariIni($unitId): array
    {
        if (empty($unitId)) {
            return [
                'total_pegawai' => 0,
                'sudah_masuk' => 0,
                'belum_masuk' => 0,
            ];
        }

        $totalPegawaiUnit = $this->pegawaiModel
            ->where('unit_id', $unitId)
            ->countAllResults();

        $today = date('Y-m-d');

        $sudahMasuk = $this->absensiModel
            ->select('COUNT(DISTINCT absensi.pegawai_id) AS total')
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id', 'inner')
            ->where('pegawai.unit_id', $unitId)
            ->where('absensi.tanggal', $today)
            ->where('absensi.tipe', 'masuk')
            ->first();

        $sudahMasukCount = (int) ($sudahMasuk['total'] ?? 0);
        $belumMasukCount = max($totalPegawaiUnit - $sudahMasukCount, 0);

        return [
            'total_pegawai' => $totalPegawaiUnit,
            'sudah_masuk' => $sudahMasukCount,
            'belum_masuk' => $belumMasukCount,
        ];
    }

    private function buildHadirHariIniPerKelompok(): array
    {
        $today = date('Y-m-d');
        $result = [
            'sekretariat' => [
                'hadir' => 0,
                'total_pegawai' => 0,
            ],
            'komisioner' => [
                'hadir' => 0,
                'total_pegawai' => 0,
            ],
            'total' => [
                'hadir' => 0,
                'total_pegawai' => 0,
            ],
        ];

        $totalPegawaiRows = $this->pegawaiModel
            ->select('kelompok, COUNT(*) AS total')
            ->where('status', 'aktif')
            ->whereIn('kelompok', ['sekretariat', 'komisioner'])
            ->groupBy('kelompok')
            ->findAll();

        foreach ($totalPegawaiRows as $row) {
            $kelompok = strtolower((string) ($row['kelompok'] ?? ''));
            if (!isset($result[$kelompok])) {
                continue;
            }
            $result[$kelompok]['total_pegawai'] = (int) ($row['total'] ?? 0);
        }

        $rows = $this->absensiModel
            ->select('pegawai.kelompok, COUNT(DISTINCT absensi.pegawai_id) AS total')
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id', 'inner')
            ->where('absensi.tanggal', $today)
            ->where('absensi.tipe', 'masuk')
            ->where('pegawai.status', 'aktif')
            ->whereIn('pegawai.kelompok', ['sekretariat', 'komisioner'])
            ->groupBy('pegawai.kelompok')
            ->findAll();

        foreach ($rows as $row) {
            $kelompok = strtolower((string) ($row['kelompok'] ?? ''));
            if (!isset($result[$kelompok])) {
                continue;
            }
            $result[$kelompok]['hadir'] = (int) ($row['total'] ?? 0);
        }

        $result['total']['hadir'] = (int) $result['sekretariat']['hadir'] + (int) $result['komisioner']['hadir'];
        $result['total']['total_pegawai'] = (int) $result['sekretariat']['total_pegawai'] + (int) $result['komisioner']['total_pegawai'];

        return $result;
    }

    private function buildKepatuhanLaporanPerPegawai(string $startDate, string $endDate): array
    {
        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, unit_kerja.nama as unit_nama, jabatan.nama as jabatan_nama, COALESCE(jabatan.urutan, 999) as jabatan_urutan')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('status', 'aktif')
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        if (empty($pegawaiList)) {
            return [];
        }

        $rows = [];
        $pegawaiIds = [];
        foreach ($pegawaiList as $pegawai) {
            $pegawaiId = (int) ($pegawai['id'] ?? 0);
            if ($pegawaiId <= 0) {
                continue;
            }

            $pegawaiIds[] = $pegawaiId;
            $rows[$pegawaiId] = [
                'pegawai_id' => $pegawaiId,
                'nama' => $pegawai['nama'] ?? '-',
                'jabatan_nama' => $pegawai['jabatan_nama'] ?? '-',
                'jabatan_urutan' => (int) ($pegawai['jabatan_urutan'] ?? 999),
                'unit_nama' => $pegawai['unit_nama'] ?? '-',
                'hari_hadir' => 0,
                'laporan_terisi' => 0,
                'persen_kepatuhan' => 0,
            ];
        }

        if (empty($pegawaiIds)) {
            return [];
        }

        $summaryMap = $this->kepatuhanLaporanService
            ->summarizeForPegawaiBulk($pegawaiIds, $startDate, $endDate);

        foreach ($rows as $pegawaiId => $row) {
            $summary = $summaryMap[$pegawaiId] ?? null;
            $rows[$pegawaiId]['hari_hadir'] = (int) ($summary['target_hari'] ?? 0);
            $rows[$pegawaiId]['laporan_terisi'] = (int) ($summary['laporan_terisi'] ?? 0);
            $rows[$pegawaiId]['persen_kepatuhan'] = (int) round((float) ($summary['persen'] ?? 0));
        }

        usort($rows, static function (array $a, array $b): int {
            $cmpJabatan = ((int) ($a['jabatan_urutan'] ?? 999)) <=> ((int) ($b['jabatan_urutan'] ?? 999));
            if ($cmpJabatan !== 0) {
                return $cmpJabatan;
            }

            $cmpNama = strcmp((string) ($a['nama'] ?? ''), (string) ($b['nama'] ?? ''));
            if ($cmpNama !== 0) {
                return $cmpNama;
            }

            return ($b['persen_kepatuhan'] <=> $a['persen_kepatuhan']);
        });

        return array_values($rows);
    }

    private function buildNunggakLaporan(): array
    {
        $today = date('Y-m-d');
        $startDate = date('Y-m-01');

        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, COALESCE(jabatan.urutan, 999) as jabatan_urutan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        if (empty($pegawaiList)) {
            return [
                'total_hari' => 0,
                'pegawai_count' => 0,
                'items' => [],
            ];
        }

        $pegawaiIds = [];
        $pegawaiMeta = [];
        foreach ($pegawaiList as $row) {
            $pegawaiId = (int) ($row['id'] ?? 0);
            if ($pegawaiId <= 0) {
                continue;
            }
            $pegawaiIds[] = $pegawaiId;
            $pegawaiMeta[$pegawaiId] = [
                'nama' => (string) ($row['nama'] ?? '-'),
                'jabatan_urutan' => (int) ($row['jabatan_urutan'] ?? 999),
            ];
        }

        if (empty($pegawaiIds)) {
            return [
                'total_hari' => 0,
                'pegawai_count' => 0,
                'items' => [],
            ];
        }

        $summaryMap = $this->kepatuhanLaporanService
            ->summarizeForPegawaiBulk($pegawaiIds, $startDate, $today);

        $items = [];
        $totalHari = 0;
        foreach ($pegawaiIds as $pegawaiId) {
            $hariBelumIsi = (int) ($summaryMap[$pegawaiId]['hari_belum_isi'] ?? 0);
            if ($hariBelumIsi <= 1) {
                continue;
            }

            $totalHari += $hariBelumIsi;
            $items[] = [
                'pegawai_id' => $pegawaiId,
                'nama' => $pegawaiMeta[$pegawaiId]['nama'] ?? '-',
                'jabatan_urutan' => (int) ($pegawaiMeta[$pegawaiId]['jabatan_urutan'] ?? 999),
                'hari_belum_isi' => $hariBelumIsi,
            ];
        }

        usort($items, static function (array $a, array $b): int {
            $cmpTunggakan = ((int) ($b['hari_belum_isi'] ?? 0)) <=> ((int) ($a['hari_belum_isi'] ?? 0));
            if ($cmpTunggakan !== 0) {
                return $cmpTunggakan;
            }

            $cmpJabatan = ((int) ($a['jabatan_urutan'] ?? 999)) <=> ((int) ($b['jabatan_urutan'] ?? 999));
            if ($cmpJabatan !== 0) {
                return $cmpJabatan;
            }

            return strcmp((string) ($a['nama'] ?? ''), (string) ($b['nama'] ?? ''));
        });

        return [
            'total_hari' => $totalHari,
            'pegawai_count' => count($items),
            'items' => array_slice($items, 0, 8),
        ];
    }

    private function buildPiketAktifHariIni(): array
    {
        $now = new \DateTimeImmutable('now');
        $today = $now->format('Y-m-d');
        $yesterday = $now->modify('-1 day')->format('Y-m-d');
        $tomorrow = $now->modify('+1 day')->format('Y-m-d');

        $db = \Config\Database::connect();
        if (!$db->tableExists('jadwal_piket')) {
            return [
                'available' => false,
                'tanggal' => $today,
                'shift_label' => '-',
                'items' => [],
                'front_office_current' => null,
                'front_office_next' => null,
            ];
        }

        $rows = $this->jadwalPiketModel
            ->select('jadwal_piket.*, pegawai.nama, jabatan.nama AS nama_jabatan')
            ->join('pegawai', 'pegawai.id = jadwal_piket.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->whereIn('jadwal_piket.jenis_piket', ['front_office', 'ppid'])
            ->whereIn('jadwal_piket.tanggal', [$yesterday, $today, $tomorrow])
            ->orderBy('jadwal_piket.jenis_piket', 'ASC')
            ->orderBy('jadwal_piket.shift_key', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $ppidItems = [];
        $rowsBySlot = [];
        foreach ($rows as $item) {
            $jenisPiket = (string) ($item['jenis_piket'] ?? '');
            if ($jenisPiket === 'ppid') {
                if ((string) ($item['tanggal'] ?? '') === $today) {
                    $item['jenis_label'] = 'PPID';
                    $item['nama_shift'] = 'PPID';
                    $item['shift_label'] = 'PPID';
                    $ppidItems[] = $item;
                }
                continue;
            }

            $shiftKey = (string) ($item['shift_key'] ?? '');
            if (!in_array($shiftKey, ['pagi', 'malam'], true)) {
                continue;
            }

            $item['jenis_label'] = 'Front Office';
            $item['nama_shift'] = $shiftKey === 'malam' ? 'Shift Malam' : 'Shift Pagi';
            $item['shift_label'] = $shiftKey === 'malam'
                ? 'Shift Malam (20:00 - 08:00)'
                : 'Shift Pagi (08:00 - 20:00)';

            $tanggal = (string) ($item['tanggal'] ?? $today);
            if (!isset($rowsBySlot[$tanggal])) {
                $rowsBySlot[$tanggal] = [];
            }
            if (!isset($rowsBySlot[$tanggal][$shiftKey])) {
                $rowsBySlot[$tanggal][$shiftKey] = [];
            }
            $rowsBySlot[$tanggal][$shiftKey][] = $item;
        }

        $hourMinute = $now->format('H:i');
        if ($hourMinute >= '08:00' && $hourMinute < '20:00') {
            $currentTanggal = $today;
            $currentShift = 'pagi';
            $nextTanggal = $today;
            $nextShift = 'malam';
        } elseif ($hourMinute >= '20:00') {
            $currentTanggal = $today;
            $currentShift = 'malam';
            $nextTanggal = $tomorrow;
            $nextShift = 'pagi';
        } else {
            $currentTanggal = $yesterday;
            $currentShift = 'malam';
            $nextTanggal = $today;
            $nextShift = 'pagi';
        }

        $buildSlot = static function (string $tanggal, string $shiftKey, array $rowsBySlot): array {
            $items = $rowsBySlot[$tanggal][$shiftKey] ?? [];
            return [
                'tanggal' => $tanggal,
                'label_tanggal' => hari_tanggal($tanggal),
                'shift_key' => $shiftKey,
                'nama_shift' => $shiftKey === 'malam' ? 'Shift Malam' : 'Shift Pagi',
                'shift_label' => $shiftKey === 'malam'
                    ? 'Shift Malam (20:00 - 08:00)'
                    : 'Shift Pagi (08:00 - 20:00)',
                'items' => $items,
            ];
        };

        $currentSlot = $buildSlot($currentTanggal, $currentShift, $rowsBySlot);
        $nextSlot = $buildSlot($nextTanggal, $nextShift, $rowsBySlot);

        return [
            'available' => true,
            'tanggal' => $today,
            'shift_label' => 'Front Office',
            'items' => array_merge($currentSlot['items'], $ppidItems),
            'front_office_current' => $currentSlot,
            'front_office_next' => $nextSlot,
            'ppid_items' => $ppidItems,
        ];
    }

    private function buildPiketPersonalReminder(int $pegawaiId): array
    {
        if ($pegawaiId <= 0) {
            return [];
        }

        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $jenisMap = [
            'front_office' => 'Front Office',
            'ppid' => 'PPID',
        ];

        $db = \Config\Database::connect();
        if (!$db->tableExists('jadwal_piket')) {
            return [];
        }

        $rows = $this->jadwalPiketModel
            ->where('pegawai_id', $pegawaiId)
            ->whereIn('tanggal', [$today, $tomorrow])
            ->orderBy('tanggal', 'ASC')
            ->orderBy('shift_key', 'ASC')
            ->findAll();

        if (empty($rows)) {
            return [];
        }

        foreach ($rows as &$row) {
            $jenisPiket = (string) ($row['jenis_piket'] ?? '');
            $shiftKey = (string) ($row['shift_key'] ?? '');
            $row['jenis_label'] = $jenisMap[$jenisPiket] ?? ucfirst(str_replace('_', ' ', $jenisPiket));

            if ($jenisPiket === 'front_office') {
                $row['nama_piket'] = $shiftKey === 'malam'
                    ? 'Front Office Shift Malam'
                    : 'Front Office Shift Pagi';
            } else {
                $row['nama_piket'] = 'PPID';
            }
        }
        unset($row);

        return $rows;
    }

    private function buildAbsensiHariIni(): array
    {
        $today = date('Y-m-d');

        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, unit_kerja.nama as unit_nama, jabatan.nama as jabatan_nama, COALESCE(jabatan.urutan, 999) as jabatan_urutan')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        if (empty($pegawaiList)) {
            return [];
        }

        $pegawaiIds = array_map(static fn($row) => (int) ($row['id'] ?? 0), $pegawaiList);
        $pegawaiIds = array_values(array_filter($pegawaiIds, static fn($id) => $id > 0));
        if (empty($pegawaiIds)) {
            return [];
        }

        $absensiRows = $this->absensiModel
            ->select('pegawai_id, tipe, jam')
            ->whereIn('pegawai_id', $pegawaiIds)
            ->where('tanggal', $today)
            ->findAll();

        $absensiMap = [];
        foreach ($absensiRows as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            $tipe = $row['tipe'] ?? '';
            $jam = $row['jam'] ?? null;
            if ($pegawaiId <= 0 || !$jam) {
                continue;
            }

            if (!isset($absensiMap[$pegawaiId])) {
                $absensiMap[$pegawaiId] = [
                    'masuk' => null,
                    'pulang' => null,
                ];
            }

            if ($tipe === 'masuk') {
                if ($absensiMap[$pegawaiId]['masuk'] === null || strcmp($jam, $absensiMap[$pegawaiId]['masuk']) < 0) {
                    $absensiMap[$pegawaiId]['masuk'] = $jam;
                }
            }

            if ($tipe === 'pulang') {
                if ($absensiMap[$pegawaiId]['pulang'] === null || strcmp($jam, $absensiMap[$pegawaiId]['pulang']) > 0) {
                    $absensiMap[$pegawaiId]['pulang'] = $jam;
                }
            }
        }

        $result = [];
        foreach ($pegawaiList as $pegawai) {
            $pegawaiId = (int) ($pegawai['id'] ?? 0);
            if ($pegawaiId <= 0) {
                continue;
            }

            $shiftToday = $this->shiftModel->resolveShift($pegawaiId, $today);
            if (!$shiftToday) {
                continue;
            }

            $jamMasuk = $absensiMap[$pegawaiId]['masuk'] ?? null;
            $jamPulang = $absensiMap[$pegawaiId]['pulang'] ?? null;

            $result[] = [
                'pegawai_id' => $pegawaiId,
                'nama' => $pegawai['nama'] ?? '-',
                'unit_nama' => $pegawai['unit_nama'] ?? '-',
                'jabatan_nama' => $pegawai['jabatan_nama'] ?? '-',
                'jabatan_urutan' => (int) ($pegawai['jabatan_urutan'] ?? 999),
                'masuk' => $jamMasuk,
                'pulang' => $jamPulang,
            ];
        }

        usort($result, static function (array $a, array $b): int {
            $cmpUrutan = ((int) ($a['jabatan_urutan'] ?? 999)) <=> ((int) ($b['jabatan_urutan'] ?? 999));
            if ($cmpUrutan !== 0) {
                return $cmpUrutan;
            }

            return strcmp((string) ($a['nama'] ?? ''), (string) ($b['nama'] ?? ''));
        });

        return $result;
    }

    private function buildDinasLuarHariIniMap(array $pegawaiIds, string $date): array
    {
        $pegawaiIds = array_values(array_unique(array_filter(array_map(static function ($v): int {
            return (int) $v;
        }, $pegawaiIds), static fn(int $v): bool => $v > 0)));

        if (empty($pegawaiIds) || $date === '') {
            return [];
        }

        $db = db_connect();
        if (
            !$db->tableExists('surat_tugas') ||
            !$db->tableExists('surat_tugas_pegawai') ||
            !$db->tableExists('spd')
        ) {
            return [];
        }

        $rows = $db->table('surat_tugas_pegawai stp')
            ->select('stp.pegawai_id')
            ->join('surat_tugas st', 'st.id = stp.surat_tugas_id', 'inner')
            ->join('spd spd', 'spd.surat_tugas_id = stp.surat_tugas_id AND spd.pegawai_id = stp.pegawai_id', 'inner')
            ->where('st.tanggal_berangkat <=', $date)
            ->where('st.tanggal_pulang >=', $date)
            ->where('spd.jenis_formulir', 'SPD')
            ->whereIn('stp.pegawai_id', $pegawaiIds)
            ->groupBy('stp.pegawai_id')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            if ($pegawaiId > 0) {
                $map[$pegawaiId] = true;
            }
        }

        return $map;
    }

    private function buildCutiFinalHariIniMap(array $pegawaiIds, string $date): array
    {
        $pegawaiIds = array_values(array_unique(array_filter(array_map(static function ($v): int {
            return (int) $v;
        }, $pegawaiIds), static fn(int $v): bool => $v > 0)));

        if (empty($pegawaiIds) || $date === '') {
            return [];
        }

        $db = db_connect();
        if (!$db->tableExists('riwayat_cuti')) {
            return [];
        }

        $rows = $db->table('riwayat_cuti')
            ->select('pegawai_id')
            ->whereIn('pegawai_id', $pegawaiIds)
            ->where('status', 'disetujui')
            ->where("'{$date}' BETWEEN tanggal_mulai AND tanggal_selesai", null, false)
            ->groupBy('pegawai_id')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            if ($pegawaiId > 0) {
                $map[$pegawaiId] = true;
            }
        }

        return $map;
    }

    private function paginateArray(array $items, int $page, int $perPage): array
    {
        $total = count($items);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'items' => array_slice($items, $offset, $perPage),
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }

    private function buildChartTrenSurat(int $year): array
    {
        $labels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $suratMasuk = array_fill(1, 12, 0);
        $suratKeluar = array_fill(1, 12, 0);

        $rowsMasuk = $this->suratMasukModel
            ->select('MONTH(tanggal_diterima) AS bulan, COUNT(*) AS total', false)
            ->where('YEAR(tanggal_diterima)', $year)
            ->groupBy('MONTH(tanggal_diterima)', false)
            ->findAll();

        foreach ($rowsMasuk as $row) {
            $bulan = (int) ($row['bulan'] ?? 0);
            if ($bulan >= 1 && $bulan <= 12) {
                $suratMasuk[$bulan] = (int) ($row['total'] ?? 0);
            }
        }

        $rowsKeluar = $this->suratKeluarModel
            ->select('MONTH(created_at) AS bulan, COUNT(*) AS total', false)
            ->where('YEAR(created_at)', $year)
            ->groupBy('MONTH(created_at)', false)
            ->findAll();

        foreach ($rowsKeluar as $row) {
            $bulan = (int) ($row['bulan'] ?? 0);
            if ($bulan >= 1 && $bulan <= 12) {
                $suratKeluar[$bulan] = (int) ($row['total'] ?? 0);
            }
        }

        return [
            'year' => $year,
            'labels' => $labels,
            'surat_masuk' => array_values($suratMasuk),
            'surat_keluar' => array_values($suratKeluar),
        ];
    }

    private function buildChartPegawaiPerUnit(int $limit = 8): array
    {
        $rows = $this->pegawaiModel
            ->select('COALESCE(NULLIF(MAX(unit_kerja.singkatan), ""), MAX(unit_kerja.nama), "Tanpa Unit") AS unit_label, COUNT(pegawai.id) AS total', false)
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->groupBy('pegawai.unit_id')
            ->orderBy('COUNT(pegawai.id)', 'DESC', false)
            ->findAll($limit);

        $labels = [];
        $values = [];
        foreach ($rows as $row) {
            $labels[] = (string) ($row['unit_label'] ?? 'Tanpa Unit');
            $values[] = (int) ($row['total'] ?? 0);
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
