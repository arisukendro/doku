<?php

namespace Modules\DaftarInformasi\Models;

use CodeIgniter\Model;

class DipPermohonanRiwayatModel extends Model
{
    protected $table = 'dip_permohonan_riwayat';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'permohonan_id',
        'status',
        'catatan',
        'processed_by',
        'processed_nama',
        'created_at',
    ];
}
