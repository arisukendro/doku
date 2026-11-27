<?php
use App\Models\PengaturanModel;

/**
 * Format hasil transkrip Whisper menjadi teks dengan timestamp.
 */
if (!function_exists('formatTranskrip')) {
    function formatTranskrip(array $segments): string
    {
        $result = '';
        foreach ($segments as $seg) {
            $start = floor($seg['start']);
            $minutes = str_pad(floor($start / 60), 2, '0', STR_PAD_LEFT);
            $seconds = str_pad($start % 60, 2, '0', STR_PAD_LEFT);
            $timestamp = "[{$minutes}:{$seconds}]";
            $result .= "$timestamp {$seg['text']}\n\n";
        }
        return trim($result);
    }
}

/**
 * Format tanggal dalam format Indonesia (dd NamaBulan)
 */
if (!function_exists('tanggal_id')) {
    function tanggal_id($tanggal): string
    {
        $bulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $tgl = date('d', strtotime($tanggal));
        $bln = date('m', strtotime($tanggal));

        return $tgl . ' ' . $bulan[$bln];
    }
}

if (!function_exists('bulanId')) {
    function bulanId($bln): string
    {
        $bulan = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        return $bulan[$bln];
    }
}

/**
 * Ambil nilai pengaturan berdasarkan kunci
 */
if (!function_exists('getPengaturan')) {
    function getPengaturan(string $kunci): ?string
    {
        $pengaturanModel = new PengaturanModel();
        return $pengaturanModel->get($kunci);
    }
}

/**
 * Ambil data pegawai berdasarkan ID dari kunci pengaturan
 */
if (!function_exists('getPejabat')) {
    function getPejabat(string $kunci): ?array
    {
        $pengaturanModel = new PengaturanModel();
        $pegawaiId = $pengaturanModel->get($kunci);
        return model('PegawaiModel')->find($pegawaiId);
    }
}


function toRomawi($bulan) {
    $romawi = ['', 'I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
    return $romawi[(int)$bulan];
}
