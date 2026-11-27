<?php

namespace Modules\Absensi\Models;

use CodeIgniter\Model;

class JadwalWfaModel extends Model
{
    protected $table = 'jadwal_wfa';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'pegawai_id',
        'tanggal_mulai',
        'tanggal_sampai',
        'catatan',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
}
