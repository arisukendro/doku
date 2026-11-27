<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<?php
    $isEdit = !empty($data['id']);
    $hariMap = [
        'monday' => 'Senin',
        'tuesday' => 'Selasa',
        'wednesday' => 'Rabu',
        'thursday' => 'Kamis',
        'friday' => 'Jumat',
        'saturday' => 'Sabtu',
        'sunday' => 'Minggu',
    ];
    $hariAlias = [
        'monday' => 'monday', 'senin' => 'monday', 'sen' => 'monday',
        'tuesday' => 'tuesday', 'selasa' => 'tuesday', 'sel' => 'tuesday',
        'wednesday' => 'wednesday', 'rabu' => 'wednesday', 'rab' => 'wednesday',
        'thursday' => 'thursday', 'kamis' => 'thursday', 'kam' => 'thursday',
        'friday' => 'friday', 'jumat' => 'friday', "jum'at" => 'friday', 'jumat.' => 'friday', 'jum' => 'friday',
        'saturday' => 'saturday', 'sabtu' => 'saturday', 'sab' => 'saturday',
        'sunday' => 'sunday', 'minggu' => 'sunday', 'min' => 'sunday',
    ];

    $rawHariInput = old('hari_aktif');
    if ($rawHariInput === null || $rawHariInput === '') {
        $rawHariInput = $data['hari_khusus'] ?? '';
    }
    if (!is_array($rawHariInput)) {
        $rawHariInput = preg_split('/[,\|;]+/', (string) $rawHariInput);
    }

    $selectedHari = [];
    foreach ((array) $rawHariInput as $hariItem) {
        $hariKey = strtolower(trim((string) $hariItem));
        $hariKey = trim($hariKey, "[]\"' ");
        if ($hariKey === '') {
            continue;
        }
        if (isset($hariAlias[$hariKey])) {
            $selectedHari[] = $hariAlias[$hariKey];
        }
    }
    $selectedHari = array_values(array_unique($selectedHari));
?>

<div class=" mt-3">
    <div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f8fffa 0%, #edf8ff 100%);">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <div class="text-uppercase small fw-semibold text-success mb-1">Master Absensi</div>
                    <h4 class="mb-1">
                        <i class="bi bi-clock-history"></i> <?= esc($title) ?>
                    </h4>
                    <div class="text-muted">
                        Lengkapi jam kerja, toleransi, prioritas, dan hari aktif shift.
                    </div>
                </div>
                <div>
                    <a href="<?= site_url('admin/shift') ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php if(session('error')): ?>
        <div class="alert alert-warning">
            <?= esc(session('error')) ?>
        </div>
    <?php endif ?>

    <?php if(session('errors')): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach(session('errors') as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold"><?= esc($title) ?></div>
        <div class="card-body">

            <form action="<?= $action ?>" method="post">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-7">
                        <label class="form-label">Nama Shift</label>
                        <input type="text" name="nama_shift" class="form-control"
                            value="<?= old('nama_shift', $data['nama_shift'] ?? '') ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Prioritas</label>
                        <input type="number" min="0" name="prioritas" class="form-control"
                            value="<?= old('prioritas', $data['prioritas'] ?? '') ?>">
                        <div class="form-text">Semakin tinggi, semakin diutamakan.</div>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Lintas Hari</label>
                        <select name="lintas_hari" class="form-select">
                            <option value="0" <?= old('lintas_hari', $data['lintas_hari'] ?? '') == 0 ? 'selected' : '' ?>>Tidak</option>
                            <option value="1" <?= old('lintas_hari', $data['lintas_hari'] ?? '') == 1 ? 'selected' : '' ?>>Ya</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mt-1">
                    <div class="col-lg-6">
                        <div class="card border">
                            <div class="card-header bg-light fw-semibold py-2">Pengaturan Masuk</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Jam Masuk</label>
                                    <input type="time" name="jam_masuk" class="form-control"
                                        value="<?= old('jam_masuk', $data['jam_masuk'] ?? '') ?>">
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Toleransi Masuk (menit)</label>
                                    <input type="number" name="toleransi_masuk" class="form-control"
                                        value="<?= old('toleransi_masuk', $data['toleransi_masuk'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card border">
                            <div class="card-header bg-light fw-semibold py-2">Pengaturan Pulang</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Jam Pulang</label>
                                    <input type="time" name="jam_pulang" class="form-control"
                                        value="<?= old('jam_pulang', $data['jam_pulang'] ?? '') ?>">
                                </div>
                                <div class="mb-0">
                                    <label class="form-label">Toleransi Pulang (menit)</label>
                                    <input type="number" name="toleransi_pulang" class="form-control"
                                        value="<?= old('toleransi_pulang', $data['toleransi_pulang'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border mt-3 mb-3">
                    <div class="card-header bg-light fw-semibold py-2">Hari Aktif</div>
                    <div class="card-body">
                        <div class="row g-2">
                            <?php foreach ($hariMap as $key => $label): ?>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <label for="hari-<?= $key ?>" class="border rounded px-3 py-2 d-flex align-items-center gap-2 w-100">
                                        <input class="form-check-input m-0" type="checkbox" name="hari_aktif[]" id="hari-<?= $key ?>" value="<?= $key ?>"
                                            <?= in_array($key, $selectedHari, true) ? 'checked' : '' ?>>
                                        <span><?= $label ?></span>
                                    </label>
                                </div>
                            <?php endforeach ?>
                        </div>
                        <div class="form-text mt-2">Pilih hari kerja yang berlaku untuk shift ini.</div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control"><?= old('keterangan', $data['keterangan'] ?? '') ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">
                        <i class="bi bi-save"></i> <?= $isEdit ? 'Update Shift' : 'Simpan Shift' ?>
                    </button>
                    <a href="<?= site_url('admin/shift') ?>" class="btn btn-secondary">Kembali</a>
                </div>
            </form>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
