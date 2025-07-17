<?php
namespace App\Models;

use CodeIgniter\Model;

class BerkasPegawaiModel extends Model
{
    protected $table = 'berkas_pegawai';
    protected $primaryKey = 'id';
    protected $allowedFields = ['pegawai_id', 'nama', 'jenis_berkas', 'file', 'path'];
}
