<?php
// *********************
// Berkas   : modules\Core\Helpers\text_helper.php
// Author   : arisukendro@gmail.com
// App      : Doku
// **********************

if (!function_exists('highlight_keywords')) {
    function highlight_keywords($text, $keyword)
    {
        if (!$keyword) {
            return esc($text);
        }

        $words = preg_split('/\s+/', $keyword);
        foreach ($words as $word) {
            if (strlen($word) < 2) continue; // abaikan kata sangat pendek
            $word = preg_quote($word, '/');
            $text = preg_replace("/($word)/i", '<mark>$1</mark>', $text);
        }

        return $text;
    }
}

if (!function_exists('has_app_role')) {
    function has_app_role(string $role): bool
    {
        $roles = session('roles');
        return is_array($roles) && in_array($role, $roles, true);
    }
}

if (!function_exists('has_legacy_operator_access')) {
    function has_legacy_operator_access(): bool
    {
        $roles = session('roles');
        return (string) session('level') === 'operator' && (!is_array($roles) || $roles === []);
    }
}


if (!function_exists('format_tanggal')) {
  function format_tanggal($tanggal)
  {
    return date('d M Y', strtotime($tanggal));
  }
}

/**
 * Format hari + tanggal Indonesia
 * contoh: Senin, 10 Agustus 2025
 */
function nama_hari_indonesia($tanggal)
{
    $hari = [
        'Sunday'    => 'Ahad',
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu'
    ];

    $timestamp = strtotime($tanggal);
    if (!$timestamp) {
        return '-';
    }

    return $hari[date('l', $timestamp)] ?? date('l', $timestamp);
}

function hari_tanggal($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $namaHari = nama_hari_indonesia($tanggal);
    $tgl = date('j', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)];
    $thn = date('Y', $timestamp);

    return $namaHari . ', ' . $tgl . ' ' . $bln . ' ' . $thn;
}

/**
 * Format tanggal Indonesia (singkat)
 * contoh: 27 Oktober 2025
 */
function tanggal_indonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($tanggal);
    $tgl = date('j', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)];
    $thn = date('Y', $timestamp);

    return $tgl . ' ' . $bln . ' ' . $thn;
}

/**
 * Format tanggal Indonesia (singkat)
 * contoh: 27 Okt 2025
 */
function tanggal_indonesia_mid($tanggal)
{
    $bulan = [
        1 => 'Jan',
        'Feb',
        'Mar',
        'Apr',
        'Mei',
        'Jun',
        'Jul',
        'Agu',
        'Sep',
        'Okt',
        'Nov',
        'Des'
    ];

    $timestamp = strtotime($tanggal);
    if (!$timestamp) return '-';

    $tgl = date('j', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)];
    $thn = date('Y', $timestamp);

    return $tgl . ' ' . $bln . ' ' . $thn;
}


function jenis_penandatangan_label($jenis) {
    switch ($jenis) {
        case 'ketua': return 'Ketua';
        case 'sekretaris': return 'Sekretaris';
        case 'plt_ketua': return 'Plt Ketua';
        case 'plh_ketua': return 'Plh Ketua';
        case 'plt_sekretaris': return 'Plt Sekretaris';
        case 'plh_sekretaris': return 'Plh Sekretaris';
        default: return ucfirst($jenis);
    }
}

function formatTanggalIndonesia($date)
{
    return date('d', strtotime($date)) . ' ' . bulanIndo(date('m', strtotime($date))) . ' ' . date('Y', strtotime($date));
}

function bulanIndo($bln)
{
    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    return $bulan[(int)$bln] ?? '';
}


function formatTanggal($tgl) {
    return date('d M Y', strtotime($tgl));
}

function hitungHari($tglAwal, $tglAkhir)
{
    $start = new DateTime($tglAwal);
    $end = new DateTime($tglAkhir);
    return $start->diff($end)->days + 1;
}

function formatMenit($total) {
    $jam = floor($total / 60);
    $menit = $total % 60;

    if ($jam > 0) {
        return "{$jam} jam " . ($menit > 0 ? "{$menit} menit" : "");
    }
    return "{$menit} menit";
}


function tgl_id($tanggal)
{
    setlocale(LC_TIME, 'id_ID.utf8');
    return strftime('%d %B %Y', strtotime($tanggal));
}


if (!function_exists('bulanRomawi')) {
    function bulanRomawi($bulan)
    {
        $map = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        return $map[(int) $bulan] ?? '';
    }
}

function slugify($text)
{
    return strtolower(trim(preg_replace('~[^\pL\d]+~u', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $text)), '-'));
}

function romawi($angka) {
    $romawi = '';
    $lookup = [
        'M'  => 1000,
        'CM' => 900,
        'D'  => 500,
        'CD' => 400,
        'C'  => 100,
        'XC' => 90,
        'L'  => 50,
        'XL' => 40,
        'X'  => 10,
        'IX' => 9,
        'V'  => 5,
        'IV' => 4,
        'I'  => 1,
    ];

    foreach ($lookup as $symbol => $value) {
        while ($angka >= $value) {
            $romawi .= $symbol;
            $angka -= $value;
        }
    }

    return $romawi;
}

if (!function_exists('getPangkatByGolongan')) {
    function getPangkatByGolongan($golongan)
    {
        $map = [
            'IA' => 'Juru Muda',
            'IB' => 'Juru Muda Tingkat I',
            'IC' => 'Juru',
            'ID' => 'Juru Tingkat I',
            'IIA' => 'Pengatur Muda',
            'IIB' => 'Pengatur Muda Tingkat I',
            'IIC' => 'Pengatur',
            'IID' => 'Pengatur Tingkat I',
            'IIIA' => 'Penata Muda',
            'IIIB' => 'Penata Muda Tingkat I',
            'IIIC' => 'Penata',
            'IIID' => 'Penata Tingkat I',
            'IVA' => 'Pembina',
            'IVB' => 'Pembina Tingkat I',
            'IVC' => 'Pembina Utama Muda',
            'IVD' => 'Pembina Utama Madya',
            'IVE' => 'Pembina Utama'
        ];

        return $map[strtoupper($golongan)] ?? null;
    }
}
