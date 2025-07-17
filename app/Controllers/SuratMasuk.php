<?php

namespace App\Controllers;

use App\Models\SuratMasukModel;
use App\Models\SuratDisposisiModel;
use App\Models\NotifikasiModel;
use App\Models\UserModel;
use App\Libraries\PDFWithFooter;
use Config\Aplikasi;


use CodeIgniter\HTTP\Files\UploadedFile;

class SuratMasuk extends BaseController
{
    protected $suratMasukModel;

    public function __construct()
    {
        $this->suratMasukModel = new SuratMasukModel();
        $this->notifikasiModel = new notifikasiModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $keyword = $this->request->getGet('q');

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

        $data = [
            'surat'        => $surat,
            'pager'        => $this->suratMasukModel->pager,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'bulanIni'     => date('m'),
            'bulanList'    => $bulanList,
            'tahunList'    => $tahunList,
            'lastAgenda'   => $lastAgenda['no_agenda'] ?? '-',
            'keyword'      => $keyword,
        ];

        return view('surat_masuk/index', $data);
    }


    public function store()
    {
        $rules = [
            'no_agenda'         => 'required',
            'pengirim'          => 'required',
            'perihal'           => 'required',
            'nomor_surat'       => 'required',
            'tanggal_surat'     => 'required|valid_date',
            'tanggal_diterima'  => 'required|valid_date',
            'tags'              => 'required',
            'berkas'            => 'uploaded[berkas]|max_size[berkas,2048]|ext_in[berkas,pdf]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $tanggalDiterima = $this->request->getPost('tanggal_diterima');
        $tahun = date('Y', strtotime($tanggalDiterima));
        $folderPath = FCPATH . 'uploads/surat_masuk/' . $tahun;

        if (!is_dir($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        $file = $this->request->getFile('berkas');
        $fileName = time() . '_' . $file->getClientName();
        $file->move($folderPath, $fileName);
        $pathBerkas = $tahun . '/' . $fileName;

        $this->suratMasukModel->save([
            'no_agenda'         => $this->request->getPost('no_agenda'),
            'pengirim'          => $this->request->getPost('pengirim'),
            'perihal'           => $this->request->getPost('perihal'),
            'nomor_surat'       => $this->request->getPost('nomor_surat'),
            'tanggal_surat'     => $this->request->getPost('tanggal_surat'),
            'tanggal_diterima'  => $tanggalDiterima,
            'tags'              => $this->request->getPost('tags'),
            'berkas'            => $pathBerkas
        ]);

        return redirect()->back()->with('success', 'Surat masuk berhasil ditambahkan.');
    }

    public function update($id)
    {
        $surat = $this->suratMasukModel->find($id);
        if (!$surat) return redirect()->back()->with('error', 'Data tidak ditemukan.');

        $rules = [
            'no_agenda'         => 'required',
            'pengirim'          => 'required',
            'perihal'           => 'required',
            'nomor_surat'       => 'required',
            'tanggal_surat'     => 'required|valid_date',
            'tanggal_diterima'  => 'required|valid_date',
            'tags'              => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'no_agenda'         => $this->request->getPost('no_agenda'),
            'pengirim'          => $this->request->getPost('pengirim'),
            'perihal'           => $this->request->getPost('perihal'),
            'nomor_surat'       => $this->request->getPost('nomor_surat'),
            'tanggal_surat'     => $this->request->getPost('tanggal_surat'),
            'tanggal_diterima'  => $this->request->getPost('tanggal_diterima'),
            'tags'              => $this->request->getPost('tags'),
        ];

        // Jika file baru diunggah
        $file = $this->request->getFile('berkas');
        if ($file && $file->isValid()) {
            $tahun = date('Y', strtotime($data['tanggal_diterima']));
            $folderPath = FCPATH . 'uploads/surat_masuk/' . $tahun;

            if (!is_dir($folderPath)) {
                mkdir($folderPath, 0777, true);
            }

            $fileName = time() . '_' . $file->getClientName();
            $file->move($folderPath, $fileName);
            $pathBerkas = $tahun . '/' . $fileName;

            // Hapus file lama
            if (!empty($surat['berkas'])) {
                $oldPath = FCPATH . 'uploads/surat_masuk/' . $surat['berkas'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $data['berkas'] = $pathBerkas;
        }

        $this->suratMasukModel->update($id, $data);
        return redirect()->back()->with('success', 'Data berhasil diperbarui.');
    }

    public function delete($id)
    {
        $surat = $this->suratMasukModel->find($id);
        if (!$surat) return redirect()->back()->with('error', 'Data tidak ditemukan.');

        $path = FCPATH . 'uploads/surat_masuk/' . $surat['berkas'];
        if (file_exists($path)) {
            unlink($path);
        }

        $this->suratMasukModel->delete($id);
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }


    public function detil($id)
    {
        $surat = $this->suratMasukModel->find($id);
        if (!$surat) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Surat tidak ditemukan');

        $disposisiModel = new SuratDisposisiModel();
        $userModel = new UserModel();

        $data = [
            'userLevel' => session('level'),
            'userId'    => session('user_id'),
            'surat'     => $surat,
            'disposisi' => $disposisiModel->getBySurat($id),
            'users'     => $userModel->findAll(), // untuk tujuan disposisi
        ];

        return view('surat_masuk/detil', $data);
    }


    public function disposisi($suratId)
    {
        $validation = \Config\Services::validation();

        $rules = [
            'ke_user_id' => 'required|integer',
            'catatan'    => 'required|string'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $validation->getErrors());
        }

        $disposisiModel = new \App\Models\SuratDisposisiModel();
        $notifikasiModel = new \App\Models\NotifikasiModel();
        $userModel = new \App\Models\UserModel();
        $surat = $this->suratMasukModel->find($suratId);

        $dariUserId = $this->request->getPost('dari_user_id');
        $keUserId   = $this->request->getPost('ke_user_id');
        $catatan    = $this->request->getPost('catatan');

        // Simpan disposisi
        $disposisiModel->insert([
            'surat_masuk_id' => $suratId,
            'dari_user_id'   => $dariUserId,
            'ke_user_id'     => $keUserId,
            'catatan'        => $catatan,
            'created_at'     => date('Y-m-d H:i:s')
        ]);

        // Kirim notifikasi ke penerima disposisi
        $dariUser = $userModel->find($dariUserId);
        $notifikasiModel->insert([
            'user_id' => $keUserId,
            'judul'   => 'Disposisi Baru',
            'pesan'   => 'Anda menerima disposisi dari ' . $dariUser['nama'] . ' terkait surat: ' . $surat['perihal'],
            'created_at' => date('Y-m-d H:i:s'),
            'is_read' => 0
        ]);

        return redirect()->back()->with('success', 'Disposisi berhasil dikirim.');
    }

    public function hapusDisposisi($id)
    {
        $model = new \App\Models\SuratDisposisiModel();
        $disposisi = $model->find($id);

        if (!$disposisi) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        // Cek hak akses: pemilik atau admin/operator
        $currentUserId = session('user_id');
        $currentLevel  = session('level');

        if (
            $disposisi['dari_user_id'] != $currentUserId &&
            !in_array($currentLevel, ['admin', 'operator'])
        ) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus disposisi ini.');
        }

        $model->delete($id);
        return redirect()->back()->with('success', 'Disposisi berhasil dihapus.');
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
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $query = $this->suratMasukModel;
        if ($tahun && $tahun !== 'all') {
            $query = $query->where('YEAR(tanggal_diterima)', $tahun);
        }
        if ($bulan && $bulan !== 'all') {
            $query = $query->where('MONTH(tanggal_diterima)', $bulan);
        }

        $dataSurat = $query->orderBy('tanggal_diterima', 'ASC')->findAll();

        $app = new Aplikasi();

        // Header Excel
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"surat_masuk_{$tahun}_{$bulan}.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        echo "<h4>Katalog Surat Masuk KPU {$app->kabKota}</h4>";
        echo "<h4>Tahun {$tahun}</h4>";

        echo "<table border='1'>";
        echo "<thead>
                <tr>
                    <th>No</th>
                    <th>No Agenda</th>
                    <th>Pengirim</th>
                    <th>Perihal</th>
                    <th>Nomor Surat</th>
                    <th>Tanggal Surat</th>
                    <th>Tanggal Diterima</th>
                </tr>
            </thead><tbody>";

        $no = 1;
        foreach ($dataSurat as $s) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$s['no_agenda']}</td>
                    <td>{$s['pengirim']}</td>
                    <td>{$s['perihal']}</td>
                    <td>{$s['nomor_surat']}</td>
                    <td>" . date('d-m-Y', strtotime($s['tanggal_surat'])) . "</td>
                    <td>" . date('d-m-Y', strtotime($s['tanggal_diterima'])) . "</td>
                </tr>";
            $no++;
        }

        echo "</tbody></table>";
        exit;
    }

    public function printPDF()
    {
        $bulan = $this->request->getPost('bulan');
        $tahun = $this->request->getPost('tahun');

        $query = $this->suratMasukModel;
        if ($tahun && $tahun !== 'all') {
            $query = $query->where('YEAR(tanggal_diterima)', $tahun);
        }
        if ($bulan && $bulan !== 'all') {
            $query = $query->where('MONTH(tanggal_diterima)', $bulan);
        }

        $dataSurat = $query->orderBy('tanggal_diterima', 'ASC')->findAll();

        $app = new Aplikasi();
        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Katalog Surat Masuk');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 15);
        $pdf->AddPage();

        // Logo & Identitas
        $logoPath = FCPATH . 'assets/images/logo.png';
        if (file_exists($logoPath)) {
            $pdf->Image($logoPath, '', 10, 35, 25, '', '', '', false, 300, 'C');
        }
        $pdf->Ln(32);
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 6, 'KOMISI PEMILIHAN UMUM ' . strtoupper($app->kabKota), 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 6, $app->alamat, 0, 1, 'C');
        $pdf->Cell(0, 6, $app->ibuKota, 0, 1, 'C');

        $pdf->Ln(3);
        $pdf->SetLineWidth(0.4);        
        $marginLeft  = $pdf->GetX();             // biasanya 10
        $marginRight = $pdf->getPageWidth() - $pdf->getMargins()['right'];
        $pdf->Line($marginLeft, $pdf->GetY(), $marginRight, $pdf->GetY());

        $pdf->Ln(5);

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $subjudul = ($bulan === 'all' ? '' : 'Bulan ' . $namaBulan[(int)$bulan] . ' ') . 'Tahun ' . $tahun;

        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'Katalog Surat Masuk', 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 11);
        $pdf->Cell(0, 7, $subjudul, 0, 1, 'C');
        $pdf->Ln(4);

        // Tabel
        $pdf->SetLineWidth(0.2);

        // header tabel 
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(220, 220, 220);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C', 1);
        $pdf->Cell(25, 8, 'No Reg', 1, 0, 'C', 1);
        $pdf->Cell(40, 8, 'Pengirim', 1, 0, 'C', 1);
        $pdf->Cell(70, 8, 'Perihal', 1, 0, 'C', 1);
        $pdf->Cell(40, 8, 'No Surat', 1, 0, 'C', 1);
        $pdf->Cell(35, 8, 'Tgl Surat', 1, 0, 'C', 1);
        $pdf->Cell(35, 8, 'Tgl Diterima', 1, 1, 'C', 1);

        //baris tabel
        $pdf->SetFont('helvetica', '', 10);
        $no = 1;
        foreach ($dataSurat as $s) {
            $fill = $no % 2 == 0; // true untuk baris genap
            $pdf->SetFillColor(235, 235, 235); // abu-abu terang

                $lineHeight = 6;
                $h_pengirim = $pdf->getStringHeight(40, $s['pengirim']);
                $h_perihal  = $pdf->getStringHeight(70, $s['perihal']);
                $h_nomor    = $pdf->getStringHeight(40, $s['nomor_surat']);
                $maxHeight  = max($h_pengirim, $h_perihal, $h_nomor, $lineHeight);

                $startX = $pdf->GetX();
                $startY = $pdf->GetY();

                $pdf->MultiCell(10, $maxHeight, $no++, 1, 'C', $fill, 0, $startX, $startY);
                $pdf->MultiCell(25, $maxHeight, $s['no_agenda'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
                $pdf->MultiCell(40, $maxHeight, $s['pengirim'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
                $pdf->MultiCell(70, $maxHeight, $s['perihal'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
                $pdf->MultiCell(40, $maxHeight, $s['nomor_surat'], 1, 'L', $fill, 0, $pdf->GetX(), $startY);
                $pdf->MultiCell(35, $maxHeight, date('d-m-Y', strtotime($s['tanggal_surat'])), 1, 'C', $fill, 0, $pdf->GetX(), $startY);
                $pdf->MultiCell(35, $maxHeight, date('d-m-Y', strtotime($s['tanggal_diterima'])), 1, 'C', $fill, 1, $pdf->GetX(), $startY);
            }

        if (ob_get_length()) ob_end_clean();
        $pdf->Output('katalog_surat_masuk.pdf', 'D'); //Opsi: I D
        exit;
    }

}
