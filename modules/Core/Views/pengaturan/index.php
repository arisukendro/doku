<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<h4>⚙️ Pengaturan Aplikasi</h4>

<form method="post" action="<?= site_url('pengaturan/simpan') ?>">
  <?= csrf_field() ?>
  
  <div class="table-responsive">
    <table class="table table-bordered table-sm align-middle">
      <thead class="table-light">
        <tr>
          <th style="width: 20%">Kunci</th>
          <th>Nilai</th>
          <th style="width: 30%">Keterangan</th>
          <th style="width: 5%">#</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pengaturan as $p): ?>
          <tr>
            <td>
              <input type="text" name="kunci[]" value="<?= esc($p['kunci']) ?>" class="form-control" readonly>
            </td>
            <td>
              <input type="text" name="nilai[]" value="<?= esc($p['nilai']) ?>" class="form-control">
            </td>
            <td>
              <input type="text" name="keterangan[]" value="<?= esc($p['keterangan']) ?>" class="form-control">
            </td>
            <td class="text-center">
              <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $p['id'] ?>">
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>

        <!-- Tambah baris baru -->
        <tr>
          <td><input type="text" name="kunci_baru" class="form-control" placeholder="contoh: ketua_id"></td>
          <td><input type="text" name="nilai_baru" class="form-control" placeholder="contoh: 12"></td>
          <td><input type="text" name="keterangan_baru" class="form-control" placeholder="Keterangan (opsional)"></td>
          <td></td>
        </tr>
      </tbody>
    </table>
  </div>

  <button class="btn btn-primary mt-3">
    <i class="bi bi-save"></i> Simpan Pengaturan
  </button>
</form>

<?php foreach ($pengaturan as $p): ?>
  <!-- Modal Konfirmasi Delete -->
  <div class="modal fade" id="deleteModal<?= $p['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $p['id'] ?>" aria-hidden="true">
    <div class="modal-dialog">
      <form action="<?= site_url('pengaturan/delete/' . $p['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalLabel<?= $p['id'] ?>">Hapus Pengaturan</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            Yakin ingin menghapus pengaturan <strong><?= esc($p['kunci']) ?></strong>?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-danger">Hapus</button>
          </div>
        </div>
      </form>
    </div>
  </div>
<?php endforeach ?>

<?= $this->endSection() ?>
