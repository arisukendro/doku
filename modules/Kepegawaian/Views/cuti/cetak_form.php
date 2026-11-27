<?php
use CodeIgniter\I18n\Time;
?>

<style>
body {
    font-size: 11pt;
    line-height: 1.6;
}
table {
    width: 100%;
    border-collapse: collapse;
}
td, th {
    padding: 8px 10px;
    vertical-align: top;
}
.table-bordered td, .table-bordered th {
    border: 1px solid #000;
}
.table-section td, .table-section th {
    padding: 12px;
}
.text-center { text-align: center; }
.text-end { text-align: right; }
.fw-bold { font-weight: bold; }
.avoid-break { page-break-inside: avoid; }
</style>

<!-- =========================
     HEADER
========================= -->
<table>
    <tr>
        <td width="50%"></td>
        <td class="text-end">
            <?= esc($pengaturanApp['nama_kota'] ?? '') ?>,
            <?= tanggal_indonesia($cuti['created_at']) ?>
        </td>
    </tr>
    <tr>
        <td colspan="2"><br>Kepada Yth.
        <br>Sekretaris KPU <?= esc($pengaturanApp['kabkota'] ?? '') ?>
        <br>Di Tempat</td>
    </tr>
    <tr>
        <td colspan="2" class="text-center fw-bold" style="font-size:13pt;">
            <br><br>FORMULIR PERMINTAAN DAN PEMBERIAN CUTI<br>
        </td>
    </tr>
</table>

<!-- =========================
     I. DATA PEGAWAI
========================= -->
<table class="table-bordered table-section">
<tr><td colspan="4" class="fw-bold" style="background:#ccc">I. DATA PEGAWAI</td></tr>
<tr>
    <td width="15%">Nama</td>
    <td width="35%"><?= esc($pegawai['nama']) ?></td>
    <td width="15%">NIP</td>
    <td width="35%"><?= esc($pegawai['nip']) ?></td>
</tr>
<tr>
    <td>Jabatan</td>
    <td><?= esc($pegawai['jabatan']) ?></td>
    <td>Masa Kerja</td>
    <td><?= esc($cuti['masa_kerja'] ?? '-') ?></td>
</tr>
<tr>
    <td>Unit Kerja</td>
    <td colspan="3"><?= esc($pegawai['unit']) ?></td>
</tr>
</table>
<br>

<!-- =========================
     II. JENIS CUTI
========================= -->
<table class="table-bordered table-section">
<tr><td colspan="4" class="fw-bold" style="background:#ccc">II. JENIS CUTI YANG DIAMBIL</td></tr>

<?php
$jenis = $cuti['jenis_cuti'];
$cek = fn($v) => $jenis === $v ? '✓' : '';
?>

<tr>
<td width="40%">1. Cuti Tahunan</td><td width="10%" class="text-center"><?= $cek('Cuti Tahunan') ?></td>
<td width="40%">2. Cuti Besar</td><td width="10%" class="text-center"><?= $cek('Cuti Besar') ?></td>
</tr>
<tr>
<td>3. Cuti Sakit</td><td class="text-center"><?= $cek('Cuti Sakit') ?></td>
<td>4. Cuti Melahirkan</td><td class="text-center"><?= $cek('Cuti Melahirkan') ?></td>
</tr>
<tr>
<td>5. Cuti Alasan Penting</td><td class="text-center"><?= $cek('Cuti Alasan Penting') ?></td>
<td>6. Cuti di Luar Tanggungan Negara</td>
<td class="text-center"><?= $cek('Cuti di Luar Tanggungan Negara') ?></td>
</tr>
</table>

<!-- =========================
     III. ALASAN CUTI
========================= -->
<table class="table-bordered table-section">
<tr><td class="fw-bold" style="background:#ccc">III. ALASAN CUTI</td></tr>
<tr><td><?= esc($cuti['alasan_cuti']) ?></td></tr>
</table>

<!-- =========================
     IV. LAMANYA CUTI
========================= -->
<table class="table-bordered table-section">
<tr><td colspan="4" class="fw-bold" style="background:#ccc">IV. LAMANYA CUTI</td></tr>
<tr>
<td width="15%">Selama</td>
<td width="35%"><?= esc($lama_cuti_hari_kerja) ?> hari kerja</td>
<td width="15%">Tanggal</td>
<td width="35%">
<?= tanggal_indonesia($cuti['tanggal_mulai']) ?> s/d
<?= tanggal_indonesia($cuti['tanggal_selesai']) ?>
</td>
</tr>
</table>

<!-- =========================
     V. CATATAN CUTI (SNAPSHOT)
========================= -->
<table class="table-bordered table-section">
<tr><td colspan="3" class="fw-bold" style="background:#ccc">V. CATATAN CUTI</td></tr>
<tr><td>Tahun</td><td>Sisa</td><td>Keterangan</td></tr>
<tr><td>N-2</td><td><?= $cuti['sisa_cuti_n2'] ?> hari</td><td></td></tr>
<tr><td>N-1</td><td><?= $cuti['sisa_cuti_n1'] ?> hari</td><td></td></tr>
<tr><td>N</td><td><?= $cuti['sisa_cuti_n'] ?> hari</td><td></td></tr>
</table>

<!-- =========================
     VI. ALAMAT CUTI
========================= -->

<table class="table-bordered table-section">
<tr><td colspan="2" class="fw-bold" style="background:#ccc">VI. ALAMAT SELAMA MENJALANKAN CUTI</td></tr>
<tr>
<td width="50%">
Telp: <?= esc($pegawai['no_hp']) ?><br>
Alamat:<br><?= esc($cuti['alamat_selama_cuti']) ?>
</td>
<td width="50%" class="text-center" align="center">
    Hormat Saya, <br><br>

    <?php if (!empty($cuti['tanda_tangan_pegawai'])): ?>
        <img src="<?= FCPATH . 'uploads/' . $cuti['tanda_tangan_pegawai'] ?>"
            height="60"><br>
    <?php endif; ?>

    <u><?= esc($pegawai['nama']) ?></u><br>
    NIP. <?= esc($pegawai['nip']) ?>
</td>

</tr>
</table>

<!-- =========================
     VII. PERTIMBANGAN ATASAN
========================= -->
<table class="table-bordered table-section avoid-break">
<tr><td colspan="2" class="fw-bold" style="background:#ccc">VII. PERTIMBANGAN ATASAN LANGSUNG</td></tr>
<tr>
<td width="50%">Disetujui</td>
<td width="50%" class="text-center" align="center">
<?php if (!empty($atasan['tanda_tangan'])): ?>
<img src="<?= ROOTPATH . 'public/uploads/' . $atasan['tanda_tangan'] ?>" height="60"><br>
<?php endif ?>
<u><?= esc($atasan['nama']) ?></u><br>
NIP. <?= esc($atasan['nip']) ?>
</td>
</tr>
</table>

<div style="page-break-before: always"></div>

<!-- =========================
     VIII. PEJABAT BERWENANG
========================= -->
<table class="table-bordered table-section avoid-break">
<tr><td colspan="2" class="fw-bold" style="background:#ccc">VIII. PERTIMBANGAN PEJABAT BERWENANG</td></tr>
<tr>
<td width="50%">Disetujui</td>
<td width="50%" class="text-center" align="center">
<?php if (!empty($pejabat['tanda_tangan'])): ?>
<img src="<?= ROOTPATH . 'public/uploads/' . $pejabat['tanda_tangan'] ?>" height="60"><br>
<?php endif ?>
<u><?= esc($pejabat['nama']) ?></u><br>
NIP. <?= esc($pejabat['nip']) ?>
</td>
</tr>
</table>
