<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class RekapKehadiranBulananModel extends Model
{
    protected $table = 'rekap_kehadiran_bulanan';
    protected $primaryKey = 'id';

protected $allowedFields = [
    'pegawai_id',
    'periode_id',

    'hari_kerja',
    'hadir_kantor',
    'cuti',
    'spd_luar',
    'spd_dalam',
    'alpa',
    'libur',

    'hari_tl',
    'hari_psw',
    'hari_tl_psw',
    'hari_absen_tidak_lengkap',
    'hari_tidak_absen',

    // DETAIL JSON
    'detail_alpa',
    'detail_cuti',
    'detail_spd_dalam',
    'detail_spd_luar',
    'detail_absen_tidak_lengkap',
    'detail_tl',
    'detail_psw',
    'detail_tl_psw',

    'status_snapshot',
    'catatan',
    'created_by',
    'updated_by',
];


      
    protected $useTimestamps = true;
}
