<?php
namespace Modules\ProdukHukum\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\ProdukHukum\Models\ProdukHukumKategoriModel;
use Modules\ProdukHukum\Models\ProdukHukumModel;

class ProdukHukumKategori extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ProdukHukumKategoriModel();
        $this->produkHukumModel = new ProdukHukumModel();
    }

    public function index()
    {
        $kategoriId = $this->request->getGet('kategori') ?? 'all';
         // kalau bukan 'all', ambil nama kategori
        if ($kategoriId !== 'all') {
            $kategori = $this->kategoriModel->find($kategoriId);
            $kategoriAktifNama = $kategori['nama'] ?? null;
        }

        // ambil semua kategori
        $kategoriList = $this->model
            ->orderBy('nama', 'ASC')
            ->findAll();
            
        $perPage = 10; // jumlah per halaman
        $kategori = $this->model
            ->orderBy('nama', 'ASC')
            ->paginate($perPage, 'kategori');


        $data = [
            'kategori'      => $kategori,
            'pager'         => $this->model->pager,
            'kategoriList'  => $kategoriList,
            'kategoriId'    => $kategoriId,
        ];

        return view('Modules\ProdukHukum\Views\kategori', $data);
    }

    public function store()
    {
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');

        if ($id) {
            $this->model->update($id, ['nama' => $nama]);
            return redirect()->back()->with('success', 'Kategori diperbarui');
        } else {
            $this->model->insert(['nama' => $nama]);
            return redirect()->back()->with('success', 'Kategori ditambahkan');
        }
    }

    public function delete($id)
    {
        $kategori = $this->model->find($id);
        if (!$kategori) {
            return redirect()->back()->with('error', 'Kategori tidak ditemukan.');
        }

        // Cek apakah masih digunakan di tabel produk_hukum (by kategori_id)
        $digunakan = $this->produkHukumModel
            ->where('kategori_id', $id)
            ->countAllResults();

        if ($digunakan > 0) {
            return redirect()->back()->with('error', "Kategori <strong>{$kategori['nama']}</strong> tidak bisa dihapus karena masih digunakan oleh <strong>$digunakan</strong> produk hukum.");
        }

        $this->model->delete($id);
        return redirect()->back()->with('success', 'Kategori berhasil dihapus.');
    }

    
}
