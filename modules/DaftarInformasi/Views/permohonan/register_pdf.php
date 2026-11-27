<h2 style="text-align:center;">REGISTER PERMOHONAN INFORMASI</h2>
<p style="text-align:center;">Periode <?= esc(formatTanggalIndonesia($tanggalAwal)) ?> s.d. <?= esc(formatTanggalIndonesia($tanggalAkhir)) ?></p>
<table border="1" cellpadding="4">
  <thead>
    <tr style="font-weight:bold;background-color:#d9eaf7;">
      <th width="5%">No</th>
      <th width="12%">No. Tiket</th>
      <th width="13%">Tanggal</th>
      <th width="16%">Nama Pemohon</th>
      <th width="16%">Email</th>
      <th width="10%">No. HP</th>
      <th width="20%">Informasi Diminta</th>
      <th width="8%">Status</th>
    </tr>
  </thead>
  <tbody>
    <?php if (!empty($items)): ?>
      <?php foreach ($items as $index => $item): ?>
        <tr>
          <td><?= $index + 1 ?></td>
          <td><?= esc($item['nomor_permohonan'] ?? '-') ?></td>
          <td><?= esc(!empty($item['created_at']) ? date('d-m-Y H:i', strtotime((string) $item['created_at'])) : '-') ?></td>
          <td><?= esc($item['nama_pemohon'] ?? '-') ?></td>
          <td><?= esc($item['email'] ?? '-') ?></td>
          <td><?= esc($item['no_hp'] ?? '-') ?></td>
          <td><?= esc($item['informasi_diminta'] ?? '-') ?></td>
          <td><?= esc($item['status'] ?? '-') ?></td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr><td colspan="8" style="text-align:center;">Tidak ada permohonan pada periode ini.</td></tr>
    <?php endif; ?>
  </tbody>
</table>
