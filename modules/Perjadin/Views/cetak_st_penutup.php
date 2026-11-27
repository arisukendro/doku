<table width="100%" >
  <tr>
    <td colspan="2" align="justify">
      <p>Demikian surat tugas ini dibuat untuk digunakan sesuai keperluan dan dilaksanakan dengan penuh tanggung jawab.</p>
    </td>
  </tr>
  <tr>
      <td width="45%"></td>
      <td align="center"><br><br>
          <?= $ibukota ?>, <?= formatTanggalIndonesia($tgl_st) ?><br>
          <?= ucfirst($status_jabatan_ttd) ?>, <br>
          <?php if (!empty($ttdDigital)): ?>
              <br>${ttd_pengirim}<br><br>
          <?php else: ?>
              <br><br><br><br>
          <?php endif; ?>
          <?= $nama_ttd ?>
      </td>
  </tr>
</table>
