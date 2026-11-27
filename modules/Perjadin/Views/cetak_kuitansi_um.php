<?php
helper(['text']);

?>

<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: Arial, Helvetica, sans-serif; font-size:12pt; }
table { border-collapse: collapse; }
.nominal-box {
    border:1.5px dashed #333;
    text-align:center;
    font-size:16pt;
    padding:12px;
    width:250px;
}
</style>
</head>
<body>

<?= kop_cetak() ?>

<br>

<div style="text-align:center; font-size:16pt; font-weight:bold;">
    KUITANSI
</div>

<br>

<table width="100%">
<tr>
    <td width="30%">Telah diterima dari</td>
    <td width="3%">:</td>
    <td width="2%">&nbsp;</td>
    <td width="64%">Bendahara Pengeluaran/Pembantu <br>Komisi Pemilihan Umum <?= $kabkota ?> </td>
</tr>

<tr>
<td>Uang sebesar</td>
<td>:</td>
<td>&nbsp;</td>

<td>
<?= ucwords(terbilang($uang_muka)) ?> Rupiah
</td>
</tr>

<tr>
    <td valign="top">Guna keperluan membayar</td>
    <td valign="top">:</td>
    <td width="0.1%">&nbsp;</td>

    <td valign="top" >
        <table  width="100%">
            <tr>
                <td width="100%" colspan="3">Uang muka perjalanan dinas:</td>
            </tr>
            <tr>
                <td width="25%">Nomor SPD</td>
                <td width="3%">:</td>
                <td width="72%"><?= $nomor_spd ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td><?= formatTanggalIndonesia($tanggal_spd) ?></td>
            </tr>
            <tr>
                <td>Perihal</td>
                <td>:</td>
                <td><?= $perihal_st ?></td>
            </tr>
        </table>
    </td>
</tr>
</table>

<br><br>

<table width="100%">
<tr>
<td width="40%" valign="top">

<div class="nominal-box">
Rp <?= number_format($uang_muka,2,',','.') ?>
</div>

</td>

<td width="60%" align="center" valign="top">
<?= $ibukota ?>, <?= $tanggal_kuitansi ?><br><br>
Penerima,<br><br><br><br><br>
<?= $nama_pelaksana_spd ?><br>
NIP <?= $nip_pelaksana_spd ?>
</td>
</tr>
</table>

</body>
</html>
