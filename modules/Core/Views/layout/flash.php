<?php if ($msg = session()->getFlashdata('success')): ?>
  <div class="alert alert-success message" id="alert">
    <?= esc($msg) ?>
  </div>
<?php endif ?>

<?php if ($msg = session()->getFlashdata('error')): ?>
  <div class="alert alert-danger message" id="alert">
    <?= esc($msg) ?>
  </div>
<?php endif ?>

<?php $errors = session()->getFlashdata('errors'); ?>
<?php if (!empty($errors) && is_array($errors)): ?>
  <div class="alert alert-danger message" id="alert">
    <ul class="mb-0">
      <?php foreach ($errors as $error): ?>
        <li><?= esc($error) ?></li>
      <?php endforeach ?>
    </ul>
  </div>
<?php endif ?>

<?= $this->section('script') ?>

<script>
// set flashdata auto hide
  setTimeout(function () {
    $('.message').fadeTo(500, 0).slideUp(500, function () {
      $(this).remove();
    });
  }, 3000);

</script>
<?= $this->endSection() ?>