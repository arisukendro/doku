<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profil extends BaseController
{
    protected $userModel;
    
    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session('user_id');
        $user = $this->userModel->find($userId);
        return view('profil/index', ['user' => $user]);
    }

    public function update()
    {
        $userId = session('user_id');
        $data = $this->request->getPost([
            'nama', 'jabatan'
        ]);

        $this->userModel->update($userId, $data);
        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function passwordForm()
    {
        return view('profil/password');
    }

    public function changePassword()
    {
        $userId = session('user_id');
        $user = $this->userModel->find($userId);

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi = $this->request->getPost('konfirmasi');

        if (!password_verify($passwordLama, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
        }

        $this->userModel->update($userId, [
            'password_hash' => password_hash($passwordBaru, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/profil')->with('success', 'Password berhasil diubah.');
    }
}
