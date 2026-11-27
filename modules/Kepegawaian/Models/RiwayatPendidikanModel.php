<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class RiwayatPendidikanModel extends Model
{
    protected $table = 'riwayat_pendidikan';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pegawai_id', 'tingkat', 'nama_instansi', 'jurusan', 'tahun_lulus', 'berkas'
    ];
}
