<?php

namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class SuratTugasLaporanModel extends Model
{
    protected $table            = 'surat_tugas_laporan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'surat_tugas_id',
        'isi_laporan',
        'created_by',
    ];

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Ambil laporan berdasarkan surat tugas
     */
    public function findBySurat($suratId)
    {
        return $this->where('surat_tugas_id', $suratId)->first();
    }
}
