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
        <td colspan="3" align="center">
             <b>REKAPITULASI UANG MAKAN PEGAWAI<br>
    KOMISI PEMILIHAN UMUM <?=strToUpper(app_setting('kabkota'))?> </b>
    <br>
        </td>
    </tr>
    <tr>
        <td width="4cm">Periode</td>
        <td width="0.3cm">:</td>
        <td><?= formatTanggalIndonesia($periode['tanggal_mulai']). ' s.d ' .formatTanggalIndonesia($periode['tanggal_selesai']); ?></td>
    </tr>
    <tr>
        <td>Status Pegawai</td>
        <td>:</td>
        <td><?=  esc($jenisKepegawaianLabel ?? 'Semua'); ?> <br></td>
    </tr>
</table>
<!-- =====================
     TABEL DATA
===================== -->
<table width="100%" cellspacing="0" cellpadding="2" class="monitoring-table">
    <thead>
    <tr>
        <th width="5%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">No</th>
        <th width="28%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Nama Pegawai</th>
        <th width="10%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Hari Kerja</th>
        <th width="10%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Hari Dibayar</th>
        <th width="12%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Tarif/Hari</th>
        <th width="12%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Jumlah</th>
        <th width="12%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Pajak</th>
        <th width="11%" style="background-color:#e9ecef; text-align:center; font-weight:bold;">Total Terima</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($rekap as $i => $r): ?>
    <?php
      $totalBruto = (float) ($r['total_uang_makan'] ?? 0);
      $pajakPersen = (float) ($r['pajak_persen'] ?? 0);
      $pajakNominal = $totalBruto * ($pajakPersen / 100);
      $totalTerima = max(0, $totalBruto - $pajakNominal);
    ?>
    <tr>
        <td width="5%" align="center"><?= $i + 1 ?></td>
        <td width="28%"><b><?= esc($r['nama']) ?></b>
            <br><?= esc(($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')) ?>
        </td>
        <td width="10%" align="center"><?= (int) ($r['hari_kerja'] ?? 0) ?></td>
        <td width="10%" align="center"><?= (int) ($r['hari_dibayar'] ?? 0) ?></td>
        <td width="12%" align="right">
            Rp <?= number_format((float) ($r['tarif_per_hari'] ?? 0), 0, ',', '.') ?>
        </td>
        <td width="12%" align="right">
            Rp <?= number_format($totalBruto, 0, ',', '.') ?>
        </td>
        <td width="12%" align="right">
            Rp <?= number_format($pajakNominal, 0, ',', '.') ?><br>
            <small>(<?= number_format($pajakPersen, 2, ',', '.') ?>%)</small>
        </td>
        <td width="11%" align="right">
            Rp <?= number_format($totalTerima, 0, ',', '.') ?>
        </td>
    </tr>
    <?php endforeach ?>
    </tbody>
</table>

<!-- FOOTER  -->
<br>
<br>
<br>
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
