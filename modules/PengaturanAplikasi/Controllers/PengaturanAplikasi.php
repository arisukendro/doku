<?php
namespace Modules\PengaturanAplikasi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;

class PengaturanAplikasi extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PengaturanAplikasiModel();
        helper(['form']);
    }

    public function index()
    {
        $data['pengaturan'] = $this->model->first(); // hanya 1 record

        return view('Modules\PengaturanAplikasi\Views\index', $data);
    }

    public function update()
    {
        $rules = [
            'kabkota' => 'required',
            'nama_kota' => 'required',
            'alamat' => 'required',
            'email' => 'required|valid_email',
            'website' => 'required|valid_url',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->request->getPost();
        $this->model->update(1, $payload);
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
