<?php
// *********************
// Berkas   : modules\Perjadin\Models\PengaturanSuratTugasModel.php
// Author   : arisukendro@gmail.com
// App      : Doku
// **********************
namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class PengaturanSuratTugasModel extends Model
{
    protected $table = 'pengaturan_surat_tugas';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'sekretaris_id', 'plt_sekretaris_id', 'plh_sekretaris_id',
        'ketua_id', 'plt_ketua_id', 'plh_ketua_id',
        'ppkom_apbn_id', 'ppkom_pilgub_id', 'ppkom_pilbup_id',
        'bendahara_apbn_id', 'bendahara_pilgub_id', 'bendahara_pilbup_id',
        'kode_st_apbn_ketua', 'kode_st_pilgub_ketua', 'kode_st_pilbup_ketua',
        'kode_st_apbn_sekretaris', 'kode_st_pilgub_sekretaris', 'kode_st_pilbup_sekretaris',
        'kode_bulan_apbn', 'kode_bulan_pilgub', 'kode_bulan_pilbup',
        'kode_spd_apbn', 'kode_spd_pilgub', 'kode_spd_pilbup',
        'kode_lk_apbn', 'kode_lk_pilgub', 'kode_lk_pilbup',
        'kode_bulan_lk_apbn', 'kode_bulan_lk_pilgub', 'kode_bulan_lk_pilbup',
        'kode_bulan_spd_apbn', 'kode_bulan_spd_pilgub', 'kode_bulan_spd_pilbup',
    ];

}