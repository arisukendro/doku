<style>
body { font-family: "arial"; font-size: 11pt; }
.judul {
    text-align:center;
    font-weight:bold;
    font-size:12pt;
    margin-bottom:2px;
}
.subjudul {
    text-align:center;
    font-size:11pt;
}
.t-center { text-align:center; }
</style>

<?=kop_cetak()?>

<div class="judul">REKAPITULASI PENATAAN ARSIP</div>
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

<table width="100%" cellpadding="4" cellspacing="0" border="1">
<thead>
<tr>
    <th width="5%" class="t-center"><b>No</b></th>
    <th width="14%" class="t-center"><b>Register</b></th>
    <th width="41%" class="t-center"><b>Judul Arsip</b></th>
    <th width="20%" class="t-center"><b>Klasifikasi</b></th>
    <th width="20%" class="t-center"><b>Unit Pengolah</b></th>
</tr>
</thead>
<tbody>

<?php if (empty($arsipList)): ?>
<tr nobr="true">
    <td colspan="4" style="text-align:center;font-style:italic;">
        <h4>NIHIL</h4>
    </td>
    <td><?= esc($unitNama ?? '-') ?> </td>
</tr>
<?php else: ?>
    
    <?php foreach ($arsipList as $i => $a): ?>
    <tr nobr="true">
        <td width="5%"  class="t-center"><?= $i + 1 ?></td>
        <td width="14%"><?= esc($a['kode_register']) ?>
            <br><br><i>Nomor Boks: <?= esc($a['kode_boks'] ?? '-') ?></i>
        </td>
        <td width="41%"><?php $judul = explode('||', $a['daftar_judul'] ?? '');
            echo esc($judul[0] ?? '-');
            if (count($judul) > 1) {
                echo '<br><i>(+'.(count($judul)-1).' judul)</i>';
            }
            ?>
        </td>
        <td width="20%"><?= esc($a['klasifikasi_kode']) . ' - '. esc($a['klasifikasi_nama']) ?></td>
        <td width="20%" ><?= esc($a['unit_nama']) ?></td>
    </tr>
    <?php endforeach ?>
<?php endif ?>


</tbody>
</table>

<?php if (!empty($penandatangan)): ?>
<br><br><br>
<table width="100%">
<tr>
    <td width="65%"></td>
    <td width="35%">
        <?= esc($kota) ?>, <?= formatTanggalIndonesia($tanggalCetak) ?><br>
        <?php if (!empty($penandatangan['nama_jabatan'])): ?>
            <strong><?= esc($penandatangan['nama_jabatan']) ?></strong><br>
        <?php endif; ?>
        <br><br><br>
        <strong><?= esc($penandatangan['nama']) ?></strong>
    </td>
</tr>
</table>
<?php endif; ?>
