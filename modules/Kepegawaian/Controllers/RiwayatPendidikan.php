<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\RiwayatPendidikanModel;

class RiwayatPendidikan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new RiwayatPendidikanModel();
    }

    public function index($pegawaiId)
    {
        $data['riwayat'] = $this->model
            ->where('pegawai_id', $pegawaiId)
            ->orderBy('tahun_lulus', 'DESC')
            ->findAll();

        $data['pegawai_id'] = $pegawaiId;
        return view('Modules\Kepegawaian\Views\pendidikan\index', $data);
    }

    public function store()
    {
        $data   = $this->request->getPost();
        $berkas = $this->request->getFile('berkas');

        if ($berkas && $berkas->isValid() && !$berkas->hasMoved()) {

            $pegawaiId = $data['pegawai_id'];
            $basePath  = FCPATH . 'uploads/ijazah/' . $pegawaiId;

            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            $nama = $berkas->getRandomName();
            $berkas->move($basePath, $nama);

            // path relatif
            $data['berkas'] = $pegawaiId . '/' . $nama;
        }

        $this->model->insert($data);

        return redirect()->back()->with('success', 'Data pendidikan ditambahkan.');
    }



    public function update()
    {
        $data = $this->request->getPost();

        $id        = $data['id'];
        $pegawaiId = $data['pegawai_id']; // WAJIB
        unset($data['id']);

        $item = $this->model->find($id); // data lama

        $file = $this->request->getFile('berkas');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $basePath = FCPATH . 'uploads/ijazah/' . $pegawaiId;

            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            // hapus file lama
            if (!empty($item['berkas'])) {
                $oldPath = FCPATH . 'uploads/ijazah/' . $item['berkas'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            // simpan file baru
            $newName = $file->getRandomName();
            $file->move($basePath, $newName);

            $data['berkas'] = $pegawaiId . '/' . $newName;
        }

        $this->model->update($id, $data);

        return redirect()->back()->with('success', 'Riwayat pendidikan diperbarui.');
    }


    public function delete($id)
    {
        $item = $this->model->find($id);

        if ($item && !empty($item['berkas'])) {
            $path = FCPATH . 'uploads/ijazah/' . $item['berkas'];
            if (is_file($path)) {
                unlink($path);
            }
        }

        $this->model->delete($id);

        return redirect()->back()->with('success', 'Riwayat pendidikan dihapus.');
    }


}
