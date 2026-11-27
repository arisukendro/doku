<?php

namespace Modules\ProdukHukum\Models;

use CodeIgniter\Model;

class ProdukHukumKategoriModel extends Model
{
    protected $table      = 'produk_hukum_kategori';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'created_at'];
    public $timestamps = true;
}
