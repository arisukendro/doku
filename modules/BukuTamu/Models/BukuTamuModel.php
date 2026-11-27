<?php

namespace Modules\BukuTamu\Models;

use CodeIgniter\Model;

class BukuTamuModel extends Model
{
    protected $table = 'buku_tamu';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_lengkap',
        'instansi_alamat',
        'no_hp',
        'email',
        'tujuan_bertemu',
        'keperluan',
        'ttd_file',
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
