<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\SuratKeluar\Views\_top_nav') ?>

<style>
  .sk-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
  }
  .sk-head h5 { margin: 0; font-weight: 700; }
  .sk-head-sub { color: rgba(255,255,255,.9); }
  .sk-stat {
    background: #fff;
    border: 1px solid #e7edf7;
    border-radius: .75rem;
    padding: .75rem .9rem;
    height: 100%;
  }
  .sk-stat .label {
    font-size: .8rem;
    color: #607089;
  }
  .sk-stat .value {
    font-size: 1.2rem;
    font-weight: 700;
    color: #173b69;
    line-height: 1.2;
  }
  tr.row-clickable {
    cursor: pointer;
  }
</style>

<div class="row row-cols-2 row-cols-md-4 g-2 mb-3">
  <div class="col">
    <div class="sk-stat">
      <div class="label">Total Surat</div>
      <div class="value"><?= number_format((int) ($stats['total_semua'] ?? 0), 0, ',', '.') ?></div>
      <div class="text-muted mt-1" style="font-size:.75rem;">Sejak: <?= esc($stats['tahun_terlama'] ?? '-') ?></div>
    </div>
  </div>
  <div class="col">
    <div class="sk-stat">
      <div class="label">Tahun <?= esc($tahun) ?></div>
      <div class="value"><?= number_format((int) ($stats['total_tahun'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col">
    <div class="sk-stat">
      <div class="label">
        <?= ($bulan === 'all') ? 'Semua Bulan' : ('Bulan ' . ($bulanList[(int) $bulan] ?? $bulan)) ?>
      </div>
      <div class="value"><?= number_format((int) ($stats['total_bulan'] ?? 0), 0, ',', '.') ?></div>
    </div>
  </div>
  <div class="col">
    <div class="sk-stat border-warning-subtle">
      <div class="label d-flex align-items-center justify-content-between gap-1">
        <span>Status Dipesan</span>
        <span class="badge bg-warning text-dark">Dipesan</span>
      </div>
      <div class="value text-warning-emphasis">
        <?= number_format((int) ($stats['total_dipesan'] ?? 0), 0, ',', '.') ?>
      </div>
      <?php if ($tahun && $tahun !== 'all'): ?>
        <div class="d-flex justify-content-between align-items-center mt-1 gap-1 flex-wrap" style="font-size:.75rem;">
          <span class="text-muted">Tahun <?= esc($tahun) ?>: <strong><?= number_format((int) ($stats['total_dipesan_tahun'] ?? 0), 0, ',', '.') ?></strong></span>
          <a href="javascript:void(0)" id="btnOpenDipesanModal" class="text-decoration-underline text-primary fw-semibold">Lihat daftar</a>
        </div>
      <?php else: ?>
        <div class="mt-1" style="font-size:.75rem;">
          <a href="javascript:void(0)" id="btnOpenDipesanModal" class="text-decoration-underline text-primary fw-semibold">Lihat daftar</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- === FILTER PENCARIAN === -->
<!-- Tombol toggle hanya muncul di mobile -->
<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<!-- FILTER CONTENT -->
<div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-6 col-lg-5">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text" name="q" class="form-control"
               placeholder="Cari perihal / tujuan / nomor / tags"
               value="<?= esc($keyword) ?>">
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small text-muted mb-1">Bulan</label>
        <select name="bulan" class="form-select">
          <option value="all" <?= $bulan === 'all' ? 'selected' : '' ?>>Semua Bulan</option>
          <?php foreach ($bulanList as $num => $name): ?>
            <option value="<?= $num ?>" <?= $bulan == $num ? 'selected' : '' ?>>
              <?= $name ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small text-muted mb-1">Tahun</label>
        <select name="tahun" class="form-select">
          <?php foreach ($tahunList as $t): ?>
            <option value="<?= $t['tahun'] ?>" <?= $tahun == $t['tahun'] ? 'selected' : '' ?>>
              <?= $t['tahun'] ?>
            </option>
          <?php endforeach ?>
        </select>
      </div>

      <div class="col-12 col-lg-3 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Terapkan
        </button>
        <a href="<?= site_url('suratkeluar') ?>" class="btn btn-outline-secondary w-100">
          Reset
        </a>
      </div>
    </div>
  </form>
</div>


<div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
    <div class="d-flex align-items-start gap-2">
        <i class="bi bi-info-circle-fill fs-5 mt-1"></i>
        <div>
            <div>
                <strong>Informasi:</strong><br>
                <ul class="mb-0 ps-3">
                    <li>
                        Nomor register surat berikutnya (tahun <?= (int) ($currentYearRegister ?? date('Y')) ?>) adalah
                        <span class="badge bg-success"><?= esc($nextRegister) ?></span>
                    </li>
                    <li>
                        Kode klasifikasi naskah dinas dapat dilihat di
                        <a href="<?= site_url('klasifikasiarsip') ?>">sini</a>.
                    </li>
                    <li>
                        Surat dengan label
                        <span class="badge bg-warning text-dark">Dipesan</span>
                        menandakan <em>berkas belum diunggah</em> — saat ini terdapat
                        <strong><?= number_format((int) ($stats['total_dipesan'] ?? 0), 0, ',', '.') ?></strong> surat<?php if ($tahun && $tahun !== 'all'): ?> (<strong><?= number_format((int) ($stats['total_dipesan_tahun'] ?? 0), 0, ',', '.') ?></strong> pada tahun <?= esc($tahun) ?>)<?php endif; ?>.
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert"
            aria-label="Close"></button>
</div>

<!-- === TABEL DATA SURAT KELUAR === -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <?php
      $currentLevel = (string) (session('level') ?? '');
      $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
      $canManage = $currentLevel === 'admin' || ($currentLevel === 'operator' && has_app_role('operator_surat_keluar'));
      $canShowAction = $canManage;
    ?>
    <thead class="bg-light fw-semibold text-secondary">
      <tr>
        <th class="px-3 py-2">No. Reg</th>
        <th class="px-3 py-2">Tujuan</th>
        <th class="px-3 py-2">Perihal</th>
        <th class="px-3 py-2">Nomor Surat</th>
        <th class="px-3 py-2">Tanggal Surat</th>
        <th class="px-3 py-2 text-center" style="width:130px;">Aksi</th>
      </tr>
    </thead>

    <tbody>
    <?php $today = date('Y-m-d'); ?>

    <?php if ($surat): ?>
      <?php foreach ($surat as $s): ?>
        <?php
          $tanggalInput = $s['created_at'] ?? $s['tanggal_surat'] ?? null;
          $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
        ?>
        <tr>
          <td class="px-3">
            <?= esc($s['no_register']) ?>
            <?php if (!$s['berkas']) : ?>
              <span class="badge bg-warning text-dark ms-1">Dipesan</span>
            <?php endif ?>
          </td>

          <td class="px-3"><?= esc($s['tujuan']) ?></td>
          <td class="px-3">
            <div><?= esc($s['perihal']) ?></div>
            <div class="mt-1">
              <?php $isRahasia = (($s['sifat_surat'] ?? 'Biasa') === 'Rahasia'); ?>
              <span class="badge <?= $isRahasia ? 'bg-danger' : 'bg-secondary' ?>">
                <?= esc($s['sifat_surat'] ?? 'Biasa') ?>
              </span>
              <?php if ($isBaru): ?>
                <span class="badge bg-danger ms-1">Baru</span>
              <?php endif; ?>
            </div>
          </td>
          <td class="px-3"><?= esc($s['nomor_surat']) ?></td>
          <td class="px-3"><?= date('j M Y', strtotime($s['tanggal_surat'])) ?></td>

          <td class="px-3 text-center text-nowrap">
            <div class="btn-group btn-group-sm">
              <a href="<?= site_url('suratkeluar/detil/' . $s['id']) ?>" class="btn btn-outline-primary">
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
                            data-bs-toggle="modal"
                            data-bs-target="#modalEdit<?= $s['id'] ?>">
                      <i class="bi bi-pencil me-2 text-warning"></i>Edit
                    </button>
                  </li>
                  <li>
                    <button type="button"
                            class="dropdown-item text-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#modalHapusSuratKeluar"
                            onclick="setHapusSurat('<?= $s['id'] ?>')">
                      <i class="bi bi-trash me-2"></i>Hapus
                    </button>
                  </li>
                </ul>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach ?>

    <?php else: ?>
      <tr>
        <td colspan="6" class="text-center py-4 text-muted">
          Tidak ada data surat keluar.
        </td>
      </tr>
    <?php endif ?>

    </tbody>

  </table>
</div>

<!-- === PAGINATION === -->
<div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
  <div>
    <?= $pager->links('default', 'bootstrap') ?>
  </div>

  <div class="small text-muted">
    Total Data: <?= $pager->getTotal() ?>
  </div>
</div>




<!-- === MODAL === -->
<?php if ($canManage): ?>
<!-- Modal Tambah Surat Keluar -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="<?= site_url('suratkeluar/store') ?>" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Tambah Surat Keluar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <!-- No Register & Tujuan -->
          <div class="row mb-3">
            <div class="col-md-3">
              <label>No. Register </label>
              <input type="text" name="no_register" class="form-control" required>
              <small class="text-secondary">
                Nomor terakhir tahun <?= (int) ($currentYearRegister ?? date('Y')) ?>:
                <span class="badge bg-success"><?= esc($lastRegister) ?></span>
              </small>
            </div>
            <div class="col-md-9">
              <label>Tujuan</label>
              <input type="text" name="tujuan" class="form-control" required>
            </div>
          </div>

          <!-- Perihal -->
          <div class="mb-3">
            <label>Perihal</label>
            <input type="text" name="perihal" class="form-control" required>
          </div>

          <!-- Nomor Surat & Tanggal Surat -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Nomor Surat</label>
              <input type="text" name="nomor_surat" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label>Tanggal Surat</label>
              <input type="date" class="form-control" id="form_tanggal" name="tanggal_surat" required>
            </div>
          </div>

          <!-- Tags & Sifat -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Tags</label>
              <input type="text" name="tags" class="form-control" placeholder="Contoh: undangan, penting" required>
            </div>
            <div class="col-md-6">
              <label>Sifat Surat</label>
              <select name="sifat_surat" class="form-select" required>
                <option value="Biasa" selected>Biasa</option>
                <option value="Segera">Segera</option>
                <option value="Penting">Penting</option>
                <option value="Rahasia">Rahasia</option>
              </select>
            </div>
          </div>

          <!-- Upload -->
          <div class="mb-3">
            <label>Upload Berkas Surat PDF (Opsional)</label>
            <input type="file" name="berkas" class="form-control" accept=".pdf">
          </div>

          <div class="mb-3">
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
                    class="btn btn-sm btn-outline-secondary btn-tambah-lampiran">
              <i class="bi bi-plus-circle"></i> Tambah Lampiran
            </button>

            <div class="form-text">
              Format: PDF, Word, Excel, Powerpoint, ZIP/RAR, JPG/PNG
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>


<!-- Modal Edit Surat Keluar -->
<?php foreach ($surat as $s): ?>
<div class="modal fade" id="modalEdit<?= $s['id'] ?>" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form action="<?= site_url('suratkeluar/update/' . $s['id']) ?>"
          method="post"
          enctype="multipart/form-data">
      <?= csrf_field() ?>

      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Surat Keluar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <!-- No Register & Tujuan -->
          <div class="row mb-3">
            <div class="col-md-3">
              <label>No. Register</label>
              <input type="text"
                     name="no_register"
                     class="form-control"
                     value="<?= esc($s['no_register']) ?>"
                     required>
            </div>

            <div class="col-md-9">
              <label>Tujuan</label>
              <input type="text"
                     name="tujuan"
                     class="form-control"
                     value="<?= esc($s['tujuan']) ?>"
                     required>
            </div>
          </div>

          <!-- Perihal -->
          <div class="mb-3">
            <label>Perihal</label>
            <input type="text"
                   name="perihal"
                   class="form-control"
                   value="<?= esc($s['perihal']) ?>"
                   required>
          </div>

          <!-- Nomor Surat & Tanggal Surat -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Nomor Surat</label>
              <input type="text"
                     name="nomor_surat"
                     class="form-control"
                     value="<?= esc($s['nomor_surat']) ?>"
                     required>
            </div>

            <div class="col-md-6">
              <label>Tanggal Surat</label>
              <input type="date"
                     name="tanggal_surat"
                     class="form-control"
                     value="<?= $s['tanggal_surat'] ?>"
                     required>
            </div>
          </div>

          <!-- Tags & Sifat -->
          <div class="row mb-3">
            <div class="col-md-6">
              <label>Tags</label>
              <input type="text"
                     name="tags"
                     class="form-control"
                     value="<?= esc($s['tags']) ?>"
                     required>
            </div>
            <div class="col-md-6">
              <label>Sifat Surat</label>
              <select name="sifat_surat" class="form-select" required>
                <option value="Biasa" <?= (($s['sifat_surat'] ?? 'Biasa') === 'Biasa') ? 'selected' : '' ?>>Biasa</option>
                <option value="Segera" <?= (($s['sifat_surat'] ?? '') === 'Segera') ? 'selected' : '' ?>>Segera</option>
                <option value="Penting" <?= (($s['sifat_surat'] ?? '') === 'Penting') ? 'selected' : '' ?>>Penting</option>
                <option value="Rahasia" <?= (($s['sifat_surat'] ?? '') === 'Rahasia') ? 'selected' : '' ?>>Rahasia</option>
              </select>
            </div>
          </div>

          <!-- Berkas Surat -->
          <div class="mb-3">
            <label>Ganti Berkas Surat (PDF)</label>
            <input type="file"
                   name="berkas"
                   class="form-control"
                   accept=".pdf">
            <small class="text-muted">
              Abaikan jika tidak ingin mengganti berkas surat utama.
            </small>
          </div>

          <!-- Lampiran -->
          <div class="mb-3">
            <label class="form-label">Lampiran (Opsional)</label>

            <div class="alert alert-info py-2 mb-2">
              <i class="bi bi-info-circle"></i>
              Lampiran <strong>tidak menghapus</strong> file lama.
              Jika diisi, lampiran baru akan <strong>ditambahkan</strong>.
            </div>

            <div class="lampiran-wrapper row g-2">
              <div class="col-md-6 lampiran-item">
                <div class="input-group">
                  <input type="file"
                         name="lampiran[]"
                         class="form-control">
                  <button type="button"
                          class="btn btn-outline-danger btn-remove-lampiran">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </div>
              </div>
            </div>

            <button type="button"
                    class="btn btn-sm btn-outline-secondary btn-tambah-lampiran mt-2">
              <i class="bi bi-plus-circle"></i> Tambah Lampiran
            </button>

            <div class="form-text">
              Format: PDF, Word, Excel, Powerpoint, ZIP/RAR, JPG/PNG
            </div>
          </div>

        </div>

        <div class="modal-footer">
          <button class="btn btn-primary">
            <i class="bi bi-save"></i> Update
          </button>
          <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">
            Batal
          </button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php endforeach ?>

<!-- Modal Cetak -->
<div class="modal fade" id="modalPrint" tabindex="-1">
  <div class="modal-dialog">
    <form id="formCetak"
          action="<?= site_url('suratkeluar/cetak') ?>"
          method="post"
          target="_blank"
          class="modal-content">
      <?= csrf_field() ?>

      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Cetak Katalog Surat Keluar</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
          <label>Tanggal Awal</label>
          <input type="date" name="tanggal_awal" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Tanggal Akhir</label>
          <input type="date" name="tanggal_akhir" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Penandatangan</label>
          <select name="penandatangan_id" class="form-select select2" >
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
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdFile" value="file" checked>
            <label class="form-check-label" for="ttdFile">Tersimpan</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="metode_ttd" id="ttdCanvas" value="canvas">
            <label class="form-check-label" for="ttdCanvas">Canvas</label>
          </div>
        </div>

        <div id="ttdCanvasWrap" class="mb-3 d-none">
          <label class="form-label">Tanda Tangan (Canvas)</label>
          <div class="border rounded p-2 bg-light">
            <canvas id="ttdCanvasArea" height="170" style="width:100%; background:#fff; border:1px dashed #8bb7ff;"></canvas>
            <div class="d-flex justify-content-between align-items-center mt-2">
              <small class="text-muted">Gunakan mouse atau sentuhan. Warna tinta biru.</small>
              <button type="button" class="btn btn-sm btn-outline-secondary" id="btnClearTtdCanvas">
                Bersihkan
              </button>
            </div>
          </div>
          <input type="hidden" name="tanda_tangan_canvas" id="ttdCanvasData">
          <input type="hidden" name="tanda_tangan_canvas_filled" id="ttdCanvasFilled" value="0">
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
          <input class="form-check-input" type="checkbox" value="1" id="includeRahasiaKeluar" name="include_rahasia" checked>
          <label class="form-check-label" for="includeRahasiaKeluar">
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
<?php endif; ?>

<!-- Modal Hapus Surat Keluar -->
<?php if ($canShowAction): ?>
<div class="modal fade" id="modalHapusSuratKeluar" tabindex="-1" aria-labelledby="hapusSuratLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="post" id="formHapusSuratKeluar">
      <?= csrf_field() ?>
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="hapusSuratLabel"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p>Apakah Anda yakin ingin menghapus surat ini?</p>
          <input type="hidden" name="id" id="hapusSuratId">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        </div>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>

<script>
// =========================
// HAPUS SURAT UTAMA (GLOBAL)
// =========================
function setHapusSurat(id) {
  document.getElementById('hapusSuratId').value = id;
  document.getElementById('formHapusSuratKeluar').action =
    '<?= site_url('suratkeluar/delete') ?>/' + id;
}

// =========================
// EVENT HANDLER
// =========================
document.addEventListener('click', function (e) {
  // TAMBAH LAMPIRAN
  const btnTambah = e.target.closest('.btn-tambah-lampiran');
  if (btnTambah) {
    const modal = btnTambah.closest('.modal');
    const wrapper = modal.querySelector('.lampiran-wrapper');
    if (!wrapper) return;

    const col = document.createElement('div');
    col.className = 'col-md-6 lampiran-item';
    col.innerHTML = `
      <div class="input-group">
        <input type="file" name="lampiran[]" class="form-control">
        <button type="button"
                class="btn btn-outline-danger btn-remove-lampiran">
          <i class="bi bi-x-lg"></i>
        </button>
      </div>
    `;
    wrapper.appendChild(col);
    return;
  }

  // HAPUS INPUT LAMPIRAN (SEBELUM SUBMIT)
  const btnRemove = e.target.closest('.btn-remove-lampiran');
  if (btnRemove) {
    const item = btnRemove.closest('.lampiran-item');
    if (item) item.remove();
    return;
  }

});

(() => {
  const formCetak = document.getElementById('formCetak');
  if (!formCetak) return;

  const radioFile = document.getElementById('ttdFile');
  const radioCanvas = document.getElementById('ttdCanvas');
  const canvasWrap = document.getElementById('ttdCanvasWrap');
  const canvas = document.getElementById('ttdCanvasArea');
  const clearBtn = document.getElementById('btnClearTtdCanvas');
  const canvasDataInput = document.getElementById('ttdCanvasData');
  const canvasFilledInput = document.getElementById('ttdCanvasFilled');

  if (!canvas || !radioFile || !radioCanvas || !canvasWrap || !canvasDataInput || !canvasFilledInput) return;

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

  formCetak.addEventListener('submit', (e) => {
    if (!radioCanvas.checked) return;

    if (!hasInk || canvasFilledInput.value !== '1') {
      e.preventDefault();
      alert('Tanda tangan canvas wajib diisi.');
      return;
    }

    canvasDataInput.value = canvas.toDataURL('image/png');
  });

  syncMode();
})();
</script>

<!-- Modal Daftar Surat Status Dipesan -->
<div class="modal fade" id="modalDipesanList" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <h5 class="modal-title mb-0">
            <span class="badge bg-warning text-dark me-1">Dipesan</span>
            Daftar Surat Keluar Belum Diunggah Berkas
          </h5>
          <small class="text-muted" id="dipesanModalSummary">Memuat data...</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-primary active" id="dipesanFilterAll">Semua Tahun</button>
            <?php if ($tahun && $tahun !== 'all'): ?>
              <button type="button" class="btn btn-outline-primary" id="dipesanFilterTahun">Tahun <?= esc($tahun) ?></button>
            <?php endif; ?>
          </div>
          <div class="small text-muted" id="dipesanPageInfo"></div>
        </div>

        <div class="table-responsive border rounded">
          <table class="table table-sm table-striped table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th class="px-3 py-2">No. Reg</th>
                <th class="px-3 py-2">Nomor Surat</th>
                <th class="px-3 py-2">Tujuan</th>
                <th class="px-3 py-2">Perihal</th>
                <th class="px-3 py-2">Tanggal</th>
                <th class="px-3 py-2 text-center">Aksi</th>
              </tr>
            </thead>
            <tbody id="dipesanTableBody">
              <tr><td colspan="6" class="text-center py-4 text-muted">Memuat data...</td></tr>
            </tbody>
          </table>
        </div>

        <div class="d-flex justify-content-center mt-3" id="dipesanPagerWrap"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const trigger = document.getElementById('btnOpenDipesanModal');
  const modalEl = document.getElementById('modalDipesanList');
  if (!trigger || !modalEl) return;

  const tbody = document.getElementById('dipesanTableBody');
  const pagerWrap = document.getElementById('dipesanPagerWrap');
  const summaryEl = document.getElementById('dipesanModalSummary');
  const pageInfoEl = document.getElementById('dipesanPageInfo');
  const btnAll = document.getElementById('dipesanFilterAll');
  const btnTahun = document.getElementById('dipesanFilterTahun');

  let currentTahun = 'all';
  const activeTahun = <?= json_encode((string) ($tahun ?? 'all')) ?>;

  function escHtml(str) {
    const d = document.createElement('div');
    d.textContent = str == null ? '' : String(str);
    return d.innerHTML;
  }

  function renderPager(page, totalPages) {
    pagerWrap.innerHTML = '';
    if (totalPages <= 1) return;

    const nav = document.createElement('nav');
    nav.className = 'pager-plain';

    const maxButtons = 10;
    let startPage = Math.max(1, page - Math.floor(maxButtons / 2));
    let endPage = Math.min(totalPages, startPage + maxButtons - 1);
    startPage = Math.max(1, endPage - maxButtons + 1);

    const addBtn = (label, targetPage, disabled, active) => {
      const a = document.createElement('a');
      a.href = 'javascript:void(0)';
      a.className = 'pager-plain-link' + (active ? ' is-active' : '') + (disabled ? ' is-disabled' : '');
      a.innerHTML = label;
      if (!disabled && !active) {
        a.addEventListener('click', () => loadDipesan(targetPage));
      }
      nav.appendChild(a);
    };

    addBtn('&laquo;&laquo;', 1, page <= 1, false);
    addBtn('&laquo;', Math.max(1, page - 1), page <= 1, false);
    for (let i = startPage; i <= endPage; i++) {
      addBtn(String(i), i, false, i === page);
    }
    addBtn('&raquo;', Math.min(totalPages, page + 1), page >= totalPages, false);
    addBtn('&raquo;&raquo;', totalPages, page >= totalPages, false);

    pagerWrap.appendChild(nav);
  }

  async function loadDipesan(page) {
    tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Memuat data...</td></tr>';
    const url = "<?= site_url('suratkeluar/dipesan-list') ?>?page=" + encodeURIComponent(page) + "&tahun=" + encodeURIComponent(currentTahun);
    try {
      const res = await fetch(url, { credentials: 'same-origin' });
      const data = await res.json();
      const items = data.items || [];

      summaryEl.textContent = `Total ${data.total ?? 0} surat berstatus Dipesan` + (currentTahun === 'all' ? ' (semua tahun)' : ` (tahun ${currentTahun})`);
      pageInfoEl.textContent = `Halaman ${data.page ?? 1} dari ${data.total_pages ?? 1}`;

      if (items.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada surat berstatus Dipesan.</td></tr>';
      } else {
        tbody.innerHTML = items.map(item => `
          <tr>
            <td class="px-3 text-nowrap fw-semibold">${escHtml(item.no_register)}</td>
            <td class="px-3 text-nowrap">${escHtml(item.nomor_surat)}</td>
            <td class="px-3">${escHtml(item.tujuan)}</td>
            <td class="px-3">${escHtml(item.perihal)}</td>
            <td class="px-3 text-nowrap">${escHtml(item.tanggal_surat)}</td>
            <td class="px-3 text-center">
              <a href="${escHtml(item.detil_url)}" class="btn btn-sm btn-outline-primary text-nowrap">
                <i class="bi bi-eye"></i> Detil
              </a>
            </td>
          </tr>
        `).join('');
      }

      renderPager(data.page || 1, data.total_pages || 1);
    } catch (e) {
      tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-danger">Gagal memuat daftar surat dipesan.</td></tr>';
    }
  }

  trigger.addEventListener('click', function () {
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
    modal.show();
    loadDipesan(1);
  });

  btnAll?.addEventListener('click', function () {
    currentTahun = 'all';
    btnAll.classList.add('active');
    btnTahun?.classList.remove('active');
    loadDipesan(1);
  });

  btnTahun?.addEventListener('click', function () {
    currentTahun = activeTahun;
    btnTahun.classList.add('active');
    btnAll?.classList.remove('active');
    loadDipesan(1);
  });
})();
</script>

<?= $this->endSection() ?>
