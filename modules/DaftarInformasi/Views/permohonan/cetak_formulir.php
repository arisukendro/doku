<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Cetak Formulir Permohonan') ?></title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; color: #111; font-size: 12pt; margin: 22px; }
    .center { text-align: center; }
    .title { font-size: 21px; font-weight: 700; margin-top: 14px; margin-bottom: 2px; }
    .subtitle { font-size: 12px; margin-bottom: 14px; }
    .form-table { width: 100%; border-collapse: collapse; }
    .form-table td { vertical-align: top; padding: 3px 0; }
    .label { width: 210px; }
    .sep { width: 12px; text-align: center; }
    .value { border-bottom: 1px dotted #222; padding-left: 6px; min-height: 20px; }
    .value.multi { border-bottom: none; }
    .value-block { border-bottom: 1px dotted #222; min-height: 20px; margin-bottom: 5px; padding-left: 6px; }
    .list { margin: 0; padding-left: 18px; }
    .list li { margin-bottom: 5px; }
    .check { display: inline-block; width: 14px; height: 14px; border: 1px solid #333; text-align: center; line-height: 14px; margin-right: 6px; font-size: 11px; }
    .small { font-size: 11px; }
    .ttd-row { margin-top: 44px; }
    .ttd-table { width: 100%; border-collapse: collapse; }
    .ttd-table td { width: 50%; text-align: center; vertical-align: top; }
    .ttd-space { height: 92px; }
    .ttd-img { max-height: 78px; max-width: 220px; object-fit: contain; }
    .name-line { display: inline-block; min-width: 210px; border-top: 1px solid #000; padding-top: 4px; }
    .note { margin-top: 34px; font-size: 11px; }
    @media print { body { margin: 14px; } .no-print { display: none !important; } }
  </style>
</head>
<body>
<?php
  $item = $item ?? [];
  $cara = (string) ($item['cara_memperoleh'] ?? '');
  $caraSalinan = (string) ($item['cara_memperoleh_salinan'] ?? '');
  $ttdPath = (string) ($item['tanda_tangan_path'] ?? '');
  $ttdFullPath = ($ttdPath !== '') ? FCPATH . ltrim($ttdPath, '/\\') : '';
  $ttdUrl = ($ttdPath !== '') ? base_url(ltrim($ttdPath, '/\\')) : '';
  $hasTtd = ($ttdFullPath !== '' && is_file($ttdFullPath));
?>

<?= function_exists('kop_ppid') ? kop_ppid() : '' ?>

<div class="center">
  <div class="title">FORMULIR PERMOHONAN INFORMASI PUBLIK</div>
  <div class="subtitle">NO. PENDAFTARAN: <?= esc($item['nomor_permohonan'] ?? '-') ?></div>
</div>

<table class="form-table">
  <tr>
    <td class="label">Nama</td>
    <td class="sep">:</td>
    <td class="value"><?= esc($item['nama_pemohon'] ?? '-') ?></td>
  </tr>
  <tr>
    <td class="label">Alamat</td>
    <td class="sep">:</td>
    <td class="value multi">
      <div class="value-block"><?= esc($item['alamat'] ?? '-') ?></div>
    </td>
  </tr>
  <tr>
    <td class="label">No. Telp / E-mail</td>
    <td class="sep">:</td>
    <td class="value"><?= esc(($item['no_hp'] ?? '-') . ' / ' . ($item['email'] ?? '-')) ?></td>
  </tr>
  <tr>
    <td class="label">Informasi Yang Dibutuhkan</td>
    <td class="sep">:</td>
    <td class="value multi">
      <div class="value-block"><?= esc($item['informasi_diminta'] ?? '-') ?></div>
    </td>
  </tr>
  <tr>
    <td class="label">Tujuan Penggunaan Informasi</td>
    <td class="sep">:</td>
    <td class="value multi">
      <div class="value-block"><?= esc($item['tujuan_penggunaan'] ?? '-') ?></div>
    </td>
  </tr>
  <tr>
    <td class="label">Cara Memperoleh Informasi</td>
    <td class="sep">:</td>
    <td>
      <ol class="list">
        <li><span class="check"><?= $cara === 'melihat_membaca_mendengarkan_mencatat' ? 'V' : '' ?></span>Melihat / membaca / mendengarkan / mencatat</li>
        <li><span class="check"><?= in_array($cara, ['salinan_hardcopy', 'salinan_softcopy'], true) ? 'V' : '' ?></span>Mendapatkan salinan informasi (hardcopy/softcopy)</li>
      </ol>
    </td>
  </tr>
  <tr>
    <td class="label">Cara Mendapatkan Salinan Informasi</td>
    <td class="sep">:</td>
    <td>
      <ol class="list">
        <li><span class="check"><?= $caraSalinan === 'ambil_langsung' ? 'V' : '' ?></span>Mengambil langsung</li>
        <li><span class="check"><?= $caraSalinan === 'kurir_pos' ? 'V' : '' ?></span>Kurir / Pos</li>
        <li><span class="check"><?= $caraSalinan === 'email' ? 'V' : '' ?></span>E-mail</li>
        <li><span class="check"><?= $caraSalinan === 'faksimili' ? 'V' : '' ?></span>Faksimili</li>
      </ol>
    </td>
  </tr>
</table>

<p>Data dan informasi yang kami peroleh, kami gunakan sesuai dengan ketentuan perundang-undangan yang berlaku.</p>
<p class="center">Jakarta, <?= esc($tglPermohonan ?? date('d F Y')) ?></p>

<div class="ttd-row">
  <table class="ttd-table">
    <tr>
      <td>Petugas Pelayanan Informasi<br>(Penerima Permohonan)</td>
      <td>Pemohon Informasi</td>
    </tr>
    <tr>
      <td class="ttd-space"></td>
      <td class="ttd-space">
        <?php if ($hasTtd): ?>
          <img src="<?= esc($ttdUrl) ?>" alt="Tanda tangan pemohon" class="ttd-img">
        <?php endif; ?>
      </td>
    </tr>
    <tr>
      <td><span class="name-line">Nama Jelas &amp; Tanda Tangan</span></td>
      <td><span class="name-line"><?= esc($item['nama_pemohon'] ?? 'Nama Jelas & Tanda Tangan') ?></span></td>
    </tr>
  </table>
</div>

<div class="note">
  <strong>Keterangan:</strong><br>
  * Diisi oleh petugas berdasarkan nomor registrasi permohonan informasi publik<br>
  ** Pilih salah satu dengan memberi tanda (V)<br>
  *** Coret yang tidak perlu
</div>

<div class="no-print" style="margin-top:18px; text-align:center;">
  <button onclick="window.print()">Cetak</button>
  <button onclick="window.close()">Tutup</button>
</div>
</body>
</html>
