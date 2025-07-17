<?php

namespace App\Controllers;

use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $data = [
            'jumlah_user' => $userModel->countAllResults(),
        ];

        return view('dashboard/index', $data);
    }
}
