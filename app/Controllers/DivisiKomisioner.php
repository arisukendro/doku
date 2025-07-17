<?php
namespace App\Controllers;

use App\Models\DivisiKomisionerModel;

class DivisiKomisioner extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new DivisiKomisionerModel();
    }

    public function index()
    {
        $data['divisi'] = $this->model
            ->orderBy('nama', 'ASC')
            ->paginate(10, 'divisi');

        $data['pager'] = $this->model->pager;

        return view('kepegawaian/divisi_komisioner', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');
        $data = [
            'nama' => $this->request->getPost('nama'),
            'singkatan_divisi' => $this->request->getPost('singkatan_divisi')
        ];

        if ($id) {
            $this->model->update($id, $data);
            return redirect()->back()->with('success', 'Divisi diperbarui');
        } else {
            $this->model->insert($data);
            return redirect()->back()->with('success', 'Divisi ditambahkan');
        }
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Divisi berhasil dihapus');
    }
}
