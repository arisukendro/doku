<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class=" mt-3">
    <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f8fffa 0%, #edf8ff 100%);">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="text-uppercase small fw-semibold text-success mb-1">Master Absensi</div>
                    <h4 class="mb-1">
                        <i class="bi bi-clock"></i> Kelola Shift
                    </h4>
                    <div class="text-muted">
                        Atur jam kerja, hari aktif, dan prioritas override shift untuk kebutuhan operasional.
                    </div>
                </div>
                <div>
                    <a href="<?= site_url('admin/shift/create') ?>" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Shift
                    </a>
                </div>
            </div>
            <div class="mt-3 p-3 bg-white rounded border">
                <div class="row g-2 text-muted small">
                    <div class="col-md-4"><span class="fw-semibold text-dark">1.</span> Prioritas lebih besar akan dipilih lebih dulu</div>
                    <div class="col-md-4"><span class="fw-semibold text-dark">2.</span> Hari aktif menentukan shift berlaku di hari tertentu</div>
                    <div class="col-md-4"><span class="fw-semibold text-dark">3.</span> Gunakan `pegawai-shift` untuk penugasan per periode</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="get" class="row g-2">
                <div class="col-md-5">
                    <input type="text"
                           name="keyword"
                           class="form-control"
                           value="<?= esc($keyword ?? '') ?>"
                           placeholder="Cari nama shift atau keterangan">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="<?= site_url('admin/shift') ?>" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive bg-light rounded p-3 shadow-sm">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th width="70">ID</th>
                    <th>Nama Shift</th>
                    <th width="90">Prioritas</th>
                    <th>Jam Kerja</th>
                    <th>Toleransi</th>
                    <th>Hari Aktif</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($shifts)): ?>
                <?php foreach ($shifts as $s): ?>
                    <?php $terkait = (int) ($pegawaiTerkaitMap[(int) $s['id']] ?? 0); ?>
                    <tr>
                        <td><?= esc($s['id']) ?></td>
                        <td><?= esc($s['nama_shift']) ?></td>
                        <td><?= esc($s['prioritas']) ?></td>
                        <td>
                            <?= esc($s['jam_masuk']) ?> - <?= esc($s['jam_pulang']) ?>
                            <?php if ((int) ($s['lintas_hari'] ?? 0) === 1): ?>
                                <span class="badge bg-info text-dark ms-1">Lintas Hari</span>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($s['toleransi_masuk']) ?>/<?= esc($s['toleransi_pulang']) ?> menit</td>
                        <td>
                            <?php
                                $hariLabels = [
                                    'monday' => 'Senin',
                                    'tuesday' => 'Selasa',
                                    'wednesday' => 'Rabu',
                                    'thursday' => 'Kamis',
                                    'friday' => 'Jumat',
                                    'saturday' => 'Sabtu',
                                    'sunday' => 'Minggu',
                                ];
                                $hariList = [];
                                if (!empty($s['hari_khusus'])) {
                                    foreach (preg_split('/[,\|;]+/', (string) $s['hari_khusus']) as $h) {
                                        $h = strtolower(trim($h));
                                        if ($h !== '') {
                                            $hariList[] = $hariLabels[$h] ?? ucfirst($h);
                                        }
                                    }
                                }
                            ?>
                            <?= !empty($hariList) ? esc(implode(', ', array_unique($hariList))) : '-' ?>
                        </td>
                        <td>
                            <a href="<?= site_url('admin/shift/edit/' . $s['id']) ?>"
                               class="btn btn-outline-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button class="btn btn-outline-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalDelete"
                                data-id="<?= esc($s['id']) ?>"
                                data-nama="<?= esc($s['nama_shift']) ?>"
                                data-terkait="<?= $terkait ?>">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-4 text-muted">
                        Belum ada data shift.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <?= $pager->links('default', 'bootstrap') ?>
        <div class="text-muted small">Total: <?= (int) $pager->getTotal() ?> data</div>
    </div>
</div>

<!-- =======================
     MODAL DELETE
========================= -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form id="formDelete" method="post">
                <?= csrf_field() ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus shift berikut?</p>

                    <div class="alert alert-warning mb-0">
                        <strong>ID:</strong> <span id="delId"></span><br>
                        <strong>Nama:</strong> <span id="delNama"></span><br>
                        <strong>Pegawai Terkait:</strong> <span id="delTerkait">0</span>
                    </div>
                    <div id="delWarning" class="alert alert-danger mt-3 d-none mb-0">
                        Shift ini masih digunakan pegawai. Hapus penugasan shift pegawai terlebih dahulu.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" id="btnDeleteSubmit">Hapus</button>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- =======================
     SCRIPT HANDLER
========================= -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modalDelete = document.getElementById('modalDelete');

    modalDelete.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;

        var id   = button.getAttribute('data-id');
        var nama = button.getAttribute('data-nama');
        var terkait = parseInt(button.getAttribute('data-terkait') || '0', 10);

        // Set ke modal
        document.getElementById('delId').innerText = id;
        document.getElementById('delNama').innerText = nama;
        document.getElementById('delTerkait').innerText = terkait;

        var warning = document.getElementById('delWarning');
        var btnDelete = document.getElementById('btnDeleteSubmit');
        if (terkait > 0) {
            warning.classList.remove('d-none');
            btnDelete.disabled = true;
        } else {
            warning.classList.add('d-none');
            btnDelete.disabled = false;
        }

        // Set action form delete
        var form = document.getElementById('formDelete');
        form.action = "<?= site_url('admin/shift/delete') ?>/" + id;
    });
});
</script>

<?= $this->endSection() ?>
