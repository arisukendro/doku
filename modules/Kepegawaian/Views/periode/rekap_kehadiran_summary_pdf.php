<?php
/**
 * DATA TERSEDIA:
 * $pegawai
 * $absensiRows
 * $periode_from
 * $periode_to
 * $tanggal_ttd
 * $kota
 */

$nama = $pegawai['nama'] ?? '-';
$nip  = $pegawai['nip'] ?? '';
$jab  = $pegawai['nama_jabatan'] ?? '-';
$unit = $pegawai['nama_unit'] ?? ($pegawai['singkatan_unit'] ?? '-');
?>

<style>
  body {
    font-family: "times";
    font-size: 11pt;
  }

  .judul {
    text-align: center;
    font-weight: bold;
    font-size: 13pt;
    margin-bottom: 6px;
  }

  .meta {
    margin-bottom: 8px;
  }

  table {
    border-collapse: collapse;
    width: 100%;
    font-size: 11pt;
  }

  .table-bordered th,
  .table-bordered td {
    border: 1px solid #000;
    padding: 6px;
    vertical-align: top;
  }

  .t-center {
    text-align: center;
  }
</style>

<div class="judul">ABSENSI PEGAWAI</div>

<table width="100%" class="meta" cellpadding="2">
  <tr>
    <td width="15%"><strong>Nama</strong></td>
    <td width="3%">:</td>
    <td width="82%"><strong><?= esc($nama) ?></strong></td>
  </tr>
    <tr>
    <td>NIP</td>
    <td>:</td>
    <td><?= esc($nip) ?></td>
  </tr>
  <tr>
    <td>Jabatan</td>
    <td>:</td>
    <td><?= esc($jab) ?></td>
  </tr>
  <tr>
    <td>Unit Kerja</td>
    <td>:</td>
    <td><?= esc($unit) ?></td>
  </tr>
  <tr>
    <td><strong>Periode</strong></td>
    <td>:</td>
    <td><strong>
      <?= formatTanggalIndonesia($periode['tanggal_mulai']) ?>
      s.d
      <?= formatTanggalIndonesia($periode['tanggal_selesai']) ?>
    </strong>
    </td>
  </tr>
</table>

<table class="table-bordered" cellpadding="4">
  <thead>
    <tr>
      <th width="5%"  class="t-center">No</th>
      <th width="20%" class="t-center">Hari, Tanggal</th>
      <th width="12%" class="t-center">Tipe</th>
      <th width="12%" class="t-center">Jam</th>
      <th width="12%" class="t-center">Shift</th>
      <th width="12%" class="t-center">Terlambat (menit)</th>
      <th width="12%" class="t-center">Pulang Awal (menit)</th>
      <th width="13%" class="t-center">Jarak (m)</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($absensiRows)): ?>
      <?php foreach ($absensiRows as $i => $r): ?>
        <tr>
          <td class="t-center"><?= $i + 1 ?></td>
          <td><?= hari_tanggal($r['tanggal']) ?></td>
          <td class="t-center"><?= esc($r['tipe']) ?></td>
          <td class="t-center"><?= esc($r['jam']) ?></td>
          <td class="t-center"><?= esc($r['nama_shift'] ?? '-') ?></td>
          <td class="t-center">
            <?= esc($r['menit_telat'] !== null ? $r['menit_telat'] : '-') ?>
          </td>
          <td class="t-center">
            <?= esc($r['menit_pulang_cepat'] !== null ? $r['menit_pulang_cepat'] : '-') ?>
          </td>
          <td class="t-center">
            <?= esc($r['jarak'] !== null ? $r['jarak'] : '-') ?>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="8" class="t-center">
          Tidak ada data absensi pada periode ini.
        </td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<br><br>

<table width="100%">
  <tr>
    <td width="60%"></td>
    <td width="40%" style="text-align:center;">
      <?= esc(app_setting('nama_kota')) ?>, <?= formatTanggalIndonesia($tanggalCetak) ?>
      <br><br>
        - ttd -
      <div style="margin-top:6px; font-weight:bold;">
        <?= esc($nama) ?>
      </div>
    </td>
  </tr>
</table>
