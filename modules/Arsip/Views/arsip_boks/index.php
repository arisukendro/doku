<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .arsip-head {
    background: linear-gradient(135deg, #1f2937 0%, #374151 58%, #4b5563 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(31, 41, 55, 0.22);
  }
  .arsip-head-sub {
    color: rgba(255,255,255,.88);
  }
  tr.row-clickable {
    cursor: pointer;
  }
</style>

<div class="arsip-head mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="<?= site_url('arsip-boks') ?>" class="text-decoration-none text-white">
            <h5 class="mb-1">📦 Boks Arsip</h5>
            <small class="arsip-head-sub d-block">Kelola lokasi penyimpanan fisik arsip per unit</small>
        </a>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <button type="button"
                    class="btn btn-light"
                    data-bs-toggle="modal"
                    data-bs-target="#modalBoks">
                <i class="bi bi-plus-circle"></i>
                <span class="d-none d-md-inline">Baru</span>
            </button>
            <button type="button"
                    class="btn btn-outline-light"
                    data-bs-toggle="modal"
                    data-bs-target="#modalCetakBanyakLabel">
                <i class="bi bi-printer"></i>
                <span class="d-none d-md-inline">Label Boks</span>
            </button>
        </div>
    </div>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
    <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">
        <div class="col-md-7">
            <label class="form-label small text-muted mb-1">Kata kunci</label>
            <input type="text"
                   name="q"
                   class="form-control"
                   value="<?= esc($q ?? '') ?>"
                   placeholder="Cari boks / ruang / rak">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Unit Pengolah</label>
            <select name="unit_id" id="filter_unit_id" class="form-select select2">
                <option value="0">Semua Unit</option>
                <?php foreach (($unit ?? []) as $u): ?>
                    <option value="<?= (int) $u['id'] ?>" <?= (int) ($unitId ?? 0) === (int) $u['id'] ? 'selected' : '' ?>>
                        <?= esc(($u['singkatan'] ?? '') !== '' ? ($u['singkatan'] . ' - ' . $u['nama']) : $u['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-1 col-6">
            <button class="btn btn-secondary w-100">Cari</button>
        </div>
        <div class="col-md-1 col-6">
            <a href="<?= site_url('arsip-boks') ?>" class="btn btn-outline-secondary w-100">Reset</a>
        </div>
        </div>
    </form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
<table class="table table-striped table-hover align-middle mb-0">
<thead class="table-light">
<tr>
    <th width="60">#</th>
    <th>Boks</th>
    <th>Ruang</th>
    <th>Rak</th>
    <th>Unit Pengolah</th>
    <th>Catatan</th>
    <th width="150">Aksi</th>
</tr>
</thead>
<tbody>
<?php if (empty($data)): ?>
<tr>
    <td colspan="7" class="text-center text-muted">Tidak ada data</td>
</tr>
<?php else: ?>
<?php
  $currentPage = (int) (($pager ?? null) ? ($pager->getCurrentPage('boks') ?? 1) : 1);
  $perPage = (int) ($perPage ?? 15);
  $noStart = 1 + (($currentPage - 1) * $perPage);
?>
<?php foreach ($data as $i => $r): ?>
<tr>
    <td><?= $noStart + $i ?></td>
    <td><?= esc($r['boks']) ?></td>
    <td><?= esc($r['nama_ruang']) ?></td>
    <td><?= esc($r['kode_rak']) ?></td>
    <td>
      <?= esc($r['unit_nama'] ?? '-') ?>
      <small class="text-muted d-block"><?= esc($r['unit_singkatan'] ?? '-') ?></small>
    </td>
    <td><?= esc($r['catatan'] ?? '-') ?></td>
    <td class="text-center text-nowrap">
      <div class="btn-group btn-group-sm">
        <a href="<?= site_url('arsip-boks/detail/'.$r['id']) ?>" class="btn btn-outline-primary">
          <i class="bi bi-eye me-1"></i>Detil
        </a>
        <button type="button"
                class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                data-bs-toggle="dropdown"
                data-bs-popper-config='{"strategy":"fixed"}'
                aria-expanded="false">
          <span class="visually-hidden">Aksi lainnya</span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li>
            <button type="button"
                    class="dropdown-item"
                    title="Edit Boks"
                    data-bs-toggle="modal"
                    data-bs-target="#modalBoks"
                    data-id="<?= $r['id'] ?>"
                    data-boks="<?= esc($r['boks']) ?>"
                    data-unit="<?= $r['unit_pengolah'] ?>"
                    data-ruang="<?= esc($r['nama_ruang']) ?>"
                    data-rak="<?= esc($r['kode_rak']) ?>"
                    data-catatan="<?= esc($r['catatan']) ?>">
              <i class="bi bi-pencil me-2 text-warning"></i>Edit
            </button>
          </li>
          <li>
            <a href="<?= site_url('arsip-boks/delete/'.$r['id']) ?>"
               class="dropdown-item text-danger"
               title="Hapus"
               onclick="return confirm('Hapus boks ini?')">
              <i class="bi bi-trash me-2"></i>Hapus
            </a>
          </li>
        </ul>
      </div>
    </td>
</tr>
<?php endforeach ?>
<?php endif ?>
</tbody>
</table>
</div>

<?php if (isset($pager)): ?>
<div class="d-flex justify-content-between align-items-center mt-3">
  <?= $pager->links('boks', 'bootstrap') ?>
  <small class="text-muted">Total: <?= (int) $pager->getTotal('boks') ?> data</small>
</div>
<?php endif; ?>

<!-- ================= MODAL BOKS ================= -->
<div class="modal fade" id="modalBoks" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form action="<?= site_url('arsip-boks/store') ?>"
          method="post"
          id="formBoks"
          class="modal-content">

      <?= csrf_field() ?>
      <input type="hidden" name="id" id="boks-id">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalBoksTitle">Tambah Boks</h5>
        <button type="button" class="btn-close btn-close-white"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <?php if (session('errors')): ?>
          <div class="alert alert-danger">
            <?= implode('<br>', session('errors')) ?>
          </div>
        <?php endif ?>

        <div class="row g-3">

          <!-- UNIT PENGOLAH (WAJIB) -->
          <div class="col-md-12">
            <label class="form-label">Unit Pengolah</label>
            <select name="unit_pengolah"
                    id="unit_pengolah"
                    class="form-select select2"
                    required>
              <option value="">-- Pilih Unit --</option>
              <?php if (!empty($unit)): ?>
                    <?php foreach ($unit as $u): ?>
                        <option value="<?= $u['id'] ?>">
                            <?= esc($u['nama']) ?>
                        </option>
                    <?php endforeach ?>
                <?php endif ?>

            </select>
          </div>

          <div class="col-md-2">
            <label class="form-label">Nomor Boks</label>
            <input type="number"
                   min="1"
                   name="boks"
                   id="boks"
                   class="form-control"
                   required>
          </div>

          <div class="col-md-5">
            <label class="form-label">Nama Ruang</label>
            <input type="text"
                   name="nama_ruang"
                   id="nama_ruang"
                   class="form-control"
                   required>
          </div>

          <div class="col-md-5">
            <label class="form-label">Kode Rak</label>
            <input type="text"
                   name="kode_rak"
                   id="kode_rak"
                   class="form-control"
                   required>
          </div>

          <div class="col-md-12">
            <label class="form-label">Catatan</label>
            <textarea name="catatan"
                      id="catatanBoks"
                      class="form-control"></textarea>
          </div>

        </div>
      </div>

      <div class="modal-footer">
        <button type="button"
                class="btn btn-light"
                data-bs-dismiss="modal">
          Batal
        </button>
        <button type="submit" class="btn btn-primary">
          Simpan
        </button>
      </div>

    </form>
  </div>
</div>


<!-- ================= MODAL CETAK BANYAK LABEL ================= -->
<div class="modal fade" id="modalCetakBanyakLabel" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= site_url('arsip-boks/cetak-label-banyak') ?>"
          method="post"
          target="_blank"
          class="modal-content">
      <?= csrf_field() ?>

      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title">Label Boks</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <label class="form-label">Nomor Boks</label>
        <textarea name="nomor_boks"
                  class="form-control"
                  rows="4"
                  placeholder="Contoh: 40, 41, 42 atau pisahkan per baris"
                  required></textarea>
        <div class="form-text">
          Gunakan kertas A4 untuk mencetak (4 label/halaman)
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-printer"></i> Cetak
        </button>
      </div>
    </form>
  </div>
</div>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
        jQuery('#filter_unit_id').select2({
            width: '100%',
            placeholder: 'Semua Unit',
            allowClear: false
        });
    }

    const modalEl = document.getElementById('modalBoks');

    modalEl.addEventListener('show.bs.modal', function (event) {

        const button = event.relatedTarget;
        const unitSelect = $('#unit_pengolah');

        // destroy select2 jika sudah ada
        if (unitSelect.hasClass('select2-hidden-accessible')) {
            unitSelect.select2('destroy');
        }

        // reset field manual
        document.getElementById('boks-id').value = '';
        document.getElementById('boks').value = '';
        document.getElementById('nama_ruang').value = '';
        document.getElementById('kode_rak').value = '';
        document.getElementById('catatanBoks').value = '';

        let unitValue = '';

        if (button && button.dataset.id) {
            document.getElementById('modalBoksTitle').textContent = 'Edit Lokasi Boks';

            document.getElementById('boks-id').value    = button.dataset.id;
            document.getElementById('boks').value       = button.dataset.boks;
            document.getElementById('nama_ruang').value = button.dataset.ruang;
            document.getElementById('kode_rak').value   = button.dataset.rak;
            document.getElementById('catatanBoks').value =
                button.dataset.catatan ?? '';

            unitValue = button.dataset.unit ?? '';
        } else {
            document.getElementById('modalBoksTitle').textContent = 'Tambah Boks';
        }

        // set value sebelum init select2
        unitSelect.val(unitValue);

        // init select2 ulang
        unitSelect.select2({
            dropdownParent: $('#modalBoks'),
            width: '100%'
        });
    });

});
</script>
<?= $this->endSection() ?>
