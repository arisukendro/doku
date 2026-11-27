<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>


<div class="page-header d-flex justify-content-between align-items-center">
    <nav style="--bs-breadcrumb-divider: url(&#34;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8'%3E%3Cpath d='M2.5 0L1 1.5 3.5 4 1 6.5 2.5 8l4-4-4-4z' fill='currentColor'/%3E%3C/svg%3E&#34;);" aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/"><i class="bi bi-house-fill"></i></a></li>
        <li class="breadcrumb-item active" aria-current="page">Riwayat Absen</li>
      </ol>
    </nav>
    
</div>

<div class="container py-3">

    <!-- Filter -->
    <div class="content-inner mb-3"> 

    <form method="get" class="row g-2 mb-4">
        <div class="col-md-4">
            <label>Bulan</label>
            <select name="bulan" class="form-control">
                <?php foreach ($bulanList as $key => $bl): ?>
                    <option value="<?= $key ?>" <?= ($bulan == $key ? 'selected' : '') ?>>
                        <?= $bl ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label>Tahun</label>
            <select name="tahun" class="form-control">
                <?php foreach ($tahunList as $th): ?>
                    <option value="<?= $th ?>" <?= ($tahun == $th ? 'selected' : '') ?>>
                        <?= $th ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary px-4">Tampilkan</button>
        </div>
    </form>
    </div>

    <div class="table-responsive bg-white rounded shadow-sm p-3">

        <!-- Tabel Riwayat -->
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th >Hari, Tanggal</th>
                    <th >Tipe</th>
                    <th>Waktu</th>
                    <th>Telat Masuk <div class="text-sm text-muted">(menit)</div></th>
                    <th>Pulang Cepat<div class="text-sm text-muted">(menit)</div></th>
                    <th>Jarak <div class="text-sm text-muted">(meter)</div></th>
                    <th>Selfie</th>
                </tr>
            </thead>

            <tbody>
                <?php if (empty($absensi)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-3">Tidak ada data absensi</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($absensi as $a): ?>
                    <tr>
                        <td><?= hari_tanggal($a['tanggal']) ?></td>
                        <td>
                            <span class="badge bg-<?= $a['tipe']=='masuk'?'success':'danger' ?>">
                                <?= strtoupper($a['tipe']) ?>
                            </span>
                        </td>
                        <td><?= $a['jam'] ?></td>
                        <td><?= $a['menit_telat'] ?></td>
                        <td><?= $a['menit_pulang_cepat'] ?></td>
                        <td><?= $a['jarak'] ?> m</td>
                        <td>
                            <?php if ($a['selfie']): ?>
                                <a href="<?= base_url($a['selfie']) ?>" target="_blank">
                                    <img src="<?= base_url($a['selfie']) ?>" height="40" class="rounded border">
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
            

        <!-- Pagination -->
        <div class="mt-3 d-flex justify-content-between">
            <div>
                <?php for ($i=1; $i <= $pagination['pages']; $i++): ?>
                    <a href="?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>&page=<?= $i ?>"
                    class="btn btn-sm <?= ($i==$pagination['page'] ? 'btn-primary' : 'btn-outline-primary') ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>

            <div>
                Halaman <?= $pagination['page'] ?> dari <?= $pagination['pages'] ?>
            </div>

        </div>

    </div>
</div>

<?= $this->endSection() ?>
