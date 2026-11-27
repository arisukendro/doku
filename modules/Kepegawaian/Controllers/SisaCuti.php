<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Core\Libraries\PDFWithFooter;
use Modules\Kepegawaian\Models\SisaCutiModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class SisaCuti extends BaseController
{
    protected $sisaCutiModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->sisaCutiModel = new SisaCutiModel();
        $this->pegawaiModel  = new PegawaiModel();
    }

    public function index()
    {
        $tahunSekarang = date('Y');
        $tahunSekarangInt = (int) $tahunSekarang;
        $keyword = $this->request->getGet('keyword');

        $builder = $this->sisaCutiModel
            ->select("
                pegawai.id,
                pegawai.nama,

                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.id END) AS id_N,
                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.hak_cuti END) AS hak_cuti_N,
                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.terpakai END) AS terpakai_N,
                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.sisa END) AS sisa_N,

                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.id END) AS id_N1,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.hak_cuti END) AS hak_cuti_N1,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.terpakai END) AS terpakai_N1,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.sisa END) AS sisa_N1,

                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.id END) AS id_N2,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.hak_cuti END) AS hak_cuti_N2,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.terpakai END) AS terpakai_N2,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.sisa END) AS sisa_N2
            ")
            ->join('pegawai', 'pegawai.id = sisa_cuti.pegawai_id', 'inner')
            ->where('pegawai.kelompok', 'sekretariat')
            ->where('pegawai.status', 'aktif')
            ->whereIn('pegawai.jenis_kepegawaian', ['PNS', 'PPPK'])
            ->groupBy('pegawai.id, pegawai.nama')
            ->orderBy('pegawai.nama', 'ASC');

        if ($keyword) {
            $builder->like('pegawai.nama', $keyword);
        }

        $db = \Config\Database::connect();
        $tahunCek = [$tahunSekarangInt, $tahunSekarangInt - 1, $tahunSekarangInt - 2];

        $pegawaiEligible = $db->table('pegawai')
            ->select('pegawai.id, pegawai.nama')
            ->where('pegawai.kelompok', 'sekretariat')
            ->where('pegawai.status', 'aktif')
            ->whereIn('pegawai.jenis_kepegawaian', ['PNS', 'PPPK'])
            ->orderBy('pegawai.nama', 'ASC')
            ->get()
            ->getResultArray();

        $totalPegawaiEligible = count($pegawaiEligible);
        $pegawaiSudahLengkap = 0;
        $pegawaiBelumLengkap = [];

        if ($totalPegawaiEligible > 0) {
            $pegawaiIds = array_map(static fn(array $p): int => (int) $p['id'], $pegawaiEligible);

            $existingRows = $db->table('sisa_cuti')
                ->select('pegawai_id, tahun')
                ->whereIn('pegawai_id', $pegawaiIds)
                ->whereIn('tahun', $tahunCek)
                ->get()
                ->getResultArray();

            $existsMap = [];
            foreach ($existingRows as $row) {
                $pid = (int) ($row['pegawai_id'] ?? 0);
                $th = (int) ($row['tahun'] ?? 0);
                if ($pid > 0 && $th > 0) {
                    $existsMap[$pid][$th] = true;
                }
            }

            foreach ($pegawaiEligible as $pegawai) {
                $pid = (int) $pegawai['id'];
                $missingYears = [];

                foreach ($tahunCek as $th) {
                    if (empty($existsMap[$pid][$th])) {
                        $missingYears[] = $th;
                    }
                }

                if ($missingYears === []) {
                    $pegawaiSudahLengkap++;
                    continue;
                }

                $pegawaiBelumLengkap[] = [
                    'id' => $pid,
                    'nama' => (string) $pegawai['nama'],
                    'missing_years' => $missingYears,
                ];
            }
        }

        $allRows = $builder->findAll();
        $byId = [];
        foreach ($allRows as $r) {
            $byId[(int) $r['id']] = $r;
        }
        $sortedRows = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->sortRekapByStrukturDanMasaTugas($byId);

        $page = max(1, (int) ($this->request->getGet('page_pegawaiCuti') ?? 1));
        $perPage = 10;
        $pager = \Config\Services::pager();
        $pager->makeLinks($page, $perPage, count($sortedRows), 'bootstrap', 0, 'pegawaiCuti');
        $pegawaiCuti = array_slice($sortedRows, ($page - 1) * $perPage, $perPage);

        $data = [
            'title' => 'Sisa Cuti Pegawai',
            'pegawaiCuti' => $pegawaiCuti,
            'pager' => $pager,
            'keyword' => $keyword,
            'tahunSekarang' => $tahunSekarang,
            'kelengkapan' => [
                'tahun_cek' => $tahunCek,
                'total_pegawai' => $totalPegawaiEligible,
                'sudah_lengkap' => $pegawaiSudahLengkap,
                'belum_lengkap' => $pegawaiBelumLengkap,
            ],
        ];

        return view('\Modules\Kepegawaian\Views\cuti\sisa_cuti\index', $data);
    }

    public function rekap()
    {
        $tahun = (int) ($this->request->getGet('tahun') ?: date('Y'));
        $bulan = (int) ($this->request->getGet('bulan') ?: 0);
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $kelompokRaw = $this->request->getGet('kelompok');
        $statusRaw   = $this->request->getGet('status_pegawai');
        $kelompok      = ($kelompokRaw === null) ? 'sekretariat' : trim((string) $kelompokRaw);
        $statusPegawai = ($statusRaw === null) ? 'aktif' : trim((string) $statusRaw);
        $page = max(1, (int) ($this->request->getGet('page_rekap') ?? 1));
        $cutiJoin = "rc.pegawai_id=p.id AND rc.status='disetujui' AND YEAR(rc.tanggal_mulai)=" . $tahun;
        if ($bulan >= 1 && $bulan <= 12) {
            $cutiJoin .= ' AND MONTH(rc.tanggal_mulai)=' . $bulan;
        }
        $builder = db_connect()->table('pegawai p')
            ->select('p.id AS pegawai_id,p.nama,p.nip,p.status AS status_pegawai,u.nama AS unit,j.nama AS jabatan,cj.nama AS jenis_cuti,COALESCE(SUM(rc.lama_cuti),0) AS total_hari,COUNT(rc.id) AS jumlah_cuti')
            ->join('riwayat_cuti rc', $cutiJoin, 'left')
            ->join('unit_kerja u', 'u.id=p.unit_id', 'left')
            ->join('jabatan j', 'j.id=p.jabatan_id', 'left')
            ->join('cuti_jenis cj', 'cj.id=rc.jenis_cuti_id', 'left')
            ->groupBy('p.id,p.nama,p.nip,p.status,u.nama,j.nama,cj.nama')
            ->orderBy('p.nama', 'ASC');
        if ($keyword !== '') $builder->like('p.nama', $keyword);
        if (in_array($kelompok, ['komisioner', 'sekretariat'], true)) $builder->where('p.kelompok', $kelompok);
        if (in_array($statusPegawai, ['aktif', 'nonaktif'], true)) $builder->where('p.status', $statusPegawai);
        $rekap = [];
        foreach ($builder->get()->getResultArray() as $row) {
            $id = (int) $row['pegawai_id'];
            if (!isset($rekap[$id])) $rekap[$id] = ['nama'=>$row['nama'],'nip'=>$row['nip'],'unit'=>$row['unit'] ?: '-','jabatan'=>$row['jabatan'] ?: '-','status_pegawai'=>$row['status_pegawai'],'jumlah_cuti'=>0,'total_hari'=>0,'jenis'=>[]];
            $rekap[$id]['jumlah_cuti'] += (int) $row['jumlah_cuti']; $rekap[$id]['total_hari'] += (int) $row['total_hari'];
            if ((int) $row['jumlah_cuti'] > 0) { $jenis = $row['jenis_cuti'] ?: 'Lainnya'; $rekap[$id]['jenis'][$jenis] = ($rekap[$id]['jenis'][$jenis] ?? 0) + (int) $row['total_hari']; }
        }
        $rekapCuti = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->sortRekapByStrukturDanMasaTugas($rekap);
        $pager = \Config\Services::pager();
        $pager->makeLinks($page, 10, count($rekapCuti), 'bootstrap', 0, 'rekap');
        $rekapCuti = array_slice($rekapCuti, ($page - 1) * 10, 10);
        return view('Modules\Kepegawaian\Views\cuti\sisa_cuti\rekap', compact('rekapCuti', 'tahun', 'bulan', 'keyword', 'kelompok', 'statusPegawai', 'pager'));
    }

    public function form()
    {
        $data['pegawai'] = $this->pegawaiModel
            ->select('id, nama')
            ->where('kelompok', 'sekretariat')
            ->whereIn('jenis_kepegawaian', ['PNS', 'PPPK'])
            ->orderBy('nama', 'ASC')
            ->findAll();

        $data['tahunSekarang'] = date('Y');
        return view('\Modules\Kepegawaian\Views\cuti\sisa_cuti\form_manual', $data);
    }


    public function save()
    {
        $pegawai_id = $this->request->getPost('pegawai_id');
        $tahun = $this->request->getPost('tahun');

        $pegawai = $this->pegawaiModel
            ->select('id, kelompok, jenis_kepegawaian')
            ->find($pegawai_id);

        $jenis = strtoupper(trim((string) ($pegawai['jenis_kepegawaian'] ?? '')));
        if (!$pegawai || ($pegawai['kelompok'] ?? '') !== 'sekretariat' || !in_array($jenis, ['PNS', 'PPPK'], true)) {
            return redirect()->back()->withInput()->with('error', 'Sisa cuti hanya untuk pegawai sekretariat berstatus PNS/PPPK.');
        }

        $data = [
            'pegawai_id' => $pegawai_id,
            'tahun'      => $tahun,
            'hak_cuti'   => $this->request->getPost('hak_cuti'),
            'terpakai'   => $this->request->getPost('terpakai'),
        ];

        $existing = $this->sisaCutiModel
            ->where('pegawai_id', $pegawai_id)
            ->where('tahun', $tahun)
            ->first();

        if ($existing) {
            $this->sisaCutiModel->update($existing['id'], $data);
        } else {
            $this->sisaCutiModel->insert($data);
        }

        return redirect()->to('admin/sisa-cuti')->with('success', 'Data sisa cuti berhasil disimpan.');
    }

    public function delete($id)
    {
        $this->sisaCutiModel->delete($id);
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
    }

    public function generateAwal()
    {
        $pegawaiList = $this->pegawaiModel
            ->where('kelompok', 'sekretariat')
            ->where('status', 'aktif')
            ->whereIn('jenis_kepegawaian', ['PNS', 'PPPK'])
            ->findAll();
        $tahunSekarang = date('Y');
        $tahunList = [$tahunSekarang, $tahunSekarang - 1, $tahunSekarang - 2];
        $jumlah = 0;

        foreach ($pegawaiList as $p) {
            foreach ($tahunList as $tahun) {
                $cek = $this->sisaCutiModel
                    ->where('pegawai_id', $p['id'])
                    ->where('tahun', $tahun)
                    ->first();

                if (!$cek) {
                    $hak = ($tahun == $tahunSekarang) ? 12 : 6;
                    $this->sisaCutiModel->insert([
                        'pegawai_id' => $p['id'],
                        'tahun'      => $tahun,
                        'hak_cuti'   => $hak,
                        'terpakai'   => 0,
                        // 'sisa'       => $hak, ==> stored generated
                    ]);
                    $jumlah++;
                }
            }
        }

        return redirect()->back()->with('success', "Generate awal selesai: {$jumlah} baris baru (Sekretariat PNS/PPPK).");
    }

    public function download()
    {
        $output = strtolower((string) ($this->request->getGet('output') ?? 'pdf'));
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $tahunSekarang = (int) date('Y');

        $builder = $this->sisaCutiModel
            ->select("
                pegawai.id,
                pegawai.nama,
                jabatan.nama AS nama_jabatan,
                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.hak_cuti END) AS hak_cuti_N,
                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.terpakai END) AS terpakai_N,
                MAX(CASE WHEN sisa_cuti.tahun = {$tahunSekarang} THEN sisa_cuti.sisa END) AS sisa_N,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.hak_cuti END) AS hak_cuti_N1,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.terpakai END) AS terpakai_N1,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 1) . " THEN sisa_cuti.sisa END) AS sisa_N1,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.hak_cuti END) AS hak_cuti_N2,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.terpakai END) AS terpakai_N2,
                MAX(CASE WHEN sisa_cuti.tahun = " . ($tahunSekarang - 2) . " THEN sisa_cuti.sisa END) AS sisa_N2
            ")
            ->join('pegawai', 'pegawai.id = sisa_cuti.pegawai_id', 'inner')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.kelompok', 'sekretariat')
            ->where('pegawai.status', 'aktif')
            ->whereIn('pegawai.jenis_kepegawaian', ['PNS', 'PPPK'])
            ->groupBy('pegawai.id, pegawai.nama, jabatan.nama')
            ->orderBy('pegawai.nama', 'ASC');

        if ($keyword !== '') {
            $builder->like('pegawai.nama', $keyword);
        }

        $rawRows = $builder->findAll();
        $strukturModel = new \Modules\Kepegawaian\Models\PengaturanStrukturModel();
        $pltMap = $strukturModel->getActivePltInfoByPegawaiIds(array_column($rawRows, 'id'));
        $byId = [];
        foreach ($rawRows as $r) {
            $pid = (int) $r['id'];
            $jabDef = trim((string) ($r['nama_jabatan'] ?? ''));
            $pltLabels = $pltMap[$pid]['labels'] ?? [];
            $r['jabatan_label'] = !empty($pltLabels)
                ? implode(' / ', $pltLabels) . ($jabDef !== '' ? ' • ' . $jabDef : '')
                : ($jabDef !== '' ? $jabDef : '-');
            $byId[$pid] = $r;
        }
        $rows = $strukturModel->sortRekapByStrukturDanMasaTugas($byId);
        if ($output === 'excel' || $output === 'xlsx') {
            return $this->downloadExcel($rows, $tahunSekarang);
        }

        return $this->downloadPdf($rows, $tahunSekarang);
    }

    private function downloadPdf(array $rows, int $tahunSekarang)
    {
        helper('cetak');

        $html = view('\Modules\Kepegawaian\Views\cuti\sisa_cuti\cetak_pdf', [
            'rows' => $rows,
            'tahunSekarang' => $tahunSekarang,
            'downloadedAt' => date('d-m-Y H:i:s'),
        ]);

        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetAuthor('DOKU');
        $pdf->SetTitle('Rekap Sisa Cuti');
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->footerLeft = 'Rekap Sisa Cuti Pegawai';
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('rekap_sisa_cuti_' . date('Ymd_His') . '.pdf', 'D');
        exit;
    }

    private function downloadExcel(array $rows, int $tahunSekarang)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Sisa Cuti');

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'REKAP SISA CUTI PEGAWAI (SEKRETARIAT PNS/PPPK)');
        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', 'Tahun ' . $tahunSekarang . ', ' . ($tahunSekarang - 1) . ', ' . ($tahunSekarang - 2));

        $sheet->mergeCells('A4:A5');
        $sheet->mergeCells('B4:B5');
        $sheet->mergeCells('C4:E4');
        $sheet->mergeCells('F4:H4');
        $sheet->mergeCells('I4:K4');

        $sheet->setCellValue('A4', 'No');
        $sheet->setCellValue('B4', 'Nama Pegawai');
        $sheet->setCellValue('C4', (string) $tahunSekarang);
        $sheet->setCellValue('F4', (string) ($tahunSekarang - 1));
        $sheet->setCellValue('I4', (string) ($tahunSekarang - 2));

        $sheet->fromArray(['Hak', 'Pakai', 'Sisa', 'Hak', 'Pakai', 'Sisa', 'Hak', 'Pakai', 'Sisa'], null, 'C5');

        $sheet->getStyle('A4:K5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4F4F4F']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $rowNum = 6;
        $no = 1;
        foreach ($rows as $row) {
            $sheet->setCellValue('A' . $rowNum, $no++);
            $sheet->setCellValue('B' . $rowNum, (string) ($row['nama'] ?? '-'));
            $sheet->setCellValue('C' . $rowNum, (int) ($row['hak_cuti_N'] ?? 0));
            $sheet->setCellValue('D' . $rowNum, (int) ($row['terpakai_N'] ?? 0));
            $sheet->setCellValue('E' . $rowNum, (int) ($row['sisa_N'] ?? 0));
            $sheet->setCellValue('F' . $rowNum, (int) ($row['hak_cuti_N1'] ?? 0));
            $sheet->setCellValue('G' . $rowNum, (int) ($row['terpakai_N1'] ?? 0));
            $sheet->setCellValue('H' . $rowNum, (int) ($row['sisa_N1'] ?? 0));
            $sheet->setCellValue('I' . $rowNum, (int) ($row['hak_cuti_N2'] ?? 0));
            $sheet->setCellValue('J' . $rowNum, (int) ($row['terpakai_N2'] ?? 0));
            $sheet->setCellValue('K' . $rowNum, (int) ($row['sisa_N2'] ?? 0));
            $rowNum++;
        }

        $sheet->getStyle('A6:K' . max(6, $rowNum - 1))->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'rekap_sisa_cuti_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    public function edit($id)
    {
        $row = $this->sisaCutiModel
            ->select('sisa_cuti.*, pegawai.nama')
            ->join('pegawai', 'pegawai.id = sisa_cuti.pegawai_id')
            ->find($id);

        if (!$row) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        return view('\Modules\Kepegawaian\Views\cuti\sisa_cuti\form_manual', [
            'mode' => 'edit',
            'row'  => $row,
            'tahunSekarang' => date('Y'),
        ]);
    }

    public function update($id)
    {
        $hakCuti  = (int) $this->request->getPost('hak_cuti');
        $terpakai = (int) $this->request->getPost('terpakai');

        if ($hakCuti < 0 || $terpakai < 0) {
            return redirect()->back()->withInput()->with('error', 'Hak cuti dan cuti terpakai tidak boleh bernilai negatif.');
        }

        if ($terpakai > $hakCuti) {
            return redirect()->back()->withInput()->with('error', 'Cuti terpakai tidak boleh melebihi hak cuti.');
        }

        $data = [
            'hak_cuti'   => $hakCuti,
            'terpakai'   => $terpakai,
            'last_update'=> date('Y-m-d H:i:s'),
        ];

        $this->sisaCutiModel->update($id, $data);

        return redirect()->to('admin/sisa-cuti')
            ->with('success', 'Data sisa cuti berhasil diperbarui');
    }


}
