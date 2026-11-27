<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="page-header mb-3">
    <h5>📄 Detail Pengajuan Cuti</h5>
</div>

<!-- Informasi Cuti -->
<div class="card border-0 shadow-sm mb-3">

    <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
        <span>Informasi Cuti</span>

        <?php if (($cuti['status'] ?? '') === 'disetujui'): ?>
            <a href="<?= site_url('cuti/cetak/' . $cuti['id']) ?>"
            target="_blank"
            class="btn btn-sm btn-success">
                <i class="bi bi-printer"></i> Cetak
            </a>
        <?php else: ?>
            <button class="btn btn-sm btn-secondary" disabled
                    title="Cuti belum disetujui">
                <i class="bi bi-printer"></i> Cetak
            </button>
        <?php endif; ?>

    </div>

    <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            <tr>
                <td width="180">Nama Pegawai</td>
                <td>: <?= esc($pegawai['nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Jenis Cuti</td>
                <td>: <?= esc($jenis['nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:
                    <?= tanggal_indonesia($cuti['tanggal_mulai']) ?>
                    s/d
                    <?= tanggal_indonesia($cuti['tanggal_selesai']) ?>
                </td>
            </tr>
            <tr>
                <td>Lama Cuti</td>
                <td>: <?= $cuti['lama_cuti'] ?> hari</td>
            </tr>
            <tr>
                <td>Alasan</td>
                <td>: <?= esc($cuti['alasan_cuti'] ?: '-') ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:
                    <span class="badge bg-secondary">
                        <?= ucwords(str_replace('_', ' ', $cuti['status'])) ?>
                    </span>
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- Lampiran Cuti -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold d-flex justify-content-between align-items-center">
        <span>📎 Berkas Lampiran</span>

        <button class="btn btn-sm btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalUploadLampiran">
            <i class="bi bi-upload"></i>
            <?= empty($cuti['berkas_lampiran']) ? 'Upload Lampiran' : 'Ganti Lampiran' ?>
        </button>
    </div>

    <div class="card-body">

        <?php if (!empty($cuti['berkas_lampiran'])): ?>
            <?php $lampiranUrl = str_starts_with($cuti['berkas_lampiran'], 'cuti/') ? base_url('uploads/' . $cuti['berkas_lampiran']) : base_url('uploads/cuti/' . $cuti['berkas_lampiran']); ?>
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-file-earmark-pdf text-danger fs-2"></i>

                <div>
                    <div class="fw-bold">Berkas Lampiran</div>
                    <a href="<?= $lampiranUrl ?>"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary mt-1">
                        <i class="bi bi-eye"></i> Lihat PDF
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="text-muted fst-italic">
                Belum ada berkas lampiran yang diunggah.
            </div>
        <?php endif; ?>

        <div class="alert alert-info small mt-3 mb-0">
            <i class="bi bi-info-circle"></i>
            Lampiran bersifat opsional dan dapat diunggah kapan saja tanpa
            memengaruhi status pengajuan cuti.
        </div>

    </div>
</div>


<!-- Riwayat Persetujuan -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-light fw-bold">Riwayat Persetujuan</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>Pejabat</th>
                    <th>Level</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($approval)): ?>
                    <?php foreach ($approval as $row): ?>
                        <tr>
                            <td>
                                <?= esc($row['nama_approver']) ?><br>
                                <span class="small text-muted">
                                    <?= esc($row['jabatan_approver']) ?>
                                </span>
                            </td>
                            <td>
                                <?= $row['level'] == 1
                                    ? 'Atasan Langsung'
                                    : 'Pejabat Berwenang' ?>
                            </td>
                            <td><?= ucfirst($row['status'] ?? 'menunggu') ?></td>
                            <td><?= esc($row['keterangan'] ?: '-') ?></td>
                            <td>
                                <?= $row['tanggal_keputusan']
                                    ? tanggal_indonesia($row['tanggal_keputusan'])
                                    : '-' ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada persetujuan
                        </td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    <a href="<?= site_url('cuti') ?>" class="btn btn-secondary btn-sm">
        ← Kembali
    </a>
</div>

<!-- Modal Upload Lampiran -->
<div class="modal fade" id="modalUploadLampiran" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">

            <form method="post"
                  action="<?= site_url('cuti/upload-lampiran/' . $cuti['id']) ?>"
                  enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title">Upload Berkas Lampiran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Berkas Lampiran (PDF)
                        </label>
                        <input type="file"
                               name="berkas"
                               class="form-control"
                               accept="application/pdf"
                               required>
                        <div class="form-text">
                            Maksimal 5 MB • Format PDF
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-upload"></i> Upload
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
