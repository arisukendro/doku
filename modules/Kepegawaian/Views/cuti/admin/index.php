<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\Kepegawaian\Views\cuti\admin\_top_nav') ?>

<!-- FILTER ADMIN -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
    <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">

            <div class="col-md-4">
                <label class="form-label small text-muted mb-1">Nama Pegawai</label>
                <input type="text"
                       name="nama"
                       value="<?= esc(request()->getGet('nama')) ?>"
                       class="form-control"
                       placeholder="Cari nama pegawai...">
            </div>

            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Tahun</label>
                <select name="tahun" class="form-select">
                    <option value="">- Semua Tahun -</option>

                    <?php foreach ($tahunList as $t): ?>
                        <option value="<?= $t ?>"
                            <?= ($tahun ?? '') == $t ? 'selected' : '' ?>>
                            <?= $t ?>
                        </option>
                    <?php endforeach ?>
                </select>

            </div>

            <div class="col-md-3">
                <label class="form-label small text-muted mb-1">Status</label>
                <select name="status" class="form-select">
                    <option value="">- Semua Status -</option>

                    <?php foreach ([
                        'diajukan'        => 'Diajukan',
                        'disetujui'       => 'Disetujui',
                        'perubahan'       => 'Perubahan',
                        'ditangguhkan'    => 'Ditangguhkan',
                        'tidak_disetujui' => 'Tidak Disetujui',
                        'dibatalkan'      => 'Dibatalkan',
                    ] as $key => $label): ?>

                        <option value="<?= $key ?>"
                            <?= ($status ?? '') === $key ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>

                    <?php endforeach ?>
                </select>

            </div>

            <div class="col-md-2">
                <button class="btn btn-secondary w-100">
                    <i class="bi bi-search"></i> Terapkan
                </button>
            </div>

            <div class="col-md-2">
                <a href="<?= site_url('admin/cuti') ?>" class="btn btn-outline-secondary w-100">Reset</a>
            </div>

        </div>
    </form>
</div>

<!-- ACTION & TABEL CUTI ADMIN -->
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-check me-1"></i> Daftar Pengajuan Cuti</h6>
        <small class="text-muted">Daftar riwayat cuti pegawai dan pencatatan izin eksternal</small>
    </div>
    <button type="button" class="btn btn-primary fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalCatatCutiEksternal">
        <i class="bi bi-file-earmark-plus me-1"></i> Catat Cuti Eksternal
    </button>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="bg-light fw-semibold text-secondary">
                    <tr>
                        <th class="px-3 py-2">#</th>
                        <th class="px-3 py-2">Nama Pegawai</th>
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Lama</th>
                        <th class="px-3 py-2">Status</th>
                        <th class="px-3 py-2 text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($cuti)): ?>
                        <?php
                            $currentPage = (int) ($pager->getCurrentPage('default') ?? 1);
                            $perPage = (int) ($pager->getPerPage('default') ?? 10);
                            $no = 1 + (($currentPage - 1) * $perPage);
                        ?>
                        <?php foreach ($cuti as $i => $row): ?>
                            <tr>
                                <td class="px-3"><?= $no++ ?></td>
                                <td class="px-3">
                                    <?= esc($row['nama_pegawai']) ?><br>
                                    <small class="text-muted">
                                        <?= esc($row['nama_jabatan'] ?? '-') ?> - <?= esc($row['singkatan_unit'] ?? '-') ?>
                                    </small>
                                </td>
                                <td class="px-3">
                                    <?= esc(nama_hari_indonesia($row['tanggal_mulai'])) ?>, <?= esc(tanggal_indonesia_mid($row['tanggal_mulai'])) ?>
                                    <br>
                                    <small class="text-muted">
                                        s/d <?= esc(nama_hari_indonesia($row['tanggal_selesai'])) ?>, <?= esc(tanggal_indonesia_mid($row['tanggal_selesai'])) ?>
                                    </small>
                                </td>
                                <td class="px-3"><?= $row['lama_cuti'] ?> hari</td>
                                <td class="px-3">
                                    <?php
                                        $badgeClass = match($row['status']) {
                                            'disetujui' => 'bg-success',
                                            'diajukan' => 'bg-warning text-dark',
                                            'perubahan' => 'bg-info text-dark',
                                            'ditangguhkan' => 'bg-secondary',
                                            'tidak_disetujui' => 'bg-danger',
                                            'dibatalkan' => 'bg-dark',
                                            default => 'bg-secondary'
                                        };
                                    ?>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= ucfirst(str_replace('_', ' ', $row['status'])) ?>
                                    </span>
                                    <?php if (str_contains(strtolower($row['alasan_cuti'] ?? ''), 'sk') || str_contains(strtolower($row['alasan_cuti'] ?? ''), 'provinsi')): ?>
                                        <br><span class="badge bg-light text-primary border border-primary-subtle mt-1" title="Cuti Eksternal / SK Provinsi">
                                            <i class="bi bi-patch-check"></i> SK Provinsi
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 text-end">
                                    <a href="<?= site_url('admin/cuti/detail/' . $row['id']) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        Detail
                                    </a>

                                    <?php if ($row['status'] === 'disetujui'): ?>
                                        <a href="<?= site_url('cuti/cetak/' . $row['id']) ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-success">
                                            <i class="bi bi-printer"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Tidak ada data cuti
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
</div>

<?php if (isset($pager)): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div><?= $pager->links('default', 'bootstrap') ?></div>
        <small class="text-muted">Total Data: <?= (int) $pager->getTotal() ?></small>
    </div>
<?php endif; ?>


<!-- =======================
 MODAL REKAP CUTI
======================= -->
<div class="modal fade" id="modalRekapCuti" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="get" action="<?= site_url('admin/cuti/rekap') ?>" target="_blank">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-printer"></i> Rekap Cuti
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-info py-2 small">
                        Pilih periode tanggal dan kelompok pegawai untuk mencetak rekap cuti.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Periode Mulai</label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Periode Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jenis Pegawai</label>
                        <select name="kelompok" class="form-select">
                            <option value="">Semua Kelompok</option>
                            <option value="komisioner">Komisioner</option>
                            <option value="sekretariat">Sekretariat</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Output</label>
                        <select name="format" class="form-select" required>
                            <option value="pdf">PDF</option>
                            <option value="excel">Excel</option>
                        </select>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary">
                        <i class="bi bi-print"></i> Cetak
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>


<!-- =======================
 MODAL JENIS CUTI
======================= -->
<div class="modal fade" id="modalJenisCuti" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-tags"></i> Kelola Jenis Cuti
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form method="post" action="<?= site_url('admin/cuti/jenis-cuti/save') ?>" id="formJenisCuti" class="border rounded p-3 mb-3 bg-light">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="jenis_id">

                    <div class="row g-2">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nama Jenis Cuti</label>
                            <input type="text" name="nama" id="jenis_nama" class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Potong Saldo</label>
                            <select name="potong_saldo" id="jenis_potong_saldo" class="form-select form-select-sm">
                                <option value="1">Ya</option>
                                <option value="0">Tidak</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">Maks Hari</label>
                            <input type="number" name="max_hari" id="jenis_max_hari" class="form-control form-control-sm" min="1" placeholder="Kosongkan">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Keterangan</label>
                            <input type="text" name="keterangan" id="jenis_keterangan" class="form-control form-control-sm" placeholder="Opsional">
                        </div>
                    </div>

                    <div class="mt-3 d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btnResetJenisCuti">Reset</button>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>Nama</th>
                                <th>Potong Saldo</th>
                                <th>Maks Hari</th>
                                <th>Keterangan</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($jenisCutiList)): ?>
                                <?php foreach ($jenisCutiList as $i => $j): ?>
                                    <tr>
                                        <td><?= $i + 1 ?></td>
                                        <td><?= esc($j['nama']) ?></td>
                                        <td>
                                            <span class="badge bg-<?= ((int) ($j['potong_saldo'] ?? 0) === 1) ? 'success' : 'secondary' ?>">
                                                <?= ((int) ($j['potong_saldo'] ?? 0) === 1) ? 'Ya' : 'Tidak' ?>
                                            </span>
                                        </td>
                                        <td><?= !empty($j['max_hari']) ? (int) $j['max_hari'] . ' hari' : 'Tanpa batas' ?></td>
                                        <td><?= esc($j['keterangan'] ?? '-') ?></td>
                                        <td class="text-end">
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-warning btn-edit-jenis"
                                                    data-id="<?= (int) $j['id'] ?>"
                                                    data-nama="<?= esc($j['nama']) ?>"
                                                    data-potong-saldo="<?= (int) ($j['potong_saldo'] ?? 0) ?>"
                                                    data-max-hari="<?= esc($j['max_hari'] ?? '') ?>"
                                                    data-keterangan="<?= esc($j['keterangan'] ?? '') ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <form method="post" action="<?= site_url('admin/cuti/jenis-cuti/delete/' . (int) $j['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus jenis cuti ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada jenis cuti.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- =======================
 MODAL PENGATURAN CUTI
======================= -->
<div class="modal fade" id="modalPengaturanCuti" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= site_url('admin/cuti/pengaturan') ?>">
            <?= csrf_field() ?>

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-pen"></i> Pengaturan Cuti
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Pejabat Berwenang
                        </label>

                        <select name="pegawai_id" class="form-select select2" required>
                            <option value="">-- Pilih Pejabat --</option>

                            <?php foreach ($pegawaiList as $p): ?>
                                <option value="<?= $p['id'] ?>"
                                    <?= (!empty($pengaturanCuti)
                                        && (int)$pengaturanCuti['pegawai_id'] === (int)$p['id'])
                                        ? 'selected'
                                        : '' ?>>
                                    <?= esc($p['nama']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>


                        <div class="form-text">
                            Pegawai ini akan menjadi penandatangan / pejabat
                            yang berwenang menyetujui cuti (Level 2).
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- =======================
 MODAL CATAT CUTI EKSTERNAL / SK PROVINSI
======================= -->
<div class="modal fade" id="modalCatatCutiEksternal" tabindex="-1" aria-labelledby="modalCatatCutiEksternalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?= site_url('admin/cuti/catat-eksternal') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-content shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalCatatCutiEksternalLabel">
                        <i class="bi bi-file-earmark-plus me-1"></i> Catat Cuti Eksternal
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="alert alert-info py-2 small d-flex align-items-center mb-3">
                        <i class="bi bi-info-circle-fill fs-5 me-2 flex-shrink-0 text-primary"></i>
                        <div>
                            Fitur ini digunakan untuk mencatatkan cuti yang diterbitkan oleh pejabat berwenang di tingkat Provinsi (misalnya <strong>Sekretaris KPU</strong>). Cuti langsung berstatus <strong>Disetujui</strong> dan otomatis masuk ke dalam <strong>Rekap Kehadiran</strong> sehingga <strong>TUKIN</strong> tidak terpotong Alpa.
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- PEGAWAI -->
                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-secondary">
                                Pegawai <span class="text-danger">*</span>
                            </label>
                            <select name="pegawai_id" id="ext_pegawai_id" class="form-select select2" required data-placeholder="-- Cari / Pilih Pegawai --" style="width: 100%;">
                                <option value="">-- Cari / Pilih Pegawai --</option>
                                <?php foreach ($pegawaiList as $p): ?>
                                    <option value="<?= $p['id'] ?>"
                                            <?= ((string)old('pegawai_id') === (string)$p['id']) ? 'selected' : '' ?>
                                            data-nohp="<?= esc($p['no_hp'] ?? '') ?>"
                                            data-alamat="<?= esc($p['alamat'] ?? '') ?>">
                                        <?= esc($p['nama']) ?> <?= !empty($p['nip']) ? '('.esc($p['nip']).')' : '' ?> <?= !empty($p['nama_jabatan']) ? '— ' . esc($p['nama_jabatan']) : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- JENIS CUTI -->
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-secondary">
                                Jenis Cuti <span class="text-danger">*</span>
                            </label>
                            <select name="jenis_cuti_id" id="ext_jenis_cuti_id" class="form-select" required>
                                <option value="">-- Pilih Jenis Cuti --</option>
                                <?php foreach ($jenisCutiList as $j): ?>
                                    <option value="<?= $j['id'] ?>" data-potong-saldo="<?= $j['potong_saldo'] ?>">
                                        <?= esc($j['nama']) ?> <?= ((int)$j['potong_saldo'] === 1) ? '(Potong Saldo)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- TANGGAL MULAI & SELESAI -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">
                                Tanggal Mulai Cuti <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_mulai" id="ext_tanggal_mulai" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-secondary">
                                Tanggal Selesai Cuti <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="tanggal_selesai" id="ext_tanggal_selesai" class="form-control" required>
                        </div>

                        <!-- PREVIEW LAMA CUTI -->
                        <div class="col-12 mt-1">
                            <div class="p-2 bg-light border rounded small d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-calendar3 me-1"></i> Lama Cuti Dihitung:</span>
                                <span id="ext_preview_lama" class="fw-bold text-primary">- hari kerja</span>
                            </div>
                        </div>

                        <!-- DATA SK PROVINSI -->
                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-secondary">
                                Nomor SK / Surat Izin Cuti Provinsi <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nomor_sk" class="form-control" placeholder="Contoh: 800.1.11.1/123/KPU-Prov/2026" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-secondary">
                                Tanggal SK Provinsi
                            </label>
                            <input type="date" name="tanggal_sk" class="form-control">
                        </div>

                        <!-- BERKAS SK (PDF / SCAN) -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-secondary">
                                Berkas Scan SK / Surat Izin Cuti (PDF / Gambar)
                            </label>
                            <input type="file" name="berkas_lampiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text small text-muted">Format: PDF, JPG, PNG (Maksimal 5MB)</div>
                        </div>

                        <!-- ALASAN / KETERANGAN -->
                        <div class="col-12">
                            <label class="form-label fw-bold small text-secondary">
                                Alasan / Keterangan Cuti
                            </label>
                            <textarea name="alasan_cuti" class="form-control" rows="2" placeholder="Keperluan atau keterangan cuti..."></textarea>
                        </div>

                        <!-- ALAMAT & NO HP -->
                        <div class="col-md-7">
                            <label class="form-label fw-bold small text-secondary">Alamat Selama Cuti</label>
                            <input type="text" name="alamat_selama_cuti" id="ext_alamat" class="form-control" placeholder="Alamat selama menjalankan cuti">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-secondary">No. HP / Telepon</label>
                            <input type="text" name="no_hp" id="ext_no_hp" class="form-control" placeholder="Nomor telepon aktif">
                        </div>

                        <!-- OPSI SALDO -->
                        <div class="col-12">
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="abaikan_saldo" value="1" id="ext_abaikan_saldo">
                                <label class="form-check-label small text-muted" for="ext_abaikan_saldo">
                                    Tetap catat meskipun saldo di sistem belum diinisialisasi / tidak mencukupi (karena izin resmi SK Provinsi sudah terbit)
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Simpan & Setujui Cuti
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formJenisCuti');
    if (form) {
        const inputId = document.getElementById('jenis_id');
        const inputNama = document.getElementById('jenis_nama');
        const inputPotong = document.getElementById('jenis_potong_saldo');
        const inputMax = document.getElementById('jenis_max_hari');
        const inputKet = document.getElementById('jenis_keterangan');
        const btnReset = document.getElementById('btnResetJenisCuti');

        const resetForm = () => {
            inputId.value = '';
            inputNama.value = '';
            inputPotong.value = '1';
            inputMax.value = '';
            inputKet.value = '';
        };

        btnReset?.addEventListener('click', resetForm);

        document.querySelectorAll('.btn-edit-jenis').forEach(btn => {
            btn.addEventListener('click', function () {
                inputId.value = this.dataset.id || '';
                inputNama.value = this.dataset.nama || '';
                inputPotong.value = this.dataset.potongSaldo || '1';
                inputMax.value = this.dataset.maxHari || '';
                inputKet.value = this.dataset.keterangan || '';
                inputNama.focus();
            });
        });
    }

    // Hitung lama cuti eksternal otomatis
    function updateLamaCutiEksternal() {
        const tglMulai = document.getElementById('ext_tanggal_mulai');
        const tglSelesai = document.getElementById('ext_tanggal_selesai');
        const preview = document.getElementById('ext_preview_lama');

        if (!tglMulai || !tglSelesai || !preview) return;

        const mulai = tglMulai.value;
        const selesai = tglSelesai.value;

        if (!mulai || !selesai) {
            preview.textContent = '- hari kerja';
            preview.className = 'fw-bold text-primary';
            return;
        }

        if (mulai > selesai) {
            preview.textContent = 'Tanggal mulai tidak boleh melebihi tanggal selesai!';
            preview.className = 'fw-bold text-danger';
            return;
        }

        preview.textContent = 'Menghitung hari kerja...';
        preview.className = 'fw-bold text-muted';

        fetch(`<?= site_url('admin/cuti/hitung-hari') ?>?mulai=${mulai}&selesai=${selesai}`)
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    preview.textContent = `${data.hari} hari kerja (di luar libur & akhir pekan)`;
                    preview.className = 'fw-bold text-success';
                } else {
                    preview.textContent = '- hari kerja';
                    preview.className = 'fw-bold text-primary';
                }
            })
            .catch(() => {
                preview.textContent = 'Gagal menghitung hari kerja';
                preview.className = 'fw-bold text-warning';
            });
    }

    document.getElementById('ext_tanggal_mulai')?.addEventListener('change', updateLamaCutiEksternal);
    document.getElementById('ext_tanggal_selesai')?.addEventListener('change', updateLamaCutiEksternal);

    // Auto-fill no hp & alamat saat pegawai dipilih
    function handlePegawaiEksternalChange() {
        const select = document.getElementById('ext_pegawai_id');
        if (!select || select.selectedIndex < 0) return;
        const opt = select.options[select.selectedIndex];
        const nohp = opt?.dataset?.nohp || '';
        const alamat = opt?.dataset?.alamat || '';
        const inputNohp = document.getElementById('ext_no_hp');
        const inputAlamat = document.getElementById('ext_alamat');
        if (inputNohp) inputNohp.value = nohp;
        if (inputAlamat) inputAlamat.value = alamat;
    }

    if (window.jQuery) {
        $('#ext_pegawai_id').on('change select2:select', handlePegawaiEksternalChange);
        $(document).on('select2:open', function () {
            setTimeout(function () {
                document.querySelector('.select2-container--open .select2-search__field')?.focus();
            }, 10);
        });
    } else {
        document.getElementById('ext_pegawai_id')?.addEventListener('change', handlePegawaiEksternalChange);
    }
});
</script>
<?= $this->endSection() ?>
