<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-size: 9px;
            background: #eaf5e0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }


        td, th {
            border: 1px solid #333;
            vertical-align: top;
        }
        .no-border td {
            border: none;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .u { text-decoration: underline; }
    </style>
</head>
<body>

<table style="padding:2px 3px">
    <tr class="center bold">
        <td>REGISTER</td>
        <td>KLASIFIKASI</td>
        <td>PENCIPTAAN ARSIP</td>
        <td rowspan="2" class="fw-bold text-center align-middle " style="font-size:12px">
            <?= strtoupper($arsip['definitif']) ?>
        </td>
    </tr>
    <tr class="center">
        <td><?= esc($arsip['kode_register']) ?></td>
        <td><?= esc($arsip['klasifikasi_kode']) ?></td>
        <td><?php
            $bulanMap = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            if (!empty($arsip['bulan'])) {
                echo esc($bulanMap[(int) $arsip['bulan']]) . '  ' . esc($arsip['tahun']);
            } else {
                echo '- ' . esc($arsip['tahun']);
            }
            ?>
        </td>
    </tr>
</table>

<table style="padding:2px 3px">

    <tr>
        <td><b>ISI BERKAS:</b> 
         <?php if (!empty($arsip['judul_list'])): ?>
                <?php foreach ($arsip['judul_list'] as $i => $judul): ?>
                    <br><?= ($i + 1) ?>. <?= esc($judul) ?>
                <?php endforeach ?>
            <?php else: ?>
                -
            <?php endif ?>
        </td>
    </tr>

    <tr>
        <td class="bold no-border" width="22%">UNIT PENGOLAH</td>
        <td><?= esc($arsip['unit_nama']) ?></td>
    </tr>

</table>

<table style="padding:2px 3px">
    <tr class="center bold">
        <td width="22%">KETERANGAN</td>
        <td width="36%">RETENSI</td>
        <td width="42%">KOREKTOR</td>
    </tr>
    <tr>
        <td>
            <?php foreach (['Asli','Fotocopy','Tembusan'] as $k): ?>
                <?= in_array($k, explode(',', $arsip['keterangan'])) ? '☑' : '☐' ?>
                <?= $k ?><br>
            <?php endforeach ?>
        </td>

        <td>
            - Aktif : <?= esc($arsip['retensi_aktif']) ?> Tahun<br>
            - Inaktif : <?= esc($arsip['retensi_inaktif']) ?> Tahun<br>
            - 
            <?php
                $tahunCipta   = (int) $arsip['tahun'];
                $retensiTotal = (int) $arsip['retensi_aktif'] + (int) $arsip['retensi_inaktif'];
                $tahunAkhir   = $tahunCipta + $retensiTotal;
            ?>

            <?php
            $bulanMap = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];

            $bulanCipta = !empty($arsip['bulan'])
                ? $bulanMap[(int) $arsip['bulan']]
                : '';
            ?>

            <?php if ($arsip['definitif'] === 'musnah'): ?>
                Musnah setelah <?= $bulanCipta ?> <?= esc($tahunAkhir) ?>
            <?php else: ?>
                Permanen setelah <?= $bulanCipta ?> <?= esc($tahunAkhir) ?>
            <?php endif; ?>

        </td>

        <td class="center" valign="bottom">
            <br><br><br>
            <?= esc($arsip['korektor_nama'] ?? '....................') ?>
        </td>
    </tr>
</table>

</body>
</html>
