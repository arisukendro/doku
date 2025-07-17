<?php

namespace App\Models\SuratTugas;

use CodeIgniter\Model;

class PengaturanSuratTugasModel extends Model
{
    protected $table = 'pengaturan_surat_tugas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'sekretaris_id', 'plt_sekretaris_id', 'plh_sekretaris_id',
        'ketua_id', 'plt_ketua_id', 'plh_ketua_id',
        'ppkom_id',
        'bendahara_apbn_id', 'bendahara_pilgub_id', 'bendahara_pilbup_id',
        'kode_st_ketua', 'kode_st_sekretaris', 'tampilkan_bulan_romawi',
    ];
}
