<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = isset($periode);
    $status = $periode['status'] ?? 'draft';
    $canManagePayroll = in_array(session('level'), ['admin', 'super'], true);
?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f6fffb 0%, #edf9ff 100%);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small fw-semibold text-success mb-1">Workflow Penggajian</div>
                <h4 class="mb-1">
                    <i class="bi bi-calendar-plus"></i>
                    <?= $isEdit ? 'Edit' : 'Tambah' ?> Periode Penggajian
                </h4>
                <div class="text-muted">
                    Atur rentang periode dan jenis rekap yang akan digunakan saat monitoring.
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= site_url('admin/periode-penggajian') ?>" class="btn btn-outline-success">
                    <i class="bi bi-list-ul"></i> Daftar Periode
                </a>
                <a href="<?= site_url('admin/data-tunjangan') ?>" class="btn btn-outline-primary">
                    <i class="bi bi-cash-stack"></i> Data Tunjangan
                </a>
            </div>
        </div>
    </div>
</div>

<form method="post"
      action="<?= site_url('admin/periode-penggajian/save') ?>">
    <?= csrf_field() ?>

    <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= esc($periode['id']) ?>">
    <?php endif; ?>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">
            Informasi Periode
        </div>
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label">Label Periode</label>
                <input type="text"
                       name="periode_label"
                       class="form-control"
                       required
                       value="<?= esc($periode['periode_label'] ?? '') ?>"
                       <?= $status === 'dikunci' ? 'readonly' : '' ?>>
                <small class="text-muted">
                    Contoh: Tukin Januari 2026
                </small>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Mulai</label>
                    <input type="date"
                        name="tanggal_mulai"
                        class="form-control"
                        required
                        value="<?= esc($periode['tanggal_mulai'] ?? '') ?>"
                        <?= $status === 'dikunci' ? 'readonly' : '' ?>>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tanggal Selesai</label>
                    <input type="date"
                        name="tanggal_selesai"
                        class="form-control"
                        required
                        value="<?= esc($periode['tanggal_selesai'] ?? '') ?>"
                        <?= $status === 'dikunci' ? 'readonly' : '' ?>>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white fw-semibold">
            Opsi Rekap Periode
        </div>
        <div class="card-body">

            <!-- Rekap TUKIN -->
            <div class="form-check">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_rekap_tukin"
                       value="1"
                       <?= !empty($periode['is_rekap_tukin']) ? 'checked' : '' ?>
                       <?= ($status === 'aktif' && !empty($periode['is_rekap_tukin'])) ? 'disabled' : '' ?>
                       <?= ($status === 'dikunci') ? 'disabled' : '' ?>>
                <label class="form-check-label">
                    Rekap Tunjangan Kinerja (TUKIN)
                </label>
            </div>

            <!-- Rekap Uang Makan -->
            <div class="form-check mt-2">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_rekap_uang_makan"
                       value="1"
                       <?= !empty($periode['is_rekap_uang_makan']) ? 'checked' : '' ?>
                       <?= ($status === 'aktif' && !empty($periode['is_rekap_uang_makan'])) ? 'disabled' : '' ?>
                       <?= ($status === 'dikunci') ? 'disabled' : '' ?>>
                <label class="form-check-label">
                    Rekap Uang Makan
                </label>
            </div>

        </div>
    </div>

    <?php if ($status === 'aktif'): ?>
        <div class="alert alert-warning">
            ⚠️ Periode sudah <strong>aktif</strong>.<br>
            Jenis rekap yang sudah dipilih tidak dapat dinonaktifkan.
            Anda hanya dapat <strong>menambahkan</strong> jenis rekap baru.
        </div>
    <?php endif; ?>

    <?php if ($status === 'dikunci'): ?>
        <div class="alert alert-danger">
            🔒 Periode sudah <strong>dikunci</strong> dan tidak dapat diubah.
        </div>
    <?php endif; ?>

    <?php if (!$canManagePayroll): ?>
        <div class="alert alert-info">
            Mode baca saja. Perubahan data penggajian hanya dapat dilakukan oleh admin/super.
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= site_url('admin/periode-penggajian') ?>"
           class="btn btn-secondary">
            Kembali
        </a>

        <?php if ($canManagePayroll && $status !== 'dikunci'): ?>
            <button type="submit"
                    class="btn btn-success">
                Simpan Periode
            </button>
        <?php endif; ?>
    </div>

</form>

<?= $this->endSection() ?>
