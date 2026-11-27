<?php

namespace Modules\Kepegawaian\Controllers;
use Modules\Core\Controllers\BaseController;

use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\BerkasPegawaiModel;
use Modules\Kepegawaian\Models\DivisiKomisionerModel;
use Modules\Kepegawaian\Models\SubbagianSekretariatModel;
use Modules\Kepegawaian\Models\JabatanKomisionerModel;
use Modules\Kepegawaian\Models\JabatanSekretariatModel;
use Modules\Kepegawaian\Models\RiwayatSkModel;
use Modules\Kepegawaian\Models\RiwayatCutiModel;
use Modules\Kepegawaian\Models\RiwayatPendidikanModel;
use Modules\Kepegawaian\Models\RiwayatPelatihanModel;
use Modules\User\Models\UserModel;


class Profil extends BaseController
{
    protected $pegawaiModel, $berkasModel, $divisiKomisionerModel,
              $subbagianModel, $jabatanKomisionerModel, $jabatanSekretariatModel, $userModel;

    public function __construct()
    {
        $this->pegawaiModel = new PegawaiModel();
        $this->berkasModel = new BerkasPegawaiModel();
        $this->divisiKomisionerModel = new DivisiKomisionerModel();
        $this->subbagianModel = new SubbagianSekretariatModel();
        $this->jabatanKomisionerModel = new JabatanKomisionerModel();
        $this->jabatanSekretariatModel = new JabatanSekretariatModel();
        $this->riwayatPendidikanModel = new RiwayatPendidikanModel();
        $this->riwayatSkModel = new RiwayatSkModel();
        $this->riwayatCutiModel = new RiwayatCutiModel();
        $this->riwayatPelatihanModel = new RiwayatPelatihanModel();
        $this->userModel = new UserModel();

        $this->session       = session();
        helper(['form', 'url']);

    }

    public function index()
    {
        // Pastikan user login
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        // $userId    = $this->session->get('user_id');
        $id = $this->session->get('pegawai_id');

        $pegawai = $this->pegawaiModel->find($id);
        if (!$pegawai) {
            return redirect()->to(site_url('pegawai'))->with('error', 'Data pegawai tidak ditemukan');
        }

        $berkas = $this->berkasModel
            ->where('pegawai_id', $id)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $jabatanNama = '-';
        $divisiNama = '-';

        if ($pegawai['kelompok'] === 'komisioner') {
            $jabatan = $this->jabatanKomisionerModel->find($pegawai['jabatan_id']);
            $divisi  = $this->divisiKomisionerModel->find($pegawai['divisi_id']);
            $jabatanNama = $jabatan['nama'] ?? '-';
            $divisiNama  = $divisi['nama'] ?? '-';
        } elseif ($pegawai['kelompok'] === 'sekretariat') {
            $jabatan = $this->jabatanSekretariatModel->find($pegawai['jabatan_id']);
            $divisi  = $this->subbagianModel->find($pegawai['divisi_id']);
            $jabatanNama = $jabatan['nama'] ?? '-';
            $divisiNama  = $divisi['nama'] ?? '-';
        }

        $data = [
            'pegawai' => $pegawai,
            'berkas'  => $berkas,
            'jabatan_nama' => $jabatanNama,
            'divisi_nama' => $divisiNama,
            'riwayat_sk' => $this->riwayatSkModel
                ->where('pegawai_id', $id)
                ->orderBy('tanggal_sk', 'DESC')
                ->findAll(),
            'riwayat_pendidikan' => $this->riwayatPendidikanModel
                ->where('pegawai_id', $id)
                ->orderBy('tahun_lulus', 'DESC')
                ->findAll(),
            'riwayat_cuti' => $this->riwayatCutiModel
                ->where('pegawai_id', $id)
                ->orderBy('created_at', 'DESC')
                ->findAll(),
            'riwayat_pelatihan' => $this->riwayatPelatihanModel
                ->where('pegawai_id', $id)
                ->orderBy('tahun', 'DESC')
                ->findAll(),

            // ⬅️ FIX: kirim daftar pegawai agar bisa dipakai di modal cuti
            'daftar_pegawai' => $this->pegawaiModel
                ->orderBy('nama', 'ASC')
                ->findAll(),
        ];

        return view('Modules\Kepegawaian\Views\profil\index', $data);
    }
    
    /**
     * Halaman ganti password
     */
    public function password()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Ganti Password',
        ];

        return view('Modules\Kepegawaian\Views\profil\password', $data);
    }

    /**
     * Proses update password
     */
    public function updatePassword()
    {
        if (!$this->session->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $userId = $this->session->get('user_id');

        $rules = [
            'password_lama' => 'required',
            'password_baru' => 'required|min_length[6]',
            'konfirmasi'    => 'required|matches[password_baru]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal. Periksa input Anda.');
        }

        $user = $this->userModel->find($userId);

        if (!$user || !password_verify($this->request->getPost('password_lama'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        $newHash = password_hash($this->request->getPost('password_baru'), PASSWORD_BCRYPT);

        $this->userModel->update($userId, [
            'password_hash' => $newHash,
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/profil/password')->with('success', 'Password berhasil diperbarui.');
    }
}
