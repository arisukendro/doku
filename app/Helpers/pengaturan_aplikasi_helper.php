<?php

use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;

if (!function_exists('app_setting')) {

    /**
     * Ambil pengaturan aplikasi
     *
     * @param string|null $key
     * @return mixed
     * 
     * Penggunaan : app_setting(nama_fieldnya);
     * app_setting('nama_kota');
     * app_setting('kabkota');
     * app_setting('email');
     * app_setting(); // ambil semua
     */
    
    function app_setting(string $key = null)
    {
        static $cache = null;

        if ($cache === null) {
            $model = new PengaturanAplikasiModel();
            $cache = $model->first() ?? [];
        }

        if ($key === null) {
            return $cache;
        }

        return $cache[$key] ?? null;
    }
}
