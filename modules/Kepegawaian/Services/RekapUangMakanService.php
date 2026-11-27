<?php

namespace Modules\Kepegawaian\Services;

use CodeIgniter\Database\BaseConnection;
use Modules\Kepegawaian\Models\RekapKehadiranBulananModel;
use Modules\Kepegawaian\Models\PegawaiTunjanganModel;
use Modules\Kepegawaian\Models\RekapUangMakanBulananModel;
use Modules\Kepegawaian\Models\PeriodePenggajianModel;

/**
 * Service Rekap Uang Makan Bulanan
 *
 * - Membaca snapshot kehadiran
 * - Menghasilkan snapshot uang makan
 * - Tidak membaca absensi mentah
 */
class RekapUangMakanService
{
    protected BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Generate rekap uang makan untuk satu periode
     *
     * @param int      $periodeId
     * @param int|null $pegawaiId
     */
    public function generate(int $periodeId, ?int $pegawaiId = null): void
    {
        $periode = (new PeriodePenggajianModel())->find($periodeId);

        if (!$periode) {
            throw new \RuntimeException('Periode penggajian tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            throw new \RuntimeException('Periode sudah dikunci');
        }

        $rekapKehadiranModel = new RekapKehadiranBulananModel();
        $pegawaiTunjanganModel = new PegawaiTunjanganModel();
        $rekapUangMakanModel = new RekapUangMakanBulananModel();

        $builder = $rekapKehadiranModel
            ->select('rekap_kehadiran_bulanan.*')
            ->join('pegawai', 'pegawai.id = rekap_kehadiran_bulanan.pegawai_id')
            ->where('rekap_kehadiran_bulanan.periode_id', $periodeId)
            ->where('pegawai.kelompok', 'sekretariat');

        if ($pegawaiId) {
            $builder->where('rekap_kehadiran_bulanan.pegawai_id', $pegawaiId);
        }

        $rekapList = $builder->findAll();

        foreach ($rekapList as $rekap) {
            $tunjangan = $pegawaiTunjanganModel
                ->where('pegawai_id', $rekap['pegawai_id'])
                ->first();

            if (!$tunjangan) {
                // Pegawai tanpa setting uang makan → skip
                continue;
            }

            $this->prosesPegawai($rekap, $tunjangan, $periode, $rekapUangMakanModel);
        }
    }

    /**
     * Proses uang makan untuk satu pegawai
     */
    protected function prosesPegawai(
        array $rekapKehadiran,
        array $tunjangan,
        array $periode,
        RekapUangMakanBulananModel $rekapUangMakanModel
    ): void {
        $tarifPerHari = (int) $tunjangan['uang_makan_perhari'];

        // =========================
        // Hitung hari dibayar
        // =========================
        $hariDibayar =
            (int) $rekapKehadiran['hadir_kantor']
          + (int) $rekapKehadiran['spd_dalam'];

        if ($hariDibayar < 0) {
            $hariDibayar = 0;
        }

        $totalUangMakan = $hariDibayar * $tarifPerHari;

        // =========================
        // Simpan snapshot
        // =========================
        $data = [
            'pegawai_id' => $rekapKehadiran['pegawai_id'],
            'periode_id' => $periode['id'],

            'hari_dibayar' => $hariDibayar,
            'tarif_per_hari' => $tarifPerHari,
            'total_uang_makan' => $totalUangMakan,

            'status_snapshot' => 'draft',
        ];

        $existing = $rekapUangMakanModel
            ->where('pegawai_id', $rekapKehadiran['pegawai_id'])
            ->where('periode_id', $periode['id'])
            ->first();

        if ($existing) {
            $data['status_snapshot'] = 'dikoreksi';
            $rekapUangMakanModel->update($existing['id'], $data);
        } else {
            $rekapUangMakanModel->insert($data);
        }
    }
}
