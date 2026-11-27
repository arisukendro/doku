<?php

namespace Modules\Perjadin\Models;
use CodeIgniter\Model;

class SpdPengeluaranModel extends Model
{
    protected $table      = 'spd_pengeluaran';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

protected $allowedFields = [
    'spd_id',
    'uang_harian', 'ket_uang_harian',
    'uang_tiket', 'ket_uang_tiket',
    'uang_transport', 'ket_uang_transport',
    'uang_penginapan', 'ket_uang_penginapan',
    'uang_lain', 'ket_uang_lain',
    'uang_muka', 'ket_uang_muka',
    'ppkom_id',
    'bendahara_id'
];


    public function findBySpd($spdId)
    {
        return $this->where('spd_id', $spdId)->first();
    }

}

