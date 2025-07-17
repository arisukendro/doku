<?php

namespace App\Controllers;
// require_once APPPATH . 'Libraries/dompdf/autoload.inc.php';

use App\Models\SuratKeluarModel;
use TCPDF;
use App\Libraries\PDFWithFooter;
use Config\Aplikasi;

class SuratKeluar extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new SuratKeluarModel();
        helper(['form']);
    }

    public function index()
    {
        $bulan     = $this->request->getGet('bulan') ?? date('m');
        $tahun     = $this->request->getGet('tahun') ?? date('Y');
        $keyword   = $this->request->getGet('q');

        // Start builder dari model
        $builder = $this->model;

        // Filter tahun
        if ($tahun) {
            $builder = $builder->where('YEAR(tanggal_surat)', $tahun);
        }

        // Filter bulan (kecuali jika 'all')
        if ($bulan !== 'all') {
            $builder = $builder->where('MONTH(tanggal_surat)', $bulan);
        }

        // Jika ada pencarian
        if (!empty($keyword)) {
            $keywords = explode(' ', $keyword);
            foreach ($keywords as $k) {
                $builder = $builder->groupStart()
                    ->like('tujuan', $k)
                    ->orLike('perihal', $k)
                    ->orLike('nomor_surat', $k)
                    ->orLike('tags', $k)
                    ->groupEnd();
            }
        }

        // Ambil data paginasi
        $surat = $builder
            ->orderBy('no_register', 'DESC')
            ->orderBy('tanggal_surat', 'DESC')
            ->orderBy('id', 'DESC')
            ->paginate(10, 'default');

        // Ambil tahun unik dari database
        $tahunList = $this->model
            ->select('YEAR(tanggal_surat) as tahun')
            ->groupBy('YEAR(tanggal_surat)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        // Ambil no register terakhir
        $lastRegister = $this->model
            ->orderBy('id', 'DESC')
            ->select('no_register')
            ->first();

        $bulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $data = [
            'surat'        => $surat,
            'pager'        => $this->model->pager,
            'bulan'        => $bulan,
            'bulanList'    => $bulanList,
            'tahun'        => $tahun,
            'tahunList'    => $tahunList,
            'lastRegister' => $lastRegister['no_register'] ?? '-',
            'keyword'      => $keyword,
        ];

        return view('surat_keluar/index', $data);
    }


    public function store()
    {
        $rules = [
            'no_register'   => 'required',
            'tujuan'        => 'required',
            'perihal'       => 'required',
            'nomor_surat'   => 'required',
            'tanggal_surat' => 'required|valid_date',
            'tags'          => 'required',
            'berkas'        => 'permit_empty|max_size[berkas,2048]|ext_in[berkas,pdf]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'no_register'   => $this->request->getPost('no_register'),
            'tujuan'        => $this->request->getPost('tujuan'),
            'perihal'       => $this->request->getPost('perihal'),
            'nomor_surat'   => $this->request->getPost('nomor_surat'),
            'tanggal_surat' => $this->request->getPost('tanggal_surat'),
            'tags'          => $this->request->getPost('tags'),
        ];

        $file = $this->request->getFile('berkas');
        if ($file && $file->isValid()) {
            $tahun = date('Y', strtotime($data['tanggal_surat']));
            $path = FCPATH . 'uploads/surat_keluar/' . $tahun;
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            $filename = time() . '_' . $file->getClientName();
            $file->move($path, $filename);
            $data['berkas'] = $tahun . '/' . $filename;
        }

        $this->model->insert($data);

        return redirect()->back()->with('success', 'Surat keluar berhasil ditambahkan.');
    }


    public function update($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) return redirect()->back()->with('error', 'Data tidak ditemukan.');

        $rules = [
            'no_register'   => 'required',
            'tujuan'        => 'required',
            'perihal'       => 'required',
            'nomor_surat'   => 'required',
            'tanggal_surat' => 'required|valid_date',
            'tags'          => 'required',
            'berkas'        => 'permit_empty|max_size[berkas,2048]|ext_in[berkas,pdf]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'no_register'   => $this->request->getPost('no_register'),
            'tujuan'        => $this->request->getPost('tujuan'),
            'perihal'       => $this->request->getPost('perihal'),
            'nomor_surat'   => $this->request->getPost('nomor_surat'),
            'tanggal_surat' => $this->request->getPost('tanggal_surat'),
            'tags'          => $this->request->getPost('tags'),
        ];

        $file = $this->request->getFile('berkas');
        if ($file && $file->isValid()) {
            $tahun = date('Y', strtotime($data['tanggal_surat']));
            $path = FCPATH . 'uploads/surat_keluar/' . $tahun;
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }

            $filename = time() . '_' . $file->getClientName();
            $file->move($path, $filename);

            // Hapus file lama
            if ($surat['berkas']) {
                $oldPath = FCPATH . 'uploads/surat_keluar/' . $surat['berkas'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $data['berkas'] = $tahun . '/' . $filename;
        }

        $this->model->update($id, $data);
        return redirect()->back()->with('success', 'Surat keluar berhasil diperbarui.');
    }


    public function upload_berkas($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) return redirect()->back()->with('error', 'Data tidak ditemukan.');

        $rules = [
            'berkas' => 'uploaded[berkas]|max_size[berkas,2048]|ext_in[berkas,pdf]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('berkas');
        $tahun = date('Y', strtotime($surat['tanggal_surat']));
        $path = FCPATH . 'uploads/surat_keluar/' . $tahun;
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        $filename = time() . '_' . $file->getClientName();
        $file->move($path, $filename);

        // Hapus file lama
        if ($surat['berkas']) {
            $oldPath = FCPATH . 'uploads/surat_keluar/' . $surat['berkas'];
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $this->model->update($id, ['berkas' => $tahun . '/' . $filename]);

        return redirect()->back()->with('success', 'Berkas PDF berhasil diunggah.');
    }


    public function delete($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        if ($surat['berkas']) {
            $filepath = FCPATH . 'uploads/surat_keluar/' . $surat['berkas'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }
        }

        $this->model->delete($id);
        return redirect()->back()->with('success', 'Surat berhasil dihapus.');
    }

    public function detil($id)
    {
        $surat = $this->model->find($id);
        if (!$surat) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Surat tidak ditemukan');

        return view('surat_keluar/detil', ['surat' => $surat]);
    }

    public function print()
    {
        $output = $this->request->getPost('output');
        $bulan  = $this->request->getPost('bulan');
        $tahun  = $this->request->getPost('tahun');

        if ($output === 'excel') {
            return $this->printExcel($bulan, $tahun);
        } else {
            return $this->printPDF(); // gunakan metode yang sudah ada
        }
    }

    public function printExcel($bulan, $tahun)
    {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"surat_keluar_{$tahun}_{$bulan}.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        $app = new Aplikasi();
        $builder = $this->model;
        if ($tahun && $tahun !== 'all') {
            $builder = $builder->where('YEAR(tanggal_surat)', $tahun);
        }
        if ($bulan && $bulan !== 'all') {
            $builder = $builder->where('MONTH(tanggal_surat)', $bulan);
        }

        $dataSurat = $builder->orderBy('tanggal_surat', 'ASC')->findAll();

        echo "<h4>Katalog Surat Keluar KPU ".$app->kabKota."</h4>" ;
        echo "<h4>Tahun ".$tahun." </h4>" ;
        echo "<table border='1'>";
        echo "<thead>
                <tr>
                <th>No</th>
                <th>No. Register</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>Nomor Surat</th>
                <th>Tanggal Surat</th>
                </tr>
            </thead><tbody>";

        $no = 1;
        foreach ($dataSurat as $s) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$s['no_register']}</td>
                    <td>{$s['tujuan']}</td>
                    <td>{$s['perihal']}</td>
                    <td>{$s['nomor_surat']}</td>
                    <td>" . date('d-m-Y', strtotime($s['tanggal_surat'])) . "</td>
                </tr>";
            $no++;
        }

        echo "</tbody></table>";
        exit;
    }

    public function printPDF()
    {
        $app = new Aplikasi();

        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $builder = $this->model;
        if ($tahun && $tahun !== 'all') {
            $builder = $builder->where('YEAR(tanggal_surat)', $tahun);
        }
        if ($bulan && $bulan !== 'all') {
            $builder = $builder->where('MONTH(tanggal_surat)', $bulan);
        }

        $dataSurat = $builder->orderBy('tanggal_surat', 'ASC')->findAll();

        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false); // LANDSCAPE
        $pdf->SetTitle('Katalog Surat Keluar');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();

        // Header: Logo dan Identitas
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

        // Garis bawah logo
        $pdf->Ln(3);
        $pdf->SetLineWidth(0.3);
        $marginLeft  = $pdf->GetX();
        $marginRight = $pdf->getPageWidth() - $pdf->getMargins()['right'];
        $pdf->Line($marginLeft, $pdf->GetY(), $marginRight, $pdf->GetY());
        $pdf->Ln(5);

        // Judul
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'Katalog Surat Keluar Komisi Pemilihan Umum ' . $app->kabKota, 0, 1, 'C');

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $subjudul = ($bulan === 'all' ? '' : 'Bulan ' . $namaBulan[(int)$bulan] . ' ') . 'Tahun ' . $tahun;

        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 7, $subjudul, 0, 1, 'C');
        $pdf->Ln(3);

        // Table Header
        $pdf->SetLineWidth(0.2);
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C', 1);
        $pdf->Cell(30, 8, 'No Reg', 1, 0, 'C', 1);
        $pdf->Cell(50, 8, 'Tujuan', 1, 0, 'C', 1);
        $pdf->Cell(90, 8, 'Perihal', 1, 0, 'C', 1);
        $pdf->Cell(45, 8, 'No Surat', 1, 0, 'C', 1);
        $pdf->Cell(30, 8, 'Tanggal', 1, 1, 'C', 1);

        // Table Body
        $pdf->SetFont('helvetica', '', 10);
        $no = 1;

        foreach ($dataSurat as $s) {
            $fill = $no % 2 == 0;
            $pdf->SetFillColor(245, 245, 245);

            // Hitung tinggi sel berdasarkan isi terpanjang
            $h_tujuan = $pdf->getStringHeight(50, $s['tujuan']);
            $h_perihal = $pdf->getStringHeight(90, $s['perihal']);
            $h_nosurat = $pdf->getStringHeight(45, $s['nomor_surat']);
            $maxHeight = max($h_tujuan, $h_perihal, $h_nosurat, 8);

            $startX = $pdf->GetX();
            $startY = $pdf->GetY();

            $pdf->MultiCell(10, $maxHeight, $no++, 1, 'C', $fill, 0, $startX, $startY);
            $pdf->MultiCell(30, $maxHeight, $s['no_register'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
            $pdf->MultiCell(50, $maxHeight, $s['tujuan'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
            $pdf->MultiCell(90, $maxHeight, $s['perihal'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
            $pdf->MultiCell(45, $maxHeight, $s['nomor_surat'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
            $pdf->MultiCell(30, $maxHeight, date('d-m-Y', strtotime($s['tanggal_surat'])), 1, 'C', $fill, 1, $pdf->GetX(), $startY);
        }

        if (ob_get_length()) ob_end_clean();
        $pdf->Output('katalog_surat_keluar.pdf', 'I'); // 'D' = download, 'I' = inline
        exit;
    }




}
