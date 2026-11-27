<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div>
    <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f8fffa 0%, #edf8ff 100%);">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="text-uppercase small fw-semibold text-success mb-1">Manajemen Absensi</div>
                    <h4 class="mb-1">
                        <i class="bi bi-people-fill"></i> Pegawai Shift
                    </h4>
                    <div class="text-muted">
                        Edit penugasan shift pegawai dan rentang masa berlaku.
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= site_url('admin/pegawai-shift') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="post" action="<?= site_url('admin/pegawai-shift/update/' . $row['id']) ?>">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Pegawai</label>
                        <input type="text" class="form-control" value="<?= esc($row['pegawai_nama']) ?>" disabled>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Shift</label>
                        <select name="shift_id" class="form-select" required>
                            <?php foreach ($shifts as $s): ?>
                                <option value="<?= $s['id'] ?>" <?= $s['id'] == $row['shift_id'] ? 'selected' : '' ?>>
                                    <?= esc($s['nama_shift']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Berlaku Mulai</label>
                        <input type="date" name="berlaku_mulai" class="form-control" value="<?= esc($row['berlaku_mulai']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Berlaku Sampai</label>
                        <input type="date" name="berlaku_sampai" class="form-control" value="<?= esc($row['berlaku_sampai']) ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-3">
                    <button class="btn btn-primary">
                        <i class="bi bi-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
