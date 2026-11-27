<?php

namespace Modules\SuratKeluar\Models;

use CodeIgniter\Model;

class SuratKeluarLampiranModel extends Model
{
    protected $table = 'surat_keluar_lampiran';
    protected $allowedFields = [
        'surat_keluar_id',
        'nama_file',
        'file_path',
        'ekstensi',
        'ukuran'
    ];
}
