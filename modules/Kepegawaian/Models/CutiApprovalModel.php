<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class CutiApprovalModel extends Model
{
    protected $table            = 'cuti_approval';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'cuti_id',
        'level',
        'approver_id',
        'jabatan_approver_label',
        'status',
        'keterangan',
        'tanggal_keputusan',
        'tanda_tangan_canvas',
        'metode_tanda_tangan',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
