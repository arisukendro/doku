<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\CutiModel;
use Modules\Kepegawaian\Models\CutiJenisModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\CutiApprovalModel;
use Modules\Kepegawaian\Models\PengaturanCutiModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class AdminCuti extends BaseController
{
    protected CutiModel $cutiModel;
    protected PegawaiModel $pegawaiModel;
    protected CutiJenisModel $jenisModel;

    public function __construct()
    {
        $this->cutiModel    = new CutiModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->jenisModel   = new CutiJenisModel();
    }

    /**
     * ======================================================
     * INDEX — DAFTAR CUTI SEMUA PEGAWAI (ADMIN)
     * ======================================================
     */
    public function index()
{
    helper('tanggal');

    $cutiModel = new \Modules\Kepegawaian\Models\CutiModel();
    // ===============================
    // AMBIL FILTER
    // ===============================
    $nama   = trim($this->request->getGet('nama'));
    $tahun  = $this->request->getGet('tahun');
    $status = $this->request->getGet('status');

    // ===============================
    // BASE QUERY
    // ===============================
    $builder = $cutiModel
        ->select([
            'riwayat_cuti.*',
            'pegawai.nama AS nama_pegawai',
            'jabatan.nama AS nama_jabatan',
            'unit_kerja.nama AS nama_unit',
            'unit_kerja.singkatan AS singkatan_unit',
        ])
        ->join('pegawai', 'pegawai.id = riwayat_cuti.pegawai_id', 'left')
        ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
        ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

    // ===============================
    // FILTER NAMA
    // ===============================
    if ($nama !== '') {
        $builder->like('pegawai.nama', $nama);
    }

    // ===============================
    // FILTER TAHUN
    // ===============================
   if (!empty($tahun)) {
        $builder->where('YEAR(riwayat_cuti.tanggal_mulai)', $tahun);
    }


    // ===============================
    // FILTER STATUS 
    // ===============================
    if (!empty($status)) {
        $builder->where('riwayat_cuti.status', $status);
    }

    // ===============================
    // AMBIL LIST TAHUN DARI DATA CUTI
    // ===============================
    $db = \Config\Database::connect();
    $tahunList = $db->table('riwayat_cuti')
        ->select('YEAR(tanggal_mulai) AS tahun', false)
        ->groupBy('YEAR(tanggal_mulai)')
        ->orderBy('tahun', 'DESC')
        ->get()
        ->getResultArray();

    $tahunList = array_column($tahunList, 'tahun');

    $pegawaiList = $this->pegawaiModel
        ->select('pegawai.*, jabatan.nama AS nama_jabatan')
        ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
        ->orderBy('pegawai.nama', 'ASC')
        ->findAll();
    $unitList = (new \Modules\Kepegawaian\Models\UnitKerjaModel())
        ->orderBy('nama', 'ASC')
        ->findAll();

    $pengaturanCuti = (new \Modules\Kepegawaian\Models\PengaturanCutiModel())
        ->first(); // karena hanya 1 baris
    $jenisCutiList = $this->jenisModel
        ->orderBy('nama', 'ASC')
        ->findAll();

    // ===============================
    // ORDER + PAGINATE
    // ===============================
    $cuti = $builder
        ->orderBy('riwayat_cuti.created_at', 'DESC')
        ->paginate(10);

    return view('Modules\Kepegawaian\Views\cuti\admin\index', [
        'cuti'   => $cuti,
        'pager'  => $cutiModel->pager,
        'nama'   => $nama,
        'tahun'  => $tahun,
        'status' => $status,
        'tahunList' => $tahunList, 
        'pegawaiList' => $pegawaiList,
        'unitList' => $unitList,
        'pengaturanCuti' => $pengaturanCuti,
        'jenisCutiList' => $jenisCutiList,
    ]);
}


    /**
     * ======================================================
     * DETAIL — DETAIL CUTI PEGAWAI (ADMIN)
     * ======================================================
     */

    public function detail(int $id)
    {
        helper(['tanggal']);

        $cutiModel     = new \Modules\Kepegawaian\Models\CutiModel();
        $pegawaiModel  = new \Modules\Kepegawaian\Models\PegawaiModel();
        $jabatanModel  = new \Modules\Kepegawaian\Models\JabatanModel();
        $unitModel     = new \Modules\Kepegawaian\Models\UnitKerjaModel();
        $jenisModel    = new \Modules\Kepegawaian\Models\CutiJenisModel();
        $approvalModel = new CutiApprovalModel();
        $cutiService   = new \Modules\Kepegawaian\Services\CutiService();

        $cuti = $cutiModel->find($id);
        if (!$cuti) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data cuti tidak ditemukan');
        }

        $pegawai = $pegawaiModel->find($cuti['pegawai_id']);
        $jabatan = $jabatanModel->find($pegawai['jabatan_id'] ?? null);
        $unit    = $unitModel->find($pegawai['unit_id'] ?? null);
        $jenis   = $jenisModel->find($cuti['jenis_cuti_id'] ?? null);

        // ===============================
        // APPROVAL LEVEL 1 & 2
        // ===============================
        $jabatanApproverExpr = db_connect()->fieldExists('jabatan_approver_label', 'cuti_approval')
            ? 'COALESCE(cuti_approval.jabatan_approver_label, jabatan.nama) AS jabatan_approver'
            : 'jabatan.nama AS jabatan_approver';

        $approvals = $approvalModel
            ->select([
                'cuti_approval.level',
                'cuti_approval.status',
                'cuti_approval.keterangan',
                'pegawai.nama AS nama_approver',
                $jabatanApproverExpr,
            ])
            ->join('pegawai', 'pegawai.id = cuti_approval.approver_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('cuti_approval.cuti_id', $id)
            ->orderBy('cuti_approval.level', 'ASC')
            ->findAll();

        $approvalLv1 = null;
        $approvalLv2 = null;

        foreach ($approvals as $row) {
            if ((int)$row['level'] === 1) $approvalLv1 = $row;
            if ((int)$row['level'] === 2) $approvalLv2 = $row;
        }

        return view('Modules\Kepegawaian\Views\cuti\admin\detail', [
            'cuti'         => $cuti,
            'pegawai'      => $pegawai,
            'jabatan'      => $jabatan,
            'unit'         => $unit,
            'jenis'        => $jenis,
            'sisaCuti'     => $cutiService->getSisaCutiPegawai($pegawai['id']),
            'approvalLv1'  => $approvalLv1,
            'approvalLv2'  => $approvalLv2,
        ]);
    }

public function rekap()
{
    helper(['tanggal']);

    $tanggalMulai = (string) ($this->request->getGet('tanggal_mulai') ?? '');
    $tanggalSelesai = (string) ($this->request->getGet('tanggal_selesai') ?? '');
    $format = $this->request->getGet('format') ?? 'pdf';
    $kelompok = trim((string) ($this->request->getGet('kelompok') ?? ''));
    $bulan = (int) ($this->request->getGet('bulan') ?? 0);
    $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
    $statusPegawai = trim((string) ($this->request->getGet('status_pegawai') ?? ''));

    if (!$tanggalMulai || !$tanggalSelesai || $tanggalMulai > $tanggalSelesai) {
        return redirect()->back()->with('error', 'Periode tanggal rekap tidak valid');
    }

    // ===============================
    // AMBIL DATA CUTI
    // ===============================
    $builder = $this->cutiModel
        ->select([
            'pegawai.id AS pegawai_id',
            'pegawai.nama',
            'pegawai.nip',
            'unit_kerja.nama AS unit',
            'jabatan.nama AS jabatan',
            'pegawai.kelompok',
            'riwayat_cuti.status',
            'cuti_jenis.nama AS jenis_cuti',
            'riwayat_cuti.alasan_cuti',
            'riwayat_cuti.tanggal_mulai',
            'riwayat_cuti.tanggal_selesai',
            'riwayat_cuti.lama_cuti',
        ])
        ->join('pegawai', 'pegawai.id = riwayat_cuti.pegawai_id')
        ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
        ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
        ->join('cuti_jenis', 'cuti_jenis.id = riwayat_cuti.jenis_cuti_id', 'left')
        ->where('riwayat_cuti.tanggal_mulai <=', $tanggalSelesai)
        ->where('riwayat_cuti.tanggal_selesai >=', $tanggalMulai)
        ->where('riwayat_cuti.status', 'disetujui')
        ->orderBy('pegawai.nama', 'ASC')
        ->orderBy('riwayat_cuti.tanggal_mulai', 'ASC');

    if ($kelompok !== '') {
        $builder->where('pegawai.kelompok', $kelompok);
    }
    if ($bulan >= 1 && $bulan <= 12) $builder->where('MONTH(riwayat_cuti.tanggal_mulai)', $bulan);
    if ($keyword !== '') $builder->like('pegawai.nama', $keyword);
    if (in_array($statusPegawai, ['aktif', 'nonaktif'], true)) $builder->where('pegawai.status', $statusPegawai);

    $rows = $builder->findAll();

    // ===============================
    // NORMALISASI → 1 PEGAWAI 1 BARIS
    // ===============================
    $rekap = [];

    foreach ($rows as $r) {
        $pegawaiId = $r['pegawai_id'];

        if (!isset($rekap[$pegawaiId])) {
            $rekap[$pegawaiId] = [
            'nama'       => $r['nama'],
                'nip'        => $r['nip'],
                'unit'       => $r['unit'] ?? '-',
                'jabatan'    => $r['jabatan'] ?? '-',
                'total_hari' => 0, 'jenis' => [], 'sisa_cuti' => [],
            ];
        }

        $jenisCuti = trim((string) ($r['jenis_cuti'] ?? 'Lainnya')) ?: 'Lainnya';
        $rekap[$pegawaiId]['jenis'][$jenisCuti] = ($rekap[$pegawaiId]['jenis'][$jenisCuti] ?? 0) + (int) $r['lama_cuti'];
        $rekap[$pegawaiId]['total_hari'] += (int) $r['lama_cuti'];
    }

    foreach ($rekap as $pegawaiId => &$item) {
        $item['sisa_cuti'] = (new \Modules\Kepegawaian\Services\CutiService())->getSisaCutiPegawai((int) $pegawaiId);
    }
    unset($item);

    $hanyaAmbilCuti = ((string) ($this->request->getGet('hanya_ambil_cuti') ?? '1')) === '1';

    if (!$hanyaAmbilCuti) {
        $pegawaiAll = (new \Modules\Kepegawaian\Models\PegawaiModel())
            ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.status, jabatan.nama AS jabatan, unit_kerja.nama AS unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');
        if ($kelompok !== '') {
            $pegawaiAll->where('pegawai.kelompok', $kelompok);
        }
        if ($keyword !== '') {
            $pegawaiAll->like('pegawai.nama', $keyword);
        }
        if (in_array($statusPegawai, ['aktif', 'nonaktif'], true)) {
            $pegawaiAll->where('pegawai.status', $statusPegawai);
        }
        foreach ($pegawaiAll->findAll() as $p) {
            $pid = (int) $p['id'];
            if (!isset($rekap[$pid])) {
                $rekap[$pid] = [
                    'nama'       => $p['nama'],
                    'nip'        => $p['nip'],
                    'unit'       => $p['unit'] ?: '-',
                    'jabatan'    => $p['jabatan'] ?: '-',
                    'total_hari' => 0,
                    'jumlah_cuti'=> 0,
                    'jenis'      => [],
                    'sisa_cuti'  => (new \Modules\Kepegawaian\Services\CutiService())->getSisaCutiPegawai($pid),
                ];
            }
        }
    }
    $rekap = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
        ->sortRekapByStrukturDanMasaTugas($rekap);

    // ===============================
    // OUTPUT PDF / EXCEL
    // ===============================
    if ($format === 'excel') {
        return $this->rekapExcel(array_values($rekap), $tanggalMulai, $tanggalSelesai, $kelompok);
    }

    $pengaturanApp = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->find(1);
    $html = view('Modules\Kepegawaian\Views\cuti\admin\rekap_pdf', [
        'tanggalMulai' => $tanggalMulai, 'tanggalSelesai' => $tanggalSelesai,
        'rekap' => $rekap, 'kelompok' => $kelompok, 'statusPegawai' => $statusPegawai,
        'pengaturanApp' => $pengaturanApp,
    ]);

    $pdf = new class ('L', 'mm', 'A4', true, 'UTF-8', false) extends \TCPDF {
        public function Footer()
        {
            $this->SetY(-12);
            $this->SetFont('helvetica', '', 8);
            $this->SetTextColor(0, 0, 0);
            $this->Cell(0, 8, 'Halaman ' . $this->getAliasNumPage() . ' dari ' . $this->getAliasNbPages(), 0, 0, 'R');
        }
    };
    $pdf->SetCreator('DOKU');
    $pdf->SetAuthor('DOKU');
    $pdf->SetTitle('Rekap Cuti Pegawai');
    $pdf->SetMargins(12, 10, 12);
    $pdf->SetAutoPageBreak(true, 16);
    $pdf->SetPrintHeader(false);
    $pdf->SetPrintFooter(true);
    $pdf->AddPage();
    $pdf->writeHTML($html, true, false, true, false, '');

    $filename = 'rekap_cuti_' . date('Ymd_His') . '.pdf';
    $pdf->Output($filename, 'D');
    exit;
}

private function rekapExcel(array $rows, string $tanggalMulai, string $tanggalSelesai, string $kelompok)
{
    helper(['tanggal']);

    $pengaturanApp = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->find(1);

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Rekap Cuti');

    $logoPath = FCPATH . 'assets/images/logo.png';
    if (file_exists($logoPath)) {
        $drawing = new Drawing();
        $drawing->setPath($logoPath);
        $drawing->setHeight(60);
        $drawing->setCoordinates('A1');
        $drawing->setWorksheet($sheet);
    }

    $sheet->mergeCells('B1:I1');
    $sheet->setCellValue('B1', 'KOMISI PEMILIHAN UMUM ' . strtoupper((string) ($pengaturanApp['kabkota'] ?? '')));
    $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(14);

    $sheet->mergeCells('B2:I2');
    $sheet->setCellValue('B2', 'REKAP CUTI PEGAWAI');
    $sheet->getStyle('B2')->getFont()->setBold(true)->setSize(12);

    $sheet->mergeCells('B3:I3');
    $sheet->setCellValue('B3', "Periode: {$tanggalMulai} s.d. {$tanggalSelesai} | Kelompok: " . ($kelompok ?: 'Semua'));
    $sheet->getStyle('B3')->getFont()->setSize(10);

    $sheet->fromArray(
        ['No', 'Nama', 'NIP', 'Subbag/Unit', 'Jabatan', 'Jumlah Cuti', 'Rincian Jenis Cuti', 'Sisa Cuti', 'Total Hari'],
        null,
        'A5'
    );
    $sheet->getStyle('A5:I5')->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => '4F4F4F'],
        ],
        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        'borders' => [
            'allBorders' => ['borderStyle' => Border::BORDER_THIN],
        ],
    ]);

    $row = 6;
    $no = 1;
    foreach ($rows as $r) {
        $sheet->setCellValue("A{$row}", $no++);
        $sheet->setCellValue("B{$row}", (string) ($r['nama'] ?? '-'));
        $sheet->setCellValueExplicit("C{$row}", (string) ($r['nip'] ?? '-'), DataType::TYPE_STRING);
        $sheet->setCellValue("D{$row}", (string) ($r['unit'] ?? '-'));
        $sheet->setCellValue("E{$row}", (string) ($r['jabatan'] ?? '-'));
        $sheet->setCellValue("F{$row}", count($r['jenis'] ?? []));
        $sheet->setCellValue("G{$row}", implode(', ', array_map(static fn($k, $v) => $k . ': ' . $v . ' hari', array_keys($r['jenis'] ?? []), $r['jenis'] ?? [])));
        $sheet->setCellValue("H{$row}", implode(', ', array_map(static fn(array $saldo): string => ($saldo['tahun'] ?? '-') . ': ' . ($saldo['sisa'] ?? 0), $r['sisa_cuti'] ?? [])));
        $sheet->setCellValue("I{$row}", (int) ($r['total_hari'] ?? 0) . ' hari');

        $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
            'alignment' => [
                'vertical' => Alignment::VERTICAL_TOP,
                'wrapText' => true,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
        ]);
        $row++;
    }

    foreach (range('A', 'I') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    $filename = 'rekap_cuti_' . date('Ymd_His') . '.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment; filename=\"{$filename}\"");
    header('Cache-Control: max-age=0');

    (new Xlsx($spreadsheet))->save('php://output');
    exit;
}


    /**
     * ======================================================
     * SIMPAN PENGATURAN CUTI (PEJABAT BERWENANG)
     * ======================================================
     */
    public function simpanPengaturan()
    {
        $pegawaiId = $this->request->getPost('pegawai_id');

        if (!$pegawaiId) {
            return redirect()->back()->with('error', 'Pejabat wajib dipilih');
        }

        $model = new \Modules\Kepegawaian\Models\PengaturanCutiModel();
        $existing = $model->first(); // 🔥 HANYA SATU BARIS

        if ($existing) {
            // ✅ UPDATE BARIS YANG SAMA
            $model->update($existing['id'], [
                'pegawai_id' => $pegawaiId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            // (opsional, hanya jika tabel masih kosong)
            $model->insert([
                'pegawai_id' => $pegawaiId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', 'Pengaturan cuti berhasil disimpan');
    }

    public function saveJenisCuti()
    {
        $id = (int) ($this->request->getPost('id') ?? 0);
        $nama = trim((string) $this->request->getPost('nama'));
        $potongSaldo = (int) ($this->request->getPost('potong_saldo') ?? 1);
        $maxHariRaw = trim((string) $this->request->getPost('max_hari'));
        $keterangan = trim((string) $this->request->getPost('keterangan'));

        if ($nama === '') {
            return redirect()->back()->with('error', 'Nama jenis cuti wajib diisi');
        }

        $maxHari = null;
        if ($maxHariRaw !== '') {
            if (!ctype_digit($maxHariRaw) || (int) $maxHariRaw <= 0) {
                return redirect()->back()->with('error', 'Maksimal hari harus angka lebih dari 0');
            }
            $maxHari = (int) $maxHariRaw;
        }

        $data = [
            'nama' => $nama,
            'potong_saldo' => $potongSaldo === 1 ? 1 : 0,
            'max_hari' => $maxHari,
            'keterangan' => $keterangan !== '' ? $keterangan : null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($id > 0) {
            $exists = $this->jenisModel->find($id);
            if (!$exists) {
                return redirect()->back()->with('error', 'Jenis cuti tidak ditemukan');
            }
            $this->jenisModel->update($id, $data);
            return redirect()->back()->with('success', 'Jenis cuti berhasil diperbarui');
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $this->jenisModel->insert($data);

        return redirect()->back()->with('success', 'Jenis cuti berhasil ditambahkan');
    }

    public function deleteJenisCuti(int $id)
    {
        $jenis = $this->jenisModel->find($id);
        if (!$jenis) {
            return redirect()->back()->with('error', 'Jenis cuti tidak ditemukan');
        }

        $dipakai = $this->cutiModel
            ->where('jenis_cuti_id', $id)
            ->countAllResults();

        if ($dipakai > 0) {
            return redirect()->back()->with('error', 'Jenis cuti tidak bisa dihapus karena sudah dipakai pada riwayat cuti');
        }

        $this->jenisModel->delete($id);
        return redirect()->back()->with('success', 'Jenis cuti berhasil dihapus');
    }

    /**
     * ======================================================
     * CATAT CUTI EKSTERNAL / SK PROVINSI (ADMIN)
     * ======================================================
     */
    public function catatEksternal()
    {
        if (!in_array(session('level'), ['admin', 'super'], true)) {
            return redirect()->to(site_url('admin/cuti'))
                ->with('error', 'Akses ditolak. Hanya admin yang dapat mencatatkan cuti eksternal.');
        }

        $rules = [
            'pegawai_id'      => 'required|numeric',
            'jenis_cuti_id'   => 'required|numeric',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
            'nomor_sk'        => 'required|string|max_length[150]',
            'tanggal_sk'      => 'permit_empty|valid_date',
            'alasan_cuti'     => 'permit_empty|string',
            'berkas_lampiran' => 'permit_empty|ext_in[berkas_lampiran,pdf,jpg,jpeg,png]|max_size[berkas_lampiran,5120]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $pegawaiId = (int) $this->request->getPost('pegawai_id');
        $berkasLampiran = null;

        $file = $this->request->getFile('berkas_lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $tahun = date('Y');
            $folder = FCPATH . "uploads/cuti/lampiran/{$tahun}";
            if (!is_dir($folder)) {
                mkdir($folder, 0775, true);
            }
            $namaFile = $file->getRandomName();
            $file->move($folder, $namaFile);
            $berkasLampiran = "cuti/lampiran/{$tahun}/{$namaFile}";
        }

        $data = [
            'jenis_cuti_id'      => (int) $this->request->getPost('jenis_cuti_id'),
            'tanggal_mulai'      => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai'    => $this->request->getPost('tanggal_selesai'),
            'nomor_sk'           => trim((string) $this->request->getPost('nomor_sk')),
            'tanggal_sk'         => $this->request->getPost('tanggal_sk') ?: null,
            'alasan_cuti'        => trim((string) $this->request->getPost('alasan_cuti')),
            'alamat_selama_cuti' => trim((string) $this->request->getPost('alamat_selama_cuti')),
            'no_hp'              => trim((string) $this->request->getPost('no_hp')),
            'abaikan_saldo'      => (bool) $this->request->getPost('abaikan_saldo'),
            'berkas_lampiran'    => $berkasLampiran,
        ];

        try {
            $cutiService = new \Modules\Kepegawaian\Services\CutiService();
            $adminPegawaiId = (int) (session('pegawai_id') ?? 0);
            $cutiId = $cutiService->catatCutiEksternal($pegawaiId, $data, $adminPegawaiId);

            return redirect()->to(site_url('admin/cuti'))
                ->with('success', 'Data cuti eksternal / SK Provinsi berhasil dicatatkan dengan status Disetujui.');
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Hitung lama hari kerja via AJAX
     */
    public function hitungHariCuti()
    {
        $mulai = $this->request->getGet('mulai');
        $selesai = $this->request->getGet('selesai');

        if (!$mulai || !$selesai || $mulai > $selesai) {
            return $this->response->setJSON(['status' => 'error', 'hari' => 0]);
        }

        $cutiService = new \Modules\Kepegawaian\Services\CutiService();
        $hari = $cutiService->hitungLamaCuti($mulai, $selesai);

        return $this->response->setJSON([
            'status' => 'success',
            'hari'   => $hari,
        ]);
    }


}
