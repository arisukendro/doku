<?php

namespace Modules\JadwalPiket\Models;

use CodeIgniter\Model;

class JadwalPiketModel extends Model
{
    protected $table = 'jadwal_piket';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'tanggal',
        'jenis_piket',
        'shift_key',
        'pegawai_id',
        'keterangan',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
}
