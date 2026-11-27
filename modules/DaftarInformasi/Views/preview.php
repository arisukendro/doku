<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<?= view('Modules\\DaftarInformasi\\Views\\_top_nav', ['canManage' => $canManage]) ?>
<?= view('Modules\\Core\\Views\\layout\\flash') ?>

<style>
  .dip-preview-wrap {
    background: #fff;
    border: 1px solid #d7d7d7;
    box-shadow: 0 3px 10px rgba(0,0,0,.05);
  }
  .dip-preview-title {
    text-align: center;
    font-weight: 700;
    line-height: 1.3;
    padding: 16px 12px;
    border-bottom: 1px solid #202020;
  }
  .dip-preview-table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: .9rem;
  }
  .dip-preview-table th,
  .dip-preview-table td {
    border: 1px solid #202020;
    padding: 8px;
    vertical-align: top;
    word-wrap: break-word;
  }
  .dip-preview-table thead th {
    background: #ececec;
    text-align: center;
    vertical-align: middle;
    font-weight: 700;
  }
  .dip-row-section td {
    background: #f1f1f1;
    text-align: center;
    font-weight: 700;
  }
  .dip-row-group td {
    background: #f7f7f7;
    font-weight: 700;
  }
  .dip-row-subgroup td {
    background: #fbfbfb;
    font-weight: 600;
  }
  .dip-col-no { width: 52px; text-align: center; }
  .dip-col-nama { width: 190px; }
  .dip-col-ringkas { width: 260px; }
  .dip-col-unit { width: 150px; }
  .dip-col-pj { width: 180px; }
  .dip-col-waktu { width: 150px; }
  .dip-col-bentuk { width: 140px; }
  .dip-col-retensi { width: 170px; }
  .dip-col-catatan { width: 160px; }
  .dip-col-aksi { width: 90px; }

  @media print {
    .no-print,
    .modal,
    .modal-backdrop {
      display: none !important;
    }
  }
</style>

<div class="no-print">
  <button type="button" class="btn btn-warning w-100 mb-2 fw-bold filter-mobile-toggle">
    <i class="bi bi-funnel"></i> Filter Pencarian
  </button>

  <div class="filter-content">
  <form method="get" class="bg-light border rounded p-3 mb-3 shadow-sm">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-4">
        <label class="form-label small text-muted mb-1">Kata kunci</label>
        <input type="text" name="q" class="form-control" value="<?= esc($q ?? '') ?>">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small text-muted mb-1">Grup</label>
        <select name="grup_id" class="form-select">
          <option value="">Semua</option>
          <?php foreach (($grup ?? []) as $k): ?>
            <option value="<?= (int) $k['id'] ?>" <?= (string) ($grupId ?? '') === (string) $k['id'] ? 'selected' : '' ?>>
              <?= esc(($k['kode'] ? $k['kode'] . '. ' : '') . $k['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small text-muted mb-1">Unit Kerja</label>
        <select name="unit_penguasa" class="form-select">
          <option value="">Semua</option>
          <?php foreach (($unitKerja ?? []) as $u): ?>
            <?php $unitValue = (string) ($u['id'] ?? ''); if ($unitValue === '') continue; ?>
            <option value="<?= esc($unitValue) ?>" <?= (string) ($unitPenguasa ?? '') === $unitValue ? 'selected' : '' ?>>
              <?= esc(($u['singkatan'] ?: '-') . ' - ' . ($u['nama'] ?? '-')) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small text-muted mb-1">Sumber</label>
        <select name="sumber_input" class="form-select">
          <option value="">Semua</option>
          <?php foreach (['kosongi' => '-- Pilih --', 'pdf' => 'PDF', 'url' => 'URL', 'mixed' => 'PDF dan URL'] as $k => $v): ?>
            <option value="<?= $k ?>" <?= ($sumberInput ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2 d-flex gap-2">
        <button class="btn btn-secondary w-100" type="submit">Terapkan</button>
        <a href="<?= site_url('daftar-informasi/preview') ?>" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </div>
  </form>
  </div>

  <?php
    $pdfQuery = http_build_query([
      'q' => $q ?? '',
      'grup_id' => $grupId ?? '',
      'unit_penguasa' => $unitPenguasa ?? '',
      'sumber_input' => $sumberInput ?? '',
    ]);
  ?>
  <div class="d-flex justify-content-end mb-2">
    <a href="<?= site_url('daftar-informasi/preview/pdf' . ($pdfQuery ? '?' . $pdfQuery : '')) ?>" class="btn btn-danger" target="_blank">
      <i class="bi bi-filetype-pdf"></i> Cetak PDF
    </a>
  </div>
</div>

<div class="table-responsive dip-preview-wrap">
  <div class="dip-preview-title">
    DAFTAR INFORMASI PUBLIK<br>
    KOMISI PEMILIHAN UMUM KABUPATEN CILACAP<br>
    TAHUN <?= date('Y') ?>
  </div>

  <table class="dip-preview-table">
    <thead>
      <tr>
        <th class="dip-col-no">No</th>
        <th class="dip-col-nama">NAMA DOKUMEN</th>
        <th class="dip-col-ringkas">RINGKASAN ISI INFORMASI PUBLIK</th>
        <th class="dip-col-unit">UNIT YANG MENGUASAI INFORMASI PUBLIK</th>
        <th class="dip-col-pj">PENANGGUNG JAWAB PEMBUATAN ATAU PENERBITAN INFORMASI PUBLIK</th>
        <th class="dip-col-waktu">WAKTU DAN TEMPAT PEMBUATAN INFORMASI PUBLIK</th>
        <th class="dip-col-bentuk">BENTUK INFORMASI PUBLIK YANG TERSEDIA</th>
        <th class="dip-col-retensi">JANGKA WAKTU PENYIMPANAN DAN RETENSI ARSIP</th>
        <th class="dip-col-catatan">KETERANGAN / CATATAN INFORMASI PUBLIK</th>
        <?php if ($canManage): ?><th class="dip-col-aksi no-print">AKSI</th><?php endif; ?>
      </tr>
    </thead>
    <tbody>
      <tr class="dip-row-section">
        <td colspan="<?= $canManage ? 10 : 9 ?>">DAFTAR INFORMASI BERKALA</td>
      </tr>

      <?php
      $children = $childrenByParent ?? [];
      $itemsMap = $itemsByGrup ?? [];
      $groupCounter = 0;

      $renderItemRow = static function (array $item, int $no, bool $canManage): void {
          $retensi = '-';
          if (($item['retensi_mulai_dari'] ?? '') === 'custom' && !empty($item['retensi_keterangan_manual'])) {
              $retensi = (string) $item['retensi_keterangan_manual'];
          } else {
              $aktif = $item['retensi_aktif_tahun'] !== null ? ((int) $item['retensi_aktif_tahun'] . ' Tahun') : '-';
              $inaktif = $item['retensi_inaktif_tahun'] !== null ? ((int) $item['retensi_inaktif_tahun'] . ' Tahun') : '-';
              $retensi = 'Aktif: ' . $aktif . "\nInaktif: " . $inaktif;
          }

          echo '<tr>';
          echo '<td class="text-center">' . $no . '</td>';
          echo '<td>' . esc((string) ($item['nama_dokumen'] ?? '-')) . '</td>';
          echo '<td>' . esc((string) ($item['ringkasan'] ?? '-')) . '</td>';
          echo '<td>' . esc((string) ($item['unit_penguasa_label'] ?? ($item['unit_penguasa'] ?? '-'))) . '</td>';
          echo '<td>' . esc((string) ($item['penanggung_jawab'] ?? '-')) . '</td>';
          echo '<td>' . esc((string) ($item['waktu_tempat'] ?? '-')) . '</td>';
          echo '<td>' . esc((string) ($item['bentuk_informasi'] ?? '-')) . '</td>';
          echo '<td style="white-space:pre-line">' . esc($retensi) . '</td>';
          echo '<td>' . esc((string) ($item['catatan'] ?? '-')) . '</td>';

          if ($canManage) {
              echo '<td class="no-print text-center text-nowrap">';
              echo '<a href="' . site_url('daftar-informasi/item/edit/' . (int) $item['id']) . '" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a> ';
              if (!empty($item['sumber_file'])) {
                  echo '<a href="' . base_url($item['sumber_file']) . '" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary" title="Buka PDF"><i class="bi bi-filetype-pdf"></i></a> ';
              }
              if (!empty($item['sumber_url'])) {
                  echo '<a href="' . esc((string) $item['sumber_url'], 'attr') . '" target="_blank" rel="noopener" class="btn btn-sm btn-outline-info" title="Buka URL"><i class="bi bi-link-45deg"></i></a> ';
              }
              if (empty($item['sumber_file']) && empty($item['sumber_url'])) {
                  echo '<span class="btn btn-sm btn-outline-secondary disabled" title="Belum ada file sumber">Belum ada file sumber</span> ';
              }

              echo '<button type="button" class="btn btn-sm btn-outline-danger btn-delete-item"';
              echo ' data-id="' . (int) $item['id'] . '"';
              echo ' data-nama="' . esc((string) ($item['nama_dokumen'] ?? ''), 'attr') . '"';
              echo ' data-bs-toggle="modal" data-bs-target="#modalHapusItem">';
              echo '<i class="bi bi-trash"></i></button>';
              echo '</td>';
          }

          echo '</tr>';
      };

      $renderGrup = function ($parentKey = 'root', $depth = 0) use (&$renderGrup, &$children, &$itemsMap, &$groupCounter, $canManage, $renderItemRow) {
          if (empty($children[$parentKey])) {
              return;
          }

          foreach ($children[$parentKey] as $k) {
              $grupId = (string) $k['id'];
              $isTopGroup = $depth === 0;
              $hasChildren = !empty($children[$grupId]);
              $hasItems = !empty($itemsMap[$grupId]);

              if ($isTopGroup) {
                  $groupCounter++;
                  $label = chr(64 + $groupCounter) . '.';
                  echo '<tr class="dip-row-group">';
                  echo '<td class="text-center">' . esc($label) . '</td>';
                  echo '<td colspan="' . ($canManage ? '9' : '8') . '">' . esc((string) $k['nama']) . '</td>';
                  echo '</tr>';
              } else {
                  echo '<tr class="dip-row-subgroup">';
                  echo '<td></td>';
                  echo '<td colspan="' . ($canManage ? '9' : '8') . '">' . esc((string) $k['nama']) . '</td>';
                  echo '</tr>';
              }

              if ($hasItems) {
                  $no = 1;
                  foreach ($itemsMap[$grupId] as $item) {
                      $renderItemRow($item, $no, $canManage);
                      $no++;
                  }
              }

              if ($hasChildren) {
                  $renderGrup($grupId, $depth + 1);
              }
          }
      };

      $renderGrup('root', 0);

      if (!empty($itemsMap['tanpa-grup'])) {
          echo '<tr class="dip-row-group"><td></td><td colspan="' . ($canManage ? '9' : '8') . '">TANPA GRUP</td></tr>';
          $no = 1;
          foreach ($itemsMap['tanpa-grup'] as $item) {
              $renderItemRow($item, $no, $canManage);
              $no++;
          }
      }
      ?>
    </tbody>
  </table>
</div>

<?php if ($canManage): ?>
<div class="modal fade no-print" id="modalHapusItem" tabindex="-1" aria-hidden="true">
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

<script>
  document.querySelectorAll('.btn-delete-item').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.getElementById('formHapusItem').action = '<?= site_url('daftar-informasi/item/delete') ?>/' + btn.dataset.id;
      document.getElementById('hapusItemNama').textContent = btn.dataset.nama || '-';
    });
  });
</script>
<?php endif; ?>

<?= $this->endSection() ?>
