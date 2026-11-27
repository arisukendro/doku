<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div>
    <?php
        $bulanMap = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];
        $formatTanggalSingkat = static function (?string $value) use ($bulanMap): string {
            if (empty($value)) {
                return '-';
            }

            try {
                $dt = new DateTime($value);
            } catch (Throwable $e) {
                return (string) $value;
            }

            return (int) $dt->format('j') . ' ' . ($bulanMap[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
        };
    ?>

    <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f8fffa 0%, #edf8ff 100%);">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="text-uppercase small fw-semibold text-success mb-1">Manajemen Absensi</div>
                    <h4 class="mb-1">
                        <i class="bi bi-people-fill"></i> Pegawai Shift
                    </h4>
                    <div class="text-muted">
                        Kelola penugasan shift per pegawai berdasarkan rentang waktu berlaku.
                    </div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="<?= site_url('admin/shift') ?>" class="btn btn-outline-primary">
                        <i class="bi bi-clock-history"></i> Kelola Shift
                    </a>
                    <a href="<?= site_url('admin/pegawai-shift/create') ?>" class="btn btn-success">
                        <i class="bi bi-plus-circle"></i> Tambah Penugasan
                    </a>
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
                           placeholder="Cari nama pegawai atau nama shift">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="<?= site_url('admin/pegawai-shift') ?>" class="btn btn-outline-secondary">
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
                            <th>Pegawai</th>
                            <th>Shift</th>
                            <th>Berlaku</th>
                            <th width="130">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (!empty($data)): ?>
                        <?php foreach ($data as $d): ?>
                            <tr>
                                <td><?= esc($d['id']) ?></td>
                                <td><?= esc($d['pegawai_nama']) ?></td>
                                <td><?= esc($d['nama_shift']) ?></td>
                                <td>
                                    <?= esc($formatTanggalSingkat($d['berlaku_mulai'] ?? null)) ?>
                                    s.d
                                    <?= esc($formatTanggalSingkat($d['berlaku_sampai'] ?? null)) ?>
                                </td>
                                <td>
                                    <a href="<?= site_url('admin/pegawai-shift/edit/' . $d['id']) ?>"
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <button class="btn btn-outline-danger btn-sm"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalDelete"
                                        data-id="<?= esc($d['id']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                Belum ada data penugasan shift.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
    </div>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
        <?= $pager->links('default', 'bootstrap') ?>
        <div class="text-muted small">
            Total: <?= (int) $pager->getTotal() ?> data
        </div>
    </div>
</div>

<!-- MODAL DELETE -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white"><h5>Hapus Data</h5></div>
      <div class="modal-body">Yakin ingin menghapus data ini?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <a id="btn-delete" class="btn btn-danger">Hapus</a>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var modal = document.getElementById('modalDelete');
    modal.addEventListener('show.bs.modal', function (e) {
        var id = e.relatedTarget.getAttribute('data-id');
        document.getElementById('btn-delete').href = '<?= site_url('admin/pegawai-shift/delete') ?>/' + id;
    });
});
</script>

<?= $this->endSection() ?>
