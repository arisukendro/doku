<?php

namespace Modules\DaftarInformasi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\DaftarInformasi\Models\DipLinkReportModel;
use Modules\DaftarInformasi\Models\DipPermohonanInformasiModel;
use Modules\DaftarInformasi\Models\DipPermohonanRiwayatModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use TCPDF;

class PermohonanInformasi extends BaseController
{
    protected DipPermohonanInformasiModel $permohonanModel;
    protected DipLinkReportModel $linkReportModel;
    protected DipPermohonanRiwayatModel $riwayatModel;

    public function __construct()
    {
        $this->permohonanModel = new DipPermohonanInformasiModel();
        $this->linkReportModel = new DipLinkReportModel();
        $this->riwayatModel = new DipPermohonanRiwayatModel();
        helper(['form', 'url', 'cetak']);
    }

    public function index()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $q = trim((string) $this->request->getGet('q'));

        $permohonanModel = clone $this->permohonanModel;
        if ($q !== '') {
            $permohonanModel
                ->groupStart()
                ->like('nomor_permohonan', $q)
                ->orLike('nama_pemohon', $q)
                ->orLike('email', $q)
                ->groupEnd();
        }

        $permohonan = $permohonanModel
            ->orderBy('created_at', 'DESC')
            ->paginate(10, 'permohonan');
        $permohonanPager = $permohonanModel->pager;

        $laporanLinkModel = clone $this->linkReportModel;
        $laporanLink = $laporanLinkModel
            ->select('dip_link_report.*, dip_item.nama_dokumen')
            ->join('dip_item', 'dip_item.id = dip_link_report.item_id', 'left')
            ->orderBy('dip_link_report.created_at', 'DESC')
            ->paginate(10, 'broken_link');
        $laporanLinkPager = $laporanLinkModel->pager;

        $permohonanStatusCounts = [];
        foreach (['diajukan', 'diproses', 'selesai'] as $status) {
            $permohonanStatusCounts[$status] = (int) (clone $this->permohonanModel)
                ->where('status', $status)
                ->countAllResults();
        }

        $linkStatusCounts = [];
        foreach (['baru', 'ditinjau', 'selesai'] as $status) {
            $linkStatusCounts[$status] = (int) (clone $this->linkReportModel)
                ->where('status', $status)
                ->countAllResults();
        }

        $riwayatTerbaru = [];
        if (!empty($permohonan)) {
            $permohonanIds = array_map(static fn($r) => (int) ($r['id'] ?? 0), $permohonan);
            $permohonanIds = array_values(array_filter($permohonanIds));
            if (!empty($permohonanIds)) {
                $riwayatRows = $this->riwayatModel
                    ->whereIn('permohonan_id', $permohonanIds)
                    ->orderBy('id', 'DESC')
                    ->findAll();
                foreach ($riwayatRows as $row) {
                    $pid = (int) ($row['permohonan_id'] ?? 0);
                    if ($pid > 0 && !isset($riwayatTerbaru[$pid])) {
                        $riwayatTerbaru[$pid] = $row;
                    }
                }
            }
        }

        return view('Modules\\DaftarInformasi\\Views\\permohonan\\index', [
            'title' => 'Permohonan Informasi & Laporan Link',
            'q' => $q,
            'permohonan' => $permohonan,
            'permohonanPager' => $permohonanPager,
            'laporanLink' => $laporanLink,
            'laporanLinkPager' => $laporanLinkPager,
            'permohonanStatusCounts' => $permohonanStatusCounts,
            'linkStatusCounts' => $linkStatusCounts,
            'riwayatTerbaru' => $riwayatTerbaru,
            'canManage' => true,
        ]);
    }

    public function cetakRegister()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $tanggalAwal = trim((string) $this->request->getPost('tanggal_awal'));
        $tanggalAkhir = trim((string) $this->request->getPost('tanggal_akhir'));
        $format = strtolower(trim((string) $this->request->getPost('format')));
        $isValidDate = static function (string $date): bool {
            $parsed = \DateTime::createFromFormat('!Y-m-d', $date);
            return $parsed !== false && $parsed->format('Y-m-d') === $date;
        };

        if (!$isValidDate($tanggalAwal) || !$isValidDate($tanggalAkhir) || $tanggalAwal > $tanggalAkhir) {
            return redirect()->back()->with('error', 'Periode tanggal register tidak valid.');
        }
        if (!in_array($format, ['pdf', 'xlsx'], true)) {
            return redirect()->back()->with('error', 'Format register tidak valid.');
        }

        $items = (new DipPermohonanInformasiModel())
            ->where('created_at >=', $tanggalAwal . ' 00:00:00')
            ->where('created_at <=', $tanggalAkhir . ' 23:59:59')
            ->orderBy('created_at', 'ASC')
            ->findAll();

        if ($format === 'xlsx') {
            return $this->outputRegisterXlsx($items, $tanggalAwal, $tanggalAkhir);
        }

        return $this->outputRegisterPdf($items, $tanggalAwal, $tanggalAkhir);
    }

    private function outputRegisterPdf(array $items, string $tanggalAwal, string $tanggalAkhir)
    {
        $html = view('Modules\\DaftarInformasi\\Views\\permohonan\\register_pdf', [
            'items' => $items,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
        ]);

        $pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Doku');
        $pdf->SetTitle('Register Permohonan Informasi');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(10, 10, 10);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->SetFont('dejavusans', '', 8);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');

        $filename = 'Register_Permohonan_' . date('Ymd_His') . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody($pdf->Output($filename, 'S'));
    }

    private function outputRegisterXlsx(array $items, string $tanggalAwal, string $tanggalAkhir)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Register Permohonan');
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'REGISTER PERMOHONAN INFORMASI');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', 'PERIODE: ' . formatTanggalIndonesia($tanggalAwal) . ' s.d. ' . formatTanggalIndonesia($tanggalAkhir));

        $headers = ['No', 'No. Tiket', 'Tanggal Permohonan', 'Nama Pemohon', 'Email', 'No. HP', 'Informasi Diminta', 'Status'];
        foreach ($headers as $index => $header) {
            $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
            $sheet->setCellValue($column . '4', $header);
        }
        $sheet->getStyle('A4:H4')->getFont()->setBold(true);
        $sheet->getStyle('A4:H4')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('D9EAF7');

        $row = 5;
        foreach ($items as $index => $item) {
            $values = [
                $index + 1,
                $item['nomor_permohonan'] ?? '-',
                !empty($item['created_at']) ? date('d-m-Y H:i', strtotime((string) $item['created_at'])) : '-',
                $item['nama_pemohon'] ?? '-',
                $item['email'] ?? '-',
                $item['no_hp'] ?? '-',
                $item['informasi_diminta'] ?? '-',
                $item['status'] ?? '-',
            ];
            foreach ($values as $columnIndex => $value) {
                $column = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnIndex + 1);
                $sheet->setCellValue($column . $row, $value);
            }
            $row++;
        }

        foreach (range('A', 'H') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }
        $sheet->getStyle('A4:H' . max(4, $row - 1))->getAlignment()->setWrapText(true);

        $writer = new Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'register_permohonan_');
        if ($tempFile === false) {
            throw new \RuntimeException('Gagal menyiapkan file register.');
        }
        $writer->save($tempFile);
        $content = file_get_contents($tempFile);
        @unlink($tempFile);
        if ($content === false) {
            throw new \RuntimeException('Gagal membaca file register.');
        }
        $filename = 'Register_Permohonan_' . date('Ymd_His') . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($content);
    }

    public function detil($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->permohonanModel->find((int) $id);
        if (!$row) {
            return redirect()->to(site_url('permohonan-informasi'))->with('error', 'Data permohonan tidak ditemukan.');
        }

        $riwayat = $this->riwayatModel
            ->where('permohonan_id', (int) $id)
            ->orderBy('id', 'DESC')
            ->findAll();

        $ttdPemohonPath = (string) ($row['tanda_tangan_path'] ?? '');
        $ttdPenerimaPath = (string) ($row['tanda_tangan_penerima_path'] ?? '');
        $ttdPemohonExists = $ttdPemohonPath !== '' && is_file(FCPATH . ltrim($ttdPemohonPath, '/\\'));
        $ttdPenerimaExists = $ttdPenerimaPath !== '' && is_file(FCPATH . ltrim($ttdPenerimaPath, '/\\'));
        $ttdPenerimaNama = trim((string) ($row['tanda_tangan_penerima_nama'] ?? ''));
        if ($ttdPenerimaNama === '') {
            $ttdPenerimaNama = trim((string) ($riwayat[0]['processed_nama'] ?? '')) ?: '-';
        }

        return view('Modules\\DaftarInformasi\\Views\\permohonan\\detil', [
            'title' => 'Detail Permohonan Informasi',
            'item' => $row,
            'riwayat' => $riwayat,
            'ttdPemohonExists' => $ttdPemohonExists,
            'ttdPenerimaExists' => $ttdPenerimaExists,
            'ttdPenerimaNama' => $ttdPenerimaNama,
            'canManage' => true,
        ]);
    }

    public function updateStatus($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->permohonanModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Data permohonan tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['diajukan', 'diverifikasi', 'diproses', 'selesai', 'ditolak'], true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $pegawaiId = (int) (session('pegawai_id') ?? 0) ?: null;
        $namaProses = trim((string) (session('nama') ?? '')) ?: null;

        $this->permohonanModel->update((int) $id, [
            'status' => $status,
            'catatan_admin' => trim((string) $this->request->getPost('catatan_admin')) ?: null,
            'processed_by' => $pegawaiId,
        ]);

        if (db_connect()->tableExists('dip_permohonan_riwayat')) {
            $this->riwayatModel->insert([
                'permohonan_id' => (int) $id,
                'status' => $status,
                'catatan' => trim((string) $this->request->getPost('catatan_admin')) ?: null,
                'processed_by' => $pegawaiId,
                'processed_nama' => $namaProses,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->back()->with('success', 'Status permohonan berhasil diperbarui.');
    }

    public function updateLinkReportStatus($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->linkReportModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Data laporan link tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        if (!in_array($status, ['baru', 'ditinjau', 'selesai'], true)) {
            return redirect()->back()->with('error', 'Status laporan link tidak valid.');
        }

        $this->linkReportModel->update((int) $id, [
            'status' => $status,
            'catatan_admin' => trim((string) $this->request->getPost('catatan_admin')) ?: null,
        ]);

        return redirect()->back()->with('success', 'Status laporan link berhasil diperbarui.');
    }

    public function edit($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->permohonanModel->find((int) $id);
        if (!$row) {
            return redirect()->to(site_url('permohonan-informasi'))->with('error', 'Data permohonan tidak ditemukan.');
        }

        return view('Modules\\DaftarInformasi\\Views\\permohonan\\edit', [
            'title' => 'Edit Permohonan Informasi',
            'item' => $row,
            'canManage' => true,
        ]);
    }

    public function update($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->permohonanModel->find((int) $id);
        if (!$row) {
            return redirect()->to(site_url('permohonan-informasi'))->with('error', 'Data permohonan tidak ditemukan.');
        }

        $rules = [
            'nama_pemohon' => 'required|max_length[150]',
            'jenis_identitas' => 'required|in_list[ktp,sim,passport,anggaran_dasar_disahkan,surat_kuasa]',
            'nomor_identitas' => 'required|max_length[50]',
            'email' => 'required|valid_email|max_length[150]',
            'no_hp' => 'required|max_length[30]',
            'alamat' => 'required|min_length[8]',
            'pendidikan' => 'permit_empty|max_length[150]',
            'pekerjaan' => 'permit_empty|max_length[150]',
            'informasi_diminta' => 'required|min_length[10]',
            'tujuan_penggunaan' => 'required|min_length[10]',
            'cara_memperoleh' => 'required|in_list[melihat_membaca_mendengarkan_mencatat,salinan_hardcopy,salinan_softcopy]',
            'cara_memperoleh_salinan' => 'permit_empty|in_list[ambil_langsung,email,kurir_pos,faksimili]',
            'format_salinan' => 'permit_empty|in_list[tercetak,terkirim]',
            'status' => 'required|in_list[diajukan,diverifikasi,diproses,selesai,ditolak]',
            'dokumen_pelengkap' => 'permit_empty|max_size[dokumen_pelengkap,4096]|ext_in[dokumen_pelengkap,pdf,jpg,jpeg,png,doc,docx]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Mohon periksa kembali input formulir.');
        }

        $cara = (string) $this->request->getPost('cara_memperoleh');
        $caraSalinan = trim((string) $this->request->getPost('cara_memperoleh_salinan'));
        $formatSalinan = trim((string) $this->request->getPost('format_salinan'));
        $isSalinan = in_array($cara, ['salinan_hardcopy', 'salinan_softcopy'], true);
        if (!$isSalinan) {
            $caraSalinan = '';
            $formatSalinan = '';
        }
        if ($isSalinan && ($caraSalinan === '' || $formatSalinan === '')) {
            return redirect()->back()->withInput()->with('error', 'Cara memperoleh salinan dan format salinan wajib dipilih.');
        }

        $updateData = [
            'nama_pemohon' => trim((string) $this->request->getPost('nama_pemohon')),
            'jenis_identitas' => (string) $this->request->getPost('jenis_identitas'),
            'nomor_identitas' => trim((string) $this->request->getPost('nomor_identitas')),
            'email' => trim((string) $this->request->getPost('email')),
            'no_hp' => trim((string) $this->request->getPost('no_hp')),
            'alamat' => trim((string) $this->request->getPost('alamat')),
            'pendidikan' => trim((string) $this->request->getPost('pendidikan')) ?: null,
            'pekerjaan' => trim((string) $this->request->getPost('pekerjaan')) ?: null,
            'informasi_diminta' => trim((string) $this->request->getPost('informasi_diminta')),
            'tujuan_penggunaan' => trim((string) $this->request->getPost('tujuan_penggunaan')),
            'cara_memperoleh' => $cara,
            'cara_memperoleh_salinan' => $caraSalinan !== '' ? $caraSalinan : null,
            'format_salinan' => $formatSalinan !== '' ? $formatSalinan : null,
            'status' => (string) $this->request->getPost('status'),
            'catatan_admin' => trim((string) $this->request->getPost('catatan_admin')) ?: null,
            'processed_by' => (int) (session('pegawai_id') ?? 0) ?: null,
        ];

        $upload = $this->request->getFile('dokumen_pelengkap');
        if ($upload && $upload->isValid() && !$upload->hasMoved()) {
            $nomor = (string) ($row['nomor_permohonan'] ?? ('PPID-' . (int) $id));
            $updateData['dokumen_pelengkap'] = $this->storePermohonanLampiran($upload, $nomor);
        }

        $pemohonFilled = (string) $this->request->getPost('tanda_tangan_canvas_filled');
        $pemohonCanvas = trim((string) $this->request->getPost('tanda_tangan_canvas'));
        if ($pemohonFilled === '1' && preg_match('#^data:image/png;base64,#', $pemohonCanvas)) {
            $pemohonBase64 = substr($pemohonCanvas, strpos($pemohonCanvas, ',') + 1);
            $decodedPemohon = base64_decode($pemohonBase64, true);
            if ($decodedPemohon !== false && strlen($decodedPemohon) > 100) {
                $updateData['tanda_tangan_path'] = $this->storePermohonanTandaTanganPemohon($decodedPemohon, (int) $id);
            }
        }

        $penerimaFilled = (string) $this->request->getPost('tanda_tangan_penerima_canvas_filled');
        $penerimaCanvas = trim((string) $this->request->getPost('tanda_tangan_penerima_canvas'));
        if ($penerimaFilled === '1' && preg_match('#^data:image/png;base64,#', $penerimaCanvas)) {
            $penerimaBase64 = substr($penerimaCanvas, strpos($penerimaCanvas, ',') + 1);
            $decodedPenerima = base64_decode($penerimaBase64, true);
            if ($decodedPenerima !== false && strlen($decodedPenerima) > 100) {
                $updateData['tanda_tangan_penerima_path'] = $this->storePermohonanTandaTanganPenerima($decodedPenerima, (int) $id);
                if (in_array('tanda_tangan_penerima_nama', db_connect()->getFieldNames('dip_permohonan_informasi'), true)) {
                    $updateData['tanda_tangan_penerima_nama'] = trim((string) (session('nama') ?? '')) ?: null;
                }
            }
        }

        $this->permohonanModel->update((int) $id, $updateData);

        return redirect()->to(site_url('permohonan-informasi/detil/' . (int) $id))
            ->with('success', 'Permohonan berhasil diperbarui.');
    }

    public function cetakFormulir($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->permohonanModel->find((int) $id);
        if (!$row) {
            return redirect()->to(site_url('permohonan-informasi'))->with('error', 'Data permohonan tidak ditemukan.');
        }

        $ttdPemohonPath = (string) ($row['tanda_tangan_path'] ?? '');
        $ttdPenerimaPath = (string) ($row['tanda_tangan_penerima_path'] ?? '');
        $ttdPemohonFullPath = FCPATH . ltrim($ttdPemohonPath, '/\\');
        $ttdPenerimaFullPath = FCPATH . ltrim($ttdPenerimaPath, '/\\');
        if ($ttdPemohonPath === '' || $ttdPenerimaPath === '' || !is_file($ttdPemohonFullPath) || !is_file($ttdPenerimaFullPath)) {
            return redirect()->back()->with('error', 'Cetak formulir hanya aktif jika tanda tangan pemohon dan penerima sudah lengkap.');
        }

        $tglPermohonan = !empty($row['created_at'])
            ? date('d F Y', strtotime((string) $row['created_at']))
            : date('d F Y');
        $namaFile = 'cetak_formulir_permohonan_' . ((int) ($row['id'] ?? 0)) . '.pdf';
        $ttdPenerimaNama = trim((string) ($row['tanda_tangan_penerima_nama'] ?? '')) ?: 'Petugas Pelayanan Informasi';

        $html = view('Modules\\DaftarInformasi\\Views\\permohonan\\cetak_formulir_pdf', [
            'title' => 'Cetak Formulir Permohonan Informasi',
            'item' => $row,
            'tglPermohonan' => $tglPermohonan,
            'ttdPemohonFullPath' => $ttdPemohonFullPath,
            'ttdPenerimaFullPath' => $ttdPenerimaFullPath,
            'ttdPenerimaNama' => $ttdPenerimaNama,
        ]);

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Doku');
        $pdf->SetAuthor('Doku');
        $pdf->SetTitle('Formulir Permohonan Informasi');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(10, 8, 10);
        $pdf->SetAutoPageBreak(true, 8);
        $pdf->SetFont('dejavusans', '', 10);
        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, false, '');

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $namaFile . '"')
            ->setBody($pdf->Output($namaFile, 'S'));
    }

    public function simpanTandaTanganPenerima($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->permohonanModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Data permohonan tidak ditemukan.');
        }

        $ttdCanvas = trim((string) $this->request->getPost('tanda_tangan_penerima_canvas'));
        $ttdFilled = (string) $this->request->getPost('tanda_tangan_penerima_canvas_filled');
        if ($ttdFilled !== '1' || !preg_match('#^data:image/png;base64,#', $ttdCanvas)) {
            return redirect()->back()->with('error', 'Tanda tangan penerima wajib diisi.');
        }

        $ttdBase64 = substr($ttdCanvas, strpos($ttdCanvas, ',') + 1);
        $decodedTtd = base64_decode($ttdBase64, true);
        if ($decodedTtd === false || strlen($decodedTtd) < 100) {
            return redirect()->back()->with('error', 'Tanda tangan penerima tidak valid.');
        }

        try {
            $path = $this->storePermohonanTandaTanganPenerima($decodedTtd, (int) $id);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal simpan tanda tangan penerima: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menyimpan tanda tangan penerima.');
        }

        $fields = db_connect()->getFieldNames('dip_permohonan_informasi');
        $updateData = [];
        if (in_array('tanda_tangan_penerima_path', $fields, true)) {
            $updateData['tanda_tangan_penerima_path'] = $path;
        }
        if (in_array('tanda_tangan_penerima_nama', $fields, true)) {
            $updateData['tanda_tangan_penerima_nama'] = trim((string) (session('nama') ?? '')) ?: null;
        }
        if (empty($updateData)) {
            return redirect()->back()->with('error', 'Kolom tanda tangan penerima belum tersedia di database.');
        }

        $this->permohonanModel->update((int) $id, $updateData);

        return redirect()->back()->with('success', 'Tanda tangan penerima berhasil disimpan.');
    }

    private function canManage(): bool
    {
        return (bool) (session('logged_in') ?? false);
    }

    private function storePermohonanTandaTanganPenerima(string $decodedTtd, int $permohonanId): string
    {
        $year = date('Y');
        $month = date('m');
        $baseDir = FCPATH . 'uploads/permohonan/' . $year . '/' . $month . '/' . $permohonanId;
        if (!is_dir($baseDir) && !mkdir($baseDir, 0755, true) && !is_dir($baseDir)) {
            throw new \RuntimeException('Folder tanda tangan penerima gagal dibuat.');
        }

        $filename = 'ttd_penerima_' . $permohonanId . '_' . date('His') . '.png';
        $fullPath = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        $written = @file_put_contents($fullPath, $decodedTtd);
        if ($written === false || $written <= 0) {
            throw new \RuntimeException('File tanda tangan penerima gagal disimpan.');
        }

        return 'uploads/permohonan/' . $year . '/' . $month . '/' . $permohonanId . '/' . $filename;
    }

    private function storePermohonanTandaTanganPemohon(string $decodedTtd, int $permohonanId): string
    {
        $year = date('Y');
        $month = date('m');
        $baseDir = FCPATH . 'uploads/permohonan/' . $year . '/' . $month . '/' . $permohonanId;
        if (!is_dir($baseDir) && !mkdir($baseDir, 0755, true) && !is_dir($baseDir)) {
            throw new \RuntimeException('Folder tanda tangan pemohon gagal dibuat.');
        }

        $filename = 'ttd_permohonan_' . $permohonanId . '_' . date('His') . '.png';
        $fullPath = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        $written = @file_put_contents($fullPath, $decodedTtd);
        if ($written === false || $written <= 0) {
            throw new \RuntimeException('File tanda tangan pemohon gagal disimpan.');
        }

        return 'uploads/permohonan/' . $year . '/' . $month . '/' . $permohonanId . '/' . $filename;
    }
}
