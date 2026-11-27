<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Core\Services\TandatanganCanvasService;
use Modules\Kepegawaian\Models\LaporanHarianModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Services\KepatuhanLaporanService;
use Modules\Core\Libraries\PDFWithFooter;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;

class LaporanHarian extends BaseController
{
    protected $laporanModel;
    protected $pegawaiModel;
    protected $kepatuhanLaporanService;
    protected $tandatanganCanvasService;
    protected $pengaturanAplikasiModel;

    public function __construct()
    {
        $this->laporanModel = new LaporanHarianModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->kepatuhanLaporanService = new KepatuhanLaporanService();
        $this->tandatanganCanvasService = new TandatanganCanvasService();
        $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
    }


    public function index()
    {
        helper(['tanggal', 'Modules\Core\Helpers\text']);

        $pegawaiId = session('pegawai_id');
        $level = session('level');

        if (!$pegawaiId) {
            return redirect()->to('/')->with('error', 'Anda belum login sebagai pegawai.');
        }

        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $filterPegawai = $this->request->getGet('pegawai_id'); // tambahan untuk filter

        // 🔹 Ambil daftar tahun
        $tahunListQuery = $this->laporanModel
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC');

        if (!in_array($level, ['admin', 'operator'])) {
            $tahunListQuery->where('pegawai_id', $pegawaiId);
        }

        $tahunList = $tahunListQuery->findAll();

        // 🔹 Query laporan
        $builder = $this->laporanModel
            ->select('laporan_harian.*, pegawai.nama')
            ->join('pegawai', 'pegawai.id = laporan_harian.pegawai_id', 'left')
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'DESC')
            ->where('laporan_harian.pegawai_id', $pegawaiId);
        
        $data = [
            'title' => 'Laporan Harian Pegawai',
            'laporan' => $builder->paginate(10, 'laporanharian'),
            'pager' => $this->laporanModel->pager,
            'pegawai' => $this->pegawaiModel->find($pegawaiId),
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tahunList' => array_column($tahunList, 'tahun'),
            'level' => $level,
            'notif' => (!in_array($level, ['admin', 'operator']))
                ? $this->checkKeterlambatanLaporan($pegawaiId, $bulan, $tahun)
                : null,
            'statistikLaporan' => $this->buildStatistikLaporanBulanan($pegawaiId, (int) $bulan, (int) $tahun),
        ];

        return view('\Modules\Kepegawaian\Views\laporan_harian\index', $data);
    }

    public function semuaPegawai()
    {
        helper(['tanggal']);

        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $jabatanLevel = (string) (pegawai_jabatan_level_efektif($pegawaiId) ?? '');

        if ($pegawaiId < 1) {
            return redirect()->to('/')->with('error', 'Anda belum login sebagai pegawai.');
        }

        if (!in_array($jabatanLevel, ['pejabat_struktural', 'pimpinan'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $bulan = (int) ($this->request->getGet('bulan') ?? date('m'));
        $tahun = (int) ($this->request->getGet('tahun') ?? date('Y'));
        $filterPegawai = $this->request->getGet('pegawai_id') ?? '';
        $filterPegawai = ($filterPegawai === '') ? '' : (int) $filterPegawai;

        $bawahanIds = $this->getBawahanPegawaiIds($pegawaiId);

        $tahunListBuilder = $this->laporanModel
            ->select('YEAR(tanggal) AS tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC');

        if (!empty($bawahanIds)) {
            $tahunListBuilder->whereIn('pegawai_id', $bawahanIds);
        } else {
            $tahunListBuilder->where('1 = 0', null, false);
        }

        $tahunListRows = $tahunListBuilder->findAll();
        $tahunList = array_column($tahunListRows, 'tahun');
        if (empty($tahunList)) {
            $tahunList = [date('Y')];
        }

        $pegawaiList = [];
        if (!empty($bawahanIds)) {
            $pegawaiList = $this->pegawaiModel
                ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->whereIn('pegawai.id', $bawahanIds)
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll();
        }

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
            ->where('MONTH(laporan_harian.tanggal)', $bulan)
            ->where('YEAR(laporan_harian.tanggal)', $tahun);

        if (empty($bawahanIds)) {
            $this->laporanModel->where('1 = 0', null, false);
        } else {
            $this->laporanModel->whereIn('laporan_harian.pegawai_id', $bawahanIds);
        }

        if ($filterPegawai !== '') {
            if (in_array((int) $filterPegawai, $bawahanIds, true)) {
                $this->laporanModel->where('laporan_harian.pegawai_id', (int) $filterPegawai);
            } else {
                $this->laporanModel->where('1 = 0', null, false);
            }
        }

        $laporan = $this->laporanModel->paginate(10, 'laporanbawahan');

        $start = new \DateTime(sprintf('%04d-%02d-01', $tahun, $bulan));
        $end = (clone $start)->modify('last day of this month');
        $today = new \DateTime(date('Y-m-d'));
        if ($today >= $start && $today <= $end) {
            $effectiveEnd = $today;
        } elseif ($today < $start) {
            $effectiveEnd = (clone $start)->modify('-1 day');
        } else {
            $effectiveEnd = $end;
        }

        $pegawaiStatistikList = $pegawaiList;
        if ($filterPegawai !== '') {
            if (in_array((int) $filterPegawai, $bawahanIds, true)) {
                $pegawaiStatistikList = array_values(array_filter(
                    $pegawaiList,
                    static fn(array $p): bool => (int) ($p['id'] ?? 0) === (int) $filterPegawai
                ));
            } else {
                $pegawaiStatistikList = [];
            }
        }

        $statistikBawahan = [];
        if ($effectiveEnd >= $start && !empty($pegawaiStatistikList)) {
            $statsMap = $this->kepatuhanLaporanService->summarizeForPegawaiBulk(
                array_map(static fn(array $p): int => (int) $p['id'], $pegawaiStatistikList),
                $start->format('Y-m-d'),
                $effectiveEnd->format('Y-m-d')
            );

            foreach ($pegawaiStatistikList as $p) {
                $id = (int) $p['id'];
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

                $statistikBawahan[] = [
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

        $pageStatistik = max(1, (int) ($this->request->getGet('page_statistik') ?? 1));
        $perPageStatistik = 10;
        $statistikPagination = $this->paginateArray($statistikBawahan, $pageStatistik, $perPageStatistik);

        return view('\Modules\Kepegawaian\Views\laporan_harian\index_bawahan', [
            'laporan' => $laporan,
            'pager' => $this->laporanModel->pager,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tahunList' => $tahunList,
            'pegawaiList' => $pegawaiList,
            'filterPegawai' => $filterPegawai,
            'totalBawahan' => count($bawahanIds),
            'statistikBawahan' => $statistikPagination['items'],
            'statistikPagination' => $statistikPagination,
            'periodeAwalStatistik' => $start->format('Y-m-d'),
            'periodeAkhirStatistik' => $effectiveEnd->format('Y-m-d'),
        ]);
    }

    private function paginateArray(array $items, int $page, int $perPage): array
    {
        $total = count($items);
        $totalPages = max(1, (int) ceil($total / max(1, $perPage)));
        $page = min(max(1, $page), $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'items' => array_slice($items, $offset, $perPage),
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }


    private function checkBelumIsiHariIni($pegawaiId)
    {
        $today = date('Y-m-d');

        $laporanHariIni = $this->laporanModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', $today)
            ->first();

        if (!$laporanHariIni) {
            $tanggalIndo = tanggal_indonesia($today);
            return "Anda belum mengisi laporan harian untuk tanggal <strong>{$tanggalIndo}</strong>.";
        }

        return null;
    }

    private function checkKeterlambatanLaporan($pegawaiId, $bulan, $tahun)
    {
        helper('tanggal');

        $start = new \DateTime(sprintf('%04d-%02d-01', (int) $tahun, (int) $bulan));
        $end = (clone $start)->modify('last day of this month');
        $today = new \DateTime(date('Y-m-d'));
        $effectiveEnd = ($today >= $start && $today <= $end) ? $today : $end;

        if ($effectiveEnd < $start) {
            return null;
        }

        $summary = $this->kepatuhanLaporanService
            ->summarizeForPegawai($pegawaiId, $start->format('Y-m-d'), $effectiveEnd->format('Y-m-d'));

        $tanggalKurang = [];
        foreach (($summary['tanggal_belum_isi'] ?? []) as $tgl) {
            $tanggalKurang[] = tanggal_indonesia($tgl);
        }

        if (!empty($tanggalKurang)) {
            return "Anda belum mengisi laporan pada tanggal: <strong>" . implode(', ', $tanggalKurang) . "</strong>.";
        }

        return null;
    }

    private function buildStatistikLaporanBulanan(int $pegawaiId, int $bulan, int $tahun): array
    {
        helper('tanggal');

        $start = new \DateTime(sprintf('%04d-%02d-01', $tahun, $bulan));
        $end = (clone $start)->modify('last day of this month');
        $today = new \DateTime(date('Y-m-d'));

        // Hanya hitung hari yang sudah berlalu pada bulan berjalan.
        if ($today >= $start && $today <= $end) {
            $effectiveEnd = $today;
        } elseif ($today < $start) {
            // Bulan di masa depan: belum ada target.
            $effectiveEnd = (clone $start)->modify('-1 day');
        } else {
            // Bulan di masa lalu: hitung penuh 1 bulan.
            $effectiveEnd = $end;
        }

        if ($effectiveEnd < $start) {
            return [
                'target_hari_kerja' => 0,
                'hari_terisi' => 0,
                'hari_belum_isi' => 0,
                'persen_terisi' => 0.0,
                'tanggal_belum_isi' => [],
                'periode_awal' => $start->format('Y-m-d'),
                'periode_akhir' => $effectiveEnd->format('Y-m-d'),
            ];
        }

        $summary = $this->kepatuhanLaporanService
            ->summarizeForPegawai($pegawaiId, $start->format('Y-m-d'), $effectiveEnd->format('Y-m-d'));

        $tanggalBelumIsi = [];
        foreach (($summary['tanggal_belum_isi'] ?? []) as $tgl) {
            $tanggalBelumIsi[] = [
                'tanggal' => $tgl,
                'label' => tanggal_indonesia($tgl),
            ];
        }

        return [
            'target_hari_kerja' => (int) ($summary['target_hari'] ?? 0),
            'hari_terisi' => (int) ($summary['laporan_terisi'] ?? 0),
            'hari_belum_isi' => (int) ($summary['hari_belum_isi'] ?? 0),
            'persen_terisi' => (float) ($summary['persen'] ?? 0),
            'tanggal_belum_isi' => $tanggalBelumIsi,
            'periode_awal' => $start->format('Y-m-d'),
            'periode_akhir' => $effectiveEnd->format('Y-m-d'),
        ];
    }

    public function save()
    {
        $pegawaiId = session('pegawai_id');
        if (!$pegawaiId) {
            return redirect()->back()->with('error', 'Anda belum login.');
        }

        $rules = [
            'tanggal' => 'required|valid_date',
            'catatan' => 'required|min_length[20]',
            'output' => 'permit_empty',
        ];
        $messages = [
            'catatan' => [
                'required' => 'Catatan wajib diisi.',
                'min_length' => 'Catatan minimal 20 karakter.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator ? $this->validator->getErrors() : [];
            $errorText = !empty($errors) ? implode(' ', array_values($errors)) : 'Input laporan belum valid.';
            return redirect()->back()->withInput()->with('error', $errorText);
        }

        $data = [
            'pegawai_id' => $pegawaiId,
            'tanggal' => $this->request->getPost('tanggal'),
            'catatan' => trim((string) $this->request->getPost('catatan')),
            'output' => trim((string) $this->request->getPost('output')) ?: null,
        ];

        $id = $this->request->getPost('id');
        if ($id) {
            $this->laporanModel->update($id, $data);
            $msg = 'Laporan harian diperbarui.';
        } else {
            $this->laporanModel->insert($data);
            $msg = 'Laporan harian ditambahkan.';
        }

        return redirect()->to('laporan-harian')->with('success', $msg);
    }

    public function delete()
    {
        $id = $this->request->getPost('id');
        if (!$id) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $laporan = $this->laporanModel->find($id);
        if (!$laporan) {
            return redirect()->back()->with('error', 'Laporan tidak ditemukan.');
        }

        // pastikan hanya pemilik yg bisa hapus
        if ($laporan['pegawai_id'] != session('pegawai_id')) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus laporan ini.');
        }

        $this->laporanModel->delete($id);
        return redirect()->back()->with('success', 'Laporan berhasil dihapus.');
    }

    public function cetakPDF()
    {
        helper(['tanggal']);

        $input = $this->request->getPost();
        $pegawaiId = session('pegawai_id'); 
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
            $ttdCanvasPath = $this->tandatanganCanvasService->save($ttdCanvas, (int) $pegawaiId, 'laporan_harian');
        }

        // ambil list pegawai yang akan dicetak
        if ($pegawaiId === 'all' || $pegawaiId === '') {
            $pegawaiList = $this->pegawaiModel
                ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.berkas_tanda_tangan, jabatan.nama AS nama_jabatan,unit_kerja.singkatan AS singkatan_unit, unit_kerja.nama AS nama_unit')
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

        // $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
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

    private function getBawahanPegawaiIds(int $pegawaiId): array
    {
        return (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getBawahanPegawaiIds($pegawaiId);
    }

}
