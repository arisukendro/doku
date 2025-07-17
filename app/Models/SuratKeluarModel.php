<?php
namespace App\Models;

use CodeIgniter\Model;

class SuratKeluarModel extends Model
{
    protected $table = 'surat_keluar';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'no_register', 'tujuan', 'perihal', 'nomor_surat',
        'tanggal_surat', 'tags', 'berkas'
    ];

    protected $useTimestamps = true;
}
