<?php
namespace Modules\Core\Libraries;

class HariKerja
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * Hitung hari kerja (Senin–Jumat, exclude hari libur).
     * Inclusive: mulai & akhir dihitung jika memenuhi syarat kerja.
     */
    public function hitung($mulai, $selesai)
    {
        $start = new \DateTime($mulai);
        $end   = new \DateTime($selesai);

        // swap jika urutan salah
        if ($end < $start) {
            [$start, $end] = [$end, $start];
        }

        // ambil daftar hari libur
        $liburRows = $this->db->table('hari_libur')->select('tanggal')->get()->getResultArray();
        $libur = array_column($liburRows, 'tanggal');

        $period = new \DatePeriod(
            $start,
            new \DateInterval('P1D'),
            (clone $end)->modify('+1 day') // inclusive
        );

        $count = 0;

        foreach ($period as $dt) {
            $dayNum = (int)$dt->format('N'); // 1=Mon ... 7=Sun
            $ymd    = $dt->format('Y-m-d');

            if ($dayNum >= 6) continue;       // skip Sabtu-Minggu
            if (in_array($ymd, $libur)) continue; // skip hari libur resmi

            $count++;
        }

        return $count;
    }
}
