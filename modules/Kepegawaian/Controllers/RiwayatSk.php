<?php 
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\RiwayatSkModel;

class RiwayatSk extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new RiwayatSkModel();
    }

    public function store()
    {
        $data = $this->request->getPost();
        $file = $this->request->getFile('berkas');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $pegawaiId = $data['pegawai_id']; // wajib ada
            $basePath  = FCPATH . 'uploads/sk/' . $pegawaiId;

            // buat folder pegawai jika belum ada
            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            $namaFile = $file->getRandomName();
            $file->move($basePath, $namaFile);

            // simpan path relatif ke database
            $data['berkas'] = $pegawaiId . '/' . $namaFile;
        }

        $this->model->insert($data);

        return redirect()->back()->with('success', 'SK berhasil ditambahkan.');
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

            $basePath = FCPATH . 'uploads/sk/' . $pegawaiId;

            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            // hapus file lama
            if (!empty($item['berkas'])) {
                $oldPath = FCPATH . 'uploads/sk/' . $item['berkas'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            // simpan file baru
            $namaFile = $file->getRandomName();
            $file->move($basePath, $namaFile);

            $data['berkas'] = $pegawaiId . '/' . $namaFile;
        }

        $this->model->update($id, $data);

        return redirect()->back()->with('success', 'SK berhasil diperbarui.');
    }

    
    public function delete($id)
    {
        $item = $this->model->find($id);

        if ($item && !empty($item['berkas'])) {
            $path = FCPATH . 'uploads/sk/' . $item['berkas'];
            if (is_file($path)) {
                unlink($path);
            }
        }

        $this->model->delete($id);

        return redirect()->back()->with('success', 'SK berhasil dihapus.');
    }

}
