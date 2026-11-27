<?php helper('cetak'); ?>
<!DOCTYPE html>
<html>
<head>
<style>
body { font-size:9pt; font-family:Arial; }
.monitoring-table { border-collapse: collapse; width:100%; }
.monitoring-table th,
.monitoring-table td { border:1px solid #000; padding:2px; text-align:center; }

/* HEADER GELAP */
.monitoring-table th { 
    background-color:#333333; 
    color:#ffffff; 
    font-weight:bold;
}

.nama { text-align:left; }
.ket-left { text-align:left; }

</style>
</head>
<body>

<?= function_exists('kop_cetak') ? kop_cetak() : '' ?>

<br>
<table width="100%">
    <tr>
        <td colspan="3" align="center"><b>MONITORING PELAKSANAAN PERJALANAN DINAS</b></td>
    </tr>
    
    <tr>
        <td width="3cm">Periode</td>
        <td width="0.5cm">:</td>
        <td><?= bulanIndo(str_pad($bulan,2,'0',STR_PAD_LEFT)) ?> Tahun <?= $tahun ?></td>
    </tr>
        <tr>
        <td>Sumber Dana</td>
        <td>:</td>
        <td><?= strtoupper(esc($sumberDana ?? 'apbn')) ?></td>
    </tr>
</table>
<br>
<br>

<table class="monitoring-table">
<thead>
<tr>
    <th width="0.8cm" height="0.8cm" valign="middle">No</th>
    <th width="5.2cm" valign="middle">Nama</th>

    <?php for($i=1;$i<=$jumlahHari;$i++): ?>
        <th width="0.65cm" valign="middle"><?= $i ?></th>
    <?php endfor ?>

    <th width="2cm" valign="middle">Ket.</th>
</tr>
</thead>

<tbody>

<?php 
$no=1; 
$rowIndex = 0;

foreach ($rekap as $data): 

    // ===== WARNA SELANG SELING =====
    $rowBg = ($rowIndex % 2 == 0) ? '#ffffff' : '#bcbcbc';
?>

<tr nobr="true" style="background-color:<?= $rowBg ?>;">
    <td width="0.8cm"><?= $no++ ?></td>

    <td class="nama" width="5.2cm" align="left"><b><?= $data['nama'] ?></b>
        <br><?= esc($data['jabatan'] ?? '-') ?> - <?= esc($data['unit'] ?? '-') ?>
    </td>

    <?php for($i=1;$i<=$jumlahHari;$i++): 

        $tanggalFull = $tahun . '-' . str_pad($bulan,2,'0',STR_PAD_LEFT) . '-' . str_pad($i,2,'0',STR_PAD_LEFT);
        $hariKe = date('N', strtotime($tanggalFull));
        $isWeekend = ($hariKe >= 6);
        $isLibur = in_array($i, $liburTanggal ?? []);

        $isi = $data['hari'][$i] ?? '';

        // ===== PRIORITAS WARNA =====
        $cellStyle = '';

        if (!empty($isi)) {
            $cellStyle = 'background-color:#4CAF50; color:#ffffff; font-weight:bold;';
        } elseif ($isWeekend || $isLibur) {
            $cellStyle = 'background-color:#fc0f0f;';
        } else {
            $cellStyle = 'background-color:'.$rowBg.';';
        }

    ?>
        <td width="0.65cm" style="<?= $cellStyle ?>">
            <?= $isi ?>
        </td>
    <?php endfor ?>

    <td width="2cm" class="ket-left" align="left">
        SPD=<?= $data['spd'] ?><br>
        LK=<?= $data['lk'] ?>
    </td>
</tr>

<?php 
$rowIndex++;
endforeach; 
?>

</tbody>
</table>

<br>

<b>Keterangan:</b><br>
SPD = Surat Perjalanan Dinas<br>
LK = Lembar Konfirmasi<br>
Merah = Sabtu/Ahad/Hari Libur<br>
Hijau = Hari Dinas

</body>
</html>
