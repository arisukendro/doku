<?php

namespace Modules\JenisPemilu\Models;

use CodeIgniter\Model;

class JenisPemiluModel extends Model
{
    protected $table = 'jenis_pemilu';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'nama_singkat', 'tahun', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    //agar data lebih mudah diurutkan
    protected $orderBy = ['tahun' => 'DESC'];
}
