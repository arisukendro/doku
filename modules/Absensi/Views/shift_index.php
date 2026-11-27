<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="container mt-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Daftar Shift</h4>
    <a  href="<?= base_url('/admin/shifts/create') ?>" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Baru</a>
  </div>
  
  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Shift</th>
        <th>Jam Masuk</th>
        <th>Jam Pulang</th>
        <th>Lintas Hari</th>
        <th>Toleransi (Masuk/Pulang)</th>
        <th>Hari Khusus</th>
        <th>Keterangan</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($shifts as $s): ?>
        <tr>
          <td><?= $s['id'] ?></td>
          <td><?= esc($s['nama_shift']) ?></td>
          <td><?= $s['jam_masuk'] ?></td>
          <td><?= $s['jam_pulang'] ?></td>
          <td><?= $s['lintas_hari'] ? 'Ya' : '-' ?></td>
          <td><?= $s['toleransi_masuk'] ?> / <?= $s['toleransi_pulang'] ?> menit</td>
          <td><?= $s['hari_khusus'] ?? '-' ?></td>
          <td><?= esc($s['keterangan']) ?></td>
          <td>
            <a href="<?= base_url("/admin/absensi/shifts/edit/{$s['id']}") ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="<?= base_url("/admin/absensi/shifts/delete/{$s['id']}") ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus shift ini?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if(empty($shifts)): ?>
        <tr><td colspan="9" class="text-center">Belum ada shift.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<?= $this->endSection() ?>
