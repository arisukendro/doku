<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class SisaCutiModel extends Model
{
    protected $table      = 'sisa_cuti';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id',
        'tahun',
        'hak_cuti',
        'terpakai',
        'sisa',
        'last_update',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
