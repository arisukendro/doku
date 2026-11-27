<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nik','gelar_depan','nama','gelar_belakang','alamat','nip','pangkat','golongan','jenis_kelamin',
        'tempat_lahir','tanggal_lahir','email','no_hp','kelompok',
        'jabatan_id','nama_jabatan_fungsional','unit_id','jenis_kepegawaian',
        'foto','foto_wajah','berkas_tanda_tangan', 'status',
        'absensi_mode','absensi_radius_override','absensi_berlaku_mulai','absensi_berlaku_sampai','absensi_catatan',
        'created_at','updated_at'
    ];

    protected $useTimestamps = true;

    /**
     * Ambil pegawai + jabatan + unit kerja
     */
    public function getWithRelations($id = null, $kelompok = null)
    {
        $builder = $this->select('
                pegawai.*,
                jabatan.nama AS nama_jabatan,
                jabatan.kelompok AS kelompok_jabatan,
                unit_kerja.nama AS nama_unit,
                unit_kerja.singkatan AS singkatan_unit,
                unit_kerja.jenis AS jenis_unit,
                unit_kerja.kelompok AS kelompok_unit
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

        if (!empty($id)) {
            return $builder->where('pegawai.id', $id)->first();
        }

        if (!empty($kelompok)) {
            $builder->where('pegawai.kelompok', $kelompok);
        }

        $builder->orderBy('jabatan.urutan', 'ASC')
                ->orderBy('pegawai.nama', 'ASC');

        return $builder->findAll();
    }

    /**
     * Ambil pegawai berdasarkan unit kerja
     */
    public function getByUnit(int $unitId)
    {
        return $this->select('
                pegawai.*,
                jabatan.nama AS nama_jabatan,
                unit_kerja.nama AS nama_unit
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.unit_id', $unitId)
            ->orderBy('jabatan.urutan', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();
    }
}
