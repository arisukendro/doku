<?php

use Modules\Kepegawaian\Models\SisaCutiModel;

/**
 * Ambil daftar sisa cuti pegawai untuk tahun N, N-1, dan N-2
 * @param int $pegawai_id
 * @return array
 */
function getSisaCutiPegawai(int $pegawai_id): array
{
    $model = new SisaCutiModel();
    return $model->getSisaCutiPegawai($pegawai_id);
}

/**
 * Hitung total sisa cuti semua tahun (N, N-1, N-2)
 * @param int $pegawai_id
 * @return int
 */
function getTotalSisaCuti(int $pegawai_id): int
{
    $model = new SisaCutiModel();
    $list = $model->getSisaCutiPegawai($pegawai_id);

    $total = 0;
    foreach ($list as $item) {
        $total += ($item['hak_cuti'] - $item['terpakai']);
    }
    return $total;
}

/**
 * Ambil sisa cuti berdasarkan tahun tertentu
 * @param int $pegawai_id
 * @param int $tahun
 * @return int
 */
function getSisaCutiTahun(int $pegawai_id, int $tahun): int
{
    $model = new SisaCutiModel();
    $data = $model->where('pegawai_id', $pegawai_id)
                  ->where('tahun', $tahun)
                  ->first();

    if (!$data) return 0;
    return $data['hak_cuti'] - $data['terpakai'];
}

/**
 * Kurangi jatah cuti (FIFO)
 * @param int $pegawai_id
 * @param int $lamaCuti
 * @return bool|string  true jika sukses, pesan error jika gagal
 */
function kurangiSisaCutiFIFO(int $pegawai_id, int $lamaCuti)
{
    try {
        $model = new SisaCutiModel();
        $model->ensureCutiTahunIni($pegawai_id);
        $model->kurangiCutiFIFO($pegawai_id, $lamaCuti);
        return true;
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}
