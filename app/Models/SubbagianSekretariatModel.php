<?php
namespace App\Models;

use CodeIgniter\Model;

class SubbagianSekretariatModel extends Model
{
    protected $table = 'subbagian_sekretariat';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'singkatan_subbagian'];
}
