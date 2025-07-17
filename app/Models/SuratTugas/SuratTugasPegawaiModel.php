<?php
namespace App\Models\SuratTugas;

use CodeIgniter\Model;

class SuratTugasPegawaiModel extends Model
{
    protected $table = 'surat_tugas_pegawai';
    protected $primaryKey = 'id';
    protected $allowedFields = ['surat_tugas_id', 'pegawai_id'];
}
