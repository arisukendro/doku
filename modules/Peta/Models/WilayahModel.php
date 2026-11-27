<?php

namespace Modules\Peta\Models;

use CodeIgniter\Model;

class WilayahModel extends Model
{
    protected $table = 'wilayah';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'desa',
        'kecamatan',
        'kabupaten'
    ];

    protected $useTimestamps = false;
}
