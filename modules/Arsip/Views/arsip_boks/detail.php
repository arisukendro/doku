<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<h5 class="mb-2 d-flex align-items-center gap-2">
    📦 Detail Boks
    <span class="badge bg-secondary fs-3 px-2 py-2">
        <?= esc($rak['boks']) ?>
    </span>
</h5>


<!-- =========================
 INFO BOKS
========================= -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Informasi Boks</span>

        <a href="<?= site_url('arsip-boks/cetak-label/'.$rak['id']) ?>"
           target="_blank"
           class="btn btn-outline-primary btn-sm">
            <i class="bi bi-printer"></i> Label Boks
        </a>
    </div>
    <div class="card-body row g-3">

        <div class="col-md-4">
            <label class="text-muted">Nomor Boks</label>
            <div class="fw-bold"><?= esc($rak['boks']) ?></div>
        </div>

        <div class="col-md-4">
            <label class="text-muted">Ruang</label>
            <div class="fw-bold"><?= esc($rak['nama_ruang']) ?></div>
        </div>

        <div class="col-md-4">
            <label class="text-muted">Kode Rak</label>
            <div class="fw-bold"><?= esc($rak['kode_rak']) ?></div>
        </div>
        <div class="col-md-6">
            <label class="text-muted">Unit Pengolah</label>
            <div class="fw-bold"><?= esc($rak['unit_nama'] ?? '-') ?></div>
        </div>
        <?php if (!empty($rak['catatan'])): ?>
        <div class="col-6">
            <label class="text-muted">Catatan</label>
            <div><?= esc($rak['catatan']) ?></div>
        </div>
        <?php endif ?>
    </div>
</div>


<!-- =========================
 ISI BOKS (ARSIP)
========================= -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">
            Isi Boks (<?= count($arsip) ?> Arsip)
        </span>

        <button class="btn btn-sm btn-success"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahArsip">
            <i class="bi bi-plus-circle"></i> Tambah Arsip
        </button>
    </div>


    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-striped mb-0">
        <thead>
        <tr>
            <th>#</th>
            <th>Register</th>
            <th>Judul Arsip</th>
            <th>Tahun</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>

        <?php if ($arsip): ?>
            <?php foreach ($arsip as $i => $a): ?>
            <?php
                $judulList = explode('||', $a['daftar_judul'] ?? '');
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= esc($a['kode_register']) ?></td>
                <td>
                    <strong><?= esc($judulList[0] ?? '-') ?></strong>
                    <?php if (count($judulList) > 1): ?>
                        <span class="badge bg-secondary">
                            +<?= count($judulList) - 1 ?>
                        </span>
                    <?php endif ?>
                </td>
                <td><?= esc($a['tahun']) ?></td>
                <td>
                    <span class="badge bg-<?= $a['definitif'] === 'musnah' ? 'danger' : 'success' ?>">
                        <?= ucfirst($a['definitif']) ?>
                    </span>
                </td>
                <td class="text-nowrap">
                    <a href="<?= site_url('arsipgudang/detail/'.$a['id']) ?>"
                       class="btn btn-sm btn-outline-info"
                       title="Detail Arsip">
                        <i class="bi bi-eye"></i>
                    </a>

                    <button class="btn btn-sm btn-outline-danger"
                            title="Keluarkan dari boks"
                            onclick="removeFromBoks(<?= $a['id'] ?>)">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>

                </td>
            </tr>
            <?php endforeach ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-muted">
                    Belum ada arsip di dalam boks ini
                </td>
            </tr>
        <?php endif ?>

        </tbody>
        </table>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="<?= site_url('arsip-boks') ?>" class="btn btn-secondary">
        ← Kembali
    </a>
</div>

<!-- ================= MODAL TAMBAH ARSIP ================= -->
<div class="modal fade" id="modalTambahArsip" tabindex="-1">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<div class="modal-header">
    <h5 class="modal-title">
        Tambah Arsip ke Boks <?= esc($rak['boks']) ?>
    </h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <input type="hidden" id="boks_id" value="<?= esc($rak['id']) ?>">
    <input type="text"
           id="cariArsip"
           class="form-control mb-3"
           placeholder="Cari kode register / kata kunci arsip">

    <table class="table table-sm">
        <thead>
        <tr>
            <th>Register</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody id="hasilArsip">
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Ketik minimal 3 karakter. Arsip yang ditampilkan adalah dengan unit pengolah yang sama.
                </td>
            </tr>
        </tbody>
    </table>
</div>

</div>
</div>
</div>

<?= $this->endSection() ?>


<?= $this->section('script') ?>
<script>
const boksId = document.getElementById('boks_id').value;
const csrfName = '<?= csrf_token() ?>';
const csrfHash = '<?= csrf_hash() ?>';

document.getElementById('cariArsip').addEventListener('input', function () {
    const q = this.value;
    if (q.length < 3) return;

    fetch(`<?= site_url('arsip-boks/search-arsip') ?>?q=${q}&boks_id=${boksId}`)
        .then(r => r.json())
        .then(data => {
            const tbody = document.getElementById('hasilArsip');
            tbody.innerHTML = '';

            if (!data.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Tidak ada arsip unit ini
                        </td>
                    </tr>`;
                return;
            }

            data.forEach(a => {
                tbody.innerHTML += `
                    <tr>
                        <td>${a.kode_register}</td>
                        <td>${a.tahun}</td>
                        <td>
                            <button class="btn btn-sm btn-success"
                                onclick="assignArsip(${a.id})">
                                Masukkan
                            </button>
                        </td>
                    </tr>`;
            });
        });
});

function assignArsip(id) {
    const body = new URLSearchParams({
        arsip_id: String(id),
        boks_id: String(boksId),
    });
    body.append(csrfName, csrfHash);

    fetch(`<?= site_url('arsip-boks/assign-arsip') ?>`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: body.toString()
    })
    .then(r => r.json())
    .then(res => {
        if (!res.status) {
            alert(res.message);
            return;
        }
        location.reload();
    });
}

function removeFromBoks(arsipId) {
    if (!confirm('Keluarkan arsip ini dari boks?')) return;

    const body = new URLSearchParams({
        arsip_id: String(arsipId),
    });
    body.append(csrfName, csrfHash);

    fetch(`<?= site_url('arsip-boks/remove-arsip') ?>`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: body.toString()
    })
    .then(r => r.json())
    .then(res => {
        if (!res.status) {
            alert(res.message);
            return;
        }
        location.reload();
    });
}
</script>

<?= $this->endSection() ?>
