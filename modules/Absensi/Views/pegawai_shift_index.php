<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="page-header d-flex justify-content-between align-items-center mb-3">
    <div class="mb-2 fw-bold text-muted">Pengaturan Shift Pegawai</div>
    <button class="btn btn-outline-primary btn-sm " data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Tambah
    </button>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Pegawai</th>
                        <th>Shift</th>
                        <th>Berlaku Mulai</th>
                        <th>Berlaku Sampai</th>
                        <th class="text-center" style="width:130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($list)): ?>
                    <?php foreach ($list as $r): ?>
                    <tr>
                        <td><?= esc($r['nama_pegawai'] ?? ($r['pegawai_id'] ?? '')) ?></td>
                        <td><?= esc($r['nama_shift'] ?? '') ?></td>
                        <td><?= esc($r['berlaku_mulai'] ?? '') ?></td>
                        <td><?= esc($r['berlaku_sampai'] ?? '') ?></td>

                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalEdit<?= $r['id'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <a href="<?= site_url('admin/pegawai-shift/delete/'.$r['id']) ?>"
                               onclick="return confirm('Hapus shift ini?')"
                               class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Tidak ada data shift pegawai.
                        </td>
                    </tr>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="post" action="<?= base_url('admin/pegawai-shift/store') ?>">
            <?= csrf_field() ?>

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Tambah Shift Pegawai</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pegawai</label>
                    <select name="pegawai_id" class="form-control select2" required>
                        <option value="">-- Pilih Pegawai --</option>
                        <?php foreach ($pegawais as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Shift</label>
                    <select name="shift_id" class="form-control" required>
                        <option value="">-- Pilih Shift --</option>
                        <?php foreach ($shifts as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= esc($s['nama_shift']) ?></option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="row g-2">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">Berlaku Mulai</label>
                      <input type="date" name="berlaku_mulai" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">Berlaku Sampai</label>
                      <input type="date" name="berlaku_sampai" class="form-control">
                    </div>
                  </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>
<!-- END MODAL TAMBAH -->

<!-- MODAL EDIT (per row) -->
<?php if (!empty($list)): foreach ($list as $r): ?>
<div class="modal fade" id="modalEdit<?= $r['id'] ?>" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="post" action="<?= base_url('admin/pegawai-shift/update/'.$r['id']) ?>">
            <?= csrf_field() ?>

            <div class="modal-header bg-warning">
                <h5 class="modal-title">Edit Shift Pegawai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pegawai</label>
                    <select name="pegawai_id" class="form-control select2-modal">
                        <option value="">-- Pilih Pegawai --</option>
                        <?php foreach ($pegawais as $p): ?>
                        <option value="<?= $p['id'] ?>" <?= ($r['pegawai_id'] == $p['id']) ? 'selected' : '' ?>>
                            <?= esc($p['nama']) ?>
                        </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Shift</label>
                    <select name="shift_id" class="form-control" required>
                        <option value="">-- Pilih Shift --</option>
                        <?php foreach ($shifts as $s): ?>
                        <option value="<?= $s['id'] ?>" <?= ($r['shift_id'] == $s['id']) ? 'selected' : '' ?>>
                            <?= esc($s['nama_shift']) ?>
                        </option>
                        <?php endforeach ?>
                    </select>
                </div>

                <div class="row g-2">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">Berlaku Mulai</label>
                      <input type="date" name="berlaku_mulai" value="<?= esc($r['berlaku_mulai']) ?>" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">Berlaku Sampai</label>
                      <input type="date" name="berlaku_sampai" value="<?= esc($r['berlaku_sampai']) ?>" class="form-control">
                    </div>
                  </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; endif; ?>
<!-- END MODAL EDIT -->

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  // Initialize select2 for any select inside modal, using its modal as dropdownParent
  document.querySelectorAll('.select2-modal').forEach(function(el){
    // find the parent modal element
    var modal = el.closest('.modal');
    // jQuery + Select2 initialization
    $(el).select2({
      dropdownParent: modal ? $(modal) : $(document.body)
    });
  });
});
</script>
<?= $this->endSection() ?>
