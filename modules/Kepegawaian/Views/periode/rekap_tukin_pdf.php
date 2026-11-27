<style>
body { font-size:9pt; font-family:Arial; }
.monitoring-table { border-collapse: collapse; width:100%; }
.monitoring-table th,
.monitoring-table td { border:1px solid #000; padding:2px; text-align:left; }

/* HEADER GELAP */
.monitoring-table th { 
    background-color:#333333; 
    color:#ffffff; 
    font-weight:bold;
}

.nama { text-align:left; }
.ket-left { text-align:left; }

</style>

<?php helper('cetak'); ?>

<?= function_exists('kop_cetak') ? kop_cetak() : '' ?>

<br>
<table>
    <tr>
        <td colspan="3" align="center"><b>REKAPITULASI TUNJANGAN KINERJA PEGAWAI<br>
            KOMISI PEMILIHAN UMUM <?=strToUpper(app_setting('kabkota'))?></b> <br>
        </td>
    </tr>
    <tr>
        <td width="2.5cm">Periode</td>
        <td width="0.3cm">:</td>
        <td><?=formatTanggalIndonesia($periode['tanggal_mulai']). ' s.d ' .formatTanggalIndonesia($periode['tanggal_selesai']); ?></td>
    </tr>
</table>

<table class="monitoring-table ">
<thead>
<tr>
    <th width="4%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">No</th>
    <th width="23%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Nama</th>
    <th width="6%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Kelas</th>
    <th width="9%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Tunj. Kehadiran</th>
    <th width="9%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Tunj. Prestasi</th>
    <th width="9%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Pot. Kehadiran</th>
    <th width="9%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Pot. Prestasi</th>
    <th width="9%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Tot. Potongan</th>
    <th width="10%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Rapel</th>
    <th width="12%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Diterima</th>
</tr>
</thead>
<tbody>
<?php foreach($rekap as $i=>$r): ?>
<?php
    $totalPotongan = (int) $r['potongan_kehadiran'] + (int) $r['potongan_prestasi'];
    $hakBersih = max(
        0,
        ((int) $r['tukin_kehadiran'] - (int) $r['potongan_kehadiran']) +
        ((int) $r['tukin_prestasi'] - (int) $r['potongan_prestasi']) -
        (int) ($r['potongan_lain'] ?? 0)
    );
    $rapel = (int) ($r['rapel'] ?? 0);
    $tukinDiterima = max(0, $hakBersih + $rapel);
?>
<tr nobr="true">
    <td width="4%" align="center"><?= $i+1 ?></td>
    <td width="23%"><b><?= esc((string) ($r['nama'] ?? '-')) ?></b>
    <br><?= esc((string) ($r['jabatan'] ?? '-')) ?> - <?= esc((string) ($r['unit'] ?? '-')) ?>
    <?php if (!empty($r['catatan'])): ?>
        <br><span style="font-size:7.5pt; color:#444444;"><i>*<?= esc((string)$r['catatan']) ?></i></span>
    <?php endif; ?>
    </td>
    <td width="6%" align="center"><?= esc((string) ($r['kelas_jabatan'] ?? '-')) ?></td>
    <td width="9%" align="right"><?= number_format($r['tukin_kehadiran'], 0, ',', '.') ?></td>
    <td width="9%" align="right"><?= number_format($r['tukin_prestasi'], 0, ',', '.') ?></td>
    <td width="9%" align="right"><?= number_format($r['potongan_kehadiran'], 0, ',', '.') ?></td>
    <td width="9%" align="right"><?= number_format($r['potongan_prestasi'], 0, ',', '.') ?></td>
    <td width="9%" align="right"><?= number_format($totalPotongan, 0, ',', '.') ?></td>
    <td width="10%" align="right">
        <?php if ($rapel > 0): ?>
            +<?= number_format($rapel, 0, ',', '.') ?>
        <?php elseif ($rapel < 0): ?>
            -<?= number_format(abs($rapel), 0, ',', '.') ?>
        <?php else: ?>
            0
        <?php endif; ?>
    </td>
    <td width="12%" align="right"><b><?= number_format($tukinDiterima, 0, ',', '.') ?></b></td>
</tr>
<?php endforeach ?>
</tbody>
</table>

<!--PAGE_BREAK_DASAR_PERHITUNGAN-->
<style>
.monitoring-table { border-collapse: collapse; width:100%; }
.monitoring-table th,
.monitoring-table td { border:1px solid #000; padding:2px; text-align:left; }
.monitoring-table th {
    background-color:#333333;
    color:#ffffff;
    font-weight:bold;
}
</style>
<table>
    <tr>
        <td colspan="3" align="center">
            <b>REKAPITULASI KEHADIRAN SEBAGAI DASAR PERHITUNGAN TUNJANGAN KINERJA</b><br>
            <b>PEGAWAI KOMISI PEMILIHAN UMUM <?=strToUpper(app_setting('kabkota'))?></b>
        </td>
    </tr>
    <tr>
        <td colspan="3"><br></td>
    </tr>
    <tr>
        <td width="2.5cm">Periode</td>
        <td width="0.3cm">:</td>
        <td><?=formatTanggalIndonesia($periode['tanggal_mulai']). ' s.d ' .formatTanggalIndonesia($periode['tanggal_selesai']); ?></td>
    </tr>
</table>
<br>

<table class="monitoring-table">
<thead>
<tr>
    <th width="3%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">No</th>
    <th width="25%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Nama</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">Hari Kerja</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">Hadir</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">Cuti</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">Alpa</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">SPD Dalam</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">SPD Luar</th>
    <th width="6%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">Tdk Lengkap</th>
    <th width="5%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">TL</th>
    <th width="5%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">PSW</th>
    <th width="5%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">TL+PSW</th>
    <th width="5%"  style="background-color:#e9ecef; text-align:center; font-weight:bold;">Kekurangan LH</th>
</tr>
</thead>
<tbody>
<?php foreach($rekap as $i=>$r): ?>
<tr nobr="true">
    <td width="3%" align="center"><?= $i+1 ?></td>
    <td width="25%"><b><?= esc((string) ($r['nama'] ?? '-')) ?></b>
        <br><?= esc((string) ($r['jabatan'] ?? '-')) ?> - <?= esc((string) ($r['unit'] ?? '-')) ?></td>
    <td width="6%" align="center"><?= (int) ($r['hari_kerja'] ?? 0) ?></td>
    <td width="6%" align="center"><?= (int) ($r['hadir_kantor'] ?? 0) ?></td>
    <td width="6%" align="center"><?= (int) ($r['cuti'] ?? 0) ?></td>
    <td width="6%" align="center"><?= (int) ($r['alpa'] ?? 0) ?></td>
    <td width="6%" align="center"><?= (int) ($r['spd_dalam'] ?? 0) ?></td>
    <td width="6%" align="center"><?= (int) ($r['spd_luar'] ?? 0) ?></td>
    <td width="6%" align="center"><?= (int) ($r['hari_absen_tidak_lengkap'] ?? 0) ?></td>
    <td width="5%" align="center"><?= (int) ($r['hari_tl'] ?? 0) ?></td>
    <td width="5%" align="center"><?= (int) ($r['hari_psw'] ?? 0) ?></td>
    <td width="5%" align="center"><?= (int) ($r['hari_tl_psw'] ?? 0) ?></td>
    <td width="5%" align="center"><?= (int) ($r['kekurangan_lh'] ?? 0) ?></td>
</tr>
<?php endforeach ?>
<tr>
    <td colspan="13" align="left"><br><br><br>Keterangan:</td>
</tr>
<tr>
    <td colspan="13"><i>Alpha : Tanpa keterangan || Tdk Lengkap : Tidak absen masuk/pulang
        || TL : Terlambat masuk dan tidak mengganti ketentuan waktu
        || PSW : Pulang Sebelum Waktunya
        || TL+PSW : Terlambat dan Pulang Cepat
        || Kekurangan LH : Kekurangan Laporan Harian</i></td>
</tr>
</tbody>
</table>

<br><br><br>
<table width="100%" class="table-plain">
<tr>
    <td width="60%"></td>
    <td width="40%" class="text-center">
        <?php if($tanggalCetak): ?>
            Cilacap, <?= formatTanggalIndonesia($tanggalCetak) ?><br>
        <?php endif; ?>

        <?php if($penandatangan && !empty($penandatangan['jabatan'])): ?>
            <b><?= strtoupper($penandatangan['jabatan']) ?></b><br><br><br>
            <b><?= $penandatangan['nama'] ?></b><br>
            <?php if(!empty($penandatangan['nip'])): ?>
                NIP. <?= $penandatangan['nip'] ?>
            <?php endif; ?>
        <?php endif; ?>
    </td>
</tr>
</table>
