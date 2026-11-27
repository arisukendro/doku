<?php
namespace Modules\Absensi\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table = 'absensi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pegawai_id','tanggal','jam','tipe','lokasi_lat','lokasi_lng','jarak',
        'selfie','device_id','status_wajah','shift_id','menit_telat',
        'status_telat','menit_pulang_cepat','status_pulang_cepat','catatan_khusus','created_at','created_by'
    ];

    public function getHariIni($pegawaiId)
    {
        $today = date('Y-m-d');

        return $this->where('pegawai_id', $pegawaiId)
                    ->where('tanggal', $today)
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }
}
