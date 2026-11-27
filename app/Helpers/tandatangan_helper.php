<?php
//modules/Core/Helpers/tandatangan_helper.php

if (!function_exists('simpan_ttd_canvas')) {

    /**
     * Simpan tanda tangan canvas (base64) ke public/uploads/{module}/ttd/{tahun}
     *
     * @param string $base64
     * @param int    $pegawaiId
     * @param string $module  contoh: cuti, absensi, surat
     * @return string relative path
     */
    function simpan_ttd_canvas(string $base64, int $pegawaiId, string $module = 'cuti'): string
    {
        $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $base64);
        $binary = base64_decode($base64);

        if ($binary === false) {
            throw new Exception('Data tanda tangan tidak valid');
        }

        $tahun = date('Y');
        $dir = FCPATH . "uploads/{$module}/ttd/{$tahun}";

        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = "ttd_{$pegawaiId}_" . time() . ".png";
        file_put_contents($dir . '/' . $filename, $binary);

        // RETURN RELATIVE PATH (DISIMPAN KE DB)
        return "{$module}/ttd/{$tahun}/{$filename}";
    }
}
