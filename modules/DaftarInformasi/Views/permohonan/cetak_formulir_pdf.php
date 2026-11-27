<?php
  $item = $item ?? [];
  $cara = (string) ($item['cara_memperoleh'] ?? '');
  $caraSalinan = (string) ($item['cara_memperoleh_salinan'] ?? '');
  $ttdPemohonFullPath = (string) ($ttdPemohonFullPath ?? '');
  $ttdPenerimaFullPath = (string) ($ttdPenerimaFullPath ?? '');
  $ttdPenerimaNama = (string) ($ttdPenerimaNama ?? 'Petugas Pelayanan Informasi');
  $check = static fn(bool $checked): string => $checked ? '☑' : '☐';
?>
<style>
  body { font-family: dejavusans; font-size: 10.8pt; color: #111; }
  .center { text-align: center; }
  .title { font-size: 14pt; font-weight: bold; margin-top: 8px; }
  .subtitle { font-size: 10pt; margin-bottom: 8px; }
  .tbl { width: 100%; border-collapse: collapse; }
  .tbl td { vertical-align: top; padding: 1.5px 0; }
  .lbl { width: 54mm; }
  .sep { width: 4mm; text-align: center; }
  .line { border-bottom: 0.3px dotted #222; min-height: 20px; }
  .line-pad { padding-left: 2mm; }
  .ol { margin: 0; padding-left: 5mm; }
  .ol li { margin-bottom: 1.5mm; }
  .check { margin-right: 1.5mm; font-size: 11pt; }
  .sig { margin-top: 8mm; }
  .sig td { width: 50%; text-align: center; vertical-align: top; }
  .sig-space { height: 24mm; }
  .sig-img { max-height: 20mm; max-width: 55mm; }
</style>

<?= function_exists('kop_ppid') ? kop_ppid('pdf') : '' ?>

<div class="center title">FORMULIR PERMOHONAN INFORMASI PUBLIK</div>
<div class="center subtitle">NO. PENDAFTARAN: <?= esc($item['nomor_permohonan'] ?? '-') ?></div>

<table class="tbl" width="100%">
  <tr>
    <td class="lbl">Nama</td><td class="sep">:</td>
    <td class="line line-pad"><?= esc($item['nama_pemohon'] ?? '-') ?></td>
  </tr>
  <tr>
    <td class="lbl">Alamat</td><td class="sep">:</td>
    <td class="line line-pad"><?= esc($item['alamat'] ?? '-') ?></td>
  </tr>
  <tr>
    <td class="lbl">No. Telp / E-mail</td><td class="sep">:</td>
    <td class="line line-pad"><?= esc(($item['no_hp'] ?? '-') . ' / ' . ($item['email'] ?? '-')) ?></td>
  </tr>
  <tr>
    <td class="lbl">Informasi Yang Dibutuhkan</td><td class="sep">:</td>
    <td class="line line-pad"><?= esc($item['informasi_diminta'] ?? '-') ?></td>
  </tr>
  <tr>
    <td class="lbl">Tujuan Penggunaan Informasi</td><td class="sep">:</td>
    <td class="line line-pad"><?= esc($item['tujuan_penggunaan'] ?? '-') ?></td>
  </tr>
  <tr>
    <td class="lbl">Cara Memperoleh Informasi</td><td class="sep">:</td>
    <td>
      <ol class="ol">
        <li><span class="check"><?= $check($cara === 'melihat_membaca_mendengarkan_mencatat') ?></span>Melihat / membaca / mendengarkan / mencatat</li>
        <li><span class="check"><?= $check(in_array($cara, ['salinan_hardcopy', 'salinan_softcopy'], true)) ?></span>Mendapatkan salinan informasi (hardcopy/softcopy)</li>
      </ol>
    </td>
  </tr>
  <tr>
    <td class="lbl">Cara Mendapatkan Salinan Informasi</td><td class="sep">:</td>
    <td>
      <ol class="ol">
        <li><span class="check"><?= $check($caraSalinan === 'ambil_langsung') ?></span>Mengambil langsung</li>
        <li><span class="check"><?= $check($caraSalinan === 'kurir_pos') ?></span>Kurir / Pos</li>
        <li><span class="check"><?= $check($caraSalinan === 'email') ?></span>E-mail</li>
        <li><span class="check"><?= $check($caraSalinan === 'faksimili') ?></span>Whatsapp</li>
      </ol>
    </td>
  </tr>
</table>

<p>Data dan informasi yang kami peroleh, kami gunakan sesuai dengan ketentuan perundang-undangan yang berlaku.</p>
<p class="center">Diajukan pada <?= formatTanggalIndonesia($tglPermohonan ?? date('d F Y')) ?></p>

<table class="tbl sig">
  <tr>
    <td>Petugas Pelayanan Informasi<br>(Penerima Permohonan)</td>
    <td>Pemohon Informasi</td>
  </tr>
  <tr>
    <td class="sig-space"><img src="<?= esc($ttdPenerimaFullPath) ?>" class="sig-img" alt="ttd penerima"></td>
    <td class="sig-space"><img src="<?= esc($ttdPemohonFullPath) ?>" class="sig-img" alt="ttd pemohon"></td>
  </tr>
  <tr>
    <td><u><?= esc($ttdPenerimaNama) ?></u></td>
    <td><u><?= esc($item['nama_pemohon'] ?? '-') ?></u></td>
  </tr>
</table>

<p style="font-size:9pt; margin-top:8mm;">
  Keterangan:<br>
  * Diisi oleh petugas berdasarkan nomor registrasi permohonan informasi publik<br>
  ** Pilih salah satu dengan memberi tanda (V)<br>
  *** Coret yang tidak perlu
</p>
