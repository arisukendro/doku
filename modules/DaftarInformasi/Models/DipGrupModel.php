<?php

namespace Modules\DaftarInformasi\Models;

use CodeIgniter\Model;

class DipGrupModel extends Model
{
    protected $table = 'dip_grup';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'parent_id',
        'kode',
        'nama',
        'tipe',
        'urutan',
        'aktif',
    ];
}
