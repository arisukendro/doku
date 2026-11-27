<style>
body { font-family: dejavusans; font-size: 12px; }
table { width:100%; border-collapse:collapse; }
td { border:1px solid #000; padding:4px; vertical-align:middle; }
.center { text-align:center; }
.bold { font-weight:bold; }
.instansi { font-size:11px; font-weight:bold; text-align:center; }
.boks-number { font-size:41px; font-weight:bold; text-align:center; }
.sub { font-size:9px; text-align:center; }
.section { background:#f2f2f2; font-weight:bold; text-align:center; }
</style>

<table style="">
    <!-- HEADER -->
    <tr>
        <td width="18%" >
            <img src="<?= ROOTPATH . 'public/assets/images/logo.png' ?>" width="65">
        </td>
        <td width="47%" class="center"><strong>KOMISI PEMILIHAN UMUM<br>
            <?=strtoupper(app_setting('kabkota'))?>
            </strong>                        
        </td>

        <td width="35%" rowspan="3">
            <div class="boks-number"><?= esc($boks['boks']) ?></div>
            <div align="center">Nomor Boks</div>
           
        </td>
    </tr>

    <tr>
        <td align="right">Unit Pengolah</td>
        <td><?= esc($boks['unit_nama'] ?? '-') ?></td>
    </tr>

    <tr>
        <td align="right">Diarsipkan</td>
        <td ><?= formatTanggalIndonesia($boks['created_at']) ?></td>
    </tr>
</table>

<table>
    <!-- ISI BOKS -->
    <tr>
        <td colspan="3" style="background-color:#E2E2E2; font-weight:bold; text-align:center;">ISI BOKS</td>
    </tr>

    <tr class=" center"  style="background-color:#E2E2E2;">
        <td width="30%">Register</td>
        <td width="20%">Penciptaan</td>
        <td width="50%">Status Arsip</td>
    </tr>

    <?php
    $bulanMap = [
        1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
        5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
        9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
    ];
    ?>

    <?php foreach ($arsip as $a): ?>
        <?php $bulanNama = $bulanMap[(int)$a['bulan']] ?? '-'; ?>
        <tr>
            <td><?= esc($a['kode_register']) ?></td>
             <td>
                <?= esc($a['tahun']) ?>
            </td>
            <td><b><?= ucfirst($a['definitif']) ?></b>
                setelah <?= $bulanNama ?> <?= esc($a['tahun_akhir']) ?>
            </td>
           
        </tr>
    <?php endforeach ?>

    <?php if (empty($arsip)): ?>
    <tr>
        <td colspan="3" class="center"><i>Belum ada isi</i></td>
    </tr>
    <?php endif ?>

</table>
