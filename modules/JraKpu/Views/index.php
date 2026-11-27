<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sk-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
  }
  .sk-head h5 { margin: 0; font-weight: 700; }
  .sk-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="sk-head d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
  <div>
    <h5 class="me-auto mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-journal-text"></i>
      <span>Data JRA KPU</span>
    </h5>
    <small class="sk-head-sub">Master Jadwal Retensi Arsip (JRA) berdasarkan Peraturan KPU No 17 Tahun 2023</small>
  </div>
  <?php if (in_array(session('level'), ['admin', 'operator'])): ?>
  <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalForm">
    <i class="bi bi-plus-circle"></i> Baru
  </button>
  <?php endif ?>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-3">
        <label class="form-label small text-muted mb-1">Kode Level 1</label>
        <select name="kode_level_1" class="form-select">
          <option value="">Semua</option>
          <option value="I" <?= ($kode_level_1 ?? '') === 'I' ? 'selected' : '' ?>>I</option>
          <option value="II" <?= ($kode_level_1 ?? '') === 'II' ? 'selected' : '' ?>>II</option>
        </select>
      </div>
      <div class="col-12 col-md-3">
        <label class="form-label small text-muted mb-1">Nasib Akhir</label>
        <select name="nasib_akhir" class="form-select">
          <option value="">Semua</option>
          <option value="Permanen" <?= ($nasib_akhir ?? '') === 'Permanen' ? 'selected' : '' ?>>Permanen</option>
          <option value="Musnah" <?= ($nasib_akhir ?? '') === 'Musnah' ? 'selected' : '' ?>>Musnah</option>
        </select>
      </div>
      <div class="col-12 col-md-4">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text"
               name="q"
               value="<?= esc($q ?? '') ?>"
               class="form-control"
               placeholder="Cari kode, uraian, retensi, nasib akhir">
      </div>
      <div class="col-12 col-md-2 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i>
        </button>
        <a href="<?= site_url('jrakpu') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="bg-light fw-semibold text-secondary">
      <tr>
        <th class="px-3 py-2" style="width: 60px;">#</th>
        <th class="px-3 py-2" style="min-width: 180px;">Kode</th>
        <th class="px-3 py-2" style="min-width: 320px;">Uraian</th>
        <th class="px-3 py-2">Retensi Aktif</th>
        <th class="px-3 py-2">Retensi Inaktif</th>
        <th class="px-3 py-2">Nasib Akhir</th>
        <th class="px-3 py-2 text-center" style="width: 120px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1 + ($pager->getCurrentPage('jra') - 1) * $pager->getPerPage('jra'); ?>
      <?php if (!empty($jra)): ?>
        <?php foreach ($jra as $r): ?>
          <?php
            $kode = implode('.', array_filter([
              $r['kode_level_1'] ?? null,
              $r['kode_level_2'] ?? null,
              $r['kode_level_3'] ?? null,
              $r['kode_level_4'] ?? null,
            ], static fn ($v) => $v !== null && trim((string) $v) !== ''));
          ?>
          <tr>
            <td class="px-3"><?= $no++ ?></td>
            <td class="px-3"><?= esc($kode !== '' ? $kode : '-') ?></td>
            <td class="px-3"><?= esc($r['uraian'] ?? '-') ?></td>
            <td class="px-3"><?= esc($r['retensi_aktif'] ?? '-') ?></td>
            <td class="px-3"><?= esc($r['retensi_inaktif'] ?? '-') ?></td>
            <td class="px-3"><?= esc($r['nasib_akhir'] ?? '-') ?></td>
            <td class="px-3 text-center text-nowrap">
              <button class="btn btn-sm btn-outline-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#modalForm"
                      data-id="<?= $r['id'] ?>"
                      data-kode_level_1="<?= esc($r['kode_level_1'] ?? '') ?>"
                      data-kode_level_2="<?= esc($r['kode_level_2'] ?? '') ?>"
                      data-kode_level_3="<?= esc($r['kode_level_3'] ?? '') ?>"
                      data-kode_level_4="<?= esc($r['kode_level_4'] ?? '') ?>"
                      data-uraian="<?= esc($r['uraian'] ?? '') ?>"
                      data-retensi_aktif="<?= esc($r['retensi_aktif'] ?? '') ?>"
                      data-retensi_inaktif="<?= esc($r['retensi_inaktif'] ?? '') ?>"
                      data-nasib_akhir="<?= esc($r['nasib_akhir'] ?? '') ?>"
                      data-sumber="<?= esc($r['sumber'] ?? '') ?>">
                <i class="bi bi-pencil"></i>
              </button>
              <button class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalDelete"
                      data-id="<?= $r['id'] ?>"
                      data-nama="<?= esc(($kode !== '' ? $kode . ' - ' : '') . ($r['uraian'] ?? '-')) ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada data JRA KPU</td></tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
  <div><?= $pager->links('jra', 'bootstrap') ?></div>
  <div class="small text-muted">Total Data: <?= $pager->getTotal('jra') ?></div>
</div>

<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form method="post" action="<?= site_url('jrakpu/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="jra-id">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Form JRA KPU</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-3">
            <label class="form-label">Kode Level 1</label>
            <input type="text" name="kode_level_1" id="jra-kode-level-1" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Kode Level 2</label>
            <input type="text" name="kode_level_2" id="jra-kode-level-2" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Kode Level 3</label>
            <input type="text" name="kode_level_3" id="jra-kode-level-3" class="form-control">
          </div>
          <div class="col-md-3">
            <label class="form-label">Kode Level 4</label>
            <input type="text" name="kode_level_4" id="jra-kode-level-4" class="form-control">
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">Uraian</label>
          <textarea name="uraian" id="jra-uraian" class="form-control" rows="3"></textarea>
        </div>

        <div class="row g-3 mt-1">
          <div class="col-md-4">
            <label class="form-label">Retensi Aktif</label>
            <input type="text" name="retensi_aktif" id="jra-retensi-aktif" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Retensi Inaktif</label>
            <input type="text" name="retensi_inaktif" id="jra-retensi-inaktif" class="form-control">
          </div>
          <div class="col-md-4">
            <label class="form-label">Nasib Akhir</label>
            <input type="text" name="nasib_akhir" id="jra-nasib-akhir" class="form-control" placeholder="Permanen / Musnah">
          </div>
        </div>

        <div class="mt-3">
          <label class="form-label">Sumber</label>
          <input type="text" name="sumber" id="jra-sumber" class="form-control" value="Peraturan KPU No 17 Tahun 2023">
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="formDelete" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus data berikut?</p>
        <div class="alert alert-light border text-center">
          <strong id="delete-nama">-</strong>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus</button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  const modal = document.getElementById('modalForm');
  modal.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');

    modal.querySelector('#jra-id').value = id || '';
    modal.querySelector('#jra-kode-level-1').value = button.getAttribute('data-kode_level_1') || '';
    modal.querySelector('#jra-kode-level-2').value = button.getAttribute('data-kode_level_2') || '';
    modal.querySelector('#jra-kode-level-3').value = button.getAttribute('data-kode_level_3') || '';
    modal.querySelector('#jra-kode-level-4').value = button.getAttribute('data-kode_level_4') || '';
    modal.querySelector('#jra-uraian').value = button.getAttribute('data-uraian') || '';
    modal.querySelector('#jra-retensi-aktif').value = button.getAttribute('data-retensi_aktif') || '';
    modal.querySelector('#jra-retensi-inaktif').value = button.getAttribute('data-retensi_inaktif') || '';
    modal.querySelector('#jra-nasib-akhir').value = button.getAttribute('data-nasib_akhir') || '';
    modal.querySelector('#jra-sumber').value = button.getAttribute('data-sumber') || 'Peraturan KPU No 17 Tahun 2023';

    modal.querySelector('.modal-title').textContent = id ? 'Edit JRA KPU' : 'Tambah JRA KPU';
  });

  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute('data-id');
    const nama = button.getAttribute('data-nama');

    modalDelete.querySelector('#delete-nama').textContent = nama;
    modalDelete.querySelector('#formDelete').action = "<?= site_url('jrakpu/delete') ?>/" + id;
  });
</script>
<?= $this->endSection() ?>
