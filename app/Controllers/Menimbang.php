<?php
namespace App\Controllers;

use App\Models\SuratTugas\MenimbangModel;

class Menimbang extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new MenimbangModel();
        helper(['form']);
    }

    public function index()
    {
        $data['menimbang'] = $this->model->orderBy('urutan', 'ASC')->findAll();
        return view('surat_tugas_menimbang/index', $data);
    }

    public function store()
    {
        $rules = [
            'isi' => 'required',
            'urutan' => 'required|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'isi' => $this->request->getPost('isi'),
            'urutan' => $this->request->getPost('urutan'),
        ]);

        return redirect()->back()->with('success', 'Data Menimbang berhasil ditambahkan.');
    }

    public function update($id)
    {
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
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Data Menimbang berhasil dihapus.');
    }
}
