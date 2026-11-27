<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class CutiModel extends Model
{
    protected $table            = 'riwayat_cuti';
    protected $primaryKey       = 'id';

    protected $allowedFields = [
        'pegawai_id',
        'jenis_cuti_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'lama_cuti',
        'alasan_cuti',
        'alamat_selama_cuti',
        'no_hp',
        'masa_kerja',
        'tanda_tangan',
        'sisa_cuti_n',
        'sisa_cuti_n1',
        'sisa_cuti_n2',
        'status',
        'versi',
        'snapshot_libur',
        'berkas_lampiran',
        'tanda_tangan_pegawai',
        'metode_tanda_tangan_pegawai',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = false;
}
