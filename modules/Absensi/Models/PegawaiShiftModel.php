<?php
namespace Modules\Absensi\Models;

use CodeIgniter\Model;

class PegawaiShiftModel extends Model
{
    protected $table = 'pegawai_shift';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'pegawai_id','shift_id','berlaku_mulai','berlaku_sampai','created_at','updated_at'
    ];
    protected $useTimestamps = true;
}
