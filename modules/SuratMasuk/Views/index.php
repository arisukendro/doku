<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\SuratMasuk\Views\_top_nav') ?>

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
  .sm-stat .label {
    font-size: .8rem;
    color: #607089;
  }
  .sm-stat .value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #173b69;
    line-height: 1.2;
  }
  tr.row-clickable { cursor: pointer; }
</style>

<div class="row g-2 mb-3">
  <div class="col-md-4 col-12">
    <div class="sm-stat">
      <div class="label">Total Surat</div>
      <div class="value"><?= number_format((int) ($stats['total_semua'] ?? 0), 0, ',', '.') ?></div>
      <?php if (!empty($stats['tahun_awal'])): ?>
        <div class="small text-muted mt-1" style="font-size:.75rem;">Sejak: <?= (int) $stats['tahun_awal'] ?></div>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-md-4 col-6">
    <div class="sm-stat">
      <div class="label">Tahun <?= esc($tahun) ?></div>
      <div class="value"><?= number_format((int) ($stats['total_tahun'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col-md-4 col-6">
    <div class="sm-stat">
      <div class="label">
        <?= ($bulan === 'all') ? 'Semua Bulan' : ('Bulan ' . ($bulanList[(int) $bulan] ?? $bulan)) ?>
      </div>
      <div class="value"><?= number_format((int) ($stats['total_bulan'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
</div>

<!-- ================= FILTER ================= -->
<button class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-6 col-lg-5">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text" name="q" class="form-control"
               placeholder="Cari pengirim / perihal / nomor / tags"
               value="<?= esc($keyword ?? '') ?>">
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small text-muted mb-1">Bulan</label>
        <select name="bulan" class="form-select">
          <option value="all">Semua Bulan</option>
          <?php foreach ($bulanList as $n => $b): ?>
            <option value="<?= $n ?>" <?= ($bulan == $n ? 'selected' : '') ?>>
              <?= $b ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small text-muted mb-1">Tahun</label>
        <select name="tahun" class="form-select">
          <?php foreach ($tahunList as $t): ?>
            <option value="<?= $t['tahun'] ?>" <?= ($tahun == $t['tahun'] ? 'selected' : '') ?>>
              <?= $t['tahun'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="col-12 col-lg-3 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
        <a href="<?= site_url('suratmasuk') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
</div>

<!-- ================= TABEL ================= -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
<table class="table table-striped table-hover align-middle">
  <?php
    $currentLevel = (string) (session('level') ?? '');
    $canManage = $currentLevel === 'admin'
      || ($currentLevel === 'operator' && has_app_role('operator_surat_masuk'));
    $canShowAction = $canManage;
  ?>
  <thead class="table-light">
    <tr>
      <th>No Reg</th>
      <th>Pengirim</th>
      <th>Perihal</th>
      <th>Nomor Surat</th>
      <th>Tgl Surat</th>
      <th>Diterima</th>
      <th width="130">Aksi</th>
    </tr>
  </thead>
  <tbody>
  <?php $today = date('Y-m-d'); ?>

  <?php if ($surat): foreach ($surat as $s): ?>
    <?php
      $isRahasia = (($s['sifat_surat'] ?? 'Biasa') === 'Rahasia');
      $maskRahasia = $isRahasia && empty($canViewRahasia);
      $tanggalInput = $s['created_at'] ?? $s['tanggal_diterima'] ?? null;
      $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
    ?>
    <tr>
      <td>
        <?= esc($s['no_agenda']) ?>
        <?php if ($isBaru): ?>
          <span class="badge bg-danger ms-1">Baru</span>
        <?php endif; ?>
      </td>
      <td><?= $maskRahasia ? '........' : esc($s['pengirim']) ?></td>
      <td>
        <?php if ($maskRahasia): ?>
          ........
        <?php else: ?>
          <div><?= esc($s['perihal']) ?></div>
          <div class="mt-1">
            <span class="badge <?= $isRahasia ? 'bg-danger' : 'bg-secondary' ?>">
              <?= esc($s['sifat_surat'] ?? 'Biasa') ?>
            </span>
          </div>
        <?php endif; ?>
      </td>
      <td><?= $maskRahasia ? '........' : esc($s['nomor_surat']) ?></td>
      <td><?= date('j M Y', strtotime($s['tanggal_surat'])) ?></td>
      <td><?= date('j M Y', strtotime($s['tanggal_diterima'])) ?></td>
      <td class="text-nowrap">
        <?php if ($maskRahasia): ?>
          <span class="badge text-bg-light text-muted border"><i class="bi bi-lock me-1"></i>Rahasia</span>
        <?php else: ?>
          <div class="btn-group btn-group-sm">
            <a href="<?= site_url('suratmasuk/detil/' . $s['id']) ?>" class="btn btn-outline-primary">
              <i class="bi bi-eye me-1"></i>Detil
            </a>
            <?php if ($canManage): ?>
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
                    data-id="<?= $s['id'] ?>"
                    data-no_agenda="<?= esc($s['no_agenda']) ?>"
                    data-pengirim="<?= esc($s['pengirim']) ?>"
                    data-perihal="<?= esc($s['perihal']) ?>"
                    data-nomor="<?= esc($s['nomor_surat']) ?>"
                    data-tglsurat="<?= $s['tanggal_surat'] ?>"
                    data-tglditerima="<?= $s['tanggal_diterima'] ?>"
                    data-sifat="<?= esc($s['sifat_surat'] ?? 'Biasa') ?>"
                    data-tags="<?= esc($s['tags']) ?>"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEdit">
                    <i class="bi bi-pencil me-2 text-warning"></i>Edit
                  </button>
                </li>
                <li>
                  <button type="button"
                    class="dropdown-item text-danger btnDelete"
                    data-id="<?= $s['id'] ?>"
                    data-perihal="<?= esc($s['perihal']) ?>"
                    data-bs-toggle="modal"
                    data-bs-target="#modalDelete">
                    <i class="bi bi-trash me-2"></i>Hapus
                  </button>
                </li>
              </ul>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; else: ?>
    <tr>
      <td colspan="7" class="text-center text-muted">Tidak ada data</td>
    </tr>
  <?php endif ?>
  </tbody>
</table>
</div>

<div class="d-flex justify-content-between mt-3">
  <?= $pager->links('default','bootstrap') ?>
  <div class="text-muted small">Total: <?= $pager->getTotal() ?></div>
</div>

<!-- =====================================================
     MODAL TAMBAH
===================================================== -->
<div class="modal fade" id="modalTambah">
  <div class="modal-dialog modal-lg">
    <form action="<?= site_url('suratmasuk/store') ?>" method="post"
          enctype="multipart/form-data" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Tambah Surat Masuk</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">
        <div class="col-md-4">
            <label class="form-label">
              No Register
              <small class="text-muted">
                (terakhir: <strong><?= esc($lastAgenda) ?></strong>)
              </small>
            </label>
          <input type="text" name="no_agenda" class="form-control" required>
        </div>

        <div class="col-md-8">
          <label class="form-label">Pengirim</label>
          <input type="text" name="pengirim" class="form-control" required>
        </div>

        <div class="col-md-12">
          <label>Perihal</label>
          <input type="text" name="perihal" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label>Nomor Surat</label>
          <input type="text" name="nomor_surat" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label>Tags</label>
          <input type="text" name="tags" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label>Sifat Surat</label>
          <select name="sifat_surat" class="form-select" required>
            <option value="Biasa" selected>Biasa</option>
            <option value="Segera">Segera</option>
            <option value="Penting">Penting</option>
            <option value="Rahasia">Rahasia</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>Tanggal Surat</label>
          <input type="date" name="tanggal_surat" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Tanggal Diterima</label>
          <input type="date" name="tanggal_diterima" class="form-control" required>
        </div>

        <div class="col-md-12">
          <label>Surat Utama (PDF)</label>
          <input type="file" name="berkas" class="form-control" accept=".pdf" required>
        </div>

        <div class="col-md-12">
          <label class="form-label">Lampiran (Opsional)</label>

          <div class="lampiran-wrapper">
            <div class="input-group mb-2 lampiran-item">
              <input type="file" name="lampiran[]" class="form-control">
              <button type="button" class="btn btn-outline-danger btn-remove-lampiran">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
          </div>

          <button type="button"
                  class="btn btn-sm btn-outline-secondary btn-tambah-lampiran mt-1">
            <i class="bi bi-plus-circle"></i> Tambah Lampiran
          </button>

          <div class="form-text">
            PDF, Word, Excel, PPT, ZIP/RAR, JPG/PNG
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Simpan</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- =====================================================
     MODAL EDIT
===================================================== -->
<div class="modal fade" id="modalEdit">
  <div class="modal-dialog modal-lg">
    <form method="post" enctype="multipart/form-data"
          id="formEdit" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Edit Surat Masuk</h5>
        <button class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">
        <div class="col-md-4">
          <label>No Register</label>
          <input type="text" name="no_agenda" id="e_no" class="form-control" required>
        </div>

        <div class="col-md-8">
          <label>Pengirim</label>
          <input type="text" name="pengirim" id="e_pengirim" class="form-control" required>
        </div>

        <div class="col-md-12">
          <label>Perihal</label>
          <input type="text" name="perihal" id="e_perihal" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label>Nomor Surat</label>
          <input type="text" name="nomor_surat" id="e_nomor" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label>Tags</label>
          <input type="text" name="tags" id="e_tags" class="form-control" required>
        </div>

        <div class="col-md-4">
          <label>Sifat Surat</label>
          <select name="sifat_surat" id="e_sifat" class="form-select" required>
            <option value="Biasa">Biasa</option>
            <option value="Segera">Segera</option>
            <option value="Penting">Penting</option>
            <option value="Rahasia">Rahasia</option>
          </select>
        </div>

        <div class="col-md-6">
          <label>Tanggal Surat</label>
          <input type="date" name="tanggal_surat" id="e_tglsurat" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label>Tanggal Diterima</label>
          <input type="date" name="tanggal_diterima" id="e_tglditerima" class="form-control" required>
        </div>

        <div class="col-md-12">
          <label>Ganti Surat Utama (Opsional)</label>
          <input type="file" name="berkas" class="form-control">
        </div>

        <div class="col-md-12">
          <label class="form-label">Tambah Lampiran Baru</label>

          <div class="alert alert-info py-2 mb-2">
            <i class="bi bi-info-circle"></i>
            Lampiran lama <strong>tidak dihapus</strong>.
            File baru akan <strong>ditambahkan</strong>.
          </div>

          <div class="lampiran-wrapper">
            <div class="input-group mb-2 lampiran-item">
              <input type="file" name="lampiran[]" class="form-control">
              <button type="button" class="btn btn-outline-danger btn-remove-lampiran">
                <i class="bi bi-x-lg"></i>
              </button>
            </div>
          </div>

          <button type="button"
                  class="btn btn-sm btn-outline-secondary btn-tambah-lampiran mt-1">
            <i class="bi bi-plus-circle"></i> Tambah Lampiran
          </button>
        </div>


      </div>

      <div class="modal-footer">
        <button class="btn btn-primary">Update</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- =====================================================
     MODAL DELETE
===================================================== -->
<div class="modal fade" id="modalDelete">
  <div class="modal-dialog">
    <form method="post" id="formDelete" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Hapus Surat</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Yakin menghapus surat:<br>
        <strong id="delText" class="text-danger"></strong>
      </div>
      <div class="modal-footer">
        <button class="btn btn-danger">Hapus</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Cetak Katalog Surat Masuk -->
<div class="modal fade" id="modalPrint" tabindex="-1">
  <div class="modal-dialog">
    <form action="<?= site_url('suratmasuk/cetak') ?>"
          method="post"
          target="_blank"
          class="modal-content">
      <?= csrf_field() ?>

      <div class="modal-header  bg-success text-white">
        <h5 class="modal-title">Cetak Katalog Surat Masuk</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3">
          <label>Tanggal Awal</label>
          <input type="date"
                 name="tanggal_awal"
                 class="form-control"
                 required>
        </div>

        <div class="mb-3">
          <label>Tanggal Akhir</label>
          <input type="date"
                 name="tanggal_akhir"
                 class="form-control"
                 required>
        </div>

        <div class="mb-3">
          <label>Tanggal Cetak</label>
          <input type="date"
                 name="tanggal_cetak"
                 class="form-control"
                 value="<?= date('Y-m-d') ?>">
        </div>

        <div class="mb-3">
          <label>Penandatangan</label>
          <select name="penandatangan_id"class="form-select select2" >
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
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdFileMasuk" value="file" checked>
            <label class="form-check-label" for="ttdFileMasuk">Tersimpan</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdCanvasMasuk" value="canvas">
            <label class="form-check-label" for="ttdCanvasMasuk">Canvas</label>
          </div>
        </div>

        <div id="ttdCanvasWrapMasuk" class="mb-3 d-none">
          <label class="form-label">Tanda Tangan (Canvas)</label>
          <div class="border rounded p-2 bg-light">
            <canvas id="ttdCanvasAreaMasuk" height="170" style="width:100%; background:#fff; border:1px dashed #8bb7ff;"></canvas>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted">Gunakan mouse atau sentuhan. Warna tinta biru.</small>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearTtdCanvasMasuk">
                Bersihkan
              </button>
            </div>
          </div>
          <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasDataMasuk">
          <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdCanvasFilledMasuk" value="0">
        </div>

        <div class="mb-3">
          <label>Output</label>
          <select name="format" class="form-select">
            <option value="">PDF</option>
            <option value="xls">Excel</option>
          </select>
        </div>

        <input type="hidden" name="include_rahasia" value="0">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" value="1" id="includeRahasia" name="include_rahasia" checked>
          <label class="form-check-label" for="includeRahasia">
            Sertakan surat bersifat rahasia
          </label>
        </div>

      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">
          <i class="bi bi-printer"></i> Cetak
        </button>
      </div>

    </form>
  </div>
</div>


<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {

  /* =====================================================
   * TAMBAH INPUT LAMPIRAN
   * ===================================================== */
  document.addEventListener('click', function (e) {
    const btnTambah = e.target.closest('.btn-tambah-lampiran');
    if (!btnTambah) return;

    const modal = btnTambah.closest('.modal');
    if (!modal) return;

    const wrapper = modal.querySelector('.lampiran-wrapper');
    if (!wrapper) return;

    const div = document.createElement('div');
    div.className = 'input-group mb-2 lampiran-item';
    div.innerHTML = `
      <input type="file" name="lampiran[]" class="form-control">
      <button type="button" class="btn btn-outline-danger btn-remove-lampiran">
        <i class="bi bi-x-lg"></i>
      </button>
    `;

    wrapper.appendChild(div);
  });

  /* =====================================================
   * HAPUS INPUT LAMPIRAN
   * ===================================================== */
  document.addEventListener('click', function (e) {
    const btnRemove = e.target.closest('.btn-remove-lampiran');
    if (!btnRemove) return;

    const item = btnRemove.closest('.lampiran-item');
    if (item) item.remove();
  });

  /* =====================================================
   * FORM EDIT (ISI DATA + SET ACTION)
   * ===================================================== */
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btnEdit');
    if (!btn) return;

    const form = document.getElementById('formEdit');
    if (!form) return;

    form.action = '<?= site_url('suratmasuk/update') ?>/' + btn.dataset.id;

    document.getElementById('e_no').value          = btn.dataset.no_agenda || '';
    document.getElementById('e_pengirim').value    = btn.dataset.pengirim || '';
    document.getElementById('e_perihal').value     = btn.dataset.perihal || '';
    document.getElementById('e_nomor').value       = btn.dataset.nomor || '';
    document.getElementById('e_tags').value        = btn.dataset.tags || '';
    document.getElementById('e_sifat').value       = btn.dataset.sifat || 'Biasa';
    document.getElementById('e_tglsurat').value    = btn.dataset.tglsurat || '';
    document.getElementById('e_tglditerima').value = btn.dataset.tglditerima || '';
  });

  /* =====================================================
   * RESET FORM EDIT SAAT MODAL DITUTUP
   * ===================================================== */
  const modalEdit = document.getElementById('modalEdit');
  if (modalEdit) {
    modalEdit.addEventListener('hidden.bs.modal', function () {
      const form = document.getElementById('formEdit');
      if (!form) return;

      form.reset();
      form.removeAttribute('action');

      // bersihkan lampiran tambahan
      form.querySelectorAll('.lampiran-item').forEach((el, i) => {
        if (i > 0) el.remove();
      });
    });
  }

  /* =====================================================
   * FORM DELETE (SET ACTION)
   * ===================================================== */
  document.addEventListener('click', function (e) {
    const btn = e.target.closest('.btnDelete');
    if (!btn) return;

    const form = document.getElementById('formDelete');
    if (!form) return;

    form.action = '<?= site_url('suratmasuk/delete') ?>/' + btn.dataset.id;
    document.getElementById('delText').innerText = btn.dataset.perihal;
  });

  /* =====================================================
   * CANVAS TTD CETAK KATALOG
   * ===================================================== */
  const formCetak = document.querySelector('#modalPrint form');
  const radioFile = document.getElementById('ttdFileMasuk');
  const radioCanvas = document.getElementById('ttdCanvasMasuk');
  const canvasWrap = document.getElementById('ttdCanvasWrapMasuk');
  const canvas = document.getElementById('ttdCanvasAreaMasuk');
  const clearBtn = document.getElementById('btnClearTtdCanvasMasuk');
  const canvasDataInput = document.getElementById('ttdCanvasDataMasuk');
  const canvasFilledInput = document.getElementById('ttdCanvasFilledMasuk');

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

});
</script>


<?= $this->endSection() ?>
