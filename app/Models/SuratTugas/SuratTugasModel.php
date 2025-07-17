<?php

namespace App\Models\SuratTugas;

use CodeIgniter\Model;

class SuratTugasModel extends Model
{
    protected $table            = 'surat_tugas';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'nomor', 'jenis_penandatangan', 'nama_penandatangan', 'nip_penandatangan',
        'tempat_ttd', 'tanggal_ditandatangani', 'dasar', 'keperluan', 'tanggal_berangkat', 'tanggal_pulang'
    ];

    public function getAllWithLokasi()
    {
        $list = $this->orderBy('id', 'desc')->findAll();

        $lokasiModel = new \App\Models\SuratTugas\LokasiModel();
        foreach ($list as &$row) {
            $row['lokasi'] = $lokasiModel->where('surat_tugas_id', $row['id'])->findAll();
        }

        return $list;
    }

}

