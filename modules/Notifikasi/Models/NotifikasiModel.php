<?php

namespace Modules\Notifikasi\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'pegawai_id', 'judul', 'pesan', 'open_url', 'read_at', 'created_at'
    ];
    protected $useTimestamps = false; // kita isi created_at manual
}
