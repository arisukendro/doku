<?php

namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class SuratTugasDokumentasiModel extends Model
{
    protected $table = 'surat_tugas_dokumentasi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'surat_tugas_id',
        'nama_file',
        'created_at'
    ];

    protected $useTimestamps = false;
}
