<style>
body { font-family: "times"; font-size: 11pt; }
.judul { text-align:center; font-weight:bold; font-size:14pt; }
</style>

<?= kop_cetak() ?>

<div class="judul">KATALOG PRODUK HUKUM</div>
<br>

<table width="100%" style="padding-bottom:5px">
  <tr>
    <td>
      <b>
        Kategori: <?= strtoupper(esc($kategoriNama)) ?> | Tahun: <?= esc($tahun) ?>
      </b>
    </td>
  </tr>
</table>

<br>

<table width="100%" border="1" cellpadding="4" style="border-collapse:collapse;font-size:10pt;">
  <thead>
    <tr bgcolor="#444444" style="color:#ffffff;font-weight:bold;text-align:center;">
      <td width="5%">No</td>
      <td width="15%">Tanggal</td>
      <td width="20%">Nomor</td>
      <td width="60%">Judul Produk Hukum</td>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($produkList)): ?>
      <?php foreach ($produkList as $i => $row): ?>
        <tr>
          <td width="5%" align="center"><?= $i + 1 ?></td>
          <td width="15%" align="center"><?= formatTanggalIndonesia($row['tanggal'] ?? '') ?></td>
          <td width="20%"><?= esc($row['nomor'] ?? '-') ?></td>
          <td width="60%"><?= esc($row['judul'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="4" align="center"><b>NIHIL</b></td>
      </tr>
    <?php endif; ?>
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
      <?php endif; ?>

      <?php if (!empty($ttdImagePath) && is_file($ttdImagePath)): ?>
        <img src="<?= $ttdImagePath ?>" height="60"><br>
      <?php else: ?>
        <br><br><br>
      <?php endif; ?>

      <?php if (!empty($penandatangan)): ?>
        <b><?= esc($penandatangan['nama'] ?? '-') ?></b><br>
      <?php endif; ?>
    </td>
  </tr>
</table>
