<?php
namespace Modules\SuratKeluar\Models;

use CodeIgniter\Model;

class SuratKeluarModel extends Model
{
    protected $table = 'surat_keluar';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'no_register', 'tujuan', 'perihal', 'nomor_surat',
        'tanggal_surat', 'tags', 'sifat_surat', 'berkas','created_by'
    ];

    protected $useTimestamps = true;

    public function withRelation()
    {
        return $this
            ->select('surat_keluar.*')
            // ->join('unit_kerja', 'unit_kerja.id = surat_keluar.unit_id', 'left')
            // ->join('klasifikasi_arsip', 'klasifikasi_surat.id = surat_keluar.klasifikasi_id', 'left')
            ->join('pegawai', 'pegawai.id = surat_keluar.created_by', 'left')
            ;
    }

}
