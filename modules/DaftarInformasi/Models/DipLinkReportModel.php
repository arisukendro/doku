<?php

namespace Modules\DaftarInformasi\Models;

use CodeIgniter\Model;

class DipLinkReportModel extends Model
{
    protected $table = 'dip_link_report';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'item_id',
        'url_sumber',
        'jenis_masalah',
        'deskripsi',
        'pelapor_nama',
        'pelapor_kontak',
        'status',
        'catatan_admin',
    ];
}
