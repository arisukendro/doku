<?php

namespace App\Controllers;

use App\Models\ProdukHukumModel;
use App\Models\ProdukHukumFileModel;
use App\Models\ProdukHukumKategoriModel;

use App\Libraries\PDFWithFooter;
use Config\Aplikasi;

class ProdukHukum extends BaseController
{
    protected $produkModel, $fileModel, $kategoriModel;

    public function __construct()
    {
        $this->produkModel   = new ProdukHukumModel();
        $this->fileModel     = new ProdukHukumFileModel();
        $this->kategoriModel = new ProdukHukumKategoriModel();
        helper(['form', 'text']);
    }

    public function index()
    {
        $tahunAktif = date('Y');

        $keyword  = strtolower(trim($this->request->getGet('keyword')));
        $kategori = strtolower(trim($this->request->getGet('kategori')));
        $tahun    = $this->request->getGet('tahun') ?? $tahunAktif;

        $builder = $this->produkModel
            ->select('produk_hukum.*, produk_hukum_kategori.nama as kategori_nama, COUNT(phf.id) as file_count')
            ->join('produk_hukum_kategori', 'produk_hukum_kategori.id = produk_hukum.kategori_id', 'left')
            ->join('produk_hukum_file phf', 'phf.produk_hukum_id = produk_hukum.id', 'left')
            ->groupBy('produk_hukum.id')
            ->orderBy('tanggal', 'DESC') // Urutkan tanggal terbaru
            ->orderBy('produk_hukum.id', 'DESC') // Jika tanggal sama, ID terbaru dulu
            ->orderBy('produk_hukum.created_at', 'DESC');

        // Filter tahun dari tanggal
        if ($tahun) {
            $builder->where('YEAR(produk_hukum.tanggal)', $tahun);
        }

        if ($kategori) {
            $builder->where('LOWER(produk_hukum_kategori.nama)', $kategori);
        }

        if ($keyword) {
            $keywords = explode(' ', $keyword);
            $builder->groupStart();
            foreach ($keywords as $word) {
                $builder->like('LOWER(produk_hukum.judul)', $word);
            }
            $builder->groupEnd();
        }

        $totalBuilder = clone $builder;
        $produkList = $builder->paginate(10, 'produk');

        $tahunList = $this->produkModel
            ->select("YEAR(tanggal) as tahun")
            ->distinct()->orderBy('tahun', 'DESC')->findAll();
        $tahunList = array_unique(array_column($tahunList, 'tahun'));

        $data = [
            'produkList'    => $produkList,
            'pager'         => $this->produkModel->pager,
            'kategoriList'  => $this->kategoriModel->orderBy('nama', 'ASC')->findAll(),
            'tahunList'     => $tahunList,
            'tahunAktif'    => $tahun,
            'request'       => $this->request,
            'total'         => $totalBuilder->countAllResults(),
        ];

        return view('produk_hukum/index', $data);
    }

    private function getKategoriNama($id)
    {
        $kategori = $this->kategoriModel->find($id);
        return $kategori['nama'] ?? 'lainnya';
    }

    public function store()
    {
        $noRegister = $this->request->getPost('no_register');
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

        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'odt', 'ods'];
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

        return $this->response->setJSON([
            'success'  => true,
            'redirect' => site_url('produkhukum') . '?success=1'
        ]);
    }

    public function update($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        $noRegister = $this->request->getPost('no_register');
        $judul     = $this->request->getPost('judul');
        $tags = $this->request->getPost('tags');
        $nomor     = $this->request->getPost('nomor');
        $kategori  = $this->request->getPost('kategori');
        $tanggal   = $this->request->getPost('tanggal');
        $namaFiles = $this->request->getPost('nama_file');
        $berkas    = $this->request->getFileMultiple('berkas');

        $errors = [];

        if (!$noRegister || !$judul || !$kategori || !$tanggal) {
            $errors[] = "No. Register, Judul, Kategori, dan Tanggal wajib diisi.";
        }

        $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'odt', 'ods'];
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
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $this->produkModel->update($id, [
            'no_register' => $noRegister,
            'judul'       => $judul,
            'tags'       => $tags,
            'nomor'       => $nomor,
            'kategori_id' => $kategori,
            'tanggal'     => $tanggal,
        ]);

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
                    'produk_hukum_id' => $id,
                    'nama'            => $nama,
                    'file'            => $safeNm,
                    'path'            => $targetPath,
                ]);
            }
        }

        return redirect()->to(site_url('produkhukum/detil/' . $id))
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function delete($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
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

        // Hapus file fisik dari direktori
        $filePath = FCPATH . $file['path'] . $file['file'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus dari database
        $this->fileModel->delete($fileId);

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }


    public function detil($id)
    {
        $produk = $this->produkModel
            ->select('produk_hukum.*, produk_hukum_kategori.nama as kategori_nama')
            ->join('produk_hukum_kategori', 'produk_hukum_kategori.id = produk_hukum.kategori_id')
            ->where('produk_hukum.id', $id)
            ->first();

        if (!$produk) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk Hukum tidak ditemukan');
        }

        $files = $this->fileModel->where('produk_hukum_id', $id)->findAll();

        return view('produk_hukum/detil', [
            'produk' => $produk,
            'files'  => $files
        ]);
    }

    public function edit($id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $kategori = $this->kategoriModel->findAll();
        $files = $this->fileModel->where('produk_hukum_id', $id)->findAll();

        return view('produk_hukum/edit', [
            'produk'   => $produk,
            'kategori' => $kategori,
            'files'    => $files,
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
        $app      = new Aplikasi();
        $kategori = $this->request->getPost('kategori');
        $tahun    = $this->request->getPost('tahun');

        $produkList = $this->produkModel
            ->select('produk_hukum.*')
            ->where('kategori_id', $kategori)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $kategoriNama = $this->getKategoriNama($kategori);

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"produk_hukum_{$tahun}_{$kategoriNama}.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<h4>Katalog Produk Hukum KPU {$app->kabKota}</h4>";
        echo "<h4>Kategori: {$kategoriNama} | Tahun: {$tahun}</h4>";
        echo "<table border='1'>";
        echo "<thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nomor</th>
                    <th>Judul</th>
                </tr>
            </thead><tbody>";

        $no = 1;
        foreach ($produkList as $p) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>" . date('d-m-Y', strtotime($p['tanggal'])) . "</td>
                    <td>{$p['nomor']}</td>
                    <td>{$p['judul']}</td>
                </tr>";
            $no++;
        }

        echo "</tbody></table>";
        exit;
    }

    public function printPDF()
    {
        $app      = new Aplikasi();
        $kategori = $this->request->getPost('kategori');
        $tahun    = $this->request->getPost('tahun');

        $produkList = $this->produkModel
            ->select('produk_hukum.*')
            ->where('kategori_id', $kategori)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        $kategoriNama = $this->getKategoriNama($kategori);

        $pdf = new \App\Libraries\PDFWithFooter('L', 'mm', 'A4');
        $pdf->SetTitle('Katalog Produk Hukum');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();

        // Header
        $logoPath = FCPATH . 'assets/images/logo.png';
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, '', 10, 35, 25, '', '', '', false, 300, 'C');
        }
        $pdf->Ln(25);
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 6, 'KOMISI PEMILIHAN UMUM ' . strtoupper($app->kabKota), 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 6, $app->alamat, 0, 1, 'C');
        $pdf->Cell(0, 6, $app->ibuKota, 0, 1, 'C');
        $pdf->Ln(3);
        $pdf->SetLineWidth(0.3);
        $marginLeft  = $pdf->GetX();
        $marginRight = $pdf->getPageWidth() - $pdf->getMargins()['right'];
        $pdf->Line($marginLeft, $pdf->GetY(), $marginRight, $pdf->GetY());
        $pdf->Ln(5);

        // Judul
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'Katalog Produk Hukum - ' . strtoupper($kategoriNama), 0, 1, 'C');

        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 7, 'Tahun ' . $tahun, 0, 1, 'C');
        $pdf->Ln(3);

        // Table Header
        $pdf->SetLineWidth(0.2);
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(230, 230, 230);

        $pdf->Cell(10, 8, 'No', 1, 0, 'C', 1);
        $pdf->Cell(30, 8, 'Tanggal', 1, 0, 'C', 1);
        $pdf->Cell(50, 8, 'Nomor', 1, 0, 'C', 1);
        $pdf->Cell(180, 8, 'Judul Produk Hukum', 1, 1, 'C', 1);

        // Table Body
        $pdf->SetFont('helvetica', '', 10);
        $no = 1;

        foreach ($produkList as $p) {
            $fill = $no % 2 == 0;
            $pdf->SetFillColor(245, 245, 245);

            $h_tanggal = $pdf->getStringHeight(30, date('d-m-Y', strtotime($p['tanggal'])));
            $h_nomor   = $pdf->getStringHeight(50, $p['nomor']);
            $h_judul   = $pdf->getStringHeight(180, $p['judul']);
            $maxHeight = max($h_tanggal, $h_nomor, $h_judul, 8);

            $x = $pdf->GetX();
            $y = $pdf->GetY();

            $pdf->MultiCell(10, $maxHeight, $no++, 1, 'C', $fill, 0, $x, $y);
            $pdf->MultiCell(30, $maxHeight, date('d-m-Y', strtotime($p['tanggal'])), 1, 'C', $fill, 0, $pdf->GetX(), $y);
            $pdf->MultiCell(50, $maxHeight, $p['nomor'], 1, 'L', $fill, 0, $pdf->GetX(), $y);
            $pdf->MultiCell(180, $maxHeight, $p['judul'], 1, 'L', $fill, 1, $pdf->GetX(), $y);
        }

        if (ob_get_length()) ob_end_clean();
        $pdf->Output('katalog_produk_hukum_' . $tahun . '.pdf', 'I');
        exit;
    }


}
