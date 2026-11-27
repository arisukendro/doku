<?php
// *********************
// Berkas   : modules\Perjadin\Controllers\SuratTugas.php
// Author   : arisukendro@gmail.com
// App      : Doku
// **********************
namespace Modules\Perjadin\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;
use Modules\Perjadin\Models\PengaturanSuratTugasModel;
use Modules\Perjadin\Models\SuratTugasModel;
use Modules\Perjadin\Models\SuratTugasLaporanModel;
use Modules\Perjadin\Models\SuratTugasDokumentasiModel;
use Modules\Perjadin\Models\SuratTugasBerkasModel;
use Modules\Perjadin\Models\SuratTugasPegawaiModel;
use Modules\Perjadin\Models\LokasiModel;
use Modules\Perjadin\Models\MenimbangModel;
use Modules\Perjadin\Models\SpdModel;
use Modules\Perjadin\Models\SpdPengeluaranModel;
use Modules\Kepegawaian\Models\HariLiburModel;

use Modules\Core\Libraries\PDFWithFooter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class SuratTugas extends BaseController
{
    protected $suratTugasModel;
    protected $pegawaiModel;
    protected $pegawaiSTModel; 
    protected $lokasiSTModel;
    protected $menimbangModel;
    protected $pengaturanSTModel;
    protected $pengaturanAplikasiModel;
    protected $laporanModel;
    protected $dokumentasiModel;
    protected $berkasModel;
    protected $hariLiburModel;

    public function __construct()
    {
        $this->suratTugasModel = new SuratTugasModel();
        $this->pegawaiModel = new PegawaiModel(); 
        $this->pegawaiSTModel = new SuratTugasPegawaiModel();
        $this->lokasiSTModel = new LokasiModel();
        $this->menimbangModel = new MenimbangModel();
        $this->pengaturanSTModel = new PengaturanSuratTugasModel();
        $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
        $this->spdModel = new SpdModel();
        $this->pengeluaranModel = new SpdPengeluaranModel();
        $this->laporanModel = new SuratTugasLaporanModel();
        $this->dokumentasiModel = new SuratTugasDokumentasiModel();
        $this->berkasModel = new SuratTugasBerkasModel();
        $this->hariLiburModel = new HariLiburModel();
    }

    private function canManagePerjadin(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator', 'super'], true);
    }

    private function canManageKuitansi(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator'], true);
    }

    private function isPegawaiDitugaskan(int $suratId): bool
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0 || $suratId <= 0) {
            return false;
        }

        return (bool) $this->pegawaiSTModel
            ->where('surat_tugas_id', $suratId)
            ->where('pegawai_id', $pegawaiId)
            ->first();
    }

    private function canAksesSuratSebagaiPersonil(int $suratId): bool
    {
        return $this->canManagePerjadin() || $this->isPegawaiDitugaskan($suratId);
    }

    private function denyPerjadinWrite(bool $ajax = false)
    {
        $message = 'Akses ditolak. Anda hanya memiliki hak baca pada modul Perjadin.';

        if ($ajax || $this->request->isAJAX()) {
            return $this->response
                ->setStatusCode(403)
                ->setJSON([
                    'success' => false,
                    'message' => $message,
                    'error'   => $message,
                ]);
        }

        return redirect()->to('/perjadin')->with('error', $message);
    }

    public function index()
    {
        helper('Modules\Core\Helpers\text');

        $request = service('request');

        $activeTab = strtolower((string) ($request->getGet('tab') ?: 'apbn'));
        if (!in_array($activeTab, ['apbn', 'pilgub', 'pilbup'], true)) {
            $activeTab = 'apbn';
        }

        // Ambil list tahun per jenis ST agar filter tahun menyesuaikan jenis yang dipilih
        $tahunByJenis = $this->suratTugasModel->getTahunListByJenis();
        $tahunAktifList = $tahunByJenis[$activeTab] ?? [];
        $tahunDefault = !empty($tahunAktifList) ? (string) $tahunAktifList[0] : date('Y');
        $requestedTahun = (string) ($request->getGet('tahun') ?? '');

        if ($requestedTahun !== '' && (empty($tahunAktifList) || in_array((int) $requestedTahun, $tahunAktifList, true))) {
            $selectedTahun = $requestedTahun;
        } else {
            $selectedTahun = $tahunDefault;
        }

        $tahunList = array_map(
            static fn(int $th): array => ['tahun' => $th],
            $tahunAktifList
        );

        $filters = [
            'nomor'     => $request->getGet('nomor'),
            'keperluan' => $request->getGet('keperluan'),
            'lokasi'    => $request->getGet('lokasi'),
            'pegawai'   => $request->getGet('pegawai'),
            'tahun'     => $selectedTahun,
        ];
        $perPage = 10;

        // Paging per jenis
        $pageApbn   = (int) ($request->getGet('page_apbn') ?? 1);
        $pagePilgub = (int) ($request->getGet('page_pilgub') ?? 1);
        $pagePilbup = (int) ($request->getGet('page_pilbup') ?? 1);

        $all = $this->suratTugasModel->getAllWithLokasi($filters);

        $grouped = [
            'apbn' => [],
            'pilgub' => [],
            'pilbup' => [],
        ];

        foreach ($all as $st) {
            $jenis = strtolower($st['jenis_st']);
            if (isset($grouped[$jenis])) {
                $grouped[$jenis][] = $st;
            }
        }

        $totalFiltered = count($all);
        $apbnTotal = count($grouped['apbn']);
        $pilgubTotal = count($grouped['pilgub']);
        $pilbupTotal = count($grouped['pilbup']);

        $apbnTotalPages = max(1, (int) ceil($apbnTotal / $perPage));
        $pilgubTotalPages = max(1, (int) ceil($pilgubTotal / $perPage));
        $pilbupTotalPages = max(1, (int) ceil($pilbupTotal / $perPage));

        $pageApbn = max(1, min($pageApbn, $apbnTotalPages));
        $pagePilgub = max(1, min($pagePilgub, $pilgubTotalPages));
        $pagePilbup = max(1, min($pagePilbup, $pilbupTotalPages));

        $stats = [
            'total_filtered' => $totalFiltered,
            'apbn' => $apbnTotal,
            'pilgub' => $pilgubTotal,
            'pilbup' => $pilbupTotal,
            'bulan_ini_ketua' => (int) (clone $this->suratTugasModel)
                ->where('YEAR(tanggal_ditandatangani)', date('Y'))
                ->where('MONTH(tanggal_ditandatangani)', date('m'))
                ->like('jenis_penandatangan', 'ketua')
                ->countAllResults(),
            'bulan_ini_sekretaris' => (int) (clone $this->suratTugasModel)
                ->where('YEAR(tanggal_ditandatangani)', date('Y'))
                ->where('MONTH(tanggal_ditandatangani)', date('m'))
                ->like('jenis_penandatangan', 'sekretaris')
                ->countAllResults(),
        ];

        $apbnSlice   = array_slice($grouped['apbn'], ($pageApbn - 1) * $perPage, $perPage);
        $pilgubSlice = array_slice($grouped['pilgub'], ($pagePilgub - 1) * $perPage, $perPage);
        $pilbupSlice = array_slice($grouped['pilbup'], ($pagePilbup - 1) * $perPage, $perPage);

        $visibleIds = array_merge(
            array_column($apbnSlice, 'id'),
            array_column($pilgubSlice, 'id'),
            array_column($pilbupSlice, 'id')
        );

        $data = [
            'title' => 'Daftar Surat Tugas Perjadin',
            'apbn' => $apbnSlice,
            'apbnTotal' => $apbnTotal,
            'apbnPage' => $pageApbn,
            'apbnTotalPages' => $apbnTotalPages,

            'pilgub' => $pilgubSlice,
            'pilgubTotal' => $pilgubTotal,
            'pilgubPage' => $pagePilgub,
            'pilgubTotalPages' => $pilgubTotalPages,

            'pilbup' => $pilbupSlice,
            'pilbupTotal' => $pilbupTotal,
            'pilbupPage' => $pagePilbup,
            'pilbupTotalPages' => $pilbupTotalPages,

            'spjSummary' => $this->berkasModel->getRingkasanBySuratIds($visibleIds),
            'filters' => $filters,
            'stats' => $stats,
            'tahunList' => $tahunList,
            'tahunByJenis' => $tahunByJenis,
            'request' => $request,
            'activeTab' => $activeTab,
            'perPage' => $perPage,
        ];

        return view('Modules\Perjadin\Views\index', $data);
    }
        
    public function view($id)
    {
        helper('Modules\Core\Helpers\text');

        $surat = $this->suratTugasModel->getByIdWithRelations($id);
        if (!$surat) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Surat Tugas tidak ditemukan");
        }

        // Urutkan pegawai berdasarkan urutan jabatan, lalu nama
        usort($surat['pegawai'], function ($a, $b) {
            $urutanA = isset($a['urutan_jabatan']) && $a['urutan_jabatan'] !== null ? (int) $a['urutan_jabatan'] : 999;
            $urutanB = isset($b['urutan_jabatan']) && $b['urutan_jabatan'] !== null ? (int) $b['urutan_jabatan'] : 999;

            if ($urutanA !== $urutanB) {
                return $urutanA <=> $urutanB;
            }

            return strcmp((string) ($a['nama'] ?? ''), (string) ($b['nama'] ?? ''));
        });

        // BAGIAN DOKUMENTASI
        $dokumentasi = $this->dokumentasiModel
            ->where('surat_tugas_id', $id)
            ->findAll();

            
        // =========================
        // Ambil SPD per pegawai
        // =========================
        $spdList = [];

        foreach ($surat['pegawai'] as $p) {
            $spd = $this->spdModel->getBySuratAndPegawai($id, $p['id']);
            if ($spd) {
                $spdList[$p['id']] = $spd;
            }
        }

        // =========================
        // Ambil pengeluaran per SPD
        // =========================
        $pengeluaranList = [];

        foreach ($spdList as $pegawaiId => $spd) {
            $pengeluaran = $this->pengeluaranModel
                ->where('spd_id', $spd['id'])
                ->first();

            if ($pengeluaran) {
                $pengeluaranList[$spd['id']] = $pengeluaran;
            }
        }

        // =========================
        // Ambil laporan (1 surat = 1 laporan)
        // =========================
        $laporan = $this->laporanModel
            ->where('surat_tugas_id', $surat['id'])
            ->first();

        $canManagePerjadin = $this->canManagePerjadin();
        $isAssignedPegawai = $this->isPegawaiDitugaskan((int) $surat['id']);
        $canEditLaporan = $canManagePerjadin || $isAssignedPegawai;
        $canUploadDokumentasi = $canManagePerjadin || $isAssignedPegawai;
        $canCetakFormulir = $canManagePerjadin || $isAssignedPegawai;
        $berkasGrouped = $this->berkasModel->getBySuratGrouped((int) $surat['id']);
        $spjSummaryMap = $this->berkasModel->getRingkasanBySuratIds([(int) $surat['id']]);

        return view('Modules\Perjadin\Views\st_detil', [
            'title'            => 'Detail Surat Tugas Perjadin',
            'surat'            => $surat,
            'spdList'          => $spdList,
            'pengeluaranList'  => $pengeluaranList,
            'laporan'          => $laporan,
            'dokumentasi'      => $dokumentasi,
            'berkasGrouped'    => $berkasGrouped,
            'spjSummary'       => $spjSummaryMap[(int) $surat['id']] ?? null,
            'canManagePerjadin' => $canManagePerjadin,
            'canManageKuitansi' => $this->canManageKuitansi(),
            'canEditLaporan' => $canEditLaporan,
            'canUploadDokumentasi' => $canUploadDokumentasi,
            'canUploadBerkas' => $canUploadDokumentasi,
            'canCetakFormulir' => $canCetakFormulir,

        ]);
    }


    public function getPenandatanganOptions($jenis)
    {
        $pengaturan = $this->pengaturanSTModel->find(1);
        $pegawai = new PegawaiModel();

        $opsi = [];

        if ($jenis === 'ketua') {
            $mapping = [
                'Ketua' => $pengaturan['ketua_id'],
                'Plt Ketua' => $pengaturan['plt_ketua_id'],
                'Plh Ketua' => $pengaturan['plh_ketua_id'],
            ];
        } elseif ($jenis === 'sekretaris') {
            $mapping = [
                'Sekretaris' => $pengaturan['sekretaris_id'],
                'Plt Sekretaris' => $pengaturan['plt_sekretaris_id'],
                'Plh Sekretaris' => $pengaturan['plh_sekretaris_id'],
            ];
        } else {
            return $this->response->setJSON([]);
        }

        foreach ($mapping as $label => $id) {
            if ($id) {
                $pegawaiData = $pegawai->find($id);
                if ($pegawaiData) {
                    $opsi[] = [
                        'label' => $label,
                        'nama'  => $pegawaiData['nama']
                    ];
                }
            }
        }

        return $this->response->setJSON($opsi);
    }

    public function generateNomor($jenisSt, $penandatangan)
    {
        $pengaturan = $this->pengaturanSTModel->find(1);

        $jenisSt = strtolower($jenisSt);
        $penandatangan = strtolower($penandatangan);
        $kode = 'ST-XXX';
        $tampilkanBulan = false;

        // Ambil kode berdasarkan jenis ST dan penandatangan
        if ($jenisSt == 'apbn') {
            $tampilkanBulan = !empty($pengaturan['kode_bulan_apbn']);
            $kode = ($penandatangan == 'ketua')
                ? ($pengaturan['kode_st_apbn_ketua'] ?? 'ST-KETUA-APBN')
                : ($pengaturan['kode_st_apbn_sekretaris'] ?? 'ST-SEK-APBN');
        } elseif ($jenisSt == 'pilgub') {
            $tampilkanBulan = !empty($pengaturan['kode_bulan_pilgub']);
            $kode = ($penandatangan == 'ketua')
                ? ($pengaturan['kode_st_pilgub_ketua'] ?? 'ST-KETUA-PILGUB')
                : ($pengaturan['kode_st_pilgub_sekretaris'] ?? 'ST-SEK-PILGUB');
        } elseif ($jenisSt == 'pilbup') {
            $tampilkanBulan = !empty($pengaturan['kode_bulan_pilbup']);
            $kode = ($penandatangan == 'ketua')
                ? ($pengaturan['kode_st_pilbup_ketua'] ?? 'ST-KETUA-PILBUP')
                : ($pengaturan['kode_st_pilbup_sekretaris'] ?? 'ST-SEK-PILBUP');
        }

        $bulanRomawi = $this->toRomawi((int)date('m'));
        $tahun = date('Y');

        // Ambil nomor terakhir berdasarkan jenis ST pada tahun berjalan
        $last = $this->suratTugasModel
            ->where('jenis_st', strtoupper($jenisSt))
            ->groupStart()
                ->where('YEAR(tanggal_ditandatangani)', (int) $tahun)
                ->orWhere('YEAR(tanggal_berangkat)', (int) $tahun)
            ->groupEnd()
            ->orderBy('id', 'desc')
            ->first();

        $nomorUrut = 1;
        if ($last && preg_match('/^(\d+)/', $last['nomor'], $match)) {
            $nomorUrut = (int)$match[1] + 1;
        }

        $nomorUrutFormatted = str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);
        $format = $nomorUrutFormatted . '/' . $kode;
        if ($tampilkanBulan) {
            $format .= '/' . $bulanRomawi;
        }
        $format .= '/' . $tahun;

        return $this->response->setJSON(['format' => $format]);
    }

    private function toRomawi($bulan)
    {
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $romawi[$bulan] ?? '';
    }

    private function getPengaturanSuratTugasError($pengaturan)
    {
        if (!$pengaturan) {
            return 'Pengaturan surat tugas belum tersedia. Silakan isi menu Pengaturan terlebih dahulu.';
        }

        $required = [
            'ketua_id' => 'Ketua',
            'sekretaris_id' => 'Sekretaris',
            'ppkom_apbn_id' => 'PPKom APBN',
            'ppkom_pilgub_id' => 'PPKom Pilgub',
            'ppkom_pilbup_id' => 'PPKom Pilbup',
            'bendahara_apbn_id' => 'Bendahara APBN',
            'bendahara_pilgub_id' => 'Bendahara Pilgub',
            'bendahara_pilbup_id' => 'Bendahara Pilbup',
            'kode_st_apbn_ketua' => 'Kode ST APBN Ketua',
            'kode_st_apbn_sekretaris' => 'Kode ST APBN Sekretaris',
            'kode_st_pilgub_ketua' => 'Kode ST Pilgub Ketua',
            'kode_st_pilgub_sekretaris' => 'Kode ST Pilgub Sekretaris',
            'kode_st_pilbup_ketua' => 'Kode ST Pilbup Ketua',
            'kode_st_pilbup_sekretaris' => 'Kode ST Pilbup Sekretaris',
            'kode_spd_apbn' => 'Kode SPD APBN',
            'kode_spd_pilgub' => 'Kode SPD Pilgub',
            'kode_spd_pilbup' => 'Kode SPD Pilbup',
            'kode_lk_apbn' => 'Kode LK APBN',
            'kode_lk_pilgub' => 'Kode LK Pilgub',
            'kode_lk_pilbup' => 'Kode LK Pilbup',
        ];

        $missing = [];
        foreach ($required as $key => $label) {
            $value = $pengaturan[$key] ?? null;
            if ($value === null || trim((string) $value) === '') {
                $missing[] = $label;
            }
        }

        if (!empty($missing)) {
            return 'Pengaturan surat tugas belum lengkap. Lengkapi dahulu: ' . implode(', ', $missing) . '.';
        }

        return null;
    }

    public function create()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $pengaturan = $this->pengaturanSTModel->find(1);
        $pengaturanError = $this->getPengaturanSuratTugasError($pengaturan);
        if ($pengaturanError !== null) {
            return redirect()->to('/pengaturan-surattugas')->with('error', $pengaturanError);
        }

        $pengaturanAplikasi = $this->pengaturanAplikasiModel->find(1);
        $namaKota = $pengaturanAplikasi['nama_kota'] ?? '';

        $pegawaiModel = $this->pegawaiModel;

        $penandatangan = [
            'ketua' => $pegawaiModel->find($pengaturan['ketua_id']),
            'plt_ketua' => $pegawaiModel->find($pengaturan['plt_ketua_id']),
            'plh_ketua' => $pegawaiModel->find($pengaturan['plh_ketua_id']),
            'sekretaris' => $pegawaiModel->find($pengaturan['sekretaris_id']),
            'plt_sekretaris' => $pegawaiModel->find($pengaturan['plt_sekretaris_id']),
            'plh_sekretaris' => $pegawaiModel->find($pengaturan['plh_sekretaris_id']),
        ];

    $semuaPegawai = $this->pegawaiModel->getWithRelations();

    $pegawaiByKelompok = [];
    foreach ($semuaPegawai as $p) {
        // jabatan + unit sudah dibawa dari getWithRelations
        $p['jabatan'] = $p['nama_jabatan'] ?? '-';
        $p['unit_kerja'] = $p['nama_unit'] ?? '-';

        $kelompok = strtolower($p['kelompok'] ?? 'lainnya');
        $pegawaiByKelompok[$kelompok][] = $p;
    }

       
        $data = [
            'title' => 'Buat Surat Tugas Perjadin',
            'pegawai' => $pegawaiByKelompok,
            'menimbang' => $this->menimbangModel->findAll(),
            'penandatangan' => $penandatangan,
            'nama_kota' => $namaKota
        ];

        return view('Modules\Perjadin\Views\form_st', $data);
    }

    public function store()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $pengaturan = $this->pengaturanSTModel->find(1);
        $pengaturanError = $this->getPengaturanSuratTugasError($pengaturan);
        if ($pengaturanError !== null) {
            return redirect()->to('/pengaturan-surattugas')->with('error', $pengaturanError);
        }

        $data = $this->request->getPost();

        $this->suratTugasModel->insert([
            'nomor'               => $data['nomor'],
            'jenis_st'            => $data['jenis_st'],
            'jenis_penandatangan' => $data['jenis_penandatangan'],
            'status_jabatan_penandatangan' => strtolower(trim($data['status_jabatan_penandatangan'])),
            'nama_penandatangan'  => $data['nama_penandatangan'],
            'tanggal_ditandatangani' => $data['tanggal_ditandatangani'],
            'tempat_ttd'          => $data['tempat_ttd'],
            'dasar'               => $data['dasar'],
            'keperluan'           => $data['keperluan'],
            'tanggal_berangkat'   => $data['tanggal_berangkat'],
            'tanggal_pulang'      => $data['tanggal_pulang']
        ]);

        $idSurat = $this->suratTugasModel->getInsertID();
        // Simpan pegawai
        if (!empty($data['pegawai_ids'])) {
            foreach ($data['pegawai_ids'] as $pegawaiId) {
                $this->pegawaiSTModel->insert([
                    'surat_tugas_id' => $idSurat,    
                    'pegawai_id'     => $pegawaiId
                ]);
            }
        }

        // Simpan lokasi
        if (!empty($data['lokasi']['nama_lokasi'])) {
            $namaList   = $data['lokasi']['nama_lokasi'];
            $alamatList = $data['lokasi']['alamat_lokasi'];
            $kotaList   = $data['lokasi']['kota_lokasi'];

            foreach ($namaList as $i => $nama) {
                $this->lokasiSTModel->insert([
                    'surat_tugas_id' => $idSurat,
                    'nama_lokasi'    => $nama,
                    'alamat_lokasi'  => $alamatList[$i] ?? null,
                    'kota_lokasi'    => $kotaList[$i] ?? null
                ]);
            }
        }

        return redirect()->to('/perjadin')->with('success', 'Surat Tugas berhasil disimpan.');
    }

    public function edit($id)
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $surat = $this->suratTugasModel->getByIdWithRelations($id);

        if (!$surat) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data surat tidak ditemukan.');
        }

        $pengaturan = $this->pengaturanSTModel->find(1);
        $pengaturanAplikasi = $this->pengaturanAplikasiModel->find(1);
        $namaKota = $pengaturanAplikasi['nama_kota'] ?? '';

        $jenisPenandatangan = $surat['jenis_penandatangan'];
        $statusTersimpan = $surat['status_jabatan_penandatangan'];

        $mapping = [];
        if ($jenisPenandatangan === 'ketua') {
            $mapping = [
                'Ketua' => $pengaturan['ketua_id'],
                'Plt. Ketua' => $pengaturan['plt_ketua_id'],
                'Plh. Ketua' => $pengaturan['plh_ketua_id'],
            ];
        } elseif ($jenisPenandatangan === 'sekretaris') {
            $mapping = [
                'Sekretaris' => $pengaturan['sekretaris_id'],
                'Plt. Sekretaris' => $pengaturan['plt_sekretaris_id'],
                'Plh. Sekretaris' => $pengaturan['plh_sekretaris_id'],
            ];
        }

        $opsiPenandatangan = [];
        foreach ($mapping as $label => $id) {
            $pegawai = $this->pegawaiModel->find($id);
            if ($pegawai) {
                $opsiPenandatangan[$label] = [
                    'nama'  => $pegawai['nama']
                ];
            }
        }

        // Filter pegawai berdasarkan jenis penandatangan
        $kelompok = $jenisPenandatangan === 'ketua' ? 'komisioner' : 'sekretariat';

        // MENGGUNAKAN METODE BARU
        $pegawaiFiltered = $this->pegawaiModel->getWithRelations(null, $kelompok);



        // Tandai pegawai yang sudah dipilih
        $pegawaiTerpilih = array_column($surat['pegawai'], 'id');

        $data = [
            'title' => 'Edit Surat Tugas Perjadin',
            'surat' => $surat,
            'pegawai' => $pegawaiFiltered,
            'pegawai_terpilih' => $pegawaiTerpilih,
            'opsi_penandatangan' => $opsiPenandatangan,
            'status_terpilih' => $statusTersimpan,
            'nama_kota' => $namaKota
        ];

        return view('Modules\Perjadin\Views\edit', $data);
    }


    public function update($id)
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $surat = $this->suratTugasModel->find($id);
        if (!$surat) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data surat tidak ditemukan.');
        }

        $data = $this->request->getPost();

        // Update data utama surat
        $this->suratTugasModel->update($id, [
            'nomor'                     => $data['nomor'], // tetap readonly di form
            'jenis_st'                 => $data['jenis_st'], // readonly
            'jenis_penandatangan'      => $data['jenis_penandatangan'], // readonly
            'status_jabatan_penandatangan' => $data['status_jabatan_penandatangan'],
            'nama_penandatangan'       => $data['nama_penandatangan'],
            'tanggal_ditandatangani'   => $data['tanggal_ditandatangani'],
            'tempat_ttd'               => $data['tempat_ditandatangani'],
            'dasar'                    => $data['dasar'],
            'keperluan'                => $data['keperluan'],
            'tanggal_berangkat'        => $data['tanggal_berangkat'],
            'tanggal_pulang'           => $data['tanggal_pulang']
        ]);

        // Update lokasi: hapus lalu insert ulang
        $this->lokasiSTModel->where('surat_tugas_id', $id)->delete();

        if (!empty($data['lokasi']['nama_lokasi'])) {
            $namaList   = $data['lokasi']['nama_lokasi'];
            $alamatList = $data['lokasi']['alamat_lokasi'];
            $kotaList   = $data['lokasi']['kota_lokasi'];

            foreach ($namaList as $i => $nama) {
                $this->lokasiSTModel->insert([
                    'surat_tugas_id' => $id,
                    'nama_lokasi'    => $nama,
                    'alamat_lokasi'  => $alamatList[$i] ?? null,
                    'kota_lokasi'    => $kotaList[$i] ?? null
                ]);
            }
        }

        // Update pegawai: hapus lalu insert ulang
        $pegawaiIdsBaru = [];
        $this->pegawaiSTModel->where('surat_tugas_id', $id)->delete();

        if (!empty($data['pegawai_ids'])) {
            foreach ($data['pegawai_ids'] as $pegawaiId) {
                $pegawaiIdsBaru[] = (int) $pegawaiId;
                $this->pegawaiSTModel->insert([
                    'surat_tugas_id' => $id,
                    'pegawai_id'     => $pegawaiId
                ]);
            }
        }

        // Sinkronisasi SPD: hapus SPD pegawai yang sudah tidak menjadi personil surat tugas
        $spdCleanup = $this->spdModel->where('surat_tugas_id', $id);
        if (!empty($pegawaiIdsBaru)) {
            $spdCleanup->whereNotIn('pegawai_id', $pegawaiIdsBaru)->delete();
        } else {
            $spdCleanup->delete();
        }

        return redirect()->to('/perjadin')->with('success', 'Data surat tugas berhasil diperbarui.');
    }

    public function delete($id)
    {
        $surat = $this->suratTugasModel->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data surat tugas tidak ditemukan.');
        }
        if (!$this->canDeleteSuratTugas((int) $id)) {
            return redirect()->to('/perjadin')->with('error', 'Akses ditolak untuk menghapus surat tugas ini.');
        }

        $spdModel = new \Modules\Perjadin\Models\SpdModel();
        $spd = $spdModel->where('surat_tugas_id', $id)->first();

        if ($spd) {
            return redirect()->back()->with('error', 'Surat tugas tidak dapat dihapus karena masih terkait dengan SPD.');
        }

        // Hapus berkas SPJ jika ada
        $berkasList = $this->berkasModel->where('surat_tugas_id', (int) $id)->findAll();
        foreach ($berkasList as $b) {
            $bPath = FCPATH . 'uploads/perjadin_berkas/' . ($b['nama_file'] ?? '');
            if (!empty($b['nama_file']) && is_file($bPath)) {
                @unlink($bPath);
            }
        }
        $this->berkasModel->where('surat_tugas_id', (int) $id)->delete();

        // Hapus pegawai dan lokasi terlebih dahulu
        $this->pegawaiSTModel->where('surat_tugas_id', $id)->delete();
        $this->lokasiSTModel->where('surat_tugas_id', $id)->delete();

        // Hapus surat tugas
        $this->suratTugasModel->delete($id);

        return redirect()->to('/perjadin')->with('success', 'Surat tugas berhasil dihapus.');
    }

    private function canDeleteSuratTugas(int $suratId): bool
    {
        if ((string) (session('level') ?? '') === 'admin') {
            return true;
        }

        return $this->isPegawaiDitugaskan($suratId);
    }

    public function cetakPDF($id)
    {
        helper(['Modules\Core\Helpers\text']);

        $suratTugasModel = $this->suratTugasModel;
        
        $st = $suratTugasModel->getDetail($id); 

        if (!$st) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Surat tugas tidak ditemukan');
        }

        $jenisTtd = strtolower((string) ($this->request->getGet('ttd') ?? 'manual'));
        $ttdDigital = ($jenisTtd === 'digital');

        // Ambil semua data dari array $st
        $template           = $st['menimbang'];
        $dasar_st           = $st['dasar'];
        $perihal_st         = $st['keperluan'];
        $masa_tugas         = $st['lama'];
        $tgl_berangkat      = $st['tanggal_berangkat'];
        $tgl_kembali        = $st['tanggal_kembali'];
        $tgl_st             = $st['tanggal_st'];
        $nomor_st           = $st['nomor_st'];
        $kabkota            = $st['kabkota'];
        $alamat             = $st['alamat'];
        $email              = $st['email'];
        $website            = $st['website'];
        $ibukota            = $st['nama_kota'];
        $jabatan_ttd        = $st['jabatan_ttd'];
        $status_jabatan_ttd = $st['status_jabatan_ttd'];
        $instansi           = 'Komisi Pemilihan Umum';
        $nama_ttd           = $st['nama_ttd'];
        $jenis_st           = $st['jenis_st'];
        $st_personil        = $st['personil'];
        $st_personil_numrows= count($st['personil']);
        $st_lokasi          = $st['lokasi'];
        $st_lokasi_numrows  = count($st['lokasi']);

        // Load PDF Library
        $pdf = new PDFWithFooter('P', 'mm', 'A4', true, 'UTF-8', false);

        // footer kiri opsional
        $pdf->footerLeft = 'Nomor: ' . $nomor_st;

        $pdf->SetMargins(15, 10, 10, true);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);


        // 1. Render bagian utama surat
        ob_start();
        include(ROOTPATH . 'modules/Perjadin/Views/cetak_st.php');
        $html = ob_get_clean();
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');

        // 2. Render bagian penutup - tanpa terpotong halaman
        ob_start();
        include(ROOTPATH . 'modules/Perjadin/Views/cetak_st_penutup.php');
        $penutupHtml = ob_get_clean();

        $startY = $pdf->GetY();
        $pdf->startTransaction();
        $pageBefore = $pdf->getPage();
        $pdf->writeHTML($penutupHtml, true, false, true, false, '');
        $pageAfter = $pdf->getPage();

        if ($pageAfter > $pageBefore) {
            $pdf->rollbackTransaction(true);
            $pdf->AddPage();
            $pdf->writeHTML($penutupHtml, true, false, true, false, '');
        }

        // Bersihkan buffer jika perlu
        if (ob_get_length()) ob_end_clean();

        // Tampilkan
        $pdf->Output('surat_tugas_' . $id . '.pdf', 'I');
        exit;
    }


    public function simpanLaporan()
    {
        $isAjax = $this->request->isAJAX();
        $suratId = (int) $this->request->getPost('surat_tugas_id');
        $isi     = (string) $this->request->getPost('isi_laporan');
        $action  = (string) ($this->request->getPost('action') ?? 'save');

        if (!$suratId) {
            if ($isAjax) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Data tidak valid.',
                ]);
            }
            return redirect()->back()->with('error', 'Data tidak valid.');
        }

        if (!$this->canAksesSuratSebagaiPersonil($suratId)) {
            return $this->denyPerjadinWrite($isAjax);
        }

        if ($action === 'delete') {
            $existing = $this->laporanModel
                ->where('surat_tugas_id', $suratId)
                ->first();

            if ($existing) {
                $this->laporanModel->delete((int) $existing['id']);
            }

            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Laporan berhasil dihapus.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
        }

        $plainText = trim(str_replace("\xc2\xa0", ' ', strip_tags($isi)));
        if ($plainText === '') {
            if ($isAjax) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Isi laporan tidak boleh kosong.',
                ]);
            }
            return redirect()->back()->with('error', 'Isi laporan tidak boleh kosong.');
        }

        $existing = $this->laporanModel
                        ->where('surat_tugas_id', $suratId)
                        ->first();

        $data = [
            'surat_tugas_id' => $suratId,
            'isi_laporan'    => $isi,
            'created_by'     => session('user_id'),
        ];

        if ($existing) {
            $this->laporanModel->update($existing['id'], $data);
        } else {
            $this->laporanModel->insert($data);
        }

        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Laporan berhasil disimpan.',
                'saved_at' => date('H:i:s'),
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return redirect()->back()->with('success', 'Laporan berhasil disimpan.');
    }


    public function cetakLaporan($suratId)
    {
        helper(['tanggal']);

        $tanggalCetak = $this->request->getGet('tanggal') ?? date('Y-m-d');

        $surat = $this->suratTugasModel->getByIdWithRelations($suratId);
        if (!$surat) {
            throw new PageNotFoundException("Surat tidak ditemukan");
        }

        $surat['lama'] = hitungHari(
            $surat['tanggal_berangkat'],
            $surat['tanggal_pulang']
        );

        $laporan = $this->laporanModel
            ->where('surat_tugas_id', $suratId)
            ->first();

        $dokumentasi = $this->dokumentasiModel
            ->where('surat_tugas_id', $suratId)
            ->findAll();

        $pdf = new PDFWithFooter('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->footerLeft = 'Laporan Perjalanan Dinas';
        $pdf->SetMargins(20, 20, 20);
        $pdf->SetAutoPageBreak(true, 25);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        $html = view('Modules\Perjadin\Views\cetak_laporan_perjalanan', [
            'surat'        => $surat,
            'laporan'      => $laporan,
            'tanggalCetak' => formatTanggalIndonesia($tanggalCetak),
            'dokumentasi'  => $dokumentasi,
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Laporan_Perjalanan_'.$suratId.'.pdf', 'I');
        exit;
    }

    // BAGIAN DOKUMENTASI 
    public function uploadDokumentasi($suratId)
    {
        if (!$this->canAksesSuratSebagaiPersonil((int) $suratId)) {
            return $this->denyPerjadinWrite(true);
        }

        $file = $this->request->getFile('file');

        if (!$file) {
            return $this->response->setStatusCode(400)
                ->setJSON([
                    'error'     => 'File tidak ditemukan',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        if (!$file->isValid()) {
            return $this->response->setStatusCode(400)
                ->setJSON([
                    'error'     => $file->getErrorString(),
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        // =========================
        // VALIDASI FILE (ANTI PDF)
        // =========================
        $allowedMime = ['image/jpeg', 'image/png'];
        $allowedExt  = ['jpg', 'jpeg', 'png'];

        if (!in_array($file->getMimeType(), $allowedMime) ||
            !in_array(strtolower($file->getExtension()), $allowedExt)) {

            return $this->response->setStatusCode(400)
                ->setJSON([
                    'error'     => 'Hanya file JPG atau PNG yang diperbolehkan',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
        }

        // =========================
        // SIMPAN FILE
        // =========================
        $tahun = date('Y');
        $bulan = date('m');

        $relativePath = "uploads/perjadin/{$tahun}/{$bulan}/{$suratId}";
        $fullPath     = FCPATH . $relativePath;

        if (!is_dir($fullPath)) {
            mkdir($fullPath, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($fullPath, $newName);

        $this->dokumentasiModel->insert([
            'surat_tugas_id' => $suratId,
            'nama_file'      => "{$tahun}/{$bulan}/{$suratId}/{$newName}",
            'created_at'     => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON([
            'success'   => true,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ]);
    }



    public function hapusDokumentasi($id)
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $data = $this->dokumentasiModel->find($id);

        if ($data) {
            $path = FCPATH . 'uploads/perjadin/' . $data['nama_file'];

            if (file_exists($path)) {
                unlink($path);
            }

            $this->dokumentasiModel->delete($id);
        }

        return redirect()->back()->with('success', 'Dokumentasi dihapus');
    }

    public function uploadBerkas($suratId)
    {
        $suratId = (int) $suratId;
        if (!$this->canAksesSuratSebagaiPersonil($suratId)) {
            return $this->denyPerjadinWrite();
        }

        $surat = $this->suratTugasModel->find($suratId);
        if (!$surat) {
            return redirect()->to('/perjadin')->with('error', 'Surat tugas tidak ditemukan.');
        }

        $kategori = trim((string) $this->request->getPost('kategori'));
        if (!array_key_exists($kategori, SuratTugasBerkasModel::KATEGORI_LABELS)) {
            return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
                ->with('error', 'Kategori berkas tidak valid.');
        }

        $keterangan = trim((string) $this->request->getPost('keterangan'));
        if (mb_strlen($keterangan) > 255) {
            $keterangan = mb_substr($keterangan, 0, 255);
        }

        $files = $this->request->getFileMultiple('berkas');
        if (empty($files)) {
            $single = $this->request->getFile('berkas');
            $files = $single ? [$single] : [];
        }

        $validFiles = [];
        $allowedExt  = ['pdf', 'jpg', 'jpeg', 'png'];
        $allowedMime = ['application/pdf', 'image/jpeg', 'image/png'];
        $maxBytes    = 10 * 1024 * 1024;

        foreach ($files as $file) {
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (!$file->isValid()) {
                return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
                    ->with('error', 'Upload gagal: ' . $file->getErrorString());
            }
            $ext  = strtolower((string) $file->getExtension());
            $mime = strtolower((string) $file->getMimeType());
            if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
                return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
                    ->with('error', 'Format file harus PDF, JPG, JPEG, atau PNG.');
            }
            if ($file->getSize() > $maxBytes) {
                return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
                    ->with('error', 'Ukuran file maksimal 10 MB per file.');
            }
            $validFiles[] = $file;
        }

        if (empty($validFiles)) {
            return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
                ->with('error', 'Pilih minimal 1 file untuk diupload.');
        }

        $targetDir = FCPATH . 'uploads/perjadin_berkas';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $uploadedBy = (int) (session('user_id') ?? 0) ?: null;
        $savedCount = 0;

        foreach ($validFiles as $file) {
            $newName = $file->getRandomName();
            $origName = $file->getClientName();
            $size = (int) $file->getSize();
            $file->move($targetDir, $newName);

            $this->berkasModel->insert([
                'surat_tugas_id' => $suratId,
                'kategori'       => $kategori,
                'keterangan'     => $keterangan !== '' ? $keterangan : null,
                'nama_file'      => $newName,
                'nama_asli'      => $origName,
                'ukuran_file'    => $size,
                'uploaded_by'    => $uploadedBy,
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
            $savedCount++;
        }

        return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
            ->with('success', $savedCount . ' berkas berhasil diupload.');
    }

    public function hapusBerkas($berkasId)
    {
        $berkas = $this->berkasModel->find((int) $berkasId);
        if (!$berkas) {
            return redirect()->back()->with('error', 'Berkas tidak ditemukan.');
        }

        $suratId = (int) ($berkas['surat_tugas_id'] ?? 0);
        if (!$this->canAksesSuratSebagaiPersonil($suratId)) {
            return $this->denyPerjadinWrite();
        }

        $path = FCPATH . 'uploads/perjadin_berkas/' . ($berkas['nama_file'] ?? '');
        if (!empty($berkas['nama_file']) && is_file($path)) {
            @unlink($path);
        }

        $this->berkasModel->delete((int) $berkasId);

        return redirect()->to('/perjadin/view/' . $suratId . '#tabBerkas')
            ->with('success', 'Berkas berhasil dihapus.');
    }


    // BAGIAN MONITORING 
    public function monitoringFilter()
    {
        return view('Modules\Perjadin\Views\monitoring_filter', [
            'title' => 'Monitoring PDJ Bulanan'
        ]);
    }

    public function monitoring()
    {

        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');
        $kelompok = strtolower((string) ($this->request->getGet('kelompok') ?? ''));
        $sumberDana = strtolower((string) ($this->request->getGet('sumber_dana') ?? 'apbn'));
        $tampilkanDetil = (string) $this->request->getGet('tampilkan_detil') === '1';

        if (!in_array($kelompok, ['', 'sekretariat', 'komisioner'], true)) {
            $kelompok = '';
        }
        if (!in_array($sumberDana, ['apbn', 'pilgub', 'pilbup'], true)) {
            $sumberDana = 'apbn';
        }

        if (!$bulan || !$tahun) {
            return redirect()->back();
        }

        $jumlahHari = date('t', strtotime($tahun . '-' . $bulan . '-01'));

        // ======================
        // Ambil data SPD
        // ======================
        $dataSpd = $this->spdModel
            ->select('spd.*, pegawai.nama, pegawai.nip, surat_tugas.tanggal_berangkat')
            ->join('pegawai', 'pegawai.id = spd.pegawai_id')
            ->join('surat_tugas', 'surat_tugas.id = spd.surat_tugas_id')
            ->where('MONTH(surat_tugas.tanggal_berangkat)', $bulan)
            ->where('YEAR(surat_tugas.tanggal_berangkat)', $tahun)
            ->where('surat_tugas.jenis_st', $sumberDana);

        if ($kelompok !== '') {
            $dataSpd->where('pegawai.kelompok', $kelompok);
        }

        $dataSpd = $dataSpd
            ->findAll();

        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.kelompok, jabatan.nama as jabatan_nama, unit_kerja.nama as unit_nama')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.status', 'aktif');

        if ($kelompok !== '') {
            $pegawaiList->where('pegawai.kelompok', $kelompok);
        }

        $pegawaiList = $pegawaiList
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $rekap = [];

        foreach ($pegawaiList as $pg) {
            $rekap[$pg['id']] = [
                'nama' => $pg['nama'],
                'nip'  => $pg['nip'],
                'jabatan' => $pg['jabatan_nama'] ?? '-',
                'unit' => $pg['unit_nama'] ?? '-',
                'hari' => [],
                'spd'  => 0,
                'lk'   => 0
            ];
        }

        foreach ($dataSpd as $row) {
            $pegawaiId = $row['pegawai_id'];
            $tgl = date('j', strtotime($row['tanggal_berangkat']));
            $jenis = strtoupper($row['jenis_formulir']);

            if (!isset($rekap[$pegawaiId])) {
                continue;
            }

            $rekap[$pegawaiId]['hari'][$tgl] = $jenis;

            if ($jenis === 'SPD') $rekap[$pegawaiId]['spd']++;
            if ($jenis === 'LK')  $rekap[$pegawaiId]['lk']++;
        }

        // ======================
        // Hari Libur
        // ======================
        $hariLibur = $this->hariLiburModel
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->findAll();

        $liburTanggal = [];
        foreach ($hariLibur as $hl) {
            $liburTanggal[] = date('j', strtotime($hl['tanggal']));
        }

        // ======================
        // DETAIL PERJALANAN PER PEGAWAI
        // ======================
        $detailRowsBuilder = $this->spdModel
            ->select([
                'spd.id as spd_id',
                'spd.pegawai_id',
                'spd.jenis_formulir',
                'surat_tugas.id as surat_tugas_id',
                'surat_tugas.keperluan',
                'surat_tugas.tanggal_berangkat',
                'surat_tugas.tanggal_pulang',
                'pegawai.nama',
                'pegawai.nip',
                'jabatan.nama as jabatan_nama',
                'unit_kerja.nama as unit_nama',
            ])
            ->join('surat_tugas', 'surat_tugas.id = spd.surat_tugas_id')
            ->join('pegawai', 'pegawai.id = spd.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('MONTH(surat_tugas.tanggal_berangkat)', $bulan)
            ->where('YEAR(surat_tugas.tanggal_berangkat)', $tahun)
            ->where('surat_tugas.jenis_st', $sumberDana);

        if ($kelompok !== '') {
            $detailRowsBuilder->where('pegawai.kelompok', $kelompok);
        }

        $detailRows = $detailRowsBuilder
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->orderBy('surat_tugas.tanggal_berangkat', 'ASC')
            ->findAll();

        $suratIds = array_values(array_unique(array_map(static fn($r) => (int) ($r['surat_tugas_id'] ?? 0), $detailRows)));
        $lokasiBySurat = [];
        if (!empty($suratIds)) {
            $lokasiRows = db_connect()->table('surat_tugas_lokasi')
                ->select('surat_tugas_id, nama_lokasi, kota_lokasi')
                ->whereIn('surat_tugas_id', $suratIds)
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($lokasiRows as $lokasi) {
                $sid = (int) ($lokasi['surat_tugas_id'] ?? 0);
                if ($sid <= 0) {
                    continue;
                }
                $namaLokasi = trim((string) ($lokasi['nama_lokasi'] ?? ''));
                $kotaLokasi = trim((string) ($lokasi['kota_lokasi'] ?? ''));
                $label = trim($namaLokasi . ($kotaLokasi !== '' ? ' (' . $kotaLokasi . ')' : ''));
                if ($label === '') {
                    continue;
                }
                $lokasiBySurat[$sid][] = $label;
            }
        }

        $detailByPegawai = [];
        $detailRowsFlat = [];
        foreach ($detailRows as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            if ($pegawaiId <= 0) {
                continue;
            }

            if (!isset($detailByPegawai[$pegawaiId])) {
                $detailByPegawai[$pegawaiId] = [
                    'nama' => $row['nama'] ?? '-',
                    'nip' => $row['nip'] ?? '-',
                    'jabatan' => $row['jabatan_nama'] ?? '-',
                    'unit' => $row['unit_nama'] ?? '-',
                    'rows' => [],
                ];
            }

            $suratId = (int) ($row['surat_tugas_id'] ?? 0);
            $detailRow = [
                'perihal' => $row['keperluan'] ?? '-',
                'lokasi' => !empty($lokasiBySurat[$suratId]) ? implode('; ', $lokasiBySurat[$suratId]) : '-',
                'rentang_tanggal' => formatTanggalIndonesia($row['tanggal_berangkat'] ?? null) . ' s.d ' . formatTanggalIndonesia($row['tanggal_pulang'] ?? null),
                'jenis_formulir' => strtoupper((string) ($row['jenis_formulir'] ?? '-')),
                'nama' => $row['nama'] ?? '-',
                'nip' => $row['nip'] ?? '-',
                'jabatan' => $row['jabatan_nama'] ?? '-',
                'unit' => $row['unit_nama'] ?? '-',
            ];
            $detailByPegawai[$pegawaiId]['rows'][] = $detailRow;
            $detailRowsFlat[] = $detailRow;
        }

        // ======================
        // GENERATE PDF
        // ======================
        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);

        $pdf->footerLeft = 'Monitoring Perjalanan Dinas';

        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        $html = view('Modules\Perjadin\Views\monitoring_bulanan_pdf', [
            'rekap'        => $rekap,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'jumlahHari'   => $jumlahHari,
            'liburTanggal' => $liburTanggal,
            'kelompok'     => $kelompok,
            'sumberDana'   => $sumberDana,
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');

        if ($tampilkanDetil) {
            $pdf->AddPage('L', 'A4');
            $detailHtml = view('Modules\Perjadin\Views\monitoring_detil_perjalanan_pdf', [
                'bulan' => $bulan,
                'tahun' => $tahun,
                'rows' => $detailRowsFlat,
                'kelompok' => $kelompok,
                'sumberDana' => $sumberDana,
            ]);
            $pdf->writeHTML($detailHtml, true, false, true, false, '');
        }

        $pdf->Output("Monitoring_Perjadin_{$sumberDana}_{$bulan}_{$tahun}.pdf", 'I');
        exit;
    }

    public function monitoring_html()
    {
        $bulan = $this->request->getGet('bulan');
        $tahun = $this->request->getGet('tahun');

        if (!$bulan || !$tahun) {
            return redirect()->back();
        }

        $jumlahHari = date('t', strtotime($tahun . '-' . $bulan . '-01'));

        // ambil semua pegawai (semua tetap tampil)
        $pegawaiList = $this->pegawaiModel
            ->orderBy('nama', 'asc')
            ->findAll();

        // ambil SPD/LK di bulan tsb
        $dataSpd = $this->spdModel
            ->select('spd.*, surat_tugas.tanggal_berangkat')
            ->join('surat_tugas', 'surat_tugas.id = spd.surat_tugas_id')
            ->where('MONTH(surat_tugas.tanggal_berangkat)', $bulan)
            ->where('YEAR(surat_tugas.tanggal_berangkat)', $tahun)
            ->findAll();

        $rekap = [];

        // inisialisasi semua pegawai
        foreach ($pegawaiList as $pg) {

            $rekap[$pg['id']] = [
                'nama' => $pg['nama'],
                'nip'  => $pg['nip'],
                'hari' => [],      // ← WAJIB pakai 'hari'
                'spd'  => 0,
                'lk'   => 0
            ];
        }

        // mapping SPD ke tanggal
        foreach ($dataSpd as $row) {

            $pegawaiId = $row['pegawai_id'];
            $tgl = (int) date('j', strtotime($row['tanggal_berangkat']));
            $jenis = strtoupper($row['jenis_formulir']);

            if (!isset($rekap[$pegawaiId])) continue;

            $rekap[$pegawaiId]['hari'][$tgl] = $jenis;

            if ($jenis === 'SPD') $rekap[$pegawaiId]['spd']++;
            if ($jenis === 'LK')  $rekap[$pegawaiId]['lk']++;
        }

        // HARI LIBUR
        $hariLibur = $this->hariLiburModel
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->findAll();

        $liburTanggal = [];
        foreach ($hariLibur as $hl) {
            $liburTanggal[] = (int) date('j', strtotime($hl['tanggal']));
        }

        return view('Modules\Perjadin\Views\monitoring_bulanan', [
            'rekap'        => $rekap,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'jumlahHari'   => $jumlahHari,
            'liburTanggal' => $liburTanggal
        ]);
    }

    public function agendaSuratTugas()
    {
        helper(['tanggal', 'Modules\Core\Helpers\text']);

        $tglAwal = (string) ($this->request->getGet('tanggal_awal') ?? '');
        $tglAkhir = (string) ($this->request->getGet('tanggal_akhir') ?? '');
        $kelompok = strtolower((string) ($this->request->getGet('kelompok') ?? ''));
        $sumberDana = strtolower((string) ($this->request->getGet('sumber_dana') ?? 'apbn'));
        $format = strtolower((string) ($this->request->getGet('format') ?? 'pdf'));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAwal) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglAkhir)) {
            return redirect()->back()->with('error', 'Periode tanggal wajib diisi.');
        }

        if ($tglAwal > $tglAkhir) {
            return redirect()->back()->with('error', 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.');
        }

        if (!in_array($kelompok, ['', 'sekretariat', 'komisioner'], true)) {
            $kelompok = '';
        }
        if (!in_array($sumberDana, ['apbn', 'pilgub', 'pilbup'], true)) {
            $sumberDana = 'apbn';
        }

        if (!in_array($format, ['pdf', 'excel', 'xlsx', 'xls'], true)) {
            $format = 'pdf';
        }

        $agenda = $this->getAgendaSuratTugasData($tglAwal, $tglAkhir, $kelompok, $sumberDana);

        if (in_array($format, ['excel', 'xlsx', 'xls'], true)) {
            return $this->agendaSuratTugasExcel($agenda, $tglAwal, $tglAkhir, $kelompok, $sumberDana);
        }

        return $this->agendaSuratTugasPdf($agenda, $tglAwal, $tglAkhir, $kelompok, $sumberDana);
    }

    private function getAgendaSuratTugasData(string $tglAwal, string $tglAkhir, string $kelompok = '', string $sumberDana = 'apbn'): array
    {
        $suratBuilder = db_connect()->table('surat_tugas st')
            ->select([
                'st.id',
                'st.nomor',
                'st.jenis_st',
                'st.jenis_penandatangan',
                'st.status_jabatan_penandatangan',
                'st.nama_penandatangan',
                'st.tempat_ttd',
                'st.tanggal_ditandatangani',
                'st.tanggal_berangkat',
                'st.tanggal_pulang',
                'st.keperluan',
                'st.dasar',
            ])
            ->where('st.tanggal_berangkat >=', $tglAwal)
            ->where('st.tanggal_berangkat <=', $tglAkhir)
            ->where('st.jenis_st', $sumberDana);

        if ($kelompok !== '') {
            $suratBuilder
                ->join('surat_tugas_pegawai stpf', 'stpf.surat_tugas_id = st.id', 'inner')
                ->join('pegawai pgf', 'pgf.id = stpf.pegawai_id', 'inner')
                ->where('pgf.kelompok', $kelompok)
                ->groupBy('st.id');
        }

        $suratList = $suratBuilder
            ->orderBy('st.tanggal_berangkat', 'ASC')
            ->orderBy('st.id', 'ASC')
            ->get()
            ->getResultArray();

        if (empty($suratList)) {
            return [
                'surat' => [],
                'personil' => [],
                'lokasi' => [],
            ];
        }

        $suratIds = array_values(array_unique(array_map(static fn(array $row): int => (int) ($row['id'] ?? 0), $suratList)));

        $personilBuilder = db_connect()->table('surat_tugas_pegawai stp')
            ->select([
                'stp.surat_tugas_id',
                'p.nama',
                'p.nip',
                'p.kelompok',
                'j.nama as nama_jabatan',
                'COALESCE(j.urutan, 999) as urutan_jabatan',
                'u.nama as nama_unit',
            ])
            ->join('pegawai p', 'p.id = stp.pegawai_id', 'inner')
            ->join('jabatan j', 'j.id = p.jabatan_id', 'left')
            ->join('unit_kerja u', 'u.id = p.unit_id', 'left')
            ->whereIn('stp.surat_tugas_id', $suratIds);

        if ($kelompok !== '') {
            $personilBuilder->where('p.kelompok', $kelompok);
        }

        $personilRows = $personilBuilder
            ->orderBy('stp.surat_tugas_id', 'ASC')
            ->orderBy('COALESCE(j.urutan, 999)', 'ASC', false)
            ->orderBy('p.nama', 'ASC')
            ->get()
            ->getResultArray();

        $lokasiRows = db_connect()->table('surat_tugas_lokasi')
            ->select('surat_tugas_id, nama_lokasi, alamat_lokasi, kota_lokasi')
            ->whereIn('surat_tugas_id', $suratIds)
            ->orderBy('surat_tugas_id', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $personilMap = [];
        foreach ($personilRows as $personil) {
            $sid = (int) ($personil['surat_tugas_id'] ?? 0);
            if ($sid <= 0) {
                continue;
            }
            $personilMap[$sid][] = $personil;
        }

        $lokasiMap = [];
        foreach ($lokasiRows as $lokasi) {
            $sid = (int) ($lokasi['surat_tugas_id'] ?? 0);
            if ($sid <= 0) {
                continue;
            }
            $lokasiMap[$sid][] = $lokasi;
        }

        foreach ($suratList as &$surat) {
            $sid = (int) ($surat['id'] ?? 0);
            $personils = $personilMap[$sid] ?? [];
            $lokasis = $lokasiMap[$sid] ?? [];

            $surat['lama_hari'] = max(
                0,
                (int) floor((strtotime((string) ($surat['tanggal_pulang'] ?? '')) - strtotime((string) ($surat['tanggal_berangkat'] ?? ''))) / 86400) + 1
            );
            $surat['personil'] = $personils;
            $surat['lokasi'] = $lokasis;

            $surat['personil_text'] = empty($personils)
                ? '-'
                : implode('; ', array_map(
                    static fn(array $p): string => trim((string) ($p['nama'] ?? '-')) . ' (NIP: ' . trim((string) ($p['nip'] ?? '-')) . ')',
                    $personils
                ));

            $surat['lokasi_text'] = empty($lokasis)
                ? '-'
                : implode('; ', array_map(
                    static function (array $l): string {
                        $nama = trim((string) ($l['nama_lokasi'] ?? ''));
                        $alamat = trim((string) ($l['alamat_lokasi'] ?? ''));
                        $kota = trim((string) ($l['kota_lokasi'] ?? ''));
                        $parts = array_values(array_filter([$nama, $alamat, $kota], static fn($v) => $v !== ''));
                        return implode(', ', $parts);
                    },
                    $lokasis
                ));
        }
        unset($surat);

        return [
            'surat' => $suratList,
            'personil' => $personilRows,
            'lokasi' => $lokasiRows,
        ];
    }

    private function agendaSuratTugasPdf(array $agenda, string $tglAwal, string $tglAkhir, string $kelompok = '', string $sumberDana = 'apbn')
    {
        $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetTitle('Agenda Surat Tugas');
        $pdf->SetMargins(8, 15, 8);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->AddPage();

        $html = view('Modules\Perjadin\Views\agenda_surat_tugas_pdf', [
            'agendaSurat' => $agenda['surat'] ?? [],
            'tanggalAwal' => $tglAwal,
            'tanggalAkhir' => $tglAkhir,
            'kelompok' => $kelompok,
            'sumberDana' => $sumberDana,
            'tanggalCetak' => date('Y-m-d'),
            'kota' => app_setting('nama_kota'),
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Agenda_Surat_Tugas_' . date('Ymd_His') . '.pdf', 'I');
        exit;
    }

    private function agendaSuratTugasExcel(array $agenda, string $tglAwal, string $tglAkhir, string $kelompok = '', string $sumberDana = 'apbn')
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Agenda ST');

        $logoPath = FCPATH . 'assets/images/logo.png';
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        $sheet->mergeCells('C1:N1');
        $sheet->setCellValue('C1', 'KOMISI PEMILIHAN UMUM ' . strtoupper((string) app_setting('kabkota')));
        $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);

        $sheet->mergeCells('C2:N2');
        $sheet->setCellValue('C2', 'AGENDA SURAT TUGAS');
        $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(12);

        $sheet->mergeCells('C3:N3');
        $labelKelompok = $kelompok !== '' ? ' | Kelompok: ' . ucfirst($kelompok) : '';
        $sheet->setCellValue('C3', 'Periode: ' . formatTanggalIndonesia($tglAwal) . ' s.d. ' . formatTanggalIndonesia($tglAkhir) . $labelKelompok . ' | Sumber Dana: ' . strtoupper($sumberDana));
        $sheet->getStyle('C3')->getFont()->setBold(true)->setSize(11);

        $startRow = 5;
        $headers = [
            'No',
            'Nomor ST',
            'Jenis ST',
            'Tanggal ST',
            'Tanggal Berangkat',
            'Tanggal Pulang',
            'Lama (Hari)',
            'Perihal',
            'Dasar',
            'Lokasi',
            'Jumlah Personil',
            'Personil',
            'Penandatangan',
            'Status Jabatan TTD',
        ];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $startRow, $header);
            $sheet->getStyle($col . $startRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F4F4F']],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        $row = $startRow + 1;
        $no = 1;
        foreach (($agenda['surat'] ?? []) as $surat) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $surat['nomor'] ?? '-');
            $sheet->setCellValue('C' . $row, strtoupper((string) ($surat['jenis_st'] ?? '-')));
            $sheet->setCellValue('D' . $row, formatTanggalIndonesia($surat['tanggal_ditandatangani'] ?? ''));
            $sheet->setCellValue('E' . $row, formatTanggalIndonesia($surat['tanggal_berangkat'] ?? ''));
            $sheet->setCellValue('F' . $row, formatTanggalIndonesia($surat['tanggal_pulang'] ?? ''));
            $sheet->setCellValue('G' . $row, (int) ($surat['lama_hari'] ?? 0));
            $sheet->setCellValue('H' . $row, $surat['keperluan'] ?? '-');
            $sheet->setCellValue('I' . $row, $surat['dasar'] ?? '-');
            $sheet->setCellValue('J' . $row, $surat['lokasi_text'] ?? '-');
            $sheet->setCellValue('K' . $row, count($surat['personil'] ?? []));
            $sheet->setCellValue('L' . $row, $surat['personil_text'] ?? '-');
            $sheet->setCellValue('M' . $row, $surat['nama_penandatangan'] ?? '-');
            $sheet->setCellValue('N' . $row, $surat['status_jabatan_penandatangan'] ?? '-');

            $sheet->getStyle("A{$row}:N{$row}")->applyFromArray([
                'alignment' => [
                    'wrapText' => true,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP,
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => ($row % 2 === 0) ? 'F6F8FA' : 'FFFFFF'],
                ],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(-1);
            $row++;
        }

        // Sheet personil detail
        $sheetPersonil = $spreadsheet->createSheet();
        $sheetPersonil->setTitle('Detail Personil');
        $sheetPersonil->fromArray(
            ['No', 'Nomor ST', 'Jenis ST', 'Tanggal Berangkat', 'Tanggal Pulang', 'Nama Pegawai', 'NIP', 'Jabatan', 'Unit', 'Kelompok'],
            null,
            'A1'
        );
        $sheetPersonil->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F4F4F']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $detailRow = 2;
        $detailNo = 1;
        $suratIndex = [];
        foreach (($agenda['surat'] ?? []) as $s) {
            $suratIndex[(int) ($s['id'] ?? 0)] = $s;
        }

        foreach (($agenda['personil'] ?? []) as $p) {
            $sid = (int) ($p['surat_tugas_id'] ?? 0);
            $surat = $suratIndex[$sid] ?? null;
            $sheetPersonil->setCellValue('A' . $detailRow, $detailNo++);
            $sheetPersonil->setCellValue('B' . $detailRow, $surat['nomor'] ?? '-');
            $sheetPersonil->setCellValue('C' . $detailRow, strtoupper((string) ($surat['jenis_st'] ?? '-')));
            $sheetPersonil->setCellValue('D' . $detailRow, formatTanggalIndonesia($surat['tanggal_berangkat'] ?? ''));
            $sheetPersonil->setCellValue('E' . $detailRow, formatTanggalIndonesia($surat['tanggal_pulang'] ?? ''));
            $sheetPersonil->setCellValue('F' . $detailRow, $p['nama'] ?? '-');
            $sheetPersonil->setCellValueExplicit('G' . $detailRow, (string) ($p['nip'] ?? '-'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheetPersonil->setCellValue('H' . $detailRow, $p['nama_jabatan'] ?? '-');
            $sheetPersonil->setCellValue('I' . $detailRow, $p['nama_unit'] ?? '-');
            $sheetPersonil->setCellValue('J' . $detailRow, ucfirst((string) ($p['kelompok'] ?? '-')));

            $sheetPersonil->getStyle("A{$detailRow}:J{$detailRow}")->applyFromArray([
                'alignment' => ['wrapText' => true, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $detailRow++;
        }
        foreach (range('A', 'J') as $c) {
            $sheetPersonil->getColumnDimension($c)->setAutoSize(true);
        }

        // Sheet lokasi detail
        $sheetLokasi = $spreadsheet->createSheet();
        $sheetLokasi->setTitle('Detail Lokasi');
        $sheetLokasi->fromArray(
            ['No', 'Nomor ST', 'Tanggal Berangkat', 'Nama Lokasi', 'Alamat Lokasi', 'Kota Lokasi'],
            null,
            'A1'
        );
        $sheetLokasi->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F4F4F']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $lokRow = 2;
        $lokNo = 1;
        foreach (($agenda['lokasi'] ?? []) as $lok) {
            $sid = (int) ($lok['surat_tugas_id'] ?? 0);
            $surat = $suratIndex[$sid] ?? null;
            $sheetLokasi->setCellValue('A' . $lokRow, $lokNo++);
            $sheetLokasi->setCellValue('B' . $lokRow, $surat['nomor'] ?? '-');
            $sheetLokasi->setCellValue('C' . $lokRow, formatTanggalIndonesia($surat['tanggal_berangkat'] ?? ''));
            $sheetLokasi->setCellValue('D' . $lokRow, $lok['nama_lokasi'] ?? '-');
            $sheetLokasi->setCellValue('E' . $lokRow, $lok['alamat_lokasi'] ?? '-');
            $sheetLokasi->setCellValue('F' . $lokRow, $lok['kota_lokasi'] ?? '-');
            $sheetLokasi->getStyle("A{$lokRow}:F{$lokRow}")->applyFromArray([
                'alignment' => ['wrapText' => true, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP],
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            ]);
            $lokRow++;
        }
        foreach (range('A', 'F') as $c) {
            $sheetLokasi->getColumnDimension($c)->setAutoSize(true);
        }

        $filename = 'Agenda_Surat_Tugas_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }




}
