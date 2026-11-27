<?php

namespace Modules\ProdukHukum\Models;

use CodeIgniter\Model;

class ProdukHukumModel extends Model
{
    protected $table      = 'produk_hukum';
    protected $primaryKey = 'id';
    protected $allowedFields = ['no_register', 'judul','tags', 'nomor', 'kategori_id', 'tanggal', 'created_at', 'created_by'];

    public function getWithKategori()
    {
        return $this->select('produk_hukum.*, produk_hukum_kategori.nama as kategori_nama, COUNT(produk_hukum_file.id) as file_count')
                    ->join('produk_hukum_kategori', 'produk_hukum_kategori.id = produk_hukum.kategori_id', 'left')
                    ->join('produk_hukum_file', 'produk_hukum_file.produk_hukum_id = produk_hukum.id', 'left')
                    ->groupBy('produk_hukum.id')
                    ->orderBy('produk_hukum.created_at', 'DESC')
                    ->findAll();
    }

}
