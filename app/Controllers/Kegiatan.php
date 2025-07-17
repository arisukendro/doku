<?php
namespace App\Controllers;

use App\Models\KegiatanModel;
use App\Models\LampiranModel;
use App\Models\UserModel;

class Kegiatan extends BaseController
{
    protected $kegiatanModel;
    protected $lampiranModel;

    public function __construct()
    {
        $this->kegiatanModel = new KegiatanModel();
        $this->lampiranModel = new LampiranModel();

        helper(['form','global_helper']);
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        $tahun = $this->request->getGet('tahun') ?? date('Y');

        $builder = $this->kegiatanModel->select('kegiatan.*, users.nama')
            ->join('users', 'users.id = kegiatan.user_id');

        if ($keyword) {
            $keywords = explode(' ', $keyword);
            $builder->groupStart();
            foreach ($keywords as $word) {
                $builder->orLike('judul', $word)
                        ->orLike('tags', $word);
            }
            $builder->groupEnd();
        }

        if ($tahun) {
            $builder->where('YEAR(tanggal)', $tahun);
        }

        $tahunList = (new KegiatanModel())
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        $data['tahunList'] = array_column($tahunList, 'tahun');


        $data['kegiatan'] = $builder->orderBy('tanggal', 'DESC')
                                    ->paginate(10, 'kegiatan');

        $data['pager'] = $this->kegiatanModel->pager;
        $data['keyword'] = $keyword;
        $data['tahun'] = $tahun;
        $data['currentPage'] = $this->request->getVar('page_kegiatan') ?? 1;

        return view('kegiatan/index', $data);
    }

    public function print()
    {
        $output = $this->request->getPost('output');
        $tahun = $this->request->getPost('tahun');

        if ($output === 'excel') {
            return $this->printExcel($tahun);
        } else {
            return $this->printPDF($tahun);
        }
    }

    public function printExcel($tahun)
    {
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"daftar_kegiatan_{$tahun}.xls\"");
        header("Pragma: no-cache");
        header("Expires: 0");

        $builder = $this->kegiatanModel->select('judul, tanggal, tags');

        if ($tahun !== 'all') {
            $builder->where('YEAR(tanggal)', $tahun);
        }

        $data = $builder->orderBy('tanggal', 'ASC')->findAll();

        echo "<table border='1'>";
        echo "<thead><tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Tags</th>
            </tr></thead><tbody>";

        $no = 1;
        foreach ($data as $row) {
            echo "<tr>
                    <td>{$no}</td>
                    <td>{$row['judul']}</td>
                    <td>" . date('d-m-Y', strtotime($row['tanggal'])) . "</td>
                    <td>{$row['tags']}</td>
                </tr>";
            $no++;
        }

        echo "</tbody></table>";
        exit;
    }

    public function printPDF($tahun)
    {
        $builder = $this->kegiatanModel->select('judul, tanggal, tags');

        if ($tahun !== 'all') {
            $builder->where('YEAR(tanggal)', $tahun);
        }

        $data = $builder->orderBy('tanggal', 'ASC')->findAll();

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Daftar Kegiatan');
        $pdf->SetMargins(10, 10, 10);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 10, 'Daftar Kegiatan', 0, 1, 'C');

        if ($tahun !== 'all') {
            $pdf->SetFont('helvetica', '', 12);
            $pdf->Cell(0, 8, "Tahun: $tahun", 0, 1, 'C');
        }

        $pdf->Ln(5);
        $pdf->SetFont('helvetica', 'B', 10);
        $pdf->SetFillColor(230, 230, 230);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C', 1);
        $pdf->Cell(90, 8, 'Judul', 1, 0, 'C', 1);
        $pdf->Cell(30, 8, 'Tanggal', 1, 0, 'C', 1);
        $pdf->Cell(60, 8, 'Tags', 1, 1, 'C', 1);

        $pdf->SetFont('helvetica', '', 10);
        $no = 1;
        foreach ($data as $row) {
            $pdf->Cell(10, 8, $no++, 1);
            $pdf->Cell(90, 8, $row['judul'], 1);
            $pdf->Cell(30, 8, date('d-m-Y', strtotime($row['tanggal'])), 1);
            $pdf->Cell(60, 8, $row['tags'], 1, 1);
        }

        if (ob_get_length()) ob_end_clean();
        $pdf->Output('daftar_kegiatan.pdf', 'I');
        exit;
    }

    public function store()
    {
        $rules = [
            'judul' => 'required|min_length[10]',
            'tanggal' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $this->kegiatanModel->save([
            'user_id' => session()->get('user_id'),
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'tags' => $this->request->getPost('tags')
        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function update($id)
    {
        $rules = [
            'judul' => 'required|min_length[10]',
            'tanggal' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $this->kegiatanModel->update($id, [
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'tags' => $this->request->getPost('tags')
        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->back()->with('error', 'Kegiatan tidak ditemukan.');
        }

        // Ambil semua lampiran terkait
        $lampiranList = $this->lampiranModel->where('kegiatan_id', $id)->findAll();

        // Hapus file fisik satu per satu
        foreach ($lampiranList as $lampiran) {
            $fullPath = FCPATH . 'uploads/kegiatan/' . $lampiran['nama_file'];
            if (is_file($fullPath)) {
                unlink($fullPath);
            }
        }

        // Hapus data lampiran di database
        $this->lampiranModel->where('kegiatan_id', $id)->delete();

        // Hapus data kegiatan
        $this->kegiatanModel->delete($id);

        return redirect()->back()->with('success', 'Kegiatan & semua lampiran berhasil dihapus.');
    }

    public function detil($id)
    {
        $kegiatan = $this->kegiatanModel
            ->select('kegiatan.*, users.nama')
            ->join('users', 'users.id = kegiatan.user_id')
            ->where('kegiatan.id', $id)
            ->first();
            
        // $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
        }

        $lampiran = $this->lampiranModel
            ->where('kegiatan_id', $id)
            // ->where('tipe', 'video')
            ->orderBy('uploaded_at', 'DESC')
            ->findAll();

        $data = [
            'kegiatan' => $kegiatan,
            'dokumen' => array_filter($lampiran, fn($f) => $f['tipe'] == 'dokumen'),
            'gambar' => array_filter($lampiran, fn($f) => $f['tipe'] == 'gambar'),
            'audio'  => array_filter($lampiran, fn($f) => $f['tipe'] == 'audio'),
            'video'  => array_filter($lampiran, fn($f) => $f['tipe'] == 'video'),
        ];

        return view('kegiatan/detil', $data);
    }

    public function simpanCatatan($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->back()->with('catatan_error', 'Kegiatan tidak ditemukan.');
        }

        $catatan = $this->request->getPost('catatan');
        if (!$catatan || trim($catatan) === '') {
            return redirect()->back()->with('catatan_error', 'Catatan tidak boleh kosong.');
        }

        $this->kegiatanModel->update($id, ['catatan' => $catatan]);
        return redirect()->back()->with('catatan_success', 'Data disimpan...');
    }

    public function upload($id, $tipe)
    {
        $file = $this->request->getFile('lampiran');
        if (!$file || !$file->isValid()) {
            $file = $this->request->getFile('file'); // default Dropzone
            if (!$file || !$file->isValid()) {
                return redirect()->back()->with('error', 'File tidak ditemukan atau tidak valid.');
            }
        }

        $allowed = [
            'dokumen' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
            'gambar' => ['jpg', 'jpeg', 'png', 'webp'],
            'audio' => ['mp3', 'wav', 'ogg', 'webm'],
            'video' => ['mp4', 'mkv', 'ogg', 'webm']
        ];

        if (!isset($allowed[$tipe])) {
            return redirect()->back()->with('error', 'Tipe lampiran tidak dikenal.');
        }

        if (!in_array($file->getExtension(), $allowed[$tipe])) {
            return redirect()->back()->with('error', 'Jenis file tidak diizinkan.');
        }

        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->back()->with('error', 'Kegiatan tidak ditemukan.');
        }

        $tahun = date('Y', strtotime($kegiatan['tanggal']));
        $folder = "uploads/kegiatan/$tipe/$tahun";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $originalName = pathinfo($file->getName(), PATHINFO_FILENAME);
        $extension = $file->getExtension();
        $timestamp = time();
        $namaBaru = url_title($originalName, '_', true) . "_$timestamp.$extension";

        $file->move($folder, $namaBaru);

        $this->lampiranModel->save([
            'kegiatan_id' => $id,
            'nama_file' => "$tipe/$tahun/$namaBaru",
            'tipe' => $tipe
        ]);

        return redirect()->back()->with('success', ucfirst($tipe) . ' berhasil diunggah.');
    }

    public function uploadAudio($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Kegiatan tidak ditemukan.");
        }

        $file = $this->request->getFile('audioBlob');
        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        // Nama file
        $namaInput = $this->request->getPost('audioName');
        $ext = $file->getExtension();

        if (empty($namaInput)) {
            $judulSlug = substr(preg_replace('/[^a-zA-Z0-9]/', '_', strtolower($kegiatan['judul'] ?? 'rekaman')), 0, 30);
            $namaInput = $judulSlug;
        }

        $tahun = date('Y', strtotime($kegiatan['tanggal']));
        $folder = "uploads/kegiatan/audio/$tahun";

        if (!is_dir(FCPATH . $folder)) {
            mkdir(FCPATH . $folder, 0777, true);
        }

        $newName = $namaInput . '_' . time() . '.' . $ext;

        // Simpan file ke folder yang benar
        $file->move(FCPATH . $folder, $newName);

        // Simpan ke database
        $this->lampiranModel->save([
            'kegiatan_id' => $id,
            'nama_file' => "audio/$tahun/$newName", // <== SIMPAN path relatif ini
            'tipe' => 'audio'
        ]);

        return redirect()->back()->with('success', 'Audio berhasil diunggah.');
    }
    
    public function transkripAudio($id)
    {
        helper('transkrip_helper'); 

        $lampiran = $this->lampiranModel->find($id);
        if (!$lampiran || $lampiran['tipe'] !== 'audio') {
            return $this->response->setJSON(['success' => false, 'message' => 'Audio tidak ditemukan.']);
        }

        $force = $this->request->getGet('force'); // gunakan ?force=1 di URL untuk retranskripsi paksa

        // ✅ Jika sudah ada dan tidak dipaksa, tampilkan hasil dari DB
        if (!$force && !empty($lampiran['transkrip'])) {
            return $this->response->setJSON([
                'success' => true,
                'text' => $lampiran['transkrip']
            ]);
        }

        $fullPath = FCPATH . 'uploads/kegiatan/' . $lampiran['nama_file'];
        if (!file_exists($fullPath)) {
            return $this->response->setJSON(['success' => false, 'message' => 'File audio tidak ditemukan.']);
        }

        try {
            $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL, 'http://host.docker.internal:5000/transkrip');
            curl_setopt($ch, CURLOPT_URL, 'http://whisper-app:5000/transkrip');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);

            $cfile = new \CURLFile($fullPath, mime_content_type($fullPath), basename($fullPath));
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($httpCode != 200 || !$response) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menghubungi server Flask. ' . ($curlError ?: 'HTTP ' . $httpCode)
                ]);
            }

            $data = json_decode($response, true);
            if (!isset($data['success']) || !$data['success']) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $data['message'] ?? 'Gagal memproses transkripsi.'
                ]);
            }

            // ✅ Format hasil transkripsi
            if (!empty($data['segments']) && is_array($data['segments'])) {
                $teksFormatted = formatTranskripWithTime($data['segments']);
            } else {
                $teksFormatted = formatTranskrip($data['text'] ?? '');
            }

            // ✅ Tambahkan sumber file
            $namaFile = basename($lampiran['nama_file']);
            $teksFormatted = "<p><em>Sumber: $namaFile</em></p>" . $teksFormatted;

            // ✅ Simpan ke DB
            $this->lampiranModel->update($id, ['transkrip' => $teksFormatted]);

            return $this->response->setJSON([
                'success' => true,
                'text' => $teksFormatted
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }


    public function hapusLampiran($id)
    {
        $lampiran = $this->lampiranModel->find($id);
        if (!$lampiran) {
            return redirect()->back()->with('error', 'Lampiran tidak ditemukan.');
        }

        $fullPath = FCPATH . 'uploads/kegiatan/' . $lampiran['nama_file'];
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        $this->lampiranModel->delete($id);
        return redirect()->back()->with('success', 'Lampiran berhasil dihapus.');
    }

    
}
