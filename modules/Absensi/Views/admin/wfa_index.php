<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
$flashSuccess = session('success');
$flashError = session('error');
$canManageWfa = in_array(session('level'), ['admin', 'super'], true);
?>

<style>
  .wfa-hero {
    background: linear-gradient(135deg, #0b4d8f 0%, #1671c3 58%, #65b8ff 100%);
    color: #fff;
    border-radius: 16px;
    padding: 1rem 1.1rem;
    box-shadow: 0 12px 24px rgba(11, 77, 143, .18);
  }
  .wfa-card {
    background: #fff;
    border: 1px solid #dde7f2;
    border-radius: 14px;
    box-shadow: 0 .35rem .9rem rgba(15, 23, 42, .05);
  }
  .wfa-status {
    font-size: .78rem;
    text-transform: uppercase;
    letter-spacing: .04em;
    font-weight: 700;
  }
</style>

<div class="wfa-hero mb-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
  <div>
    <h5 class="mb-1">Jadwal WFA</h5>
    <div class="small opacity-75">Kelola jadwal WFA per rentang tanggal dan lihat daftar pegawai yang sedang atau akan WFA.</div>
  </div>
  <div class="d-flex gap-2">
  <?php if ($canManageWfa && $canPersistWfaSchedule): ?>
      <button type="button" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambahWfa">
        <i class="bi bi-plus-circle"></i> Tambah WFA
      </button>
    <?php endif; ?>
  </div>
</div>


<?php if (!$canPersistWfaSchedule): ?>
  <div class="alert alert-warning">
    Tabel `jadwal_wfa` belum tersedia. Jalankan migrasi atau import SQL terlebih dahulu.
  </div>
<?php else: ?>
  <div class="wfa-card p-3 mb-3">
    <form method="get" action="<?= site_url('admin/absensi/wfa') ?>" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Pegawai</label>
        <select name="pegawai_id" class="form-select select2" onchange="this.form.submit()">
          <option value="0">Semua Pegawai</option>
          <?php foreach ($pegawaiList as $pegawai): ?>
            <option value="<?= (int) $pegawai['id'] ?>" <?= (int) $filterPegawai === (int) $pegawai['id'] ? 'selected' : '' ?>>
              <?= esc($pegawai['nama']) ?><?= !empty($pegawai['nama_jabatan']) ? ' (' . esc($pegawai['nama_jabatan']) . ')' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select" onchange="this.form.submit()">
          <option value="aktif" <?= $statusFilter === 'aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="akan_datang" <?= $statusFilter === 'akan_datang' ? 'selected' : '' ?>>Akan Datang</option>
          <option value="selesai" <?= $statusFilter === 'selesai' ? 'selected' : '' ?>>Selesai</option>
          <option value="semua" <?= $statusFilter === 'semua' ? 'selected' : '' ?>>Semua</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="form-label">Tanggal Referensi</label>
        <input type="date" name="tanggal_ref" class="form-control" value="<?= esc($tanggalReferensi) ?>" onchange="this.form.submit()">
      </div>
      <div class="col-md-2">
        <a href="<?= site_url('admin/absensi/wfa') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </form>
  </div>

  <div class="wfa-card p-3">
    <div class="table-responsive">
      <table class="table table-striped align-middle mb-0">
        <thead class="table-light text-center">
          <tr>
            <th width="60">No</th>
            <th>Pegawai</th>
            <th>Periode WFA</th>
            <th>Catatan</th>
            <th>Status</th>
            <?php if ($canManageWfa): ?>
              <th width="90">Aksi</th>
            <?php endif; ?>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($wfaRows)): ?>
            <?php $no = 1 + (20 * (($pager->getCurrentPage('wfa') ?? 1) - 1)); ?>
            <?php foreach ($wfaRows as $row): ?>
              <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td>
                  <div class="fw-semibold"><?= esc($row['nama'] ?? '-') ?></div>
                  <div class="small text-muted">
                    <?= esc($row['nama_jabatan'] ?? '-') ?><?= !empty($row['singkatan_unit']) ? ' - ' . esc($row['singkatan_unit']) : '' ?>
                  </div>
                </td>
                <td class="text-center">
                  <div><?= esc(tanggal_indonesia($row['tanggal_mulai'])) ?></div>
                  <div class="small text-muted">
                    s/d <?= esc(tanggal_indonesia($row['tanggal_sampai'] ?: $row['tanggal_mulai'])) ?>
                  </div>
                </td>
                <td><?= esc($row['catatan'] ?? '-') ?></td>
                <td class="text-center">
                  <?php
                    $status = $row['status_wfa'] ?? 'aktif';
                    $statusClass = $status === 'aktif' ? 'text-bg-success' : ($status === 'akan_datang' ? 'text-bg-info' : 'text-bg-secondary');
                    $statusLabel = $status === 'aktif' ? 'Aktif' : ($status === 'akan_datang' ? 'Akan Datang' : 'Selesai');
                  ?>
                  <span class="badge <?= esc($statusClass) ?> wfa-status"><?= esc($statusLabel) ?></span>
                </td>
                <?php if ($canManageWfa): ?>
                  <td class="text-center">
                    <form method="post" action="<?= site_url('admin/absensi/wfa/delete/' . (int) $row['id']) ?>" onsubmit="return confirm('Hapus jadwal WFA ini?')">
                      <?= csrf_field() ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="<?= $canManageWfa ? '6' : '5' ?>" class="text-center text-muted py-4">Belum ada jadwal WFA.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <?php if ($pager): ?>
      <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div>
          <?= $pager->links('wfa', 'bootstrap') ?>
        </div>
        <div class="small text-muted">
          Total Data: <?= (int) $pager->getTotal('wfa') ?>
        </div>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($canManageWfa): ?>
    <div class="modal fade" id="modalTambahWfa" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <form method="post" action="<?= site_url('admin/absensi/wfa/store') ?>" class="modal-content">
          <?= csrf_field() ?>
          <div class="modal-header">
            <h5 class="modal-title">Tambah Jadwal WFA</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-12">
                <div class="d-flex align-items-center justify-content-between mb-1">
                  <label class="form-label mb-0">Pilih Pegawai</label>
                  <button type="button" class="btn btn-sm btn-outline-secondary" id="btnWfaPageSelectAll">Pilih semua</button>
                </div>
                <select name="pegawai_ids[]" id="wfaPagePegawaiSelect" class="form-select select2" multiple required data-placeholder="Pilih beberapa pegawai">
                  <?php foreach ($pegawaiList as $pegawai): ?>
                    <option value="<?= (int) $pegawai['id'] ?>">
                      <?= esc($pegawai['nama']) ?><?= !empty($pegawai['nama_jabatan']) ? ' (' . esc($pegawai['nama_jabatan']) . ')' : '' ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="<?= esc($tanggalReferensi) ?>" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Tanggal Sampai</label>
                <input type="date" name="tanggal_sampai" class="form-control" value="<?= esc($tanggalReferensi) ?>" required>
              </div>
              <div class="col-12">
                <label class="form-label">Catatan</label>
                <input type="text" name="catatan" class="form-control" placeholder="Contoh: WFA agenda luar kantor">
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>

    <script>
      const btnWfaPageSelectAll = document.getElementById('btnWfaPageSelectAll');
      const wfaPagePegawaiSelect = document.getElementById('wfaPagePegawaiSelect');

      if (btnWfaPageSelectAll && wfaPagePegawaiSelect) {
        btnWfaPageSelectAll.addEventListener('click', function () {
          for (let i = 0; i < wfaPagePegawaiSelect.options.length; i++) {
            wfaPagePegawaiSelect.options[i].selected = true;
          }
          if (window.jQuery && jQuery.fn && jQuery.fn.select2) {
            window.jQuery(wfaPagePegawaiSelect).trigger('change');
          }
        });
      }
    </script>
  <?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>
