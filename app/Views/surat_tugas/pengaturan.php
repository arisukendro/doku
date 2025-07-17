<?= $this->extend('layout/master') ?>
<?= $this->section('content') ?>
<?= view('layout/flash') ?>

<a href="<?= site_url('surattugas') ?>" class="btn btn-secondary mb-3">
  <i class="bi bi-arrow-left-circle"></i> Kembali ke Daftar 
</a>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="me-auto mb-0">⚙️ Pengaturan Surat Tugas</h4>
</div>

<div class="bg-light p-4 rounded">
  <form action="<?= site_url('pengaturan-surattugas/simpan') ?>" method="post">
    <?= csrf_field() ?>

    <?php
      function selectPegawai($name, $pegawai, $selectedId) {
        echo "<select name='$name' class='form-select select2'>";
        echo "<option value=''>- Pilih Pegawai -</option>";
        foreach ($pegawai as $p) {
          $selected = ($p['id'] == $selectedId) ? 'selected' : '';
          echo "<option value='{$p['id']}' $selected>{$p['nama']}</option>";
        }
        echo "</select>";
      }
    ?>

    <!-- Ketua -->
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Ketua</label>
        <?php selectPegawai('ketua_id', $pegawai_komisioner, $pengaturan['ketua_id'] ?? null); ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Plt Ketua</label>
        <?php selectPegawai('plt_ketua_id', $pegawai_komisioner, $pengaturan['plt_ketua_id'] ?? null); ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Plh Ketua</label>
        <?php selectPegawai('plh_ketua_id', $pegawai_komisioner, $pengaturan['plh_ketua_id'] ?? null); ?>
      </div>
    </div>

    <!-- Sekretaris -->
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Sekretaris</label>
        <?php selectPegawai('sekretaris_id', $pegawai_sekretariat, $pengaturan['sekretaris_id'] ?? null); ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Plt Sekretaris</label>
        <?php selectPegawai('plt_sekretaris_id', $pegawai_sekretariat, $pengaturan['plt_sekretaris_id'] ?? null); ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Plh Sekretaris</label>
        <?php selectPegawai('plh_sekretaris_id', $pegawai_sekretariat, $pengaturan['plh_sekretaris_id'] ?? null); ?>
      </div>
    </div>

    <!-- PPKOM -->
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Pejabat Pembuat Komitmen (PPKOM)</label>
        <?php selectPegawai('ppkom_id', $pegawai_sekretariat, $pengaturan['ppkom_id'] ?? null); ?>
      </div>
    </div>

    <!-- Bendahara -->
    <div class="row mb-3">
      <div class="col-md-4">
        <label class="form-label">Bendahara APBN</label>
        <?php selectPegawai('bendahara_apbn_id', $pegawai_sekretariat, $pengaturan['bendahara_apbn_id'] ?? null); ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Bendahara Pilgub</label>
        <?php selectPegawai('bendahara_pilgub_id', $pegawai_sekretariat, $pengaturan['bendahara_pilgub_id'] ?? null); ?>
      </div>
      <div class="col-md-4">
        <label class="form-label">Bendahara Pilbup</label>
        <?php selectPegawai('bendahara_pilbup_id', $pegawai_sekretariat, $pengaturan['bendahara_pilbup_id'] ?? null); ?>
      </div>
    </div>
    <hr>
    <!-- pengaturan  -->
     <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Kode Surat Tugas Ketua</label>
        <input type="text" class="form-control" name="kode_st_ketua"
              value="<?= esc($pengaturan['kode_st_ketua'] ?? '') ?>" placeholder="Contoh: 090/ST/KPU">
      </div>
      <div class="col-md-6">
        <label class="form-label">Kode Surat Tugas Sekretaris</label>
        <input type="text" class="form-control" name="kode_st_sekretaris"
              value="<?= esc($pengaturan['kode_st_sekretaris'] ?? '') ?>" placeholder="Contoh: 091/ST/SEK">
      </div>
    </div>

    <div class="mb-3 form-check">
      <input type="checkbox" class="form-check-input" id="romawiCheck" name="tampilkan_bulan_romawi" value="1"
            <?= !empty($pengaturan['tampilkan_bulan_romawi']) ? 'checked' : '' ?>>
      <label class="form-check-label" for="romawiCheck">Tampilkan bulan dalam format Romawi</label>
    </div>


    <div class="text-end mt-4">
      <button class="btn btn-primary" type="submit">
        <i class="bi bi-save"></i> Simpan
      </button>
    </div>
  </form>
</div>

<?= $this->endSection() ?>
