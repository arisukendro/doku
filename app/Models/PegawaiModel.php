<?php
namespace App\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nik','nama', 'nip', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir',
        'email', 'no_hp', 'kelompok', 'jabatan_id','nama_jabatan_fungsional',
        'divisi_id', 'jenis_kepegawaian', 'foto'
    ];
}
