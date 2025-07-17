<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SuratTugas\PengaturanSuratTugasModel;
use App\Models\PegawaiModel;

class PengaturanSuratTugas extends BaseController
{

    public function index()
    {
        $model = new PengaturanSuratTugasModel();

        $pegawaiModel = new PegawaiModel();

        $data = [
            'pengaturan'         => $model->find(1),
            'pegawai_komisioner' => $pegawaiModel->where('kelompok', 'komisioner')->orderBy('nama', 'asc')->findAll(),
            'pegawai_sekretariat'=> $pegawaiModel->where('kelompok', 'sekretariat')->orderBy('nama', 'asc')->findAll()
        ];

        return view('surat_tugas/pengaturan', $data);
    }

    public function simpan()
    {
        $model = new PengaturanSuratTugasModel();
        $data = $this->request->getPost();

        $id = 1;
        $data['id'] = $id;

        // Pastikan checkbox ditangani (jika tidak dicentang, tidak muncul di POST)
        $data['tampilkan_bulan_romawi'] = isset($data['tampilkan_bulan_romawi']) ? 1 : 0;

        $existing = $model->find($id);

        if ($existing) {
            $model->update($id, $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to('/pengaturan-surattugas')->with('success', 'Pengaturan berhasil disimpan.');
    }



}
