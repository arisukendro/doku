<?php
$nama = $pegawai['nama'] ?? '-';
$nip = $pegawai['nip'] ?? '';
$jab = $pegawai['nama_jabatan'] ?? '-';
$unit = $pegawai['nama_unit'] ?? '-';
?>

<style>
body { font-family: "times"; font-size: 11pt; }
.judul { text-align:center; font-weight:bold; font-size:14pt; margin-bottom:4px; }
.t-center { text-align:center; }
</style>


<!-- ==== JUDUL ==== -->
<div class="judul">LAPORAN HARIAN PEGAWAI</div>

<br><br>
<!-- ==== IDENTITAS PEGAWAI ==== -->
<table width="100%" cellpadding="2" cellspacing="0">
    <tr>
        <td width="17%">Nama</td>
        <td width="3%">:</td>
        <td width="80%"><strong><?= esc($nama) ?></strong></td>
    </tr>
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td><?= $nip ?  esc($nip)  : '-' ?></td>
    </tr>
     <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td><?= esc($jab) ?></td>
    </tr>
    <tr>
        <td>Unit Kerja</td>
        <td>:</td>
        <td><?= esc($instansi) ?> <br><?= esc($unit) ?></td>
    </tr>
    <tr>
        <td>Periode</td>
        <td>:</td>
        <td><?=formatTanggalIndonesia($tanggal_mulai)?> s.d <?=formatTanggalIndonesia($tanggal_selesai)?></td>
    </tr>
</table>

<br>
<br>


<!-- ==== TABEL LAPORAN ==== -->
<table width="100%" cellpadding="4" cellspacing="0" border="1">
    <thead>
        <tr>
            <th width="5%" class="t-center"><b>No</b></th>
            <th width="25%" class="t-center"><b>Hari, Tanggal</b></th>
            <th width="35%" class="t-center"><b>Isi Laporan</b></th>
            <th width="35%" class="t-center"><b>Output</b></th>
        </tr>
    </thead>

    <tbody>
    <?php if (!empty($laporanRows)): ?>
        <?php foreach ($laporanRows as $i => $r): ?>
            <tr>
                <td width="5%" class="t-center"><?= $i + 1 ?></td>
                <td width="25%" ><?= hari_tanggal($r['tanggal']) ?></td>
                <td width="35%" ><?= nl2br(esc($r['catatan'])) ?></td>
                <td width="35%" ><?= nl2br(esc($r['output'])) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td width="100%" colspan="4" class="t-center">
                Tidak ada catatan pada periode ini.
            </td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>

<br><br>

<!-- ==== TANDA TANGAN ==== -->
 <table>
    <tr>
        <td width="50%"></td>
        <td width="50%">
            <div style=" text-align:center;">
                <?= esc($kota) ?>, <?= formatTanggalIndonesia($tanggal_ttd) ?><br>
                <strong><?= esc($nama) ?></strong><br><br><br>

                <?php
                $ttdMode = $ttd_mode ?? 'file';
                $ttdPath = null;

                if ($ttdMode === 'canvas' && !empty($ttd_canvas_path ?? null)) {
                    $ttdPath = FCPATH . 'uploads/' . $ttd_canvas_path;
                } else {
                    $ttdFile = $pegawai['berkas_tanda_tangan'] ?? '';
                    if (!empty($ttdFile)) {
                        $ttdPath = FCPATH . 'uploads/tanda_tangan/' . $ttdFile;
                    }
                }
                ?>

                <?php if ($ttdPath && file_exists($ttdPath)): ?>
                    <img src="<?= esc($ttdPath) ?>" style="height:70px;"><br>
                <?php else: ?>
                    <br><br><br><br>
                <?php endif; ?>

            </div>
        </td>

    </tr>
 </table>


<div style="clear:both;"></div>
