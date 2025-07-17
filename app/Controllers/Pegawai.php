<?php

namespace App\Controllers;

use App\Models\PegawaiModel;
use App\Models\BerkasPegawaiModel;
use App\Models\DivisiKomisionerModel;
use App\Models\SubbagianSekretariatModel;
use App\Models\JabatanKomisionerModel;
use App\Models\JabatanSekretariatModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;

class Pegawai extends BaseController
{
    protected $pegawaiModel, $berkasModel, $divisiKomisionerModel,
              $subbagianModel, $jabatanKomisionerModel, $jabatanSekretariatModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->berkasModel = new BerkasPegawaiModel();
        $this->divisiKomisionerModel = new DivisiKomisionerModel();
        $this->subbagianModel = new SubbagianSekretariatModel();
        $this->jabatanKomisionerModel = new JabatanKomisionerModel();
        $this->jabatanSekretariatModel = new JabatanSekretariatModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $kelompok = $this->request->getGet('kelompok');
        $jenis = $this->request->getGet('jenis');

        $builder = $this->pegawaiModel;

        if ($keyword) {
            $builder->like('nama', $keyword);
        }

        if ($kelompok) {
            $builder->where('kelompok', $kelompok);
        }

        if ($jenis) {
            $builder->where('jenis_kepegawaian', $jenis);
        }

        $data['pegawai'] = $builder
            ->orderBy('nama', 'ASC')
            ->paginate(10, 'pegawai');

        $data['pager'] = $this->pegawaiModel->pager;

        // Untuk lookup nama jabatan/divisi
        $data['jabatanKomisioner'] = model('JabatanKomisionerModel')->findAll();
        $data['jabatanSekretariat'] = model('JabatanSekretariatModel')->findAll();
        $data['divisiKomisioner'] = model('DivisiKomisionerModel')->findAll();
        $data['subbagianSekretariat'] = model('SubbagianSekretariatModel')->findAll();

        // ⬅️ Kirim request ke view agar bisa ambil query string
        $data['request'] = $this->request;

        return view('kepegawaian/pegawai_index', $data);
    }


    public function form($id = null)
    {
        $data['pegawai'] = $id ? $this->pegawaiModel->find($id) : null;

        $data['jabatanKomisioner'] = $this->jabatanKomisionerModel->orderBy('urutan')->findAll();
        $data['jabatanSekretariat'] = $this->jabatanSekretariatModel->orderBy('urutan')->findAll();
        $data['divisiKomisioner'] = $this->divisiKomisionerModel->orderBy('nama')->findAll();
        $data['subbagianSekretariat'] = $this->subbagianModel->orderBy('nama')->findAll();

        return view('kepegawaian/pegawai_form', $data);
    }

    public function formImport()
    {
        return view('kepegawaian/pegawai_import');
    }

    public function import()
    {
        $file = $this->request->getFile('file_excel');
        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $ext = $file->getClientExtension();
        if (!in_array($ext, ['xls', 'xlsx'])) {
            return redirect()->back()->with('error', 'Hanya file Excel (.xls / .xlsx) yang diperbolehkan.');
        }

        $reader = ($ext == 'xls') ? new \PhpOffice\PhpSpreadsheet\Reader\Xls() : new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        $spreadsheet = $reader->load($file->getTempName());
        $sheet = $spreadsheet->getActiveSheet()->toArray();

        $errors = [];
        $jumlah = 0;

        foreach ($sheet as $i => $row) {
            if ($i == 0) continue; // skip header

            if (count($row) < 13) {
                $errors[] = "Baris ke-$i: Jumlah kolom tidak sesuai (ditemukan " . count($row) . " kolom).";
                continue;
            }

            // Ambil kolom berdasarkan urutan
            [$nama, $nik, $nip, $kelompok, $jabatan_id, $divisi_id, $jenis_kepegawaian, $nama_jabatan_fungsional, $jenis_kelamin, $tempat_lahir, $tanggal_lahir, $email, $no_hp] = $row;

            // Validasi kolom penting
            if (!$nama || !$nik || !$kelompok || !$jabatan_id) {
                $errors[] = "Baris ke-$i: Kolom wajib (nama, NIK, kelompok, jabatan_id) tidak boleh kosong.";
                continue;
            }

            // Validasi format tanggal
            if ($tanggal_lahir && !strtotime($tanggal_lahir)) {
                $errors[] = "Baris ke-$i: Format tanggal lahir tidak valid.";
                continue;
            }

            // Hindari duplikat NIK
            if ($this->pegawaiModel->where('nik', $nik)->countAllResults() > 0) {
                $errors[] = "Baris ke-$i: NIK $nik sudah ada dalam database.";
                continue;
            }

            $data = [
                'nama' => $nama,
                'nik' => $nik,
                'nip' => $nip,
                'kelompok' => strtolower($kelompok),
                'jabatan_id' => $jabatan_id,
                'divisi_id' => $divisi_id,
                'jenis_kepegawaian' => $jenis_kepegawaian,
                'nama_jabatan_fungsional' => $nama_jabatan_fungsional,
                'jenis_kelamin' => $jenis_kelamin,
                'tempat_lahir' => $tempat_lahir,
                'tanggal_lahir' => date('Y-m-d', strtotime($tanggal_lahir)),
                'email' => $email,
                'no_hp' => $no_hp,
            ];

            $this->pegawaiModel->insert($data);
            $jumlah++;
        }

        if (!empty($errors)) {
            session()->setFlashdata('error', "Sebagian data gagal diimpor:<br><ul><li>" . implode("</li><li>", $errors) . "</li></ul>");
        }

        if ($jumlah > 0) {
            session()->setFlashdata('success', "$jumlah data pegawai berhasil diimpor.");
        }

        return redirect()->to(site_url('pegawai'));
    }


    public function save()
    {
        $data = $this->request->getPost();
        $id = $data['id'] ?? null;

        // Validasi minimal yang wajib diisi
        $rules = [
            'nama' => 'required',
            'nik' => 'required',
            'kelompok' => 'required',
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'jabatan_id' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Lengkapi semua data yang wajib diisi.');
        }

        $saveData = [
            'nik' => $data['nik'],
            'nama' => $data['nama'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'kelompok' => $data['kelompok'],
            'jabatan_id' => $data['jabatan_id'] ?? null,
            'nama_jabatan_fungsional' => $data['nama_jabatan_fungsional'] ?? null,
            'divisi_id' => $data['divisi_id'] ?? null,
            'nip' => null,
            'jenis_kepegawaian' => null,
        ];

        // Hanya untuk sekretariat
        if ($data['kelompok'] === 'sekretariat') {
            $saveData['nip'] = $data['nip'] ?? null;
            $saveData['jenis_kepegawaian'] = $data['jenis_kepegawaian'] ?? null;
        }

        // Upload foto jika ada
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $fotoBaru = $foto->getRandomName();
            $foto->move('uploads/foto_pegawai', $fotoBaru);

            if (!empty($id)) {
                $lama = $this->pegawaiModel->find($id);
                if ($lama && !empty($lama['foto']) && is_file('uploads/foto_pegawai/' . $lama['foto'])) {
                    unlink('uploads/foto_pegawai/' . $lama['foto']);
                }
            }
            $saveData['foto'] = $fotoBaru;
        }

        if ($id) {
            $this->pegawaiModel->update($id, $saveData);
            return redirect()->to(site_url('pegawai'))->with('success', 'Data pegawai berhasil diperbarui.');
        } else {
            $this->pegawaiModel->insert($saveData);
            return redirect()->to(site_url('pegawai'))->with('success', 'Data pegawai berhasil ditambahkan.');
        }
    }

    public function save2()
    {
        // Validasi singkat
        $data = $this->request->getPost();

        $id = $data['id'] ?? null;

        $saveData = [
            'nama' => $data['nama'],
            'nip' => $data['nip'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'kelompok' => $data['kelompok'],
            'jabatan_id' => $data['jabatan_id'],
            'divisi_id' => $data['divisi_id'],
            'jenis_kepegawaian' => $data['jenis_kepegawaian'],
        ];

        $foto = $this->request->getFile('foto');
        $fotoBaru = null;

        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $fotoBaru = $foto->getRandomName();
            $foto->move('uploads/foto_pegawai', $fotoBaru);

            // Hapus foto lama (jika ada)
            if (!empty($data['id'])) {
                $lama = $this->pegawaiModel->find($data['id']);
                if ($lama && !empty($lama['foto']) && is_file('uploads/foto_pegawai/' . $lama['foto'])) {
                    unlink('uploads/foto_pegawai/' . $lama['foto']);
                }
            }

            // Simpan ke array yang dikirim ke DB
            $saveData['foto'] = $fotoBaru;
        }


        if ($id) {
            $this->pegawaiModel->update($id, $saveData);
            return redirect()->to(site_url('pegawai'))->with('success', 'Data diperbarui.');
        } else {
            $this->pegawaiModel->insert($saveData);
            return redirect()->to(site_url('pegawai'))->with('success', 'Data ditambahkan.');
        }
    }

    public function delete($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        if (!$pegawai) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        }

        // 🔴 Hapus foto profil (jika ada)
        if (!empty($pegawai['foto'])) {
            $fotoPath = 'uploads/foto_pegawai/' . $pegawai['foto'];
            if (is_file($fotoPath)) {
                unlink($fotoPath);
            }
        }

        // 🔴 Hapus semua berkas lampiran (DB + file)
        $berkasList = $this->berkasModel->where('pegawai_id', $id)->findAll();
        foreach ($berkasList as $b) {
            if (!empty($b['path']) && is_file($b['path'])) {
                unlink($b['path']);
            }
        }
        $this->berkasModel->where('pegawai_id', $id)->delete();

        // 🔴 Hapus data pegawai
        $this->pegawaiModel->delete($id);

        return redirect()->back()->with('success', 'Pegawai dan semua berkas berhasil dihapus.');
    }


    public function detil($id)
    {
        $pegawai = $this->pegawaiModel->find($id);
        if (!$pegawai) {
            return redirect()->to(site_url('pegawai'))->with('error', 'Data pegawai tidak ditemukan');
        }

        $berkas = $this->berkasModel
            ->where('pegawai_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Ambil nama jabatan & divisi/subbagian
        $jabatanNama = '-';
        $divisiNama = '-';

        if ($pegawai['kelompok'] === 'komisioner') {
            $jabatan = model('JabatanKomisionerModel')->find($pegawai['jabatan_id']);
            $divisi  = model('DivisiKomisionerModel')->find($pegawai['divisi_id']);
            $jabatanNama = $jabatan['nama'] ?? '-';
            $divisiNama  = $divisi['nama'] ?? '-';
        } elseif ($pegawai['kelompok'] === 'sekretariat') {
            $jabatan = model('JabatanSekretariatModel')->find($pegawai['jabatan_id']);
            $divisi  = model('SubbagianSekretariatModel')->find($pegawai['divisi_id']);
            $jabatanNama = $jabatan['nama'] ?? '-';
            $divisiNama  = $divisi['nama'] ?? '-';
        }

        // Kirim ke view
        $data = [
            'pegawai' => $pegawai,
            'berkas'  => $berkas,
            'jabatan_nama' => $jabatanNama,
            'divisi_nama' => $divisiNama
        ];


        return view('kepegawaian/pegawai_detil', $data);
    }

    public function upload()
    {
        $file = $this->request->getFile('file');
        $data = $this->request->getPost();

        if ($file->isValid() && !$file->hasMoved()) {
            $namaBaru = $file->getRandomName();
            $file->move('uploads/berkas_pegawai', $namaBaru);

            $this->berkasModel->insert([
                'pegawai_id' => $data['pegawai_id'],
                'nama' => $data['nama'],
                'jenis_berkas' => $data['jenis_berkas'],
                'file' => $namaBaru,
                'path' => 'uploads/berkas_pegawai/' . $namaBaru
            ]);

            return redirect()->to(site_url('pegawai/detil/' . $data['pegawai_id']))
                            ->with('success', 'Berkas berhasil diupload');
        }

        return redirect()->back()->with('error', 'Upload gagal.');
    }

    public function deleteBerkas($id)
    {
        $berkas = $this->berkasModel->find($id);
        if (!$berkas) {
            return redirect()->back()->with('error', 'Berkas tidak ditemukan.');
        }

        // Hapus file dari sistem
        if (is_file($berkas['path'])) {
            unlink($berkas['path']);
        }

        // Hapus dari DB
        $this->berkasModel->delete($id);

        return redirect()->to(site_url('pegawai/detil/' . $berkas['pegawai_id']))
                        ->with('success', 'Berkas berhasil dihapus.');
    }



}
