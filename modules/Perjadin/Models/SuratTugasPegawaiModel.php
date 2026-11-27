<?php
// *********************
// Berkas   : modules\Perjadin\Models\SuratTugasPegawaiModel.php
// Author   : arisukendro@gmail.com
// App      : Doku
// **********************


namespace Modules\Perjadin\Models;

use CodeIgniter\Model;

class SuratTugasPegawaiModel extends Model
{
    protected $table = 'surat_tugas_pegawai';
    protected $primaryKey = 'id';
    protected $allowedFields = ['surat_tugas_id', 'pegawai_id'];

    public function getBySuratTugas($suratTugasId)
    {
        $builder = $this->db->table($this->table)
            ->select('
                pegawai.id, pegawai.nama, pegawai.nip, pegawai.kelompok, 
                pegawai.jabatan_id, pegawai.divisi_id, pegawai.nama_jabatan_fungsional,
                IF(pegawai.kelompok = "komisioner", jabkom.nama, jabsek.nama) as jabatan,
                IF(pegawai.kelompok = "komisioner", jabkom.urutan, jabsek.urutan) as urutan_jabatan,
                IF(
                    pegawai.nama_jabatan_fungsional IS NOT NULL AND pegawai.nama_jabatan_fungsional != "",
                    pegawai.nama_jabatan_fungsional,
                    IF(
                        pegawai.kelompok = "komisioner", divkom.nama, subbag.nama
                    )
                ) AS jabatan_fungsional_final
            ')
            ->join('pegawai', 'pegawai.id = surat_tugas_pegawai.pegawai_id')
            ->join('jabatan_komisioner jabkom', 'jabkom.id = pegawai.jabatan_id AND pegawai.kelompok = "komisioner"', 'left')
            ->join('jabatan_sekretariat jabsek', 'jabsek.id = pegawai.jabatan_id AND pegawai.kelompok = "sekretariat"', 'left')
            ->join('divisi_komisioner divkom', 'divkom.id = pegawai.divisi_id AND pegawai.kelompok = "komisioner"', 'left')
            ->join('subbagian_sekretariat subbag', 'subbag.id = pegawai.divisi_id AND pegawai.kelompok = "sekretariat"', 'left')
            ->where('surat_tugas_id', $suratTugasId)
            ->orderBy('urutan_jabatan', 'asc');

        return $builder->get()->getResultArray();
    }
}
