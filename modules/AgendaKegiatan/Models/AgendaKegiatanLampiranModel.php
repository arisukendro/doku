<?php

namespace Modules\AgendaKegiatan\Models;

use CodeIgniter\Model;

class AgendaKegiatanLampiranModel extends Model
{
    protected $table = 'agenda_kegiatan_lampiran';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $createdField = 'uploaded_at';
    protected $allowedFields = ['kegiatan_id', 'nama_file', 'tipe','transkrip'];
}
