<ul class="nav nav-tabs mb-4" id="riwayatTabs" role="tablist">
  <?php
    $tabs = [
      ['id' => 'sk', 'label' => '📄 SK'],
      ['id' => 'pendidikan', 'label' => '🎓 Pendidikan'],
      ['id' => 'pelatihan', 'label' => '📚 Pelatihan'],
      ['id' => 'cuti', 'label' => '📝 Cuti'],
      ['id' => 'berkas', 'label' => '📎 Berkas Lain'],
    ];
    foreach ($tabs as $i => $t):
  ?>
    <li class="nav-item" role="presentation">
      <button class="nav-link <?= $i === 0 ? 'active' : '' ?>" id="<?= $t['id'] ?>-tab"
              data-bs-toggle="tab" data-bs-target="#tab-<?= $t['id'] ?>"
              type="button" role="tab"><?= $t['label'] ?></button>
    </li>
  <?php endforeach ?>
</ul>

<div class="tab-content" id="riwayatTabsContent">
  <!-- isi semua tab SK, pendidikan, pelatihan, cuti, berkas -->
</div>
