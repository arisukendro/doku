<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\Arsip\Views\arsip_gudang\_top_nav') ?>


<!-- =========================
 IDENTITAS ARSIP
========================= -->
<div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Identitas Arsip</span>
    </div>

    <div class="card-body">

        <h6 class="fw-bold mb-2">Judul Arsip</h6>
        <ul class="list-group list-group-flush mt-2">
        <?php foreach ($arsip['judul_list'] as $j): ?>
            <li class="list-group-item ps-2">
                <div class="d-flex align-items-start">

                    <!-- BULLET -->
                    <span class="me-2 text-muted">•</span>

                    <!-- KONTEN -->
                    <div class="flex-grow-1">
                        <?= esc($j['judul_arsip']) ?>
                    </div>
                </div>
            </li>


        <?php endforeach ?>
        </ul>

        <div class="row g-3">
            <div class="col-md-3">
                <label class="text-muted">Nomor Register</label>
                <div class="fw-bold">
                    <?= esc($arsip['kode_register'] ?? '-') ?>
                </div>
            </div>

            <div class="col-md-3">
                <label class="text-muted">Penciptaan Arsip</label>
                <div class="fw-bold">
                    <?= esc($arsip['bulan_nama']) ?>  <?= esc($arsip['tahun']) ?>
                </div>
            </div>

            <div class="col-md-3">
                <label class="text-muted">Klasifikasi</label>
                <div class="fw-bold">
                    <?= esc($arsip['klasifikasi_kode']) ?> - <?= esc($arsip['klasifikasi_nama']) ?>
                </div>
            </div>

            <div class="col-md-3">
                <label class="text-muted">Jenis Pemilu</label>
                <div class="fw-bold"><?= esc($arsip['jenis_pemilu_nama']) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- =========================
 RETENSI & STATUS
========================= -->
<div class="card mb-3">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <span class="fw-bold">Retensi & Status</span>

        <!-- NASIB AKHIR (KANAN HEADER) -->
        <span class="badge fs-6 bg-<?= $arsip['definitif'] === 'musnah' ? 'danger' : 'success' ?>">
            <?= esc($arsip['nasib_keterangan']) ?>
        </span>
    </div>

    <!-- BODY -->
    <div class="card-body row g-3">

        <div class="col-md-4">
            <label class="text-muted">Status Arsip</label>
            <div class="fw-bold"><?= ucfirst($arsip['status_otomatis']) ?></div>
        </div>

        <div class="col-md-4">
            <label class="text-muted">Retensi Aktif</label>
            <div class="fw-bold"><?= $arsip['retensi_aktif'] ?> Tahun</div>
        </div>

        <div class="col-md-4">
            <label class="text-muted">Retensi Inaktif</label>
            <div class="fw-bold"><?= $arsip['retensi_inaktif'] ?> Tahun</div>
        </div>

        <div class="col-12">
            <label class="text-muted">JRA KPU</label>
            <div class="fw-bold">
                <?php if (!empty($arsip['jra_kpu']['kode']) || !empty($arsip['jra_kpu']['nama'])): ?>
                    <?= esc(trim(((string) ($arsip['jra_kpu']['kode'] ?? '') !== '' ? ($arsip['jra_kpu']['kode'] . ' - ') : '') . (string) ($arsip['jra_kpu']['nama'] ?? ''))) ?>
                <?php else: ?>
                    -
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>


<!-- =========================
 UNIT & PENYIMPANAN
========================= -->
<div class="row mb-3">

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header fw-bold">Unit & Korektor</div>
            <div class="card-body">
                <p><b>Unit Pengolah:</b><br><?= esc($arsip['unit_nama']) ?></p>
                <p><b>Korektor:</b><br><?= esc($arsip['korektor_nama'] ?? '-') ?></p>
                <p><b>Operator:</b><br><?= esc($arsip['created_by_nama'] ?? '-') ?></p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-bold">Penyimpanan Fisik</span>
            </div>

            <div class="card-body">
                <p><b>Ruang:</b> <?= esc($arsip['rak_ruang'] ?? '-') ?></p>
                <p><b>Kode Rak:</b> <?= esc($arsip['rak_kode'] ?? '-') ?></p>
                <p><b>Nomor Boks:</b> <?= esc($arsip['kode_boks'] ?? '-') ?></p>
                <p><b>Jumlah Berkas:</b> <?= esc($arsip['jumlah_berkas'] ?? '-') ?></p>
            </div>
        </div>


</div>



<div class="d-flex justify-content-between mt-4">
    <a href="<?= site_url('arsipgudang') ?>" class="btn btn-secondary">← Kembali</a>

    <a href="<?= site_url('arsipgudang/edit/'.$arsip['id']) ?>"
       class="btn btn-warning">
        ✏️ Edit Arsip
    </a>
</div>

<?= $this->endSection() ?>
