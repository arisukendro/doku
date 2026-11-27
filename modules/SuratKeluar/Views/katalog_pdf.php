<style>
body { font-family: "times"; font-size: 11pt; }
.judul {
    text-align:center;
    font-weight:bold;
    font-size:14pt;
    margin-bottom:2px;
}
.subjudul {
    text-align:center;
    font-size:11pt;
}
.t-center { text-align:center; }
</style>

<?= kop_cetak() ?>

<div class="judul">KATALOG SURAT KELUAR </div>

<br>

<table width="100%" cellpadding="2">
    <tr>
        <td width="100%" style="font-weight:bold">Periode: 
            <?= formatTanggalIndonesia($tanggalAwal) ?>
            s.d
            <?= formatTanggalIndonesia($tanggalAkhir) ?>
        </td>
    </tr>
</table>

<br>

<table width="100%" cellpadding="4" cellspacing="0" border="1"
       style="border-collapse:collapse; font-size:10pt;">
<thead>
    <tr>
        <td width="5%"  bgcolor="#444444" style="color:#ffffff;text-align:center;font-weight:bold;">Reg</td>
        <td width="14%" bgcolor="#444444" style="color:#ffffff;text-align:center;font-weight:bold;">Nomor Surat</td>
        <td width="9%" bgcolor="#444444" style="color:#ffffff;text-align:center;font-weight:bold;">Sifat</td>
        <td width="10%" bgcolor="#444444" style="color:#ffffff;text-align:center;font-weight:bold;">Tanggal</td>
        <td width="27%" bgcolor="#444444" style="color:#ffffff;text-align:center;font-weight:bold;">Tujuan</td>
        <td width="35%" bgcolor="#444444" style="color:#ffffff;text-align:center;font-weight:bold;">Perihal</td>
    </tr>
</thead>

<tbody>
<?php if (!empty($suratList)): ?>
    <?php foreach ($suratList as $i => $s): ?>
        <tr>
            <td width="5%" align="center"><?=esc($s['no_register']) ?></td>
            <td width="14%" ><?= esc($s['nomor_surat']) ?></td>
            <td width="9%" align="center"><?= esc($s['sifat_surat'] ?? 'Biasa') ?></td>
            <td width="10%" ><?= esc($s['tanggal_surat']) ?></td>
            <td width="27%" ><?= esc($s['tujuan']) ?></td>
            <td width="35%" ><?= esc($s['perihal']) ?></td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="6" align="center"><b>NIHIL</b></td>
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
          <?= esc($penandatangan['jabatan_penandatangan'] ?? '') ?><?= !empty($penandatangan['jabatan_penandatangan']) ? ',' : '' ?><br><br>
        <?php endif; ?>

        <?php if (!empty($ttdImagePath) && is_file($ttdImagePath)): ?>
          <img src="<?= $ttdImagePath ?>" height="60">
        <?php else: ?>
          <br><br><br>
        <?php endif; ?>

        <?php if (!empty($penandatangan)): ?>
          <br>
          <b><?= esc($penandatangan['nama'] ?? '-') ?></b><br>
        <?php endif; ?>
    </td>

</tr>
</table>
