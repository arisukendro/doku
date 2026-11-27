<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class RiwayatSkModel extends Model
{
    protected $table = 'riwayat_sk';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pegawai_id', 'judul_sk', 'tanggal_sk','masa_kerja_tahun','masa_kerja_bulan', 'berkas', 'created_at', 'updated_at'
    ];


}
