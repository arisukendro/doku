<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php helper('pegawai'); ?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h5 class="mb-0">👤 Daftar Pegawai</h5>
  <div class="d-flex gap-2">
    <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
      <a href="<?= site_url('pegawai/form') ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Tambah
      </a>
      <a href="<?= site_url('pegawai/import') ?>" class="btn btn-outline-primary">
        📥 Impor Data
      </a>
    <?php endif ?>
  </div>
</div>

<!-- Filter -->
<!-- Tombol toggle hanya muncul di mobile -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<!-- FILTER CONTENT -->
<div class="filter-content">
<form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
  <div class="row g-2">
    <div class="col-md-4">
      <input type="text" name="keyword" class="form-control"
      placeholder="Cari nama pegawai..."
        value="<?= esc($request->getGet('keyword')) ?>">
      </div>
      
      <div class="col-md-2">
        <select name="kelompok" class="form-select">
          <option value="">– Kelompok –</option>
          <option value="komisioner" <?= $request->getGet('kelompok') === 'komisioner' ? 'selected' : '' ?>>Komisioner</option>
          <option value="sekretariat" <?= $request->getGet('kelompok') === 'sekretariat' ? 'selected' : '' ?>>Sekretariat</option>
        </select>
      </div>
      
      <div class="col-md-3">
      <select name="jenis" class="form-select">
        <option value="">– Status Pegawai –</option>
        <option value="PNS" <?= $request->getGet('jenis') === 'PNS' ? 'selected' : '' ?>>PNS</option>
        <option value="PPPK" <?= $request->getGet('jenis') === 'PPPK' ? 'selected' : '' ?>>PPPK</option>
        <option value="Tenaga Pendukung" <?= $request->getGet('jenis') === 'Tenaga Pendukung' ? 'selected' : '' ?>>Tenaga Pendukung</option>
        <option value="Magang" <?= $request->getGet('jenis') === 'Magang' ? 'selected' : '' ?>>Magang</option>
      </select>
    </div>
    
    <div class="col-md-3 d-flex gap-2">
      <button class="btn btn-outline-secondary w-100" type="submit">
        <i class="bi bi-search"></i> Cari
      </button>
      <a href="<?= site_url('pegawai') ?>" class="btn btn-outline-danger w-100">
        Reset
      </a>
    </div>
  </div>
</form>
  
  </div>

  <div class="bg-light p-4 rounded">
  <!-- Tabel -->
  <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th width="5%">#</th>
          <th width="25%">Nama</th>
          <th width="25%">Jabatan</th>
          <th width="25%">Unit / Bagian</th>
          <th width="20%" class="text-center">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pegawai)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted">Tidak ada data pegawai</td>
          </tr>
        <?php else: ?>
          <?php $no = 1 + ($pager->getCurrentPage('pegawai') - 1) * $pager->getPerPage('pegawai'); ?>
          <?php foreach ($pegawai as $p): ?>
            <?php
              $warnaBadge = [
                'sekretariat' => 'success',
                'komisioner'  => 'danger',
              ];
              $warna = $warnaBadge[$p['kelompok']] ?? 'secondary';
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <div class=""><?= esc(nama_lengkap_pegawai($p)) ?></div>
                <small class="text-muted"><?= esc($p['nip'] ?: '-') ?></small>
              </td>
              <td><?= esc($p['nama_jabatan'] ?? '-') ?></td>
              <td>
                <?= esc($p['nama_unit'] ?? '-') ?>
                <span class="badge bg-<?= $warna ?> ms-1"><?= ucfirst($p['kelompok'] ?? '-') ?></span>
              </td>
              <td class="text-center">
                <a href="<?= site_url('admin/pegawai/detil/' . $p['id']) ?>" 
                   class="btn btn-sm btn-outline-primary" 
                   title="Lihat Detail">
                  <i class="bi bi-eye"></i>
                </a>

                <?php if (in_array(session('level'), ['admin', 'operator']) || $p['id'] == session('pegawai_id')): ?>
                <a href="<?= site_url('admin/pegawai/form/' . $p['id']) ?>" 
                   class="btn btn-sm btn-outline-warning"
                   title="Edit Data">
                  <i class="bi bi-pencil"></i>
                </a>
                <?php endif ?>

                <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
                <button class="btn btn-sm btn-outline-danger btnHapusPegawai"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHapusPegawai"
                        data-id="<?= $p['id'] ?>"
                        data-nama="<?= esc(nama_lengkap_pegawai($p)) ?>"
                        title="Nonaktifkan Pegawai">
                  <i class="bi bi-person-x"></i>
                </button>
                <?php endif ?>
              </td>
            </tr>
          <?php endforeach ?>
        <?php endif ?>
      </tbody>
    </table>
  </div>

  <div class="mt-3">
    <?= $pager->links('pegawai', 'bootstrap') ?>
  </div>
</div>

<!-- Modal Hapus Pegawai -->
<div class="modal fade" id="modalHapusPegawai" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="" class="modal-content" id="formHapusPegawai">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title">Nonaktifkan Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Pegawai akan dinonaktifkan (bukan dihapus) agar histori tetap tersimpan:</p>
        <div class="fw-bold" id="namaPegawai"></div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-danger">Nonaktifkan</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  const modal = document.getElementById('modalHapusPegawai');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    document.getElementById('namaPegawai').textContent = nama;
    document.getElementById('formHapusPegawai').action = `<?= site_url('admin/pegawai/delete') ?>/${id}`;
  });
</script>
<?= $this->endSection() ?>
