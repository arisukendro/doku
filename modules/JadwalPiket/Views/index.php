<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .piket-hero {
    background: linear-gradient(135deg, #0f5c4d 0%, #178b76 56%, #4ac4aa 100%);
    border-radius: 16px;
    color: #fff;
    padding: 1rem 1.1rem;
    box-shadow: 0 12px 28px rgba(15, 92, 77, .22);
  }
  .piket-card {
    background: #fff;
    border: 1px solid #e5ecf2;
    border-radius: 14px;
    box-shadow: 0 .35rem .9rem rgba(15, 23, 42, .05);
  }
  .piket-stat {
    padding: 1rem 1.05rem;
    height: 100%;
    position: relative;
    overflow: hidden;
  }
  .piket-stat::before {
    content: "";
    position: absolute;
    inset: 0 auto auto 0;
    width: 100%;
    height: 5px;
    background: linear-gradient(90deg, rgba(255,255,255,.85), rgba(255,255,255,.18));
  }
  .piket-stat-fo-pagi {
    background: linear-gradient(135deg, #fff7ed 0%, #ffffff 52%, #ffe4c7 100%);
    border-color: #fed7aa;
  }
  .piket-stat-fo-malam {
    background: linear-gradient(135deg, #eff6ff 0%, #ffffff 52%, #dbeafe 100%);
    border-color: #bfdbfe;
  }
  .piket-stat-ppid {
    background: linear-gradient(135deg, #ecfeff 0%, #ffffff 52%, #cffafe 100%);
    border-color: #a5f3fc;
  }
  .piket-stat-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: .75rem;
    margin-bottom: .85rem;
  }
  .piket-stat-badge {
    display: inline-flex;
    align-items: center;
    border-radius: 999px;
    padding: .28rem .68rem;
    font-size: .68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: #fff;
  }
  .piket-stat-badge.sunrise {
    background: linear-gradient(135deg, #f97316, #fb923c);
  }
  .piket-stat-badge.moon {
    background: linear-gradient(135deg, #2563eb, #60a5fa);
  }
  .piket-stat-badge.info {
    background: linear-gradient(135deg, #0891b2, #22d3ee);
  }
  .piket-stat-label {
    font-size: .95rem;
    font-weight: 800;
    letter-spacing: -.01em;
    color: #111827;
  }
  .piket-stat-caption {
    font-size: .76rem;
    color: #64748b;
    margin-top: .18rem;
  }
  .piket-stat-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .75rem;
    margin-bottom: .8rem;
  }
  .piket-stat-box {
    background: rgba(255, 255, 255, .78);
    border: 1px solid rgba(148, 163, 184, .18);
    border-radius: 12px;
    padding: .7rem .8rem;
    backdrop-filter: blur(4px);
  }
  .piket-stat-box-label {
    font-size: .7rem;
    text-transform: uppercase;
    letter-spacing: .08em;
    color: #64748b;
    margin-bottom: .25rem;
  }
  .piket-stat-box-value {
    font-size: 1.45rem;
    font-weight: 800;
    color: #0f172a;
    line-height: 1;
  }
  .piket-stat-progress {
    height: 10px;
    background: rgba(148, 163, 184, .18);
    border-radius: 999px;
    overflow: hidden;
  }
  .piket-stat-progress-bar {
    height: 100%;
    border-radius: 999px;
  }
  .piket-stat-progress-bar.sunrise {
    background: linear-gradient(90deg, #f97316, #fdba74);
  }
  .piket-stat-progress-bar.moon {
    background: linear-gradient(90deg, #2563eb, #93c5fd);
  }
  .piket-stat-progress-bar.info {
    background: linear-gradient(90deg, #0891b2, #67e8f9);
  }
  .piket-stat-foot {
    margin-top: .45rem;
    font-size: .78rem;
    color: #475569;
  }
  .piket-filter,
  .piket-table-wrap {
    padding: 1rem;
  }
  .piket-table th,
  .piket-table td {
    vertical-align: top;
    min-width: 160px;
  }
  .piket-date-cell {
    min-width: 180px;
    background: #f8fafc;
  }
  .piket-slot {
    border: 1px solid #d9e6e2;
    border-radius: 12px;
    padding: .7rem;
    min-height: 108px;
    background: linear-gradient(180deg, #ffffff 0%, #f7fbfa 100%);
  }
  .piket-slot.missing-person {
    border-color: #dc3545;
    box-shadow: inset 0 0 0 1px rgba(220, 53, 69, .08);
  }
  .piket-slot.empty {
    border-style: dashed;
    border-color: #dc3545;
    color: #6b7280;
    background: #fff8f8;
  }
  .piket-slot-title {
    font-size: .74rem;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: #0f766e;
    font-weight: 700;
    margin-bottom: .45rem;
  }
  .piket-shift-sub {
    font-size: .78rem;
    color: #64748b;
    margin-bottom: .55rem;
  }
  .piket-person {
    border-top: 1px dashed #d6dee8;
    padding-top: .55rem;
    margin-top: .55rem;
  }
  .piket-person:first-of-type {
    border-top: 0;
    padding-top: 0;
    margin-top: 0;
  }
  .piket-name {
    font-weight: 700;
    color: #0f172a;
    line-height: 1.35;
  }
  .piket-person-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: .75rem;
  }
  .piket-person-info {
    flex: 1 1 auto;
    min-width: 0;
  }
  .piket-meta {
    font-size: .78rem;
    color: #64748b;
  }
  .piket-note {
    font-size: .78rem;
    color: #3f3f46;
    margin-top: .45rem;
  }
  .piket-actions {
    display: flex;
    gap: .35rem;
    flex-wrap: wrap;
    flex: 0 0 auto;
  }
  .piket-empty-text {
    font-size: .85rem;
    margin-bottom: .6rem;
  }
</style>

<?php
  $flashSuccess = session('success');
  $flashError = session('error');
  $frontOfficeShifts = $shiftByJenis['front_office'] ?? [];
?>

<div class="piket-hero mb-3">
  <div>
    <h5 class="mb-1">Jadwal Piket </h5>
    <div class="small opacity-75">Jadwal Petugas PPID dan Front Office</div>
  </div>
</div>

<?php
  $statCards = [
    [
      'label' => 'Front Office Shift Pagi',
      'caption' => 'Jadwal layanan pagi',
      'badge' => 'Pagi',
      'badgeClass' => 'sunrise',
      'cardClass' => 'piket-stat-fo-pagi',
      'progressClass' => 'sunrise',
      'data' => $stats['front_office_pagi'] ?? ['total' => 0, 'terisi' => 0],
    ],
    [
      'label' => 'Front Office Shift Malam',
      'caption' => 'Jadwal layanan malam',
      'badge' => 'Malam',
      'badgeClass' => 'moon',
      'cardClass' => 'piket-stat-fo-malam',
      'progressClass' => 'moon',
      'data' => $stats['front_office_malam'] ?? ['total' => 0, 'terisi' => 0],
    ],
    [
      'label' => 'PPID',
      'caption' => 'Petugas layanan informasi',
      'badge' => 'PPID',
      'badgeClass' => 'info',
      'cardClass' => 'piket-stat-ppid',
      'progressClass' => 'info',
      'data' => $stats['ppid'] ?? ['total' => 0, 'terisi' => 0],
    ],
  ];
?>
<div class="row g-3 mb-3">
  <?php foreach ($statCards as $card): ?>
    <?php
      $total = max(0, (int) ($card['data']['total'] ?? 0));
      $terisi = max(0, (int) ($card['data']['terisi'] ?? 0));
      $progress = $total > 0 ? min(100, (int) round(($terisi / $total) * 100)) : 0;
    ?>
    <div class="col-12 col-lg-4">
      <div class="piket-card piket-stat <?= esc($card['cardClass']) ?>">
        <div class="piket-stat-top">
          <div>
            <div class="piket-stat-label"><?= esc($card['label']) ?></div>
            <div class="piket-stat-caption"><?= esc($card['caption']) ?></div>
          </div>
          <span class="piket-stat-badge <?= esc($card['badgeClass']) ?>"><?= esc($card['badge']) ?></span>
        </div>
        <div class="piket-stat-grid">
          <div class="piket-stat-box">
            <div class="piket-stat-box-label">Total</div>
            <div class="piket-stat-box-value"><?= $total ?></div>
          </div>
          <div class="piket-stat-box">
            <div class="piket-stat-box-label">Terisi</div>
            <div class="piket-stat-box-value"><?= $terisi ?></div>
          </div>
        </div>
        <div class="piket-stat-progress">
          <div class="piket-stat-progress-bar <?= esc($card['progressClass']) ?>" style="width: <?= $progress ?>%;"></div>
        </div>
        <div class="piket-stat-foot"><?= $progress ?>% jadwal sudah terisi</div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="piket-card piket-filter mb-3">
  <form method="get" action="<?= site_url('jadwal-piket') ?>">
    <div class="row g-2 align-items-end">
      <div class="col-6 col-md-3">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-select">
          <?php for ($i = 1; $i <= 12; $i++): ?>
            <option value="<?= $i ?>" <?= (int) $bulan === $i ? 'selected' : '' ?>><?= esc(bulanIndo($i)) ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" min="2000" max="2100" value="<?= esc((string) $tahun) ?>">
      </div>
      <div class="col-6 col-md-3">
        <button class="btn btn-secondary w-100" type="submit">
          <i class="bi bi-search"></i> Tampilkan
        </button>
      </div>
      <div class="col-6 col-md-3">
        <a href="<?= site_url('jadwal-piket') ?>" class="btn btn-outline-secondary w-100">Bulan Ini</a>
      </div>
    </div>
  </form>
</div>

<div class="piket-card piket-table-wrap">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
      <h6 class="mb-1">Jadwal <?= esc($bulanLabel) ?> <?= esc((string) $tahun) ?></h6>
      <div class="small text-muted">Front Office: 2 shift (Pagi dan Malam). PPID</div>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered align-middle mb-0 piket-table">
      <thead class="table-light">
        <tr>
          <th class="piket-date-cell">Tanggal</th>
          <?php foreach ($jenisPiketList as $jenisKey => $jenisLabel): ?>
            <?php foreach (($shiftByJenis[$jenisKey] ?? []) as $shift): ?>
              <th>
                <?= esc($jenisLabel) ?><br>
                <small class="text-muted">
                  <?= esc($shift['label'] ?? 'Shift') ?>
                  <?php if (!empty($shift['jam_mulai']) || !empty($shift['jam_selesai'])): ?>
                    (<?= esc($shift['jam_mulai'] ?? '') ?> - <?= esc($shift['jam_selesai'] ?? '') ?>)
                  <?php endif; ?>
                </small>
              </th>
            <?php endforeach; ?>
          <?php endforeach; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($calendarRows as $row): ?>
          <tr>
            <td class="piket-date-cell">
              <div class="fw-semibold"><?= esc($row['hari']) ?></div>
              <div><?= esc(tanggal_indonesia($row['tanggal'])) ?></div>
            </td>
            <?php foreach ($jenisPiketList as $jenisKey => $jenisLabel): ?>
              <?php foreach (($shiftByJenis[$jenisKey] ?? []) as $shiftKey => $shift): ?>
                <?php $slotItems = $row['slots'][$jenisKey][$shiftKey] ?? []; ?>
                <?php
                  $hasMissingPegawai = empty($slotItems);
                  if (!$hasMissingPegawai) {
                    foreach ($slotItems as $slot) {
                      if (empty($slot['nama'])) {
                        $hasMissingPegawai = true;
                        break;
                      }
                    }
                  }
                ?>
                <td>
                  <?php if (!empty($slotItems)): ?>
                    <div class="piket-slot<?= $hasMissingPegawai ? ' missing-person' : '' ?>">
                      <div class="piket-slot-title"><?= esc($shift['label'] ?? 'Shift') ?></div>
                      <div class="piket-shift-sub">
                        <?php if (!empty($shift['jam_mulai']) || !empty($shift['jam_selesai'])): ?>
                          <?= esc($shift['jam_mulai'] ?? '') ?> - <?= esc($shift['jam_selesai'] ?? '') ?>
                        <?php else: ?>
                          Tunggal
                        <?php endif; ?>
                      </div>
                      <?php foreach ($slotItems as $slot): ?>
                        <div class="piket-person">
                          <div class="piket-person-row">
                            <div class="piket-person-info">
                              <div class="piket-name"><?= esc($slot['nama'] ?? '-') ?></div>
                              <div class="piket-meta"><?= esc($slot['nama_jabatan'] ?? 'Tanpa jabatan') ?></div>
                            </div>
                            <?php if ($canManage): ?>
                              <div class="piket-actions">
                                <button
                                  type="button"
                                  class="btn btn-outline-warning btn-sm btn-edit-piket"
                                  data-bs-toggle="modal"
                                  data-bs-target="#modalEditPiket"
                                  data-id="<?= (int) $slot['id'] ?>"
                                  data-tanggal="<?= esc($slot['tanggal']) ?>"
                                  data-jenis="<?= esc($slot['jenis_piket']) ?>"
                                  data-shift-key="<?= esc($slot['shift_key']) ?>"
                                  data-pegawai-id="<?= (int) $slot['pegawai_id'] ?>"
                                >
                                  <i class="bi bi-pencil"></i>
                                </button>
                                <button
                                  type="button"
                                  class="btn btn-outline-danger btn-sm btn-delete-piket"
                                  data-bs-toggle="modal"
                                  data-bs-target="#modalDeletePiket"
                                  data-id="<?= (int) $slot['id'] ?>"
                                  data-label="<?= esc(($jenisPiketList[$slot['jenis_piket']] ?? $slot['jenis_piket']) . ' - ' . ($shift['label'] ?? 'Shift') . ' - ' . ($slot['nama'] ?? '-')) ?>"
                                >
                                  <i class="bi bi-trash"></i>
                                </button>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div>
                      <?php endforeach; ?>
                      <?php if ($canManage): ?>
                        <div class="piket-actions">
                          <button
                            type="button"
                            class="btn btn-outline-success btn-sm btn-quick-add-piket"
                            data-bs-toggle="modal"
                            data-bs-target="#modalTambahPiket"
                            data-tanggal="<?= esc($row['tanggal']) ?>"
                            data-jenis="<?= esc($jenisKey) ?>"
                            data-shift-key="<?= esc($shiftKey) ?>"
                            data-slot-label="<?= esc(($jenisPiketList[$jenisKey] ?? $jenisKey) . ' - ' . ($shift['label'] ?? 'Shift') . ' - ' . tanggal_indonesia($row['tanggal'])) ?>"
                          >
                            <i class="bi bi-plus-circle"></i> Tambah Nama
                          </button>
                        </div>
                      <?php endif; ?>
                    </div>
                  <?php else: ?>
                    <div class="piket-slot empty">
                      <div class="piket-slot-title"><?= esc($shift['label'] ?? 'Shift') ?></div>
                      <div class="piket-shift-sub">
                        <?php if (!empty($shift['jam_mulai']) || !empty($shift['jam_selesai'])): ?>
                          <?= esc($shift['jam_mulai'] ?? '') ?> - <?= esc($shift['jam_selesai'] ?? '') ?>
                        <?php else: ?>
                          Tunggal
                        <?php endif; ?>
                      </div>
                      <div class="piket-empty-text">Belum ada petugas piket.</div>
                      <?php if ($canManage): ?>
                        <button
                          type="button"
                          class="btn btn-outline-success btn-sm btn-quick-add-piket"
                          data-bs-toggle="modal"
                          data-bs-target="#modalTambahPiket"
                          data-tanggal="<?= esc($row['tanggal']) ?>"
                          data-jenis="<?= esc($jenisKey) ?>"
                          data-shift-key="<?= esc($shiftKey) ?>"
                          data-slot-label="<?= esc(($jenisPiketList[$jenisKey] ?? $jenisKey) . ' - ' . ($shift['label'] ?? 'Shift') . ' - ' . tanggal_indonesia($row['tanggal'])) ?>"
                        >
                          <i class="bi bi-plus-circle"></i> Tambah Nama
                        </button>
                      <?php endif; ?>
                    </div>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($canManage): ?>
  <div class="modal fade" id="modalTambahPiket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="<?= site_url('jadwal-piket/store') ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="tanggal" id="createTanggalPiket" value="<?= esc(sprintf('%04d-%02d-01', $tahun, $bulan)) ?>">
          <input type="hidden" name="jenis_piket" id="createJenisPiket" value="front_office">
          <input type="hidden" name="shift_key" id="createShiftPiket" value="pagi">
          <div class="modal-header">
            <h5 class="modal-title">Tambah Jadwal Piket</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Jadwal</label>
                <div class="form-control bg-light" id="createSlotLabel">Front Office - Shift Pagi - <?= esc(tanggal_indonesia(sprintf('%04d-%02d-01', $tahun, $bulan))) ?></div>
              </div>
              <div class="col-12">
                <label class="form-label">Pegawai</label>
                <select name="pegawai_id[]" class="form-select select2" multiple size="8" required>
                  <?php foreach ($pegawaiList as $pegawai): ?>
                    <option value="<?= (int) $pegawai['id'] ?>">
                      <?= esc($pegawai['nama']) ?><?= !empty($pegawai['nama_jabatan']) ? ' - ' . esc($pegawai['nama_jabatan']) : '' ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalEditPiket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="" id="formEditPiket">
          <?= csrf_field() ?>
          <div class="modal-header">
            <h5 class="modal-title">Edit Jadwal Piket</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" id="editTanggalPiket" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Jenis Piket</label>
                <select name="jenis_piket" class="form-select" id="editJenisPiket" required>
                  <?php foreach ($jenisPiketList as $jenisKey => $jenisLabel): ?>
                    <option value="<?= esc($jenisKey) ?>"><?= esc($jenisLabel) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Shift</label>
                <select name="shift_key" class="form-select" id="editShiftPiket" required>
                  <?php foreach ($frontOfficeShifts as $shiftKey => $shift): ?>
                    <option value="<?= esc($shiftKey) ?>">
                      <?= esc($shift['label']) ?><?= (!empty($shift['jam_mulai']) || !empty($shift['jam_selesai'])) ? ' (' . esc($shift['jam_mulai']) . ' - ' . esc($shift['jam_selesai']) . ')' : '' ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <div class="form-text">Shift hanya aktif untuk Front Office.</div>
              </div>
              <div class="col-12">
                <label class="form-label">Pegawai</label>
                <select name="pegawai_id[]" class="form-select select2" id="editPegawaiPiket" required>
                  <?php foreach ($pegawaiList as $pegawai): ?>
                    <option value="<?= (int) $pegawai['id'] ?>">
                      <?= esc($pegawai['nama']) ?><?= !empty($pegawai['nama_jabatan']) ? ' - ' . esc($pegawai['nama_jabatan']) : '' ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-warning">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal fade" id="modalDeletePiket" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="post" action="" id="formDeletePiket">
          <?= csrf_field() ?>
          <div class="modal-header">
            <h5 class="modal-title">Hapus Jadwal Piket</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="mb-0">Hapus jadwal <span class="fw-semibold" id="deletePiketLabel">-</span>?</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Hapus</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    const createTanggalPiket = document.getElementById('createTanggalPiket');
    const createJenisPiket = document.getElementById('createJenisPiket');
    const createShiftPiket = document.getElementById('createShiftPiket');
    const createSlotLabel = document.getElementById('createSlotLabel');

    document.querySelectorAll('.btn-quick-add-piket').forEach((button) => {
      button.addEventListener('click', () => {
        createTanggalPiket.value = button.dataset.tanggal || '';
        createJenisPiket.value = button.dataset.jenis || 'front_office';
        createShiftPiket.value = button.dataset.shiftKey || 'pagi';
        createSlotLabel.textContent = button.dataset.slotLabel || '-';
      });
    });

    const editJenisPiket = document.getElementById('editJenisPiket');
    const editShiftPiket = document.getElementById('editShiftPiket');
    const syncEditShiftField = () => {
      const isFrontOffice = (editJenisPiket.value || '') === 'front_office';
      editShiftPiket.disabled = !isFrontOffice;
      editShiftPiket.required = isFrontOffice;
      if (!isFrontOffice) {
        editShiftPiket.value = '';
      } else if (!editShiftPiket.value) {
        editShiftPiket.value = 'pagi';
      }
    };
    syncEditShiftField();
    editJenisPiket.addEventListener('change', syncEditShiftField);

    document.querySelectorAll('.btn-edit-piket').forEach((button) => {
      button.addEventListener('click', () => {
        document.getElementById('formEditPiket').action = '<?= site_url('jadwal-piket/update') ?>/' + button.dataset.id;
        document.getElementById('editTanggalPiket').value = button.dataset.tanggal || '';
        editJenisPiket.value = button.dataset.jenis || 'front_office';
        editShiftPiket.value = button.dataset.shiftKey || 'pagi';
        syncEditShiftField();
        const editPegawai = document.getElementById('editPegawaiPiket');
        Array.from(editPegawai.options).forEach((option) => {
          option.selected = option.value === (button.dataset.pegawaiId || '');
        });
      });
    });

    document.querySelectorAll('.btn-delete-piket').forEach((button) => {
      button.addEventListener('click', () => {
        document.getElementById('formDeletePiket').action = '<?= site_url('jadwal-piket/delete') ?>/' + button.dataset.id;
        document.getElementById('deletePiketLabel').textContent = button.dataset.label || '-';
      });
    });
  </script>
<?php endif; ?>

<?= $this->endSection() ?>
