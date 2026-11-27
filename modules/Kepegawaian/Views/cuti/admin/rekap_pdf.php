<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rekap Cuti</title>
    <style>
        body { font-family: helvetica, sans-serif; font-size: 9.5px; color: #000000; }
        table.rekap-tbl { width: 100%; border-collapse: collapse; }
        table.rekap-tbl th,
        table.rekap-tbl td {
            border: 0.4px solid #888888;
            padding: 4px 5px;
            vertical-align: top;
            color: #000000;
        }
        table.rekap-tbl th {
            background-color: #d9d9d9;
            font-weight: bold;
            text-align: center;
            color: #000000;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .nowrap { white-space: nowrap; }
        .nip-sub { font-size: 8px; color: #000000; }
    </style>
</head>
<body>
<?= kop_cetak() ?>

<h3 style="text-align:center; margin-top:4px; margin-bottom:2px; font-size:12px; color:#000000;">
    REKAP CUTI PEGAWAI
</h3>
<div style="text-align:center; margin-bottom:8px; font-size:9px; color:#000000;">
    Periode <?= esc($tanggalMulai) ?> s.d. <?= esc($tanggalSelesai) ?>
    &nbsp;|&nbsp; Jenis Pegawai: <?= esc($kelompok ? ucfirst($kelompok) : 'Semua') ?>
    &nbsp;|&nbsp; Status Pegawai: <?= esc($statusPegawai === 'aktif' ? 'Aktif' : ($statusPegawai === 'nonaktif' ? 'Tidak Aktif' : 'Semua')) ?>
</div>

<table class="rekap-tbl" cellpadding="4" cellspacing="0">
    <thead>
        <tr bgcolor="#d9d9d9">
            <th width="5%">No</th>
            <th width="26%">Nama / NIP</th>
            <th width="18%">Subbag / Unit</th>
            <th width="18%">Jabatan</th>
            <th width="7%">Jml Cuti</th>
            <th width="18%">Rincian Jenis Cuti</th>
            <th width="8%">Total Hari</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($rekap)): ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada data pegawai pada periode dan filter ini.</td>
            </tr>
        <?php else: ?>
            <?php $no = 1; ?>
            <?php foreach ($rekap as $row): ?>
                <tr nobr="true">
                    <td width="5%" class="text-center"><?= $no++ ?></td>
                    <td width="26%">
                        <?= esc($row['nama']) ?>
                        <?php if (!empty($row['nip'])): ?>
                            <br><span class="nip-sub">NIP. <?= esc($row['nip']) ?></span>
                        <?php endif; ?>
                    </td>
                    <td width="18%"><?= esc($row['unit'] ?: '-') ?></td>
                    <td width="18%"><?= esc($row['jabatan'] ?: '-') ?></td>
                    <td width="7%" class="text-center"><?= count($row['jenis'] ?? []) ?></td>
                    <td width="18%">
                        <?php if (!empty($row['jenis'])): ?>
                            <?php foreach ($row['jenis'] as $jenis => $jumlah): ?>
                                <?= esc($jenis) ?>: <?= (int) $jumlah ?> hari<br>
                            <?php endforeach; ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td width="8%" class="text-center nowrap"><?= (int) $row['total_hari'] ?> hari</td>
                </tr>
            <?php endforeach ?>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
