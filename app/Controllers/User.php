<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class User extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form']);
    }

    public function index()
    {
        $search = $this->request->getGet('search');
        $level  = $this->request->getGet('level');

        $builder = $this->userModel;

        if ($search) {
            $builder = $builder->like('nama', $search)->orLike('username', $search);
        }

        if ($level) {
            $builder = $builder->where('level', $level);
        }

        $data = [
            'users'  => $builder->orderBy('created_at', 'DESC')->paginate(10),
            'pager'  => $this->userModel->pager,
            'search' => $search,
            'level'  => $level
        ];

        return view('user/index', $data);
    }

    public function create()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nama'               => 'required|min_length[3]',
            'username'           => 'required|min_length[3]|is_unique[users.username]',
            'password'           => 'required|min_length[6]',
            'konfirmasi_password'=> 'matches[password]',
            'level'              => 'required|in_list[admin,operator,pejabat,biasa]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $validation->getErrors()));
        }

        $this->userModel->save([
            'nama'          => $this->request->getPost('nama'),
            'username'      => $this->request->getPost('username'),
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'jabatan'       => $this->request->getPost('jabatan'),
            'level'         => $this->request->getPost('level'),
        ]);

        return redirect()->to('/user')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to('/user')->with('error', 'User tidak ditemukan.');
        }

        $validation = \Config\Services::validation();

        $rules = [
            'nama'   => 'required|min_length[3]',
            'jabatan'   => 'required|min_length[3]',
            'level'  => 'required|in_list[admin,operator,pejabat,biasa]',
        ];

        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
            $rules['konfirmasi_password'] = 'matches[password]';
        }

        if (!$this->validate($rules)) {
            session()->setFlashdata('edit_error', $this->validator->getErrors());
            session()->setFlashdata('edit_data', $this->request->getPost());
            session()->setFlashdata('edit_id', $id);
            return redirect()->to('/user')->withInput();
        }

        $data = [
            'nama'  => $this->request->getPost('nama'),
            'jabatan'  => $this->request->getPost('jabatan'),
            'level' => $this->request->getPost('level')
        ];

        if ($this->request->getPost('password')) {
            $data['password_hash'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $data);

        return redirect()->to('/user')->with('success', 'Pengguna berhasil diperbarui.');
    }


    public function delete($id)
    {
        $this->userModel->delete($id);
        return redirect()->to('/user')->with('success', 'Pengguna berhasil dihapus.');
    }
}
