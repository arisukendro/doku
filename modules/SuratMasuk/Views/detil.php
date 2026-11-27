<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
    .sm-head {
        background: linear-gradient(135deg, #0d5ca8 0%, #1783d1 58%, #56b9ff 100%);
        border-radius: .85rem;
        padding: 1rem 1.1rem;
        border: 1px solid rgba(255,255,255,.2);
        box-shadow: 0 8px 20px rgba(13, 92, 168, 0.2);
    }
    .sm-head,
    .sm-head h5,
    .sm-head small,
    .sm-head span {
        color: #fff !important;
    }
    .sm-head h5 { margin: 0; font-weight: 700; }
    .sm-head-sub { color: rgba(255,255,255,.95) !important; }
    .sm-chip {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 999px;
        padding: .25rem .65rem;
        font-size: .82rem;
        font-weight: 600;
    }
    .sm-subject {
        background: #fff;
        border: 1px solid #d8e7f8;
        border-left: 5px solid #1783d1;
        border-radius: .85rem;
        box-shadow: 0 8px 20px rgba(2, 32, 71, 0.08);
        padding: 1rem 1.1rem;
    }
    .sm-subject-label {
        font-size: .78rem;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        margin-bottom: .35rem;
    }
    .sm-subject-title {
        margin: 0;
        color: #0f2f53;
        font-size: 1.05rem;
        font-weight: 400;
        line-height: 1.35;
    }
    .sm-info-title {
        color: #163a66;
        font-weight: 700;
        margin-bottom: .75rem;
    }
    .sm-info-card {
        background: #fff;
        border: 1px solid #e7edf7;
        border-radius: .8rem;
        padding: .85rem .9rem;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 45, 80, 0.05);
    }
    .sm-info-card small {
        color: #6b7f99;
    }
</style>

<div class="sm-head mb-3">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h5 class="mb-1">Detail Surat Masuk</h5>
            <small class="sm-head-sub d-block">Ringkasan surat dan disposisi internal</small>
        </div>
        <?php if (!empty($surat['berkas'])): ?>
            <a href="<?= base_url('uploads/surat_masuk/' . $surat['berkas']) ?>"
               target="_blank"
               class="btn btn-outline-light">
                <i class="bi bi-download"></i> Unduh
            </a>
        <?php endif ?>
    </div>
</div>

<div class="sm-subject mb-3">
    <div class="sm-subject-label">Perihal Surat</div>
    <h2 class="sm-subject-title"><?= esc($surat['perihal'] ?? '-') ?></h2>
</div>

<div class="mb-4">
    <div class="sm-info-title">Informasi Surat</div>
    <div class="row g-3 text-muted">
        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-envelope-paper fs-5 text-primary"></i>
                <div>
                    <small>Pengirim</small><br>
                    <span><?= esc($surat['pengirim']) ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-hash fs-5 text-primary"></i>
                <div>
                    <small>Nomor Surat</small><br>
                    <span><?= esc($surat['nomor_surat']) ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-calendar-event fs-5 text-primary"></i>
                <div>
                    <small>Tanggal Surat</small><br>
                    <span><?= tanggal_indonesia($surat['tanggal_surat']) ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-inbox fs-5 text-primary"></i>
                <div>
                    <small>Diterima</small><br>
                    <span><?= tanggal_indonesia($surat['tanggal_diterima']) ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-shield-lock fs-5 text-primary"></i>
                <div>
                    <small>Sifat Surat</small><br>
                    <?php $sifat = $surat['sifat_surat'] ?? 'Biasa'; ?>
                    <span class="badge <?= ($sifat === 'Rahasia') ? 'bg-danger' : 'bg-secondary' ?>"><?= esc($sifat) ?></span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-tags fs-5 text-primary"></i>
                <div>
                    <small>Tags</small><br>
                    <?php if (!empty($surat['tags'])): ?>
                        <span class="badge bg-info text-dark text-wrap" style="word-break: break-word;"><?= esc($surat['tags']) ?></span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif ?>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="sm-info-card d-flex gap-2 align-items-start">
                <i class="bi bi-person-fill fs-5 text-primary"></i>
                <div>
                    <small>Dibuat Oleh</small><br>
                    <?php if (!empty($surat['nama_pembuat'])): ?>
                        <span><?= esc($surat['nama_pembuat']) ?></span>
                    <?php else: ?>
                        <span class="text-muted">-</span>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </div>
</div>

<ul class="nav nav-tabs mb-3">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabPreview">
            <i class="bi bi-file-earmark-pdf"></i> Preview
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabLampiran">
            <i class="bi bi-paperclip"></i> Lampiran
            <?php if (!empty($lampiran)): ?>
                <span class="badge bg-secondary"><?= count($lampiran) ?></span>
            <?php endif ?>
        </button>
    </li>

    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabDisposisi">
            <i class="bi bi-share"></i> Disposisi
        </button>
    </li>
</ul>


<div class="tab-content">
  <!-- ================= PREVIEW ================= -->
    <div class="tab-pane fade show active" id="tabPreview">
        <?php if ($surat['berkas']): ?>
            <div class="ratio ratio-4x3">
                <iframe src="<?= base_url('uploads/surat_masuk/' . $surat['berkas']) ?>"></iframe>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">Tidak ada berkas.</div>
        <?php endif ?>
    </div>

    <!-- ================= DISPOSISI ================= -->
    <div class="tab-pane fade " id="tabDisposisi">

        <?php if (!empty($canDisposisi)): ?>
            <form method="post" action="<?= site_url('suratmasuk/disposisi/' . $surat['id']) ?>" class="mb-4 js-disposisi-form">
                <?= csrf_field() ?>

                <div class="row g-2">
                    <?php if ($userLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')): ?>
                        <div class="col-md-4">
                            <label>Dari</label>
                            <select name="dari_user_id" id="dariUserSelect" class="form-select select2" required>
                                <option value="">-- Pilih Pengirim Disposisi --</option>
                                <?php foreach ($users as $u): ?>
                                    <option value="<?= $u['id'] ?>">
                                        <?= esc($u['nama']) ?> (<?= esc($u['jabatan']) ?> - <?= esc($u['unit']) ?>)
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <input type="hidden" name="dari_user_id" value="<?= (int) $userId ?>">
                        <div class="col-md-4">
                            <label>Dari</label>
                            <?php
                              $currentUser = null;
                              foreach ($users as $u) {
                                  if ((int) $u['id'] === (int) $userId) {
                                      $currentUser = $u;
                                      break;
                                  }
                              }
                            ?>
                            <input type="text" class="form-control" readonly
                                   value="<?= esc(($currentUser['nama'] ?? '-') . ' (' . ($currentUser['jabatan'] ?? '-') . ' - ' . ($currentUser['unit'] ?? '-') . ')') ?>">
                        </div>
                    <?php endif; ?>

                    <div class="col-md-4">
                        <label>Tujuan</label>
                        <select name="ke_user_id[]" id="keUserSelect" class="form-select select2" multiple required>
                            <?php if (!($userLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk'))): ?>
                                <?php foreach (($tujuanDisposisi ?? []) as $u): ?>
                                    <option value="<?= $u['id'] ?>">
                                        <?= esc($u['nama']) ?> (<?= esc($u['jabatan']) ?> - <?= esc($u['unit']) ?>)
                                    </option>
                                <?php endforeach ?>
                            <?php endif; ?>
                        </select>
                        <?php if ($userLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')): ?>
                            <small id="tujuanDisposisiHint" class="text-muted">Pilih "Dari" terlebih dahulu agar daftar tujuan menyesuaikan struktur.</small>
                        <?php else: ?>
                            <small class="text-muted">Hanya bisa disposisi ke pegawai selevel atau bawahan</small>
                        <?php endif; ?>
                    </div>


                    <div class="col-md-3">
                        <label>Catatan</label>
                        <input type="text" name="catatan" class="form-control" required>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Kirim</button>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="alert alert-warning">
                Anda belum dapat memberikan disposisi surat ini.
                Disposisi awal hanya dapat dibuat oleh jabatan tertinggi Sekretariat/Komisioner atau admin/operator.
                Pegawai lain dapat meneruskan setelah menerima disposisi.
            </div>
        <?php endif ?>

        <?php if ($disposisi): ?>
            <div class="table-responsive bg-light rounded p-3 shadow-sm">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="bg-light fw-semibold text-secondary">
                        <tr>
                            <th>Dari</th>
                            <th>Ke</th>
                            <th>Isi Disposisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($disposisi as $d): ?>
                            <tr>
                                <td>
                                    <strong><?= esc($d['dari_nama']) ?></strong><br>
                                    <small><?= esc($d['dari_jabatan'] ?? '-') ?> - <?= esc($d['dari_unit'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <strong><?= esc($d['ke_nama']) ?></strong><br>
                                    <small><?= esc($d['ke_jabatan'] ?? '-') ?> - <?= esc($d['ke_unit'] ?? '-') ?></small>
                                </td>
                                <td>
                                    <?php
                                        $dtDisposisi = new DateTime((string) ($d['created_at'] ?? 'now'));
                                        $hariMap = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
                                        $bulanMap = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
                                        $hariLabel = $hariMap[(int) $dtDisposisi->format('N')] ?? $dtDisposisi->format('l');
                                        $tanggalLabel = (int) $dtDisposisi->format('j') . ' ' . ($bulanMap[(int) $dtDisposisi->format('n')] ?? $dtDisposisi->format('M')) . ' ' . $dtDisposisi->format('Y');
                                    ?>
                                    <div><?= esc($d['catatan']) ?></div>
                                    <div class="small text-muted mt-1">
                                        <?= esc($hariLabel . ', ' . $tanggalLabel . ' ' . $dtDisposisi->format('H:i')) ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?php if ($d['dari_user_id'] == $userId || $userLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')): ?>
                                        <form method="post" action="<?= site_url('suratmasuk/hapusdisposisi/' . $d['id']) ?>" class="d-inline" onsubmit="return confirm('Hapus disposisi?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus disposisi">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-secondary">Belum ada disposisi.</div>
        <?php endif ?>

    </div>

    <!-- ================= LAMPIRAN ================= -->
    <div class="tab-pane fade" id="tabLampiran">

        <?php if (!empty($lampiran)): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="40">No</th>
                            <th>Nama File</th>
                            <th width="120">Ukuran</th>
                            <th width="120" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lampiran as $i => $l): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>

                                <td>
                                    <i class="bi bi-paperclip text-secondary"></i>
                                    <?= esc($l['nama_file']) ?>
                                </td>

                                <td>
                                    <?= number_format($l['ukuran'] / 1024, 1) ?> KB
                                </td>

                                <td class="text-center text-nowrap">

                                    <!-- DOWNLOAD -->
                                    <a href="<?= base_url('uploads/surat_masuk/' . $l['file_path']) ?>"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-download"></i>
                                    </a>

                                    <!-- DELETE -->
                                    <?php if ($userLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')): ?>
                                        <a href="<?= site_url('suratmasuk/hapuslampiran/' . $l['id']) ?>"
                                        onclick="return confirm('Hapus lampiran ini?')"
                                        class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php endif ?>

                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-secondary">
                <i class="bi bi-info-circle"></i>
                Tidak ada lampiran tambahan.
            </div>
        <?php endif ?>

    </div>


    
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<?php if ($userLevel === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fromSelect = document.getElementById('dariUserSelect');
    const toSelect = document.getElementById('keUserSelect');
    const hint = document.getElementById('tujuanDisposisiHint');
    const tujuanMap = <?= json_encode($tujuanDisposisiMap ?? [], JSON_UNESCAPED_UNICODE) ?>;

    if (!fromSelect || !toSelect) return;

    const getTargets = function (fromUserId) {
        const key = String(fromUserId || '');
        if (!key) return [];

        if (Object.prototype.hasOwnProperty.call(tujuanMap, key)) {
            return Array.isArray(tujuanMap[key]) ? tujuanMap[key] : [];
        }

        const numericKey = Number(key);
        if (!Number.isNaN(numericKey) && Object.prototype.hasOwnProperty.call(tujuanMap, numericKey)) {
            return Array.isArray(tujuanMap[numericKey]) ? tujuanMap[numericKey] : [];
        }

        for (const [k, v] of Object.entries(tujuanMap)) {
            if (String(k) === key) {
                return Array.isArray(v) ? v : [];
            }
        }

        return [];
    };

    const renderTargets = function (fromUserId) {
        const selectedFrom = String(fromUserId || '');
        const targets = getTargets(selectedFrom);

        toSelect.innerHTML = '';
        targets.forEach(function (u) {
            const opt = document.createElement('option');
            opt.value = String(u.id);
            opt.textContent = `${u.nama} (${u.jabatan} - ${u.unit})`;
            toSelect.appendChild(opt);
        });

        toSelect.disabled = !selectedFrom || targets.length === 0;

        if (hint) {
            if (!selectedFrom) {
                hint.textContent = 'Pilih "Dari" terlebih dahulu agar daftar tujuan menyesuaikan struktur.';
            } else if (targets.length === 0) {
                hint.textContent = 'Tidak ada tujuan selevel/bawahan yang tersedia untuk pengirim terpilih.';
            } else {
                hint.textContent = 'Bisa pilih lebih dari satu penerima (selevel/bawahan dari pengirim terpilih).';
            }
        }

        if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
            jQuery(toSelect).prop('disabled', toSelect.disabled).val(null).trigger('change.select2');
        }
    };

    renderTargets('');
    fromSelect.addEventListener('change', function () {
        renderTargets(this.value);
    });

    if (window.jQuery && typeof jQuery.fn.select2 === 'function') {
        jQuery(fromSelect).on('select2:select', function () {
            renderTargets(this.value);
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-disposisi-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('button[type="submit"], button:not([type])');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.dataset.origText = btn.textContent;
                btn.textContent = 'Mengirim...';
            }
        });
    });
});
</script>
<?php endif; ?>
<?= $this->endSection() ?>
