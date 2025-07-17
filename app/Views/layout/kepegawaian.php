<?= $this->extend('layout/master') ?>

<?= $this->section('content') ?>
<div class="row">
  <!-- Sidebar tetap -->
  <div class="col-md-3 mb-3">
    <div class="list-group shadow-sm">
      <a href="<?= site_url('pegawai') ?>" class="list-group-item<?= service('uri')->getSegment(1) === 'pegawai' ? ' active' : '' ?>">
        👤 Data Pegawai
      </a>
      <a href="<?= site_url('divisikomisioner') ?>" class="list-group-item<?= service('uri')->getSegment(1) === 'divisikomisioner' ? ' active' : '' ?>">
        📁 Divisi Komisioner
      </a>
      <a href="<?= site_url('subbagiansekretariat') ?>" class="list-group-item<?= service('uri')->getSegment(1) === 'subbagiansekretariat' ? ' active' : '' ?>">
        🗂️ Sub Bagian Sekretariat
      </a>
      <a href="<?= site_url('jabatan/komisioner') ?>" class="list-group-item<?= service('uri')->getSegment(2) === 'komisioner' ? ' active' : '' ?>">
        🧑‍💼 Jabatan Komisioner
      </a>
      <a href="<?= site_url('jabatan/sekretariat') ?>" class="list-group-item<?= service('uri')->getSegment(2) === 'sekretariat' ? ' active' : '' ?>">
        🧑‍💼 Jabatan Sekretariat
      </a>
      
    </div>
  </div>

  <!-- Kolom konten dinamis -->
  <div class="col-md-9">
    <?= $this->renderSection('content_kepegawaian') ?>
  </div>
</div>
<?= $this->endSection() ?>
