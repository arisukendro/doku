<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php $canUpdateModeAbsensi = in_array(session('level'), ['admin', 'super'], true); ?>
<?php $canPersistWfaSchedule = !empty($canPersistWfaSchedule); ?>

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

<div class="sm-head d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
  <div>
    <h5 class="mb-1 d-inline-flex align-items-center gap-2">
      <i class="bi bi-clipboard-data"></i>
      <span>Rekapitulasi Absensi</span>
    </h5>
    <small class="sm-head-sub d-block">Monitoring dan rekapitulasi absensi harian pegawai</small>
    <?php $isModeLokal = ($modeAbsensiLokasi ?? 'jaringan_internet') === 'jaringan_lokal'; ?>
  </div>
  <div class="d-flex align-items-center gap-2 flex-wrap">
    <button type="button" class="btn btn-sm btn-light text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#modalTambahAbsen">
      <i class="bi bi-plus-circle me-1"></i>Tambah Absen
    </button>
    <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalCetak">
      <i class="bi bi-printer me-1"></i>Cetak
    </button>
    <?php if ($canUpdateModeAbsensi): ?>
      <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalModeAbsensi">
        <i class="bi bi-gear me-1"></i>Mode Absensi
      </button>
      <a href="<?= site_url('admin/absensi/wfa') ?>"
         class="btn btn-sm btn-outline-light <?= $canPersistWfaSchedule ? '' : 'disabled' ?>"
         <?= $canPersistWfaSchedule ? '' : 'aria-disabled="true"' ?>>
        <i class="bi bi-people me-1"></i>Atur WFA
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($canUpdateModeAbsensi): ?>
<div class="modal fade" id="modalModeAbsensi" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/absensi/update-mode-lokasi') ?>" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title"><i class="bi bi-sliders"></i> Pengaturan Mode Absensi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2 text-muted small">
          Pilih mode validasi absensi.
        </div>
        <div class="alert alert-light border small">
          <div><strong>Jaringan Internet:</strong> GPS dan kamera selfie digunakan saat absen.</div>
          <div><strong>Jaringan Lokal:</strong> GPS dan kamera selfie dinonaktifkan, absen diproses tanpa foto.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Mode Absensi</label>
          <select name="mode_absensi_lokasi" class="form-select" required>
            <option value="jaringan_internet" <?= !$isModeLokal ? 'selected' : '' ?>>Jaringan Internet (GPS Wajib)</option>
            <option value="jaringan_lokal" <?= $isModeLokal ? 'selected' : '' ?>>Jaringan Lokal (GPS + Kamera Nonaktif)</option>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<div class="bg-light border rounded p-3 mb-3 shadow-sm">
  <form method="get" class="row g-2 align-items-end">
    <div class="col-12 col-md-4">
      <label class="form-label small text-muted mb-1">Pegawai</label>
      <select name="pegawai_id" class="form-select select2" onchange="this.form.submit()">
        <option value="">Semua Pegawai</option>
        <?php foreach ($pegawaiList as $p): ?>
          <option value="<?= $p['id'] ?>" <?= ($filterPegawai == $p['id']) ? 'selected' : '' ?>>
            <?= esc($p['nama']) ?> <?= isset($p['nama_jabatan']) ? '(' . esc($p['nama_jabatan']) . ')' : '' ?>
          </option>
        <?php endforeach ?>
      </select>
    </div>

    <div class="col-6 col-md-3">
      <label class="form-label small text-muted mb-1">Dari Tanggal</label>
      <input type="date" name="tanggal_from" class="form-control" value="<?= esc($tanggal_from) ?>" onchange="this.form.submit()">
    </div>

    <div class="col-6 col-md-3">
      <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
      <input type="date" name="tanggal_to" class="form-control" value="<?= esc($tanggal_to) ?>" onchange="this.form.submit()">
    </div>

    <div class="col-12 col-md-2 d-flex gap-2">
      <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-funnel me-1"></i>Filter
      </button>
      <a href="<?= current_url() ?>" class="btn btn-outline-secondary w-100">
        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
      </a>
    </div>
  </form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead class="table-light text-center">
      <tr>
        <th width="60" rowspan="2">No</th>
        <th rowspan="2">Nama Pegawai</th>
        <th rowspan="2">Hari / Tanggal</th>
        <th rowspan="2">Shift</th>
        <th colspan="4">Masuk</th>
        <th colspan="4">Pulang</th>
        <th rowspan="2">Aksi</th>
      </tr>
      <tr>
        <th>Waktu</th>
        <th>Terlambat</th>
        <th>Jarak</th>
        <th>Foto</th>
        <th>Waktu</th>
        <th>Pulang Awal</th>
        <th>Jarak</th>
        <th>Foto</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!empty($rekap)): ?>
        <?php $no = 1 + (15 * (($pager->getCurrentPage('rekapabsen') ?? 1) - 1)); ?>
        <?php foreach ($rekap as $r): ?>
          <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td>
              <div><?= esc($r['nama_pegawai'] ?? '-') ?></div>
              <div class="small text-muted">
                <?= esc($r['nama_jabatan'] ?? '-') ?> - <?= esc($r['singkatan_unit'] ?? '-') ?>
              </div>
            </td>
            <td class="text-center">
              <div class="small text-muted">
                <?= esc(trim(explode(',', hari_tanggal($r['tanggal']))[0] ?? '')) ?>
              </div>
              <div><?= date('d M Y', strtotime($r['tanggal'])) ?></div>
            </td>
            <td class="text-center">
              <span class="badge bg-primary-subtle text-primary-emphasis"><?= esc($r['nama_shift'] ?? '-') ?></span>
            </td>
            <td class="text-center"><?= !empty($r['jam_masuk']) ? esc(substr((string) $r['jam_masuk'], 0, 5)) : '-' ?></td>
            <td class="text-center"><?= isset($r['menit_telat_masuk']) && $r['menit_telat_masuk'] !== null ? esc((string) $r['menit_telat_masuk']) . ' menit' : '-' ?></td>
            <td class="text-center"><?= isset($r['jarak_masuk']) && $r['jarak_masuk'] !== null ? esc((string) $r['jarak_masuk']) . ' m' : '-' ?></td>
            <td class="text-center">
              <?php if (!empty($r['foto_masuk'])): ?>
                <a href="<?= base_url((string) $r['foto_masuk']) ?>" target="_blank">
                  <img src="<?= base_url((string) $r['foto_masuk']) ?>" height="40" class="rounded border">
                </a>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td class="text-center"><?= !empty($r['jam_pulang']) ? esc(substr((string) $r['jam_pulang'], 0, 5)) : '-' ?></td>
            <td class="text-center"><?= isset($r['menit_pulang_cepat']) && $r['menit_pulang_cepat'] !== null ? esc((string) $r['menit_pulang_cepat']) . ' menit' : '-' ?></td>
            <td class="text-center"><?= isset($r['jarak_pulang']) && $r['jarak_pulang'] !== null ? esc((string) $r['jarak_pulang']) . ' m' : '-' ?></td>
            <td class="text-center">
              <?php if (!empty($r['foto_pulang'])): ?>
                <a href="<?= base_url((string) $r['foto_pulang']) ?>" target="_blank">
                  <img src="<?= base_url((string) $r['foto_pulang']) ?>" height="40" class="rounded border">
                </a>
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td class="text-center">
              <div class="d-flex flex-column align-items-start gap-1">
                <div class="d-inline-flex align-items-center gap-1">
                  <span class="badge bg-success">Masuk</span>
                  <?php if (($r['status_wajah_masuk'] ?? '') === 'manual' && !empty($r['masuk_id'])): ?>
                    <i class="bi bi-info-circle text-primary"
                       role="button"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       data-bs-html="true"
                       title="Catatan khusus: <?= esc($r['catatan_masuk'] ?: '-') ?><br>Ditambahkan oleh: <?= esc($r['created_by_masuk'] ?? '-') ?>"></i>
                    <button type="button"
                            class="btn btn-sm btn-warning btn-edit-manual"
                            data-id="<?= (int) $r['masuk_id'] ?>"
                            data-nama="<?= esc($r['nama_pegawai'] ?? '-') ?>"
                            data-tanggal="<?= esc($r['tanggal'] ?? '') ?>"
                            data-jam="<?= esc(!empty($r['jam_masuk']) ? substr((string) $r['jam_masuk'], 0, 5) : '') ?>"
                            data-tipe="masuk"
                            data-shift="<?= esc($r['shift_id_masuk'] ?? '') ?>"
                            data-catatan="<?= esc($r['catatan_masuk'] ?? '') ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger btn-delete-manual" data-id="<?= (int) $r['masuk_id'] ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </div>
                <div class="d-inline-flex align-items-center gap-1">
                  <span class="badge bg-danger">Pulang</span>
                  <?php if (($r['status_wajah_pulang'] ?? '') === 'manual' && !empty($r['pulang_id'])): ?>
                    <i class="bi bi-info-circle text-primary"
                       role="button"
                       data-bs-toggle="tooltip"
                       data-bs-placement="top"
                       data-bs-html="true"
                       title="Catatan khusus: <?= esc($r['catatan_pulang'] ?: '-') ?><br>Ditambahkan oleh: <?= esc($r['created_by_pulang'] ?? '-') ?>"></i>
                    <button type="button"
                            class="btn btn-sm btn-warning btn-edit-manual"
                            data-id="<?= (int) $r['pulang_id'] ?>"
                            data-nama="<?= esc($r['nama_pegawai'] ?? '-') ?>"
                            data-tanggal="<?= esc($r['tanggal'] ?? '') ?>"
                            data-jam="<?= esc(!empty($r['jam_pulang']) ? substr((string) $r['jam_pulang'], 0, 5) : '') ?>"
                            data-tipe="pulang"
                            data-shift="<?= esc($r['shift_id_pulang'] ?? '') ?>"
                            data-catatan="<?= esc($r['catatan_pulang'] ?? '') ?>">
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-danger btn-delete-manual" data-id="<?= (int) $r['pulang_id'] ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </div>
              </div>
            </td>

          </tr>
        <?php endforeach; ?>
      <?php else: ?>
        <tr><td colspan="13" class="text-center text-muted py-3">Belum ada data pada periode ini</td></tr>
      <?php endif; ?>
    </tbody>
  </table>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <?= $pager->links('rekapabsen', 'bootstrap') ?>
    <small class="text-muted">Total: <?= $pager->getTotal('rekapabsen') ?> baris</small>
  </div>
</div>

<!-- Modal Cetak -->
<div class="modal fade" id="modalCetak" tabindex="-1" aria-labelledby="modalCetakLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('/admin/absensi/cetakPDF') ?>" target="_blank" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header">
        <h5 class="modal-title" id="modalCetakLabel"><i class="bi bi-printer"></i> Cetak Rekap Absensi</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Pilih Pegawai</label>
          <select name="pegawai_id" id="cetakPegawaiSelect" class="form-select select2">
            <option value="all">Semua Pegawai</option>
            <?php foreach ($pegawaiList as $p): ?>
              <option value="<?= $p['id'] ?>"><?= esc($p['nama']) ?> <?= isset($p['nama_jabatan']) ? '(' . esc($p['nama_jabatan']) . ')' : '' ?></option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="mb-3">
          <label class="form-label">Dari Tanggal</label>
          <input type="date" name="tanggal_from" class="form-control" value="<?= esc($tanggal_from) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Sampai Tanggal</label>
          <input type="date" name="tanggal_to" class="form-control" value="<?= esc($tanggal_to) ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Format Output</label>
          <select name="output" class="form-select" required>
            <option value="pdf">PDF</option>
            <option value="excel">Excel</option>
          </select>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Cetak</button>
      </div>
    </form>
  </div>
</div>
<!-- Modal Tambah Absen -->
<div class="modal fade" id="modalTambahAbsen" tabindex="-1">
  <div class="modal-dialog modal-lg"> <!-- modal diperlebar -->
    <form id="formTambahAbsen"
          class="modal-content"
          enctype="multipart/form-data">

      <?= csrf_field() ?>

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-plus-circle"></i> Tambah Absen Pegawai
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">

          <!-- =======================
               KOLOM KIRI
          ======================== -->
          <div class="col-md-6">

            <div class="mb-3">
              <label class="form-label">Pegawai</label>
              <select name="pegawai_id" class="form-select select2" required>
                <option value="" selected>-- Pilih --</option>
                <?php foreach ($pegawaiList as $p): ?>
                  <option value="<?= $p['id'] ?>">
                    <?= esc($p['nama']) ?>
                  </option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Jam</label>
              <input type="time" name="jam" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Tipe Absen</label>
              <select name="tipe" class="form-select" required>
                <option value="masuk">Masuk</option>
                <option value="pulang">Pulang</option>
              </select>
            </div>

          </div>

          <!-- =======================
               KOLOM KANAN
          ======================== -->
          <div class="col-md-6">

            <div class="mb-3">
              <label class="form-label">Shift</label>
              <select name="shift_id" class="form-select" required>
                <?php foreach ($shiftPegawai as $s): ?>
                  <option value="<?= $s['id'] ?>">
                    <?= esc($s['nama_shift']) ?>
                    (<?= $s['jam_masuk'] ?> - <?= $s['jam_pulang'] ?>)
                  </option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Bukti Pendukung</label>
              <input type="file"
                     name="selfie"
                     class="form-control"
                     accept="image/*"
                     required>
              <small class="text-muted">
                Foto data di mesin finger atau surat pernyataan
              </small>
            </div>

            <div class="mb-3">
              <label class="form-label">Catatan Khusus</label>
          <textarea name="catatan_khusus"
                        class="form-control"
                        rows="4"
                        placeholder="Contoh: HP tertinggal"
                        required></textarea>
          </div>

          </div>

        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Batal
        </button>
        <button type="submit" class="btn btn-primary">
          Simpan
        </button>
      </div>

    </form>
  </div>
</div>

<!-- Modal Edit Absen Manual -->
<div class="modal fade" id="modalEditAbsen" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form id="formEditAbsen"
          class="modal-content"
          enctype="multipart/form-data">

      <?= csrf_field() ?>
      <input type="hidden" name="id" id="edit_id">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-pencil-square"></i> Edit Absen Manual
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Pegawai</label>
              <input type="text" class="form-control" id="edit_nama" readonly>
            </div>

            <div class="mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" id="edit_tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Jam</label>
              <input type="time" name="jam" id="edit_jam" class="form-control" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Tipe Absen</label>
              <select name="tipe" id="edit_tipe" class="form-select" required>
                <option value="masuk">Masuk</option>
                <option value="pulang">Pulang</option>
              </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label">Shift</label>
              <select name="shift_id" id="edit_shift_id" class="form-select" required>
                <?php foreach ($shiftPegawai as $s): ?>
                  <option value="<?= $s['id'] ?>">
                    <?= esc($s['nama_shift']) ?>
                    (<?= $s['jam_masuk'] ?> - <?= $s['jam_pulang'] ?>)
                  </option>
                <?php endforeach ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Bukti Pendukung (Opsional)</label>
              <input type="file"
                     name="selfie"
                     class="form-control"
                     accept="image/*">
              <small class="text-muted">
                Biarkan kosong jika tidak mengganti file.
              </small>
            </div>

            <div class="mb-3">
              <label class="form-label">Catatan Khusus</label>
              <textarea name="catatan_khusus"
                        id="edit_catatan_khusus"
                        class="form-control"
                        rows="4"
                        required></textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Batal
        </button>
        <button type="submit" class="btn btn-primary">
          Simpan
        </button>
      </div>
    </form>
  </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(function (el) {
    new bootstrap.Tooltip(el);
  });

  const editButtons = document.querySelectorAll('.btn-edit-manual');
  editButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.getElementById('edit_id').value = btn.dataset.id || '';
      document.getElementById('edit_nama').value = btn.dataset.nama || '';
      document.getElementById('edit_tanggal').value = btn.dataset.tanggal || '';
      document.getElementById('edit_jam').value = btn.dataset.jam || '';
      document.getElementById('edit_tipe').value = btn.dataset.tipe || 'masuk';
      document.getElementById('edit_shift_id').value = btn.dataset.shift || '';
      document.getElementById('edit_catatan_khusus').value = btn.dataset.catatan || '';

      const modalEl = document.getElementById('modalEditAbsen');
      const modal = new bootstrap.Modal(modalEl);
      modal.show();
    });
  });
});

document.getElementById('formTambahAbsen').addEventListener('submit', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("<?= site_url('/admin/absensi/create') ?>", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if (res.status) {

            // 1. Tutup modal dulu
            const modalEl = document.getElementById('modalTambahAbsen');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();

            // 2. Baru tampilkan notifikasi
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                });
            }, 300);

            // 3. Reload halaman
            setTimeout(() => {
                location.reload();
            }, 1800);

        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: res.message
            });
        }

    })
    .catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan sistem'
        });
        console.error(err);
    });
});

document.getElementById('formEditAbsen').addEventListener('submit', function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("<?= site_url('/admin/absensi/update') ?>", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if (res.status) {
            const modalEl = document.getElementById('modalEditAbsen');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();

            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                });
            }, 300);

            setTimeout(() => {
                location.reload();
            }, 1800);

        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: res.message
            });
        }

    })
    .catch(err => {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Terjadi kesalahan sistem'
        });
        console.error(err);
    });
});

document.querySelectorAll('.btn-delete-manual').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const id = btn.dataset.id || '';

        Swal.fire({
            icon: 'warning',
            title: 'Hapus absen manual?',
            text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
            showCancelButton: true,
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (!result.isConfirmed) return;

            const formData = new FormData();
            formData.append('id', id);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            fetch("<?= site_url('/admin/absensi/delete') ?>", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(res => {
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1500,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 1600);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: res.message
                    });
                }
            })
            .catch(err => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan sistem'
                });
                console.error(err);
            });
        });
    });
});

</script>

<?= $this->endSection() ?>
