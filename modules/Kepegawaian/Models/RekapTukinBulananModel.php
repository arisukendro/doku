<?php
namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class RekapTukinBulananModel extends Model
{
    protected $table = 'rekap_tukin_bulanan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id',
        'periode_id',
        'kelas_jabatan',
        'tukin_pokok',
        'tukin_prestasi',
        'tukin_kehadiran',
        'potongan_prestasi',
        'potongan_kehadiran',
        'potongan_lain',
        'rapel',
        'tukin_diterima',
        'status_snapshot',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
}
