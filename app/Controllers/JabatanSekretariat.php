<?php

namespace App\Controllers;

use App\Models\JabatanSekretariatModel;

class JabatanSekretariat extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new JabatanSekretariatModel();
    }

    public function index()
    {
        $data['jabatan'] = $this->model
            ->orderBy('urutan', 'ASC')
            ->paginate(10, 'jabatan');

        $data['pager'] = $this->model->pager;

        return view('kepegawaian/jabatan_sekretariat', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');
        $data = [
            'nama'   => $this->request->getPost('nama'),
            'urutan' => $this->request->getPost('urutan') ?? 0
        ];

        if ($id) {
            $this->model->update($id, $data);
            return redirect()->back()->with('success', 'Jabatan diperbarui');
        } else {
            $this->model->insert($data);
            return redirect()->back()->with('success', 'Jabatan ditambahkan');
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Jabatan berhasil dihapus');
    }
}
