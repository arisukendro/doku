<?= $this->extend('Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="page-header mb-3 d-flex justify-content-between align-items-center">
    <h5 class="mb-0">📄 Detail Cuti Pegawai</h5>

    <?php if (($cuti['status'] ?? '') === 'disetujui'): ?>
        <a href="<?= site_url('admin/cuti/cetak/' . $cuti['id']) ?>"
           target="_blank"
           class="btn btn-sm btn-success">
            <i class="bi bi-printer"></i> Cetak
        </a>
    <?php endif; ?>
</div>

<!-- =======================
 INFORMASI PEGAWAI
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        🧑‍💼 Data Pegawai
    </div>

    <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            <tr>
                <td width="180">Nama</td>
                <td>: <strong><?= esc($pegawai['nama']) ?></strong></td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>: <?= esc($pegawai['nip'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>: <?= esc($jabatan['nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Unit Kerja</td>
                <td>: <?= esc($unit['nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Masa Kerja</td>
                <td>: <?= esc($cuti['masa_kerja'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>: <?= esc($cuti['no_hp'] ?? '-') ?></td>
            </tr>
        </table>
    </div>
</div>

<!-- =======================
 INFORMASI CUTI
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        📆 Informasi Cuti
    </div>

    <div class="card-body">
        <table class="table table-sm table-borderless mb-0">
            <tr>
                <td width="180">Jenis Cuti</td>
                <td>: <?= esc($jenis['nama'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:
                    <?= tanggal_indonesia($cuti['tanggal_mulai']) ?>
                    s/d
                    <?= tanggal_indonesia($cuti['tanggal_selesai']) ?>
                </td>
            </tr>
            <tr>
                <td>Lama Cuti</td>
                <td>: <?= esc($cuti['lama_cuti']) ?> hari</td>
            </tr>
            <tr>
                <td>Alamat Selama Cuti</td>
                <td>: <?= esc($cuti['alamat_selama_cuti'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Alasan</td>
                <td>: <?= esc($cuti['alasan_cuti'] ?? '-') ?></td>
            </tr>
            <tr>
                <td>Status</td>
                <td>
                    <span class="badge bg-secondary">
                        <?= ucfirst(str_replace('_', ' ', $cuti['status'])) ?>
                    </span>
                </td>
            </tr>
        </table>
    </div>
</div>

<!-- =======================
 LAMPIRAN CUTI
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        📎 Lampiran
    </div>

    <div class="card-body">
        <?php if (!empty($cuti['berkas_lampiran'])): ?>
            <?php $lampiranUrl = str_starts_with($cuti['berkas_lampiran'], 'cuti/') ? base_url('uploads/' . $cuti['berkas_lampiran']) : base_url('uploads/cuti/' . $cuti['berkas_lampiran']); ?>
            <a href="<?= $lampiranUrl ?>"
               target="_blank"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye"></i> Lihat Lampiran
            </a>
        <?php else: ?>
            <div class="text-muted fst-italic">
                Tidak ada lampiran
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- =======================
     STATUS PERSETUJUAN
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        🧾 Status Persetujuan
    </div>

    <div class="card-body p-0">
        <table class="table table-sm table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th width="120">Level</th>
                    <th>Pejabat</th>
                    <th>Jabatan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>

                <!-- LEVEL 1 -->
                <tr>
                    <td>Level 1</td>
                    <td><?= esc($approvalLv1['nama_approver'] ?? '-') ?></td>
                    <td><?= esc($approvalLv1['jabatan_approver'] ?? '-') ?></td>
                    <td>
                        <?php if (!empty($approvalLv1['status'])): ?>
                            <span class="badge bg-<?= $approvalLv1['status'] === 'disetujui' ? 'success' : 'secondary' ?>">
                                <?= ucfirst(str_replace('_',' ', $approvalLv1['status'])) ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning">Menunggu</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($approvalLv1['keterangan'] ?? '-') ?></td>
                </tr>

                <!-- LEVEL 2 -->
                <tr>
                    <td>Level 2</td>
                    <td><?= esc($approvalLv2['nama_approver'] ?? '-') ?></td>
                    <td><?= esc($approvalLv2['jabatan_approver'] ?? '-') ?></td>
                    <td>
                        <?php if (!empty($approvalLv2['status'])): ?>
                            <span class="badge bg-<?= $approvalLv2['status'] === 'disetujui' ? 'success' : 'secondary' ?>">
                                <?= ucfirst(str_replace('_',' ', $approvalLv2['status'])) ?>
                            </span>
                        <?php else: ?>
                            <span class="badge bg-warning">Menunggu</span>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($approvalLv2['keterangan'] ?? '-') ?></td>
                </tr>

            </tbody>
        </table>
    </div>
</div>

<!-- =======================
 SISA CUTI
======================= -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-light fw-bold">
        📊 Sisa Hak Cuti
    </div>

    <div class="card-body">
        <div class="row">
            <?php foreach ($sisaCuti as $row): ?>
                <div class="col-md-4 mb-2">
                    <div class="border rounded p-2 text-center">
                        <div class="small text-muted">Tahun <?= esc($row['tahun']) ?></div>
                        <div class="fw-bold fs-5"><?= esc($row['sisa']) ?> hari</div>
                        <div class="small text-muted">
                            Terpakai <?= esc($row['terpakai']) ?> /
                            Hak <?= esc($row['hak']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach ?>
        </div>
    </div>
</div>

<div class="text-end">
    <a href="<?= site_url('admin/cuti') ?>" class="btn btn-secondary">
        Kembali
    </a>
</div>

<?= $this->endSection() ?>
