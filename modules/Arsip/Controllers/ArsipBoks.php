<?php

namespace Modules\Arsip\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Arsip\Models\ArsipBoksModel;
use Modules\Arsip\Models\ArsipGudangModel;
use Modules\Kepegawaian\Models\UnitKerjaModel;

class ArsipBoks extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new ArsipBoksModel();
    }

    public function index()
    {
        $q = $this->request->getGet('q');
        $unitId = (int) ($this->request->getGet('unit_id') ?? 0);
        $perPage = 15;

        $builder = $this->model
            ->select('arsip_boks.*, unit_kerja.nama AS unit_nama, unit_kerja.singkatan AS unit_singkatan, CAST(arsip_boks.boks AS UNSIGNED) AS boks_num', false)
            ->join('unit_kerja', 'unit_kerja.id = arsip_boks.unit_pengolah', 'left')
            ->when($q, fn($m) =>
                $m->groupStart()
                ->like('arsip_boks.boks', $q)
                ->orLike('arsip_boks.nama_ruang', $q)
                ->orLike('arsip_boks.kode_rak', $q)
                ->groupEnd()
            )
            ->when($unitId > 0, fn($m) => $m->where('arsip_boks.unit_pengolah', $unitId))
            ->orderBy('boks_num', 'DESC')
            ->orderBy('arsip_boks.boks', 'DESC')
            ->orderBy('arsip_boks.id', 'DESC');

        $data = $builder->paginate($perPage, 'boks');

        $unitModel = new UnitKerjaModel();

        return view('Modules\Arsip\Views\arsip_boks\index', [
            'data' => $data,
            'q'    => $q,
            'unitId' => $unitId,
            'pager' => $this->model->pager,
            'perPage' => $perPage,
            'unit' => $unitModel
                ->select('id, nama, singkatan')
                ->orderBy('nama', 'ASC')
                ->findAll(),
        ]);
    }

    public function detail($id)
    {
        $rak = $this->model
            ->select('arsip_boks.*, unit_kerja.nama AS unit_nama')
            ->join('unit_kerja', 'unit_kerja.id = arsip_boks.unit_pengolah', 'left')
            ->find($id);

        if (!$rak) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $arsipModel = new ArsipGudangModel();

        $arsip = $arsipModel
            ->withRelation()
            ->where('arsip_gudang.kode_boks', $rak['boks'])
            ->orderBy('arsip_gudang.tahun', 'DESC')
            ->findAll();

        return view('Modules\Arsip\Views\arsip_boks\detail', [
            'rak'   => $rak,
            'arsip' => $arsip
        ]);
    }

    public function removeArsip()
    {
        $arsipId = $this->request->getPost('arsip_id');

        if (!$arsipId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'ID arsip tidak valid'
            ]);
        }

        $arsipModel = new ArsipGudangModel();
        $arsip = $arsipModel->find($arsipId);

        if (!$arsip) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Arsip tidak ditemukan'
            ]);
        }

        $arsipModel->update($arsipId, [
            'kode_boks' => null
        ]);

        return $this->response->setJSON([
            'status' => true
        ]);
    }


    public function create()
    {
        return view('Modules\Arsip\Views\arsip_boks\form', [
            'title' => 'Tambah Lokasi Boks'
        ]);
    }


    public function edit($id)
    {
        return view('Modules\Arsip\Views\arsip_boks\form', [
            'title' => 'Edit Lokasi Boks',
            'data'  => $this->model->find($id)
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        if (!$this->model->save($data)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->model->errors())
                ->with('openModalBoks', true); // 🔴 FLAG
        }

        return redirect()->back()
            ->with('success', 'Lokasi boks berhasil disimpan');
    }

public function searchArsip()
{
    $q      = trim($this->request->getGet('q'));
    $boksId = $this->request->getGet('boks_id');

    if (strlen($q) < 3 || !$boksId) {
        return $this->response->setJSON([]);
    }

    // ambil data boks
    $boks = $this->model->find($boksId);
    if (!$boks) {
        return $this->response->setJSON([]);
    }

    $arsipModel = new ArsipGudangModel();

    $data = $arsipModel
        ->select('id, kode_register, tahun')
        ->where('unit_pengolah', $boks['unit_pengolah']) // 🔴 KUNCI FILTER
        ->groupStart()
            ->where('kode_boks IS NULL')
            ->orWhere('kode_boks', '')
        ->groupEnd()

        ->groupStart()
            ->like('kode_register', $q)
            ->orLike('kata_kunci', $q)
        ->groupEnd()
        ->orderBy('tahun', 'DESC')
        ->limit(10)
        ->findAll();

    return $this->response->setJSON($data);
}


public function assignArsip()
{
    $arsipId = $this->request->getPost('arsip_id');
    $boksId  = $this->request->getPost('boks_id');

    if (!$arsipId || !$boksId) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Data tidak lengkap'
        ]);
    }

    $arsipModel = new ArsipGudangModel();

    $arsip = $arsipModel->find($arsipId);
    $boks  = $this->model->find($boksId);

    if (!$arsip || !$boks) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Data tidak ditemukan'
        ]);
    }

    // 🔴 VALIDASI UNIT
    if ($arsip['unit_pengolah'] != $boks['unit_pengolah']) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Unit arsip tidak sesuai dengan unit boks'
        ]);
    }

    if (!empty($arsip['kode_boks'])) {
        return $this->response->setJSON([
            'status' => false,
            'message' => 'Arsip sudah berada di boks lain'
        ]);
    }

    $arsipModel->update($arsipId, [
        'kode_boks' => $boks['boks']
    ]);

    return $this->response->setJSON([
        'status' => true
    ]);
}


    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->back()->with('success', 'Lokasi boks dihapus');
    }


    public function cetakLabel($id)
    {
        $boks = $this->model
            ->select('arsip_boks.*, unit_kerja.nama AS unit_nama')
            ->join('unit_kerja', 'unit_kerja.id = arsip_boks.unit_pengolah', 'left')
            ->find($id);

        if (!$boks) {
            return redirect()->back()->with('error', 'Data boks tidak ditemukan');
        }


        $arsipModel = new ArsipGudangModel();

        $arsip = $arsipModel
            ->withRelation()
            ->where('arsip_gudang.kode_boks', $boks['boks'])
            ->findAll();

        // =========================
        // HITUNG TAHUN AKHIR RETENSI
        // =========================
        foreach ($arsip as &$a) {
            $a['tahun_akhir'] =
                (int)$a['tahun']
                + (int)$a['retensi_aktif']
                + (int)$a['retensi_inaktif'];
        }

        // =========================
        // TCPDF
        // =========================
        $pdf = new \TCPDF('L', 'mm', 'A6', true, 'UTF-8', false); // Ukuran A6

        $pdf->SetMargins(5,5,5);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 11);
        $pdf->AddPage();

        /* ================= WATERMARK TENGAH ================= */
        $logoPath = FCPATH.'assets/images/logo_kpu_watermark.png';
        if (file_exists($logoPath)) {
            $pdf->SetAlpha(0.08);

            [$wPx, $hPx] = getimagesize($logoPath);
            $logoW = 60;
            $logoH = ($hPx / $wPx) * $logoW;

            $x = ($pdf->getPageWidth() - $logoW) / 2;
            $y = ($pdf->getPageHeight() - $logoH) / 2;

            $pdf->Image($logoPath, $x, $y, $logoW, $logoH);
            $pdf->SetAlpha(1);
        }

        $html = view('Modules\Arsip\Views\arsip_boks\label_boks', [
            'boks'   => $boks,
            'arsip' => $arsip
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('label_boks_'.$boks['boks'].'.pdf', 'I');
        exit;
    }

    public function cetakLabelBanyak()
    {
        $rawInput = (string) ($this->request->getPost('nomor_boks') ?? '');
        $tokens = preg_split('/[\s,;]+/', $rawInput, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $nomorList = [];
        foreach ($tokens as $token) {
            $nomor = trim((string) $token);
            if ($nomor === '') {
                continue;
            }
            $nomorList[$nomor] = $nomor;
        }
        $nomorList = array_values($nomorList);

        if ($nomorList === []) {
            return redirect()->back()->with('error', 'Nomor boks wajib diisi.');
        }

        $rows = $this->model
            ->select('arsip_boks.*, unit_kerja.nama AS unit_nama')
            ->join('unit_kerja', 'unit_kerja.id = arsip_boks.unit_pengolah', 'left')
            ->whereIn('arsip_boks.boks', $nomorList)
            ->findAll();

        if ($rows === []) {
            return redirect()->back()->with('error', 'Nomor boks tidak ditemukan.');
        }

        $mapByBoks = [];
        foreach ($rows as $row) {
            $mapByBoks[(string) $row['boks']] = $row;
        }

        $arsipModel = new ArsipGudangModel();
        $labels = [];
        foreach ($nomorList as $nomor) {
            $boks = $mapByBoks[(string) $nomor] ?? null;
            if ($boks === null) {
                continue;
            }

            $arsip = $arsipModel
                ->withRelation()
                ->where('arsip_gudang.kode_boks', $boks['boks'])
                ->findAll();

            foreach ($arsip as &$a) {
                $a['tahun_akhir'] =
                    (int) $a['tahun']
                    + (int) $a['retensi_aktif']
                    + (int) $a['retensi_inaktif'];
            }
            unset($a);

            $labels[] = [
                'boks' => $boks,
                'arsip' => $arsip,
            ];
        }

        if ($labels === []) {
            return redirect()->back()->with('error', 'Tidak ada label yang bisa dicetak.');
        }

        $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 10);

        $slotWidth = 148.5;
        $slotHeight = 105.0;
        $labelInset = 7.0; // 0.7 cm
        $labelWidth = $slotWidth - (2 * $labelInset);
        $labelHeight = $slotHeight - (2 * $labelInset);
        $drawCutGuides = static function (\TCPDF $pdfObj): void {
            $pageWidth = (float) $pdfObj->getPageWidth();
            $pageHeight = (float) $pdfObj->getPageHeight();
            $halfX = $pageWidth / 2;
            $halfY = $pageHeight / 2;

            $pdfObj->SetDrawColor(120, 120, 120);
            $pdfObj->SetLineStyle([
                'width' => 0.2,
                'dash' => '2,2',
                'cap' => 'butt',
                'join' => 'miter',
            ]);
            $pdfObj->Line($halfX, 0, $halfX, $pageHeight);
            $pdfObj->Line(0, $halfY, $pageWidth, $halfY);
        };

        foreach ($labels as $idx => $labelData) {
            if ($idx % 4 === 0) {
                $pdf->AddPage();
                $drawCutGuides($pdf);
            }

            $slotIndex = $idx % 4;
            $row = intdiv($slotIndex, 2);
            $col = $slotIndex % 2;

            $x = ($col * $slotWidth) + $labelInset;
            $y = ($row * $slotHeight) + $labelInset;

            $html = view('Modules\Arsip\Views\arsip_boks\label_boks', [
                'boks' => $labelData['boks'],
                'arsip' => $labelData['arsip'],
            ]);

            $pdf->writeHTMLCell($labelWidth, $labelHeight, $x, $y, $html, 0, 0, false, true, 'L', true);
        }

        $pdf->Output('label_boks_massal_' . date('Ymd_His') . '.pdf', 'I');
        exit;
    }

}
