<style>
  .sk-head {
    background: linear-gradient(135deg, #0f6a45 0%, #1c9363 58%, #62c995 100%);
    color: #fff;
    border-radius: .85rem;
    padding: 1rem 1.1rem;
    border: 1px solid rgba(255,255,255,.2);
    box-shadow: 0 8px 20px rgba(15, 106, 69, 0.2);
    margin-bottom: .75rem;
  }
  .sk-head h5 { margin: 0; font-weight: 700; }
  .sk-head-sub { color: rgba(255,255,255,.9); }
  .cuti-quick-grid {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: .65rem;
  }
  .cuti-quick-item {
    border: 1px solid #dfe5f1;
    border-radius: .85rem;
    background: #fff;
    text-decoration: none;
    color: #1f2937;
    padding: .75rem .8rem;
    display: flex;
    align-items: center;
    gap: .65rem;
    transition: all .18s ease;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
  }
  .cuti-quick-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(15, 23, 42, .12);
    border-color: #c8d7ee;
    color: #111827;
  }
  .cuti-quick-item i {
    width: 2rem;
    height: 2rem;
    border-radius: .55rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex: 0 0 2rem;
  }
  .cuti-quick-item .qa-title {
    font-size: .82rem;
    font-weight: 700;
    line-height: 1.2;
    margin: 0;
  }
  .cuti-quick-item .qa-sub {
    font-size: .72rem;
    color: #6b7280;
    line-height: 1.2;
    margin-top: .1rem;
  }
  .cuti-qa-blue i { background: #dbeafe; color: #1d4ed8; }
  .cuti-qa-purple i { background: #ede9fe; color: #6d28d9; }
  .cuti-qa-green i { background: #dcfce7; color: #15803d; }
  .cuti-qa-amber i { background: #fef3c7; color: #b45309; }
  .cuti-qa-teal i { background: #ccfbf1; color: #0f766e; }
  @media (max-width: 1199.98px) {
    .cuti-quick-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  }
  @media (max-width: 767.98px) {
    .cuti-quick-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 575.98px) {
    .cuti-quick-grid { grid-template-columns: 1fr; }
  }
</style>

<div class="page-header mb-3">
  <div class="sk-head d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1 d-inline-flex align-items-center gap-2">
        <i class="bi bi-calendar2-check"></i>
        <span>Cuti Pegawai</span>
      </h5>
      <small class="sk-head-sub">Pengelolaan data cuti, persetujuan, dan pengaturan</small>
    </div>
    <span class="small text-white-50 d-none d-md-inline">Akses cepat pengelolaan cuti</span>
  </div>

  <div class="cuti-quick-grid">
    <a href="<?= site_url('admin/rekap-cuti') ?>" class="cuti-quick-item cuti-qa-purple">
      <i class="bi bi-file-earmark-bar-graph"></i>
      <div>
        <p class="qa-title">Rekap Cuti</p>
        <div class="qa-sub">Lihat dan cetak rekap cuti</div>
      </div>
    </a>

    <a href="<?= site_url('admin/sisa-cuti') ?>" class="cuti-quick-item cuti-qa-blue">
      <i class="bi bi-calendar-check"></i>
      <div>
        <p class="qa-title">Sisa Cuti</p>
        <div class="qa-sub">Data hak, pakai, sisa</div>
      </div>
    </a>

    <button type="button"
            class="cuti-quick-item cuti-qa-green text-start"
            data-bs-toggle="modal"
            data-bs-target="#modalJenisCuti">
      <i class="bi bi-tags"></i>
      <div>
        <p class="qa-title">Jenis Cuti</p>
        <div class="qa-sub">Kelola master jenis cuti</div>
      </div>
    </button>

    <button type="button"
            class="cuti-quick-item cuti-qa-amber text-start"
            data-bs-toggle="modal"
            data-bs-target="#modalPengaturanCuti">
      <i class="bi bi-gear"></i>
      <div>
        <p class="qa-title">Pengaturan</p>
        <div class="qa-sub">Set pejabat & persetujuan</div>
      </div>
    </button>

    <button type="button"
            class="cuti-quick-item cuti-qa-teal text-start"
            data-bs-toggle="modal"
            data-bs-target="#modalCatatCutiEksternal">
      <i class="bi bi-file-earmark-plus"></i>
      <div>
        <p class="qa-title">Catat Cuti Eksternal</p>
        <div class="qa-sub">Catat SK Provinsi / Sekretaris</div>
      </div>
    </button>
  </div>
</div>
