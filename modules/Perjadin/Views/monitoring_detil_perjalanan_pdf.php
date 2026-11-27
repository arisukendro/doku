<!DOCTYPE html>
<html>
<head>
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
</head>
<body>

<div class="header">
  <div>
    
    <?php if (!empty($kelompok)): ?>
      (<?= ucfirst(esc($kelompok)) ?>)
    <?php endif; ?>
  </div>
</div>

<?php
$sumberDanaMap = [
  'apbn' => 'APBN',
  'pilgub' => 'PILGUB',
  'pilbup' => 'PILBUP',
];
$sumberDanaKey = strtolower(trim((string) ($sumberDana ?? 'apbn')));
$sumberDanaLabel = $sumberDanaMap[$sumberDanaKey] ?? strtoupper($sumberDanaKey);
?>

<table >
<tr>
  <td align="center"><b>DETIL PERJALANAN DINAS</b></td>
</tr>
<tr>
  <td><b>Periode Bulan <?= bulanIndo(str_pad($bulan, 2, '0', STR_PAD_LEFT)) ?> Tahun <?= esc($tahun) ?></b></td>
</tr>
<tr>
  <td><b>Sumber Dana: <?= esc($sumberDanaLabel) ?></b></td>
</tr>
</table>
<br> <br>
<?php $rows = $rows ?? []; ?>
<table class="monitoring-table">
  <thead>
      <tr>
      <th width="1cm" align="center" >No</th>
      <th width="6.5cm" align="center">Pegawai</th>
      <th width="8.5cm" align="center">Perihal Tugas</th>
      <th width="5.5cm" align="center">Lokasi</th>
      <th width="4cm" align="center">Waktu</th>
      <th width="1.7cm" align="center">Jenis Formulir</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($rows)): ?>
      <?php $no = 1; ?>
      <?php foreach ($rows as $row): ?>
        <tr nobr="true">
          <td width="1cm" align="center"><?= $no++ ?></td>
          <td width="6.5cm"><b><?= esc($row['nama'] ?? '-') ?> </b>
          <br><?= esc($row['jabatan'] ?? '-') ?> - <?= esc($row['unit'] ?? '-') ?>
          </td>
          <td width="8.5cm"><?= esc($row['perihal'] ?? '-') ?></td>
          <td width="5.5cm"><?= esc($row['lokasi'] ?? '-') ?></td>
          <td width="4cm"><?= esc($row['rentang_tanggal'] ?? '-') ?></td>
          <td width="1.7cm" class="text-center"><?= esc($row['jenis_formulir'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td width="28cm" colspan="6" class="text-center">Tidak ada perjalanan dinas pada periode ini.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

</body>
</html>
