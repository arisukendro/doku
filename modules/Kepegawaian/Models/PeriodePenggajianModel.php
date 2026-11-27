<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class PeriodePenggajianModel extends Model
{
    protected $table      = 'periode_penggajian';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'periode_label',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'keterangan',
        'is_rekap_tukin',
        'is_rekap_uang_makan',
    ];

    protected $useTimestamps = true;

    /**
     * Ambil periode aktif
     */
    public function getAktif()
    {
        return $this->where('status', 'aktif')->first();
    }

    /**
     * Cek apakah tanggal masuk ke periode
     */
    public function isTanggalDalamPeriode(string $tanggal, int $periodeId): bool
    {
        return $this->where('id', $periodeId)
            ->where('tanggal_mulai <=', $tanggal)
            ->where('tanggal_selesai >=', $tanggal)
            ->countAllResults() > 0;
    }
}
