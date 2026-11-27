<?php

namespace Modules\Core\Libraries;

use Modules\Kepegawaian\Models\HariLiburModel;
use DateTime;
use DateInterval;
use DatePeriod;

/**
 * Library untuk menghitung jumlah hari kerja (Senin–Jumat),
 * mengabaikan hari Sabtu, Minggu, dan tanggal yang ada di tabel hari_libur.
 *
 * Contoh penggunaan:
 * $hariKerja = new \Modules\Core\Libraries\HariKerja();
 * $jumlah = $hariKerja->hitung('2025-10-20', '2025-10-26');
 */
class HariKerja
{
    /**
     * Hitung jumlah hari kerja antara dua tanggal.
     *
     * @param string $tanggalMulai Format Y-m-d
     * @param string $tanggalSelesai Format Y-m-d
     * @return int Jumlah hari kerja
     */
    public function hitung(string $tanggalMulai, string $tanggalSelesai): int
    {
        $hariLiburModel = new HariLiburModel();

        $mulai = new DateTime($tanggalMulai);
        $selesai = new DateTime($tanggalSelesai);
        $selesai->modify('+1 day');

        $interval = new DateInterval('P1D');
        $periode = new DatePeriod($mulai, $interval, $selesai);

        // Ambil daftar tanggal libur, ubah semuanya ke format Y-m-d
        $daftarLibur = [];
        foreach ($hariLiburModel->findAll() as $row) {
            $daftarLibur[] = date('Y-m-d', strtotime($row['tanggal']));
        }

        $hariKerja = 0;

        foreach ($periode as $tanggal) {
            $hariKe = $tanggal->format('N'); // 1 = Senin, ... 7 = Minggu
            $tglStr = $tanggal->format('Y-m-d');

            // Hanya hitung hari kerja Senin–Jumat, bukan tanggal libur
            if ($hariKe < 6 && !in_array($tglStr, $daftarLibur)) {
                $hariKerja++;
            }
        }

        return $hariKerja;
    }

}
