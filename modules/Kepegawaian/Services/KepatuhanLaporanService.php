<?php

namespace Modules\Kepegawaian\Services;

use Modules\Absensi\Models\AbsensiModel;
use Modules\Kepegawaian\Models\LaporanHarianModel;

class KepatuhanLaporanService
{
    protected AbsensiModel $absensiModel;
    protected LaporanHarianModel $laporanModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->laporanModel = new LaporanHarianModel();
    }

    public function summarizeForPegawai(int $pegawaiId, string $startDate, string $endDate): array
    {
        if ($pegawaiId <= 0) {
            return $this->emptySummary();
        }

        $map = $this->summarizeForPegawaiBulk([$pegawaiId], $startDate, $endDate);
        return $map[$pegawaiId] ?? $this->emptySummary();
    }

    public function summarizeForPegawaiBulk(array $pegawaiIds, string $startDate, string $endDate): array
    {
        $pegawaiIds = array_values(array_unique(array_map('intval', $pegawaiIds)));
        $pegawaiIds = array_values(array_filter($pegawaiIds, static fn(int $id): bool => $id > 0));
        if (empty($pegawaiIds)) {
            return [];
        }

        $hadirSet = [];
        $rowsMasuk = $this->absensiModel
            ->select('pegawai_id, tanggal')
            ->distinct()
            ->whereIn('pegawai_id', $pegawaiIds)
            ->where('tipe', 'masuk')
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->findAll();

        foreach ($rowsMasuk as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            $tanggal = $row['tanggal'] ?? null;
            if ($pegawaiId <= 0 || !$tanggal) {
                continue;
            }
            $hadirSet[$pegawaiId][$tanggal] = true;
        }

        $laporanSet = [];
        $rowsLaporan = $this->laporanModel
            ->select('pegawai_id, tanggal')
            ->distinct()
            ->whereIn('pegawai_id', $pegawaiIds)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->findAll();

        foreach ($rowsLaporan as $row) {
            $pegawaiId = (int) ($row['pegawai_id'] ?? 0);
            $tanggal = $row['tanggal'] ?? null;
            if ($pegawaiId <= 0 || !$tanggal) {
                continue;
            }
            $laporanSet[$pegawaiId][$tanggal] = true;
        }

        $result = [];
        foreach ($pegawaiIds as $pegawaiId) {
            $hadirDates = array_keys($hadirSet[$pegawaiId] ?? []);
            $laporanDates = array_keys($laporanSet[$pegawaiId] ?? []);

            $targetSet = array_fill_keys($hadirDates, true);
            $laporanOnlySet = array_fill_keys($laporanDates, true);
            $laporanValidSet = array_intersect_key($laporanOnlySet, $targetSet);
            $missingSet = array_diff_key($targetSet, $laporanValidSet);

            $target = count($targetSet);
            $terisi = count($laporanValidSet);
            $belum = count($missingSet);
            $persen = $target > 0 ? (float) round(($terisi / $target) * 100, 1) : 0.0;

            ksort($missingSet);
            $result[$pegawaiId] = [
                'target_hari' => $target,
                'laporan_terisi' => $terisi,
                'hari_belum_isi' => $belum,
                'persen' => $persen,
                'tanggal_belum_isi' => array_keys($missingSet),
            ];
        }

        return $result;
    }

    private function emptySummary(): array
    {
        return [
            'target_hari' => 0,
            'laporan_terisi' => 0,
            'hari_belum_isi' => 0,
            'persen' => 0.0,
            'tanggal_belum_isi' => [],
        ];
    }
}

