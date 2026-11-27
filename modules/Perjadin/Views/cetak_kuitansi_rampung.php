<?php
helper(['tanggal', 'Modules\Core\Helpers\text']);

// hitung total
$jml_terima = (int)$uang_harian
            + (int)$uang_tiket
            + (int)$uang_transport
            + (int)$uang_penginapan
            + (int)$uang_lain;

$sisa = $jml_terima - (int)$uang_muka;
?>



<!DOCTYPE html>
<html>
<head>

    <style>
    body {
        font-family:  Arial, Helvetica, sans-serif;
        font-size: 12pt;
    }

    table {
        border-collapse: collapse;
    }

    /* =========================
        TABEL TANPA BORDER TOTAL
    ========================== */
    .table-border-0 {
        border: 0 !important;
    }

    .table-border-0 th,
    .table-border-0 td {
        border: 0 !important;
        padding: 3px;
    }

    /* =========================
        TABEL TANPA BORDER (default clean)
    ========================== */
    .table-no-border th,
    .table-no-border td {
        border: 0;
        padding: 3px;
    }

    /* =========================
        TABEL UTAMA (RINCIAN)
    ========================== */
    .table-main {
        width: 100%;
        border-collapse: collapse;
    }

    .table-main th {
        border: 0.4px solid #000;
        padding: 9px;
        font-weight: normal;          /* tidak bold */
        background-color: #e6e6e6;    /* abu-abu muda */
        text-align: center;
    }


    .table-main td {
        border: 0.3px solid #000;
        padding: 4px;
    }

    /* =========================
        BOX NOMINAL
    ========================== */
    .nominal-box {
        border: 0.6px dashed #000;
        text-align: center;
        font-size: 14pt;
        padding: 10px;
        width: 250px;
    }

    </style>
</head>

<body>

<!-- HEADER -->
<?=kop_cetak()?>

<!-- JUDUL -->
<table width="100%">
    <tr>
        <td colspan="3" align="center" style="font-size:12pt;font-weight:bold;padding:12px 0;">
        RINCIAN BIAYA PERJALANAN DINAS <br>
        </td>
    </tr>
    <tr>
        <td width="17%">Nomor SPD</td>
        <td width="3%">:</td>
        <td width="80%"><?= $nomor_spd ?></td>
    </tr>
    <tr>
        <td>Tanggal SPD</td>
        <td>:</td>
        <td><?= formatTanggalIndonesia($tanggal_spd) ?></td>
    </tr>
    <tr>
        <td>Perihal</td>
        <td>:</td>
        <td><?= $perihal_st ?></td>
    </tr>
</table>

<br> <br>

<!-- TABEL RINCIAN -->
<table class="table-main" width="98%">
<tr>
<th width="5%">No</th>
<th width="35%">Uraian</th>
<th width="25%">Jumlah</th>
<th width="35%">Keterangan</th>
</tr>

<tr>
<td align="center">1</td>
<td>Uang Harian</td>
<td align="right">Rp <?= number_format($uang_harian,0,',','.') ?></td>
<td><?= $ket_uang_harian ?></td>
</tr>

<tr>
<td align="center">2</td>
<td>Tiket</td>
<td align="right">Rp <?= number_format($uang_tiket,0,',','.') ?></td>
<td><?= $ket_uang_tiket ?></td>
</tr>

<tr>
<td align="center">3</td>
<td>Transport / BBM</td>
<td align="right">Rp <?= number_format($uang_transport,0,',','.') ?></td>
<td><?= $ket_uang_transport ?></td>
</tr>

<tr>
<td align="center">4</td>
<td>Penginapan</td>
<td align="right">Rp <?= number_format($uang_penginapan,0,',','.') ?></td>
<td><?= $ket_uang_penginapan ?></td>
</tr>

<tr>
<td align="center">5</td>
<td>Komponen Lain</td>
<td align="right">Rp <?= number_format($uang_lain,0,',','.') ?></td>
<td><?= $ket_uang_lain ?></td>
</tr>

<tr>
<td colspan="2" align="right"><b>Jumlah</b></td>
<td align="right"><b>Rp <?= number_format($jml_terima,0,',','.') ?></b></td>
<td></td>
</tr>

<tr>
<td colspan="2" align="right">Terbilang</td>
<td colspan="2"><i><?= ucwords(terbilang($jml_terima).' rupiah') ?></i></td>
</tr>
</table>

<br> <br>

<!-- TANDA TANGAN -->
<table width="100%">
<tr>
<td width="50%"></td>
<td><?= $ibukota ?>, <?= $tanggal_kuitansi ?></td>
</tr>
<tr>
<td>
Telah dibayar sejumlah:<br>
Rp <?= number_format($jml_terima,0,',','.') ?><br>
Bendahara Pengeluaran,<br><br><br><br>
<?= $bendahara ?><br>
NIP <?= $nip_bendahara ?>
</td>

<td>
Telah menerima uang sebesar:<br>
Rp <?= number_format($jml_terima,0,',','.') ?><br>
Yang menerima,<br><br><br><br>
<?= $nama_pelaksana_spd ?><br>
NIP <?= $nip_pelaksana_spd ?>
</td>
</tr>
</table>

<hr> 

<!-- PERHITUNGAN RAMPUNG -->
<table width="100%" >
<tr>
<th colspan="2" align="center"><br><br><b>PERHITUNGAN SPPD RAMPUNG</b> <br></th>
</tr>
<tr>
<td width="40%">Ditetapkan Sejumlah</td>
<td width="60%">: Rp <?= number_format($jml_terima,0,',','.') ?></td>
</tr>
<tr>
<td>Yang telah dibayar semula</td>
<td>: Rp <?= number_format($uang_muka,0,',','.') ?></td>
</tr>
<tr>
<td>Sisa kurang / lebih</td>
<td>: Rp <?= number_format($sisa,0,',','.') ?></td>
</tr>
<tr>
<td></td>
<td align="center"><br><br>
Pejabat Pembuat Komitmen,<br><br><br><br><br>
<?= $ppkom ?><br>
NIP <?= $nip_ppkom ?>
</td>
</tr>
</table>

</body>
</html>
