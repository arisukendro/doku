<?php

namespace Modules\Arsip\Models;

use CodeIgniter\Model;

class KlasifikasiArsipModel extends Model
{
    protected $table = 'klasifikasi_arsip';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kategori', 'kode', 'nama', 'deskripsi',
        'parent_id', 'level', 'aktif'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function withParent()
    {
        return $this->select(
            'klasifikasi_arsip.*, 
             parent.kode AS parent_kode,
             parent.nama AS parent_nama'
        )
        ->join('klasifikasi_arsip AS parent', 'parent.id = klasifikasi_arsip.parent_id', 'left');
    }
}
