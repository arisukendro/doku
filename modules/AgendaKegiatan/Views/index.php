<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .kegiatan-hero {
    background: linear-gradient(135deg, #7a4c00 0%, #b57500 58%, #e6ac32 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(122, 76, 0, 0.2);
  }
  .kegiatan-hero h5 {
    margin: 0;
    font-weight: 700;
  }
  .kegiatan-hero-sub {
    color: rgba(255,255,255,.9);
  }
  .kegiatan-stat-card {
    border: 1px solid #e9edf3;
    border-radius: 12px;
    padding: .9rem;
    background: #fff;
    height: 100%;
  }
  .kegiatan-stat-label {
    font-size: .78rem;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: .02em;
  }
  .kegiatan-stat-value {
    font-size: 1.45rem;
    font-weight: 700;
    line-height: 1.2;
  }
  .kegiatan-filter-panel {
    border: 1px solid #dee2e6;
    border-radius: .25rem;
    background: #f8f9fa;
    padding: 1rem;
    box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
  }
  .kegiatan-table-wrap {
    background: #f8f9fa;
    border-radius: .5rem;
    padding: 1rem;
    box-shadow: 0 .125rem .25rem rgba(0, 0, 0, .075);
  }
  .kegiatan-table td {
    vertical-align: middle;
  }
  .kegiatan-judul {
    color: #1e293b;
    /* font-weight: 600; */
    text-decoration: none;
  }
  .kegiatan-table tr.row-clickable {
    cursor: pointer;
  }
</style>

<div class="kegiatan-hero mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Agenda Kegiatan</h5>
      <small class="kegiatan-hero-sub">Pencatatan aktivitas dan dokumentasi kegiatan harian</small>
    </div>
    <div class="d-flex gap-2">
      <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle"></i> Baru
      </button>
      <?php if ((string) session('level') === 'admin' || ((string) session('level') === 'operator' && has_app_role('operator_agenda_kegiatan'))): ?>
      <button class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalPrint">
        <i class="bi bi-printer"></i> Katalog
      </button>
      <?php endif ?>
    </div>
  </div>
</div>

<div class="row g-2 mb-3">
  <div class="col-6 col-lg-3">
    <div class="kegiatan-stat-card">
      <div class="kegiatan-stat-label">Total</div>
      <div class="kegiatan-stat-value text-primary"><?= (int) ($stats['total_filtered'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="kegiatan-stat-card">
      <div class="kegiatan-stat-label">7 Hari</div>
      <div class="kegiatan-stat-value text-info"><?= (int) ($stats['minggu_ini'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="kegiatan-stat-card">
      <div class="kegiatan-stat-label">Bulan ini</div>
      <div class="kegiatan-stat-value text-success"><?= (int) ($stats['bulan_ini'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="kegiatan-stat-card">
      <div class="kegiatan-stat-label">Saya</div>
      <div class="kegiatan-stat-value text-secondary"><?= (int) ($stats['dibuat_saya'] ?? 0) ?></div>
    </div>
  </div>
  <div class="col-12 col-md-6">
    <div class="kegiatan-stat-card">
      <div class="kegiatan-stat-label">
        <i class="bi bi-trophy-fill text-warning me-1"></i>Top Contributor
      </div>
      <div class="kegiatan-stat-value fs-6"><?= esc((string) ($stats['top_contributor_nama'] ?? '-')) ?></div>
      <div class="small text-muted mt-1">
        <?= (int) ($stats['top_contributor_total'] ?? 0) ?> agenda
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6">
    <div class="kegiatan-stat-card">
      <div class="kegiatan-stat-label">
        <i class="bi bi-award-fill text-success me-1"></i>Contributor of the Month
      </div>
      <div class="kegiatan-stat-value fs-6"><?= esc((string) ($stats['top_contributor_month_nama'] ?? '-')) ?></div>
      <div class="small text-muted mt-1">
        <?= (int) ($stats['top_contributor_month_total'] ?? 0) ?> agenda (bulan ini)
      </div>
    </div>
  </div>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
<div class="kegiatan-filter-panel mb-4">
  <form method="get" action="<?= site_url('agenda-kegiatan') ?>">
    <div class="row g-2">
      <div class="col-12 col-md-6 col-lg-4">
        <input type="text" name="q" class="form-control" placeholder="Cari judul atau tags..." value="<?= esc($keyword ?? '') ?>">
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <select class="form-select" name="tahun">
          <option value="">Semua</option>
          <?php foreach ($tahunList as $th): ?>
            <option value="<?= $th ?>" <?= ($tahun ?? '') == $th ? 'selected' : '' ?>><?= $th ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
      </div>
      <div class="col-12 col-md-12 col-lg-2">
        <a href="<?= site_url('agenda-kegiatan') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>
</div>

<div class="kegiatan-table-wrap">
  <?php if (empty($kegiatan)): ?>
    <div class="text-center text-muted py-5">
      <i class="bi bi-clipboard-x fs-2 mb-2 d-block"></i>
      <p class="mb-0">Tidak ada data yang ditemukan.</p>
    </div>
  <?php else: ?>
    <?php
      $currentLevelAgenda = (string) (session('level') ?? '');
      $isPrivilegedAgenda = $currentLevelAgenda === 'admin' || ($currentLevelAgenda === 'operator' && has_app_role('operator_agenda_kegiatan'));
      $canManageAnyAgenda = $isPrivilegedAgenda;
    ?>
    <div class="table-responsive">
      <table class="table table-striped table-hover align-middle mb-0 kegiatan-table">
        <thead class="table-light fw-semibold text-secondary">
          <tr>
            <th width="60" class="text-center px-3 py-2">No</th>
            <th width="170" class="px-3 py-2">Tanggal</th>
            <th class="px-3 py-2">Judul</th>
            <th width="180" class="px-3 py-2">Pembuat</th>
            <th width="130" class="text-center px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $today = date('Y-m-d'); ?>
          <?php $no = 1 + (10 * (((int) ($currentPage ?? 1)) - 1)); ?>
          <?php foreach ($kegiatan as $row): ?>
            <?php
              $tanggalInput = $row['created_at'] ?? $row['tanggal'] ?? null;
              $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
            ?>
            <tr>
              <td class="text-center text-muted px-3"><?= $no++ ?></td>
              <td class="px-3">
                <?php
                  $tanggalObj = strtotime((string) ($row['tanggal'] ?? ''));
                  $namaHari = '-';
                  if ($tanggalObj) {
                    $hariMap = [
                      'Sunday' => 'Minggu',
                      'Monday' => 'Senin',
                      'Tuesday' => 'Selasa',
                      'Wednesday' => 'Rabu',
                      'Thursday' => 'Kamis',
                      'Friday' => "Jumat",
                      'Saturday' => 'Sabtu',
                    ];
                    $namaHari = $hariMap[date('l', $tanggalObj)] ?? date('l', $tanggalObj);
                  }
                ?>
                <div><?= esc($namaHari) ?></div>
                <small class="text-muted"><?= esc(format_tanggal($row['tanggal'] ?? '')) ?></small>
              </td>
              <td class="px-3">
                <div class="kegiatan-judul">
                  <?= esc($row['judul']) ?>
                </div>
                <?php if ($isBaru): ?>
                  <span class="badge bg-danger ms-1">Baru</span>
                <?php endif; ?>
              </td>
              <td class="px-3"><?= esc($row['nama'] ?? '-') ?></td>
              <td class="px-3 text-center text-nowrap">
                <?php
                  $canManageAgenda = $isPrivilegedAgenda
                    || ((int) ($row['created_by'] ?? 0) === $currentPegawaiIdAgenda);
                  $canDeleteAgenda = ($currentLevelAgenda === 'admin')
                    || ((int) ($row['created_by'] ?? 0) === $currentPegawaiIdAgenda);
                ?>
                <div class="btn-group btn-group-sm">
                  <a href="<?= site_url('agenda-kegiatan/detil/' . $row['id']) ?>" class="btn btn-outline-primary">
                    <i class="bi bi-eye me-1"></i>Detil
                  </a>
                  <?php if ($canManageAgenda): ?>
                    <button type="button"
                            class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                            data-bs-toggle="dropdown"
                            data-bs-popper-config='{"strategy":"fixed"}'
                            aria-expanded="false">
                      <span class="visually-hidden">Aksi lainnya</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                      <li>
                        <button type="button"
                          class="dropdown-item btnEdit"
                          data-id="<?= $row['id'] ?>"
                          data-judul="<?= esc($row['judul']) ?>"
                          data-tanggal="<?= $row['tanggal'] ?>"
                          data-tags="<?= esc($row['tags']) ?>"
                          data-bs-toggle="modal" data-bs-target="#modalEdit">
                          <i class="bi bi-pencil me-2 text-warning"></i>Edit
                        </button>
                      </li>
                      <?php if ($canDeleteAgenda): ?>
                        <li>
                          <button type="button"
                            class="dropdown-item text-danger btnDelete"
                            data-id="<?= $row['id'] ?>"
                            data-judul="<?= esc($row['judul']) ?>"
                            data-bs-toggle="modal" data-bs-target="#modalDelete">
                            <i class="bi bi-trash me-2"></i>Hapus
                          </button>
                        </li>
                      <?php endif; ?>
                    </ul>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  <?php endif ?>
</div>

<div class="mt-3 d-flex justify-content-start">
  <?= $pager->links('agenda_kegiatan', 'bootstrap') ?>
</div>


<!-- MODAL  -->
<!-- =====================================================
     MODAL CETAK CATATAN KEGIATAN
===================================================== -->
<div class="modal fade" id="modalPrint" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= site_url('agenda-kegiatan/cetak') ?>"
          method="post"
          target="_blank"
          class="modal-content">

      <?= csrf_field() ?>

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
          <i class="bi bi-printer"></i> Katalog Agenda Kegiatan
        </h5>
        <button type="button"
                class="btn-close btn-close-white"
                data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <!-- PERIODE -->
        <div class="mb-3">
          <label class="form-label">Tanggal Awal</label>
          <input type="date"
                 name="tanggal_awal"
                 class="form-control"
                 required>
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Akhir</label>
          <input type="date"
                 name="tanggal_akhir"
                 class="form-control"
                 required>
        </div>

        <!-- PENANDATANGAN -->
        <div class="mb-3">
          <label class="form-label">Penandatangan</label>
          <select name="penandatangan_id"
                  class="form-select select2"
                  >
            <option value="">-- Pilih --</option>
            <?php foreach ($penandatanganList as $p): ?>
              <option value="<?= $p['id'] ?>">
                <?= esc($p['nama']) ?> – <?= esc($p['nama_jabatan']) ?>
              </option>
            <?php endforeach ?>
          </select>
          <div class="form-text">
            Pilih nama hanya jika ingin menampilkan tanda tangan.
          </div>
        </div>

        <div class="mb-3">
          <label class="d-block mb-2">Metode Tanda Tangan</label>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdFileKegiatan" value="file" checked>
            <label class="form-check-label" for="ttdFileKegiatan">Tersimpan</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdCanvasKegiatan" value="canvas">
            <label class="form-check-label" for="ttdCanvasKegiatan">Canvas</label>
          </div>
        </div>

        <div id="ttdCanvasWrapKegiatan" class="mb-3 d-none">
          <label class="form-label">Tanda Tangan (Canvas)</label>
          <div class="border rounded p-2 bg-light">
            <canvas id="ttdCanvasAreaKegiatan" height="170" style="width:100%; background:#fff; border:1px dashed #8bb7ff;"></canvas>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted">Gunakan mouse atau sentuhan. Warna tinta biru.</small>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearTtdCanvasKegiatan">
                Bersihkan
              </button>
            </div>
          </div>
          <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasDataKegiatan">
          <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdCanvasFilledKegiatan" value="0">
        </div>

        <!-- TANGGAL CETAK -->
        <div class="mb-3">
          <label class="form-label">Tanggal Cetak</label>
          <input type="date"
                 name="tanggal_cetak"
                 value="<?= date('Y-m-d') ?>"
                 class="form-control">
        </div>

        <!-- OUTPUT -->
        <div class="mb-3">
          <label class="form-label">Output</label>
          <select name="format" class="form-select">
            <option value="">PDF</option>
            <option value="xls">Excel</option>
          </select>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal">
          Batal
        </button>

        <button type="submit"
                class="btn btn-success">
          <i class="bi bi-printer"></i> Cetak
        </button>
      </div>

    </form>
  </div>
</div>


<?= $this->include('Modules\AgendaKegiatan\Views\_modal_tambah') ?>
<?= $this->include('Modules\AgendaKegiatan\Views\_modal_edit') ?>
<?= $this->include('Modules\AgendaKegiatan\Views\_modal_hapus') ?>


<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  document.querySelectorAll('.btnEdit').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('formEdit').action = '<?= site_url('agenda-kegiatan/update') ?>/' + id;
      document.getElementById('edit-id').value = id;
      document.getElementById('edit-judul').value = this.dataset.judul;
      document.getElementById('edit-tanggal').value = this.dataset.tanggal;
      document.getElementById('edit-tags').value = this.dataset.tags;
    });
  });

  document.querySelectorAll('.btnDelete').forEach(btn => {
    btn.addEventListener('click', function () {
      const id = this.dataset.id;
      document.getElementById('formDelete').action = '<?= site_url('agenda-kegiatan/delete') ?>/' + id;
      document.getElementById('delete-judul').innerText = this.dataset.judul;
    });
  });

  const formCetak = document.querySelector('#modalPrint form');
  const radioFile = document.getElementById('ttdFileKegiatan');
  const radioCanvas = document.getElementById('ttdCanvasKegiatan');
  const canvasWrap = document.getElementById('ttdCanvasWrapKegiatan');
  const canvas = document.getElementById('ttdCanvasAreaKegiatan');
  const clearBtn = document.getElementById('btnClearTtdCanvasKegiatan');
  const canvasDataInput = document.getElementById('ttdCanvasDataKegiatan');
  const canvasFilledInput = document.getElementById('ttdCanvasFilledKegiatan');

  if (formCetak && radioFile && radioCanvas && canvasWrap && canvas && canvasDataInput && canvasFilledInput) {
    const ctx = canvas.getContext('2d');
    let drawing = false;
    let hasInk = false;

    const resizeCanvas = () => {
      const ratio = window.devicePixelRatio || 1;
      const width = canvas.clientWidth || canvas.parentElement.clientWidth;
      const height = 170;
      canvas.width = Math.floor(width * ratio);
      canvas.height = Math.floor(height * ratio);
      ctx.setTransform(1, 0, 0, 1, 0, 0);
      ctx.scale(ratio, ratio);
      ctx.lineWidth = 2.4;
      ctx.lineCap = 'round';
      ctx.lineJoin = 'round';
      ctx.strokeStyle = '#2f79ff';
      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, width, height);
      hasInk = false;
      canvasFilledInput.value = '0';
      canvasDataInput.value = '';
    };

    const pointFromEvent = (e) => {
      const rect = canvas.getBoundingClientRect();
      const touch = e.touches && e.touches[0] ? e.touches[0] : null;
      const x = touch ? touch.clientX : e.clientX;
      const y = touch ? touch.clientY : e.clientY;
      return { x: x - rect.left, y: y - rect.top };
    };

    const startDraw = (e) => {
      drawing = true;
      const p = pointFromEvent(e);
      ctx.beginPath();
      ctx.moveTo(p.x, p.y);
      e.preventDefault();
    };

    const moveDraw = (e) => {
      if (!drawing) return;
      const p = pointFromEvent(e);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
      hasInk = true;
      canvasFilledInput.value = '1';
      e.preventDefault();
    };

    const endDraw = () => {
      drawing = false;
    };

    const syncMode = () => {
      if (radioCanvas.checked) {
        canvasWrap.classList.remove('d-none');
        resizeCanvas();
      } else {
        canvasWrap.classList.add('d-none');
        canvasFilledInput.value = '0';
        canvasDataInput.value = '';
      }
    };

    canvas.addEventListener('mousedown', startDraw);
    canvas.addEventListener('mousemove', moveDraw);
    canvas.addEventListener('mouseup', endDraw);
    canvas.addEventListener('mouseleave', endDraw);
    canvas.addEventListener('touchstart', startDraw, { passive: false });
    canvas.addEventListener('touchmove', moveDraw, { passive: false });
    canvas.addEventListener('touchend', endDraw);
    canvas.addEventListener('touchcancel', endDraw);

    clearBtn?.addEventListener('click', () => resizeCanvas());

    radioFile.addEventListener('change', syncMode);
    radioCanvas.addEventListener('change', syncMode);
    window.addEventListener('resize', () => {
      if (radioCanvas.checked) resizeCanvas();
    });

    formCetak.addEventListener('submit', function (e) {
      if (!radioCanvas.checked) return;

      if (!hasInk || canvasFilledInput.value !== '1') {
        e.preventDefault();
        alert('Tanda tangan canvas wajib diisi.');
        return;
      }

      canvasDataInput.value = canvas.toDataURL('image/png');
    });

    syncMode();
  }
</script>

<?= $this->endSection() ?>
