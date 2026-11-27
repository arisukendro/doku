<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PegawaiTunjanganModel extends Model
{
    protected $table = 'pegawai_tunjangan';
    protected $primaryKey = 'id';

    public const KELAS_JABATAN_MAP = [
        17 => 29085000,
        16 => 20695000,
        15 => 14721000,
        14 => 11670000,
        13 => 8562000,
        12 => 7271000,
        11 => 5183000,
        10 => 4551000,
        9  => 3781000,
        8  => 3319000,
        7  => 2928000,
        6  => 2702000,
        5  => 2493000,
        4  => 2350000,
        3  => 2216000,
    ];

    protected $allowedFields = [
        'pegawai_id',
        'kelas_jabatan',
        'pokok_tukin',
        'tunjangan_prestasi',
        'uang_makan_perhari',
        'pajak_persen',
        'is_plt',
        'plt_tipe',
        'plt_kelas_jabatan',
        'status_tugas_belajar',
    ];

    protected $useTimestamps = true;
}
