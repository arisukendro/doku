<?php
$tahunN = (int) ($tahunSekarang ?? date('Y'));
$tahunN1 = $tahunN - 1;
$tahunN2 = $tahunN - 2;
$downloadedAt = $downloadedAt ?? date('d-m-Y H:i:s');
?>
<style>
  body { font-family: helvetica, sans-serif; font-size: 10pt; color: #000000; }
  .title { text-align: center; font-weight: bold; font-size: 12pt; margin-top: 3px; margin-bottom: 1px; color: #000000; }
  .subtitle { text-align: center; font-size: 11pt; font-weight: bold; margin-top: 0; margin-bottom: 4px; color: #000000; }
  .download-info { text-align: left; font-size: 9pt; margin-bottom: 5px; color: #000000; }
  table.sisa-tbl { width: 100%; border-collapse: collapse; }
  table.sisa-tbl th,
  table.sisa-tbl td {
    border: 0.4px solid #888888;
    padding: 3px 4px;
    font-size: 10pt;
    vertical-align: middle;
    color: #000000;
  }
  table.sisa-tbl thead th {
    background-color: #d9d9d9;
    color: #000000;
    font-weight: bold;
    text-align: center;
  }
  td.num { text-align: center; }
  td.name { text-align: left; vertical-align: top; }
  .jab-sub { font-size: 8pt; color: #000000; }
</style>

<?= kop_cetak(); ?>

<div class="title">REKAP SISA CUTI PEGAWAI (SEKRETARIAT PNS/PPPK)</div>
<div class="subtitle">TAHUN <?= $tahunN ?>, <?= $tahunN1 ?>, <?= $tahunN2 ?></div>
<div class="download-info">Data diunduh: <?= esc($downloadedAt) ?></div>

<table class="sisa-tbl" cellpadding="3" cellspacing="0">
  <thead>
    <tr bgcolor="#d9d9d9">
      <th rowspan="2" width="4%">No</th>
      <th rowspan="2" width="33%">Nama Pegawai</th>
      <th colspan="3" width="21%"><?= $tahunN ?></th>
      <th colspan="3" width="21%"><?= $tahunN1 ?></th>
      <th colspan="3" width="21%"><?= $tahunN2 ?></th>
    </tr>
    <tr bgcolor="#d9d9d9">
      <th width="7%">Hak</th><th width="7%">Pakai</th><th width="7%">Sisa</th>
      <th width="7%">Hak</th><th width="7%">Pakai</th><th width="7%">Sisa</th>
      <th width="7%">Hak</th><th width="7%">Pakai</th><th width="7%">Sisa</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($rows)): ?>
      <tr>
        <td colspan="11" class="num">Tidak ada data</td>
      </tr>
    <?php else: ?>
      <?php foreach ($rows as $i => $row): ?>
        <tr nobr="true">
          <td class="num" width="4%"><?= $i + 1 ?></td>
          <td class="name" width="33%">
            <strong><?= esc($row['nama'] ?? '-') ?></strong>
            <?php $jabLabel = trim((string) ($row['jabatan_label'] ?? ($row['nama_jabatan'] ?? ''))); ?>
            <?php if ($jabLabel !== '' && $jabLabel !== '-'): ?>
              <br><span class="jab-sub"><?= esc($jabLabel) ?></span>
            <?php endif; ?>
          </td>
          <td class="num" width="7%"><?= (int) ($row['hak_cuti_N'] ?? 0) ?></td>
          <td class="num" width="7%"><?= (int) ($row['terpakai_N'] ?? 0) ?></td>
          <td class="num" width="7%"><strong><?= (int) ($row['sisa_N'] ?? 0) ?></strong></td>
          <td class="num" width="7%"><?= (int) ($row['hak_cuti_N1'] ?? 0) ?></td>
          <td class="num" width="7%"><?= (int) ($row['terpakai_N1'] ?? 0) ?></td>
          <td class="num" width="7%"><strong><?= (int) ($row['sisa_N1'] ?? 0) ?></strong></td>
          <td class="num" width="7%"><?= (int) ($row['hak_cuti_N2'] ?? 0) ?></td>
          <td class="num" width="7%"><?= (int) ($row['terpakai_N2'] ?? 0) ?></td>
          <td class="num" width="7%"><strong><?= (int) ($row['sisa_N2'] ?? 0) ?></strong></td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>
