<?php
/**
 * VIEW PDF – REKAP KEHADIRAN (SUMMARY)
 * TCPDF SAFE – FINAL VERSION
 */
?>

<style>
body {
    font-family: times;
    font-size: 10.5pt;
}

table {
    width: 100%;
    border-collapse: collapse;
}

/* ===== CELL ===== */
th, td {
    border: 1px solid #000;
    padding: 2px 3px;
    vertical-align: top;
}

/* ===== HEADER (GELAP) ===== */
th {
    background-color: #343a40;
    color: #ffffff;
    text-align: center;
    font-weight: bold;
}

/* ===== ZEBRA ROW (AMAN TCPDF) ===== */
tr.zebra td {
    background-color: #f2f2f2;
}

.text-center {
    text-align: center;
}

/* ===== FOOTER TABLE ===== */
.table-plain td {
    border: none;
    padding: 6px 4px;
}
</style>

<?php helper('cetak'); ?>

<?= function_exists('kop_cetak') ? kop_cetak() : '' ?>

<h3 class="text-center" style="font-weight:bold; font-size:12pt;">
    REKAPITULASI KEHADIRAN PEGAWAI<br>
    KOMISI PEMILIHAN UMUM <?= strtoupper(app_setting('kabkota')); ?>
</h3>

<br>

<div>
    <b>Periode :
    <?= formatTanggalIndonesia($periode['tanggal_mulai']) ?>
    s.d
    <?= formatTanggalIndonesia($periode['tanggal_selesai']) ?>
    </b>
</div>

<br>

<table>
<thead>
<tr>
    <th width="3%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">No</th>
    <th width="30%" style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Nama Pegawai</th>
    <th width="6%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Hari Kerja</th>
    <th width="5%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Hadir</th>
    <th width="5%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Cuti</th>
    <th width="5%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Alpa</th>
    <th width="6%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">SPD Dalam</th>
    <th width="6%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">SPD Luar</th>
    <th width="6%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Tdk Lengkap</th>
    <th width="4%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">TL</th>
    <th width="4%"  style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">PSW</th>
    <th width="16%" style="background-color:#343a40;color:#ffffff;text-align:center;vertical-align:middle;font-weight:bold;">Keterangan</th>
</tr>
</thead>

<tbody>
<?php foreach ($rekap as $i => $r): ?>

<?php
// ======================
// ZEBRA (BERDASAR INDEX PHP)
// ======================
$rowClass = ($i % 2 === 1) ? 'zebra' : '';

// ======================
// NORMALISASI NULL → 0
// ======================
$hariKerja  = (int) ($r['hari_kerja'] ?? 0);
$hadir      = (int) ($r['hadir_kantor'] ?? 0);
$cuti       = (int) ($r['cuti'] ?? 0);
$alpa       = (int) ($r['alpa'] ?? 0);
$spdDalam   = (int) ($r['spd_dalam'] ?? 0);
$spdLuar    = (int) ($r['spd_luar'] ?? 0);
$tdkLengkap = (int) ($r['hari_absen_tidak_lengkap'] ?? 0);
$tl         = (int) ($r['hari_tl'] ?? 0);
$psw        = (int) ($r['hari_psw'] ?? 0);

// ======================
// KETERANGAN (HANYA TANGGAL, JIKA ADA)
// ======================
$ket = [];

/**
 * Helper kecil agar konsisten
 */
$addTanggal = function ($label, $json) use (&$ket) {
    if (!empty($json)) {
        $arr = json_decode($json, true);
        if (is_array($arr) && count($arr) > 0) {
            // hanya tanggal, tanpa label panjang
            $ket[] = $label . ': ' . implode(', ', $arr);
        }
    }
};

$addTanggal('Cuti',        $r['detail_cuti'] ?? null);
$addTanggal('Alpa',        $r['detail_alpa'] ?? null);
$addTanggal('SPD Dalam',   $r['detail_spd_dalam'] ?? null);
$addTanggal('SPD Luar',    $r['detail_spd_luar'] ?? null);
$addTanggal('Tdk Lengkap', $r['detail_absen_tidak_lengkap'] ?? null);
$addTanggal('TL',          $r['detail_tl'] ?? null);
$addTanggal('PSW',         $r['detail_psw'] ?? null);

$keterangan = $ket ? implode(' | ', $ket) : '-';

?>

<tr nobr="true" class="<?= $rowClass ?>">
    <td width="3%" class="text-center"><?= $i + 1 ?></td>

    <!-- NAMA PEGAWAI -->
    <td width="30%"><strong style="font-size:11pt;"><?= esc($r['nama']) ?></strong>
        <br />
        <span style="font-size:10pt;"><?= esc($r['jabatan'] ?? '-') ?> - <?= esc($r['unit'] ?? '-') ?></span>
    </td>

    <td width="6%" class="text-center"><?= $hariKerja ?></td>
    <td width="5%" class="text-center"><?= $hadir ?></td>
    <td width="5%" class="text-center"><?= $cuti ?></td>
    <td width="5%" class="text-center"><?= $alpa ?></td>
    <td width="6%" class="text-center"><?= $spdDalam ?></td>
    <td width="6%" class="text-center"><?= $spdLuar ?></td>
    <td width="6%" class="text-center"><?= $tdkLengkap ?></td>
    <td width="4%" class="text-center"><?= $tl ?></td>
    <td width="4%" class="text-center"><?= $psw ?></td>

    <td width="16%" style="font-size:8.5pt;"><?= esc($keterangan) ?></td>
</tr>

<?php endforeach ?>
</tbody>
</table>
