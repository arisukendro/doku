<?php

namespace Modules\ProdukHukum\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\ProdukHukum\Models\ProdukHukumModel;
use Modules\ProdukHukum\Models\ProdukHukumFileModel;
use Modules\ProdukHukum\Models\ProdukHukumKategoriModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Core\Services\TandatanganCanvasService;

use App\Libraries\PDFWithFooter;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProdukHukum extends BaseController
{
    protected $produkModel;
    protected $fileModel;
    protected $kategoriModel;
    protected $pegawaiModel;
    protected $tandatanganCanvasService;

    public function __construct()
    {
        $this->produkModel   = new ProdukHukumModel();
        $this->fileModel     = new ProdukHukumFileModel();
        $this->kategoriModel = new ProdukHukumKategoriModel();
        $this->pegawaiModel  = new PegawaiModel();
        $this->tandatanganCanvasService = new TandatanganCanvasService();
        helper(['form', 'text', 'tanggal', 'pengaturan_aplikasi', 'cetak']);
        
    }

    public function index()
    {
        $kategoriId = $this->request->getGet('kategori') ?? 'all';
        $keyword    = $this->request->getGet('q');
        $tahun      = trim((string) ($this->request->getGet('tahun') ?? ''));
        if ($tahun !== '' && !ctype_digit($tahun)) {
            $tahun = '';
        }
        $kategoriAktifNama = null;
        $kategori = null;
        $newWindowStart = $this->getHomeNewWindowStart();

        $kategoriList = $this->kategoriModel
            ->orderBy('nama', 'ASC')
            ->findAll();

        if ($kategoriId !== 'all') {
            $kategori = $this->kategoriModel->find($kategoriId);
            $kategoriAktifNama = $kategori['nama'] ?? null;
        }

        $query = $this->produkModel;

        if ($kategoriId !== 'all') {
            $query->where('kategori_id', $kategoriId);
        }

        if ($keyword) {
            $keywords = explode(' ', $keyword);
            foreach ($keywords as $k) {
                $query->groupStart()
                    ->like('judul', $k)
                    ->orLike('nomor', $k)
                    ->orLike('tags', $k)
                    ->groupEnd();
            }
        }

        if ($tahun !== '') {
            $query->where('YEAR(produk_hukum.tanggal)', (int) $tahun);
        }

        $tahunIni = (int) date('Y');
        $rekapKategori = [];

        // khusus dashboard
        if ($kategoriId === 'all') {
            $produk = [];
            $db = db_connect();
            $newWindowStartEscaped = $db->escape($newWindowStart);
            $rekapKategori = $this->kategoriModel
                ->select('produk_hukum_kategori.id, produk_hukum_kategori.nama')
                ->select('COUNT(DISTINCT produk_hukum.id) as total_produk', false)
                ->select('COUNT(DISTINCT CASE WHEN produk_hukum.id IS NOT NULL AND produk_hukum_file.id IS NULL THEN produk_hukum.id END) as tanpa_file', false)
                ->select('COUNT(DISTINCT CASE WHEN YEAR(produk_hukum.tanggal) = ' . $tahunIni . ' THEN produk_hukum.id END) as tahun_ini', false)
                ->select('COUNT(DISTINCT CASE WHEN produk_hukum.created_at >= ' . $newWindowStartEscaped . ' THEN produk_hukum.id END) as baru', false)
                ->join('produk_hukum', 'produk_hukum.kategori_id = produk_hukum_kategori.id', 'left')
                ->join('produk_hukum_file', 'produk_hukum_file.produk_hukum_id = produk_hukum.id', 'left')
                ->groupBy('produk_hukum_kategori.id')
                ->orderBy('produk_hukum_kategori.nama', 'ASC')
                ->findAll();

        } else {
            $produk = $query
                ->select('produk_hukum.*, COUNT(produk_hukum_file.id) as jml_file, produk_hukum_kategori.nama as kategori_nama')
                ->join('produk_hukum_kategori', 'produk_hukum_kategori.id = produk_hukum.kategori_id', 'left')
                ->join('produk_hukum_file', 'produk_hukum_file.produk_hukum_id = produk_hukum.id', 'left')
                ->groupBy('produk_hukum.id')
                ->orderBy('produk_hukum.tanggal', 'DESC')
                ->orderBy('produk_hukum.id', 'DESC')
                ->paginate(10, 'default');

        }

        $tahunListModel = new ProdukHukumModel();
        $tahunListModel
            ->select("YEAR(tanggal) as tahun")
            ->where('tanggal IS NOT NULL', null, false)
            ->distinct()
            ->orderBy('tahun', 'DESC');
        if ($kategoriId !== 'all') {
            $tahunListModel->where('kategori_id', (int) $kategoriId);
        }
        $tahunList = $tahunListModel->findAll();
        $tahunList = array_unique(array_column($tahunList, 'tahun'));
        $tahunList = array_values(array_filter($tahunList, static fn($item): bool => !empty($item)));

        $tahunByKategoriRows = (new ProdukHukumModel())
            ->select('kategori_id, YEAR(tanggal) as tahun')
            ->where('tanggal IS NOT NULL', null, false)
            ->where('kategori_id IS NOT NULL', null, false)
            ->distinct()
            ->orderBy('tahun', 'DESC')
            ->findAll();

        $tahunByKategori = [];
        foreach ($tahunByKategoriRows as $row) {
            $kategoriKey = (string) ($row['kategori_id'] ?? '');
            $tahunValue  = (string) ($row['tahun'] ?? '');
            if ($kategoriKey === '' || $tahunValue === '') {
                continue;
            }
            if (!isset($tahunByKategori[$kategoriKey])) {
                $tahunByKategori[$kategoriKey] = [];
            }
            if (!in_array($tahunValue, $tahunByKategori[$kategoriKey], true)) {
                $tahunByKategori[$kategoriKey][] = $tahunValue;
            }
        }

        $produkStatsModel = new ProdukHukumModel();
        $produkTanpaFileModel = new ProdukHukumModel();

        if ($kategoriId !== 'all') {
            $produkStatsModel->where('kategori_id', (int) $kategoriId);
            $produkTanpaFileModel->where('produk_hukum.kategori_id', (int) $kategoriId);
        }
        $totalProduk = (int) $produkStatsModel->countAllResults();
        $bulanIni = (int) date('n');
        $produkBulanIniModel = new ProdukHukumModel();
        $produkTahunIniModel = new ProdukHukumModel();
        if ($kategoriId !== 'all') {
            $produkBulanIniModel->where('kategori_id', (int) $kategoriId);
            $produkTahunIniModel->where('kategori_id', (int) $kategoriId);
        }
        $totalBulanIni = (int) $produkBulanIniModel
            ->where('YEAR(tanggal)', $tahunIni)
            ->where('MONTH(tanggal)', $bulanIni)
            ->countAllResults();
        $totalTahunIni = (int) $produkTahunIniModel
            ->where('YEAR(tanggal)', $tahunIni)
            ->countAllResults();

        $tanpaFileRows = $produkTanpaFileModel
            ->select('produk_hukum.id')
            ->join('produk_hukum_file', 'produk_hukum_file.produk_hukum_id = produk_hukum.id', 'left')
            ->groupBy('produk_hukum.id')
            ->having('COUNT(produk_hukum_file.id) =', 0)
            ->findAll();
        $totalTanpaFile = count($tanpaFileRows);

        $data = [
            'produk'        => $produk,
            'kategoriAktifNama' => $kategoriAktifNama,
            'kategori'      => $kategori,
            'pager'         => $this->produkModel->pager,
            'kategoriList'  => $kategoriList,
            'kategoriId'    => $kategoriId,
            'keyword'       => $keyword,
            'tahun'         => $tahun,
            'tahunList'     => $tahunList,
            'tahunByKategori' => $tahunByKategori,
            'rekapKategori' => $rekapKategori,
            'stats'         => [
                'total_produk' => $totalProduk,
                'bulan_ini' => $totalBulanIni,
                'tanpa_file' => $totalTanpaFile,
                'tahun_ini' => $totalTahunIni,
                'label_tahun_ini' => $tahunIni,
            ],
            'penandatanganList' => $this->pegawaiModel
                ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll(),
        ];

        return ($kategoriId === 'all')
            ? view('Modules\ProdukHukum\Views\dashboard', $data)
            : view('Modules\ProdukHukum\Views\index', $data);
    }

    public function dipesanList()
    {
        $kategori = trim((string) ($this->request->getGet('kategori') ?? 'all'));
        $page     = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage  = 10;

        $db = db_connect();
        $builder = $db->table('produk_hukum ph')
            ->join('produk_hukum_file phf', 'phf.produk_hukum_id = ph.id', 'left')
            ->join('produk_hukum_kategori phk', 'phk.id = ph.kategori_id', 'left')
            ->where('phf.id IS NULL', null, false);

        if ($kategori !== '' && $kategori !== 'all' && ctype_digit($kategori)) {
            $builder->where('ph.kategori_id', (int) $kategori);
        }

        $total = (int) (clone $builder)->countAllResults();
        $totalPages = max(1, (int) ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $perPage;

        $rows = $builder
            ->select('ph.id, ph.no_register, ph.nomor, ph.judul, ph.tanggal, phk.nama AS kategori_nama')
            ->orderBy('ph.tanggal', 'DESC')
            ->orderBy('ph.id', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        $items = array_map(static function (array $r): array {
            $tgl = !empty($r['tanggal']) ? date('j M Y', strtotime((string) $r['tanggal'])) : '-';
            return [
                'id'            => (int) $r['id'],
                'no_register'   => (string) ($r['no_register'] ?: '-'),
                'nomor'         => (string) ($r['nomor'] ?: '-'),
                'judul'         => (string) ($r['judul'] ?: '-'),
                'kategori_nama' => (string) ($r['kategori_nama'] ?: '-'),
                'tanggal_fmt'   => $tgl,
                'detil_url'     => site_url('produkhukum/detil/' . (int) $r['id']),
            ];
        }, $rows);

        return $this->response->setJSON([
            'items'       => $items,
            'page'        => $page,
            'per_page'    => $perPage,
            'total'       => $total,
            'total_pages' => $totalPages,
        ]);
    }


    private function getKategoriNama($id)
    {
        $kategori = $this->kategoriModel->find($id);
        return $kategori['nama'] ?? 'lainnya';
    }

    private function validateLampiranInput($file, string $nama, int $index, array $allowedExtensions): array
    {
        if (!$file) {
            return $nama !== '' ? ["Berkas untuk '" . $nama . "' belum diunggah."] : [];
        }

        $errorCode = (int) $file->getError();
        if ($errorCode === UPLOAD_ERR_NO_FILE) {
            return $nama !== '' ? ["Berkas untuk '" . $nama . "' belum diunggah."] : [];
        }

        if (!$file->isValid()) {
            $label = $nama !== '' ? "'" . $nama . "'" : 'dokumen ke-' . ($index + 1);
            return [
                'Upload berkas ' . $label . ' gagal: ' . $file->getErrorString() . ' (kode: ' . $errorCode . ').',
            ];
        }

        $errors = [];
        $ext = strtolower((string) $file->getClientExtension());

        if ($nama === '') {
            $errors[] = "Nama file untuk dokumen ke-" . ($index + 1) . " harus diisi.";
        }

        if (!in_array($ext, $allowedExtensions, true)) {
            $errors[] = "Format file tidak diizinkan pada dokumen ke-" . ($index + 1) . ".";
        }

        if ((int) $file->getSize() > 5 * 1024 * 1024) {
            $errors[] = "Ukuran file ke-" . ($index + 1) . " melebihi batas 5MB.";
        }

        return $errors;
    }

    public function store_sebelumnya()
    {
        $createdByPegawaiId = $this->resolveCurrentPegawaiId();
        if ($createdByPegawaiId === null) {
            return $this->response->setStatusCode(422)->setJSON([
                'errors' => ['Profil pegawai pada akun login belum terhubung. Hubungi admin.'],
            ]);
        }

        $noRegister = trim((string) $this->request->getPost('no_register'));
        $judul      = $this->request->getPost('judul');
        $tags       = $this->request->getPost('tags');
        $kategori   = $this->request->getPost('kategori');
        $nomor      = $this->request->getPost('nomor');
        $tanggal    = $this->request->getPost('tanggal');
        $namaFiles  = $this->request->getPost('nama_file');
        $berkas     = $this->request->getFileMultiple('berkas');

        $errors = [];

        if (!$noRegister || !$judul || !$kategori || !$tanggal) {
            $errors[] = "No. Register, Judul, Kategori, dan Tanggal wajib diisi.";
        }
        if ($this->isNoRegisterExistsInKategoriTahun((string) $noRegister, (int) $kategori, (string) $tanggal)) {
            $errors[] = 'Nomor register sudah digunakan pada kategori dan tahun yang sama.';
        }

        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        foreach ($namaFiles as $i => $nama) {
            $file = $berkas[$i] ?? null;

            if ($file && $file->isValid()) {
                $ext = strtolower($file->getClientExtension());

                if (trim($nama) === '') {
                    $errors[] = "Nama file untuk dokumen ke-" . ($i + 1) . " harus diisi.";
                }

                if (!in_array($ext, $allowedExtensions)) {
                    $errors[] = "Format file tidak diizinkan pada dokumen ke-" . ($i + 1) . ".";
                }

                if ($file->getSize() > 5 * 1024 * 1024) {
                    $errors[] = "Ukuran file ke-" . ($i + 1) . " melebihi batas 5MB.";
                }
            } elseif (trim($nama) !== '') {
                $errors[] = "Berkas untuk '" . $nama . "' belum diunggah.";
            }
        }

        if (!empty($errors)) {
            return $this->response->setStatusCode(400)->setJSON(['errors' => $errors]);
        }

        $produkId = $this->produkModel->insert([
            'no_register' => $noRegister,
            'judul'       => $judul,
            'tags'        => $tags,
            'nomor'       => $nomor,
            'kategori_id' => $kategori,
            'tanggal'     => $tanggal,
            'created_by'  => $createdByPegawaiId,
        ], true);

        foreach ($berkas as $i => $file) {
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $nama   = $namaFiles[$i];
                $safeNm = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file->getName());

                $tahun = date('Y', strtotime($tanggal));
                $kategoriSlug = url_title($this->getKategoriNama($kategori), '-', true);
                $targetPath = "uploads/produk_hukum/$kategoriSlug/$tahun/";
                if (!is_dir(FCPATH . $targetPath)) {
                    mkdir(FCPATH . $targetPath, 0777, true);
                }

                $file->move(FCPATH . $targetPath, $safeNm);

                $this->fileModel->insert([
                    'produk_hukum_id' => $produkId,
                    'nama'            => $nama,
                    'file'            => $safeNm,
                    'path'            => $targetPath,
                ]);
            }
        }

        return redirect()->to(site_url('produkhukum'))
            ->with('success', 'Data berhasil disimpan.');

        // pastikan kirim JSON redirect, bukan langsung redirect
        // return $this->response->setJSON([
        //     'redirect' => site_url('produkhukum?kategori=' . $kategoriId)
        // ]);
        
    }

    public function store()
    {
        $createdByPegawaiId = $this->resolveCurrentPegawaiId();
        if ($createdByPegawaiId === null) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'errors' => ['Profil pegawai pada akun login belum terhubung. Hubungi admin.'],
                    'csrfToken' => csrf_token(),
                    'csrfHash' => csrf_hash(),
                ]);
            }

            return redirect()->back()->withInput()->with('error', 'Profil pegawai pada akun login belum terhubung. Hubungi admin.');
        }

        $noRegister = trim((string) $this->request->getPost('no_register'));
        $judul      = $this->request->getPost('judul');
        $tags       = $this->request->getPost('tags');
        $kategori   = $this->request->getPost('kategori');
        $nomor      = $this->request->getPost('nomor');
        $tanggal    = $this->request->getPost('tanggal');
        $namaFiles  = (array) $this->request->getPost('nama_file');
        $berkas     = (array) $this->request->getFileMultiple('berkas');

        $errors = [];

        // Validasi sederhana
        if (!$noRegister || !$judul || !$kategori || !$tanggal) {
            $errors[] = "No. Register, Judul, Kategori, dan Tanggal wajib diisi.";
        }
        if ($this->isNoRegisterExistsInKategoriTahun((string) $noRegister, (int) $kategori, (string) $tanggal)) {
            $errors[] = 'Nomor register sudah digunakan pada kategori dan tahun yang sama.';
        }

        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        $max = max(count($namaFiles), count($berkas));
        for ($i = 0; $i < $max; $i++) {
            $nama = trim($namaFiles[$i] ?? '');
            $file = $berkas[$i] ?? null;
            $errors = array_merge($errors, $this->validateLampiranInput($file, $nama, $i, $allowedExtensions));
        }

        if (!empty($errors)) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'errors' => $errors,
                    'csrfToken' => csrf_token(),
                    'csrfHash' => csrf_hash(),
                ]);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $db = db_connect();
        $db->transBegin();

        try {
            // Simpan produk hukum utama
            $produkId = $this->produkModel->insert([
                'no_register' => $noRegister,
                'judul'       => $judul,
                'tags'        => $tags,
                'nomor'       => $nomor,
                'kategori_id' => $kategori,
                'tanggal'     => $tanggal,
                'created_by'  => $createdByPegawaiId,
            ], true);

            if (!$produkId) {
                $modelErrors = $this->produkModel->errors();
                $dbError = $db->error();
                $errors = [];

                if (!empty($modelErrors)) {
                    $errors = array_values($modelErrors);
                } elseif (!empty($dbError['message'])) {
                    $errors[] = 'Gagal menyimpan data utama: ' . $dbError['message'];
                } else {
                    $errors[] = 'Gagal menyimpan data utama produk hukum.';
                }

                throw new \RuntimeException(implode(' | ', $errors));
            }

            // Simpan berkas lampiran
            for ($i = 0; $i < $max; $i++) {
                $file = $berkas[$i] ?? null;
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $nama   = trim($namaFiles[$i] ?? '');
                    $safeNm = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file->getName());

                    $tahun = date('Y', strtotime($tanggal));
                    $kategoriSlug = url_title($this->getKategoriNama($kategori), '-', true);
                    $targetPath = "uploads/produk_hukum/$kategoriSlug/$tahun/";
                    $fullTargetPath = FCPATH . $targetPath;

                    if (!is_dir($fullTargetPath) && !mkdir($fullTargetPath, 0777, true) && !is_dir($fullTargetPath)) {
                        throw new \RuntimeException('Folder upload tidak dapat dibuat: ' . $targetPath);
                    }

                    try {
                        $file->move($fullTargetPath, $safeNm);
                    } catch (\Throwable $e) {
                        throw new \RuntimeException('Upload file "' . ($nama !== '' ? $nama : $file->getName()) . '" gagal: ' . $e->getMessage());
                    }

                    $insertFile = $this->fileModel->insert([
                        'produk_hukum_id' => $produkId,
                        'nama'            => $nama,
                        'file'            => $safeNm,
                        'path'            => $targetPath,
                    ]);

                    if (!$insertFile) {
                        $modelErrors = $this->fileModel->errors();
                        $dbError = $db->error();
                        $errorDetail = !empty($modelErrors)
                            ? implode(', ', array_values($modelErrors))
                            : (!empty($dbError['message']) ? $dbError['message'] : 'gagal menyimpan metadata lampiran');

                        throw new \RuntimeException('Gagal menyimpan lampiran "' . ($nama !== '' ? $nama : $safeNm) . '": ' . $errorDetail);
                    }
                }
            }

            if ($db->transStatus() === false) {
                $dbError = $db->error();
                throw new \RuntimeException('Transaksi database gagal: ' . ($dbError['message'] ?? 'unknown error'));
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', 'ProdukHukum::store gagal: {message}', ['message' => $e->getMessage()]);

            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'errors' => [$e->getMessage()],
                    'message' => 'Terjadi kesalahan saat menyimpan data.',
                    'csrfToken' => csrf_token(),
                    'csrfHash' => csrf_hash(),
                ]);
            }

            return redirect()->back()->withInput()->with('errors', [$e->getMessage()]);
        }

        // return redirect()
        //     ->to(site_url('produkhukum'))
        //     ->with('success', 'Data berhasil disimpan.');

        $kategoriId = $this->request->getPost('kategori');

        return $this->response->setJSON([
            'redirect' => site_url('produkhukum?kategori=' . $kategoriId),
            'message'  => 'Data berhasil disimpan.',
            'csrfToken' => csrf_token(),
            'csrfHash' => csrf_hash(),
        ]);

    }



    public function edit($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // ambil semua kategori
        $kategoriList = $this->kategoriModel
            ->orderBy('nama', 'ASC')
            ->findAll();

        $kategori = $this->kategoriModel->findAll();
        $files = $this->fileModel->where('produk_hukum_id', $id)->findAll();

        $data = [
            'produk'       => $produk,
            'kategori'     => $kategori,
            'files'        => $files,
            'kategoriList' => $kategoriList,
            'kategoriId'   => $produk['kategori_id'] ?? 'all', // biar nggak error
        ];

        return view('Modules\ProdukHukum\Views\edit', $data);
    }

    public function update($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON([
                    'errors' => ['Produk tidak ditemukan']
                ]);
            }
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        // Ambil input
        $noRegister = trim((string) $this->request->getPost('no_register'));
        $judul      = $this->request->getPost('judul');
        $tags       = $this->request->getPost('tags');
        $kategori   = $this->request->getPost('kategori');
        $nomor      = $this->request->getPost('nomor');
        $tanggal    = $this->request->getPost('tanggal');
        $namaFiles  = (array) $this->request->getPost('nama_file');
        $berkas     = (array) $this->request->getFileMultiple('berkas');

        // Validasi manual
        $errors = [];
        if (!$noRegister || !$judul || !$kategori || !$tanggal) {
            $errors[] = "No. Register, Judul, Kategori, dan Tanggal wajib diisi.";
        }
        if ($this->isNoRegisterExistsInKategoriTahun((string) $noRegister, (int) $kategori, (string) $tanggal, (int) $id)) {
            $errors[] = 'Nomor register sudah digunakan pada kategori dan tahun yang sama.';
        }

        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

        $max = max(count($namaFiles), count($berkas));
        for ($i = 0; $i < $max; $i++) {
            $nama = trim($namaFiles[$i] ?? '');
            $file = $berkas[$i] ?? null;
            $errors = array_merge($errors, $this->validateLampiranInput($file, $nama, $i, $allowedExtensions));
        }

        if (!empty($errors)) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON(['errors' => $errors]);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        // Update produk
        $this->produkModel->update($id, [
            'no_register' => $noRegister,
            'judul'       => $judul,
            'tags'        => $tags,
            'nomor'       => $nomor,
            'kategori_id' => $kategori,
            'tanggal'     => $tanggal,
        ]);

        // Simpan lampiran baru (jika ada)
        if ($max > 0) {
            helper('url'); 
            $tahun        = date('Y', strtotime($tanggal));
            $kategoriNama = $this->getKategoriNama($kategori);
            $kategoriSlug = url_title($kategoriNama, '-', true);

            for ($i = 0; $i < $max; $i++) {
                $file = $berkas[$i] ?? null;
                $nama = trim($namaFiles[$i] ?? '');

                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $safeNm = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file->getName());

                    $targetPath = "uploads/produk_hukum/$kategoriSlug/$tahun/";
                    if (!is_dir(FCPATH . $targetPath)) {
                        mkdir(FCPATH . $targetPath, 0777, true);
                    }

                    $file->move(FCPATH . $targetPath, $safeNm);

                    $this->fileModel->insert([
                        'produk_hukum_id' => $id,
                        'nama'            => $nama,
                        'file'            => $safeNm,
                        'path'            => $targetPath,
                    ]);
                }
            }
        }

        // === Respon sesuai request ===
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'redirect' => site_url('produkhukum/detil/' . $id),
                'message'  => 'Data berhasil diperbarui'
            ]);
        }

        return redirect()
            ->to(site_url('produkhukum/detil/' . $id))
            ->with('success', 'Data berhasil diperbarui');
    }

    private function getHomeNewWindowStart(): string
    {
        $now = new \DateTime('now');
        $dayOfWeek = (int) $now->format('N');

        if ($dayOfWeek === 1) {
            return (clone $now)->modify('-2 days')->setTime(0, 0, 0)->format('Y-m-d H:i:s');
        }

        return (clone $now)->setTime(0, 0, 0)->format('Y-m-d H:i:s');
    }

    private function isNoRegisterExistsInKategoriTahun(
        string $noRegister,
        int $kategoriId,
        string $tanggal,
        ?int $excludeId = null
    ): bool {
        $noRegister = trim($noRegister);
        if ($noRegister === '' || $kategoriId <= 0 || $tanggal === '') {
            return false;
        }

        $year = date('Y', strtotime($tanggal));
        if (!$year) {
            return false;
        }

        $builder = $this->produkModel
            ->where('no_register', $noRegister)
            ->where('kategori_id', $kategoriId)
            ->where('YEAR(tanggal)', (int) $year);

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
    }

    private function resolveCurrentPegawaiId(): ?int
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId > 0) {
            return $pegawaiId;
        }

        $userId = (int) (session('user_id') ?? 0);
        if ($userId <= 0) {
            return null;
        }

        $row = db_connect()
            ->table('users')
            ->select('pegawai_id')
            ->where('id', $userId)
            ->get()
            ->getRowArray();

        $mappedPegawaiId = (int) ($row['pegawai_id'] ?? 0);

        return $mappedPegawaiId > 0 ? $mappedPegawaiId : null;
    }


    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if (!$this->canDeleteProduk($produk)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus data ini.');
        }

        // Hapus file satu per satu
        $files = $this->fileModel->where('produk_hukum_id', $id)->findAll();
        foreach ($files as $f) {
            $filePath = FCPATH . $f['path'] . $f['file'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Hapus file dari DB
        $this->fileModel->where('produk_hukum_id', $id)->delete();

        // Hapus produk
        $this->produkModel->delete($id);

        return redirect()->back()->with('success', 'Produk hukum berhasil dihapus.');
    }


    public function hapusFile($fileId)
    {
        $file = $this->fileModel->find($fileId);

        if (!$file) {
            return redirect()->back()->with('error', 'File tidak ditemukan.');
        }
        if (!$this->canDeleteProdukFile($file)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus file ini.');
        }

        // Hapus file fisik dari direktori
        $filePath = FCPATH . $file['path'] . $file['file'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus dari database
        $this->fileModel->delete($fileId);

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }

    public function tambahFile($id)
    {
        if (!in_array(session('level'), ['admin', 'operator'], true)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki hak akses untuk menambah lampiran.');
        }

        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Produk hukum tidak ditemukan.');
        }

        $namaFiles = (array) $this->request->getPost('nama_file');
        $berkas    = (array) $this->request->getFileMultiple('berkas');

        $errors = [];
        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];
        $max = max(count($namaFiles), count($berkas));

        if ($max === 0) {
            $errors[] = 'Minimal satu lampiran harus diisi.';
        }

        for ($i = 0; $i < $max; $i++) {
            $nama = trim($namaFiles[$i] ?? '');
            $file = $berkas[$i] ?? null;
            $errors = array_merge($errors, $this->validateLampiranInput($file, $nama, $i, $allowedExtensions));
        }

        if (!empty($errors)) {
            return redirect()->to(site_url('produkhukum/detil/' . $id))->with('errors', $errors);
        }

        $tahun = date('Y', strtotime($produk['tanggal']));
        $kategoriSlug = url_title($this->getKategoriNama($produk['kategori_id']), '-', true);
        $targetPath = "uploads/produk_hukum/$kategoriSlug/$tahun/";
        if (!is_dir(FCPATH . $targetPath)) {
            mkdir(FCPATH . $targetPath, 0777, true);
        }

        for ($i = 0; $i < $max; $i++) {
            $file = $berkas[$i] ?? null;
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $nama   = trim($namaFiles[$i] ?? '');
                $safeNm = time() . '_' . $i . '_' . preg_replace('/[^a-zA-Z0-9_\-\.]/', '_', $file->getName());
                $file->move(FCPATH . $targetPath, $safeNm);

                $this->fileModel->insert([
                    'produk_hukum_id' => $id,
                    'nama'            => $nama,
                    'file'            => $safeNm,
                    'path'            => $targetPath,
                ]);
            }
        }

        return redirect()->to(site_url('produkhukum/detil/' . $id))
            ->with('success', 'Lampiran berhasil ditambahkan.');
    }

    private function canDeleteProduk(array $produk): bool
    {
        if ((string) (session('level') ?? '') === 'admin') {
            return true;
        }

        $currentPegawaiId = (int) ($this->resolveCurrentPegawaiId() ?? 0);
        $ownerPegawaiId = (int) ($produk['created_by'] ?? 0);

        return $currentPegawaiId > 0 && $ownerPegawaiId > 0 && $currentPegawaiId === $ownerPegawaiId;
    }

    private function canDeleteProdukFile(array $file): bool
    {
        $produkId = (int) ($file['produk_hukum_id'] ?? 0);
        if ($produkId <= 0) {
            return false;
        }

        $produk = $this->produkModel->find($produkId);
        if (!$produk) {
            return false;
        }

        return $this->canDeleteProduk($produk);
    }

    public function detil($id)
    {
        $produk = $this->produkModel
            ->select('produk_hukum.*, produk_hukum_kategori.nama as kategori_nama, pegawai.nama as created_by_nama')
            ->join('produk_hukum_kategori', 'produk_hukum_kategori.id = produk_hukum.kategori_id')
            ->join('pegawai', 'pegawai.id = produk_hukum.created_by', 'left')
            ->where('produk_hukum.id', $id)
            ->first();

        if (!$produk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk Hukum tidak ditemukan');
        }

        $files = $this->fileModel->where('produk_hukum_id', $id)->findAll();

        // ambil semua kategori
        $kategoriList = $this->kategoriModel->findAll();

        return view('Modules\ProdukHukum\Views\detil', [
            'produk'        => $produk,
            'files'         => $files,
            'kategori'      => $kategoriList,
            'kategoriList'  => $kategoriList,  // <--- supaya layout.php tidak error
            'kategoriAktif' => $produk['kategori_id'] ?? null,
            'kategoriId'    => $produk['kategori_id'] ?? 'all'
        ]);
    }

   

    public function print()
    {
        $output = $this->request->getPost('output');
        if ($output === 'excel') {
            return $this->printExcel();
        } else {
            return $this->printPDF();
        }
    }

    public function printExcel()
    {
        $kategori = (string) ($this->request->getPost('kategori') ?? '');
        $tahun    = (string) ($this->request->getPost('tahun') ?? date('Y'));
        $kabkota  = (string) (app_setting('kabkota') ?? '-');

        $produkList = $this->produkModel
            ->select('produk_hukum.*')
            ->where('kategori_id', $kategori)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $kategoriNama = $this->getKategoriNama($kategori);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Produk Hukum');

        $logoPath = FCPATH . 'assets/images/logo.png';
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        $sheet->mergeCells('C1:F1');
        $sheet->setCellValue('C1', 'KATALOG PRODUK HUKUM');
        $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);

        $sheet->mergeCells('C2:F2');
        $sheet->setCellValue('C2', 'KOMISI PEMILIHAN UMUM ' . strtoupper($kabkota));
        $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(13);

        $sheet->mergeCells('C3:F3');
        $sheet->setCellValue('C3', 'Kategori: ' . strtoupper($kategoriNama) . ' | Tahun: ' . $tahun);
        $sheet->getStyle('C3')->getFont()->setBold(true)->setSize(11);

        $startRow = 5;
        $headers = ['No', 'Tanggal', 'Nomor', 'Judul Produk Hukum'];

        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . $startRow, $header);
            $sheet->getStyle($col . $startRow)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F4F4F'],
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ]);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        $row = $startRow + 1;
        $no = 1;
        foreach ($produkList as $produk) {
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", formatTanggalIndonesia($produk['tanggal'] ?? ''));
            $sheet->setCellValue("C{$row}", $produk['nomor'] ?? '-');
            $sheet->setCellValue("D{$row}", $produk['judul'] ?? '-');

            $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                'alignment' => [
                    'wrapText' => true,
                    'vertical' => Alignment::VERTICAL_TOP,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => ($row % 2 === 0) ? 'F6F8FA' : 'FFFFFF'],
                ],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(-1);
            $row++;
        }

        $filename = 'Katalog_Produk_Hukum_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    public function printPDF()
    {
        $kategori = (string) ($this->request->getPost('kategori') ?? '');
        $tahun    = (string) ($this->request->getPost('tahun') ?? date('Y'));
        $ttdId    = (int) ($this->request->getPost('penandatangan_id') ?? 0);
        $tglCetak = (string) ($this->request->getPost('tanggal_cetak') ?? date('Y-m-d'));
        $metodeTtd = (string) ($this->request->getPost('metode_ttd') ?? 'file');
        $ttdCanvas = $this->request->getPost('tanda_tangan_canvas');
        $ttdCanvasFilled = (string) ($this->request->getPost('tanda_tangan_canvas_filled') ?? '0');

        if (!in_array($metodeTtd, ['file', 'canvas'], true)) {
            $metodeTtd = 'file';
        }

        $produkList = $this->produkModel
            ->select('produk_hukum.*')
            ->where('kategori_id', $kategori)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $kategoriNama = $this->getKategoriNama($kategori);
        $penandatangan = null;
        $ttdImagePath = null;

        if ($ttdId > 0) {
            $penandatangan = $this->pegawaiModel
                ->select([
                    'pegawai.nama',
                    'pegawai.nip',
                    'pegawai.berkas_tanda_tangan',
                    'jabatan.nama AS jabatan_penandatangan',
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
                    'produk_hukum'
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

        $pdf = new PDFWithFooter('L', 'mm', 'A4');
        $pdf->SetTitle('Katalog Produk Hukum');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->footerLeft = 'Katalog Produk Hukum';
        $pdf->AddPage();

        $html = view('Modules\ProdukHukum\Views\cetak_katalog_pdf', [
            'produkList' => $produkList,
            'kategoriNama' => $kategoriNama,
            'tahun' => $tahun,
            'tanggalCetak' => $tglCetak,
            'kota' => app_setting('nama_kota'),
            'penandatangan' => $penandatangan,
            'ttdImagePath' => $ttdImagePath,
        ]);
        $pdf->writeHTML($html, true, false, true, false, '');

        if (ob_get_length()) ob_end_clean();
        $pdf->Output('katalog_' . $kategoriNama . '_' . $tahun . '.pdf', 'I');
        exit;
    }


}
