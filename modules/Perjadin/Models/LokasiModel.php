<?php
namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class LokasiModel extends Model
{
    protected $table = 'surat_tugas_lokasi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'surat_tugas_id', 
        'nama_lokasi', 
        'alamat_lokasi', 
        'kota_lokasi'
    ];
}
