<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\Arsip\Views\arsip_gudang\_top_nav') ?>

<style>
  tr.row-clickable {
    cursor: pointer;
  }
</style>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
<form method="get" action="<?= site_url('arsipgudang') ?>" class="bg-light border rounded p-3 mb-3 shadow-sm">
  <div class="row g-2 align-items-end">
    <div class="col-md-4">
      <label class="form-label mb-1">Kata Kunci</label>
      <input type="text"
             name="q"
             class="form-control"
             placeholder="Judul arsip / kata kunci"
             value="<?= esc($q ?? '') ?>">
    </div>
    <div class="col-md-3">
      <label class="form-label mb-1">Nomor Register</label>
      <input type="text"
             name="kode_register"
             class="form-control"
             value="<?= esc(request()->getGet('kode_register')) ?>">
    </div>
    <div class="col-md-2">
      <label class="form-label mb-1">Definitif</label>
      <select name="definitif" class="form-select">
        <option value="">Semua</option>
        <option value="permanen" <?= request()->getGet('definitif') === 'permanen' ? 'selected' : '' ?>>Permanen</option>
        <option value="musnah" <?= request()->getGet('definitif') === 'musnah' ? 'selected' : '' ?>>Musnah</option>
      </select>
    </div>
    <div class="col-md-2">
      <label class="form-label mb-1">Status Arsip</label>
      <select name="status_arsip" class="form-select">
        <option value="">Semua</option>
        <option value="aktif" <?= request()->getGet('status_arsip') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
        <option value="inaktif" <?= request()->getGet('status_arsip') === 'inaktif' ? 'selected' : '' ?>>Inaktif</option>
      </select>
    </div>
    <div class="col-md-1 d-grid">
      <button type="submit" class="btn btn-secondary">Cari</button>
    </div>
    <div class="col-md-12">
      <a href="<?= site_url('arsipgudang') ?>" class="btn btn-outline-secondary">Reset Filter</a>
    </div>
  </div>
</form>
</div>

<!-- TABLE -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
<table class="table table-striped table-hover align-middle mb-0">
<?php
  $currentLevel = (string) (session('level') ?? '');
  $canManage = $currentLevel === 'admin' || ($currentLevel === 'operator' && has_app_role('operator_gudang_arsip'));
  $canShowAction = $canManage;
?>
<thead class="bg-light fw-semibold text-secondary">
<tr>
    <th class="px-3 py-2">#</th>
    <th class="px-3 py-2">Register</th>
    <th class="px-3 py-2">Judul Berkas</th>
    <th class="px-3 py-2 text-center" width="130">Aksi</th>
</tr>
</thead>
<tbody>
<?php if (!empty($arsip)): ?>
<?php
$totalData = $pager->getTotal('arsip');
$start = ($pager->getCurrentPage('arsip') - 1) * $pager->getPerPage('arsip');
?>
<?php foreach ($arsip as $i => $r): ?>
<?php
  $today = date('Y-m-d');
  $tanggalInput = $r['created_at'] ?? null;
  $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
?>
<tr>
    <td>
        <?= $totalData - ($start + $i) ?>
    </td>

    <td>
        <span class=""><?= esc($r['kode_register']) ?></span>
    </td>
   
    <td>
        <?php
        $judulList = explode('||', $r['daftar_judul'] ?? '');
        ?>

        <div>
            <?= esc($judulList[0] ?? '-') ?>
            <?php if ($isBaru): ?>
                <span class="badge bg-danger ms-1">Baru</span>
            <?php endif; ?>
        </div>

        <?php if (count($judulList) > 1): ?>
            <span class="badge bg-secondary"
                title="<?= esc(implode(', ', $judulList)) ?>">
                +<?= count($judulList) - 1 ?> judul
            </span>
        <?php endif ?>
        <div class="mb-2"></div>
        <div class="d-flex flex-wrap align-items-center gap-4 text-muted">
            <span>
                <i class="bi bi-building me-1"></i>
                <?= esc($r['unit_singkatan'] ?? $r['unit_nama'] ?? '-') ?>
            </span>
            <span>
                <i class="bi bi-calendar-event me-1"></i>
                Berkas tercipta:
                <?= esc($r['tahun']) ?>
                <?= !empty($r['bulan']) ? '/' . esc($r['bulan']) : '' ?>
                <span class="badge ms-2 bg-<?= $r['definitif'] === 'musnah' ? 'danger' : 'success' ?>">
                    <i class="bi <?= $r['definitif'] === 'musnah' ? 'bi-trash' : 'bi-check-circle' ?> me-1"></i>
                    <?= $r['definitif'] === 'musnah' ? 'Musnah' : ucfirst(esc((string) $r['definitif'])) ?>
                </span>
            </span>
            <span>
                <i class="bi bi-box me-1"></i>
                Nomor boks: <?= esc($r['kode_boks'] ?? '-') ?>
            </span>
        </div>
    </td>

   <td class="text-center text-nowrap">
     <div class="btn-group btn-group-sm">
       <a href="<?= site_url('arsipgudang/detail/'.$r['id']) ?>" class="btn btn-outline-primary">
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
             <a href="<?= site_url('arsipgudang/edit/'.$r['id']) ?>" class="dropdown-item" title="Edit Arsip">
               <i class="bi bi-pencil me-2 text-warning"></i>Edit
             </a>
           </li>
           <li>
             <button type="button"
                     class="dropdown-item text-danger"
                     data-bs-toggle="modal"
                     data-bs-target="#modalDelete"
                     data-id="<?= $r['id'] ?>"
                     data-judul="<?= esc($r['daftar_judul']) ?>">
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
<tr><td colspan="4" class="text-center text-muted">Belum ada data arsip</td></tr>
<?php endif ?>
</tbody>
</table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">

    <!-- Pagination (kiri) -->
    <div>
        <?= $pager->links('arsip', 'bootstrap') ?>
    </div>

    <!--(kanan) -->
    <div class="small text-muted">
        Total: <?= (int) $pager->getTotal('arsip') ?> data
    </div>

</div>

<!-- ================= MODAL SEARCH ================= -->
<div class="modal fade" id="modalSearch" tabindex="-1">
    <div class="modal-dialog modal-lg">
    <form method="get" action="<?= site_url('arsipgudang') ?>" class="modal-content">

    <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">🔍 Pencarian Arsip</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <div class="row g-3">

            <div class="col-md-8">
                <label class="form-label">Kata Kunci</label>
                <input type="text" name="q" class="form-control"
                    placeholder="Judul arsip / kata kunci"
                    value="<?= esc($q ?? '') ?>">
            </div>

            <div class="col-md-4">
                <label class="form-label">
                    Nomor Register
                </label>
                <input type="text"
                    name="kode_register"
                    class="form-control"
                    value="<?= esc(request()->getGet('kode_register')) ?>">
            </div>


            <div class="col-md-6">
                <label class="form-label">Klasifikasi Arsip</label>
                <select name="klasifikasi_id" class="form-select">
                    <option value="">-- Semua --</option>
                    <?php foreach ($klasifikasi as $k): ?>
                        <option value="<?= $k['id'] ?>"
                            <?= request()->getGet('klasifikasi_id') == $k['id'] ? 'selected' : '' ?>>
                            <?= esc($k['kode'].' - '.$k['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Unit Pengolah</label>
                <select name="unit_pengolah" class="form-select">
                    <option value="">-- Semua --</option>
                    <?php foreach ($unit as $u): ?>
                        <option value="<?= $u['id'] ?>"
                            <?= request()->getGet('unit_pengolah') == $u['id'] ? 'selected' : '' ?>>
                            <?= esc($u['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Tahun Arsip</label>
                <input type="number" name="tahun" class="form-control"
                    value="<?= esc(request()->getGet('tahun')) ?>">
            </div>

            <div class="col-md-3">
                <label class="form-label">Definitif</label>
                <select name="definitif" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="permanen" <?= request()->getGet('definitif') === 'permanen' ? 'selected' : '' ?>>Permanen</option>
                    <option value="musnah" <?= request()->getGet('definitif') === 'musnah' ? 'selected' : '' ?>>Musnah</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Status Arsip</label>
                <select name="status_arsip" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="aktif" <?= request()->getGet('status_arsip') === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="inaktif" <?= request()->getGet('status_arsip') === 'inaktif' ? 'selected' : '' ?>>Inaktif</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Nomor Boks</label>
                <input type="number" min="0" step="1"
                    name="kode_boks"
                    class="form-control"
                    value="<?= esc(request()->getGet('kode_boks')) ?>">
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <a href="<?= site_url('arsipgudang') ?>" class="btn btn-outline-secondary">Reset</a>
        <button type="submit" class="btn btn-secondary">Cari</button>
    </div>

    </form>
    </div>
</div>


<!-- ================= MODAL LABEL SAMPUL BANYAK ================= -->
<div class="modal fade" id="modalLabelSampulBanyak" tabindex="-1">
    <div class="modal-dialog">
        <form method="post"
              action="<?= site_url('arsipgudang/cetak-label-sampul-banyak') ?>"
              target="_blank"
              class="modal-content">
            <?= csrf_field() ?>

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-tags me-1"></i> Label Sampul Massal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <label class="form-label">Nomor Register</label>
                <select name="kode_register_list[]"
                        id="kode_register_list"
                        class="form-select select2"
                        multiple
                        required>
                    <?php foreach (($registerList ?? []) as $reg): ?>
                        <?php $kodeReg = trim((string) ($reg['kode_register'] ?? '')); ?>
                        <?php if ($kodeReg === '') continue; ?>
                        <option value="<?= esc($kodeReg) ?>"><?= esc($kodeReg) ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted d-block mt-2">
                    Pilih beberapa nomor register. Gunakan kertas A4 untuk mencetak (4 label/halaman).
                </small>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-printer"></i> Cetak Label
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL CETAK ================= -->
<div class="modal fade" id="modalCetak" tabindex="-1">
    <div class="modal-dialog modal-lg">
    <form method="get"
        action="<?= site_url('arsipgudang/cetak-rekap') ?>"
        target="_blank"
        class="modal-content">

    <div class="modal-header bg-success text-white">
        <h5 class="modal-title">
            <i class="bi bi-printer me-1"></i> Cetak Rekap Arsip
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <div class="row g-3">
            <!-- JENIS PERIODE -->
            <div class="col-md-12">
                <label class="form-label fw-bold">Dasar Periode</label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input"
                            type="radio"
                            name="periode_berdasar"
                            value="pengarsipan"
                            checked>
                        <label class="form-check-label">
                            Periode Pengarsipan
                            <small class="text-muted d-block">(berdasar tanggal input)</small>
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input"
                            type="radio"
                            name="periode_berdasar"
                            value="penciptaan">
                        <label class="form-check-label">
                            Periode Penciptaan Arsip
                            <small class="text-muted d-block">(berdasar bulan & tahun arsip diciptakan)</small>
                        </label>
                    </div>
                </div>
            </div>

            <!-- PERIODE -->
            <div class="col-md-6">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" class="form-control" required>
            </div>
            <!-- UNIT KERJA (OPSIONAL) -->
            <div class="col-md-6">
                <label class="form-label">Unit Pengolah</label>
                <select name="unit_pengolah"
                        class="form-select select2">
                    <option value="">-- Semua Unit --</option>
                    <?php foreach ($unit as $u): ?>
                        <option value="<?= $u['id'] ?>">
                            <?= esc($u['nama']) ?>
                        </option>
                    <?php endforeach ?>
                </select>
                <small class="text-muted">
                    Kosongkan jika ingin mencetak seluruh unit
                </small>
            </div>

            <!-- PENANDATANGAN -->
            <div class="col-md-6">
                <label class="form-label">Penandatangan</label>
                <select name="penandatangan_id"
                        class="form-select select2"
                        >
                    <option value="">-- Pilih Pegawai --</option>
                    <?php foreach ($pegawai as $p): ?>
                        <option value="<?= $p['id'] ?>">
                            <?= esc($p['nama']) ?>
                            <?= $p['nama_jabatan'] ? ' ('.$p['nama_jabatan'].')' : '' ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <!-- TANGGAL CETAK -->
            <div class="col-md-6">
                <label class="form-label">Tanggal Dicetak</label>
                <input type="date"
                    name="tanggal_cetak"
                    class="form-control"
                    value="<?= date('Y-m-d') ?>"
                    required>
            </div>
            <!-- FORMAT -->
            <div class="col-md-6">
                <label class="form-label">Format Output</label>
                <div class="d-flex gap-4 mt-1">
                    <div class="form-check">
                        <input class="form-check-input"
                            type="radio"
                            name="format"
                            value="xls" checked>
                        <label class="form-check-label">
                            <i class="bi bi-file-earmark-excel text-success"></i> Excel
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input"
                            type="radio"
                            name="format"
                            value="pdf"
                            >
                        <label class="form-check-label">
                            <i class="bi bi-file-earmark-pdf text-danger"></i> PDF
                        </label>
                    </div>


                </div>
            </div>

        </div>
    </div>

    <div class="modal-footer">
        <button type="button"
                class="btn btn-light"
                data-bs-dismiss="modal">Batal</button>

        <button type="submit"
                class="btn btn-success">
            <i class="bi bi-printer"></i> Cetak
        </button>
    </div>

    </form>
    </div>
</div>


<!-- ================= MODAL DELETE ================= -->
<div class="modal fade" id="modalDelete" tabindex="-1">
<div class="modal-dialog">
<form method="post" id="formDelete" class="modal-content">
<?= csrf_field() ?>
<div class="modal-header bg-danger text-white">
    <h5 class="modal-title">Hapus Arsip</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <p>Yakin hapus arsip:</p>
    <div class="alert alert-light text-center">
        <strong id="delete-nama"></strong>
    </div>
</div>
<div class="modal-footer">
    <button type="submit" class="btn btn-danger">Hapus</button>
</div>
</form>
</div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalLabelSampul = document.getElementById('modalLabelSampulBanyak');
    const $registerSelect = $('#kode_register_list');
    if (modalLabelSampul && window.jQuery && typeof $.fn.select2 === 'function') {
        $registerSelect.select2({
            dropdownParent: $('#modalLabelSampulBanyak'),
            width: '100%',
            placeholder: 'Pilih nomor register...'
        });

        modalLabelSampul.addEventListener('hidden.bs.modal', function () {
            $registerSelect.val(null).trigger('change');
        });
    }

    const modalSearch = document.getElementById('modalSearch');

    if (!modalSearch) return;

    modalSearch.addEventListener('shown.bs.modal', function () {
        const form = modalSearch.querySelector('form');
        if (!form) return;

        // reset semua input
        form.reset();

        // kosongkan manual input number & text (antisipasi value dari PHP)
        form.querySelectorAll('input').forEach(el => {
            el.value = '';
        });

        // reset select biasa
        form.querySelectorAll('select').forEach(el => {
            el.selectedIndex = 0;
        });

        // reset select2 jika ada
        if (window.jQuery) {
            $(form).find('.select2').val(null).trigger('change');
        }
    });

    //MODAL CETAK
    const modalCetak = document.getElementById('modalCetak');
    if (!modalCetak) return;

    modalCetak.addEventListener('shown.bs.modal', function () {
        const form = modalCetak.querySelector('form');
        if (!form) return;

        // reset form
        form.reset();

        // default tanggal cetak = hari ini
        const tglCetak = form.querySelector('[name="tanggal_cetak"]');
        if (tglCetak) {
            tglCetak.value = new Date().toISOString().slice(0,10);
        }

        // reset select2
        if (window.jQuery) {
            $(form).find('.select2').val(null).trigger('change');
        }
    });

    //MODAL DELETE
    const modalDelete = document.getElementById('modalDelete');
    if (!modalDelete) return;

    modalDelete.addEventListener('show.bs.modal', function (event) {

        const button = event.relatedTarget;
        if (!button) return;

        const id    = button.getAttribute('data-id');
        const judul = button.getAttribute('data-judul') || '-';

        // tampilkan judul (rapikan ||)
        const judulText = judul
            .split('||')
            .filter(Boolean)
            .join(', ');

        document.getElementById('delete-nama').textContent = judulText || '-';

        // SET ACTION FORM (INI KUNCI)
        document.getElementById('formDelete').action =
            "<?= site_url('arsipgudang/delete') ?>/" + id;
    });

});
</script>


<?= $this->endSection() ?>
