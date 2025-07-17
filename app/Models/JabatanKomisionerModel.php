<?php

namespace App\Models;

use CodeIgniter\Model;

class JabatanKomisionerModel extends Model
{
    protected $table = 'jabatan_komisioner';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'urutan'];
}
