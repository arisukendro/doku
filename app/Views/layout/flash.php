<?php if (session()->getFlashdata('success')): ?>
  <div class="alert alert-success message" id="alert">
    <?= session()->getFlashdata('success') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
  <div class="alert alert-danger message" id="alert">
    <?= session()->getFlashdata('error') ?>
  </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
  <div class="alert alert-danger message" id="alert">
    <ul class="mb-0">
      <?php foreach (session()->getFlashdata('errors') as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach ?>
    </ul>
  </div>
<?php endif; ?>


<?= $this->section('script') ?>
<script>
// set flashdata auto hide
  $(function () {
    setTimeout(function () {
      $('.message').fadeTo(500, 0).slideUp(500, function () {
        $(this).remove();
      });
    }, 3000);
  });
</script>
<?= $this->endSection() ?>