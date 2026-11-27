<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
    .ps-head {
        background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
        color: #fff;
        border-radius: .85rem;
        padding: 1rem 1.1rem;
        border: 1px solid rgba(255, 255, 255, .2);
        box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
    }
    .ps-head h5 {
        margin: 0;
        font-weight: 700;
    }
    .ps-head-sub {
        color: rgba(255, 255, 255, .9);
    }
</style>

<div class="ps-head mb-3 d-flex justify-content-between align-items-start flex-wrap gap-3">
    <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
            <i class="bi bi-diagram-3"></i>
            <span>Pengaturan Struktur Organisasi</span>
        </h5>
        <small class="ps-head-sub">Kelola relasi jabatan dan atasan langsung per unit kerja</small>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?php if (!empty($hasPltTable)): ?>
        <button class="btn btn-warning fw-semibold" data-bs-toggle="modal" data-bs-target="#modalPlt" id="btnTambahPlt">
            <i class="bi bi-person-badge"></i> Tetapkan Plt. / Plh.
        </button>
        <?php endif; ?>
        <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalStruktur">
            <i class="bi bi-plus-circle"></i> Tambah
        </button>
    </div>
</div>

<?php if (!empty($posisiKosong)): ?>
<div class="alert alert-warning border-warning shadow-sm mb-4">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-warning mt-1"></i>
        <div class="w-100">
            <div class="fw-bold mb-1">Posisi Atasan Struktural Kosong (Belum Ada Pejabat Definitif maupun Plt.)</div>
            <div class="small text-muted mb-2">Bawahan di bawah posisi berikut tidak dapat mengajukan cuti sampai pejabat definitif atau Plt. ditetapkan:</div>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($posisiKosong as $pk): ?>
                <div class="d-flex justify-content-between align-items-center bg-white border rounded px-3 py-2 flex-wrap gap-2">
                    <div>
                        <span class="fw-semibold"><?= esc($pk['nama_jabatan']) ?></span> —
                        <span class="text-secondary"><?= esc($pk['nama_unit']) ?></span>
                        <?php if ((int) ($pk['pending_cuti_count'] ?? 0) > 0): ?>
                            <span class="badge bg-danger ms-1"><?= (int) $pk['pending_cuti_count'] ?> cuti menunggu</span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($hasPltTable)): ?>
                    <button type="button"
                            class="btn btn-sm btn-warning fw-semibold btn-tunjuk-plt"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPlt"
                            data-jabatan-id="<?= (int) $pk['jabatan_id'] ?>"
                            data-unit-id="<?= (int) $pk['unit_kerja_id'] ?>">
                        <i class="bi bi-person-plus"></i> Tunjuk Plt.
                    </button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
    <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
        <div class="row g-2 align-items-end">
            <div class="col-md-6 col-lg-5">
                <label class="form-label small text-muted mb-1">Filter Jabatan</label>
                <select name="jabatan_id" class="form-select">
                    <option value="">Semua Jabatan</option>
                    <?php foreach ($jabatan as $j): ?>
                        <option value="<?= $j['id'] ?>" <?= ($filter['jabatan_id'] ?? '') == $j['id'] ? 'selected' : '' ?>>
                            <?= esc($j['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 col-lg-4 d-flex gap-2">
                <button class="btn btn-secondary w-100">
                    <i class="bi bi-search"></i> Terapkan
                </button>
                <a href="<?= site_url('admin/pengaturan-struktur') ?>" class="btn btn-outline-secondary w-100">
                    Reset
                </a>
            </div>
        </div>
    </form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead class="bg-light fw-semibold text-secondary">
            <tr>
                <th style="width: 70px;">No</th>
                <th>Jabatan</th>
                <th>Atasan Langsung</th>
                <th class="text-center" style="width: 110px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($list): ?>
                <?php
                    $page = max(1, (int) (service('request')->getGet('page') ?? 1));
                    $perPage = 10;
                    $startNo = (($page - 1) * $perPage) + 1;
                ?>
                <?php foreach ($list as $i => $row): ?>
                    <tr>
                        <td><?= $startNo + $i ?></td>
                        <td>
                            <div><?= esc($row['nama_jabatan']) ?></div>
                            <small class="text-muted"><?= esc($row['nama_unit']) ?></small>
                        </td>
                        <td>
                            <div><?= esc($row['nama_atasan_jabatan']) ?></div>
                            <small class="text-muted"><?= esc($row['nama_atasan_unit']) ?></small>
                        </td>
                        <td class="text-center">
                            <a href="<?= site_url('admin/pengaturan-struktur/delete/' . $row['id']) ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Hapus data ini?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada pengaturan struktur.
                    </td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
    <div>
        <?= $pager->links('default', 'bootstrap') ?>
    </div>
    <div class="small text-muted">
        Total Data: <?= (int) ($pager->getTotal() ?? 0) ?>
    </div>
</div>

<?php if (!empty($hasPltTable)): ?>
<!-- ================= SEKTOR PLT / PLH ================= -->
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2 py-3">
        <div>
            <h6 class="mb-0 fw-bold text-primary">
                <i class="bi bi-person-badge"></i> Pejabat Sementara (Plt. / Plh.)
            </h6>
            <small class="text-muted">Mengisi kekosongan pejabat struktural untuk persetujuan cuti, monitoring bawahan, disposisi, dan flag Tukin Plt.</small>
        </div>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalPlt">
            <i class="bi bi-plus-circle"></i> Tetapkan Plt. / Plh.
        </button>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-secondary">
                    <tr>
                        <th width="50">No</th>
                        <th>Pejabat Ditunjuk</th>
                        <th>Posisi Dirangkap</th>
                        <th>Jenis & Masa Berlaku</th>
                        <th>No SK / Keterangan</th>
                        <th>Status</th>
                        <th class="text-end" width="210">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pltList)): ?>
                        <?php foreach ($pltList as $idx => $plt): ?>
                        <tr>
                            <td><?= $idx + 1 ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($plt['nama_pegawai'] ?? '-') ?></div>
                                <small class="text-muted">
                                    Definitif: <?= esc($plt['jabatan_definitif'] ?? '-') ?> (<?= esc($plt['unit_definitif'] ?? '-') ?>)
                                </small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= esc($plt['nama_jabatan'] ?? '-') ?></div>
                                <small class="text-muted"><?= esc($plt['nama_unit'] ?? '-') ?></small>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark"><?= esc($plt['jenis'] ?? 'Plt') ?></span>
                                <div class="small text-muted mt-1">
                                    <?= esc($plt['tanggal_mulai']) ?> s.d. <?= !empty($plt['tanggal_selesai']) ? esc($plt['tanggal_selesai']) : 'Sekarang' ?>
                                </div>
                            </td>
                            <td>
                                <div><small><?= esc($plt['no_sk'] ?: '-') ?></small></div>
                                <?php if (!empty($plt['keterangan'])): ?>
                                    <small class="text-muted"><?= esc($plt['keterangan']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int) ($plt['is_aktif'] ?? 0) === 1): ?>
                                    <span class="badge bg-success">Aktif</span>
                                    <?php if ((int) ($plt['pending_cuti_count'] ?? 0) > 0): ?>
                                        <div class="mt-1">
                                            <span class="badge bg-danger"><?= (int) $plt['pending_cuti_count'] ?> cuti tertahan</span>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <?php if ((int) ($plt['is_aktif'] ?? 0) === 1): ?>
                                    <?php if ((int) ($plt['pending_cuti_count'] ?? 0) > 0): ?>
                                    <form method="post" action="<?= site_url('admin/pengaturan-struktur/plt/alihkan-cuti/' . (int) $plt['id']) ?>" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-warning mb-1" title="Alihkan pengajuan cuti menunggu ke Plt ini">
                                            <i class="bi bi-arrow-left-right"></i> Alihkan Cuti
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <form method="post" action="<?= site_url('admin/pengaturan-struktur/plt/nonaktif/' . (int) $plt['id']) ?>" class="d-inline" onsubmit="return confirm('Nonaktifkan penugasan Plt/Plh ini? Flag is_plt pada Data Tunjangan pegawai juga akan dicabut jika tidak ada Plt lain.');">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger mb-1">
                                            <i class="bi bi-x-circle"></i> Nonaktifkan
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Belum ada penugasan Plt./Plh.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL PLT / PLH ================= -->
<div class="modal fade" id="modalPlt" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= site_url('admin/pengaturan-struktur/plt/save') ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-badge text-primary"></i> Tetapkan Pejabat Sementara (Plt. / Plh.)</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jabatan yang Dirangkap <span class="text-danger">*</span></label>
                            <select name="jabatan_id" id="plt_jabatan_id" class="form-select" required>
                                <option value="">-- Pilih Jabatan --</option>
                                <?php foreach ($jabatan as $j): ?>
                                    <?php if (in_array($j['level'], ['pejabat_struktural', 'pimpinan'], true)): ?>
                                    <option value="<?= (int) $j['id'] ?>"><?= esc($j['nama']) ?> (<?= esc(ucfirst($j['kelompok'])) ?>)</option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Unit Kerja yang Dirangkap <span class="text-danger">*</span></label>
                            <select name="unit_kerja_id" id="plt_unit_kerja_id" class="form-select" required>
                                <option value="">-- Pilih Unit Kerja --</option>
                                <?php foreach ($unitKerja as $u): ?>
                                    <option value="<?= (int) $u['id'] ?>"><?= esc($u['nama']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Pegawai yang Ditunjuk <span class="text-danger">*</span></label>
                            <select name="pegawai_id" id="plt_pegawai_id" class="form-select" required>
                                <option value="">-- Pilih Pegawai Aktif --</option>
                                <?php foreach (($pegawaiAktif ?? []) as $pa): ?>
                                    <option value="<?= (int) $pa['id'] ?>">
                                        <?= esc($pa['nama']) ?> — <?= esc($pa['nama_jabatan'] ?? '-') ?> (<?= esc($pa['singkatan_unit'] ?? '-') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Jenis Penugasan</label>
                            <select name="jenis" class="form-select">
                                <option value="Plt">Plt. (Pelaksana Tugas)</option>
                                <option value="Plh">Plh. (Pelaksana Harian)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Mulai (TMT) <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal Selesai (Opsional)</label>
                            <input type="date" name="tanggal_selesai" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Nomor SK / Sprint</label>
                            <input type="text" name="no_sk" class="form-control" placeholder="Contoh: 01/SK/XI/2026">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Mengisi kekosongan Kasubbag KUL">
                        </div>

                        <div class="col-12">
                            <div class="border rounded p-3 bg-light">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="alihkan_cuti" value="1" id="plt_alihkan_cuti" checked>
                                    <label class="form-check-label fw-semibold" for="plt_alihkan_cuti">
                                        Alihkan pengajuan cuti bawahan yang masih berstatus "Menunggu" ke Plt. ini
                                    </label>
                                </div>
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" name="sync_tukin_plt" value="1" id="plt_sync_tukin" checked>
                                    <label class="form-check-label fw-semibold" for="plt_sync_tukin">
                                        Aktifkan Flag <code>is_plt</code> pada Data Tunjangan Pegawai (Tukin)
                                    </label>
                                </div>
                                <div id="wrap-plt-tukin-opts" class="row g-2 mt-1 ps-4">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Tipe Rangkap Plt. (Juknis Tukin)</label>
                                        <select name="plt_tipe" class="form-select form-select-sm">
                                            <option value="diatas" selected>1 Tingkat di Atas (Terima Tukin Jabatan Dirangkap)</option>
                                            <option value="setingkat">Setingkat (+20% Tukin Jabatan Dirangkap)</option>
                                            <option value="dibawah">1 Tingkat di Bawah (+20% Tukin Jabatan Dirangkap)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold">Kelas Jabatan Dirangkap</label>
                                        <select name="plt_kelas_jabatan" class="form-select form-select-sm">
                                            <?php foreach (($kelasJabatanMap ?? []) as $kls => $nom): ?>
                                                <option value="<?= (int) $kls ?>" <?= (int) $kls === 9 ? 'selected' : '' ?>>
                                                    Kelas <?= (int) $kls ?> (Rp <?= number_format($nom, 0, ',', '.') ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Penugasan Plt.</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>




<!-- Modal -->
<div class="modal fade" id="modalStruktur" tabindex="-1">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= site_url('admin/pengaturan-struktur/save') ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Struktur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-2">
                        <label>Kelompok</label>
                        <select name="kelompok" id="kelompok" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="sekretariat">Sekretariat</option>
                            <option value="komisioner">Komisioner</option>
                        </select>
                    </div>

                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="mb-3 text-secondary">
                                <i class="bi bi-diagram-2"></i> Posisi Bawahan
                            </h6>

                            <div class="mb-2">
                                <label class="form-label">Jabatan</label>
                                <select name="jabatan_id"
                                        id="jabatan"
                                        class="form-select"
                                        required>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Unit Kerja</label>
                                <select name="unit_kerja_id"
                                        id="unit"
                                        class="form-select"
                                        required>
                                </select>
                            </div>

                            <small class="text-muted">
                                Pilih jabatan dan unit kerja posisi bawahan.
                            </small>
                        </div>
                    </div>

                    
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="mb-3 text-primary">
                                <i class="bi bi-person-check"></i> Atasan Langsung
                            </h6>

                            <div class="mb-2">
                                <label class="form-label">Jabatan Atasan</label>
                                <select name="atasan_jabatan_id"
                                        id="atasan_jabatan"
                                        class="form-select"
                                        required>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Unit Kerja Atasan</label>
                                <select name="atasan_unit_kerja_id"
                                        id="atasan_unit"
                                        class="form-select"
                                        required>
                                </select>
                            </div>

                            <small class="text-muted">
                                Pilih jabatan dan unit kerja tempat atasan bekerja.
                            </small>
                        </div>
                    </div>



                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
const jabatan = <?= json_encode($jabatan) ?>;
const unitKerja = <?= json_encode($unitKerja) ?>;

const kelompokSelect = document.getElementById('kelompok');
const jabatanSelect = document.getElementById('jabatan');
const unitSelect = document.getElementById('unit');
const atasanJabatanSelect = document.getElementById('atasan_jabatan');
const atasanUnitSelect = document.getElementById('atasan_unit');

function resetSelect(el) {
    el.innerHTML = '<option value="">-- Pilih --</option>';
}

kelompokSelect.addEventListener('change', function () {
    const kelompok = this.value;

    resetSelect(jabatanSelect);
    resetSelect(unitSelect);
    resetSelect(atasanJabatanSelect);
    resetSelect(atasanUnitSelect);

    if (!kelompok) return;

    // Jabatan sesuai kelompok
    jabatan
        .filter(j => j.kelompok === kelompok)
        .forEach(j => {
            jabatanSelect.innerHTML += `<option value="${j.id}">${j.nama}</option>`;
            atasanJabatanSelect.innerHTML += `<option value="${j.id}">${j.nama}</option>`;
        });

    // Unit kerja sesuai kelompok
    unitKerja
        .filter(u => u.kelompok === kelompok)
        .forEach(u => {
            unitSelect.innerHTML += `<option value="${u.id}">${u.nama}</option>`;
            atasanUnitSelect.innerHTML += `<option value="${u.id}">${u.nama}</option>`;
        });
});

// Pre-fill modal Plt saat klik tombol "Tunjuk Plt." dari alert posisi kosong
document.querySelectorAll('.btn-tunjuk-plt').forEach(btn => {
    btn.addEventListener('click', function () {
        const jId = this.getAttribute('data-jabatan-id') || '';
        const uId = this.getAttribute('data-unit-id') || '';
        const jEl = document.getElementById('plt_jabatan_id');
        const uEl = document.getElementById('plt_unit_kerja_id');
        if (jEl) jEl.value = jId;
        if (uEl) uEl.value = uId;
    });
});

// Toggle opsi Tukin Plt di dalam modal
const chkSyncTukin = document.getElementById('plt_sync_tukin');
const wrapTukinOpts = document.getElementById('wrap-plt-tukin-opts');
if (chkSyncTukin && wrapTukinOpts) {
    chkSyncTukin.addEventListener('change', function () {
        wrapTukinOpts.style.display = this.checked ? '' : 'none';
    });
}
</script>
<?= $this->endSection() ?>
