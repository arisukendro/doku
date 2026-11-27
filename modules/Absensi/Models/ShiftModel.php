<?php
namespace Modules\Absensi\Models;

use CodeIgniter\Model;

class ShiftModel extends Model
{
    protected $table = 'shift';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama_shift','prioritas','jam_masuk','jam_pulang','lintas_hari',
        'toleransi_masuk','toleransi_pulang','hari_khusus','keterangan',
        'created_at','updated_at'
    ];
    protected $useTimestamps = true;
    

    public function getShiftToday($pegawaiId)
    {
        $today      = date('Y-m-d');
        $hariIni    = strtolower(date('l'));

        return $this->select('shift.*, pegawai_shift.berlaku_mulai, pegawai_shift.berlaku_sampai')
            ->join('pegawai_shift', 'pegawai_shift.shift_id = shift.id')
            ->where('pegawai_shift.pegawai_id', $pegawaiId)

            ->groupStart()
                ->where('pegawai_shift.berlaku_mulai <=', $today)
                ->orWhere('pegawai_shift.berlaku_mulai IS NULL')
            ->groupEnd()

            ->groupStart()
                ->where('pegawai_shift.berlaku_sampai >=', $today)
                ->orWhere('pegawai_shift.berlaku_sampai IS NULL')
            ->groupEnd()

            ->groupStart()
                ->where("FIND_IN_SET('{$hariIni}', shift.hari_khusus) >", 0, false)
                ->orWhere('shift.hari_khusus', $hariIni) // kompatibilitas data lama
                ->orWhere('shift.hari_khusus IS NULL')   // kompatibilitas data lama
            ->groupEnd()

            // INI YANG MENENTUKAN OVERRIDE
            ->orderBy('shift.prioritas', 'DESC')

            // prioritas tambahan untuk shift yang eksplisit aktif di hari ini
            ->orderBy("CASE
                WHEN FIND_IN_SET('{$hariIni}', shift.hari_khusus) > 0 THEN 2
                WHEN shift.hari_khusus = '{$hariIni}' THEN 2
                WHEN shift.hari_khusus IS NULL THEN 1
                ELSE 0
            END DESC", '', false)

            ->first();
    }

    public function resolveShift(int $pegawaiId, string $tanggal): ?array
    {
        $hariIni = strtolower(date('l', strtotime($tanggal)));

        return $this->select('shift.*, pegawai_shift.berlaku_mulai, pegawai_shift.berlaku_sampai')
            ->join('pegawai_shift', 'pegawai_shift.shift_id = shift.id')
            ->where('pegawai_shift.pegawai_id', $pegawaiId)
            ->where("'$tanggal' BETWEEN pegawai_shift.berlaku_mulai 
                    AND IFNULL(pegawai_shift.berlaku_sampai, '9999-12-31')", null, false)
            ->groupStart()
                ->where("FIND_IN_SET('{$hariIni}', shift.hari_khusus) >", 0, false)
                ->orWhere('shift.hari_khusus', $hariIni)
                ->orWhere('shift.hari_khusus IS NULL')
            ->groupEnd()
            ->orderBy('shift.prioritas', 'DESC')
            ->orderBy("CASE
                WHEN FIND_IN_SET('{$hariIni}', shift.hari_khusus) > 0 THEN 2
                WHEN shift.hari_khusus = '{$hariIni}' THEN 2
                WHEN shift.hari_khusus IS NULL THEN 1
                ELSE 0
            END DESC", '', false)
            ->orderBy('pegawai_shift.berlaku_mulai', 'DESC')
            ->first();
    }

}
