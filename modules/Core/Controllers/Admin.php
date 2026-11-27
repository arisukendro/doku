<?php

namespace Modules\Core\Controllers;

use Modules\Core\Controllers\BaseController; 

class Admin extends BaseController
{
    public function __construct()
    {
        helper(['url', 'form']);
    }

    /**
     * Halaman Control Panel Admin
     */
    public function panel()
    {
        // Cek hak akses — hanya admin
        if (session('level') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak. Halaman ini khusus untuk Administrator.');
        }

        // Contoh data dummy untuk statistik (bisa diisi dari model nanti)
        $data = [
            'title' => 'Control Panel',
            'jumlahUser'     => 12,
            'jumlahPegawai'  => 47,
            'jumlahArsip'    => 320,
            'jumlahCuti'     => 18,
            'jumlahNotif'    => 5,
        ];

        return view('Modules\Core\Views\control_panel', $data);
    }
}
