<?php

// Penggunaan:  $hak = hak_cuti_tahun($tahun);
if (!function_exists('hak_cuti_tahun')) {
    function hak_cuti_tahun($tahun) {
        $tahunSekarang = date('Y');
        return ($tahun == $tahunSekarang) ? 12 : 6;
    }
}

