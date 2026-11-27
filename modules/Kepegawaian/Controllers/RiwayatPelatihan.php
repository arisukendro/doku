<?php 
namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\RiwayatPelatihanModel;

class RiwayatPelatihan extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new RiwayatPelatihanModel();
    }

    public function store()
    {
        $data = $this->request->getPost();
        $file = $this->request->getFile('berkas');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $pegawaiId = $data['pegawai_id'];
            $basePath  = FCPATH . 'uploads/sertifikat/' . $pegawaiId;

            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            $namaFile = $file->getRandomName();
            $file->move($basePath, $namaFile);

            // simpan PATH RELATIF
            $data['berkas'] = $pegawaiId . '/' . $namaFile;
        }

        $this->model->insert($data);

        return redirect()->back()->with('success', 'Pelatihan berhasil ditambahkan.');
    }
    
    public function update()
    {
        $data = $this->request->getPost();

        log_message('debug', '==== UPDATE PELATIHAN START ====');
        log_message('debug', 'POST DATA: ' . json_encode($data));

        $id        = $data['pelatihan_id'] ?? null;
        $pegawaiId = $data['pegawai_id'] ?? null;

        log_message('debug', 'PELATHIAN ID: ' . $id);

        if (!$id) {
            return redirect()->back()->with('error', 'Data tidak valid (ID kosong)');
        }

        unset($data['pelatihan_id']);

        $item = $this->model->find($id);
        if (!$item) {
            return redirect()->back()->with('error', 'Data pelatihan tidak ditemukan');
        }

        $file = $this->request->getFile('berkas');

        if ($file && $file->isValid() && !$file->hasMoved()) {

            $basePath = FCPATH . 'uploads/sertifikat/' . $pegawaiId;
            if (!is_dir($basePath)) {
                mkdir($basePath, 0755, true);
            }

            if (!empty($item['berkas'])) {
                $oldPath = FCPATH . 'uploads/sertifikat/' . $item['berkas'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            $namaFile = $file->getRandomName();
            $file->move($basePath, $namaFile);

            $data['berkas'] = $pegawaiId . '/' . $namaFile;
        }

        $this->model->update($id, $data);

        log_message('debug', '==== UPDATE PELATIHAN END ====');

        return redirect()->back()->with('success', 'Pelatihan berhasil diperbarui.');
    }


    public function delete($id)
    {
        $item = $this->model->find($id);

        if ($item && !empty($item['berkas'])) {
            $path = FCPATH . 'uploads/sertifikat/' . $item['berkas'];
            if (is_file($path)) {
                unlink($path);
            }
        }

        $this->model->delete($id);

        return redirect()->back()->with('success', 'Pelatihan berhasil dihapus.');
    }
}
