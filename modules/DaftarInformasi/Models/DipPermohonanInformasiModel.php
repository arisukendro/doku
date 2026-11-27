<?php

namespace Modules\DaftarInformasi\Models;

use CodeIgniter\Model;

class DipPermohonanInformasiModel extends Model
{
    protected $table = 'dip_permohonan_informasi';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'nomor_permohonan',
        'nama_pemohon',
        'jenis_identitas',
        'nomor_identitas',
        'email',
        'no_hp',
        'alamat',
        'pendidikan',
        'pekerjaan',
        'informasi_diminta',
        'tujuan_penggunaan',
        'cara_memperoleh',
        'cara_memperoleh_salinan',
        'format_salinan',
        'dokumen_pelengkap',
        'tanda_tangan_path',
        'tanda_tangan_penerima_path',
        'tanda_tangan_penerima_nama',
        'status',
        'catatan_admin',
        'processed_by',
    ];
}
