<?php

namespace Modules\SuratMasuk\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\SuratMasuk\Models\SuratMasukModel;
use Modules\SuratMasuk\Models\SuratMasukLampiranModel;
use Modules\SuratMasuk\Models\SuratDisposisiModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\SuratMasuk\Models\NotifikasiModel;
use Modules\User\Models\UserModel;

use Modules\Notifikasi\Services\NotifikasiService;
use CodeIgniter\HTTP\Files\UploadedFile;
use Modules\Core\Services\TandatanganCanvasService;

use Modules\Core\Libraries\PDFWithFooter;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class SuratMasuk extends BaseController
{
    protected $suratMasukModel;
    protected $pegawaiModel;
    protected $lampiranModel;
    protected $tandatanganCanvasService;

    public function __construct()
    {
        $this->suratMasukModel = new SuratMasukModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->disposisiModel = new SuratDisposisiModel();
        $this->notifikasiModel = new notifikasiModel();
        $this->userModel = new UserModel();
        $this->lampiranModel = new SuratMasukLampiranModel();
        $this->tandatanganCanvasService = new TandatanganCanvasService();
    }

    public function index()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $keyword = $this->request->getGet('q');
        $currentLevel = (string) (session('level') ?? '');
        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $canViewRahasia = $this->canViewRahasia($currentLevel, $currentPegawaiId);

        // Ambil no agenda terakhir
        $lastAgenda = $this->suratMasukModel
            ->orderBy('id', 'DESC')
            ->select('no_agenda')
            ->first();

        // Ambil daftar tahun unik
        $tahunList = $this->suratMasukModel
            ->select('YEAR(tanggal_diterima) as tahun')
            ->groupBy('YEAR(tanggal_diterima)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        // Query dasar: filter tahun
        $query = $this->suratMasukModel
            ->where('YEAR(tanggal_diterima)', $tahun);

        // Jika bulan bukan "all", filter bulan juga
        if ($bulan !== 'all') {
            $query->where('MONTH(tanggal_diterima)', $bulan);
        }

        // Jika ada pencarian
        if ($keyword) {
            $keywords = explode(' ', $keyword);
            foreach ($keywords as $k) {
                $query->groupStart()
                    ->like('pengirim', $k)
                    ->orLike('perihal', $k)
                    ->orLike('nomor_surat', $k)
                    ->orLike('tags', $k)
                    ->groupEnd();
            }
        }

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $surat = $query
                ->orderBy('no_agenda', 'DESC')
                ->orderBy('tanggal_diterima', 'DESC')
                ->orderBy('id', 'DESC')
                ->paginate(10, 'default');

        // =========================
        // PENANDATANGAN (UNTUK CETAK)
        // =========================
        $penandatanganList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            // ->orderBy('jabatan.urutan', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $totalSemua = (int) (clone $this->suratMasukModel)->countAllResults();
        $totalTahun = (int) (clone $this->suratMasukModel)
            ->where('YEAR(tanggal_diterima)', $tahun)
            ->countAllResults();

        $queryBulan = (clone $this->suratMasukModel)
            ->where('YEAR(tanggal_diterima)', $tahun);
        if ($bulan !== 'all') {
            $queryBulan->where('MONTH(tanggal_diterima)', $bulan);
        }
        $totalBulan = (int) $queryBulan->countAllResults();

        $tahunAwalRow = (clone $this->suratMasukModel)
            ->select('MIN(YEAR(tanggal_diterima)) AS tahun_awal')
            ->where('tanggal_diterima IS NOT NULL', null, false)
            ->where('YEAR(tanggal_diterima) >', 0)
            ->first();
        $tahunAwal = !empty($tahunAwalRow['tahun_awal']) ? (int) $tahunAwalRow['tahun_awal'] : null;

        $data = [
            'title'        => 'Surat Masuk',
            'surat'        => $surat,
            'pager'        => $this->suratMasukModel->pager,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'bulanIni'     => date('m'),
            'bulanList'    => $bulanList,
            'tahunList'    => $tahunList,
            'lastAgenda'   => $lastAgenda['no_agenda'] ?? '-',
            'keyword'      => $keyword,
            'penandatanganList' => $penandatanganList,
            'canViewRahasia' => $canViewRahasia,
            'stats' => [
                'total_semua' => $totalSemua,
                'tahun_awal'  => $tahunAwal,
                'total_tahun' => $totalTahun,
                'total_bulan' => $totalBulan,
            ],

        ];

        return view('Modules\SuratMasuk\Views\index', $data);
    }

    /* =====================================================
     * STORE (SURAT + LAMPIRAN)
     * ===================================================== */
    public function store()
    {
        if ((string) (session('level') ?? '') !== 'admin' && !has_legacy_operator_access() && !has_app_role('operator_surat_masuk')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki role Operator Surat Masuk.');
        }

        $allowedSifat = ['Rahasia', 'Penting', 'Segera', 'Biasa'];
        $sifatSurat = $this->request->getPost('sifat_surat');
        if (!in_array($sifatSurat, $allowedSifat, true)) {
            $sifatSurat = 'Biasa';
        }

        $rules = [
            'no_agenda'        => 'required',
            'pengirim'         => 'required',
            'perihal'          => 'required',
            'nomor_surat'      => 'required',
            'tanggal_surat'    => 'required|valid_date',
            'tanggal_diterima' => 'required|valid_date',
            'tags'             => 'required',
            'sifat_surat'      => 'required|in_list[Rahasia,Penting,Segera,Biasa]',
            'berkas'           => 'uploaded[berkas]|ext_in[berkas,pdf]',
            'lampiran.*'       => 'permit_empty|ext_in[lampiran,pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $noAgenda = trim((string) $this->request->getPost('no_agenda'));
        $tglDiterima = (string) $this->request->getPost('tanggal_diterima');
        if ($this->isNoAgendaExistsInYear($noAgenda, $tglDiterima)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor register sudah digunakan pada tahun yang sama.');
        }

        $tahun = date('Y', strtotime($tglDiterima));
        $bulan = date('m', strtotime($tglDiterima));

        /* =====================================================
        * STEP 1 — SIMPAN DATA SURAT (DAPATKAN ID)
        * ===================================================== */
        $this->suratMasukModel->insert([
            'no_agenda'        => $noAgenda,
            'pengirim'         => $this->request->getPost('pengirim'),
            'perihal'          => $this->request->getPost('perihal'),
            'nomor_surat'      => $this->request->getPost('nomor_surat'),
            'tanggal_surat'    => $this->request->getPost('tanggal_surat'),
            'tanggal_diterima' => $tglDiterima,
            'tags'             => $this->request->getPost('tags'),
            'sifat_surat'      => $sifatSurat,
            'created_by'       => session('pegawai_id'),
        ]);

        $suratId = $this->suratMasukModel->getInsertID();

        /* =====================================================
        * STEP 2 — BUAT FOLDER ID
        * ===================================================== */
        $path = FCPATH . "uploads/surat_masuk/{$tahun}/{$bulan}/{$suratId}";
        if (!is_dir($path)) {
            if (!@mkdir($path, 0777, true) && !is_dir($path)) {
                throw new \RuntimeException('Folder upload tidak writable: ' . $path);
            }
        }

        /* =====================================================
        * STEP 3 — SURAT UTAMA
        * ===================================================== */
        $fileUtama = $this->request->getFile('berkas');
        $extUtama  = $fileUtama->getExtension();

        $namaUtama = $this->buildSuratUtamaFilename(
            'SM',
            (int) $suratId,
            (string) $this->request->getPost('perihal'),
            (string) $extUtama
        );
        $fileUtama->move($path, $namaUtama);

        $this->suratMasukModel->update($suratId, [
            'berkas' => "{$tahun}/{$bulan}/{$suratId}/{$namaUtama}",
        ]);

        /* =====================================================
        * STEP 4 — LAMPIRAN
        * ===================================================== */
        $files = $this->request->getFiles();

        if (!empty($files['lampiran'])) {
            $no = 1;
            foreach ($files['lampiran'] as $lampiran) {

                if (!$lampiran->isValid()) continue;

                $ext = $lampiran->getExtension();
                $namaLampiran = $this->buildLampiranFilename(
                    'SM',
                    (int) $suratId,
                    $no,
                    (string) pathinfo($lampiran->getClientName() ?? '', PATHINFO_FILENAME),
                    (string) $ext
                );
                $lampiran->move($path, $namaLampiran);

                $this->lampiranModel->insert([
                    'surat_masuk_id' => $suratId,
                    'nama_file'      => $namaLampiran,
                    'file_path'      => "{$tahun}/{$bulan}/{$suratId}/{$namaLampiran}",
                    'ekstensi'       => $ext,
                    'ukuran'         => $lampiran->getSize(),
                ]);

                $no++;
            }
        }

        return redirect()->back()->with('success', 'Surat masuk berhasil disimpan.');
    }



    /* =====================================================
     * UPDATE (TAMBAH LAMPIRAN BARU)
     * ===================================================== */
    public function update($id)
    {
        $surat = $this->suratMasukModel->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if (!$this->canManageSurat($surat)) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengubah surat ini.');
        }

        $allowedSifat = ['Rahasia', 'Penting', 'Segera', 'Biasa'];
        $sifatSurat = $this->request->getPost('sifat_surat');
        if (!in_array($sifatSurat, $allowedSifat, true)) {
            $sifatSurat = ($surat['sifat_surat'] ?? 'Biasa');
        }

        $noAgenda = trim((string) $this->request->getPost('no_agenda'));
        $tglDiterima = (string) $this->request->getPost('tanggal_diterima');
        if ($this->isNoAgendaExistsInYear($noAgenda, $tglDiterima, (int) $id)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor register sudah digunakan pada tahun yang sama.');
        }

        $data = [
            'no_agenda'        => $noAgenda,
            'pengirim'         => $this->request->getPost('pengirim'),
            'perihal'          => $this->request->getPost('perihal'),
            'nomor_surat'      => $this->request->getPost('nomor_surat'),
            'tanggal_surat'    => $this->request->getPost('tanggal_surat'),
            'tanggal_diterima' => $tglDiterima,
            'tags'             => $this->request->getPost('tags'),
            'sifat_surat'      => $sifatSurat,
        ];

        $tahun = date('Y', strtotime($tglDiterima));
        $bulan = date('m', strtotime($tglDiterima));

        $path = FCPATH . "uploads/surat_masuk/{$tahun}/{$bulan}/{$id}";
        if (!is_dir($path)) {
            if (!@mkdir($path, 0777, true) && !is_dir($path)) {
                throw new \RuntimeException('Folder upload tidak writable: ' . $path);
            }
        }

        /* =====================================================
        * SURAT UTAMA (OVERWRITE)
        * ===================================================== */
        $fileUtama = $this->request->getFile('berkas');
        if ($fileUtama && $fileUtama->isValid()) {
            if (!empty($surat['berkas'])) {
                $oldMain = FCPATH . 'uploads/surat_masuk/' . ltrim((string) $surat['berkas'], '/');
                if (is_file($oldMain)) {
                    unlink($oldMain);
                }
            }

            $ext = $fileUtama->getExtension();
            $namaUtama = $this->buildSuratUtamaFilename(
                'SM',
                (int) $id,
                (string) $data['perihal'],
                (string) $ext
            );

            $fileUtama->move($path, $namaUtama);

            $data['berkas'] = "{$tahun}/{$bulan}/{$id}/{$namaUtama}";
        }

        $this->suratMasukModel->update($id, $data);

        /* =====================================================
        * LAMPIRAN (LANJUT NOMOR)
        * ===================================================== */
        $files = $this->request->getFiles();

        if (!empty($files['lampiran'])) {

            $lastLampiran = $this->lampiranModel
                ->select('nama_file')
                ->where('surat_masuk_id', $id)
                ->orderBy('id', 'DESC')
                ->first();

            $startNo = 1;
            if ($lastLampiran && preg_match('/_lampiran_(\d+)/', $lastLampiran['nama_file'], $m)) {
                $startNo = ((int)$m[1]) + 1;
            }

            $no = $startNo;

            foreach ($files['lampiran'] as $lampiran) {

                if (!$lampiran->isValid()) continue;

                $ext = $lampiran->getExtension();
                $namaLampiran = $this->buildLampiranFilename(
                    'SM',
                    (int) $id,
                    $no,
                    (string) pathinfo($lampiran->getClientName() ?? '', PATHINFO_FILENAME),
                    (string) $ext
                );
                $lampiran->move($path, $namaLampiran);

                $this->lampiranModel->insert([
                    'surat_masuk_id' => $id,
                    'nama_file'      => $namaLampiran,
                    'file_path'      => "{$tahun}/{$bulan}/{$id}/{$namaLampiran}",
                    'ekstensi'       => $ext,
                    'ukuran'         => $lampiran->getSize(),
                ]);

                $no++;
            }
        }

        return redirect()->back()->with('success', 'Surat masuk berhasil diperbarui.');
    }

    private function buildSuratUtamaFilename(string $prefix, int $id, string $subject, string $ext): string
    {
        $slug = $this->slugifyFilenamePart($subject, 40);
        $ts = date('YmdHis');
        return "{$prefix}_{$id}_{$slug}_{$ts}.{$ext}";
    }

    private function buildLampiranFilename(string $prefix, int $id, int $urut, string $sourceName, string $ext): string
    {
        $slug = $this->slugifyFilenamePart($sourceName, 32);
        $ts = date('YmdHis');
        return "{$prefix}_{$id}_lampiran_{$urut}_{$slug}_{$ts}.{$ext}";
    }

    private function slugifyFilenamePart(string $value, int $maxLength = 40): string
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/i', '-', $value) ?? '';
        $value = trim($value, '-');

        if ($value === '') {
            return 'dokumen';
        }

        if (strlen($value) > $maxLength) {
            $value = rtrim(substr($value, 0, $maxLength), '-');
        }

        return $value !== '' ? $value : 'dokumen';
    }

    private function isNoAgendaExistsInYear(string $noAgenda, string $tanggalDiterima, ?int $excludeId = null): bool
    {
        $noAgenda = trim($noAgenda);
        if ($noAgenda === '' || $tanggalDiterima === '') {
            return false;
        }

        $year = date('Y', strtotime($tanggalDiterima));
        if (!$year) {
            return false;
        }

        $builder = $this->suratMasukModel
            ->where('no_agenda', $noAgenda)
            ->where('YEAR(tanggal_diterima)', (int) $year);

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    
    /* =====================================================
     * HAPUS LAMPIRAN
     * ===================================================== */
    public function hapusLampiran($id)
    {
        $lampiran = $this->lampiranModel->find($id);
        if (!$lampiran) {
            return redirect()->back()->with('error', 'Lampiran tidak ditemukan.');
        }

        $surat = $this->suratMasukModel->find((int) ($lampiran['surat_masuk_id'] ?? 0));
        if (!$surat) {
            return redirect()->back()->with('error', 'Surat induk lampiran tidak ditemukan.');
        }
        if (!$this->canManageSurat($surat)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus lampiran ini.');
        }

        $path = FCPATH . 'uploads/surat_masuk/' . $lampiran['file_path'];
        if (file_exists($path)) unlink($path);

        $this->lampiranModel->delete($id);
        return redirect()->back()->with('success', 'Lampiran berhasil dihapus.');
    }

    /* =====================================================
     * DELETE SURAT (AUTO CASCADE LAMPIRAN)
     * ===================================================== */
    public function delete($id)
    {
        $surat = $this->suratMasukModel->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if (!$this->canManageSurat($surat)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus surat ini.');
        }

        $lampiran = $this->lampiranModel
            ->where('surat_masuk_id', $id)
            ->findAll();

        foreach ($lampiran as $l) {
            $p = FCPATH . 'uploads/surat_masuk/' . $l['file_path'];
            if (file_exists($p)) unlink($p);
        }

        $fileUtama = FCPATH . 'uploads/surat_masuk/' . $surat['berkas'];
        if (file_exists($fileUtama)) unlink($fileUtama);

        $this->disposisiModel->where('surat_masuk_id', (int) $id)->delete();
        $this->suratMasukModel->delete($id);

        return redirect()->back()->with('success', 'Surat masuk berhasil dihapus.');
    }

    public function detil($id)
    {
        $surat = $this->suratMasukModel
            ->select('
                surat_masuk.*,
                pegawai.nama AS nama_pembuat
            ')
            ->join('pegawai', 'pegawai.id = surat_masuk.created_by', 'left')
            ->where('surat_masuk.id', $id)
            ->first();

        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Surat tidak ditemukan');
        }

        $currentLevel = (string) (session('level') ?? '');
        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $canViewRahasia = $this->canViewRahasia($currentLevel, $currentPegawaiId);
        if (($surat['sifat_surat'] ?? 'Biasa') === 'Rahasia' && !$canViewRahasia) {
            return redirect()->to('/suratmasuk')->with('error', 'Surat bersifat rahasia hanya dapat diakses pejabat/admin/operator.');
        }

        // Ambil disposisi
        $sessionUserId = (int) (session('user_id') ?? 0);
        if ($sessionUserId > 0) {
            $this->disposisiModel->markSuratReadForUser($sessionUserId, (int) $id);
        }
        $disposisi = $this->disposisiModel->getBySurat($id);

        $sessionPegawaiId = (int) (session('pegawai_id') ?? 0);
        $sessionLevel = (string) (session('level') ?? '');

        // Ambil user + pegawai + jabatan + unit (SIAP VIEW)
        $usersRaw = $this->userModel->findAll();
        $users = [];

        foreach ($usersRaw as $u) {
            if (empty($u['pegawai_id'])) continue;

            $pegawai = $this->pegawaiModel->getWithRelations($u['pegawai_id']);
            if (!$pegawai) continue;

            $users[] = [
                'id'      => $u['id'],
                'pegawai_id' => $u['pegawai_id'],
                'nama'    => $pegawai['nama'],
                'level'   => $u['level'],
                'jabatan' => $pegawai['nama_jabatan'] ?? '-',
                'unit'    => $pegawai['nama_unit'] ?? '-',
            ];
        }

        // Rule hak disposisi:
        // 1) Admin/operator bebas.
        // 2) Pegawai jabatan tertinggi (sekretariat/komisioner) boleh memulai.
        // 3) Pegawai yang menerima disposisi boleh merespon/meneruskan.
        // Untuk pegawai, tujuan tetap dibatasi selevel + bawahan.
        $tujuanDisposisi = [];
        $canDisposisi = false;
        $hasInboxForSurat = ($sessionUserId > 0)
            ? $this->disposisiModel->hasSuratInInbox($sessionUserId, (int) $id)
            : false;
        $isTopInitiator = $this->isTopJabatanInKelompok($sessionPegawaiId);

        if ($sessionLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')) {
            $canDisposisi = true;
            $defaultDariUserId = $sessionUserId;
            $knownUserIds = array_map(static fn(array $u): int => (int) $u['id'], $users);
            if (!in_array($defaultDariUserId, $knownUserIds, true) && !empty($knownUserIds)) {
                $defaultDariUserId = (int) $knownUserIds[0];
            }

            $tujuanDisposisi = $this->getSelevelBawahanUserListByUserId($defaultDariUserId, $defaultDariUserId);
        } elseif ($sessionUserId > 0 && $sessionPegawaiId > 0 && ($hasInboxForSurat || $isTopInitiator)) {
            $canDisposisi = true;
            $tujuanDisposisi = $this->getBawahanSelevelUserList($sessionPegawaiId, $sessionUserId);
        }

        $tujuanDisposisiMap = [];
        if ($canDisposisi && ($sessionLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk'))) {
            foreach ($users as $u) {
                $fromUserId = (int) ($u['id'] ?? 0);
                if ($fromUserId < 1) {
                    continue;
                }
                $list = $this->getSelevelBawahanUserListByUserId($fromUserId, $fromUserId);
                if (($surat['sifat_surat'] ?? 'Biasa') === 'Rahasia') {
                    $list = $this->filterTujuanRahasia($list);
                }
                $tujuanDisposisiMap[$fromUserId] = $list;
            }
        }

        if ($canDisposisi && ($surat['sifat_surat'] ?? 'Biasa') === 'Rahasia') {
            $tujuanDisposisi = $this->filterTujuanRahasia($tujuanDisposisi);
        }

        // Ambil lampiran surat
        $lampiran = $this->lampiranModel
            ->where('surat_masuk_id', $id)
            ->orderBy('id', 'ASC')
            ->findAll();

            
        return view('Modules\SuratMasuk\Views\detil', [
            'title'     => 'Detil Surat Masuk',
            'lampiran'  => $lampiran,
            'surat'     => $surat,
            'disposisi' => $disposisi,
            'users'     => $users,
            'tujuanDisposisi' => $tujuanDisposisi,
            'tujuanDisposisiMap' => $tujuanDisposisiMap,
            'canDisposisi' => $canDisposisi,
            'hasInboxForSurat' => $hasInboxForSurat,
            'isTopInitiator' => $isTopInitiator,
            'userId'    => $sessionUserId,
            'userLevel' => $sessionLevel,
        ]);
    }

    public function disposisi($suratId)
    {
        $currentUserId = (int) (session('user_id') ?? 0);
        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $currentLevel = (string) (session('level') ?? '');

        if ($currentUserId < 1) {
            return redirect()->back()->with('error', 'Sesi pengguna tidak valid.');
        }

        $rules = [
            'ke_user_id' => 'required',
            'catatan'    => 'required|string|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $surat = $this->suratMasukModel->find($suratId);
        if (!$surat) {
            return redirect()->to('/suratmasuk')->with('error', 'Surat tidak ditemukan.');
        }

        $isAdminOperator = $currentLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk');
        $isRahasia = ($surat['sifat_surat'] ?? 'Biasa') === 'Rahasia';
        if ($isRahasia && !$this->canViewRahasia($currentLevel, $currentPegawaiId)) {
            return redirect()->to('/suratmasuk')->with('error', 'Surat bersifat rahasia hanya dapat didisposisikan oleh pejabat/admin/operator.');
        }

        // Admin/operator boleh pilih "dari" secara manual.
        // Pegawai wajib dari dirinya sendiri.
        $dariUserId = $isAdminOperator
            ? (int) ($this->request->getPost('dari_user_id') ?: $currentUserId)
            : $currentUserId;

        $keUserIds  = $this->request->getPost('ke_user_id'); // ARRAY
        $keUserIds = is_array($keUserIds) ? $keUserIds : [$keUserIds];
        $keUserIds = array_values(array_unique(array_filter(array_map('intval', $keUserIds), static fn(int $id): bool => $id > 0 && $id !== $dariUserId)));
        $catatan   = trim((string) $this->request->getPost('catatan'));

        if (mb_strlen($catatan) < 3) {
            return redirect()->back()->withInput()->with('error', 'Catatan disposisi minimal 3 karakter.');
        }

        if (empty($keUserIds)) {
            return redirect()->back()->withInput()->with('error', 'Tujuan disposisi wajib dipilih dan tidak boleh diri sendiri.');
        }

        $hasInboxForSurat = $this->disposisiModel->hasSuratInInbox($currentUserId, (int) $suratId);
        $isTopInitiator = $this->isTopJabatanInKelompok($currentPegawaiId);

        if (!$isAdminOperator && !$hasInboxForSurat && !$isTopInitiator) {
            return redirect()->back()->withInput()->with(
                'error',
                'Anda tidak berhak memulai disposisi. Hanya jabatan tertinggi sekretariat/komisioner atau penerima disposisi yang dapat meneruskan.'
            );
        }

        // Validasi tujuan sesuai hak akses.
        if ($isAdminOperator) {
            $tujuanDisposisi = $this->getSelevelBawahanUserListByUserId($dariUserId, $dariUserId);
        } else {
            if ($currentPegawaiId < 1) {
                return redirect()->back()->withInput()->with('error', 'Akses disposisi hanya untuk pegawai.');
            }
            $tujuanDisposisi = $this->getBawahanSelevelUserList($currentPegawaiId, $currentUserId);
        }

        if ($isRahasia) {
            $tujuanDisposisi = $this->filterTujuanRahasia($tujuanDisposisi);
        }

        $allowedTargetIds = array_map(static fn(array $u): int => (int) $u['id'], $tujuanDisposisi);
        $allowedMap = array_fill_keys($allowedTargetIds, true);
        foreach ($keUserIds as $keUserId) {
            if (!isset($allowedMap[$keUserId])) {
                return redirect()->back()->withInput()->with('error', $isRahasia
                    ? 'Untuk surat Rahasia, disposisi hanya dapat ditujukan kepada pejabat/admin/operator.'
                    : 'Terdapat tujuan disposisi yang tidak valid.');
            }
        }

        $dariUser = $this->userModel->find($dariUserId);
        $notif = new NotifikasiService();
        $insertedCount = 0;

        foreach ($keUserIds as $keUserId) {
            if ($this->disposisiModel->isDuplicateRecent((int) $suratId, $dariUserId, $keUserId, $catatan, 60)) {
                continue;
            }

            $this->disposisiModel->insert([
                'surat_masuk_id' => $suratId,
                'dari_user_id'   => $dariUserId,
                'ke_user_id'     => $keUserId,
                'catatan'        => $catatan,
                'status_baca'    => 'belum',
                'created_at'     => date('Y-m-d H:i:s')
            ]);
            $insertedCount++;

            $keUser = $this->userModel->find($keUserId);
            if ($keUser && !empty($keUser['pegawai_id'])) {
                $notif->kirim(
                    $keUser['pegawai_id'],
                    'Disposisi Baru',
                    'Anda menerima disposisi dari ' . ($dariUser['nama'] ?? $dariUser['username'] ?? 'atasan') .
                    ' terkait surat: ' . $surat['perihal'],
                    'suratmasuk/detil/' . $suratId
                );
            }
        }

        if ($insertedCount === 0) {
            return redirect()->back()->with('error', 'Disposisi yang sama baru saja dikirim.');
        }

        return redirect()->back()->with('success', 'Disposisi berhasil dikirim.');
    }

    private function getSelevelBawahanUserListByUserId(int $sourceUserId, int $excludeUserId): array
    {
        if ($sourceUserId < 1) {
            return [];
        }

        $sourceUser = $this->userModel
            ->select('id, pegawai_id, status')
            ->where('id', $sourceUserId)
            ->where('status', 'aktif')
            ->first();

        if (!$sourceUser || empty($sourceUser['pegawai_id'])) {
            return [];
        }

        return $this->getBawahanSelevelUserList((int) $sourceUser['pegawai_id'], $excludeUserId);
    }

    private function getBawahanSelevelUserList(int $pegawaiId, int $currentUserId): array
    {
        return (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getDisposisiTargetUsers($pegawaiId, $currentUserId);
    }

    private function isTopJabatanInKelompok(int $pegawaiId): bool
    {
        if ($pegawaiId < 1) {
            return false;
        }

        $db = db_connect();
        $current = $db->table('pegawai p')
            ->select('LOWER(p.kelompok) AS kelompok')
            ->where('p.id', $pegawaiId)
            ->where('p.status', 'aktif')
            ->get()
            ->getRowArray();

        if (!$current) {
            return false;
        }

        $kelompok = (string) ($current['kelompok'] ?? '');
        $urutanCurrent = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getMinJabatanUrutan($pegawaiId);

        if (!in_array($kelompok, ['sekretariat', 'komisioner'], true) || $urutanCurrent === null) {
            return false;
        }

        $top = $db->table('pegawai p')
            ->select('MIN(j.urutan) AS min_urutan', false)
            ->join('jabatan j', 'j.id = p.jabatan_id', 'left')
            ->where('LOWER(p.kelompok)', $kelompok)
            ->where('p.status', 'aktif')
            ->get()
            ->getRowArray();

        if (!$top || $top['min_urutan'] === null) {
            return false;
        }

        return (int) $urutanCurrent === (int) $top['min_urutan'];
    }


    public function hapusDisposisi($id)
    {
        $model = $this->disposisiModel;
        $disposisi = $model->find($id);

        if (!$disposisi) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // Cek hak akses: pemilik atau admin/operator
        $currentUserId = session('user_id');
        $currentLevel  = session('level');

        if (
            $disposisi['dari_user_id'] != $currentUserId &&
            $currentLevel !== 'admin' &&
            !has_legacy_operator_access() &&
            !has_app_role('operator_surat_masuk')
        ) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus disposisi ini.');
        }

        $model->delete($id);
        return redirect()->back()->with('success', 'Disposisi berhasil dihapus.');
    }

    private function canViewRahasia(string $level, int $pegawaiId): bool
    {
        if ($level === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')) {
            return true;
        }

        if ($pegawaiId < 1) {
            return false;
        }

        return $this->isPejabat($pegawaiId);
    }

    private function canManageSurat(array $surat): bool
    {
        $currentLevel = (string) (session('level') ?? '');
        if ($currentLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')) {
            return true;
        }

        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $ownerPegawaiId = (int) ($surat['created_by'] ?? 0);

        return $currentPegawaiId > 0 && $ownerPegawaiId > 0 && $currentPegawaiId === $ownerPegawaiId;
    }

    private function isPejabat(int $pegawaiId): bool
    {
        return (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->isPejabatPegawai($pegawaiId);
    }

    private function filterTujuanRahasia(array $tujuanList): array
    {
        if (empty($tujuanList)) {
            return [];
        }

        $userIds = array_values(array_filter(array_map(static fn(array $u): int => (int) ($u['id'] ?? 0), $tujuanList)));
        if (empty($userIds)) {
            return [];
        }

        $users = $this->userModel
            ->select('id, pegawai_id, level')
            ->whereIn('id', $userIds)
            ->findAll();

        $userMap = [];
        foreach ($users as $u) {
            $userMap[(int) $u['id']] = $u;
        }

        return array_values(array_filter($tujuanList, function (array $item) use ($userMap): bool {
            $u = $userMap[(int) ($item['id'] ?? 0)] ?? null;
            if (!$u) {
                return false;
            }
            if (in_array((string) ($u['level'] ?? ''), ['admin', 'operator'], true)) {
                return true;
            }
            return $this->isPejabat((int) ($u['pegawai_id'] ?? 0));
        }));
    }


    public function cetak()
    {
        $format = $this->request->getVar('format');

        if ($format === 'xls') {
            return $this->cetakExcel();
        }

        return $this->cetakPDF();
    }

    public function cetakPDF()
    {
        $input = $this->request->getVar();

        $tglAwal  = $input['tanggal_awal'] ?? null;
        $tglAkhir = $input['tanggal_akhir'] ?? null;
        $ttdId    = $input['penandatangan_id'] ?? null;
        $tglCetak = $input['tanggal_cetak'] ?? date('Y-m-d');
        $metodeTtd = $input['metode_ttd'] ?? 'file';
        $ttdCanvas = $input['tanda_tangan_canvas'] ?? null;
        $ttdCanvasFilled = (string) ($input['tanda_tangan_canvas_filled'] ?? '0');
        $includeRahasiaParam = $input['include_rahasia'] ?? '1';
        if (is_array($includeRahasiaParam)) {
            $includeRahasiaParam = end($includeRahasiaParam);
        }
        $includeRahasia = ((string) $includeRahasiaParam === '1');

        if (!$tglAwal || !$tglAkhir) {
            return redirect()->back()->with('error', 'Data cetak belum lengkap.');
        }

        if (!in_array($metodeTtd, ['file', 'canvas'], true)) {
            $metodeTtd = 'file';
        }

        /* =====================
        * DATA SURAT MASUK
        * ===================== */
        $suratQuery = $this->suratMasukModel
            ->where('tanggal_diterima >=', $tglAwal)
            ->where('tanggal_diterima <=', $tglAkhir);

        if (!$includeRahasia) {
            $suratQuery->groupStart()
                ->where('sifat_surat !=', 'Rahasia')
                ->orWhere('sifat_surat', null)
                ->groupEnd();
        }

        $suratList = $suratQuery
            ->orderBy('tanggal_diterima', 'ASC')
            ->findAll();

        /* =====================
        * PENANDATANGAN (OPSIONAL)
        * ===================== */
        $penandatangan = null;
        $ttdImagePath = null;

        if ($ttdId) {
            $penandatangan = $this->pegawaiModel
                ->select([
                    'pegawai.nama',
                    'pegawai.nip',
                    'pegawai.berkas_tanda_tangan',
                    'jabatan.nama AS jabatan_penandatangan'
                ])
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $ttdId)
                ->first();
        }

        if ($metodeTtd === 'canvas') {
            if (
                $ttdCanvasFilled !== '1' ||
                empty($ttdCanvas) ||
                !is_string($ttdCanvas) ||
                !str_starts_with($ttdCanvas, 'data:image')
            ) {
                return redirect()->back()->with('error', 'Tanda tangan canvas wajib diisi.');
            }

            try {
                $canvasPath = $this->tandatanganCanvasService->save(
                    $ttdCanvas,
                    (int) (session('pegawai_id') ?? 0),
                    'surat_masuk'
                );
                $ttdImagePath = FCPATH . 'uploads/' . $canvasPath;
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal menyimpan tanda tangan canvas.');
            }
        } elseif (!empty($penandatangan['berkas_tanda_tangan'])) {
            $path = FCPATH . 'uploads/tanda_tangan/' . $penandatangan['berkas_tanda_tangan'];
            if (is_file($path)) {
                $ttdImagePath = $path;
            }
        }

        /* =====================
        * TCPDF
        * ===================== */
        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetTitle('Katalog Surat Masuk');
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        $data = [
            'suratList'     => $suratList,
            'tanggalAwal'   => $tglAwal,
            'tanggalAkhir'  => $tglAkhir,
            'tanggalCetak'  => $tglCetak,
            'penandatangan' => $penandatangan, // boleh null
            'ttdImagePath'  => $ttdImagePath,
            'kota'          => app_setting('nama_kota'),
        ];

        $html = view('Modules\SuratMasuk\Views\katalog_pdf', $data);
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('Katalog Surat Masuk - '.date('Ymd_His').'.pdf', 'I');
        exit;
    }


public function cetakExcel()
{
    $tglAwal  = $this->request->getVar('tanggal_awal');
    $tglAkhir = $this->request->getVar('tanggal_akhir');
    $ttdId    = $this->request->getVar('penandatangan_id');
    $metodeTtd = $this->request->getVar('metode_ttd') ?? 'file';
    $ttdCanvas = $this->request->getVar('tanda_tangan_canvas');
    $ttdCanvasFilled = (string) ($this->request->getVar('tanda_tangan_canvas_filled') ?? '0');
    $includeRahasiaParam = $this->request->getVar('include_rahasia') ?? '1';
    if (is_array($includeRahasiaParam)) {
        $includeRahasiaParam = end($includeRahasiaParam);
    }
    $includeRahasia = ((string) $includeRahasiaParam === '1');

    if (!$tglAwal || !$tglAkhir) {
        return redirect()->back()->with('error', 'Data cetak belum lengkap.');
    }

    if (!in_array($metodeTtd, ['file', 'canvas'], true)) {
        $metodeTtd = 'file';
    }

    /* =========================
     * DATA SURAT MASUK
     * ========================= */
    $suratQuery = $this->suratMasukModel
        ->where('tanggal_diterima >=', $tglAwal)
        ->where('tanggal_diterima <=', $tglAkhir);

    if (!$includeRahasia) {
        $suratQuery->groupStart()
            ->where('sifat_surat !=', 'Rahasia')
            ->orWhere('sifat_surat', null)
            ->groupEnd();
    }

    $suratList = $suratQuery
        ->orderBy('tanggal_diterima', 'ASC')
        ->findAll();

    /* =========================
     * PENANDATANGAN (OPSIONAL)
     * ========================= */
    $ttd = null;
    $ttdImagePath = null;

    if ($ttdId) {
        $ttd = $this->pegawaiModel
            ->select([
                'pegawai.nama',
                'pegawai.nip',
                'pegawai.berkas_tanda_tangan',
                'jabatan.nama AS jabatan'
            ])
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.id', $ttdId)
            ->first();
    }

    if ($metodeTtd === 'canvas') {
        if (
            $ttdCanvasFilled !== '1' ||
            empty($ttdCanvas) ||
            !is_string($ttdCanvas) ||
            !str_starts_with($ttdCanvas, 'data:image')
        ) {
            return redirect()->back()->with('error', 'Tanda tangan canvas wajib diisi.');
        }

        try {
            $canvasPath = $this->tandatanganCanvasService->save(
                $ttdCanvas,
                (int) (session('pegawai_id') ?? 0),
                'surat_masuk'
            );
            $ttdImagePath = FCPATH . 'uploads/' . $canvasPath;
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan tanda tangan canvas.');
        }
    } elseif (!empty($ttd['berkas_tanda_tangan'])) {
        $path = FCPATH . 'uploads/tanda_tangan/' . $ttd['berkas_tanda_tangan'];
        if (is_file($path)) {
            $ttdImagePath = $path;
        }
    }

    /* ==========================
     * SPREADSHEET
     * ========================== */
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Surat Masuk');

    /* LOGO */
    $logoPath = FCPATH . 'assets/images/logo.png';
    if (file_exists($logoPath)) {
        $drawing = new Drawing();
        $drawing->setPath($logoPath);
        $drawing->setHeight(70);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($sheet);
    }

    /* JUDUL */
    $sheet->mergeCells('C1:H1');
    $sheet->setCellValue('C1', 'KOMISI PEMILIHAN UMUM '.strtoupper(app_setting('kabkota')));
    $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);

    $sheet->mergeCells('C2:H2');
    $sheet->setCellValue('C2', 'KATALOG SURAT MASUK' );
    $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(12);

    $sheet->mergeCells('C3:H3');
    $sheet->setCellValue(
        'C3',
        'PERIODE: ' .
        formatTanggalIndonesia($tglAwal) .
        ' s.d. ' .
        formatTanggalIndonesia($tglAkhir)
    );
    $sheet->getStyle('C3')->getFont()->setBold(true)->setSize(12);

    /* ==========================
     * HEADER
     * ========================== */
    $startRow = 5;
    $headers = [
        'No',
        'Register',
        'Pengirim',
        'Perihal',
        'Nomor Surat',
        'Diterima',
        'Tags'
    ];

    $col = 'A';
    foreach ($headers as $h) {
        $sheet->setCellValue($col.$startRow, $h);
        $sheet->getStyle($col.$startRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4F4F4F']
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);
        $sheet->getColumnDimension($col)->setAutoSize(true);
        $col++;
    }

    /* ==========================
     * DATA
     * ========================== */
    $row = $startRow + 1;
    $no  = 1;

    foreach ($suratList as $s) {
        $sheet->setCellValue("A{$row}", $no++);
        $sheet->setCellValue("B{$row}", $s['no_agenda']);
        $sheet->setCellValue("C{$row}", $s['pengirim']);
        $sheet->setCellValue("D{$row}", $s['perihal']);
        $sheet->setCellValue("E{$row}", $s['nomor_surat']);
        $sheet->setCellValue(
            "F{$row}",
            formatTanggalIndonesia($s['tanggal_diterima'])
        );
        $sheet->setCellValue("G{$row}", $s['tags'] ?? '-');

        $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
            'alignment' => [
                'wrapText' => true,
                'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN]
            ]
        ]);

        $sheet->getRowDimension($row)->setRowHeight(-1);
        $row++;
    }

    /* ==========================
     * TANDA TANGAN (OPSIONAL)
     * ========================== */
    $row += 2;
    $sheet->mergeCells("F{$row}:G{$row}");
    $sheet->setCellValue(
        "F{$row}",
        app_setting('nama_kota') . ', ' . formatTanggalIndonesia(date('Y-m-d'))
    );

    if ($ttd || $ttdImagePath) {
        $row += 2;
        $sheet->mergeCells("F{$row}:G{$row}");
        $sheet->setCellValue("F{$row}", $ttd['jabatan'] ?? '');

        if (!empty($ttdImagePath) && is_file($ttdImagePath)) {
            $ttdDrawing = new Drawing();
            $ttdDrawing->setPath($ttdImagePath);
            $ttdDrawing->setHeight(48);
            $ttdDrawing->setCoordinates("F{$row}");
            $ttdDrawing->setWorksheet($sheet);
        }

        $row += 4;
        $sheet->mergeCells("F{$row}:G{$row}");
        $sheet->setCellValue("F{$row}", $ttd['nama'] ?? '');
        $sheet->getStyle("F{$row}")->getFont()->setBold(true);

        if (!empty($ttd['nip'])) {
            $row++;
            $sheet->mergeCells("F{$row}:G{$row}");
            $sheet->setCellValue("F{$row}", 'NIP. '.$ttd['nip']);
        }
    }

    /* ==========================
     * OUTPUT
     * ========================== */
    $filename = 'Daftar_Surat_Masuk_' . date('Ymd_His') . '.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"{$filename}\"");
    header('Cache-Control: max-age=0');

    (new Xlsx($spreadsheet))->save('php://output');
    exit;
}


}
