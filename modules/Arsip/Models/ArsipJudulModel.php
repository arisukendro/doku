<?php

namespace Modules\Arsip\Models;
use CodeIgniter\Model;

class ArsipJudulModel extends Model
{
    protected $table = 'arsip_judul';

    protected $allowedFields = [
        'arsip_gudang_id',
        'judul_arsip',
        'urutan'
    ];
}
