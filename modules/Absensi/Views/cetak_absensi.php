<?php
// data tersedia: $pegawai, $absensiRows, $periode_from, $periode_to, $tanggal_ttd, $kota, $penandatangan (opsional)
$nama = $pegawai['nama'] ?? '-';
$nip  = $pegawai['nip'] ?? '';
$jab  = $pegawai['nama_jabatan'] ?? '-';
$unit = $pegawai['nama_unit'] ?? ($pegawai['singkatan_unit'] ?? '-');

$ttdNama = $penandatangan['nama'] ?? '';
$ttdNip = $penandatangan['nip'] ?? '';
$ttdJabatan = $penandatangan['nama_jabatan'] ?? '';
$ttdBerkas = $penandatangan['berkas_tanda_tangan'] ?? '';
$ttdPath = $ttdBerkas ? (FCPATH . 'uploads/tanda_tangan/' . $ttdBerkas) : '';
?>

<style>
  body { font-family: "times"; font-size: 10pt; }
  .judul { text-align:center; font-weight:bold; font-size:12pt; margin-bottom:6px; }
  .meta { margin-bottom:8px; }
  table { border-collapse: collapse; width:100%; font-size:10pt; }
  .table-bordered td, .table-bordered th { border:1px solid #000; padding:5px; vertical-align:top; }
  .t-center { text-align:center; }
</style>

<div class="judul">
  ABSENSI PEGAWAI<br>
  KOMISI PEMILIHAN UMUM <?= esc(strtoupper((string) app_setting('kabkota'))) ?>
</div>
<br>

<table width="100%" class="meta" cellpadding="2">
  <tr>
    <td width="15%">Nama</td><td width="3%">:</td><td  width="82%"><strong><?= esc($nama) ?></strong></td>
  </tr>
    <tr>
    <td>NIP</td><td>:</td><td><?= $nip ? '' . esc($nip) . '' : '-' ?></td>
  </tr>
  <tr>
    <td>Jabatan</td><td>:</td><td><?= esc($jab) ?></td>
  </tr>
  <tr>
    <td>Unit Kerja</td><td>:</td><td><?= esc($unit) ?></td>
  </tr>
  <tr>
    <td>Periode</td><td>:</td><td><?= formatTanggalIndonesia($periode_from) ?> s.d <?= formatTanggalIndonesia($periode_to) ?></td>
  </tr>
</table>

<table class="table-bordered" cellpadding="4">
  <thead>
    <tr>
      <th width="4%" rowspan="2" class="t-center">No</th>
      <th width="15%" rowspan="2" class="t-center">Hari, Tanggal</th>
      <th width="11%" rowspan="2" class="t-center">Shift</th>
      <th width="24%" colspan="3" class="t-center">Masuk</th>
      <th width="24%" colspan="3" class="t-center">Pulang</th>
      <th width="22%" rowspan="2" class="t-center">Keterangan</th>
    </tr>
    <tr>
      <th width="8%" class="t-center">Jam</th>
      <th width="8%" class="t-center">Terlambat</th>
      <th width="8%" class="t-center">Jarak</th>
      <th width="8%" class="t-center">Jam</th>
      <th width="8%" class="t-center">PSW</th>
      <th width="8%" class="t-center">Jarak</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($absensiRows)): ?>
      <?php foreach ($absensiRows as $i => $r): ?>
        <tr nobr="true">
          <td width="4%" class="t-center"><?= $i + 1 ?></td>
          <td width="15%"><?= hari_tanggal($r['tanggal']) ?></td>
          <td width="11%" class="t-center"><?= esc($r['nama_shift'] ?? '-') ?></td>
          <td width="8%" class="t-center"><?= esc($r['masuk_jam'] ?? '-') ?></td>
          <td width="8%" class="t-center"><?= esc($r['masuk_telat'] ?? '-') ?></td>
          <td width="8%" class="t-center"><?= esc($r['masuk_jarak'] ?? '-') ?></td>
          <td width="8%" class="t-center"><?= esc($r['pulang_jam'] ?? '-') ?></td>
          <td width="8%" class="t-center"><?= esc($r['pulang_psw'] ?? '-') ?></td>
          <td width="8%" class="t-center"><?= esc($r['pulang_jarak'] ?? '-') ?></td>
          <td width="22%"><?= esc($r['keterangan'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr nobr="true">
        <td colspan="10" class="t-center">Tidak ada data pada periode ini.</td>
      </tr>
    <?php endif; ?>
  </tbody>
</table>

<br><br>

<table width="100%">
  <tr>
    <td width="60%"></td>
    <td width="40%" style="text-align:center;">
      <?= esc($kota) ?>, <?= formatTanggalIndonesia($tanggal_ttd) ?><br><br>

      <div style="min-height:16px;"><?= esc($ttdJabatan) ?></div>
      <?php if ($ttdPath && file_exists($ttdPath)): ?>
        <img src="<?= $ttdPath ?>" style="height:60px;" alt="ttd">
      <?php else: ?>
        <div style="height:60px"></div>
      <?php endif; ?>
      <div style="margin-top:6px; font-weight:bold;"><?= esc($ttdNama) ?></div>
      <div><?= esc($ttdNip ? ('NIP. ' . $ttdNip) : '') ?></div>
    </td>
  </tr>
</table>
