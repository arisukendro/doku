<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .sm-head {
    background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
  }
  .sm-head h5 { margin: 0; font-weight: 700; }
  .sm-head-sub { color: rgba(255,255,255,.9); }
</style>

<div class="sm-head mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
            <i class="bi bi-pencil-square"></i>
            <span>Persetujuan Cuti</span>
        </h5>
        <small class="sm-head-sub">Daftar pengajuan cuti untuk diproses dan arsip persetujuan</small>
    </div>
</div>

<!-- TAB NAVIGATION -->
<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <a class="nav-link <?= ($mode ?? 'menunggu') === 'menunggu' ? 'active' : '' ?>"
           href="<?= site_url('cuti/persetujuan?mode=menunggu') ?>">
            Menunggu Persetujuan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= ($mode ?? '') === 'arsip' ? 'active' : '' ?>"
           href="<?= site_url('cuti/persetujuan?mode=arsip') ?>">
            Arsip Persetujuan
        </a>
    </li>
</ul>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive bg-light rounded p-3 shadow-sm">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:40px">#</th>
                        <th>Pegawai</th>
                        <th>Tanggal</th>
                        <th>Lama</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                <?php if (!empty($approvals)): ?>
                    <?php foreach ($approvals as $i => $row): ?>
                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= esc($row['nama_pegawai']) ?></td>
                            <td>
                                <?= tanggal_indonesia($row['tanggal_mulai']) ?>
                                s/d
                                <?= tanggal_indonesia($row['tanggal_selesai']) ?>
                            </td>
                            <td><?= $row['lama_cuti'] ?> hari</td>
                            <td>
                                <?php
                                    $status = $row['status'];
                                    $badge = match ($status) {
                                        'menunggu'        => 'warning',
                                        'disetujui'       => 'success',
                                        'tidak_disetujui' => 'danger',
                                        'ditangguhkan'    => 'secondary',
                                        'perubahan'       => 'info',
                                        default           => 'light',
                                    };
                                ?>
                                <span class="badge bg-<?= $badge ?>">
                                    <?= ucfirst(str_replace('_', ' ', $status)) ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <?php if (($mode ?? 'menunggu') === 'menunggu'): ?>
                                    <a href="<?= site_url('cuti/persetujuan/' . $row['id']) ?>"
                                       class="btn btn-sm btn-primary">
                                        Proses
                                    </a>
                                <?php else: ?>
                                    <a href="<?= site_url('cuti/persetujuan/' . $row['id']) ?>"
                                       class="btn btn-sm btn-outline-secondary">
                                        Lihat
                                    </a>
                                <?php endif ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">
                            <?php if (($mode ?? 'menunggu') === 'menunggu'): ?>
                                Tidak ada cuti menunggu persetujuan
                            <?php else: ?>
                                Belum ada arsip persetujuan cuti
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endif ?>

                </tbody>
            </table>
        </div>
    </div>

    <?php if (isset($pager)): ?>
        <div class="card-footer">
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
    <?php endif ?>
</div>

<?= $this->endSection() ?>
