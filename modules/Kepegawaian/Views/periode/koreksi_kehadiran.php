<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<h4 class="mb-3">Koreksi Rekap Kehadiran</h4>

<div class="card">
    <div class="card-body">

        <!-- =====================
             IDENTITAS
        ====================== -->
        <div class="mb-3">
            <strong>Nama Pegawai</strong><br>
            <?= esc($rekap['nama'] ?? '-') ?>
        </div>

        <div class="mb-3">
            <strong>Periode</strong><br>
            <?= esc($rekap['periode_label'] ?? '-') ?>
        </div>

        <div class="mb-3">
            <strong>Hari Kerja (Tetap)</strong><br>
            <?= esc($rekap['hari_kerja']) ?> hari
        </div>

        <div class="alert alert-info">
            <small>
                <strong>Catatan:</strong><br>
                Hadir + Cuti + Alpa + SPD Luar <b>harus sama</b> dengan Hari Kerja.<br>
                SPD Dalam tidak mempengaruhi perhitungan.
            </small>
        </div>


        <form method="post" action="<?= site_url('admin/periode-penggajian/monitoring/' .$rekap['periode_id'] . '/kehadiran/koreksi/' .$rekap['id']
            ) ?>">


            <?= csrf_field() ?>

            <!-- =====================
                 KEHADIRAN
            ====================== -->
            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">Hadir Kantor</label>
                    <input type="number" min="0" step="1"
                           name="hadir_kantor"
                           class="form-control"
                           value="<?= esc($rekap['hadir_kantor']) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Cuti</label>
                    <input type="number" min="0" step="1"
                           name="cuti"
                           class="form-control"
                           value="<?= esc($rekap['cuti']) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Alpa</label>
                    <input type="number" min="0" step="1"
                           name="alpa"
                           class="form-control"
                           value="<?= esc($rekap['alpa']) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">SPD Dalam</label>
                    <input type="text"
                           name="spd_dalam"
                           class="form-control"
                           value="<?= esc($rekap['spd_dalam']) ?>" disabled>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">SPD Luar</label>
                    <input type="text"
                           name="spd_luar"
                           class="form-control"
                           value="<?= esc($rekap['spd_luar']) ?>" disabled>
                </div>
              

            </div>

           

            <!-- =====================
                 CATATAN
            ====================== -->
            <div class="mb-3">
                <label class="form-label">Catatan Koreksi</label>
                <textarea name="catatan"
                          class="form-control"
                          rows="3"><?= esc($rekap['catatan'] ?? '') ?></textarea>
            </div>

            <!-- =====================
                 AKSI
            ====================== -->
            <button type="submit" class="btn btn-primary">
                Simpan Koreksi
            </button>

            <a href="<?= site_url('admin/periode-penggajian/monitoring/'.$rekap['periode_id'].'/kehadiran') ?>"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

<?= $this->endSection() ?>
