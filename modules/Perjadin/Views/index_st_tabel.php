<?php
  $currentRequest = $request ?? service('request');
  $keywordKeperluan = (string) ($currentRequest->getGet('keperluan') ?? '');
  $currentLevelPerjadin = (string) (session('level') ?? '');
  $currentPegawaiIdPerjadin = (int) (session('pegawai_id') ?? 0);
  $canManagePerjadin = $currentLevelPerjadin === 'admin'
    || ($currentLevelPerjadin === 'operator' && has_app_role('operator_perjalanan_dinas'));
  $canShowActionPerjadin = $canManagePerjadin;
?>

<?php if (!empty($data)): ?>

  <div class="table-responsive">
    <table class="table table-striped table-hover table-sm align-middle">
      <thead class="table-light">
        <tr>
          <th>Nomor</th>
          <th>Keperluan</th>
          <th>Tempat Tujuan</th>
          <th>Pegawai Ditugaskan</th>
          <th class="text-center" style="width:130px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $today = date('Y-m-d'); ?>
        <?php foreach ($data as $i => $st): ?>
          <?php
            $tanggalInput = $st['created_at'] ?? $st['tanggal_ditandatangani'] ?? null;
            $isBaru = !empty($tanggalInput) && substr((string) $tanggalInput, 0, 10) === $today;
          ?>
          <tr>
            <td>
              <?php
                $nomorRaw = (string) ($st['nomor'] ?? '');
                $nomorPrefix = trim((string) explode('/', $nomorRaw)[0]);
              ?>
              <?= esc($nomorPrefix !== '' ? $nomorPrefix : '-') ?>
            </td>
            <td>
              <div>
                <?= highlight_keywords(esc($st['keperluan']), $keywordKeperluan) ?>
                <?php if ($isBaru): ?>
                  <span class="badge bg-danger ms-2">Baru</span>
                <?php endif; ?>
              </div>
              <?php
                $jenis = strtolower($st['jenis_penandatangan'] ?? '');
                $badgeMap = [
                  'ketua' => ['label' => 'ST Ketua', 'class' => 'primary'],
                  'plt_ketua' => ['label' => 'Plt Ketua', 'class' => 'info'],
                  'plh_ketua' => ['label' => 'Plh Ketua', 'class' => 'secondary'],
                  'sekretaris' => ['label' => 'ST Sekretaris', 'class' => 'success'],
                  'plt_sekretaris' => ['label' => 'Plt Sekretaris', 'class' => 'warning'],
                  'plh_sekretaris' => ['label' => 'Plh Sekretaris', 'class' => 'dark'],
                ];
                $tglBerangkatRaw = $st['tanggal_berangkat'] ?? null;
                $tglKembaliRaw   = $st['tanggal_pulang'] ?? $st['tanggal_kembali'] ?? null;
                $tglBerangkat = !empty($tglBerangkatRaw) ? date('j M Y', strtotime((string) $tglBerangkatRaw)) : '-';
                $tglKembali   = !empty($tglKembaliRaw) ? date('j M Y', strtotime((string) $tglKembaliRaw)) : '-';
              ?>
              <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                <?php if (array_key_exists($jenis, $badgeMap)): ?>
                  <?php $b = $badgeMap[$jenis]; ?>
                  <span class="badge rounded-pill bg-<?= esc($b['class']) ?> fw-normal"><?= esc($b['label']) ?></span>
                <?php endif; ?>
                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis border border-primary-subtle fw-normal">
                  <i class="bi bi-calendar-event me-1"></i>Berangkat: <?= esc($tglBerangkat) ?>
                </span>
                <span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle fw-normal">
                  <i class="bi bi-calendar-check me-1"></i>Kembali: <?= esc($tglKembali) ?>
                </span>
                <?php
                  $spj = ($spjSummary ?? [])[(int) $st['id']] ?? [
                    'counts' => [
                      'st_ttd' => 0, 'spd_ttd' => 0, 'laporan_ttd' => 0,
                      'dokumentasi' => 0, 'bukti_pengeluaran' => 0,
                    ],
                    'has_spd'       => false,
                    'required_keys' => ['st_ttd'],
                    'filled'        => 0,
                    'total'         => 1,
                  ];
                  $hasSpdSt  = !empty($spj['has_spd']);
                  $reqKeys   = $spj['required_keys'] ?? ($hasSpdSt ? array_keys(\Modules\Perjadin\Models\SuratTugasBerkasModel::CHECKLIST_LABELS) : ['st_ttd']);
                  $filledSpj = (int) ($spj['filled'] ?? 0);
                  $totalSpj  = (int) ($spj['total'] ?? count($reqKeys));
                  $spjBadgeClass = $filledSpj >= $totalSpj
                    ? 'bg-success text-white'
                    : ($filledSpj > 0
                      ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
                      : 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle');
                  $checklistLabels = \Modules\Perjadin\Models\SuratTugasBerkasModel::CHECKLIST_LABELS;
                  $popoverRows = [];
                  if (!$hasSpdSt) {
                    $popoverRows[] = '<div class="small text-muted mb-1">Tanpa SPD/LK (hanya ST wajib):</div>';
                  }
                  foreach ($checklistLabels as $cKey => $cLabel) {
                    $cnt = (int) ($spj['counts'][$cKey] ?? 0);
                    $isReq = in_array($cKey, $reqKeys, true);
                    if (!$isReq && $cnt === 0) {
                      $popoverRows[] = '<div class="small text-muted">&ndash; ' . esc($cLabel) . ' (opsional)</div>';
                      continue;
                    }
                    $icon = $cnt > 0
                      ? '<span class="text-success fw-bold">&#10003;</span>'
                      : '<span class="text-danger">&#10007;</span>';
                    $suffix = $cnt > 0 ? ' (' . $cnt . ')' : '';
                    $popoverRows[] = '<div class="small">' . $icon . ' ' . esc($cLabel) . $suffix . '</div>';
                  }
                  $popoverHtml = implode('', $popoverRows);
                ?>
                <span class="badge rounded-pill <?= $spjBadgeClass ?> fw-normal js-spj-popover"
                      role="button"
                      tabindex="0"
                      data-bs-toggle="popover"
                      data-bs-trigger="hover focus click"
                      data-bs-html="true"
                      data-bs-title="Kelengkapan Berkas SPJ"
                      data-bs-content="<?= esc($popoverHtml, 'attr') ?>">
                  <i class="bi bi-folder-check me-1"></i>SPJ <?= $filledSpj ?>/<?= $totalSpj ?>
                </span>
              </div>
            </td>
            <td>
              <ul class="list-unstyled mb-0">
                <?php
                  $lokasiCount = count($st['lokasi']);
                  $maxDisplay = 2;
                  foreach (array_slice($st['lokasi'], 0, $maxDisplay) as $lok): ?>
                    <li>
                      <i class="bi bi-geo-alt-fill text-primary me-1"></i>
                      <?= esc($lok['nama_lokasi']) ?>
                      <?php if (!empty($lok['kota_lokasi'])): ?>
                        <small class="text-muted">(<?= esc($lok['kota_lokasi']) ?>)</small>
                      <?php endif ?>
                    </li>
                <?php endforeach; ?>
                <?php if ($lokasiCount > $maxDisplay): ?>
                  <li><small class="text-muted">(dan <?= $lokasiCount - $maxDisplay ?> lokasi lainnya)</small></li>
                <?php endif; ?>
              </ul>
            </td>
            <td>
              <ul class="list-unstyled mb-0">
                <?php
                  $pegawaiCount = count($st['pegawai']);
                  foreach (array_slice($st['pegawai'], 0, $maxDisplay) as $p): ?>
                    <li><i class="bi bi-person-fill text-dark me-1"></i><?= esc($p['nama']) ?></li>
                <?php endforeach; ?>
                <?php if ($pegawaiCount > $maxDisplay): ?>
                  <li><small class="text-muted">(dan <?= $pegawaiCount - $maxDisplay ?> personil lainnya)</small></li>
                <?php endif; ?>
              </ul>
            </td>
            <?php
              $isAssigned = false;
              foreach (($st['pegawai'] ?? []) as $p) {
                if ((int) ($p['id'] ?? $p['pegawai_id'] ?? 0) === $currentPegawaiIdPerjadin) {
                  $isAssigned = true;
                  break;
                }
              }
              $canDeletePerjadin = ($currentLevelPerjadin === 'admin') || $isAssigned;
            ?>
            <td class="text-center text-nowrap">
              <div class="btn-group btn-group-sm">
                <a href="<?= site_url('perjadin/view/' . $st['id']) ?>" class="btn btn-outline-primary">
                  <i class="bi bi-eye me-1"></i>Detil
                </a>
                <?php if ($canManagePerjadin || $canDeletePerjadin): ?>
                  <button type="button"
                          class="btn btn-outline-primary dropdown-toggle dropdown-toggle-split"
                          data-bs-toggle="dropdown"
                          data-bs-popper-config='{"strategy":"fixed"}'
                          aria-expanded="false">
                    <span class="visually-hidden">Aksi lainnya</span>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <?php if ($canManagePerjadin): ?>
                      <li>
                        <a href="<?= site_url('perjadin/edit/' . $st['id']) ?>" class="dropdown-item">
                          <i class="bi bi-pencil me-2 text-warning"></i>Edit
                        </a>
                      </li>
                    <?php endif; ?>
                    <?php if ($canDeletePerjadin): ?>
                      <li>
                        <button type="button"
                                class="dropdown-item text-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-id="<?= $st['id'] ?>"
                                data-nomor="<?= esc($st['nomor']) ?>">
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
<?php else: ?>
  <div class="text-center text-muted py-4">
    <i class="bi bi-inbox-fill display-6 d-block mb-2"></i>
    Belum ada data untuk jenis ini.
  </div>
<?php endif ?>

<?php
  $totalPages = max(1, (int) ($totalPages ?? ceil($total / $perPage)));
  $currentPage = max(1, (int) ($page ?? 1));
  $baseQuery = $_GET;
  $tab = $tab ?? 'apbn';
?>

<?php if ((int) $total > 0): ?>
  <div class="d-flex justify-content-between align-items-center mt-3 gap-2 flex-wrap">
    <nav class="pager-plain-wrap" aria-label="Pagination">
      <?php
        $maxButtons = 10;
        $startPage = max(1, $currentPage - intdiv($maxButtons, 2));
        $endPage = min($totalPages, $startPage + $maxButtons - 1);
        $startPage = max(1, $endPage - $maxButtons + 1);

        $buildPageLink = static function (int $targetPage) use ($baseQuery, $tab, $pageKey): string {
          $q = $baseQuery;
          $q['tab'] = $tab;
          $q[$pageKey] = $targetPage;
          return current_url() . '?' . http_build_query($q);
        };

        $firstLink = $buildPageLink(1);
        $prevLink  = $buildPageLink(max(1, $currentPage - 1));
        $nextLink  = $buildPageLink(min($totalPages, $currentPage + 1));
        $lastLink  = $buildPageLink($totalPages);
      ?>

      <a class="pager-plain-link <?= $currentPage <= 1 ? 'is-disabled' : '' ?>" href="<?= $currentPage <= 1 ? 'javascript:void(0)' : $firstLink ?>" aria-label="First" title="Halaman Pertama">&laquo;&laquo;</a>
      <a class="pager-plain-link <?= $currentPage <= 1 ? 'is-disabled' : '' ?>" href="<?= $currentPage <= 1 ? 'javascript:void(0)' : $prevLink ?>" aria-label="Previous" title="Sebelumnya">&laquo;</a>

      <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
        <a class="pager-plain-link <?= $i === $currentPage ? 'is-active' : '' ?>" href="<?= $buildPageLink($i) ?>" <?= $i === $currentPage ? 'aria-current="page"' : '' ?>><?= $i ?></a>
      <?php endfor ?>

      <a class="pager-plain-link <?= $currentPage >= $totalPages ? 'is-disabled' : '' ?>" href="<?= $currentPage >= $totalPages ? 'javascript:void(0)' : $nextLink ?>" aria-label="Next" title="Berikutnya">&raquo;</a>
      <a class="pager-plain-link <?= $currentPage >= $totalPages ? 'is-disabled' : '' ?>" href="<?= $currentPage >= $totalPages ? 'javascript:void(0)' : $lastLink ?>" aria-label="Last" title="Halaman Terakhir">&raquo;&raquo;</a>
    </nav>

    <div class="text-muted small">Total: <?= (int) $total ?> data</div>
  </div>
<?php endif; ?>

<style>
  .pager-plain-wrap {
    display: flex;
    gap: .6rem;
    flex-wrap: wrap;
  }

  .pager-plain-link {
    color: var(--bs-primary);
    text-decoration: none;
    padding: .4rem .7rem;
    background: #f1f5f9;
    border: 1px solid #dbe3ec;
    border-radius: .5rem;
    line-height: 1.2;
    min-width: 2.1rem;
    text-align: center;
  }

  .pager-plain-link:hover {
    background: #e6edf5;
    color: var(--bs-primary);
    text-decoration: none;
  }

  .pager-plain-link.is-active {
    color: #fff;
    font-weight: 700;
    background: var(--bs-primary);
    border-color: var(--bs-primary);
    pointer-events: none;
  }

  .pager-plain-link.is-disabled {
    pointer-events: none;
    opacity: .55;
  }
  tr.row-clickable {
    cursor: pointer;
  }
</style>
