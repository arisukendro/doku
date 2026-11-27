<?php
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\{
    PegawaiModel,
    BerkasPegawaiModel,
    UnitKerjaModel,
    JabatanModel,
    RiwayatSkModel,
    CutiModel,
    RiwayatPendidikanModel,
    RiwayatPelatihanModel
};

use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;

class Pegawai extends BaseController
{
    protected $pegawaiModel, $berkasModel, $unitKerjaModel, $jabatanModel;
    protected $riwayatSkModel, $cutiModel, $riwayatPendidikanModel, $riwayatPelatihanModel;

    public function __construct()
    {
        $this->pegawaiModel          = new PegawaiModel();
        $this->berkasModel           = new BerkasPegawaiModel();
        $this->unitKerjaModel        = new UnitKerjaModel();
        $this->jabatanModel          = new JabatanModel();
        $this->riwayatSkModel        = new RiwayatSkModel();
        $this->cutiModel      = new CutiModel();
        $this->riwayatPendidikanModel= new RiwayatPendidikanModel();
        $this->riwayatPelatihanModel = new RiwayatPelatihanModel();
        helper(['form', 'url', 'pegawai']);
    }



    /**
     * 🔍 profil pegawai + relasi
     */
    public function profil()
    {
        $id= session('pegawai_id');

        $pegawai = $this->pegawaiModel
            ->select('pegawai.*, jabatan.nama AS nama_jabatan, unit_kerja.nama AS nama_unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->find($id);

        if (!$pegawai) {
            return redirect()->to(site_url('pegawai'))->with('error', 'Data pegawai tidak ditemukan.');
        }

        // Hitung masa kerja aktual untuk pegawai yang sedang login
        $sk_terbaru = $this->riwayatSkModel
            ->where('pegawai_id', $id)
            ->orderBy('tanggal_sk', 'DESC')
            ->first();
        if ($sk_terbaru) {
            // Ambil tanggal SK terakhir
            $tanggal_sk = new \DateTime($sk_terbaru['tanggal_sk']);
            $hari_ini   = new \DateTime();

            // Hitung selisih sejak tanggal SK
            $interval = $hari_ini->diff($tanggal_sk);

            // Tambahkan selisih ke masa kerja awal
            $masa_kerja_tahun = (int)$sk_terbaru['masa_kerja_tahun'] + $interval->y;
            $masa_kerja_bulan = (int)$sk_terbaru['masa_kerja_bulan'] + $interval->m;

            // Jika bulan lebih dari 12, ubah ke tahun
            if ($masa_kerja_bulan >= 12) {
                $masa_kerja_tahun += floor($masa_kerja_bulan / 12);
                $masa_kerja_bulan = $masa_kerja_bulan % 12;
            }

            // Tambahkan ke array untuk dikirim ke view
            $sk_terbaru['masa_kerja_tahun_aktual'] = $masa_kerja_tahun;
            $sk_terbaru['masa_kerja_bulan_aktual'] = $masa_kerja_bulan;
        }

        $data = [
            'title' => 'Profil Pegawai',
            'pegawai' => $pegawai,
            'sk_terbaru' => $sk_terbaru,
            'berkas' => $this->berkasModel->where('pegawai_id', $id)->findAll(),
            'riwayat_sk' => $this->riwayatSkModel->where('pegawai_id', $id)->orderBy('tanggal_sk', 'DESC')->findAll(),
            'riwayat_pendidikan' => $this->riwayatPendidikanModel->where('pegawai_id', $id)->orderBy('tahun_lulus', 'DESC')->findAll(),
            'riwayat_pelatihan' => $this->riwayatPelatihanModel->where('pegawai_id', $id)->orderBy('tahun', 'DESC')->findAll(),
            'daftar_pegawai' => $this->pegawaiModel->orderBy('nama', 'ASC')->findAll(),
        ];

        return view('Modules\Kepegawaian\Views\pegawai\profil', $data);
    }

    /**
     * ✏️ Form edit pegawai
     */
    public function form()
    {
        $id = session('pegawai_id');
        $pegawai = $id ? $this->pegawaiModel->find($id) : [];    

        $data = [
            'title'  =>  'Ubah Profil',            
            'pegawai'    => $pegawai,
            'jabatan'     => $this->jabatanModel->orderBy('urutan', 'ASC')->findAll(),
            'unitKerja'   => $this->unitKerjaModel->orderBy('nama', 'ASC')->findAll(),
            'pegawaiList' => $this->pegawaiModel->select('id, nama')->orderBy('nama', 'ASC')->findAll(),
        ];

        return view('Modules\Kepegawaian\Views\pegawai\form', $data);
    }


    /**
     * 💾 Simpan update data pegawai
     */
    public function save()
    {
        $data = $this->request->getPost();
        $id   = $data['id'] ?? null;

        $validation = \Config\Services::validation();

        // --- Aturan dasar ---
        $rules = [
            'nama'   => 'required',
            'nik'    => $id 
                ? "required|numeric|exact_length[16]|is_unique[pegawai.nik,id,{$id}]"
                : "required|numeric|exact_length[16]|is_unique[pegawai.nik]",
            'kelompok'      => 'required',
            'jenis_kelamin' => 'required',
            'email'         => $id
                ? "required|valid_email|is_unique[pegawai.email,id,{$id}]"
                : 'required|valid_email|is_unique[pegawai.email]',
        ];

        // --- Aturan tambahan berdasarkan jenis kepegawaian ---
        $jenis = $data['jenis_kepegawaian'] ?? '';

        if ($jenis === 'PNS') {
            $rules['nip']      = 'required';
            $rules['golongan'] = 'required';
            $rules['pangkat']  = 'required';
        } elseif ($jenis === 'PPPK') {
            $rules['nip']      = 'required';
            $rules['golongan'] = 'permit_empty';
            $rules['pangkat']  = 'permit_empty';
        } else {
            // Non-PNS dan Non-PPPK (Tenaga Pendukung, Magang, dll)
            $rules['nip']      = 'permit_empty';
            $rules['golongan'] = 'permit_empty';
            $rules['pangkat']  = 'permit_empty';
        }

        // --- Jalankan validasi ---
        if (! $validation->setRules($rules)->run($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors());
        }

        $emailBaru = trim((string) ($data['email'] ?? ''));

        // Pastikan email baru tidak dipakai oleh username akun user lain
        $userModel = new \Modules\User\Models\UserModel();
        $userConflictQuery = $userModel->where('username', $emailBaru);
        if ($id) {
            $userConflictQuery->where('pegawai_id !=', (int) $id);
        }
        if ($userConflictQuery->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email tersebut sudah digunakan sebagai username akun login lain.');
        }

        // --- Siapkan data untuk disimpan ---
        $saveData = [
            'nik'               => $data['nik'],
            'gelar_depan'       => trim((string) ($data['gelar_depan'] ?? '')) ?: null,
            'nama'              => $data['nama'],
            'gelar_belakang'    => trim((string) ($data['gelar_belakang'] ?? '')) ?: null,
            'alamat'            => $data['alamat'] ?? '',
            'jenis_kelamin'     => $data['jenis_kelamin'],
            'tempat_lahir'      => $data['tempat_lahir'] ?? '',
            'tanggal_lahir'     => $data['tanggal_lahir'] ?? null,
            'email'             => $emailBaru,
            'no_hp'             => $data['no_hp'] ?? '',
            'kelompok'          => $data['kelompok'],
            'jabatan_id'        => $data['jabatan_id'] ?? null,
            'unit_id'           => $data['unit_id'] ?? null,
            'jenis_kepegawaian' => $jenis,
        ];

        // --- Tambahan sesuai status kepegawaian ---
        if ($jenis === 'PNS') {
            $saveData['nip']      = $data['nip'] ?? '';
            $saveData['golongan'] = $data['golongan'] ?? '';
            $saveData['pangkat']  = $data['pangkat'] ?? '';
        } elseif ($jenis === 'PPPK') {
            $saveData['nip']      = $data['nip'] ?? '';
            $saveData['golongan'] = null;
            $saveData['pangkat']  = null;
        } else {
            // reset field biar tidak ada sisa data lama
            $saveData['nip']      = null;
            $saveData['golongan'] = null;
            $saveData['pangkat']  = null;
        }

        // --- Upload foto jika ada ---
        $foto = $this->request->getFile('foto');
        if ($foto && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
            $fotoError = $this->validateImageUpload($foto, 'foto');
            if ($fotoError !== null) {
                return redirect()->back()->withInput()->with('error', $fotoError);
            }
        }
        if ($foto && $foto->isValid() && !$foto->hasMoved()) {
            $newName = $foto->getRandomName();
            $foto->move('uploads/foto_pegawai', $newName);
            $saveData['foto'] = $newName;
        }

         // --- Upload tanda tangan jika ada ---
        $tanda_tangan = $this->request->getFile('tanda_tangan');
        if ($tanda_tangan && $tanda_tangan->getError() !== UPLOAD_ERR_NO_FILE) {
            $ttdError = $this->validateImageUpload($tanda_tangan, 'tanda tangan');
            if ($ttdError !== null) {
                return redirect()->back()->withInput()->with('error', $ttdError);
            }
        }
        if ($tanda_tangan && $tanda_tangan->isValid() && !$tanda_tangan->hasMoved()) {
            $newName = $tanda_tangan->getRandomName();
            $tanda_tangan->move('uploads/tanda_tangan', $newName);
            $saveData['berkas_tanda_tangan'] = $newName;
        }

        // --- Simpan / update ke database secara transaksional ---
        $db = \Config\Database::connect();
        $db->transBegin();

        if ($id) {
            $oldPegawai = $this->pegawaiModel->find($id);
            $emailBerubah = $oldPegawai && strtolower((string) ($oldPegawai['email'] ?? '')) !== strtolower($emailBaru);

            $this->pegawaiModel->update($id, $saveData);

            // Sinkronkan username akun login milik pegawai
            if ($emailBerubah) {
                $userModel->where('pegawai_id', (int) $id)
                    ->set(['username' => $emailBaru])
                    ->update();

                if ((int) session('pegawai_id') === (int) $id) {
                    session()->set('username', $emailBaru);
                }
            }

            $msg = $emailBerubah
                ? 'Data pegawai berhasil diperbarui. Gunakan email baru untuk login berikutnya.'
                : 'Data pegawai berhasil diperbarui.';
        } else {
            $this->pegawaiModel->insert($saveData);
            $msg = 'Data pegawai berhasil ditambahkan.';
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data pegawai.');
        }

        $db->transCommit();

        return redirect()->to(site_url('profil'))->with('success', $msg);
    }

    private function validateImageUpload($file, string $label): ?string
    {
        if (!$file->isValid()) {
            return 'Upload ' . $label . ' tidak valid.';
        }

        $maxBytes = 2 * 1024 * 1024;
        if ((int) $file->getSize() > $maxBytes) {
            return 'Ukuran file ' . $label . ' maksimal 2MB.';
        }

        $ext = strtolower((string) $file->getClientExtension());
        $mime = strtolower((string) $file->getClientMimeType());
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp'];

        if (!in_array($ext, $allowedExt, true) || !in_array($mime, $allowedMime, true)) {
            return 'Format file ' . $label . ' harus JPG, JPEG, PNG, atau WEBP.';
        }

        return null;
    }

}
