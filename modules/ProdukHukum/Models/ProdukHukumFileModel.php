<?php

namespace Modules\ProdukHukum\Models;

use CodeIgniter\Model;

class ProdukHukumFileModel extends Model
{
    protected $table      = 'produk_hukum_file';
    protected $primaryKey = 'id';
    protected $allowedFields = ['produk_hukum_id', 'nama', 'file', 'path', 'created_at'];

    public function getByProduk($produkId)
    {
        return $this->where('produk_hukum_id', $produkId)->findAll();
    }
}
