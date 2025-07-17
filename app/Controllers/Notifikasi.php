<?php

namespace App\Controllers;

use App\Models\NotifikasiModel;

class Notifikasi extends BaseController
{
    public function index()
    {
        $model = new NotifikasiModel();
        $data['notifikasi'] = $model
            ->where('user_id', session('user_id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('notifikasi/index', $data);
    }

    public function baca($id)
    {
        $model = new NotifikasiModel();
        $notif = $model->find($id);

        if (!$notif || $notif['user_id'] != session('user_id')) {
            return redirect()->back()->with('error', 'Notifikasi tidak ditemukan.');
        }

        $model->update($id, ['is_read' => 1]);

        return redirect()->back()->with('success', 'Notifikasi ditandai sebagai telah dibaca.');
    }
}
