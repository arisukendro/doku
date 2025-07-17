<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengaturanModel;

class Pengaturan extends BaseController
{
    public function index()
    {
        $model = new PengaturanModel();
        $data = [
            'pengaturan' => $model->findAll()
        ];
        return view('pengaturan/index', $data);
    }

    public function simpan()
    {
        $model = new PengaturanModel();

        // Simpan data yang sudah ada (update berdasarkan kunci)
        $kunciList = $this->request->getPost('kunci');
        $nilaiList = $this->request->getPost('nilai');
        $ketList   = $this->request->getPost('keterangan');

        foreach ($kunciList as $i => $kunci) {
            $model->where('kunci', $kunci)->set(['nilai' => $nilaiList[$i], 'keterangan' => $ketList[$i] ?? null])->update();
        }

        // Simpan entri baru
        $kunciBaru = $this->request->getPost('kunci_baru');
        $nilaiBaru = $this->request->getPost('nilai_baru');
        $ketBaru   = $this->request->getPost('keterangan_baru');

        if ($kunciBaru && !$model->where('kunci', $kunciBaru)->first()) {
            $model->insert([
                'kunci' => $kunciBaru,
                'nilai' => $nilaiBaru,
                'keterangan' => $ketBaru,
            ]);
        } elseif ($kunciBaru) {
            return redirect()->back()->with('error', 'Kunci sudah ada. Gunakan kunci lain.');
        }

        return redirect()->to('/pengaturan')->with('success', 'Pengaturan berhasil disimpan.');
    }


    public function delete($id)
    {
        $model = new \App\Models\PengaturanModel();
        $model->delete($id);

        return redirect()->back()->with('success', 'Pengaturan berhasil dihapus.');
    }
}
