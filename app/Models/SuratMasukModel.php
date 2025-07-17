<?php

namespace App\Models;

use CodeIgniter\Model;

class SuratMasukModel extends Model
{
    protected $table = 'surat_masuk';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'no_agenda', 'pengirim', 'perihal', 'nomor_surat',
        'tanggal_surat', 'tanggal_diterima','tags', 'berkas'
    ];
}
