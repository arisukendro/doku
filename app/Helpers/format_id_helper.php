<?php

if (!function_exists('bulan_nama')) {
    /**
     * Konversi angka bulan (1–12) menjadi nama bulan Indonesia
     *
     * @param int|string|null $bulan
     * @return string
     */
    function bulan_nama($bulan): string
    {
        $bulanMap = [
            1  => 'Januari',
            2  => 'Februari',
            3  => 'Maret',
            4  => 'April',
            5  => 'Mei',
            6  => 'Juni',
            7  => 'Juli',
            8  => 'Agustus',
            9  => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $bulan = (int) $bulan;

        return $bulanMap[$bulan] ?? '-';
    }
}
