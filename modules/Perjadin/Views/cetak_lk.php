<?php
use CodeIgniter\I18n\Time;

$lokasiList    = $lokasi ?? [];
$pegawai       = $pegawai ?? [];
$penandatangan = $penandatangan ?? [];
$spd           = $spd ?? [];
$surat         = $surat ?? [];
$instansi      = $instansi ?? '';
$ppkom         = $ppkom ?? ['nama' => '-', 'nip' => '-'];
$pengaturan    = $pengaturan ?? [];

$chunks = array_chunk($lokasiList, 6);

?>

<style>
  table {
    width: 100%;
    font-size: 11pt;
    border-collapse: collapse;
  }

  /* Tabel dengan border 1px solid */
  .table-bordered td,
  .table-bordered th {
    border: 1px solid #000;
    padding: 10px 4px; /* atas-bawah 10px, kiri-kanan 4px */
    vertical-align: top;
  }

  /* Tabel tanpa border */
  .table-plain td,
  .table-plain th {
    border: none;
    padding: 6px 4px; /* atas-bawah 6px */
    vertical-align: top;
  }

  .table-side-bordered {
    border-left: 1px solid #000;
    border-right: 1px solid #000;
    border-collapse: collapse;
    width: 100%;
    font-size: 11pt;
  }

  .table-side-bordered td,
  .table-side-bordered th {
    border-top: 1px solid #000;
    border-bottom: 1px solid #000;
    padding: 6px 4px; /* tambah jarak atas-bawah */
    vertical-align: top;
  }

  /* Hapus border horizontal kiri/kanan antar sel */
  .table-side-bordered td:first-child,
  .table-side-bordered th:first-child {
    border-left: none;
  }

  .table-side-bordered td:last-child,
  .table-side-bordered th:last-child {
    border-right: none;
  }
</style>



<table width="100%" class="table-plain">
  <tr>
    <td width="10%"><img src="<?= ROOTPATH . 'public/assets/images/logo.png' ?>" height="40"></td>
    <td width="35%"><b><?=strtoupper($instansi)?></b></td>
    <td width="55%" valign="top">
      <table>
        <tr>
            <td width="26%">Lembar Ke</td>
            <td width="4%">:</td>
            <td width="70%"></td>
        </tr>
        <tr>
            <td>Kode No</td>
            <td>:</td>
            <td></td>
        </tr>
        <tr>
            <td>Nomor</td>
            <td>:</td>
            <td><?=$spd['nomor_spd']?></td>
        </tr>
      </table>
    </td>
  </tr>
</table>
<br>
<h3 style="text-align:center">FORMULIR BUKTI KEHADIRAN PELAKSANAAN PERJALANAN DINAS
  <br>DALAM KOTA SAMPAI DENGAN 8 (DELAPAN) JAM
</h3>

<table class="table-plain"  cellpadding="2">
  <tr> 
    <td colspan="4"><b>Surat Tugas</b></td>
  </tr>
  <tr> 
    <td width="3%">-</td>
    <td width="23%">Nomor</td>
    <td width="3%">:</td>
    <td width="71%"><?= esc($surat['nomor']) ?></td>
  </tr>
  <tr>
    <td>-</td>
    <td>Maksud</td>
    <td>:</td>
    <td><?= esc($surat['keperluan']) ?></td>
  </tr>
  <tr> 
    <td>-</td>
    <td>Hari, Tanggal</td>
    <td>:</td>
    <td><?= hari_tanggal($surat['tanggal_berangkat']) ?> </td>
  </tr>

  <tr> 
    <td colspan="4" ><br><br><b>Pegawai yang Melaksanakan Perjalanan Dinas</b></td>
  </tr>
  <tr> 
    <td>-</td>
    <td>Nama</td>
    <td>:</td>
    <td><?= esc($pegawai['nama']) ?></td>
  </tr>
  <tr> 
    <td>-</td>
    <td>NIP</td>
    <td>:</td>
    <td><?= esc($pegawai['nip'] ?? '-') ?></td>
  </tr>
  <tr> 
    <td>-</td>
    <td>Pangkat/Golongan</td>
    <td>:</td>
    <td><?= esc($pegawai['pangkat'] ?? '-') ?> / <?= esc($pegawai['golongan'] ?? '-') ?> </td>
  </tr>
    <tr> 
    <td>-</td>
    <td>Jabatan</td>
    <td>:</td>
    <td><?= esc($pegawai['jabatan_final']) ?></td>
  </tr>
  <tr> 
    <td colspan="4"><br><br><b>Pejabat/Petugas yang Mengesahkan</b></td>
  </tr>
</table>


<table class="table-bordered" cellpadding="2" style="padding-top:10px;">
  <thead>
    <tr style="text-align:center; background-color:#cccccc;">
      <td width="5%" height="20px">No</td>
      <td width="22%">Tempat Tujuan</td>
      <td width="28%">Nama</td>
      <td width="25%">Jabatan</td>
      <td width="20%">Tanda Tangan</td>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($lokasiList as $i => $lok): ?>
      <tr>
        <td height="60px" width="5%" style="padding:12px 0; text-align:center;"><?= $i + 1 ?></td>
        <td width="22%"><?= esc($lok['nama_lokasi']) ?>
          <?= !empty($lok['kota_lokasi']) ? ' - ' . esc($lok['kota_lokasi']) : '' ?>
        </td>
        <td width="28%">&nbsp;</td>
        <td width="25%">&nbsp;</td>
        <td width="20%">&nbsp;</td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>