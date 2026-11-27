<?php 
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\BerkasPegawaiModel;

class BerkasPegawai extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new BerkasPegawaiModel();
    }

    // ======================
    // STORE
    // ======================
    public function store()
    {
        $data = $this->request->getPost();
        $file = $this->request->getFile('file');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $pegawaiId = $data['pegawai_id']; // WAJIB
            $basePath  = FCPATH . 'uploads/berkas/' . $pegawaiId;

            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            $namaFile = $file->getRandomName();
            $file->move($basePath, $namaFile);

            // simpan path relatif
            $data['file'] = $pegawaiId . '/' . $namaFile;
        }

        $this->model->insert($data);

        return redirect()->back()->with('success', 'Berkas berhasil ditambahkan.');
    }

    // ======================
    // UPDATE
    // ======================
    public function update()
    {
        $data = $this->request->getPost();

        $id        = $data['id'];
        $pegawaiId = $data['pegawai_id'];
        unset($data['id']);

        $item = $this->model->find($id);

        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $basePath = FCPATH . 'uploads/berkas/' . $pegawaiId;

            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            // hapus file lama
            if (!empty($item['file'])) {
                $oldPath = FCPATH . 'uploads/berkas/' . $item['file'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            // simpan file baru
            $namaFile = $file->getRandomName();
            $file->move($basePath, $namaFile);

            $data['file'] = $pegawaiId . '/' . $namaFile;
        }

        $this->model->update($id, $data);

        return redirect()->back()->with('success', 'Berkas berhasil diperbarui.');
    }

    // ======================
    // DELETE
    // ======================
    public function delete($id)
    {
        $item = $this->model->find($id);

        if ($item && !empty($item['file'])) {
            $path = FCPATH . 'uploads/berkas/' . $item['file'];
            if (is_file($path)) {
                unlink($path);
            }
        }

        $this->model->delete($id);

        return redirect()->back()->with('success', 'Berkas berhasil dihapus.');
    }
}
