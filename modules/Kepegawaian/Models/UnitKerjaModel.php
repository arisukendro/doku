<?php
namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class UnitKerjaModel extends Model
{
    protected $table = 'unit_kerja';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama',
        'singkatan',
        'jenis',
        'kelompok',
        'latitude',
        'longitude',
        'radius'
    ];
}
