<?php

namespace App\Models;

use CodeIgniter\Model;

class LampiranModel extends Model
{
    protected $table = 'kegiatan_lampiran';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'uploaded_at';
    protected $allowedFields = ['kegiatan_id', 'nama_file', 'tipe','transkrip'];
}
