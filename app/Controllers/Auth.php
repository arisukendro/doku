<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
        helper(['form']);
    }

    public function login()
    {
        helper('captcha');
        generateCaptcha();
        return view('auth/login');
    }


    public function attempt()
    {
        $session = session();

        $captcha_input = $this->request->getPost('captcha');
        $captcha_result = session()->get('captcha.result');

        if ((int)$captcha_input !== (int)$captcha_result) {
            return redirect()->back()->withInput()->with('error', 'Captcha salah.');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // Set session
        $session->set([
            'logged_in' => true,
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'nama'      => $user['nama'],
            'level'     => $user['level']
        ]);

        // Update last login
        $this->userModel->update($user['id'], ['last_login' => date('Y-m-d H:i:s')]);

        return redirect()->to('/dashboard');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth/login');
    }
}
