<?php

namespace Modules\JenisPemilu\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\JenisPemilu\Models\JenisPemiluModel;

class JenisPemilu extends BaseController
{
    protected $jenisPemiluModel;

    public function __construct()
    {
        $this->jenisPemiluModel = new JenisPemiluModel();
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $tahun = trim((string) $this->request->getGet('tahun'));

        $builder = $this->jenisPemiluModel;
        if ($q !== '') {
            $builder->groupStart()
                ->like('nama', $q)
                ->orLike('nama_singkat', $q)
                ->groupEnd();
        }
        if ($tahun !== '') {
            $builder->where('tahun', $tahun);
        }

        $data['title'] = '🗳️ Jenis Pemilu';
        $data['jenis_pemilu'] = $builder
            ->orderBy('tahun', 'DESC')
            ->paginate(10, 'jenis_pemilu');
        $data['pager'] = $this->jenisPemiluModel->pager;
        $data['q'] = $q;
        $data['tahun'] = $tahun;
        $data['title'] = 'Data Jenis Pemilu';

        return view('Modules\JenisPemilu\Views\index', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');

        $data = [
            'nama'         => $this->request->getPost('nama'),
            'nama_singkat' => $this->request->getPost('nama_singkat'),
            'tahun'        => $this->request->getPost('tahun'),
        ];

        if (empty($data['nama']) || empty($data['tahun'])) {
            return redirect()->back()->withInput()->with('error', 'Nama dan tahun wajib diisi.');
        }

        if ($id) {
            $this->jenisPemiluModel->update($id, $data);
            return redirect()->back()->with('success', 'Data berhasil diperbarui.');
        } else {
            $this->jenisPemiluModel->insert($data);
            return redirect()->back()->with('success', 'Data berhasil ditambahkan.');
        }
    }

    public function delete($id)
    {
        $this->jenisPemiluModel->delete($id);
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }
}
