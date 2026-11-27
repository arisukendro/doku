<?php

namespace Modules\Arsip\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Arsip\Models\KlasifikasiArsipModel;

class KlasifikasiArsip extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new KlasifikasiArsipModel();
    }

    public function index()
    {
        $kategori = $this->request->getGet('kategori');
        $q        = trim($this->request->getGet('q')); // kata kunci pencarian

        $builder = $this->model->withParent();

        // 🔹 Filter kategori (spesifik ke tabel utama)
        if (!empty($kategori)) {
            $builder->where('klasifikasi_arsip.kategori', $kategori);
        }

        // 🔹 Pencarian multi-kata fleksibel (bebas urutan)
        if (!empty($q)) {
            $keywords = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY);
            foreach ($keywords as $word) {
                $builder->groupStart()
                    ->like('klasifikasi_arsip.kode', $word)
                    ->orLike('klasifikasi_arsip.nama', $word)
                    ->orLike('klasifikasi_arsip.kategori', $word)
                    ->groupEnd();
            }
        }

        // 🔹 Paging & urutan
        $data['klasifikasi'] = $builder
            ->orderBy('klasifikasi_arsip.kode', 'ASC')
            ->paginate(10, 'klasifikasi');

        $data['pager'] = $this->model->pager;
        $data['kategori'] = $kategori;
        $data['q'] = $q;
        $data['title'] = 'Klasifikasi Arsip';

        return view('Modules\Arsip\Views\klasifikasi_arsip', $data);
    }


    public function store()
    {
        $data = $this->request->getPost();
        $id = $data['id'] ?? null;

        $saveData = [
            'kategori' => $data['kategori'],
            'kode' => $data['kode'],
            'nama' => $data['nama'],
            'deskripsi' => $data['deskripsi'],
            'parent_id' => $data['parent_id'] ?: null,
            'level' => $data['level'] ?? 1,
            'aktif' => $data['aktif'] ?? 1,
        ];

        $id ? $this->model->update($id, $saveData) : $this->model->insert($saveData);

        return redirect()->back()->with('success', 'Data klasifikasi berhasil disimpan.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Data klasifikasi dihapus.');
    }
}
