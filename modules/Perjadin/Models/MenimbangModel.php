<?php
namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class MenimbangModel extends Model
{
    protected $table = 'surat_tugas_menimbang';
    protected $primaryKey = 'id';
    protected $allowedFields = ['isi', 'urutan', 'jenis_st'];
}
