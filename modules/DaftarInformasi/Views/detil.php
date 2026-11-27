<?= $this->extend('\\Modules\\Core\\Views\\layout\\master') ?>
<?= $this->section('content') ?>

<style>
  .dip-det-head {
    background: linear-gradient(135deg, #0f766e 0%, #12967d 55%, #28b08e 100%);
    border-radius: .9rem;
    padding: 1rem 1.1rem;
    color: #fff;
    box-shadow: 0 8px 20px rgba(15, 118, 110, .22);
  }
  .dip-det-head h5,
  .dip-det-head small,
  .dip-det-head span { color: #fff !important; }
  .dip-det-title {
    border: 1px solid #deebea;
    border-left: 5px solid #12967d;
    border-radius: .85rem;
    background: #fff;
    padding: .95rem 1rem;
    box-shadow: 0 4px 12px rgba(15, 23, 42, .05);
  }
  .dip-det-label {
    font-size: .76rem;
    color: #6b7280;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: .04em;
    margin-bottom: .35rem;
  }
  .dip-det-name {
    margin: 0;
    font-weight: 400;
    color: #0f172a;
    font-size: 1.02rem;
    line-height: 1.4;
  }
  .dip-card {
    border: 1px solid #deebea;
    border-radius: .8rem;
    background: #fff;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .04);
    overflow: hidden;
  }
  .dip-card .card-header {
    background: #f4fbf9;
    border-bottom: 1px solid #deebea;
    color: #245c58;
    font-weight: 700;
    padding: .7rem .95rem;
  }
  .dip-card .card-body {
    padding: .9rem .95rem;
  }
  .dip-meta-row {
    display: flex;
    gap: .75rem;
    padding: .55rem 0;
    border-bottom: 1px dashed #e6efef;
  }
  .dip-meta-row:last-child { border-bottom: 0; }
  .dip-meta-key {
    width: 190px;
    color: #64748b;
    flex-shrink: 0;
  }
  .dip-meta-val {
    color: #0f172a;
    min-width: 0;
  }
  .dip-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: .65rem;
  }
  .dip-info-item {
    border: 1px solid #e5efef;
    border-radius: .65rem;
    padding: .6rem .7rem;
    background: #fcfefe;
  }
  .dip-info-item .dip-meta-key {
    width: auto;
    font-size: .72rem;
    margin-bottom: .2rem;
    color: #667085;
  }
  .dip-info-item .dip-meta-val {
    font-size: .95rem;
    color: #0f172a;
  }
  .dip-info-item.wide {
    grid-column: span 2;
  }
  @media (max-width: 768px) {
    .dip-meta-row { flex-direction: column; gap: .2rem; }
    .dip-meta-key { width: auto; }
    .dip-info-grid { grid-template-columns: 1fr; }
    .dip-info-item.wide { grid-column: span 1; }
  }
</style>

<?= view('Modules\\DaftarInformasi\\Views\\_top_nav', ['canManage' => $canManage ?? false]) ?>

<?php
$fmtDate = static function ($date) {
    if (empty($date)) {
        return '-';
    }
    $ts = strtotime((string) $date);
    return $ts ? date('d M Y', $ts) : (string) $date;
};

$fmtDateTime = static function ($date) {
    if (empty($date)) {
        return '-';
    }
    $ts = strtotime((string) $date);
    return $ts ? date('d M Y H:i', $ts) : (string) $date;
};

$fmtMonthYearId = static function ($date) {
    if (empty($date)) {
        return '-';
    }
    $ts = strtotime((string) $date);
    if (!$ts) {
        return (string) $date;
    }
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    return ($bulan[(int) date('n', $ts)] ?? date('F', $ts)) . ' ' . date('Y', $ts);
};

$retensiText = '-';
if (($item['retensi_mulai_dari'] ?? '') === 'custom' && !empty($item['retensi_keterangan_manual'])) {
    $retensiText = $item['retensi_keterangan_manual'];
} else {
    $aktif = $item['retensi_aktif_tahun'] !== null ? ((int) $item['retensi_aktif_tahun'] . ' th') : '-';
    $inaktif = $item['retensi_inaktif_tahun'] !== null ? ((int) $item['retensi_inaktif_tahun'] . ' th') : '-';
    $retensiText = 'Aktif: ' . $aktif . ' | Inaktif: ' . $inaktif;
}

$retensiText .= ' | Nasib Akhir: ' . (string) ($item['nasib_akhir'] ?? '-');

$retensiMulaiMap = [
    'tanggal_terbit' => 'Tanggal Terbit Dokumen',
    'custom' => 'Custom',
];
$retensiMulaiDari = (string) ($item['retensi_mulai_dari'] ?? '');
$retensiTanggalReferensi = $item['retensi_tanggal_referensi'] ?? null;
$retensiAkhirText = '-';
if (!empty($retensiTanggalReferensi)) {
    $tsRetensi = strtotime((string) $retensiTanggalReferensi);
    if ($tsRetensi) {
        $tambahTahun = (int) ($item['retensi_aktif_tahun'] ?? 0) + (int) ($item['retensi_inaktif_tahun'] ?? 0);
        $tanggalAkhir = date('Y-m-d', strtotime('+' . $tambahTahun . ' years', $tsRetensi));
        $nasibLabel = [
            'musnah' => 'Musnah',
            'permanen' => 'Permanen',
            'dinilai_kembali' => 'Dinilai Kembali',
        ];
        $nasib = (string) ($item['nasib_akhir'] ?? '');
        $retensiAkhirText = ($nasibLabel[$nasib] ?? ucfirst(str_replace('_', ' ', $nasib))) . ' setelah ' . $fmtMonthYearId($tanggalAkhir);
    }
}

$sumberInput = (string) ($item['sumber_input'] ?? '');
$sumberBelumAda = empty($item['sumber_file']) && empty($item['sumber_url']);
$sumberInputLabel = [
    'kosongi' => '-- Pilih --',
    'pdf' => 'PDF',
    'url' => 'URL',
    'mixed' => 'PDF dan URL',
];
?>

<div class="dip-det-head mb-3">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Detail Informasi Publik</h5>
      <small>Rincian konten, sumber, dan retensi dokumen</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <?php if (!empty($item['sumber_file'])): ?>
        <a href="<?= base_url($item['sumber_file']) ?>" class="btn btn-outline-light" target="_blank" rel="noopener">
          <i class="bi bi-download"></i> Unduh Berkas
        </a>
      <?php endif; ?>
      <a href="<?= site_url('daftar-informasi/item/edit/' . (int) ($item['id'] ?? 0)) ?>" class="btn btn-warning">
        <i class="bi bi-pencil-square"></i> Edit
      </a>
    </div>
  </div>
</div>

<div class="dip-det-title mb-3">
  <div class="dip-det-label">Nama Dokumen</div>
  <h2 class="dip-det-name"><?= esc($item['nama_dokumen'] ?? '-') ?></h2>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-8">
    <div class="dip-card card h-100">
      <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span>Informasi Utama</span>
        <span class="badge bg-warning text-dark"><?= esc($retensiAkhirText) ?></span>
      </div>
      <div class="card-body">
        <div class="dip-info-grid">
          <div class="dip-info-item">
            <div class="dip-meta-key">Grup</div>
            <div class="dip-meta-val"><?= esc(!empty($item['grup_nama']) ? (($item['grup_kode'] ? $item['grup_kode'] . '. ' : '') . $item['grup_nama']) : '-') ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Jenis Pemilu</div>
            <div class="dip-meta-val"><?= esc($item['jenis_pemilu_nama'] ?? '-') ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Unit Penguasa</div>
            <div class="dip-meta-val"><?= esc($item['unit_penguasa_label'] ?? ($item['unit_penguasa'] ?? '-')) ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Jenis Informasi</div>
            <div class="dip-meta-val"><?= esc($jenisInformasiMap[$item['jenis_informasi'] ?? ''] ?? '-') ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Penanggung Jawab</div>
            <div class="dip-meta-val"><?= esc($item['penanggung_jawab'] ?? '-') ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Waktu dan Tempat</div>
            <div class="dip-meta-val"><?= esc($item['waktu_tempat'] ?? '-') ?></div>
          </div>
          <div class="dip-info-item wide">
            <div class="dip-meta-key">Bentuk Informasi</div>
            <div class="dip-meta-val"><?= esc($item['bentuk_informasi'] ?? '-') ?></div>
          </div>
          <div class="dip-info-item wide">
            <div class="dip-meta-key">Rincian Retensi</div>
            <div class="dip-meta-val"><?= esc($retensiText) ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Retensi Mulai Dari</div>
            <div class="dip-meta-val"><?= esc($retensiMulaiMap[$retensiMulaiDari] ?? '-') ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Tanggal Referensi Retensi</div>
            <div class="dip-meta-val"><?= esc($fmtDate($retensiTanggalReferensi)) ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Diunggah</div>
            <div class="dip-meta-val"><?= esc($item['created_by_nama'] ?? '-') ?> pada <?= esc($fmtDateTime($item['created_at'] ?? null)) ?></div>
          </div>
          <div class="dip-info-item">
            <div class="dip-meta-key">Diperbarui</div>
            <div class="dip-meta-val"><?= esc($item['updated_by_nama'] ?? '-') ?> pada <?= esc($fmtDateTime($item['updated_at'] ?? null)) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="dip-card card mb-3">
      <div class="card-header">Statistik Kunjungan</div>
      <div class="card-body">
        <div class="dip-meta-row"><div class="dip-meta-key">Total Dilihat</div><div class="dip-meta-val"><?= number_format((int) ($item['view_count'] ?? 0), 0, ',', '.') ?></div></div>
        <div class="dip-meta-row"><div class="dip-meta-key">Total Diunduh</div><div class="dip-meta-val"><?= number_format((int) ($item['download_count'] ?? 0), 0, ',', '.') ?></div></div>
        <div class="dip-meta-row"><div class="dip-meta-key">Dilihat Terakhir</div><div class="dip-meta-val"><?= esc($fmtDateTime($item['last_viewed_at'] ?? null)) ?></div></div>
        <div class="dip-meta-row"><div class="dip-meta-key">Diunduh Terakhir</div><div class="dip-meta-val"><?= esc($fmtDateTime($item['last_downloaded_at'] ?? null)) ?></div></div>
      </div>
    </div>

    <div class="dip-card card mb-3">
      <div class="card-header">Preview Cover</div>
      <div class="card-body text-center">
        <?php if (!empty($item['cover'])): ?>
          <a href="<?= base_url($item['cover']) ?>" target="_blank" rel="noopener">
            <img src="<?= base_url($item['cover']) ?>" alt="Cover informasi" class="img-fluid rounded border" style="max-height: 280px; object-fit: contain;">
          </a>
        <?php else: ?>
          <span class="text-muted">Belum ada cover.</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="dip-card card">
      <div class="card-header">Sumber</div>
      <div class="card-body">
        <div class="dip-meta-row"><div class="dip-meta-key">Tipe</div><div class="dip-meta-val"><span class="badge bg-secondary"><?= esc($sumberInputLabel[$sumberInput] ?? strtoupper($sumberInput)) ?></span></div></div>
        <div class="dip-meta-row"><div class="dip-meta-key">Berkas PDF</div><div class="dip-meta-val"><?php if (!empty($item['sumber_file'])): ?><a href="<?= base_url($item['sumber_file']) ?>" target="_blank" rel="noopener">Unduh PDF</a><?php else: ?>-<?php endif; ?></div></div>
        <div class="dip-meta-row"><div class="dip-meta-key">URL</div><div class="dip-meta-val"><?php if (!empty($item['sumber_url'])): ?><a href="<?= esc($item['sumber_url']) ?>" target="_blank" rel="noopener">Buka URL</a><?php else: ?>-<?php endif; ?></div></div>
        <?php if ($sumberBelumAda): ?>
          <div class="alert alert-warning py-2 mb-0 mt-2">
            <span class="badge bg-warning text-dark me-1">Dipesan</span> berkas/tautan sumber belum ada.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-6">
    <div class="dip-card card h-100">
      <div class="card-header">Ringkasan Isi Informasi Publik</div>
      <div class="card-body text-muted">
        <?php if (!empty($item['ringkasan'])): ?>
          <?= nl2br(esc($item['ringkasan'])) ?>
        <?php else: ?>
          <span class="text-muted">-</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="dip-card card h-100">
      <div class="card-header">Catatan</div>
      <div class="card-body text-muted">
        <?php if (!empty($item['catatan'])): ?>
          <?= nl2br(esc($item['catatan'])) ?>
        <?php else: ?>
          <span class="text-muted">-</span>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
