<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class JabatanModel extends Model
{
    protected $table = 'jabatan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kelompok','nama','singkatan','level','urutan'];
}
