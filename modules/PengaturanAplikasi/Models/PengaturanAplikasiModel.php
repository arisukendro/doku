<?php
namespace Modules\PengaturanAplikasi\Models;

use CodeIgniter\Model;

class PengaturanAplikasiModel extends Model
{
    protected $table = 'pengaturan_aplikasi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kabkota', 'nama_kota', 'alamat', 'email',
        'website', 'telepon', 'whatsapp', 'mode_absensi_lokasi'
    ];
}
