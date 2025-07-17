<?php

namespace App\Controllers;

use App\Models\SubbagianSekretariatModel;

class SubbagianSekretariat extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new SubbagianSekretariatModel();
    }

    public function index()
    {
        $data['subbagian'] = $this->model
            ->orderBy('nama', 'ASC')
            ->paginate(10, 'subbagian');

        $data['pager'] = $this->model->pager;

        return view('kepegawaian/subbagian_sekretariat', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');
        $data = [
            'nama' => $this->request->getPost('nama'),
            'singkatan_subbagian' => $this->request->getPost('singkatan_subbagian')
        ];

        if ($id) {
            $this->model->update($id, $data);
            return redirect()->back()->with('success', 'Subbagian diperbarui');
        } else {
            $this->model->insert($data);
            return redirect()->back()->with('success', 'Subbagian ditambahkan');
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Subbagian berhasil dihapus');
    }
}
