<?php // Modules/Absensi/Models/JadwalSecurityModel.php
namespace Modules\Absensi\Models;

use CodeIgniter\Model;

class JadwalSecurityModel extends Model
{
    protected $table = 'jadwal_security';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'tanggal', 'pegawai_id', 'shift_id', 'keterangan', 'created_at', 'updated_at'
    ];
    protected $useTimestamps = true;
}
