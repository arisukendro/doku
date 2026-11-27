<?php

namespace Modules\JraKpu\Models;

use CodeIgniter\Model;

class JraKpuModel extends Model
{
    protected $table = 'jra_kpu';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_level_1',
        'kode_level_2',
        'kode_level_3',
        'kode_level_4',
        'uraian',
        'retensi_aktif',
        'retensi_inaktif',
        'nasib_akhir',
        'sumber',
    ];

    protected $useTimestamps = false;
}
