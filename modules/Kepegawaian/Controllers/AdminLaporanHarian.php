<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Core\Services\TandatanganCanvasService;
use Modules\Kepegawaian\Models\LaporanHarianModel;
use Modules\Kepegawaian\Models\HariLiburModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Services\KepatuhanLaporanService;
use Modules\Core\Libraries\PDFWithFooter;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;


// use TCPDF; // pastikan library TCPDF terinstall dan autoloaded

class AdminLaporanHarian extends BaseController
{
    protected $laporanModel;
    protected $pegawaiModel;
    protected $hariLiburModel;
    protected $tandatanganCanvasService;
    protected $pengaturanAplikasiModel;
    protected $kepatuhanLaporanService;

    public function __construct()
    {
        $this->laporanModel = new LaporanHarianModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->hariLiburModel = new HariLiburModel();
        $this->tandatanganCanvasService = new TandatanganCanvasService();
        $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
        $this->kepatuhanLaporanService = new KepatuhanLaporanService();

    }

    public function index()
    {
        helper(['tanggal']);

        if (!in_array(session('level'), ['admin', 'operator'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        // Filter
        $bulan  = $this->request->getGet('bulan') ?? date('m');
        $tahun  = $this->request->getGet('tahun') ?? date('Y');
        $filterPegawai = $this->request->getGet('pegawai_id') ?? '';

        // Tahun list
        $tahunList = $this->laporanModel
            ->select('YEAR(tanggal) AS tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        // === QUERY LAPORAN ===
        $this->laporanModel
            ->select('
                laporan_harian.*,
                pegawai.nama AS nama_pegawai,
                jabatan.nama AS nama_jabatan,
                unit_kerja.singkatan AS singkatan_unit
            ')
            ->join('pegawai', 'pegawai.id = laporan_harian.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.kelompok', 'sekretariat')
            ->where('MONTH(laporan_harian.tanggal)', $bulan)
            ->where('YEAR(laporan_harian.tanggal)', $tahun)
            ->orderBy('laporan_harian.tanggal', 'DESC')
            ->orderBy('laporan_harian.id', 'DESC');

        if ($filterPegawai !== '') {
            $this->laporanModel->where('laporan_harian.pegawai_id', $filterPegawai);
        }

        $laporan = $this->laporanModel->paginate(10, 'laporanharian');

        // === LIST PEGAWAI UNTUK DROPDOWN ===
        $pegawaiList = $this->pegawaiModel
            ->select('
                pegawai.id,
                pegawai.nama,
                jabatan.nama AS nama_jabatan,
                unit_kerja.singkatan AS singkatan_unit
            ')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('pegawai.kelompok', 'sekretariat')
            ->where('pegawai.status', 'aktif')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        // === PEGAWAI SEKRETARIAT BELUM ISI ===
        $today = date('Y-m-d');

        $pegawaiSekretariat = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.kelompok', 'sekretariat')
            ->where('pegawai.status', 'aktif')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $pegawaiBelumIsi = [];
        foreach ($pegawaiSekretariat as $pg) {
            $cek = $this->laporanModel
                ->where('pegawai_id', $pg['id'])
                ->where('tanggal', $today)
                ->first();

            if (!$cek) {
                $pegawaiBelumIsi[] = $pg;
            }
        }

        $start = new \DateTime(sprintf('%04d-%02d-01', (int) $tahun, (int) $bulan));
        $end = (clone $start)->modify('last day of this month');
        $todayObj = new \DateTime(date('Y-m-d'));
        if ($todayObj >= $start && $todayObj <= $end) {
            $effectiveEnd = $todayObj;
        } elseif ($todayObj < $start) {
            $effectiveEnd = (clone $start)->modify('-1 day');
        } else {
            $effectiveEnd = $end;
        }

        $statistikLaporanPegawai = [];
        $statistikSubbagMap = [];
        if ($effectiveEnd >= $start && !empty($pegawaiList)) {
            $allSekretariatIds = array_map(static fn(array $p): int => (int) $p['id'], $pegawaiList);
            $idsForStats = $allSekretariatIds;
            if ($filterPegawai !== '') {
                $idsForStats = array_values(array_filter($idsForStats, static fn(int $id): bool => $id === (int) $filterPegawai));
            }

            if (!empty($allSekretariatIds)) {
                $statsMap = $this->kepatuhanLaporanService->summarizeForPegawaiBulk(
                    $allSekretariatIds,
                    $start->format('Y-m-d'),
                    $effectiveEnd->format('Y-m-d')
                );

                foreach ($pegawaiList as $p) {
                    $id = (int) $p['id'];
                    if (!in_array($id, $idsForStats, true)) {
                        continue;
                    }

                    $summary = $statsMap[$id] ?? [
                        'target_hari' => 0,
                        'laporan_terisi' => 0,
                        'hari_belum_isi' => 0,
                        'persen' => 0.0,
                        'tanggal_belum_isi' => [],
                    ];

                    $tanggalBelumIsi = [];
                    foreach (($summary['tanggal_belum_isi'] ?? []) as $tgl) {
                        $tanggalBelumIsi[] = [
                            'tanggal' => $tgl,
                            'label' => tanggal_indonesia($tgl),
                        ];
                    }

                    $subbag = trim((string) ($p['singkatan_unit'] ?? 'Tanpa Unit'));
                    if ($subbag === '') {
                        $subbag = 'Tanpa Unit';
                    }
                    if (!isset($statistikSubbagMap[$subbag])) {
                        $statistikSubbagMap[$subbag] = [
                            'subbag' => $subbag,
                            'total_pegawai' => 0,
                            'total_hari_kerja' => 0,
                            'total_terisi' => 0,
                            'total_belum' => 0,
                            'persen_terisi' => 0.0,
                        ];
                    }
                    $statistikSubbagMap[$subbag]['total_pegawai']++;
                    $statistikSubbagMap[$subbag]['total_hari_kerja'] += (int) ($summary['target_hari'] ?? 0);
                    $statistikSubbagMap[$subbag]['total_terisi'] += (int) ($summary['laporan_terisi'] ?? 0);
                    $statistikSubbagMap[$subbag]['total_belum'] += (int) ($summary['hari_belum_isi'] ?? 0);

                    $statistikLaporanPegawai[] = [
                        'pegawai_id' => $id,
                        'nama' => $p['nama'] ?? '-',
                        'nama_jabatan' => $p['nama_jabatan'] ?? '-',
                        'singkatan_unit' => $p['singkatan_unit'] ?? '-',
                        'target_hari_kerja' => (int) ($summary['target_hari'] ?? 0),
                        'hari_terisi' => (int) ($summary['laporan_terisi'] ?? 0),
                        'hari_belum_isi' => (int) ($summary['hari_belum_isi'] ?? 0),
                        'persen_terisi' => (float) ($summary['persen'] ?? 0),
                        'tanggal_belum_isi' => $tanggalBelumIsi,
                    ];
                }
            }
        }

        $statistikSubbag = array_values($statistikSubbagMap);
        foreach ($statistikSubbag as &$sb) {
            $target = (int) ($sb['total_hari_kerja'] ?? 0);
            $terisi = (int) ($sb['total_terisi'] ?? 0);
            $sb['persen_terisi'] = $target > 0 ? round(($terisi / $target) * 100, 1) : 0.0;
        }
        unset($sb);
        usort($statistikSubbag, static fn(array $a, array $b): int => strcmp((string) ($a['subbag'] ?? ''), (string) ($b['subbag'] ?? '')));

        $statPage = max(1, (int) ($this->request->getGet('stat_page') ?? 1));
        $statPerPage = 10;
        $statTotal = count($statistikLaporanPegawai);
        $statTotalPages = max(1, (int) ceil($statTotal / $statPerPage));
        $statPage = min($statPage, $statTotalPages);
        $statOffset = ($statPage - 1) * $statPerPage;
        $statistikLaporanPegawaiPage = array_slice($statistikLaporanPegawai, $statOffset, $statPerPage);

        // === DATA VIEW ===
        $data = [
            'laporan'        => $laporan,
            'pager'          => $this->laporanModel->pager,
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'tahunList'      => array_column($tahunList, 'tahun'),
            'pegawaiList'    => $pegawaiList,
            'filterPegawai'  => $filterPegawai,
            'pegawaiBelumIsi'=> $pegawaiBelumIsi,
            'statistikLaporanPegawai' => $statistikLaporanPegawaiPage,
            'statistikPagination' => [
                'page' => $statPage,
                'per_page' => $statPerPage,
                'total' => $statTotal,
                'total_pages' => $statTotalPages,
            ],
            'periodeAwalStatistik' => $start->format('Y-m-d'),
            'periodeAkhirStatistik' => $effectiveEnd->format('Y-m-d'),
            'statistikSubbag' => $statistikSubbag,
        ];

        return view('\Modules\Kepegawaian\Views\laporan_harian\indexAdmin', $data);
    }

    public function cetakForm()
    {
        // hanya admin/operator boleh
        if (!in_array(session('level'), ['admin', 'operator'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        // daftar pegawai (sekretariat & komisioner) - gunakan semua jika mau
        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, pegawai.nip, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        // tampilkan form
        return view('Modules\Kepegawaian\Views\laporan_harian\form_cetak_admin', [
            'pegawaiList' => $pegawaiList
        ]);
    }

    public function cetakPDF()
    {
        helper(['tanggal']);

        // hak akses
        if (!in_array(session('level'), ['admin', 'operator'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $input = $this->request->getPost();
        $pegawaiId = $input['pegawai_id'] ?? 'all'; // 'all' atau id
        $tgl_from = $input['tanggal_from'] ?? null;
        $tgl_to = $input['tanggal_to'] ?? null;
        $tanggal_ttd = $input['tanggal_ttd'] ?? date('Y-m-d');
        $metodeTTD = $input['metode_ttd'] ?? 'canvas';
        $ttdCanvas = $input['tanda_tangan_canvas'] ?? null;

        if (!$tgl_from || !$tgl_to) {
            return redirect()->back()->with('error', 'Periode tanggal harus diisi.');
        }

        if (!in_array($metodeTTD, ['canvas', 'file'], true)) {
            $metodeTTD = 'canvas';
        }

        $ttdCanvasPath = null;
        if ($metodeTTD === 'canvas') {
            if (empty($ttdCanvas) || !is_string($ttdCanvas) || !str_starts_with($ttdCanvas, 'data:image')) {
                return redirect()->back()->with('error', 'Tanda tangan canvas wajib diisi.');
            }
            $ttdCanvasPath = $this->tandatanganCanvasService->save(
                $ttdCanvas,
                (int) (session('pegawai_id') ?? 0),
                'laporan_harian'
            );
        }

        // ambil list pegawai yang akan dicetak
        if ($pegawaiId === 'all' || $pegawaiId === '') {
            $pegawaiList = $this->pegawaiModel
                ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.berkas_tanda_tangan, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit, unit_kerja.nama AS nama_unit')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->where('pegawai.status', 'aktif')
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll();
        } else {
            $p = $this->pegawaiModel->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.berkas_tanda_tangan, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit, unit_kerja.nama AS nama_unit')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->where('pegawai.id', (int)$pegawaiId)
                ->first();
            $pegawaiList = $p ? [$p] : [];
        }

        if (empty($pegawaiList)) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        }

        // inisialisasi TCPDF
        // require_once('/vendor/tecnickcom/tcpdf/tcpdf.php'); // sesuaikan path jika beda
        $pengaturanApp = $this->pengaturanAplikasiModel->find(1);

        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Doku');
        $pdf->SetAuthor('Doku');
        $pdf->SetTitle('Laporan Harian Pegawai');
        $pdf->SetMargins(15, 10, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);

        foreach ($pegawaiList as $idx => $peg) {
            // query laporan untuk pegawai ini di rentang tanggal
            $laporanRows = $this->laporanModel
                ->where('pegawai_id', $peg['id'])
                ->where('tanggal >=', $tgl_from)
                ->where('tanggal <=', $tgl_to)
                ->orderBy('tanggal', 'ASC')
                ->findAll();

            // new page per pegawai
            $pdf->AddPage();

            // prepare data untuk view template
            $data = [
                'pegawai' => $peg,
                'laporanRows' => $laporanRows,
                'periode_from' => $tgl_from,
                'periode_to' => $tgl_to,
                'tanggal_mulai'  => $tgl_from,
                'tanggal_selesai' => $tgl_to,
                'tanggal_ttd' => $tanggal_ttd,
                'instansi' => 'Komisi Pemilihan Umum '.$pengaturanApp['kabkota'],
                'kota' => $pengaturanApp['nama_kota'],
                'ttd_mode' => $metodeTTD,
                'ttd_canvas_path' => $ttdCanvasPath,
            ];

            // render HTML menggunakan view
            $html = view('Modules\Kepegawaian\Views\laporan_harian\cetak_pdf', $data);

            // tulis HTML ke PDF
            $pdf->writeHTML($html, true, false, true, false, '');
        }

        // output PDF ke browser
        $filename = 'laporan_harian_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }

    public function delete()
    {
        $level = session('level');
        if (!in_array($level, ['admin', 'operator'])) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $id = $this->request->getPost('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $this->laporanModel->delete($id);
        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }

}
