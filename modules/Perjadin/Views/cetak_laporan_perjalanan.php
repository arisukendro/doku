<?php
helper(['tanggal']);
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial, sans-serif;
    font-size: 12pt;
    line-height: 1.6;
}

</style>
</head>

<body>
<table width="100%">
<tr>
    <td colspan="5" width="100%" align="center"><b>LAPORAN PERJALANAN DINAS <br><?= strtoupper($surat['keperluan']) ?></b> <br></td>
</tr>

<tr>
    <td width="4%"><b>A.</b></td>
    <td width="96%" colspan="5"><b>Dasar Pelaksanaan</b></td>
</tr>

<tr>
    <td width="4%">&nbsp;</td>
    <td width="3%">a.</td>
    <td width="93%" colspan="4">Surat Tugas</td>
</tr>

<tr>
    <td width="7%" colspan="2">&nbsp;</td>
    <td width="3%">-</td>
    <td width="10%">Nomor</td>
    <td width="2%">:</td>
    <td width="78%"><?= $surat['nomor'] ?? '' ?></td>
</tr>

<tr>
    <td colspan="2">&nbsp;</td>
    <td width="3%">-</td>
    <td width="10%">Tanggal</td>
    <td width="2%">:</td>
    <td><?= formatTanggalIndonesia($surat['tanggal_ditandatangani'] ?? '') ?></td>
</tr>

<tr>
    <td>&nbsp;</td>
    <td width="3%">b.</td>
    <td colspan="4"><?=esc($surat['dasar']) ?></td>
</tr>


<tr>
    <td width="4%"><b>B.</b></td>
    <td colspan="6"><b>Maksud dan Tujuan</b></td>
</tr>
<tr>
    <td>&nbsp;</td>
    <td colspan="5"><?=esc($surat['keperluan']) ?></td>
</tr>

<tr>
    <td width="4%"><b>C.</b></td>
    <td colspan="5"><b>Tempat dan Waktu Pelaksanaan</b></td>
</tr>
<tr>
    <td>&nbsp;</td>
    <td width="3%">a.</td>
    <td colspan="4">Tempat</td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>
    <td colspan="4">
    <?php
    $lokasiList = [];
    foreach ($surat['lokasi'] as $lok) {
        $lokasiList[] = $lok['nama_lokasi'] .
            (!empty($lok['kota_lokasi']) ? ' (' . $lok['kota_lokasi'] . ')' : '');
    }

    if (count($lokasiList) > 1) {
        foreach ($lokasiList as $item) {
            echo '- ' . $item . '<br>';
        }
    } else {
        echo $lokasiList[0] ?? '-';
    }
    ?>
    </td>
</tr>

<tr>
    <td>&nbsp;</td>
    <td width="3%">b.</td>
    <td colspan="4">Waktu</td>
</tr>

<tr>
    <td colspan="2">&nbsp;</td>
    <td >-</td>
    <td>Tanggal</td>
    <td>:</td>
    <td><?= formatTanggalIndonesia($surat['tanggal_berangkat']) ?>
        s.d.
        <?= formatTanggalIndonesia($surat['tanggal_pulang']) ?>
    </td>
</tr>
<tr>
    <td colspan="2">&nbsp;</td>
    <td >-</td>
    <td>Lama</td>
    <td>:</td>
    <td><?=$surat['lama'] . ' ('.terbilang($surat['lama']).')'?> hari </td>
</tr>

<tr>
    <td width="4%"><b>D.</b></td>
    <td colspan="5"><b>Pelaksana</b></td>
</tr>

<tr>
    <td >&nbsp;</td>
    <td colspan="5">
        <?php if (!empty($surat['pegawai'])): ?>
            <?php $no = 1; ?>
            <?php foreach ($surat['pegawai'] as $p): ?>
                <?= $no++ ?>.
                <table width="100%">
                    <tr>
                        <td width="13%">Nama</td>
                        <td width="4%">:</td>
                        <td width="83%"><?= $p['nama'] ?></td>
                    </tr>
                    <tr>
                        <td >NIP</td>
                        <td>:</td>
                        <td ><?= $p['nip'] ?? '-' ?></td>
                    </tr>
                    <tr>
                        <td >Jabatan</td>
                        <td>:</td>
                        <td><?php
                            if (!empty($p['nama_jabatan_fungsional'])) {
                                echo $p['nama_jabatan'] . ' (' . $p['nama_jabatan_fungsional'] . ')';
                            } elseif (!empty($p['nama_jabatan'])) {
                                echo $p['nama_jabatan'] . ' (' . ($p['nama_unit'] ?? '-') . ')';
                            } else {
                                echo '-';
                            }
                            ?></td>
                    </tr>
                </table>
                <br>
            <?php endforeach ?>
        <?php endif ?>

    </td>
</tr>  

<tr>
    <td width="4%"><b>E.</b></td>
    <td colspan="5"><b>Hasil Pelaksanaan</b></td>
</tr>
     
<tr>
    <td >&nbsp;</td>
    <td colspan="5"><?= nl2br($laporan['isi_laporan'] ?? '') ?></td>
</tr>

<tr>
    <td width="4%"><b>F.</b></td>
    <td colspan="5"><b>Dokumentasi</b></td>
</tr>
<tr>
    <td>&nbsp;</td>
    <td colspan="5">Foto pelaksanaan kegiatan sebagaimana terlampir</td>
</tr>
</table>

<br><br>
<!-- BAGIAN TANDA TANGAN  -->

<!-- WRAPPER AGAR TIDAK TERPOTONG -->
<div style="page-break-inside: avoid;">
<table width="100%">
    <tr>
        <td width="100%" colspan="3"><?= app_setting('nama_kota') ?>, <?= $tanggalCetak ?> </td>
    </tr>
    <tr>
        <td width="100%" colspan="3">Tim Yang Melaksanakan Perjalanan Dinas: <br>
        </td>
    </tr>

    <?php if (!empty($surat['pegawai'])): ?>
        <?php $no = 1; ?>
        <?php foreach ($surat['pegawai'] as $p): ?>
        <tr>
            <td width="5%"><?= $no++ ?>.</td>
            <td width="40%"><?= $p['nama'] ?> <br></td>
            <td width="55%" >....................................................... </td>
        </tr>
        <?php endforeach ?>
    <?php endif ?>

</table>


<!-- BAGIAN DOKUMENTASI  -->
<?php if (!empty($dokumentasi)): ?>

<div style="page-break-before: always;"></div>

<table width="100%">
    <tr>
        <td width="100%" colspan="3"><b>Dokumentasi Perjalanan Dinas</b></td>
    </tr>
    <tr>
        <td width="13%">- Perihal</td>
        <td width="2%">:</td>
        <td width="85%"><?= $surat['keperluan'] ?>
        </td>
    </tr>
    <tr>
        <td>- Nomor ST</td>
        <td>:</td>
        <td><?= $surat['nomor'] ?></td>
    </tr>
</table>

<table width="100%" cellpadding="0" cellspacing="0" style="table-layout:fixed;">
<?php

$chunks = array_chunk($dokumentasi, 2);

foreach ($chunks as $row):

    echo '<tr>';

    foreach ($row as $doc):

        $imgPath = FCPATH . 'uploads/perjadin/' . $doc['nama_file'];

        echo '
        <td width="50%" align="center" valign="top" style="padding:4px 6px 4px 6px;">
        ';

        if (file_exists($imgPath)) {
            echo '
            <div style="
                width:220px;
                height:180px;
                overflow:hidden;
                margin:auto;
            ">
                <img src="' . $imgPath . '" 
                     style="
                        width:220px;
                        height:180px;
                        object-fit:cover;
                     ">
            </div>
            ';
        }

        echo '</td>';

    endforeach;

    if (count($row) == 1) {
        echo '<td width="50%" style="padding:4px 6px 4px 6px;"></td>';
    }

    echo '</tr>';

endforeach;
?>
</table>


<?php endif; ?>


</body>
</html>
