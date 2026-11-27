<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>
<?php $canManagePayroll = in_array(session('level'), ['admin', 'super'], true); ?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f6fffb 0%, #edf9ff 100%);">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <div class="text-uppercase small fw-semibold text-success mb-1">Workflow Penggajian</div>
                <h4 class="mb-1">
                    <i class="bi bi-calendar-range"></i> Periode Penggajian
                </h4>
                <div class="text-muted">
                    Kelola siklus periode, monitoring rekap, dan finalisasi data penggajian.
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="<?= site_url('admin/data-tunjangan') ?>" class="btn btn-outline-success">
                    <i class="bi bi-cash-stack"></i> Data Tunjangan
                </a>
                <?php if ($canManagePayroll): ?>
                    <a href="<?= site_url('admin/periode-penggajian/form') ?>" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Periode
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <div class="mt-3 p-3 bg-white rounded border">
            <div class="row g-2 text-muted small">
                <div class="col-md-4"><span class="fw-semibold text-dark">1.</span> Siapkan master tunjangan pegawai</div>
                <div class="col-md-4"><span class="fw-semibold text-dark">2.</span> Buat periode dan generate rekap</div>
                <div class="col-md-4"><span class="fw-semibold text-dark">3.</span> Finalisasi saat data sudah valid</div>
            </div>
        </div>
    </div>
</div>

<!-- =====================
     FILTER
===================== -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body">
        <form method="get" class="row g-2">
            <div class="col-md-4">
                <input type="text"
                       name="q"
                       class="form-control"
                       placeholder="Cari nama periode"
                       value="<?= esc($request->getGet('q')) ?>">
            </div>

            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="draft"   <?= $request->getGet('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                    <option value="aktif"   <?= $request->getGet('status') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="dikunci" <?= $request->getGet('status') === 'dikunci' ? 'selected' : '' ?>>Dikunci</option>
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-outline-primary">Filter</button>
                <a href="<?= site_url('admin/periode-penggajian') ?>"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- =====================
     TABEL PERIODE
===================== -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Periode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th width="280">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = 1 + (
                    $pager->getCurrentPage('periode_penggajian') - 1
                ) * $pager->getPerPage('periode_penggajian');
                ?>

                <?php foreach ($periode as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td><?= esc($p['periode_label']) ?></td>

                        <td>
                            <?= formatTanggalIndonesia(esc($p['tanggal_mulai'])) ?>
                            s/d
                            <?= formatTanggalIndonesia(esc($p['tanggal_selesai'])) ?>
                        </td>

                        <td>
                            <?php if ($p['status'] === 'draft'): ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php elseif ($p['status'] === 'aktif'): ?>
                                <span class="badge bg-info">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-success">Dikunci</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <div class="d-flex gap-1 flex-wrap">

                                <!-- MONITORING -->
                                <a href="<?= site_url(
                                        'admin/periode-penggajian/monitoring/' . $p['id']
                                    ) ?>"
                                   class="btn btn-sm btn-outline-primary">
                                    Monitoring
                                </a>

                                <?php if ($canManagePayroll && $p['status'] !== 'dikunci'): ?>

                                    <!-- FINALISASI -->
                                    <?php if ($p['status'] === 'aktif'): ?>
                                        <form method="post"
                                              action="<?= site_url(
                                                  'admin/periode-penggajian/finalisasi/' . $p['id']
                                              ) ?>"
                                              onsubmit="return confirm('Finalisasi akan mengunci periode ini. Lanjutkan?')">
                                            <?= csrf_field() ?>
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success">
                                                Finalisasi
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- EDIT -->
                                    <a href="<?= site_url(
                                            'admin/periode-penggajian/form/' . $p['id']
                                        ) ?>"
                                       class="btn btn-sm btn-outline-secondary">
                                        Edit
                                    </a>

                                    <!-- HAPUS -->
                                    <form method="post"
                                          action="<?= site_url(
                                              'admin/periode-penggajian/delete/' . $p['id']
                                          ) ?>"
                                          onsubmit="return confirm(
                                              'Yakin hapus periode ini? Semua rekap akan ikut terhapus!'
                                          )">
                                        <?= csrf_field() ?>
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger">
                                            Hapus
                                        </button>
                                    </form>

                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
</div>

<!-- =====================
     PAGINATION
===================== -->
<div class="mt-3">
    <?= $pager->links('periode_penggajian', 'bootstrap') ?>
</div>

<?= $this->endSection() ?>
