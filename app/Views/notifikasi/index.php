<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>

<h4 class="mb-4">Notifikasi Disposisi</h4>

<?php if ($notifikasi): ?>
  <ul class="list-group">
    <?php foreach ($notifikasi as $n): ?>
      <li class="list-group-item d-flex justify-content-between align-items-start <?= !$n['is_read'] ? 'list-group-item-warning' : '' ?>">
        <div class="ms-2 me-auto">
          <div class="fw-bold"><?= esc($n['judul']) ?></div>
          <?= esc($n['pesan']) ?>
          <div class="text-muted small"><?= date('d/m/Y H:i', strtotime($n['created_at'])) ?></div>
        </div>
        <?php if (!$n['is_read']): ?>
          <a href="<?= site_url('notifikasi/baca/' . $n['id']) ?>" class="btn btn-sm btn-outline-primary">Tandai Dibaca</a>
        <?php endif ?>
      </li>
    <?php endforeach ?>
  </ul>
<?php else: ?>
  <div class="alert alert-secondary">Belum ada notifikasi.</div>
<?php endif ?>

<?= $this->endSection() ?>
