<?php

namespace Modules\SuratKeluar\Controllers;

use Modules\Core\Controllers\BaseController; 

use Modules\SuratKeluar\Models\SuratKeluarModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\SuratKeluar\Models\SuratKeluarLampiranModel;
use Modules\Core\Services\TandatanganCanvasService;

use Modules\Core\Libraries\PDFWithFooter;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class SuratKeluar extends BaseController
{
    protected $model;
    protected $pegawaiModel;
    protected $lampiranModel;
    protected $tandatanganCanvasService;

    public function __construct()
    {
        $this->model = new SuratKeluarModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->lampiranModel = new SuratKeluarLampiranModel();
        $this->tandatanganCanvasService = new TandatanganCanvasService();
    }

    public function index()
    {
        $bulan   = $this->request->getGet('bulan') ?? date('m');
        $tahun   = $this->request->getGet('tahun') ?? date('Y');
        $keyword = $this->request->getGet('q');

        $builder = clone $this->model;
        $this->applyIndexFilters($builder, $tahun, $bulan, $keyword);

        $surat = $builder
            ->orderBy($this->orderNoRegisterMain(), 'DESC', false)
            ->orderBy($this->orderNoRegisterSub(), 'DESC', false)
            ->orderBy('tanggal_surat', 'DESC')
            ->paginate(10, 'default');
        $pager = $builder->pager;

        $stats = $this->buildIndexStats($tahun, $bulan, $keyword);
        $tahunList = (clone $this->model)
            ->select('YEAR(tanggal_surat) as tahun')
            ->groupBy('YEAR(tanggal_surat)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        $currentYear = (int) date('Y');
        $lastSurat = (clone $this->model)
            ->select('no_register')
            ->where('YEAR(tanggal_surat)', $currentYear)
            ->orderBy($this->orderNoRegisterMain(), 'DESC', false)
            ->orderBy($this->orderNoRegisterSub(), 'DESC', false)
            ->orderBy('tanggal_surat', 'DESC')
            ->first();

        $lastRegister = $lastSurat['no_register'] ?? '-';
        $nextRegister = $lastSurat
            ? $this->generateNextRegister($lastSurat['no_register'])
            : '001';

        return view('Modules\SuratKeluar\Views\index', [
            'title'        => 'Surat Keluar',
            'surat'        => $surat,
            'pager'        => $pager,
            'bulan'        => $bulan,
            'bulanList'    => $this->getBulanList(),
            'tahun'        => $tahun,
            'tahunList'    => $tahunList,
            'nextRegister' => $nextRegister,
            'lastRegister' => $lastRegister,
            'currentYearRegister' => $currentYear,
            'keyword'      => $keyword,
            'penandatanganList' => $this->getPenandatanganList(),
            'stats' => $stats,
        ]);
    }

    private function generateNextRegister(string $last): string
    {
        // contoh input: 001 | 001.1 | 010.3
        if (strpos($last, '.') !== false) {
            [$main, $sub] = explode('.', $last);
            $sub = (int)$sub + 1;

            return $main . '.' . $sub;
        }

        // kalau belum ada sub-number
        $num = (int)$last + 1;

        return str_pad((string)$num, strlen($last), '0', STR_PAD_LEFT);
    }

    private function applyIndexFilters(SuratKeluarModel $builder, $tahun, $bulan, ?string $keyword = null): void
    {
        if ($tahun && $tahun !== 'all') {
            $builder->where('YEAR(tanggal_surat)', $tahun);
        }

        if ($bulan !== 'all') {
            $builder->where('MONTH(tanggal_surat)', $bulan);
        }

        if (!empty($keyword)) {
            foreach (explode(' ', $keyword) as $k) {
                $builder->groupStart()
                    ->like('tujuan', $k)
                    ->orLike('perihal', $k)
                    ->orLike('nomor_surat', $k)
                    ->orLike('tags', $k)
                    ->orLike('sifat_surat', $k)
                    ->groupEnd();
            }
        }
    }

    private function buildIndexStats($tahun, $bulan, ?string $keyword = null): array
    {
        $totalSemua = (int) (clone $this->model)->countAllResults();

        $queryTahun = clone $this->model;
        if ($tahun && $tahun !== 'all') {
            $queryTahun->where('YEAR(tanggal_surat)', $tahun);
        }
        $totalTahun = (int) $queryTahun->countAllResults();

        $queryBulan = clone $this->model;
        if ($tahun && $tahun !== 'all') {
            $queryBulan->where('YEAR(tanggal_surat)', $tahun);
        }
        if ($bulan !== 'all') {
            $queryBulan->where('MONTH(tanggal_surat)', $bulan);
        }
        $totalBulan = (int) $queryBulan->countAllResults();

        $queryFiltered = clone $this->model;
        $this->applyIndexFilters($queryFiltered, $tahun, $bulan, $keyword);
        $totalFiltered = (int) $queryFiltered->countAllResults();

        $queryDipesan = clone $this->model;
        $queryDipesan->groupStart()
            ->where('berkas IS NULL', null, false)
            ->orWhere('berkas', '')
            ->groupEnd();
        $totalDipesan = (int) $queryDipesan->countAllResults();

        $queryDipesanTahun = clone $this->model;
        if ($tahun && $tahun !== 'all') {
            $queryDipesanTahun->where('YEAR(tanggal_surat)', $tahun);
        }
        $queryDipesanTahun->groupStart()
            ->where('berkas IS NULL', null, false)
            ->orWhere('berkas', '')
            ->groupEnd();
        $totalDipesanTahun = (int) $queryDipesanTahun->countAllResults();

        $oldestRow = (clone $this->model)
            ->select('MIN(YEAR(tanggal_surat)) AS min_tahun', false)
            ->where('tanggal_surat IS NOT NULL', null, false)
            ->where('YEAR(tanggal_surat) >', 0)
            ->first();
        $tahunTerlama = !empty($oldestRow['min_tahun']) ? (int) $oldestRow['min_tahun'] : null;

        return [
            'total_semua' => $totalSemua,
            'tahun_terlama' => $tahunTerlama,
            'total_tahun' => $totalTahun,
            'total_bulan' => $totalBulan,
            'total_filtered' => $totalFiltered,
            'total_dipesan' => $totalDipesan,
            'total_dipesan_tahun' => $totalDipesanTahun,
        ];
    }

    /**
     * Endpoint JSON daftar surat keluar berstatus Dipesan (berkas kosong) dengan paging untuk modal.
     */
    public function dipesanList()
    {
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $tahun = (string) ($this->request->getGet('tahun') ?? 'all');
        $perPage = 10;

        $db = db_connect();
        $applyFilter = static function ($builder) use ($tahun): void {
            $builder->groupStart()
                ->where('berkas IS NULL', null, false)
                ->orWhere('berkas', '')
            ->groupEnd();

            if ($tahun !== '' && $tahun !== 'all') {
                $builder->where('YEAR(tanggal_surat)', (int) $tahun);
            }
        };

        $countBuilder = $db->table('surat_keluar');
        $applyFilter($countBuilder);
        $total = (int) $countBuilder->countAllResults();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $dataBuilder = $db->table('surat_keluar')
            ->select('id, no_register, nomor_surat, tujuan, perihal, tanggal_surat');
        $applyFilter($dataBuilder);
        $rows = $dataBuilder
            ->orderBy('tanggal_surat', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        $items = array_map(static function (array $r): array {
            return [
                'id'            => (int) $r['id'],
                'no_register'   => (string) ($r['no_register'] ?? '-'),
                'nomor_surat'   => (string) ($r['nomor_surat'] ?? '-'),
                'tujuan'        => (string) ($r['tujuan'] ?? '-'),
                'perihal'       => (string) ($r['perihal'] ?? '-'),
                'tanggal_surat' => !empty($r['tanggal_surat']) ? date('j M Y', strtotime((string) $r['tanggal_surat'])) : '-',
                'detil_url'     => site_url('suratkeluar/detil/' . (int) $r['id']),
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

    private function getBulanList(): array
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
    }

    private function getPenandatanganList(): array
    {
        return (clone $this->pegawaiModel)
            ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();
    }

    private function orderNoRegisterMain(): string
    {
        return "CAST(SUBSTRING_INDEX(no_register, '.', 1) AS UNSIGNED)";
    }

    private function orderNoRegisterSub(): string
    {
        return "CAST(IF(LOCATE('.', no_register) > 0, SUBSTRING_INDEX(no_register, '.', -1), 0) AS UNSIGNED)";
    }


    public function store()
    {
        if (!$this->canManageSuratKeluar()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki role Operator Surat Keluar.');
        }

        $rules = [
            'no_register'   => 'required',
            'tujuan'        => 'required',
            'perihal'       => 'required',
            'nomor_surat'   => 'required',
            'tanggal_surat' => 'required|valid_date',
            'tags'          => 'required',
            'sifat_surat'   => 'required|in_list[Biasa,Segera,Penting,Rahasia]',
            'berkas'        => 'permit_empty|max_size[berkas,4096]|ext_in[berkas,pdf]',
            'lampiran.*'    => 'permit_empty|max_size[lampiran,4096]|ext_in[lampiran,pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $noRegister = trim((string) $this->request->getPost('no_register'));
        $tanggalSurat = (string) $this->request->getPost('tanggal_surat');
        if ($this->isNoRegisterExistsInYear($noRegister, $tanggalSurat)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor register sudah digunakan pada tahun yang sama.');
        }

        // =========================
        // SIMPAN DATA SURAT DULU
        // =========================
        $this->model->insert([
            'no_register'   => $noRegister,
            'tujuan'        => $this->request->getPost('tujuan'),
            'perihal'       => $this->request->getPost('perihal'),
            'nomor_surat'   => $this->request->getPost('nomor_surat'),
            'tanggal_surat' => $this->request->getPost('tanggal_surat'),
            'tags'          => $this->request->getPost('tags'),
            'sifat_surat'   => $this->request->getPost('sifat_surat'),
            'created_by'    => session('pegawai_id'),
        ]);

        $suratId = $this->model->getInsertID();

        // =========================
        // PATH
        // =========================
        $tahun = date('Y');
        $bulan = date('m');
        $path  = FCPATH . "uploads/surat_keluar/{$tahun}/{$bulan}/{$suratId}";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        // =========================
        // SURAT UTAMA → {ID}.pdf
        // =========================
        $fileUtama = $this->request->getFile('berkas');
        if ($fileUtama && $fileUtama->isValid()) {

            $ext = $fileUtama->getExtension();
            $namaUtama = $this->buildSuratUtamaFilename(
                'SKeluar',
                $suratId,
                (string) $this->request->getPost('perihal'),
                (string) $ext
            );

            $fileUtama->move($path, $namaUtama);

            $this->model->update($suratId, [
                'berkas' => "{$tahun}/{$bulan}/{$suratId}/{$namaUtama}",
            ]);
        }

        // =========================
        // LAMPIRAN → {ID}_lampiran_n.ext
        // =========================
        $files = $this->request->getFiles();
        if (!empty($files['lampiran'])) {

            $urut = 1;

            foreach ($files['lampiran'] as $lampiran) {
                if (!$lampiran->isValid()) continue;

                $ext  = $lampiran->getExtension();
                $nama = $this->buildLampiranFilename(
                    'SKeluar',
                    $suratId,
                    $urut,
                    (string) pathinfo($lampiran->getClientName() ?? '', PATHINFO_FILENAME),
                    (string) $ext
                );

                $lampiran->move($path, $nama);

                $this->lampiranModel->insert([
                    'surat_keluar_id' => $suratId,
                    'nama_file'       => $nama,
                    'file_path' => "{$tahun}/{$bulan}/{$suratId}/{$nama}",
                    'ekstensi'        => $ext,
                    'ukuran'          => $lampiran->getSize(),
                ]);

                $urut++;
            }
        }

        return redirect()->back()->with('success', 'Surat keluar dan lampiran berhasil ditambahkan.');
    }


    public function update($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if (!$this->canManageSurat($surat)) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengubah surat ini.');
        }

        $rules = [
            'no_register'   => 'required',
            'tujuan'        => 'required',
            'perihal'       => 'required',
            'nomor_surat'   => 'required',
            'tanggal_surat' => 'required|valid_date',
            'tags'          => 'required',
            'sifat_surat'   => 'required|in_list[Biasa,Segera,Penting,Rahasia]',
            'berkas'        => 'permit_empty|max_size[berkas,4096]|ext_in[berkas,pdf]',
            'lampiran.*'    => 'permit_empty|max_size[lampiran,4096]|ext_in[lampiran,pdf,doc,docx,xls,xlsx,ppt,pptx,zip,rar,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $noRegister = trim((string) $this->request->getPost('no_register'));
        $tanggalSurat = (string) $this->request->getPost('tanggal_surat');
        if ($this->isNoRegisterExistsInYear($noRegister, $tanggalSurat, (int) $id)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Nomor register sudah digunakan pada tahun yang sama.');
        }

        $this->model->update($id, [
            'no_register'   => $noRegister,
            'tujuan'        => $this->request->getPost('tujuan'),
            'perihal'       => $this->request->getPost('perihal'),
            'nomor_surat'   => $this->request->getPost('nomor_surat'),
            'tanggal_surat' => $this->request->getPost('tanggal_surat'),
            'tags'          => $this->request->getPost('tags'),
            'sifat_surat'   => $this->request->getPost('sifat_surat'),
        ]);

        // =========================
        // PATH
        // =========================
        $tahun = date('Y');
        $bulan = date('m');
        $path  = FCPATH . "uploads/surat_keluar/{$tahun}/{$bulan}/{$id}";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        // =========================
        // GANTI SURAT UTAMA → {ID}.pdf
        // =========================
        $fileUtama = $this->request->getFile('berkas');
        if ($fileUtama && $fileUtama->isValid()) {

            // hapus file lama (DI FOLDER LAMA)
            if (!empty($surat['berkas'])) {
                $this->safeUnlink($surat['berkas']);
            }

            $ext  = $fileUtama->getExtension();
            $nama = $this->buildSuratUtamaFilename(
                'SKeluar',
                (int) $id,
                (string) $this->request->getPost('perihal'),
                (string) $ext
            );

            $fileUtama->move($path, $nama);

            $this->model->update($id, [
                'berkas' => "{$tahun}/{$bulan}/{$id}/{$nama}",
            ]);
        }


        // =========================
        // TAMBAH LAMPIRAN BARU
        // =========================
        $files = $this->request->getFiles();
        if (!empty($files['lampiran'])) {

            $last = $this->lampiranModel
                ->where('surat_keluar_id', $id)
                ->countAllResults();

            $urut = $last + 1;

            foreach ($files['lampiran'] as $lampiran) {
                if (!$lampiran->isValid()) continue;

                $ext  = $lampiran->getExtension();
                $nama = $this->buildLampiranFilename(
                    'SKeluar',
                    (int) $id,
                    $urut,
                    (string) pathinfo($lampiran->getClientName() ?? '', PATHINFO_FILENAME),
                    (string) $ext
                );

                $lampiran->move($path, $nama);

                $this->lampiranModel->insert([
                    'surat_keluar_id' => $id,
                    'nama_file'       => $nama,
                    'file_path' => "{$tahun}/{$bulan}/{$id}/{$nama}",
                    'ekstensi'        => $ext,
                    'ukuran'          => $lampiran->getSize(),
                ]);

                $urut++;
            }
        }

        return redirect()->back()->with('success', 'Surat keluar berhasil diperbarui.');
    }



    public function upload_berkas($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if (!$this->canManageSurat($surat)) {
            return redirect()->back()->with('error', 'Anda tidak berhak mengubah surat ini.');
        }

        $rules = [
            'berkas' => 'uploaded[berkas]|max_size[berkas,2048]|ext_in[berkas,pdf]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        // =========================
        // HAPUS FILE LAMA (DI FOLDER LAMA)
        // =========================
        if (!empty($surat['berkas'])) {
            $this->safeUnlink($surat['berkas']);
        }

        // =========================
        // PATH BARU (TAHUN/BULAN SAAT UPLOAD)
        // =========================
        $tahun = date('Y');
        $bulan = date('m');

        $path = FCPATH . "uploads/surat_keluar/{$tahun}/{$bulan}/{$id}";
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        // =========================
        // SIMPAN FILE BARU → {ID}.pdf
        // =========================
        $file = $this->request->getFile('berkas');

        $ext  = $file->getExtension(); // pasti pdf karena validasi
        $nama = $this->buildSuratUtamaFilename(
            'SKeluar',
            (int) $id,
            (string) ($surat['perihal'] ?? 'surat'),
            (string) $ext
        );

        $file->move($path, $nama);

        // =========================
        // UPDATE DATABASE
        // =========================
        $this->model->update($id, [
            'berkas' => "{$tahun}/{$bulan}/{$id}/{$nama}",
        ]);

        return redirect()->back()->with('success', 'Berkas PDF berhasil diunggah.');
    }


    public function delete($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }
        if (!$this->canDeleteSurat($surat)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus surat ini.');
        }

        // =====================
        // HAPUS FILE SURAT UTAMA
        // =====================
        if (!empty($surat['berkas'])) {
            $this->safeUnlink($surat['berkas']);
        }

        // =====================
        // HAPUS LAMPIRAN
        // =====================
        $lampiranList  = $this->lampiranModel
            ->where('surat_keluar_id', $id)
            ->findAll();

        foreach ($lampiranList as $l) {
            $this->safeUnlink($l['file_path']);
            $this->lampiranModel->delete($l['id']);
        }

        // =====================
        // HAPUS DATA SURAT
        // =====================
        $this->model->delete($id);

        return redirect()->back()->with('success', 'Surat dan seluruh lampiran berhasil dihapus.');
    }

    public function hapus_lampiran($id)
    {
        $lampiran = $this->lampiranModel->find($id);

        if (!$lampiran) {
            return redirect()->back()->with('error', 'Lampiran tidak ditemukan.');
        }
        if (!$this->canDeleteLampiran($lampiran)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus lampiran ini.');
        }

        $this->safeUnlink($lampiran['file_path']);
        $this->lampiranModel->delete($id);

        return redirect()->back()->with('success', 'Lampiran berhasil dihapus.');
    }

    private function safeUnlink(?string $relativePath): void
    {
        if (!$relativePath) return;

        $full = FCPATH . 'uploads/surat_keluar/' . ltrim($relativePath, '/');

        if (is_file($full)) {
            unlink($full);
        }
    }

    private function canDeleteSurat(array $surat): bool
    {
        return $this->canManageSurat($surat);
    }

    private function canManageSurat(array $surat): bool
    {
        if ($this->canManageSuratKeluar()) {
            return true;
        }

        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $ownerPegawaiId = (int) ($surat['created_by'] ?? 0);

        return $currentPegawaiId > 0 && $ownerPegawaiId > 0 && $currentPegawaiId === $ownerPegawaiId;
    }

    private function canManageSuratKeluar(): bool
    {
        return (string) (session('level') ?? '') === 'admin'
            || has_legacy_operator_access()
            || has_app_role('operator_surat_keluar');
    }

    private function canDeleteLampiran(array $lampiran): bool
    {
        $suratId = (int) ($lampiran['surat_keluar_id'] ?? 0);
        if ($suratId <= 0) {
            return false;
        }

        $surat = $this->model->find($suratId);
        if (!$surat) {
            return false;
        }

        return $this->canDeleteSurat($surat);
    }

    private function buildSuratUtamaFilename(string $prefix, int $id, string $subject, string $ext): string
    {
        $slug = $this->slugifyFilenamePart($subject, 40);
        $ts = date('YmdHis');
        return "{$prefix}_{$id}_{$slug}_{$ts}.{$ext}";
    }

    private function isNoRegisterExistsInYear(string $noRegister, string $tanggalSurat, ?int $excludeId = null): bool
    {
        $noRegister = trim($noRegister);
        if ($noRegister === '' || $tanggalSurat === '') {
            return false;
        }

        $year = date('Y', strtotime($tanggalSurat));
        if (!$year) {
            return false;
        }

        $builder = $this->model
            ->where('no_register', $noRegister)
            ->where('YEAR(tanggal_surat)', (int) $year);

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->countAllResults() > 0;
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



    public function detil($id)
    {
        // =====================
        // DATA SURAT
        // =====================
        $surat = $this->model
            ->select('
                surat_keluar.*,
                pegawai.nama AS nama_pembuat
            ')
            ->join('pegawai', 'pegawai.id = surat_keluar.created_by', 'left')
            ->where('surat_keluar.id', $id)
            ->first();

        if (!$surat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Surat tidak ditemukan'
            );
        }

        // =====================
        // DATA LAMPIRAN
        // =====================
        $lampiran = $this->lampiranModel
            ->select('id, nama_file, file_path')
            ->where('surat_keluar_id', $id)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        // =====================
        // VIEW
        // =====================
        return view('Modules\SuratKeluar\Views\detil', [
            'surat'    => $surat,
            'lampiran' => $lampiran
        ]);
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
        * DATA SURAT KELUAR
        * ===================== */
        $suratQuery = $this->model
            ->withRelation()
            ->where('tanggal_surat >=', $tglAwal)
            ->where('tanggal_surat <=', $tglAkhir);

        if (!$includeRahasia) {
            $suratQuery->groupStart()
                ->where('sifat_surat !=', 'Rahasia')
                ->orWhere('sifat_surat', null)
                ->groupEnd();
        }

        $suratList = $suratQuery
            ->orderBy('tanggal_surat', 'ASC')
            ->findAll();

        /* =====================
        * PENANDATANGAN (OPSIONAL)
        * ===================== */
        $penandatangan = null;
        $ttdImagePath = null;

        if (!empty($ttdId)) {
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
                    'surat_keluar'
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
        $pdf->SetTitle('Rekap Surat Keluar');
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
            'penandatangan' => $penandatangan,
            'ttdImagePath'  => $ttdImagePath,
            'kota'          => app_setting('nama_kota'),
        ];

        $html = view('Modules\SuratKeluar\Views\katalog_pdf', $data);
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('Katalog Surat Keluar - '.date('Ymd_His').'.pdf', 'I');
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
        * DATA SURAT KELUAR
        * ========================= */
        $suratQuery = $this->model
            ->where('tanggal_surat >=', $tglAwal)
            ->where('tanggal_surat <=', $tglAkhir);

        if (!$includeRahasia) {
            $suratQuery->groupStart()
                ->where('sifat_surat !=', 'Rahasia')
                ->orWhere('sifat_surat', null)
                ->groupEnd();
        }

        $suratList = $suratQuery
            ->orderBy('tanggal_surat', 'ASC')
            ->findAll();

        /* =========================
        * PENANDATANGAN (OPSIONAL)
        * ========================= */
        $ttd = null;
        $ttdImagePath = null;

        if (!empty($ttdId)) {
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
                    'surat_keluar'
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
        $sheet->setTitle('Surat Keluar');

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
        $sheet->setCellValue(
            'C2',
            'KATALOG SURAT KELUAR');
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
        * HEADER TABEL
        * ========================== */
        $startRow = 5;

        $headers = [
            'No',
            'Nomor Surat',
            'Sifat',
            'Tanggal Surat',
            'Tujuan',
            'Perihal',
            'Tags'
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col.$startRow, $h);
            $sheet->getStyle($col.$startRow)->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F4F4F']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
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
            $sheet->setCellValue("B{$row}", $s['nomor_surat']);
            $sheet->setCellValue("C{$row}", $s['sifat_surat'] ?? 'Biasa');
            $sheet->setCellValue(
                "D{$row}",
                formatTanggalIndonesia($s['tanggal_surat'])
            );
            $sheet->setCellValue("E{$row}", $s['tujuan']);
            $sheet->setCellValue("F{$row}", $s['perihal']);
            $sheet->setCellValue("G{$row}", $s['tags'] ?? '-');

            // STYLE DATA
            $sheet->getStyle("A{$row}:G{$row}")->applyFromArray([
                'alignment' => [
                    'wrapText' => true,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => ($row % 2 === 0) ? 'F2F2F2' : 'FFFFFF'
                    ]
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
        $filename = 'Daftar_Surat_Keluar_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

}
