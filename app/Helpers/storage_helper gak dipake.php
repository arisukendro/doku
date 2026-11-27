<?php

if (!function_exists('storage_path')) {
    function storage_path(string $path = ''): string
    {
        // PATH PASTI SESUAI STRUKTUR SERVER KAMU
        $base = realpath(ROOTPATH . '_data/storage');

        if ($base === false) {
            throw new RuntimeException(
                'Storage path tidak ditemukan: ' . ROOTPATH . '_data/storage'
            );
        }

        return rtrim($base, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR
            . ltrim($path, DIRECTORY_SEPARATOR);
    }
}

if (!function_exists('surat_keluar_path')) {
    function surat_keluar_path(string $tanggal): array
    {
        $tahun = date('Y', strtotime($tanggal));
        $bulan = date('m', strtotime($tanggal));

        $path = storage_path("surat_keluar/{$tahun}/{$bulan}");

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        return [$tahun, $bulan, $path];
    }
}
