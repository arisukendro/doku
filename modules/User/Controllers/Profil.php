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

    
}
