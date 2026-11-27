<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePayroll = in_array(session('level'), ['admin', 'super'], true); ?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f6fffb 0%, #edf9ff 100%);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small fw-semibold text-success mb-1">Monitoring Penggajian</div>
                <h4 class="mb-1">
                    <i class="bi bi-clipboard-data"></i> Monitoring Periode
                </h4>
                <div class="text-muted">
                    Pantau generate rekap Kehadiran, TUKIN, dan Uang Makan dalam satu periode.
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

<!-- =====================
     INFO PERIODE
===================== -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <div class="row g-3 align-items-center">
            <div class="col-md-5">
                <div class="text-muted small">Periode</div>
                <div class="fw-semibold fs-5"><?= esc($periode['periode_label']) ?></div>
            </div>
            <div class="col-md-4">
                <div class="text-muted small">Tanggal</div>
                <div>
                    <?= formatTanggalIndonesia(esc($periode['tanggal_mulai'])) ?>
                    s/d
                    <?= formatTanggalIndonesia(esc($periode['tanggal_selesai'])) ?>
                </div>
            </div>
            <div class="col-md-3">
                <div class="text-muted small">Status Periode</div>
                <div>
                    <?php if ($periode['status'] === 'draft'): ?>
                        <span class="badge bg-secondary">Draft</span>
                    <?php elseif ($periode['status'] === 'aktif'): ?>
                        <span class="badge bg-info">Aktif</span>
                    <?php else: ?>
                        <span class="badge bg-success">Dikunci</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =====================
     KARTU REKAP
===================== -->
<div class="row">

    <!-- =====================
         REKAP KEHADIRAN
    ===================== -->
    <div class="col-md-4 mb-3">
        <div class="card h-100 border-primary">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Rekap Kehadiran</h5>
                <p class="card-text flex-grow-1">
                    Snapshot kehadiran pegawai (hadir, cuti, SPD, alpa).
                </p>

                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($canManagePayroll && $periode['status'] !== 'dikunci'): ?>
                        <button type="button"
                                class="btn btn-outline-primary btn-sm"
                                onclick="openGenerateKehadiranModal()">
                            Generate Kehadiran
                        </button>
                    <?php endif; ?>

                    <a href="<?= site_url(
                            'admin/periode-penggajian/monitoring/' .
                            $periode['id'] . '/kehadiran'
                        ) ?>"
                       class="btn btn-primary btn-sm">
                        Lihat Rekap
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ======================
     MODAL GENERATE KEHADIRAN
    ====================== -->
    <div class="modal fade" id="modalGenerateKehadiran" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

        <div class="modal-header bg-warning">
            <h5 class="modal-title">
                Konfirmasi Generate Kehadiran
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <form method="post"
                action="<?= site_url(
                    'admin/periode-penggajian/monitoring/' .
                    $periode['id'] . '/kehadiran/generate'
                ) ?>">
            <?= csrf_field() ?>

            <div class="modal-body">

                <div class="alert alert-warning">
                    <strong>Perhatian!</strong><br>
                    Generate kehadiran akan:
                    <ul class="mb-0">
                        <li>Menghapus seluruh snapshot kehadiran lama</li>
                        <li>Menghapus seluruh koreksi kehadiran</li>
                        <li>Tidak mempengaruhi TUKIN dan Uang Makan</li>
                    </ul>
                </div>

                <!-- PILIH JABATAN -->
                <div class="mb-3">
                    <label class="form-label">
                        Jabatan Pegawai (opsional)
                    </label>
                    <select name="jabatan_ids[]"
                            class="form-select select2"
                            multiple>
                        <?php foreach ($jabatanList as $j): ?>
                            <option value="<?= $j['id'] ?>">
                                <?= esc($j['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text">
                        Kosongkan untuk generate semua pegawai
                    </div>
                </div>

                <!-- CHECKBOX KONFIRMASI -->
                <div class="form-check">
                    <input class="form-check-input"
                        type="checkbox"
                        id="confirmGenerateKehadiran">
                    <label class="form-check-label">
                        Saya memahami bahwa data lama akan dihapus
                    </label>
                </div>

            </div>

            <div class="modal-footer">
                <button type="submit"
                        class="btn btn-danger"
                        id="btnGenerateKehadiran"
                        disabled>
                    Ya, Generate Kehadiran
                </button>
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Batal
                </button>
            </div>
        </form>

        </div>
    </div>
    </div>


    <!-- =====================
         REKAP TUKIN
    ===================== -->
    <?php if (!empty($periode['is_rekap_tukin'])): ?>
    <div class="col-md-4 mb-3">
        <div class="card h-100 border-success">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Rekap TUKIN</h5>
                <p class="card-text flex-grow-1">
                    Tunjangan kinerja berdasarkan snapshot kehadiran.
                    <br>
                    <small class="text-muted">
                        Data yang digenerate hanya untuk pegawai yang terdaftar di master data tunjangan.
                    </small>
                </p>

                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($canManagePayroll && $periode['status'] !== 'dikunci'): ?>
                    <button type="button"
                            class="btn btn-outline-success btn-sm"
                            onclick="openGenerateTukinModal()">
                        Generate TUKIN
                    </button>
                    <?php endif; ?>

                    <a href="<?= site_url(
                            'admin/periode-penggajian/monitoring/' .
                            $periode['id'] . '/tukin'
                        ) ?>"
                       class="btn btn-success btn-sm">
                        Lihat Rekap
                    </a>

                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- =====================
         REKAP UANG MAKAN
    ===================== -->
    <?php if (!empty($periode['is_rekap_uang_makan'])): ?>
    <div class="col-md-4 mb-3">
        <div class="card h-100 border-warning">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">Rekap Uang Makan</h5>
                <p class="card-text flex-grow-1">
                    Perhitungan uang makan dari snapshot kehadiran.
                     <br>
                    <small class="text-muted">
                        Data yang digenerate hanya untuk pegawai yang terdaftar di master data tunjangan.
                    </small>
                </p>

                <div class="d-flex gap-2 flex-wrap">
                    <?php if ($canManagePayroll && $periode['status'] !== 'dikunci'): ?>
                    <button type="button"
                            class="btn btn-warning btn-sm"
                            onclick="openGenerateUangMakanModal()">
                        Generate Uang Makan
                    </button>
                    <?php endif; ?>

                    <a href="<?= site_url(
                            'admin/periode-penggajian/monitoring/' .
                            $periode['id'] . '/uang-makan'
                        ) ?>"
                       class="btn btn-outline-warning btn-sm">
                        Lihat Rekap
                    </a>

                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php if ($canManagePayroll): ?>
<!-- ======================
 MODAL GENERATE TUKIN
====================== -->
<div class="modal fade" id="modalGenerateTukin" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">Konfirmasi Generate TUKIN</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="post"
                  action="<?= site_url(
                      'admin/periode-penggajian/monitoring/' .
                      $periode['id'] . '/tukin/generate'
                  ) ?>">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Perhatian!</strong><br>
                        Generate TUKIN akan:
                        <ul class="mb-0">
                            <li>Menghapus seluruh snapshot TUKIN lama</li>
                            <li>Menghapus seluruh koreksi TUKIN yang sudah dibuat</li>
                            <li>Menghitung ulang dari snapshot kehadiran terbaru</li>
                        </ul>
                    </div>
                    <div class="alert alert-info mb-0">
                        Pastikan master data tunjangan pegawai sudah sesuai sebelum melakukan generate.
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="confirmGenerateTukin">
                        <label class="form-check-label" for="confirmGenerateTukin">
                            Saya memahami bahwa data TUKIN lama akan ditimpa.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-success"
                            id="btnGenerateTukin"
                            disabled>
                        Ya, Generate TUKIN
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ======================
 MODAL GENERATE UANG MAKAN
====================== -->
<div class="modal fade" id="modalGenerateUangMakan" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">Konfirmasi Generate Uang Makan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post"
                  action="<?= site_url(
                      'admin/periode-penggajian/monitoring/' .
                      $periode['id'] . '/uang-makan/generate'
                  ) ?>">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Perhatian!</strong><br>
                        Generate Uang Makan akan:
                        <ul class="mb-0">
                            <li>Menghapus seluruh snapshot uang makan lama</li>
                            <li>Menghapus seluruh koreksi uang makan yang sudah dibuat</li>
                            <li>Menghitung ulang berdasarkan snapshot kehadiran terbaru</li>
                        </ul>
                    </div>
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="confirmGenerateUangMakan">
                        <label class="form-check-label" for="confirmGenerateUangMakan">
                            Saya memahami bahwa data uang makan lama akan ditimpa.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-warning"
                            id="btnGenerateUangMakan"
                            disabled>
                        Ya, Generate Uang Makan
                    </button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- =====================
     FINALISASI
===================== -->
<?php if ($canManagePayroll && $periode['status'] === 'aktif'): ?>
<div class="card border-0 shadow-sm mt-2">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="fw-semibold">Finalisasi Periode</div>
            <small class="text-muted">Gunakan setelah seluruh rekap sudah valid dan tidak perlu perubahan lagi.</small>
        </div>
        <form method="post"
              action="<?= site_url(
                  'admin/periode-penggajian/finalisasi/' . $periode['id']
              ) ?>"
              onsubmit="return confirm(
                  'Finalisasi akan mengunci periode ini. Lanjutkan?'
              )">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-success">
                Finalisasi & Kunci Periode
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<?php if (!$canManagePayroll): ?>
<div class="alert alert-info mt-2 mb-0">
    Mode baca saja. Perubahan data penggajian hanya dapat dilakukan oleh admin/super.
</div>
<?php endif; ?>

<div class="mt-3">
    <a href="<?= site_url('admin/periode-penggajian') ?>"
       class="btn btn-outline-secondary">
        ← Kembali ke daftar periode
    </a>
</div>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
function openGenerateKehadiranModal() {
    const modal = new bootstrap.Modal(
        document.getElementById('modalGenerateKehadiran')
    );

    modal.show();

    setTimeout(() => {
        $('#modalGenerateKehadiran .select2').select2({
            dropdownParent: $('#modalGenerateKehadiran')
        });
    }, 100);
}

function openGenerateTukinModal() {
    const modal = new bootstrap.Modal(
        document.getElementById('modalGenerateTukin')
    );
    modal.show();
}

function openGenerateUangMakanModal() {
    const modal = new bootstrap.Modal(
        document.getElementById('modalGenerateUangMakan')
    );
    modal.show();
}

document.getElementById('confirmGenerateKehadiran')
    ?.addEventListener('change', function () {
        document.getElementById('btnGenerateKehadiran').disabled = !this.checked;
    });

document.getElementById('confirmGenerateTukin')
    ?.addEventListener('change', function () {
        document.getElementById('btnGenerateTukin').disabled = !this.checked;
    });

document.getElementById('confirmGenerateUangMakan')
    ?.addEventListener('change', function () {
        document.getElementById('btnGenerateUangMakan').disabled = !this.checked;
    });
</script>
<?= $this->endSection() ?>
