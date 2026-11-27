<?php
namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class BerkasPegawaiModel extends Model
{
    protected $table = 'berkas_pegawai';
    protected $primaryKey = 'id';
    protected $allowedFields = ['pegawai_id', 'nama', 'keterangan', 'file', 'path'];
}
