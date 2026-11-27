<?php
namespace Modules\Perjadin\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Perjadin\Models\MenimbangModel;

class Menimbang extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MenimbangModel();
        helper(['form']);
    }

    private function canManagePerjadin(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator', 'super'], true);
    }

    private function denyPerjadinWrite()
    {
        return redirect()->to('/perjadin')->with('error', 'Akses ditolak. Anda hanya memiliki hak baca pada modul Perjadin.');
    }

    public function index()
    {
        $model = $this->model;

        $data = [
            'title' => 'Daftar Menimbang Surat Tugas Perjadin',
            'apbn' => $model->where('jenis_st', 'APBN')->orderBy('urutan', 'ASC')->findAll(),
            'pilgub' => $model->where('jenis_st', 'Pilgub')->orderBy('urutan', 'ASC')->findAll(),
            'pilbup' => $model->where('jenis_st', 'Pilbup')->orderBy('urutan', 'ASC')->findAll(),
        ];


        return view('Modules\Perjadin\Views\menimbang', $data);
    }


    public function store()
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $rules = [
            'isi' => 'required',
            'urutan' => 'required|integer',
            'jenis_st' => 'required|in_list[APBN,Pilgub,Pilbup]'
        ];

        $this->model->insert([
            'isi' => $this->request->getPost('isi'),
            'urutan' => $this->request->getPost('urutan'),
            'jenis_st' => $this->request->getPost('jenis_st'),
        ]);

        return redirect()->back()->with('success', 'Data Menimbang berhasil ditambahkan.');
    }

    public function update($id)
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $rules = [
            'isi' => 'required',
            'urutan' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'isi' => $this->request->getPost('isi'),
            'urutan' => $this->request->getPost('urutan'),
        ]);

        return redirect()->back()->with('success', 'Data Menimbang berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!$this->canManagePerjadin()) {
            return $this->denyPerjadinWrite();
        }

        $this->model->delete($id);
        return redirect()->back()->with('success', 'Data Menimbang berhasil dihapus.');
    }
}
