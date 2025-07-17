<?php

namespace App\Models;

use CodeIgniter\Model;

class JabatanSekretariatModel extends Model
{
    protected $table = 'jabatan_sekretariat';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'urutan'];
}
