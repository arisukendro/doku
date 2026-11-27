<?php
namespace Modules\AgendaKegiatan\Models;

use CodeIgniter\Model;

class AgendaKegiatanModel extends Model
{
    protected $table = 'agenda_kegiatan';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'created_by',
        'judul',
        'tanggal',
        'tags',
        'catatan'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
