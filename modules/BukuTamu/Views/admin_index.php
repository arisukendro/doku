<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<style>
  .bt-admin-head {
    background: linear-gradient(135deg, #111827 0%, #1f2937 55%, #334155 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.18);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.25);
  }
  .bt-admin-head h5 { margin: 0; font-weight: 700; }
  .sig-thumb {
    width: 180px;
    height: 80px;
    border: 1px solid #e5e7eb;
    border-radius: .5rem;
    background: #fff;
    object-fit: contain;
  }
</style>

<div class="bt-admin-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Buku Tamu (Admin)</h5>
      <small class="opacity-75 d-block">Daftar tamu yang masuk melalui form publik.</small>
    </div>
    <div class="d-flex gap-2">
      <a href="<?= site_url('bukutamu') ?>" target="_blank" class="btn btn-light btn-sm">
        <i class="bi bi-box-arrow-up-right"></i> Buka Form Publik
      </a>
    </div>
  </div>
</div>



<div class="card">
  <div class="card-header fw-bold">Daftar Buku Tamu</div>
  <div class="card-body">
    <?php if (empty($items)): ?>
      <div class="alert alert-secondary mb-0">Belum ada data.</div>
    <?php else: ?>
      <?php $canWrite = (bool) ($canWrite ?? false); ?>
      <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle">
          <thead class="table-light">
            <tr>
              <th width="60">#</th>
              <th>Nama</th>
              <th>Instansi/Alamat</th>
              <th>HP</th>
              <th>Email</th>
              <th>Tujuan Bertemu</th>
              <th>Keperluan</th>
              <th width="210">Tanda Tangan</th>
              <th width="160">Waktu</th>
              <?php if ($canWrite): ?>
                <th width="90">Aksi</th>
              <?php endif; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $i => $row): ?>
              <?php $ttdUrl = !empty($row['ttd_file']) ? base_url('uploads/buku_tamu/' . $row['ttd_file']) : null; ?>
              <tr>
                <td class="text-center"><?= (int) ($row['id'] ?? 0) ?></td>
                <td><?= esc($row['nama_lengkap'] ?? '-') ?></td>
                <td><?= esc($row['instansi_alamat'] ?? '-') ?></td>
                <td><?= esc($row['no_hp'] ?? '-') ?></td>
                <td><?= esc($row['email'] ?? '-') ?></td>
                <td><?= esc($row['tujuan_bertemu'] ?? '-') ?></td>
                <td style="white-space:pre-wrap"><?= esc($row['keperluan'] ?? '-') ?></td>
                <td class="text-center">
                  <?php if ($ttdUrl): ?>
                    <a href="<?= esc($ttdUrl) ?>" target="_blank">
                      <img class="sig-thumb" src="<?= esc($ttdUrl) ?>" alt="ttd">
                    </a>
                  <?php else: ?>
                    <span class="text-muted">-</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php
                    $createdAt = (string) ($row['created_at'] ?? '');
                    $label = '-';
                    if ($createdAt !== '') {
                      $ts = strtotime($createdAt);
                      if ($ts) {
                        $label = nama_hari_indonesia($createdAt) . ', ' . tanggal_indonesia_mid($createdAt) . ' ' . date('H:i', $ts);
                      }
                    }
                  ?>
                  <?= esc($label) ?>
                </td>
                <?php if ($canWrite): ?>
                  <td class="text-center">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#modalDeleteBukuTamu"
                      data-id="<?= (int) ($row['id'] ?? 0) ?>"
                      data-nama="<?= esc($row['nama_lengkap'] ?? '-', 'attr') ?>"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                <?php endif; ?>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        <?= $pager ? $pager->links('bukutamu', 'bootstrap') : '' ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php if (!empty($canWrite)): ?>
  <!-- Modal Delete -->
  <div class="modal fade" id="modalDeleteBukuTamu" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <form method="post" id="formDeleteBukuTamu" action="">
          <?= csrf_field() ?>
          <div class="modal-header">
            <h5 class="modal-title">Hapus Buku Tamu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-warning mb-0">
              Yakin hapus data buku tamu untuk: <strong id="deleteBukuTamuNama">-</strong>?
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">
              <i class="bi bi-trash"></i> Hapus
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    (function () {
      const modal = document.getElementById('modalDeleteBukuTamu');
      if (!modal) return;

      const form = document.getElementById('formDeleteBukuTamu');
      const nameEl = document.getElementById('deleteBukuTamuNama');
      const actionBase = <?= json_encode(site_url('admin_buku_tamu/delete/')) ?>;

      modal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const id = button?.getAttribute('data-id') || '';
        const nama = button?.getAttribute('data-nama') || '-';

        if (nameEl) nameEl.textContent = nama;
        if (form) form.action = actionBase + String(id);
      });
    })();
  </script>
<?php endif; ?>

<?= $this->endSection() ?>
