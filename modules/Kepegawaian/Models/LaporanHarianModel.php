<?php

namespace Modules\Kepegawaian\Models;

use CodeIgniter\Model;

class LaporanHarianModel extends Model
{
    protected $table = 'laporan_harian';
    protected $primaryKey = 'id';
    protected $allowedFields = ['pegawai_id', 'tanggal', 'catatan', 'output'];
    protected $useTimestamps = true;

    public function getByPegawaiWithFilter($pegawaiId, $bulan = null, $tahun = null)
    {
        $builder = $this->select('laporan_harian.*, pegawai.nama')
            ->join('pegawai', 'pegawai.id = laporan_harian.pegawai_id')
            ->where('laporan_harian.pegawai_id', $pegawaiId)
            ->orderBy('tanggal', 'DESC');

        if ($bulan && $tahun) {
            $builder->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun);
        } elseif ($tahun) {
            $builder->where('YEAR(tanggal)', $tahun);
        }

        return $builder;
    }

    public function getRekapBulanan($bulan, $tahun)
    {
        return $this->select('pegawai_id, COUNT(*) as total')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->groupBy('pegawai_id')
            ->findAll();
    }

}
