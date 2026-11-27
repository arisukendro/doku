<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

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

<div class="sm-head d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div>
        <h5 class="mb-1 d-inline-flex align-items-center gap-2">
            <i class="bi bi-share"></i>
            <span>Disposisi Masuk</span>
        </h5>
        <small class="sm-head-sub">Daftar disposisi yang Anda terima dari atasan</small>
    </div>
</div>

<?php
  $hariMap = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
  $bulanMap = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
  $formatWaktuDisposisi = static function (?string $value) use ($hariMap, $bulanMap): array {
      if (empty($value)) {
          return ['-', '-', '-'];
      }
      try {
          $dt = new DateTime($value);
      } catch (Throwable $e) {
          return [(string) $value, '-', '-'];
      }
      $hari = $hariMap[(int) $dt->format('N')] ?? $dt->format('l');
      $tanggal = (int) $dt->format('j') . ' ' . ($bulanMap[(int) $dt->format('n')] ?? $dt->format('M')) . ' ' . $dt->format('Y');
      return [$hari, $tanggal, $dt->format('H:i')];
  };
?>

<?php if (empty($inbox)): ?>
    <div class="alert alert-secondary mb-0">Belum ada disposisi untuk Anda.</div>
<?php else: ?>
    <div class="table-responsive bg-light rounded p-3 shadow-sm">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="bg-light fw-semibold text-secondary">
                <tr>
                    <th style="width: 24%">Surat</th>
                    <th style="width: 21%">Dari</th>
                    <th style="width: 20%">Catatan</th>
                    <th style="width: 11%">Waktu</th>
                    <th style="width: 24%">Tanggapi / Teruskan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($inbox as $row): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($row['perihal']) ?></div>
                            <div class="small text-muted">No. Surat: <?= esc($row['nomor_surat'] ?: '-') ?></div>
                            <div class="small text-muted">Agenda: <?= esc($row['no_agenda'] ?: '-') ?></div>
                            <div class="mt-2">
                                <a href="<?= site_url('suratmasuk/detil/' . (int) $row['surat_masuk_id']) ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> Buka Detail
                                </a>
                            </div>
                        </td>
                        <td>
                            <div class="fw-semibold"><?= esc($row['dari_nama'] ?: '-') ?></div>
                            <div class="small text-muted"><?= esc($row['dari_jabatan'] ?: '-') ?></div>
                            <div class="small text-muted"><?= esc($row['dari_unit'] ?: '-') ?></div>
                        </td>
                        <td><?= esc($row['catatan']) ?></td>
                        <td class="small">
                            <?php [$hariWaktu, $tglWaktu, $jamWaktu] = $formatWaktuDisposisi($row['created_at'] ?? null); ?>
                            <div><?= esc($hariWaktu) ?></div>
                            <div><?= esc($tglWaktu) ?></div>
                            <div class="text-muted"><?= esc($jamWaktu) ?></div>
                            <?php if (($row['status_baca'] ?? 'belum') === 'belum'): ?>
                                <span class="badge bg-warning text-dark mt-1">Belum dibaca</span>
                            <?php else: ?>
                                <span class="badge bg-success mt-1">Sudah dibaca</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (empty($tujuanDisposisi)): ?>
                                <div class="alert alert-light border mb-0 py-2 small">
                                    Tidak ada bawahan yang bisa menerima disposisi.
                                </div>
                            <?php else: ?>
                                <form method="post" action="<?= site_url('disposisi/kirim') ?>" class="js-disposisi-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="surat_masuk_id" value="<?= (int) $row['surat_masuk_id'] ?>">

                                    <div class="mb-2">
                                        <select name="ke_user_id[]" class="form-select form-select-sm select2" multiple required>
                                            <?php foreach ($tujuanDisposisi as $tujuan): ?>
                                                <option value="<?= (int) $tujuan['id'] ?>">
                                                    <?= esc($tujuan['nama']) ?> (<?= esc($tujuan['jabatan']) ?> - <?= esc($tujuan['unit']) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="text-muted">Hanya bisa ke selevel atau bawahan</small>
                                    </div>

                                    <div class="mb-2">
                                        <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Catatan disposisi" required>
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-send"></i> Kirim
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <div>
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
        <div class="small text-muted">
            Total Data: <?= (int) ($pager->getTotal('default') ?? 0) ?>
        </div>
    </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-disposisi-form').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = form.querySelector('button[type="submit"], button:not([type])');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengirim...';
            }
        });
    });
});
</script>

<?= $this->endSection() ?>
