<style>
body { font-family: "arial"; font-size: 11pt; }
.judul {
    text-align: center;
    font-weight: bold;
    font-size: 14pt;
    margin-bottom: 2px;
}
</style>

<?= kop_cetak() ?>

<div class="judul">AGENDA SURAT TUGAS</div>

<br>

<table width="100%" cellpadding="2">
    <tr>
        <td width="3cm">Periode</td>
        <td width="0.3cm">:</td>
        <td><?= formatTanggalIndonesia($tanggalAwal) ?> s.d <?= formatTanggalIndonesia($tanggalAkhir) ?></td>
    </tr>
    <tr>
        <td>Sumber Dana</td>
        <td>:</td>
        <td><?= strtoupper(esc($sumberDana ?? 'apbn')) ?>
            <?php if (!empty($kelompok)): ?>
                | Kelompok: <?= ucfirst(esc($kelompok)) ?>
            <?php endif; ?></td>
    </tr>

</table>

<br>

<table width="28cm" cellpadding="4" cellspacing="0" border="1" style="border-collapse:collapse; font-size:11pt;">
    <thead>
        <tr>
            <td width="1.2cm" bgcolor="#333333" style="color:#ffffff;text-align:center;font-weight:bold;">No</td>
            <td width="4.8cm" bgcolor="#333333" style="color:#ffffff;text-align:center;font-weight:bold;">Nomor Surat Tugas</td>
            <td width="8.5cm" bgcolor="#333333" style="color:#ffffff;text-align:center;font-weight:bold;">Perihal</td>
            <td width="6cm" bgcolor="#333333" style="color:#ffffff;text-align:center;font-weight:bold;">Lokasi dan Tanggal</td>
            <td width="7.5cm" bgcolor="#333333" style="color:#ffffff;text-align:center;font-weight:bold;">Pegawai</td>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($agendaSurat)): ?>
            <?php foreach ($agendaSurat as $i => $row): ?>
                <?php
                    $pegawaiRows = $row['personil'] ?? [];
                    $pegawaiNames = [];
                    foreach ($pegawaiRows as $p) {
                        $nama = trim((string) ($p['nama'] ?? ''));
                        if ($nama !== '') {
                            $pegawaiNames[] = '- ' . $nama;
                        }
                    }
                    $pegawaiText = empty($pegawaiNames) ? '-' : implode('<br>', array_map('esc', $pegawaiNames));
                    $lokasiTanggal = esc($row['lokasi_text'] ?? '-') . '<br>'
                        . 'Mulai: ' . esc(formatTanggalIndonesia($row['tanggal_berangkat'] ?? '')) . '<br>'
                        . 'Selesai: ' . esc(formatTanggalIndonesia($row['tanggal_pulang'] ?? ''));
                ?>
                <tr>
                    <td width="1.2cm" align="center"><?= $i + 1 ?></td>
                    <td width="4.8cm"><?= esc($row['nomor'] ?? '-') ?></td>
                    <td width="8.5cm"><?= esc($row['keperluan'] ?? '-') ?></td>
                    <td width="6cm"><?= $lokasiTanggal ?></td>
                    <td width="7.5cm"><?= $pegawaiText ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td width="28cm" colspan="5" align="center"><b>NIHIL</b></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
