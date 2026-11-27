<?php
namespace Modules\User\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\User\Models\UserModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class User extends BaseController
{
    protected $userModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->pegawaiModel = new PegawaiModel();
        helper(['form']);
    }

    public function updatePassword()
    {
        $userId = session('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi   = $this->request->getPost('konfirmasi');

        // Cek password lama
        if (!password_verify($passwordLama, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        // Pastikan password baru cocok
        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
        }

        // Pastikan password baru tidak sama dengan lama
        if (password_verify($passwordBaru, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        // Update password
        $this->userModel->update($userId, [
            'password_hash' => password_hash($passwordBaru, PASSWORD_BCRYPT),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }


}
