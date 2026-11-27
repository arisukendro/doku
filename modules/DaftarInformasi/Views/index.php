<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<style>
  tr.row-clickable {
    cursor: pointer;
  }
  .publikasi-card-no {
    display: inline-block;
    padding: .2rem .55rem;
    border-radius: .5rem;
    background: #fee2e2;
    border: 1px solid #fca5a5;
    color: #991b1b;
    font-weight: 600;
    font-size: .8rem;
  }
</style>

<?= view('Modules\\DaftarInformasi\\Views\\_top_nav', ['canManage' => $canManage]) ?>


<div class="row g-2 mb-3">
  <div class="col-lg-8">
    <div class="border rounded p-2 bg-white h-100">
      <small class="text-muted d-block mb-2">Statistik Jenis Informasi</small>
      <div class="row g-2">
        <?php foreach (($statsJenisInformasi ?? []) as $sji): ?>
          <div class="col-md-3 col-6">
            <div class="border rounded p-2 h-100 bg-light">
              <small class="text-muted d-block"><?= esc($sji['label'] ?? '-') ?></small>
              <div class="h5 mb-0"><?= number_format((int) ($sji['total'] ?? 0), 0, ',', '.') ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="border rounded p-2 bg-white h-100">
      <small class="text-muted d-block mb-2">Statistik Publikasi</small>
      <div class="row g-2">
        <div class="col-6">
          <div class="border rounded p-2 h-100 bg-light">
            <small class="text-muted d-block">Ya</small>
            <div class="h5 mb-0 text-success"><?= number_format((int) (($statsPublikasi['ya'] ?? 0)), 0, ',', '.') ?></div>
          </div>
        </div>
        <div class="col-6">
          <div class="border rounded p-2 h-100 bg-light">
            <small class="text-muted d-block">Tidak</small>
            <div class="h5 mb-0 text-danger"><?= number_format((int) (($statsPublikasi['tidak'] ?? 0)), 0, ',', '.') ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
  <i class="bi bi-funnel"></i> Filter Pencarian
</button>

<div class="filter-content">
<form method="get" class="bg-light border rounded p-3 mb-4 shadow-sm">
  <div class="row g-2 align-items-end">
    <div class="col-12 col-md-5">
      <label class="form-label small text-muted mb-1">Kata kunci</label>
      <input type="text" name="q" class="form-control " placeholder="Cari nama dokumen / ringkasan / penanggung jawab" value="<?= esc($q ?? '') ?>">
    </div>
    <div class="col-6 col-md-3">
      <label class="form-label small text-muted mb-1">Unit Kerja</label>
      <select name="unit_penguasa" class="form-select select2">
        <option value="">Semua</option>
        <?php foreach (($unitKerja ?? []) as $u): ?>
          <?php $unitValue = (string) ($u['id'] ?? ''); ?>
          <?php if ($unitValue === '') continue; ?>
          <option value="<?= esc($unitValue) ?>" <?= (string) ($unitPenguasa ?? '') === $unitValue ? 'selected' : '' ?>>
            <?= esc(($u['singkatan'] ?: '-') . ' - ' . ($u['nama'] ?? '-')) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <label class="form-label small text-muted mb-1">Jenis Pemilu</label>
      <select name="jenis_pemilu_id" class="form-select select2">
        <option value="">Semua</option>
        <?php foreach (($jenisPemilu ?? []) as $jp): ?>
          <?php $jpId = (string) ($jp['id'] ?? ''); ?>
          <?php if ($jpId === '') continue; ?>
          <option value="<?= esc($jpId) ?>" <?= (string) ($jenisPemiluId ?? '') === $jpId ? 'selected' : '' ?>>
            <?= esc($jp['nama'] ?? '-') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
      <button class="btn btn-secondary w-100" type="submit"><i class="bi bi-search"></i></button>
      <a href="<?= site_url('daftar-informasi') ?>" class="btn btn-outline-secondary w-100">Reset</a>
    </div>
  </div>
</form>
</div>

<div class="table-responsive bg-light rounded p-3 shadow-sm">
      <?php
        $currentLevel = (string) (session('level') ?? '');
        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $canShowAction = $canManage;
        if (!$canShowAction && !empty($items)) {
          foreach ($items as $row) {
            if ((int) ($row['created_by'] ?? 0) === $currentPegawaiId) {
              $canShowAction = true;
              break;
            }
          }
        }
      ?>
      <table class="table table-striped table-hover align-middle mb-0">
        <thead class="bg-light fw-semibold text-secondary">
          <tr>
            <th class="px-3 py-2" width="60">No</th>
            <th class="px-3 py-2">Nama Dokumen</th>
            <th class="px-3 py-2">Unit</th>
            <th class="px-3 py-2">Jenis Informasi</th>
            <th class="px-3 py-2">Jenis Pemilu</th>
            <th class="px-3 py-2">Favorit</th>
            <th class="px-3 py-2">Publikasi</th>
            <th class="px-3 py-2 text-center" width="130">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $today = date('Y-m-d'); ?>
          <?php
            $currentPage = method_exists($pager, 'getCurrentPage') ? (int) $pager->getCurrentPage('default') : 1;
            $perPage = 20;
            $rowNo = (($currentPage > 0 ? $currentPage : 1) - 1) * $perPage + 1;
            $wrapNamaDokumen = static function (?string $text, int $limit = 50): array {
              $text = trim((string) $text);
              if ($text === '') {
                return ['', ''];
              }

              $strlen = function (string $s): int {
                return function_exists('mb_strlen') ? (int) mb_strlen($s) : (int) strlen($s);
              };
              $substr = function (string $s, int $start, ?int $len = null): string {
                if (function_exists('mb_substr')) {
                  return $len === null ? (string) mb_substr($s, $start) : (string) mb_substr($s, $start, $len);
                }
                return $len === null ? (string) substr($s, $start) : (string) substr($s, $start, $len);
              };

              if ($limit < 1 || $strlen($text) <= $limit) {
                return [$text, ''];
              }

              $head = $substr($text, 0, $limit);
              $cutPos = null;
              $lastSpace = strrpos($head, ' ');
              if ($lastSpace !== false && $lastSpace > 0) {
                $cutPos = $lastSpace;
              }

              if ($cutPos === null) {
                $first = rtrim($head);
                $second = ltrim($substr($text, $limit));
                return [$first, $second];
              }

              $first = rtrim($substr($text, 0, $cutPos));
              $second = ltrim($substr($text, $cutPos + 1));
              return [$first, $second];
            };
          ?>
          <?php if (!empty($items)): ?>
            <?php foreach ($items as $it): ?>
              <?php
                $tanggalInput = $it['created_at'] ?? null;
                $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
                [$namaLine1, $namaLine2] = $wrapNamaDokumen((string) ($it['nama_dokumen'] ?? ''), 100);
              ?>
              <tr>
                <td class="px-3"><?= $rowNo++ ?></td>
                <td class="px-3">
                  <div style="max-width: 520px;">
                    <?= esc($namaLine1) ?>
                    <?php if ($isBaru): ?>
                      <span class="badge bg-danger ms-1">Baru</span>
                    <?php endif; ?>
                    <?php if (empty($it['sumber_file']) && empty($it['sumber_url'])): ?>
                      <span class="badge bg-warning text-dark ms-1">Dipesan</span>
                    <?php endif; ?>
                    <?php if ($namaLine2 !== ''): ?>
                      <div class="small text-muted mt-1"><?= esc($namaLine2) ?></div>
                    <?php endif; ?>
                  </div>
                  <?php if (!empty($it['grup_nama'])): ?>
                    <small class="text-muted d-block mt-1">Grup: <?= esc(($it['grup_kode'] ? $it['grup_kode'] . '. ' : '') . $it['grup_nama']) ?></small>
                  <?php endif; ?>
                </td>
                <td class="px-3"><?= esc($it['unit_penguasa_singkat'] ?? '-') ?></td>
                <td class="px-3">
                  <?= esc($jenisInformasiMap[$it['jenis_informasi'] ?? ''] ?? '-') ?>
                </td>
                <?php
                  $jenisPemiluLabel = trim((string) ($it['jenis_pemilu_nama'] ?? ''));
                  if ($jenisPemiluLabel === '' || $jenisPemiluLabel === '-') {
                    $jenisPemiluLabel = 'Non Pemilu';
                  }
                ?>
                <td class="px-3"><?= esc($jenisPemiluLabel) ?></td>
                <td class="px-3">
                  <?php if ((int) ($it['favorit'] ?? 0) === 1): ?>
                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill"></i> Ya</span>
                  <?php else: ?>
                    <span class="badge bg-light text-dark border">Tidak</span>
                  <?php endif; ?>
                </td>
                <td class="px-3">
                  <?php if ((string) ($it['publikasi'] ?? 'tidak') === 'ya'): ?>
                    <span class="badge bg-success">Ya</span>
                  <?php else: ?>
                    <span class="publikasi-card-no">Tidak</span>
                  <?php endif; ?>
                </td>
                  <?php
                    $canDeleteItem = ($currentLevel === 'admin')
                      || ((int) ($it['created_by'] ?? 0) === $currentPegawaiId);
                  ?>
                  <td class="px-3 text-center text-nowrap">
                    <div class="btn-group btn-group-sm">
                      <a href="<?= site_url('daftar-informasi/detil/' . (int) $it['id']) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-eye me-1"></i>Detil
                      </a>
                      <?php if ($canManage || $canDeleteItem): ?>
                        <button type="button"
                                class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                                data-bs-toggle="dropdown"
                                data-bs-popper-config='{"strategy":"fixed"}'
                                aria-expanded="false">
                          <span class="visually-hidden">Aksi lainnya</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                          <?php if ($canManage): ?>
                            <li>
                              <a href="<?= site_url('daftar-informasi/item/edit/' . (int) $it['id']) ?>" class="dropdown-item">
                                <i class="bi bi-pencil me-2 text-warning"></i>Edit
                              </a>
                            </li>
                          <?php endif; ?>
                          <?php if ($canDeleteItem): ?>
                            <li>
                              <button type="button"
                                      class="dropdown-item text-danger btn-delete-item"
                                      data-id="<?= (int) $it['id'] ?>"
                                      data-nama="<?= esc((string) ($it['nama_dokumen'] ?? ''), 'attr') ?>"
                                      data-bs-toggle="modal"
                                      data-bs-target="#modalHapusItem">
                                <i class="bi bi-trash me-2"></i>Hapus
                              </button>
                            </li>
                          <?php endif; ?>
                        </ul>
                      <?php endif; ?>
                    </div>
                  </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center text-muted">Belum ada item informasi.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
</div>

<div class="d-flex justify-content-between mt-3">
  <?= $pager->links('default', 'bootstrap') ?>
  <div class="text-muted small">Total: <?= $pager->getTotal() ?></div>
</div>

<?php if ($canShowAction): ?>
<div class="modal fade" id="modalHapusItem" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="post" id="formHapusItem" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="bi bi-exclamation-triangle-fill"></i> Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p class="mb-2">Yakin ingin menghapus item berikut?</p>
        <div class="alert alert-warning py-2 mb-0"><strong id="hapusItemNama"></strong></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<?php if ($canShowAction): ?>
<script>
  document.querySelectorAll('.btn-delete-item').forEach(function(btn) {
    btn.addEventListener('click', function() {
      const id = btn.dataset.id;
      const nama = btn.dataset.nama || '-';
      document.getElementById('formHapusItem').action = '<?= site_url('daftar-informasi/item/delete') ?>/' + id;
      document.getElementById('hapusItemNama').textContent = nama;
    });
  });
</script>
<?php endif; ?>
<?= $this->endSection() ?>
