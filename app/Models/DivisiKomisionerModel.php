<?php
namespace App\Models;

use CodeIgniter\Model;

class DivisiKomisionerModel extends Model
{
    protected $table = 'divisi_komisioner';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'singkatan_divisi'];
}
