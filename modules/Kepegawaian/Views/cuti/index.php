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
  .sm-stat {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .75rem;
    padding: .75rem .9rem;
    height: 100%;
  }
</style>

<div class="sm-head d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
            <i class="bi bi-calendar3"></i>
            <span>Cuti Saya</span>
        </h5>
        <small class="sm-head-sub">Pengajuan cuti pribadi dan pemantauan status persetujuan</small>
    </div>

    <?php if ($bolehAjukan): ?>
    <a href="<?= site_url('cuti/form') ?>"
       class="btn btn-light">
        <i class="bi bi-plus-circle"></i> Ajukan Cuti
    </a>
    <?php else: ?>
        <button class="btn btn-outline-light" disabled
                title="<?= esc($alasanTidakBoleh) ?>">
            Ajukan Cuti
        </button>
    <?php endif; ?>

</div>

<?php if (!$bolehAjukan && $alasanTidakBoleh): ?>
    <div class="alert alert-warning ">
        <i class="bi bi-info-circle"></i>        
        <?= esc($alasanTidakBoleh) ?>
        
    </div>
<?php endif; ?>



<!-- Informasi Sisa Cuti -->
<div class="row mb-3">
    <?php foreach ($sisaCuti as $row): ?>
        <div class="col-md-4">
            <div class="sm-stat text-center shadow-sm">
                    <div class="fw-bold">Sisa Cuti <?= $row['tahun'] ?></div>
                    <h4 class="mb-0"><?= $row['sisa'] ?> hari</h4>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<!-- Filter -->
<div class="filter-content">
<form method="get" class="bg-light border rounded p-3 mb-3 shadow-sm">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">- Semua Status -</option>
                    <?php foreach ([
                        'diajukan' => 'Diajukan',
                        'disetujui' => 'Disetujui',
                        'perubahan' => 'Perubahan',
                        'ditangguhkan' => 'Ditangguhkan',
                        'tidak_disetujui' => 'Tidak Disetujui',
                        'dibatalkan' => 'Dibatalkan',
                    ] as $key => $label): ?>
                        <option value="<?= $key ?>"
                            <?= request()->getGet('status') === $key ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="<?= esc(request()->getGet('tanggal_mulai')) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="<?= esc(request()->getGet('tanggal_selesai')) ?>" class="form-control">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-secondary w-100">
                    <i class="bi bi-search"></i> Terapkan
                </button>
                <a href="<?= site_url('cuti') ?>" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </div>
</form>
</div>

<!-- Tabel Cuti -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Lama</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($cuti)): ?>
                        <?php foreach ($cuti as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td>
                                    <?= tanggal_indonesia($row['tanggal_mulai']) ?>
                                    s/d
                                    <?= tanggal_indonesia($row['tanggal_selesai']) ?>
                                </td>
                                <td><?= $row['lama_cuti'] ?> hari</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        <?= ucfirst($row['status']) ?>
                                    </span>
                                </td>
                                <td><?= esc($row['alasan_cuti']) ?></td>
                                <td class="text-end">
                                    <?php if ($row['status'] === 'perubahan'): ?>
                                       <a href="<?= site_url('cuti/form-edit/'.$row['id']) ?>"
                                        class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>

                                    <?php endif; ?>

                                    <a href="<?= site_url('cuti/detail/' . $row['id']) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>

                                    <?php if (in_array($row['status'], ['diajukan', 'disetujui'])): ?>
                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalBatalCuti"
                                                data-id="<?= $row['id'] ?>">
                                            Batalkan
                                        </button>

                                    <?php endif; ?>

                                    <?php if ($row['status'] === 'disetujui'): ?>
                                        <a href="<?= site_url('cuti/cetak/' . $row['id']) ?>"
                                        target="_blank"
                                        class="btn btn-sm btn-success">
                                            <i class="bi bi-printer"></i> Cetak
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data cuti
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
</div>

<!-- Paging -->
<?php if (isset($pager)): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div>
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
        <div class="small text-muted">
            Total Data: <?= (int) ($pager->getTotal() ?? 0) ?>
        </div>
    </div>
<?php endif; ?>



<!-- Modal Batalkan Cuti -->
<div class="modal fade" id="modalBatalCuti" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <form method="post" id="formBatalCuti">
                <?= csrf_field() ?>

                <div class="modal-header">
                    <h5 class="modal-title">Batalkan Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Alasan Pembatalan <span class="text-danger">*</span>
                        </label>
                        <textarea name="alasan"
                                  class="form-control"
                                  rows="3"
                                  required
                                  placeholder="Tuliskan alasan pembatalan cuti..."></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit"
                            class="btn btn-danger">
                        Ya, Batalkan Cuti
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const modalBatal = document.getElementById('modalBatalCuti');
    const formBatal  = document.getElementById('formBatalCuti');

    // Set action saat modal dibuka
    modalBatal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const cutiId = button.getAttribute('data-id');

        formBatal.action = '<?= site_url('cuti/batal') ?>/' + cutiId;
    });

    // Validasi alasan sebelum submit
    formBatal.addEventListener('submit', function (e) {
        const alasan = this.querySelector('textarea[name="alasan"]').value.trim();
        if (!alasan) {
            e.preventDefault();
            alert('Alasan pembatalan wajib diisi');
        }
    });

});
</script>
<?= $this->endSection() ?>
