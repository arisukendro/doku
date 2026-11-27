<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
$isEdit = isset($mode) && $mode === 'edit';
?>

<div class="page-header mb-3">
    <h5>
        <?= $isEdit ? '✏️ Edit Sisa Cuti' : '➕ Input Manual Sisa Cuti' ?>
    </h5>
</div>

<form method="post"
      action="<?= $isEdit
        ? site_url('admin/sisa-cuti/update/' . $row['id'])
        : site_url('admin/sisa-cuti/save') ?>"
      class="card">

    <?= csrf_field() ?>

    <div class="card-body">

        <!-- PEGAWAI -->
        <div class="row mb-3">
            <label class="col-md-3 col-form-label">Pegawai</label>
            <div class="col-md-6">
                <?php if ($isEdit): ?>
                    <input type="text"
                           class="form-control"
                           value="<?= esc($row['nama']) ?>"
                           readonly>
                <?php else: ?>
                    <select name="pegawai_id" class="form-select" required>
                        <option value="">-- Pilih Pegawai --</option>
                        <?php foreach ($pegawai as $p): ?>
                            <option value="<?= $p['id'] ?>">
                                <?= esc($p['nama']) ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                <?php endif ?>
            </div>
        </div>

        <!-- TAHUN -->
        <div class="row mb-3">
            <label class="col-md-3 col-form-label">Tahun</label>
            <div class="col-md-3">
                <input type="number"
                       name="tahun"
                       class="form-control"
                       value="<?= $isEdit ? $row['tahun'] : $tahunSekarang ?>"
                       <?= $isEdit ? 'readonly' : '' ?>
                       required>
            </div>
        </div>

        <!-- HAK CUTI -->
        <div class="row mb-3">
            <label class="col-md-3 col-form-label">Hak Cuti</label>
            <div class="col-md-3">
                <input type="number"
                       name="hak_cuti"
                       class="form-control"
                       min="0"
                       value="<?= $isEdit ? $row['hak_cuti'] : 12 ?>"
                       required>
            </div>
        </div>

        <!-- TERPAKAI -->
        <div class="row mb-3">
            <label class="col-md-3 col-form-label">Terpakai</label>
            <div class="col-md-3">
                <input type="number"
                       name="terpakai"
                       class="form-control"
                       min="0"
                       value="<?= $isEdit ? $row['terpakai'] : 0 ?>"
                       required>
            </div>
        </div>

        <!-- INFO -->
        <div class="alert alert-info small">
            <strong>Catatan:</strong><br>
            - Nilai <b>sisa cuti</b> akan dihitung otomatis (Hak − Terpakai).<br>
            - Pegawai dan tahun <b>tidak dapat diubah</b> saat edit.
        </div>

    </div>

    <div class="card-footer d-flex justify-content-between">
        <a href="<?= site_url('admin/sisa-cuti') ?>" class="btn btn-secondary">
            ⬅️ Kembali
        </a>
        <button type="submit" class="btn btn-primary">
            💾 Simpan
        </button>
    </div>

</form>

<?= $this->endSection() ?>
