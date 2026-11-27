<!DOCTYPE html>
<html>
<head>
<style>
body { font-size:10pt; font-family:Arial; }
table { border-collapse: collapse; }
th, td { border:1px solid #000; padding:3px; text-align:center; }
th { background:#eee; }
.nama { text-align:left; }

.libur { background:#ffcccc; }
.dinas { background:#66cc66; font-weight:bold; }
</style>

</head>
<body>

<h3 align="center">
Monitoring Pelaksanaan Perjalanan Dinas Jabatan (PDJ)
<br>
Bulan <?= bulanIndo(str_pad($bulan,2,'0',STR_PAD_LEFT)) ?> Tahun <?= $tahun ?>
</h3>

<table width="100%">
<tr>
    <th>No</th>
    <th>Nama & NIP</th>

    <?php for($i=1;$i<=$jumlahHari;$i++): 
        $tanggalFull = $tahun . '-' . str_pad($bulan,2,'0',STR_PAD_LEFT) . '-' . str_pad($i,2,'0',STR_PAD_LEFT);
        $hariKe = date('N', strtotime($tanggalFull)); // 6=Sabtu,7=Minggu
        $isWeekend = ($hariKe >= 6);
        $isLibur = in_array($i, $liburTanggal ?? []);
    ?>
        <th class="<?= ($isWeekend || $isLibur) ? 'libur' : '' ?>">
            <?= $i ?>
        </th>
    <?php endfor ?>

    <th>Keterangan</th>
</tr>

<?php $no=1; foreach ($rekap as $data): ?>
<tr>
    <td><?= $no++ ?></td>

    <td class="nama">
        <?= $data['nama'] ?><br>
        NIP. <?= $data['nip'] ?? '-' ?>
    </td>

<?php for($i=1;$i<=$jumlahHari;$i++): 
    $tanggalFull = $tahun . '-' . str_pad($bulan,2,'0',STR_PAD_LEFT) . '-' . str_pad($i,2,'0',STR_PAD_LEFT);
    $hariKe = date('N', strtotime($tanggalFull));
    $isWeekend = ($hariKe >= 6);
    $isLibur = in_array($i, $liburTanggal ?? []);

    $isi = $data['hari'][$i] ?? '';

    $class = '';
    if (!empty($isi)) {
        $class = 'dinas'; // PRIORITAS jika ada SPD/LK
    } elseif ($isWeekend || $isLibur) {
        $class = 'libur';
    }
?>
    <td class="<?= $class ?>">
        <?= $isi ?>
    </td>
<?php endfor ?>


    <td>
        SPD=<?= $data['spd'] ?>,
        LK=<?= $data['lk'] ?>
    </td>
</tr>
<?php endforeach ?>

</table>

<br>

<b>KETERANGAN:</b>  
SPD = Surat Perjalanan Dinas  
LK = Lembar Konfirmasi  
Kolom merah = Sabtu/Minggu/Hari Libur  

</body>
</html>
