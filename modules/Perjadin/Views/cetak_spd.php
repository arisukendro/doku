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



<!-- ==========================
     BAGIAN PERTAMA
========================== -->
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

<h3 style="text-align:center">SURAT PERJALANAN DINAS</h3>
<table class="table-bordered" cellpadding="4">
  <tr>
    <td width="5%">1</td>
    <td width="40%">Pejabat Pembuat Komitmen</td>
    <td width="55%"><?= esc($ppkom['nama']) ?><br>NIP. <?= esc($ppkom['nip']) ?></td>
  </tr>
  <tr><td>2</td><td>Pegawai yang melaksanakan perjalanan dinas</td><td><b><?= esc($pegawai['nama']) ?></b><br>NIP. <?= esc($pegawai['nip'] ?? '-') ?></td></tr>
  <tr><td rowspan="3">3</td><td>a. Pangkat dan golongan</td><td><?= esc($pegawai['pangkat'] ?? '-') ?> / <?= esc($pegawai['golongan'] ?? '-') ?> </td></tr>
<tr>
  <td>b. Jabatan / instansi</td>
  <td><?= esc($pegawai['jabatan_final']) ?><br>/ <?= esc($instansi) ?></td>
</tr>
<tr><td>c. Tingkat biaya perjalanan dinas</td><td><?= esc($spd['tingkat_biaya'] ?? '-') ?></td></tr>
  <tr><td>4</td><td>Maksud Perjalanan Dinas</td><td><?= esc($surat['keperluan']) ?></td></tr>
  <tr><td>5</td><td>Alat angkutan yang digunakan</td><td><?= esc($spd['kendaraan'] ?? '-') ?></td></tr>
  <tr><td rowspan="3">6</td><td>a. Tempat berangkat</td><td><?= esc($surat['tempat_ttd']) ?></td></tr>
  <tr>
    <td>b. Tempat tujuan</td>
    <td>
      <?php foreach ($lokasiList as $i => $lok): ?>
        <?php if (count($lokasiList) > 1): ?>
        <?= ($i + 1) . '. ' ?>
        <?php endif; ?>
        <?= esc($lok['nama_lokasi']) ?><?= !empty($lok['kota_lokasi']) ? ' - ' . esc($lok['kota_lokasi']) : '' ?><br>
      <?php endforeach; ?>
    </td>
  </tr>
  <tr><td>c. Tanggal berangkat / kembali</td><td><?= formatTanggalIndonesia($surat['tanggal_berangkat']) ?> / <?= formatTanggalIndonesia($surat['tanggal_pulang']) ?></td></tr>
  <tr><td>7</td><td>Pengikut</td><td>-</td></tr>
  <tr><td rowspan="2">8</td><td>a. Instansi</td><td><?= esc($instansi) ?></td></tr>
  <tr><td>b. Akun</td><td><?= esc($spd['akun'] ?? '-') ?></td></tr>
  <tr><td>9</td><td>Keterangan lain-lain</td><td>Surat Tugas: <?= esc($surat['nomor']) ?><br>Sumber Dana: <?= strtoupper($surat['jenis_st']) ?></td></tr>
</table>
<br><br>
<table>
<tr>
  <td width="44%" style="border:none"></td>
  <td style="border: none; text-align:left">
    Dikeluarkan di: <?= esc($surat['tempat_ttd']) ?><br>
    Tanggal: <?= formatTanggalIndonesia($surat['tanggal_ditandatangani']) ?><br>
    Pejabat Pembuat Komitmen,<br>
    <?php if (!empty($ttdDigital)): ?>
      <br>${ttd_pengirim}<br><br>
    <?php else: ?>
      <br><br><br>
    <?php endif; ?>
    <?= esc($ppkom['nama']) ?><br>
    NIP. <?= esc($ppkom['nip']) ?>
  </td>
</tr>
</table>

<div style="page-break-before: always;"></div>

<!-- ==========================
     BAGIAN KEDUA
========================== -->
<?php
$lokasiPerHalaman = 6;
$lokasiChunks     = array_chunk($lokasiList, $lokasiPerHalaman);
$counter          = 1;
$totalLokasi      = count($lokasiList);
?>

<!-- ================= BAGIAN KEDUA ================= -->
<?php foreach ($lokasiChunks as $i => $chunk): ?>

  <?php if ($i > 0): ?>
    <tcpdf method="AddPage" />
  <?php endif; ?>

  <!-- ROMAWI I: Sekretaris, hanya di awal -->
  <?php if ($i === 0): ?>
    <table class="table-side-bordered">
      <tr>
        <td width="5%"></td>
        <td width="38%"></td>
        <td width="3%"><?= romawi($counter++) ?></td>
        <td width="54%">
          <table>
            <tr>
              <td width="34%">Berangkat dari</td>
              <td width="4%">:</td>
              <td width="42%"><?= esc($surat['tempat_ttd']) ?></td>
            </tr>
            <tr>
              <td>Ke</td>
              <td>:</td>
              <td><?= esc($lokasiList[0]['nama_lokasi']) ?><?= $lokasiList[0]['kota_lokasi'] ? ' - ' . esc($lokasiList[0]['kota_lokasi']) : '' ?></td>
            </tr>
            <tr>
              <td>Pada tanggal</td>
              <td>:</td>
              <td><?= formatTanggalIndonesia($surat['tanggal_berangkat']) ?></td>
            </tr>
            <tr>
              <td colspan="3">Sekretaris,
                <br><br><br><br><?= esc($sekretaris['nama']) ?>
                <br>NIP. <?= esc($sekretaris['nip']) ?>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  <?php endif; ?>

  <!-- LOKASI II dan seterusnya -->
  <?php foreach ($chunk as $lok): ?>
    <table class="table-side-bordered" nobr="true">
      <tr>
        <td width="5%"><?= romawi($counter++) ?>.</td>
        <td width="95%" colspan="3">
          <table class="table-plain">
            <tr>
              <td width="12%">Tiba di</td>
              <td width="3%">:</td>
              <td width="29%"><?= esc($lok['nama_lokasi']) ?></td>
              <td width="19%">Berangkat dari</td>
              <td width="3%">:</td>
              <td width="34%"><?= esc($lok['nama_lokasi']) ?></td>
            </tr>
            <tr>
              <td>Pada tgl</td>
              <td>:</td>
              <td></td>
              <td>Ke</td>
              <td>:</td>
              <td></td>
            </tr>
            <tr>
              <td colspan="3">Kepala <br><br></td>
              <td colspan="3">Kepala</td>
            </tr>
            <tr>
              <td colspan="3">_________________________<br>NIP .............................</td>
              <td colspan="3">_________________________<br>NIP .............................</td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  <?php endforeach; ?>

<?php endforeach; ?>

<!-- ================= BAGIAN PENUTUP ================= -->

<!-- TELAH DIPERIKSA -->
<table class="table-side-bordered">
  <tr>
    <td width="5%"><?= romawi($counter++) ?>.</td>
    <td width="95%" colspan="3">
      <table>
        <tr>
          <td width="11%">Tiba di</td>
          <td width="3%">:</td>
          <td width="30%"><?= esc($surat['tempat_ttd']) ?></td>
          <td width="56%"colspan="3" align="justify" rowspan="2">Telah diperiksa keterangan bahwa perjalanan tersebut di atas perintahnya dan semata-mata untuk kepentingan jabatan dalam waktu yang sesingkat-singkatnya.
          </td>
        </tr>
        <tr>
          <td>Pada tgl</td>
          <td>:</td>
          <td><?= formatTanggalIndonesia($surat['tanggal_pulang']) ?></td>
        </tr>
        <tr>
          <td colspan="3">Pejabat Pembuat Komitmen <br><br><br></td>
          <td colspan="3">Pejabat Pembuat Komitmen</td>
        </tr>
        <tr>
          <td colspan="3"><?= esc($ppkom['nama']) ?><br>NIP. <?= esc($ppkom['nip']) ?></td>
          <td colspan="3"><?= esc($ppkom['nama']) ?><br>NIP. <?= esc($ppkom['nip']) ?></td>
        </tr>
      </table>
    </td>
  </tr>
</table>

<!-- CATATAN -->
<table class="table-side-bordered">
  <tr>
    <td width="7%"><?= romawi($counter++) ?>.</td>
    <td width="93%" colspan="3">Catatan lain-lain:</td>
  </tr>
</table>

<!-- PERHATIAN -->
<table class="table-side-bordered">
  <tr>
    <td width="7%"><?= romawi($counter++) ?>.</td>
    <td width="93%" colspan="3" align="justify">PERHATIAN:
      <br>PPK yang menerbitkan SPD, pegawai yang melakukan perjalanan dinas, para pejabat mengesahkan tanggal berangkat/tiba, serta bendahara pengeluaran bertanggung jawab berdasarkan peraturan-peraturan Keuangan Negara apabila negara menderita rugi akibat kesalahan, kelalaian dan kealpaannya.
    </td>
  </tr>
</table>
