<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PegawaiTunjanganRiwayatModel extends Model
{
    protected $table = 'pegawai_tunjangan_riwayat';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id',
        'tmt_mulai',
        'tmt_selesai',
        'kelas_jabatan',
        'pokok_tukin',
        'tunjangan_prestasi',
        'uang_makan_perhari',
        'pajak_persen',
        'is_plt',
        'plt_tipe',
        'plt_kelas_jabatan',
        'status_tugas_belajar',
        'no_sk',
        'keterangan',
        'is_aktif',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;

    /**
     * Ambil riwayat tunjangan yang bersinggungan dengan rentang periode tertentu
     */
    public function getRiwayatPeriode(int $pegawaiId, string $tanggalMulai, string $tanggalSelesai): array
    {
        return $this->where('pegawai_id', $pegawaiId)
            ->where('tmt_mulai <=', $tanggalSelesai)
            ->groupStart()
                ->where('tmt_selesai >=', $tanggalMulai)
                ->orWhere('tmt_selesai IS NULL', null, false)
            ->groupEnd()
            ->orderBy('tmt_mulai', 'ASC')
            ->findAll();
    }
}
