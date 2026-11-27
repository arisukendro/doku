<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class RiwayatPelatihanModel extends Model
{
    protected $table = 'riwayat_pelatihan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pegawai_id',
        'nama_pelatihan',
        'penyelenggara',
        'tahun',
        'berkas',
        'created_at',
        'updated_at'
    ];

}
