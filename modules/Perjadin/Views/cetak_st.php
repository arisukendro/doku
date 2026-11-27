<style>
    body {
      font-family: "times";
      font-size: 11pt;
      text-align: justify;
    }
    table td {
      vertical-align: middle;
    }
    .text-bold {
      font-weight:bold;
    }
    .text-justify {
      text-align: justify;
    }
    .text-center {
      text-align: center;
    }    
    .text-uppercase {
      text-transform: uppercase;
    }
    v-top {
      vertical-align: top;
    }
    .judul {
        text-align: center;
        font-weight: bold;
    }
    .pb-40 {
      padding-bottom: 40px;
    }
    .mt-40 {
      margin-top: 40px;
    }
</style>

<?=kop_tengah()?>

<br><br><br>
<table cellpadding="2">
    <tr>
        <td colspan="3" class="text-bold text-center">SURAT TUGAS</td>
    </tr>
    <tr>
        <td colspan="3"  class="text-center">Nomor: <?= $nomor_st ?><br></td>
    </tr>    
    <tr>
        <td width="14%" valign="top" >Menimbang</td>
        <td width="2%" valign="top" >:</td>
        <td valign="top" width="84%">          
          <table width="100%">
              <?php foreach ($template as $i => $item): ?>
                <tr>
                  <td width="4%"><?= $item['urutan'] ?>.</td>
                  <td width="96%" align="justify"><?= $item['isi'] ?></td>
                </tr>
              <?php endforeach ?>
            </table>
        </td>
    </tr>
    <tr>
        <td class="section-title">Dasar</td>
        <td>:</td>
        <td valign="top" >          
          <table width="100%">
            <tr>
              <td ><?= $dasar_st ?></td>
            </tr>
          </table>
        </td>
    </tr>
    <tr><td colspan="3" align="center"><br><br><b>MENUGASKAN</b><br></td></tr>
    <tr>
        <td class="section-title">Kepada</td>
        <td>:</td>
        <td>
          <table>
            <?php foreach ($st_personil as $i => $p): ?>
              <tr>
                <?php if (count($st_personil) > 1): ?>
                  <td width="4%" align="left"><?= $i + 1 ?>.</td>
                  <td width="96%" align="left">
                <?php else: ?>
                  <td colspan="2" width="100%" align="left">
                <?php endif ?>
                    <table>
                      <tr><td width="13%">Nama</td><td width="2%">:</td><td width="84%"><?= $p['nama'] ?></td></tr>
                      <tr><td>NIP</td><td>:</td><td><?= $p['nip'] ?></td></tr>
                      <tr><td>Jabatan</td><td>:</td><td><?= $p['jabatan_fungsional_final'] ?></td></tr>
                    </table>
                  </td>
              </tr>
            <?php endforeach ?>

          </table>
        </td>
    </tr>
    <tr>
        <td class="section-title">Keperluan</td>
        <td>:</td>
        <td valign="top" >          
          <table width="100%">
            <tr>
              <td ><?= $perihal_st ?></td>
            </tr>
          </table>
        </td>
    </tr>
    <tr>
        <td class="section-title">Waktu</td>
        <td>:</td>
        <td>
          <table>
            <tr>
              <td width="17%">a. Lama</td><td width="3%">:</td><td  width="70%"><?= $masa_tugas ?> (<?= terbilang($masa_tugas) ?>) hari</td>
            </tr>
            <tr>
              <td>b. Tanggal</td><td>:</td><td><?= formatTanggalIndonesia($tgl_berangkat) ?> s.d. <?= formatTanggalIndonesia($tgl_kembali) ?></td>
            </tr>
          </table>
        </td>
    </tr>
    <tr>
      <td class="section-title">Lokasi</td>
      <td>:</td>
      <td>
        <table>
          <?php foreach ($st_lokasi as $i => $lok): ?>
          <tr>
            <?php if (count($st_lokasi) > 1): ?>
            <td width="5%"><?= $i + 1 ?>. </td> 
            <?php endif ?>
            <td width="95%"><?= $lok['nama_lokasi']?> 
            <?php if (!empty($lok['alamat_lokasi'])):?>, <?= $lok['alamat_lokasi'] ?><?php endif ?>
            <?php if (!empty($lok['kota_lokasi'])): ?> - <?= $lok['kota_lokasi'] ?><?php endif ?>
            
            </td>
          </tr>
          <?php endforeach ?>
        </table>
      </td>
    </tr>
</table>
