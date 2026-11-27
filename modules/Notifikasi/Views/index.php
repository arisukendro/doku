<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <a href="?filter=unread" class="btn btn-sm <?= $filter === 'unread' ? 'btn-primary' : 'btn-outline-primary' ?>">
        Belum Dibaca
      </a>
      <a href="?filter=" class="btn btn-sm <?= !$filter ? 'btn-primary' : 'btn-outline-primary' ?>">
        Semua
      </a>
    </div>
    <form action="<?= base_url('notifikasi/tandaiSemuaDibaca') ?>" method="post">
      <?= csrf_field() ?>
      <button type="submit" class="btn btn-sm btn-outline-success">Tandai semua sudah dibaca</button>
    </form>
  </div>



  <?php if (!empty($notifs)): ?>
    <ul class="list-group">
      <?php foreach ($notifs as $n): ?>
        <li class="list-group-item d-flex justify-content-between align-items-start <?= empty($n['read_at']) ? 'fw-bold' : '' ?>">
          <div>
            <a href="<?= base_url('notifikasi/baca/' . $n['id']) ?>" class="text-decoration-none">
              <div><?= esc($n['judul']) ?></div>
              <div class="text-muted small"><?= esc($n['pesan']) ?></div>
              <div class="text-muted small"><?= date('d M Y H:i', strtotime($n['created_at'])) ?></div>
            </a>
          </div>
          <?php if (empty($n['read_at'])): ?>
            <span class="badge bg-warning text-dark">Baru</span>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <div><?= $pager->links('default', 'bootstrap') ?></div>
    <div class="small text-muted">Total Data: <?= $pager->getTotal() ?></div>
  </div>

  <?php else: ?>
    <div class="alert alert-info text-center">Tidak ada notifikasi.</div>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>
