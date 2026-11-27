<?php

namespace Modules\SuratMasuk\Models;

use CodeIgniter\Model;

class SuratMasukLampiranModel extends Model
{
    protected $table = 'surat_masuk_lampiran';

    protected $allowedFields = [
        'surat_masuk_id',
        'nama_file',
        'file_path',
        'ekstensi',
        'ukuran',
        'created_at'
    ];
}
