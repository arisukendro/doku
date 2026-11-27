<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class RekapUangMakanBulananModel extends Model
{
    protected $table = 'rekap_uang_makan_bulanan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id',
        'periode_id',
        'hari_dibayar',
        'tarif_per_hari',
        'total_uang_makan',
        'status_snapshot',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
}
