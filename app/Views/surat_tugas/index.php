<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<!-- Judul dan Tombol Aksi -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">📝 Daftar Surat Tugas</h4>
  <div class="d-flex gap-2">
    <a href="<?= site_url('pengaturan-surattugas') ?>" class="btn btn-outline-secondary">
      <i class="bi bi-gear"></i> Pengaturan
    </a>
    <a href="<?= site_url('surattugas/create') ?>" class="btn btn-primary">
      <i class="bi bi-plus-circle"></i> Tambah Surat Tugas
    </a>
  </div>
</div>

<!-- Konten Utama -->
<div class="bg-light p-4 rounded">

  <!-- Tabel Data -->
  <div class="table-responsive">
    <table class="table table-striped table-hover table-sm align-middle">
      <thead class="table-light">
        <tr>
          <th width="5%">No</th>
          <th>Nomor</th>
          <th>Keperluan</th>
          <th>Tempat Tujuan</th>
          <th>Penandatangan</th>
          <th width="15%">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($suratTugas)): ?>
          <?php foreach ($suratTugas as $i => $st): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= esc($st['nomor']) ?></td>
              <td><?= esc($st['keperluan']) ?></td>
              <td>
                <?php foreach ($st['lokasi'] as $lok): ?>
                  <div>• <?= esc($lok['nama_lokasi']) ?></div>
                <?php endforeach ?>
              </td>
              <td><?= esc($st['nama_penandatangan']) ?></td>
              <td>
                <a href="<?= site_url('surattugas/view/' . $st['id']) ?>" class="btn btn-sm btn-outline-info">
                  <i class="bi bi-eye"></i>
                </a>
                <a href="<?= site_url('surattugas/cetak/' . $st['id']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                  <i class="bi bi-printer"></i>
                </a>
              </td>
            </tr>
          <?php endforeach ?>
        <?php else: ?>
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada data surat tugas.</td>
          </tr>
        <?php endif ?>
      </tbody>
    </table>
  </div>

</div>

<?= $this->endSection() ?>
