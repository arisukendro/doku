<?php

if (!function_exists('nama_lengkap_pegawai')) {
    /**
     * Format nama lengkap pegawai dari gelar_depan + nama + gelar_belakang.
     */
    function nama_lengkap_pegawai(array $pegawai): string
    {
        $gelarDepan = trim((string) ($pegawai['gelar_depan'] ?? ''));
        $nama = trim((string) ($pegawai['nama'] ?? ''));
        $gelarBelakang = trim((string) ($pegawai['gelar_belakang'] ?? ''));

        $parts = array_filter([$gelarDepan, $nama], static fn(string $v): bool => $v !== '');
        $full = implode(' ', $parts);

        if ($gelarBelakang !== '') {
            return $full !== '' ? $full . ', ' . $gelarBelakang : $gelarBelakang;
        }

        return $full;
    }
}

if (!function_exists('pegawai_jabatan_level_efektif')) {
    /**
     * Ambil level jabatan efektif pegawai saat ini (definitif + Plt/Plh aktif).
     */
    function pegawai_jabatan_level_efektif(?int $pegawaiId = null): ?string
    {
        static $cache = [];

        $pid = $pegawaiId ?? (int) (session('pegawai_id') ?? 0);
        if ($pid < 1) {
            return session('jabatan_level') ?: null;
        }

        if (array_key_exists($pid, $cache)) {
            return $cache[$pid];
        }

        $level = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getEffectiveJabatanLevel($pid);

        $cache[$pid] = $level;
        return $level;
    }
}

if (!function_exists('is_pejabat_struktural_aktif')) {
    /**
     * Periksa apakah pegawai memiliki level pejabat_struktural (definitif atau sebagai Plt/Plh aktif).
     */
    function is_pejabat_struktural_aktif(?int $pegawaiId = null): bool
    {
        return pegawai_jabatan_level_efektif($pegawaiId) === 'pejabat_struktural';
    }
}
