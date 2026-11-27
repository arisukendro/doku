<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class CutiJenisModel extends Model
{
    protected $table            = 'cuti_jenis';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'nama',
        'potong_saldo',
        'max_hari',
        'keterangan',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
