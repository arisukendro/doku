<?php
namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class HariLiburModel extends Model
{
    protected $table = 'hari_libur';
    protected $primaryKey = 'id';
    protected $allowedFields = ['tanggal', 'keterangan'];
}
