<?= $this->extend('\Modules\Core\Views\layout\master') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm mb-3" style="background: linear-gradient(120deg, #f8fbff 0%, #eef6ff 100%);">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <div class="text-uppercase small fw-semibold text-primary mb-1">Master Penggajian</div>
        <h4 class="mb-1">
          <i class="bi bi-cash-coin"></i> Data Tunjangan Pegawai
        </h4>
        <div class="text-muted">
          Dasar perhitungan TUKIN/Uang Makan untuk setiap periode penggajian.
        </div>
      </div>
      <div class="d-flex gap-2 flex-wrap ms-auto">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalForm">
          <i class="bi bi-plus-circle"></i> Tambah Tunjangan
        </button>
      </div>
    </div>
    <div class="mt-3 px-3 py-2 bg-body-tertiary rounded border small text-body-secondary">
      <i class="bi bi-info-circle-fill text-primary me-1"></i>
      Data tunjangan ini menjadi dasar dari perhitungan Tunjangan Kinerja (TUKIN) pada setiap periode penggajian.
    </div>
  </div>
</div>

<!-- ================= FILTER ================= -->
<form method="get" class="row g-2 mb-3 align-items-end">
  <div class="col-md-4">
    <label class="form-label mb-1">Pegawai</label>
    <select name="pegawai_id" class="form-select select2">
      <option value="">-- Semua Pegawai --</option>
      <?php foreach (($pegawaiList ?? []) as $p): ?>
        <option value="<?= $p['id'] ?>"
          <?= ($pegawaiId ?? '') == $p['id'] ? 'selected' : '' ?>>
          <?= esc($p['nama']) ?> — <?= esc($p['unit_kerja'] ?? '') ?>
        </option>
      <?php endforeach ?>
    </select>
  </div>

  <div class="col-md-4 d-flex gap-2">
    <button class="btn btn-outline-primary">
      🔍 Filter
    </button>
    <a href="<?= site_url('admin/data-tunjangan') ?>"
       class="btn btn-outline-secondary">
      Reset
    </a>
  </div>
</form>
<!-- =============== END FILTER =============== -->

<!-- Tabel -->
<div class="table-responsive bg-light rounded p-3 shadow-sm">
  <table class="table table-striped table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>#</th>
        <th>Nama Pegawai</th>
        <th>Kelas Jabatan</th>
        <th>Pokok Tukin</th>
        <th>Tunjangan Prestasi</th>
        <th>Uang Makan / Hari</th>
        <th>Pajak (%)</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
        $no = 1 + ($pager->getCurrentPage('tunjangan') - 1) * $pager->getPerPage('tunjangan');
      ?>
      <?php if (!empty($tunjangan)): ?>
        <?php foreach ($tunjangan as $t): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <div class="fw-semibold"><?= esc($t['nama']) ?></div>
              <div class="small text-muted"><?= esc($t['unit_kerja'] ?? '-') ?></div>
            </td>
            <td>
              <div class="fw-semibold">Kelas <?= esc($t['kelas_jabatan']) ?></div>
              <?php if (!empty($t['is_plt'])): ?>
                <div class="mt-1">
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:0.75rem;">
                    <i class="bi bi-person-badge"></i> Plt <?= esc(ucfirst($t['plt_tipe'] ?? '')) ?> (Kls <?= esc($t['plt_kelas_jabatan'] ?? '-') ?>)
                  </span>
                </div>
              <?php endif; ?>
              <?php if (!empty($t['status_tugas_belajar']) && $t['status_tugas_belajar'] !== 'none'): ?>
                <div class="mt-1">
                  <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size:0.75rem;">
                    <i class="bi bi-mortarboard"></i> Tubel: <?= esc($t['status_tugas_belajar'] === 'sepenuh_waktu' ? 'Sepenuh Waktu (80%)' : 'Perpanjangan (50%)') ?>
                  </span>
                </div>
              <?php endif; ?>
            </td>
            <td>Rp <?= number_format($t['pokok_tukin'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($t['tunjangan_prestasi'], 0, ',', '.') ?></td>
            <td>Rp <?= number_format($t['uang_makan_perhari'], 0, ',', '.') ?></td>
            <td><?= number_format((float) ($t['pajak_persen'] ?? 0), 2, ',', '.') ?></td>
            <td>
              <button
                type="button"
                class="btn btn-sm btn-outline-info btn-lihat-riwayat"
                data-pegawai-id="<?= $t['pegawai_id'] ?>"
                data-nama="<?= esc($t['nama']) ?>"
                title="Lihat Riwayat TMT"
              >
                <i class="bi bi-clock-history"></i>
              </button>

              <button
                class="btn btn-sm btn-outline-warning"
                data-bs-toggle="modal"
                data-bs-target="#modalForm"
                data-id="<?= $t['id'] ?>"
                data-pegawai="<?= $t['pegawai_id'] ?>"
                data-pegawai-nama="<?= esc($t['nama']) ?>"
                data-kelas="<?= $t['kelas_jabatan'] ?>"
                data-pokok="<?= $t['pokok_tukin'] ?>"
                data-prestasi="<?= $t['tunjangan_prestasi'] ?>"
                data-is-plt="<?= (int) ($t['is_plt'] ?? 0) ?>"
                data-plt-tipe="<?= esc($t['plt_tipe'] ?? 'none') ?>"
                data-plt-kelas="<?= esc($t['plt_kelas_jabatan'] ?? '') ?>"
                data-tubel="<?= esc($t['status_tugas_belajar'] ?? 'none') ?>"
                data-makan="<?= $t['uang_makan_perhari'] ?>"
                data-pajak="<?= $t['pajak_persen'] ?? 0 ?>"
              >
                <i class="bi bi-pencil"></i>
              </button>

              <button
                class="btn btn-sm btn-outline-danger"
                data-bs-toggle="modal"
                data-bs-target="#modalDelete"
                data-id="<?= $t['id'] ?>"
                data-nama="<?= esc($t['nama']) ?>"
              >
                <i class="bi bi-trash"></i>
              </button>
            </td>
          </tr>
        <?php endforeach ?>
      <?php else: ?>
        <tr>
          <td colspan="8" class="text-center text-muted">
            Tidak ada data tunjangan
          </td>
        </tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<div class="mt-3">
  <?= $pager->links('tunjangan', 'bootstrap') ?>
</div>

<!-- ================= MODAL FORM ================= -->
<div class="modal fade" id="modalForm" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" action="<?= site_url('admin/data-tunjangan/store') ?>" class="modal-content">
      <?= csrf_field() ?>
      <input type="hidden" name="id" id="tunjangan-id">

      <div class="modal-header">
        <h5 class="modal-title">Form Tunjangan Pegawai</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="mb-3" id="tunjangan-pegawai-select-wrap">
          <label class="form-label">Pegawai</label>
          <select name="pegawai_id" id="tunjangan-pegawai" class="form-select select2" required>
            <option value="">- Pilih Pegawai -</option>
            <?php foreach (($pegawaiList ?? []) as $p): ?>
              <option value="<?= $p['id'] ?>">
                <?= esc($p['nama']) ?> — <?= esc($p['unit_kerja'] ?? '') ?>
              </option>
            <?php endforeach ?>
          </select>
        </div>

        <div class="mb-3" id="tunjangan-pegawai-readonly-wrap" style="display:none;">
          <label class="form-label">Pegawai</label>
          <input type="text" id="tunjangan-pegawai-readonly" class="form-control" readonly>
          <input type="hidden" id="tunjangan-pegawai-hidden">
        </div>

        <div class="mb-3">
          <label class="form-label">Kelas Jabatan <span class="text-danger">*</span></label>
          <select id="select-kelas-preset" class="form-select mb-2">
            <option value="">-- Pilih Kelas Standar KPU (Juknis No. 1090/2025) --</option>
            <?php foreach (($kelasJabatanMap ?? []) as $kls => $nom): ?>
              <option value="<?= $kls ?>" data-nominal="<?= $nom ?>">
                Kelas <?= $kls ?> — Rp <?= number_format($nom, 0, ',', '.') ?> / bulan
              </option>
            <?php endforeach; ?>
          </select>
          <input type="number" name="kelas_jabatan" id="tunjangan-kelas"
                 class="form-control" min="1" max="17" placeholder="Nomor Kelas Jabatan (1-17)" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Pokok Tunjangan Kinerja (Rp) <span class="text-danger">*</span></label>
          <input type="number" name="pokok_tukin" id="tunjangan-pokok"
                 class="form-control" min="0" required>
          <div class="form-text small text-muted">Sesuai Tabel 1 Lampiran Keputusan Sekjen KPU No. 1090 Tahun 2025.</div>
        </div>

        <div class="mb-3">
          <label class="form-label">Tunjangan Prestasi (Bobot 50%)</label>
          <input type="number" name="tunjangan_prestasi" id="tunjangan-prestasi"
                 class="form-control" min="0" required readonly style="background-color: #f8f9fa;">
          <div class="form-text small text-muted">Otomatis terhitung 50% dari Pokok Tukin (Komposisi 50% TKH + 50% TPK).</div>
        </div>

        <!-- Penyesuaian Pelaksana Tugas (Plt.) Sesuai Juknis Bab II B.1.d - f -->
        <div class="card border p-3 mb-3 bg-light">
          <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" name="is_plt" value="1" id="tunjangan-is-plt">
            <label class="form-check-label fw-semibold" for="tunjangan-is-plt">
              Merangkap sebagai Pelaksana Tugas (Plt.)
            </label>
          </div>
          <div id="wrap-plt-options" style="display: none;">
            <div class="row g-2">
              <div class="col-md-6 mb-2">
                <label class="form-label small fw-semibold">Jenis Rangkap Plt</label>
                <select name="plt_tipe" id="tunjangan-plt-tipe" class="form-select form-select-sm">
                  <option value="setingkat">Setingkat (+20% Tukin Jabatan Dirangkap)</option>
                  <option value="diatas">1 Tingkat di Atas (Terima Tukin Jabatan Dirangkap)</option>
                  <option value="dibawah">1 Tingkat di Bawah (+20% Tukin Jabatan Dirangkap)</option>
                </select>
              </div>
              <div class="col-md-6 mb-2">
                <label class="form-label small fw-semibold">Kelas Jabatan Plt</label>
                <select name="plt_kelas_jabatan" id="tunjangan-plt-kelas" class="form-select form-select-sm">
                  <option value="">-- Pilih Kelas Plt --</option>
                  <?php foreach (($kelasJabatanMap ?? []) as $kls => $nom): ?>
                    <option value="<?= $kls ?>">Kelas <?= $kls ?> (Rp <?= number_format($nom, 0, ',', '.') ?>)</option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Penyesuaian Tugas Belajar Sesuai Juknis Bab II B.4.e.1.d -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Status Tugas Belajar</label>
          <select name="status_tugas_belajar" id="tunjangan-tubel" class="form-select">
            <option value="none">Bukan Tugas Belajar (Pegawai Aktif Normal)</option>
            <option value="sepenuh_waktu">Tugas Belajar Sepenuh Waktu (80% dari Tukin)</option>
            <option value="perpanjangan">Perpanjangan Masa Tugas Belajar (50% dari Tukin)</option>
          </select>
          <div class="form-text small text-muted">Sesuai Keputusan Tugas Belajar Sekretaris Jenderal KPU.</div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">TMT Mulai <span class="text-danger">*</span></label>
            <input type="date" name="tmt_mulai" id="tunjangan-tmt" class="form-control" value="<?= date('Y-m-01') ?>" required>
            <div class="form-text small text-muted">Tanggal mulai berlakunya nominal ini (misal: tanggal 1).</div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Nomor SK (Opsional)</label>
            <input type="text" name="no_sk" id="tunjangan-sk" class="form-control" placeholder="No SK Pengangkatan/Kenaikan">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Keterangan (Opsional)</label>
          <input type="text" name="keterangan" id="tunjangan-keterangan" class="form-control" placeholder="Contoh: Kenaikan Jabatan / Pangkat">
        </div>

        <div class="mb-3">
          <label class="form-label">Uang Makan / Hari</label>
          <input type="number" name="uang_makan_perhari" id="tunjangan-makan"
                 class="form-control" min="0" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Pajak (%)</label>
          <input type="number" name="pajak_persen" id="tunjangan-pajak"
                 class="form-control" min="0" max="100" step="0.01" required>
        </div>
      </div>

      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">
          💾 Simpan
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ================= MODAL DELETE ================= -->
<div class="modal fade" id="modalDelete" tabindex="-1">
  <div class="modal-dialog">
    <form method="post" id="formDelete" class="modal-content">
      <?= csrf_field() ?>
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>Apakah Anda yakin ingin menghapus tunjangan pegawai berikut?</p>
        <div class="alert alert-light border text-center">
          <strong id="delete-nama">-</strong>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger">Hapus</button>
      </div>
    </form>
  </div>
</div>

<!-- ================= MODAL RIWAYAT TMT ================= -->
<div class="modal fade" id="modalRiwayat" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-clock-history text-primary"></i> Riwayat TMT & Tunjangan: <span id="riwayat-pegawai-nama" class="fw-bold"></span>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div id="riwayat-loading" class="text-center py-4 text-muted">
          <div class="spinner-border spinner-border-sm text-primary" role="status"></div> Memuat data riwayat...
        </div>
        <div class="table-responsive" id="riwayat-table-wrap" style="display:none;">
          <table class="table table-sm table-bordered table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>TMT Mulai</th>
                <th>TMT Selesai</th>
                <th>Kls</th>
                <th>Pokok Tukin</th>
                <th>No SK</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th width="60">Aksi</th>
              </tr>
            </thead>
            <tbody id="riwayat-tbody"></tbody>
          </table>
        </div>
        <div id="riwayat-empty" class="alert alert-light border text-center text-muted" style="display:none;">
          Belum ada riwayat TMT untuk pegawai ini.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
  // Handle Lihat Riwayat
  document.querySelectorAll('.btn-lihat-riwayat').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const pegawaiId = this.getAttribute('data-pegawai-id');
      const nama = this.getAttribute('data-nama');

      document.getElementById('riwayat-pegawai-nama').textContent = nama;
      const loading = document.getElementById('riwayat-loading');
      const tableWrap = document.getElementById('riwayat-table-wrap');
      const tbody = document.getElementById('riwayat-tbody');
      const emptyAlert = document.getElementById('riwayat-empty');

      loading.style.display = '';
      tableWrap.style.display = 'none';
      emptyAlert.style.display = 'none';
      tbody.innerHTML = '';

      const modalRiwayatEl = new bootstrap.Modal(document.getElementById('modalRiwayat'));
      modalRiwayatEl.show();

      fetch('<?= site_url('admin/data-tunjangan/riwayat') ?>/' + pegawaiId)
        .then(res => res.json())
        .then(res => {
          loading.style.display = 'none';
          if (!res.data || res.data.length === 0) {
            emptyAlert.style.display = '';
            return;
          }

          tableWrap.style.display = '';
          tbody.innerHTML = res.data.map(function (row) {
            const isAktif = row.is_aktif == 1;
            const badge = isAktif 
              ? '<span class="badge bg-success">Aktif</span>' 
              : '<span class="badge bg-secondary">Riwayat</span>';
            const selesai = row.tmt_selesai ? row.tmt_selesai : '<span class="text-muted">Sekarang</span>';
            const pokok = new Intl.NumberFormat('id-ID').format(row.pokok_tukin);
            const deleteUrl = '<?= site_url('admin/data-tunjangan/riwayat/delete') ?>/' + row.id;

            return `
              <tr>
                <td><code>${row.tmt_mulai}</code></td>
                <td><code>${selesai}</code></td>
                <td>${row.kelas_jabatan}</td>
                <td>Rp ${pokok}</td>
                <td><small>${row.no_sk || '-'}</small></td>
                <td><small>${row.keterangan || '-'}</small></td>
                <td>${badge}</td>
                <td>
                  <form method="post" action="${deleteUrl}" onsubmit="return confirm('Hapus entri riwayat ini?');">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-danger py-0 px-1" title="Hapus"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            `;
          }).join('');
        })
        .catch(err => {
          loading.style.display = 'none';
          emptyAlert.textContent = 'Gagal memuat riwayat.';
          emptyAlert.style.display = '';
        });
    });
  });
  // Modal Add/Edit
  const modalForm = document.getElementById('modalForm');
  modalForm.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;

    const id        = button.getAttribute('data-id');
    const pegawai   = button.getAttribute('data-pegawai');
    const pegawaiNama = button.getAttribute('data-pegawai-nama');
    const kelas     = button.getAttribute('data-kelas');
    const pokok     = button.getAttribute('data-pokok');
    const prestasi  = button.getAttribute('data-prestasi');
    const isPlt     = button.getAttribute('data-is-plt') === '1';
    const pltTipe   = button.getAttribute('data-plt-tipe') || 'setingkat';
    const pltKelas  = button.getAttribute('data-plt-kelas') || '';
    const tubel     = button.getAttribute('data-tubel') || 'none';
    const makan     = button.getAttribute('data-makan');
    const pajak     = button.getAttribute('data-pajak');

    const isEdit = !!id;
    modalForm.dataset.pegawaiId = pegawai || '';

    const pegawaiSelect = modalForm.querySelector('#tunjangan-pegawai');
    const pegawaiReadonly = modalForm.querySelector('#tunjangan-pegawai-readonly');
    const pegawaiSelectWrap = modalForm.querySelector('#tunjangan-pegawai-select-wrap');
    const pegawaiReadonlyWrap = modalForm.querySelector('#tunjangan-pegawai-readonly-wrap');
    const pegawaiHidden = modalForm.querySelector('#tunjangan-pegawai-hidden');

    modalForm.querySelector('#tunjangan-id').value = id || '';
    pegawaiSelect.value = pegawai || '';
    modalForm.querySelector('#tunjangan-kelas').value = kelas || '';
    modalForm.querySelector('#select-kelas-preset').value = kelas || '';
    modalForm.querySelector('#tunjangan-pokok').value = pokok || '';
    modalForm.querySelector('#tunjangan-prestasi').value = prestasi || (pokok ? Math.round(parseInt(pokok)/2) : '');
    
    // Set Plt & Tubel
    const chkPlt = modalForm.querySelector('#tunjangan-is-plt');
    const wrapPlt = modalForm.querySelector('#wrap-plt-options');
    chkPlt.checked = isPlt;
    wrapPlt.style.display = isPlt ? '' : 'none';
    modalForm.querySelector('#tunjangan-plt-tipe').value = pltTipe;
    modalForm.querySelector('#tunjangan-plt-kelas').value = pltKelas;
    modalForm.querySelector('#tunjangan-tubel').value = tubel;

    modalForm.querySelector('#tunjangan-makan').value = makan || '';
    modalForm.querySelector('#tunjangan-pajak').value = pajak || '0';

    if (isEdit) {
      pegawaiReadonly.value = pegawaiNama || '';
      pegawaiSelectWrap.style.display = 'none';
      pegawaiReadonlyWrap.style.display = '';
      pegawaiSelect.disabled = true;
      pegawaiSelect.removeAttribute('name');
      pegawaiHidden.setAttribute('name', 'pegawai_id');
      pegawaiHidden.value = pegawai || '';
    } else {
      pegawaiReadonly.value = '';
      pegawaiSelectWrap.style.display = '';
      pegawaiReadonlyWrap.style.display = 'none';
      pegawaiSelect.disabled = false;
      pegawaiSelect.setAttribute('name', 'pegawai_id');
      pegawaiHidden.removeAttribute('name');
      pegawaiHidden.value = '';
    }

    modalForm.querySelector('.modal-title').textContent =
      id ? '✏️ Edit Tunjangan Pegawai' : '➕ Tambah Tunjangan Pegawai';
  });

  // Auto-fill dari Preset Kelas Jabatan Standar KPU
  document.getElementById('select-kelas-preset').addEventListener('change', function () {
    const kls = this.value;
    const selected = this.options[this.selectedIndex];
    const nominal = selected ? selected.getAttribute('data-nominal') : null;

    if (kls && nominal) {
      document.getElementById('tunjangan-kelas').value = kls;
      document.getElementById('tunjangan-pokok').value = nominal;
      document.getElementById('tunjangan-prestasi').value = Math.round(parseInt(nominal) / 2);
    }
  });

  // Auto-hitung 50% Tunjangan Prestasi saat Pokok Tukin diinput manual
  document.getElementById('tunjangan-pokok').addEventListener('input', function () {
    const pokok = parseInt(this.value) || 0;
    document.getElementById('tunjangan-prestasi').value = Math.round(pokok / 2);
  });

  // Toggle wrap opsi Plt
  document.getElementById('tunjangan-is-plt').addEventListener('change', function () {
    document.getElementById('wrap-plt-options').style.display = this.checked ? '' : 'none';
  });

  modalForm.addEventListener('shown.bs.modal', function () {
    if (modalForm.querySelector('#tunjangan-id').value) {
      return;
    }
    const pegawaiId = modalForm.dataset.pegawaiId || '';
    const $pegawaiSelect = $('#tunjangan-pegawai');
    // Delay kecil agar sinkron setelah select2 destroy/re-init di layout global.
    setTimeout(function () {
      $pegawaiSelect.val(pegawaiId).trigger('change.select2');
    }, 25);
  });

  // Modal Delete
  const modalDelete = document.getElementById('modalDelete');
  modalDelete.addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    const id     = button.getAttribute('data-id');
    const nama   = button.getAttribute('data-nama');

    modalDelete.querySelector('#delete-nama').textContent = nama;
    modalDelete.querySelector('#formDelete').action =
      "<?= site_url('admin/data-tunjangan/delete') ?>/" + id;
  });
</script>
<?= $this->endSection() ?>
