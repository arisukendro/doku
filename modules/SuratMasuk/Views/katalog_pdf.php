<style>
body { font-family: "times"; font-size: 11pt; }
.judul { text-align:center; font-weight:bold; font-size:14pt; }
.subjudul { text-align:center; font-size:11pt; }
</style>

<?= kop_cetak() ?>

<div class="judul">KATALOG SURAT MASUK</div>
<br>

<table width="100%" style="padding-bottom:5px">
  <tr>
    <td><b>Periode:
      <?= formatTanggalIndonesia($tanggalAwal) ?>
      s.d
      <?= formatTanggalIndonesia($tanggalAkhir) ?> </b>
    </td>
  </tr>
</table>

<br>

<table width="100%" border="1" cellpadding="4"
       style="border-collapse:collapse;font-size:10pt;">
<thead>
<tr bgcolor="#444444" style="color:#fff;font-weight:bold;text-align:center;">
 
  <td width="5%">Reg</td>
  <td width="20%">Pengirim</td>
  <td width="40%">Perihal</td>
  <td width="15%">Nomor Surat</td>
  <td width="10%">Tgl Surat</td>
  <td width="10%">Diterima</td>
</tr>
</thead>

<tbody>
<?php if ($suratList): foreach ($suratList as $i => $s): ?>
<tr>
  <td width="5%"><?= esc($s['no_agenda']) ?></td>
  <td width="20%"><?= esc($s['pengirim']) ?></td>
  <td width="40%"><?= esc($s['perihal']) ?></td>
  <td width="15%"><?= esc($s['nomor_surat']) ?></td>
  <td width="10%"align="center"><?= formatTanggalIndonesia($s['tanggal_surat']) ?></td>
  <td width="10%"align="center"><?= formatTanggalIndonesia($s['tanggal_diterima']) ?></td>
</tr>
<?php endforeach; else: ?>
<tr>
  <td colspan="6" align="center"><b>NIHIL</b></td>
</tr>
<?php endif ?>
</tbody>
</table>

<br><br>

<table width="100%">
<tr>
  <td width="55%"></td>
  <td width="45%" align="center">
    <?= esc($kota) ?>, <?= formatTanggalIndonesia($tanggalCetak) ?><br>
    <?php if (!empty($penandatangan)): ?>
      <?= esc($penandatangan['jabatan_penandatangan'] ?? '') ?><br><br>
    <?php endif ?>

    <?php if (!empty($ttdImagePath) && is_file($ttdImagePath)): ?>
      <img src="<?= $ttdImagePath ?>" height="60"><br>
    <?php else: ?>
      <br><br><br>
    <?php endif; ?>

    <?php if (!empty($penandatangan)): ?>
      <b><?= esc($penandatangan['nama'] ?? '-') ?></b>
    <?php endif; ?>
  </td>
</tr>
</table>
