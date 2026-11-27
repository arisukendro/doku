<?php

namespace Modules\DaftarInformasi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Core\Libraries\PDFWithFooter;
use Modules\DaftarInformasi\Models\DipGrupModel;
use Modules\DaftarInformasi\Models\DipItemModel;
use Modules\JenisPemilu\Models\JenisPemiluModel;

class DaftarInformasi extends BaseController
{
    protected DipGrupModel $grupModel;
    protected DipItemModel $itemModel;
    protected JenisPemiluModel $jenisPemiluModel;
    protected ?bool $hasJenisPemiluPivot = null;
    protected ?bool $hasLegacyJenisPemiluIdColumn = null;
    protected ?bool $hasJraKpuIdColumn = null;

    public function __construct()
    {
        $this->grupModel = new DipGrupModel();
        $this->itemModel = new DipItemModel();
        $this->jenisPemiluModel = new JenisPemiluModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $jenisInformasiMap = $this->jenisInformasiMap();
        $q = trim((string) $this->request->getGet('q'));
        $unitPenguasa = trim((string) $this->request->getGet('unit_penguasa'));
        $jenisPemiluId = trim((string) $this->request->getGet('jenis_pemilu_id'));

        $builder = $this->itemModel
            ->select("dip_item.*, dip_grup.nama AS grup_nama, dip_grup.kode AS grup_kode, COALESCE(NULLIF(jp_agg.jenis_pemilu_nama, ''), 'Non Pemilu') AS jenis_pemilu_nama, COALESCE(uk.singkatan, '-') AS unit_penguasa_singkat, CONCAT(COALESCE(uk.singkatan,'-'), ' - ', COALESCE(uk.nama,'-')) AS unit_penguasa_label")
            ->join('dip_grup', 'dip_grup.id = dip_item.grup_id', 'left')
            ->join('unit_kerja uk', 'uk.id = dip_item.unit_penguasa', 'left');
        if ($this->hasItemJenisPemiluPivot()) {
            $builder->join("(
                SELECT dip_item_id, GROUP_CONCAT(DISTINCT jp.nama ORDER BY jp.nama SEPARATOR ', ') AS jenis_pemilu_nama
                FROM dip_item_jenis_pemilu dip
                INNER JOIN jenis_pemilu jp ON jp.id = dip.jenis_pemilu_id
                GROUP BY dip_item_id
            ) jp_agg", 'jp_agg.dip_item_id = dip_item.id', 'left', false);
        } else {
            $builder->join("(SELECT 0 AS dip_item_id, '' AS jenis_pemilu_nama) jp_agg", '1=0', 'left', false);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('dip_item.nama_dokumen', $q)
                ->orLike('dip_item.kata_kunci', $q)
                ->orLike('dip_item.ringkasan', $q)
                ->orLike('dip_item.penanggung_jawab', $q)
                ->groupEnd();
        }

        if ($unitPenguasa !== '' && ctype_digit($unitPenguasa)) {
            $builder->where('dip_item.unit_penguasa', $unitPenguasa);
        }
        if ($jenisPemiluId !== '' && ctype_digit($jenisPemiluId)) {
            if ($this->hasItemJenisPemiluPivot()) {
                $builder->where("EXISTS (
                    SELECT 1 FROM dip_item_jenis_pemilu dipf
                    WHERE dipf.dip_item_id = dip_item.id
                      AND dipf.jenis_pemilu_id = " . (int) $jenisPemiluId . "
                )", null, false);
            } elseif ($this->hasLegacyJenisPemiluIdColumn()) {
                $builder->where('dip_item.jenis_pemilu_id', (int) $jenisPemiluId);
            } else {
                $builder->where('1=0', null, false);
            }
        }

        $items = $builder
            ->orderBy('dip_item.created_at', 'DESC')
            ->orderBy('dip_item.id', 'DESC')
            ->paginate(20, 'default');

        $pager = $this->itemModel->pager;

        $grup = $this->grupModel
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $unitKerja = db_connect()
            ->table('unit_kerja')
            ->select('id, nama, singkatan')
            ->orderBy('singkatan', 'ASC')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();
        $jenisPemilu = $this->jenisPemiluModel
            ->orderBy('nama', 'ASC')
            ->findAll();

        $stats = [
            'total' => (int) (clone $this->itemModel)->countAllResults(),
            'pdf' => (int) (clone $this->itemModel)->whereIn('sumber_input', ['pdf', 'mixed'])->countAllResults(),
            'url' => (int) (clone $this->itemModel)->whereIn('sumber_input', ['url', 'mixed'])->countAllResults(),
            'grup' => (int) count($grup),
        ];
        $statsJenisInformasi = [];
        foreach ($jenisInformasiMap as $key => $label) {
            $statsJenisInformasi[$key] = [
                'label' => $label,
                'total' => 0,
            ];
        }
        $jenisInformasiRows = (clone $this->itemModel)
            ->select('jenis_informasi, COUNT(*) AS total')
            ->groupBy('jenis_informasi')
            ->findAll();
        foreach ($jenisInformasiRows as $row) {
            $key = (string) ($row['jenis_informasi'] ?? '');
            if (isset($statsJenisInformasi[$key])) {
                $statsJenisInformasi[$key]['total'] = (int) ($row['total'] ?? 0);
            }
        }

        $statsPublikasi = [
            'ya' => 0,
            'tidak' => 0,
        ];
        $publikasiRows = (clone $this->itemModel)
            ->select('publikasi, COUNT(*) AS total')
            ->groupBy('publikasi')
            ->findAll();
        foreach ($publikasiRows as $row) {
            $status = strtolower(trim((string) ($row['publikasi'] ?? 'tidak')));
            if ($status !== 'ya') {
                $status = 'tidak';
            }
            $statsPublikasi[$status] = (int) ($row['total'] ?? 0);
        }

        return view('Modules\\DaftarInformasi\\Views\\index', [
            'title' => 'Daftar Informasi Publik',
            'items' => $items,
            'pager' => $pager,
            'stats' => $stats,
            'statsJenisInformasi' => array_values($statsJenisInformasi),
            'statsPublikasi' => $statsPublikasi,
            'q' => $q,
            'unitPenguasa' => $unitPenguasa,
            'jenisPemiluId' => $jenisPemiluId,
            'grup' => $grup,
            'unitKerja' => $unitKerja,
            'jenisPemilu' => $jenisPemilu,
            'jenisInformasiMap' => $jenisInformasiMap,
            'canManage' => $this->canManage(),
        ]);
    }

    public function preview()
    {
        $jenisInformasiMap = $this->jenisInformasiMap();
        $q = trim((string) $this->request->getGet('q'));
        $grupId = trim((string) $this->request->getGet('grup_id'));
        $sumberInput = trim((string) $this->request->getGet('sumber_input'));
        $unitPenguasa = trim((string) $this->request->getGet('unit_penguasa'));

        $grup = $this->grupModel
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $unitKerja = db_connect()
            ->table('unit_kerja')
            ->select('id, nama, singkatan')
            ->orderBy('singkatan', 'ASC')
            ->orderBy('nama', 'ASC')
            ->get()
            ->getResultArray();

        $itemBuilder = $this->itemModel
            ->select("dip_item.*, dip_grup.nama AS grup_nama, dip_grup.kode AS grup_kode, CONCAT(COALESCE(uk.singkatan,'-'), ' - ', COALESCE(uk.nama,'-')) AS unit_penguasa_label")
            ->join('dip_grup', 'dip_grup.id = dip_item.grup_id', 'left')
            ->join('unit_kerja uk', 'uk.id = dip_item.unit_penguasa', 'left')
            ->where('dip_item.sumber_input !=', 'kosongi');

        if ($q !== '') {
            $itemBuilder->groupStart()
                ->like('dip_item.nama_dokumen', $q)
                ->orLike('dip_item.kata_kunci', $q)
                ->orLike('dip_item.ringkasan', $q)
                ->orLike('dip_item.penanggung_jawab', $q)
                ->groupEnd();
        }

        if ($grupId !== '' && ctype_digit($grupId)) {
            $itemBuilder->where('dip_item.grup_id', (int) $grupId);
        }

        if (in_array($sumberInput, ['pdf', 'url', 'mixed'], true)) {
            $itemBuilder->where('dip_item.sumber_input', $sumberInput);
        }

        if ($unitPenguasa !== '' && ctype_digit($unitPenguasa)) {
            $itemBuilder->where('dip_item.unit_penguasa', $unitPenguasa);
        }

        $items = $itemBuilder
            ->orderBy('dip_grup.urutan', 'ASC')
            ->orderBy('dip_grup.id', 'ASC')
            ->orderBy('dip_item.id', 'ASC')
            ->findAll();

        $itemsByGrup = [];
        foreach ($items as $item) {
            $key = $item['grup_id'] !== null ? (string) $item['grup_id'] : 'tanpa-grup';
            $itemsByGrup[$key][] = $item;
        }

        $childrenByParent = [];
        foreach ($grup as $k) {
            $parentKey = $k['parent_id'] !== null ? (string) $k['parent_id'] : 'root';
            $childrenByParent[$parentKey][] = $k;
        }

        return view('Modules\\DaftarInformasi\\Views\\preview', [
            'title' => 'Preview Daftar Informasi Publik',
            'grup' => $grup,
            'itemsByGrup' => $itemsByGrup,
            'childrenByParent' => $childrenByParent,
            'q' => $q,
            'grupId' => $grupId,
            'sumberInput' => $sumberInput,
            'unitPenguasa' => $unitPenguasa,
            'unitKerja' => $unitKerja,
            'jenisInformasiMap' => $jenisInformasiMap,
            'canManage' => $this->canManage(),
        ]);
    }

    public function previewPdf()
    {
        $q = trim((string) $this->request->getGet('q'));
        $grupId = trim((string) $this->request->getGet('grup_id'));
        $sumberInput = trim((string) $this->request->getGet('sumber_input'));
        $unitPenguasa = trim((string) $this->request->getGet('unit_penguasa'));

        $grup = $this->grupModel
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $itemBuilder = $this->itemModel
            ->select("dip_item.*, dip_grup.nama AS grup_nama, dip_grup.kode AS grup_kode, CONCAT(COALESCE(uk.singkatan,'-'), ' - ', COALESCE(uk.nama,'-')) AS unit_penguasa_label")
            ->join('dip_grup', 'dip_grup.id = dip_item.grup_id', 'left')
            ->join('unit_kerja uk', 'uk.id = dip_item.unit_penguasa', 'left')
            ->where('dip_item.sumber_input !=', 'kosongi');

        if ($q !== '') {
            $itemBuilder->groupStart()
                ->like('dip_item.nama_dokumen', $q)
                ->orLike('dip_item.kata_kunci', $q)
                ->orLike('dip_item.ringkasan', $q)
                ->orLike('dip_item.penanggung_jawab', $q)
                ->groupEnd();
        }

        if ($grupId !== '' && ctype_digit($grupId)) {
            $itemBuilder->where('dip_item.grup_id', (int) $grupId);
        }

        if (in_array($sumberInput, ['pdf', 'url', 'mixed'], true)) {
            $itemBuilder->where('dip_item.sumber_input', $sumberInput);
        }

        if ($unitPenguasa !== '' && ctype_digit($unitPenguasa)) {
            $itemBuilder->where('dip_item.unit_penguasa', $unitPenguasa);
        }

        $items = $itemBuilder
            ->orderBy('dip_grup.urutan', 'ASC')
            ->orderBy('dip_grup.id', 'ASC')
            ->orderBy('dip_item.id', 'ASC')
            ->findAll();

        $itemsByGrup = [];
        foreach ($items as $item) {
            $key = $item['grup_id'] !== null ? (string) $item['grup_id'] : 'tanpa-grup';
            $itemsByGrup[$key][] = $item;
        }

        $childrenByParent = [];
        foreach ($grup as $k) {
            $parentKey = $k['parent_id'] !== null ? (string) $k['parent_id'] : 'root';
            $childrenByParent[$parentKey][] = $k;
        }

        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetTitle('Preview Daftar Informasi Publik');
        $pdf->SetMargins(8, 10, 8);
        $pdf->SetAutoPageBreak(true, 10);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        $html = view('Modules\\DaftarInformasi\\Views\\preview_pdf', [
            'grup' => $grup,
            'itemsByGrup' => $itemsByGrup,
            'childrenByParent' => $childrenByParent,
            'jenisInformasiMap' => $this->jenisInformasiMap(),
            'tahun' => date('Y'),
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Preview_Daftar_Informasi_Publik_' . date('Ymd_His') . '.pdf', 'I');
        exit;
    }

    public function detil($id)
    {
        $builder = $this->itemModel
            ->select("dip_item.*, dip_grup.nama AS grup_nama, dip_grup.kode AS grup_kode, COALESCE(NULLIF(jp_agg.jenis_pemilu_nama, ''), 'Non Pemilu') AS jenis_pemilu_nama, p_update.nama AS updated_by_nama, p_create.nama AS created_by_nama, CONCAT(COALESCE(uk.singkatan,'-'), ' - ', COALESCE(uk.nama,'-')) AS unit_penguasa_label")
            ->join('dip_grup', 'dip_grup.id = dip_item.grup_id', 'left')
            ->join('unit_kerja uk', 'uk.id = dip_item.unit_penguasa', 'left')
            ->join('pegawai AS p_update', 'p_update.id = dip_item.updated_by', 'left')
            ->join('pegawai AS p_create', 'p_create.id = dip_item.created_by', 'left')
            ->where('dip_item.id', (int) $id);
        if ($this->hasItemJenisPemiluPivot()) {
            $builder->join("(
                SELECT dip_item_id, GROUP_CONCAT(DISTINCT jp.nama ORDER BY jp.nama SEPARATOR ', ') AS jenis_pemilu_nama
                FROM dip_item_jenis_pemilu dip
                INNER JOIN jenis_pemilu jp ON jp.id = dip.jenis_pemilu_id
                GROUP BY dip_item_id
            ) jp_agg", 'jp_agg.dip_item_id = dip_item.id', 'left', false);
        } else {
            $builder->join("(SELECT 0 AS dip_item_id, '' AS jenis_pemilu_nama) jp_agg", '1=0', 'left', false);
        }

        if ($this->hasPublicStatTable()) {
            $builder->select('COALESCE(ps.view_count, 0) AS view_count, COALESCE(ps.download_count, 0) AS download_count, ps.last_viewed_at, ps.last_downloaded_at')
                ->join('dip_item_public_stat ps', 'ps.item_id = dip_item.id', 'left');
        } else {
            $builder->select('0 AS view_count, 0 AS download_count, NULL AS last_viewed_at, NULL AS last_downloaded_at');
        }

        $item = $builder->first();

        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Item DIP tidak ditemukan.');
        }

        return view('Modules\\DaftarInformasi\\Views\\detil', [
            'title' => 'Detail Item DIP',
            'item' => $item,
            'jenisInformasiMap' => $this->jenisInformasiMap(),
            'canManage' => $this->canManage(),
        ]);
    }

    private function hasPublicStatTable(): bool
    {
        static $exists = null;
        if ($exists !== null) {
            return $exists;
        }

        $exists = db_connect()->tableExists('dip_item_public_stat');
        return $exists;
    }

    public function grupOptions()
    {
        $data = $this->grupModel
            ->select('id, kode, nama')
            ->where('aktif', 1)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function jenisPemiluOptions()
    {
        $data = $this->jenisPemiluModel
            ->select('id, nama')
            ->orderBy('nama', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function jraSearch()
    {
        $q = trim((string) ($this->request->getGet('q') ?? ''));
        $db = db_connect();

        if (!$db->tableExists('jra_kpu')) {
            return $this->response->setJSON(['items' => []]);
        }

        $builder = $db
            ->table('jra_kpu')
            ->select('id, kode_level_1, kode_level_2, kode_level_3, kode_level_4, uraian, retensi_aktif, retensi_inaktif, nasib_akhir');

        if ($q !== '') {
            $builder->groupStart()
                ->like('kode_level_1', $q)
                ->orLike('kode_level_2', $q)
                ->orLike('kode_level_3', $q)
                ->orLike('kode_level_4', $q)
                ->orLike('uraian', $q)
                ->orLike('retensi_aktif', $q)
                ->orLike('retensi_inaktif', $q)
                ->orLike('nasib_akhir', $q)
                ->groupEnd();
        }

        $rows = $builder
            ->orderBy('id', 'ASC')
            ->limit(30)
            ->get()
            ->getResultArray();

        // Fallback: jika pencarian tidak ketemu sama sekali, tampilkan sampel data awal
        // agar user tetap bisa memilih dan memverifikasi manual.
        if ($q !== '' && empty($rows)) {
            $rows = $db->table('jra_kpu')
                ->select('id, kode_level_1, kode_level_2, kode_level_3, kode_level_4, uraian, retensi_aktif, retensi_inaktif, nasib_akhir')
                ->orderBy('id', 'ASC')
                ->limit(30)
                ->get()
                ->getResultArray();
        }

        $items = array_map(function (array $r) {
            $kode = implode('.', array_filter([
                $r['kode_level_1'] ?? null,
                $r['kode_level_2'] ?? null,
                $r['kode_level_3'] ?? null,
                $r['kode_level_4'] ?? null,
            ], static fn ($v) => $v !== null && trim((string) $v) !== ''));

            $uraian = trim((string) ($r['uraian'] ?? ''));
            if ($uraian === '') {
                $uraian = trim((string) ($r['kode_level_4'] ?? ''));
            }

            return [
                'id' => (int) $r['id'],
                'text' => trim(($kode !== '' ? $kode . ' - ' : '') . ($uraian !== '' ? $uraian : '(tanpa uraian)')),
                // Pastikan selalu mengisi angka (form butuh integer). Jika format JRA tidak
                // mengandung digit, fallback ke 0 dan simpan detailnya di keterangan manual.
                'retensi_aktif_tahun' => $this->extractYearValue($r['retensi_aktif'] ?? null) ?? 0,
                'retensi_inaktif_tahun' => $this->extractYearValue($r['retensi_inaktif'] ?? null) ?? 0,
                'nasib_akhir' => $this->normalizeDefinitif($r['nasib_akhir'] ?? null),
                'retensi_aktif_raw' => $r['retensi_aktif'] ?? null,
                'retensi_inaktif_raw' => $r['retensi_inaktif'] ?? null,
                'nasib_akhir_raw' => $r['nasib_akhir'] ?? null,
            ];
        }, $rows);

        return $this->response->setJSON(['items' => $items]);
    }

    public function jraMatch()
    {
        $db = db_connect();
        if (!$db->tableExists('jra_kpu')) {
            return $this->response->setJSON(['item' => null]);
        }

        $aktif = trim((string) ($this->request->getGet('aktif') ?? ''));
        $inaktif = trim((string) ($this->request->getGet('inaktif') ?? ''));
        $nasib = trim((string) ($this->request->getGet('nasib') ?? ''));

        if ($aktif === '' && $inaktif === '' && $nasib === '') {
            return $this->response->setJSON(['item' => null]);
        }

        $aktifYear = $aktif !== '' && ctype_digit($aktif) ? (int) $aktif : null;
        $inaktifYear = $inaktif !== '' && ctype_digit($inaktif) ? (int) $inaktif : null;
        $nasibNorm = $this->normalizeDefinitif($nasib);

        $builder = $db->table('jra_kpu')
            ->select('id, kode_level_1, kode_level_2, kode_level_3, kode_level_4, uraian, retensi_aktif, retensi_inaktif, nasib_akhir');

        // Persempit pencarian secara aman (tanpa asumsi format field JRA).
        if ($aktifYear !== null) {
            $builder->like('retensi_aktif', (string) $aktifYear);
        }
        if ($inaktifYear !== null) {
            $builder->like('retensi_inaktif', (string) $inaktifYear);
        }
        if ($nasibNorm !== null && $nasibNorm !== '') {
            $builder->like('nasib_akhir', $nasibNorm);
        }

        $rows = $builder
            ->orderBy('id', 'ASC')
            ->limit(50)
            ->get()
            ->getResultArray();

        $match = null;
        foreach ($rows as $r) {
            $retAktif = $this->extractYearValue($r['retensi_aktif'] ?? null);
            $retInaktif = $this->extractYearValue($r['retensi_inaktif'] ?? null);
            $nasibRow = $this->normalizeDefinitif($r['nasib_akhir'] ?? null);

            if ($aktifYear !== null && $retAktif !== $aktifYear) {
                continue;
            }
            if ($inaktifYear !== null && $retInaktif !== $inaktifYear) {
                continue;
            }
            if ($nasibNorm !== null && $nasibRow !== $nasibNorm) {
                continue;
            }

            $kode = implode('.', array_filter([
                $r['kode_level_1'] ?? null,
                $r['kode_level_2'] ?? null,
                $r['kode_level_3'] ?? null,
                $r['kode_level_4'] ?? null,
            ], static fn ($v) => $v !== null && trim((string) $v) !== ''));

            $uraian = trim((string) ($r['uraian'] ?? ''));
            if ($uraian === '') {
                $uraian = trim((string) ($r['kode_level_4'] ?? ''));
            }

            $match = [
                'id' => (int) ($r['id'] ?? 0),
                'text' => trim(($kode !== '' ? $kode . ' - ' : '') . ($uraian !== '' ? $uraian : '(tanpa uraian)')),
                'retensi_aktif_tahun' => $retAktif ?? 0,
                'retensi_inaktif_tahun' => $retInaktif ?? 0,
                'nasib_akhir' => $nasibRow,
                'retensi_aktif_raw' => $r['retensi_aktif'] ?? null,
                'retensi_inaktif_raw' => $r['retensi_inaktif'] ?? null,
                'nasib_akhir_raw' => $r['nasib_akhir'] ?? null,
            ];
            break;
        }

        return $this->response->setJSON(['item' => $match]);
    }

    public function grup()
    {
        $grup = $this->grupModel
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('Modules\\DaftarInformasi\\Views\\grup', [
            'title' => 'Grup Hirarki DIP',
            'grup' => $grup,
            'canManage' => $this->canManage(),
        ]);
    }

    public function storeGrup()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $rules = [
            'nama' => 'required|max_length[255]',
            'tipe' => 'required|in_list[group,subgroup]',
            'urutan' => 'permit_empty|integer',
            'parent_id' => 'permit_empty|integer',
        ];

        $messages = [
            'bentuk_informasi' => [
                'required' => 'Bentuk informasi wajib diisi.',
            ],
            'jenis_pemilu_id' => [
                'required' => 'Jenis pemilu wajib dipilih.',
                'integer' => 'Jenis pemilu tidak valid.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->grupModel->insert([
            'parent_id' => $this->request->getPost('parent_id') !== '' ? (int) $this->request->getPost('parent_id') : null,
            'kode' => trim((string) $this->request->getPost('kode')) ?: null,
            'nama' => trim((string) $this->request->getPost('nama')),
            'tipe' => (string) $this->request->getPost('tipe'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
            'aktif' => (int) ($this->request->getPost('aktif') ? 1 : 0),
        ]);

        return redirect()->back()->with('success', 'Grup berhasil ditambahkan.');
    }

    public function updateGrup($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->grupModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Grup tidak ditemukan.');
        }

        $rules = [
            'nama' => 'required|max_length[255]',
            'tipe' => 'required|in_list[group,subgroup]',
            'urutan' => 'permit_empty|integer',
            'parent_id' => 'permit_empty|integer',
        ];

        $messages = [
            'bentuk_informasi' => [
                'required' => 'Bentuk informasi wajib diisi.',
            ],
            'jenis_pemilu_id' => [
                'required' => 'Jenis pemilu wajib dipilih.',
                'integer' => 'Jenis pemilu tidak valid.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->grupModel->update((int) $id, [
            'parent_id' => $this->request->getPost('parent_id') !== '' ? (int) $this->request->getPost('parent_id') : null,
            'kode' => trim((string) $this->request->getPost('kode')) ?: null,
            'nama' => trim((string) $this->request->getPost('nama')),
            'tipe' => (string) $this->request->getPost('tipe'),
            'urutan' => (int) ($this->request->getPost('urutan') ?: 0),
            'aktif' => (int) ($this->request->getPost('aktif') ? 1 : 0),
        ]);

        return redirect()->back()->with('success', 'Grup berhasil diperbarui.');
    }

    public function deleteGrup($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->grupModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Grup tidak ditemukan.');
        }

        $this->grupModel->delete((int) $id);

        return redirect()->back()->with('success', 'Grup berhasil dihapus.');
    }

    public function createItem()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        return view('Modules\\DaftarInformasi\\Views\\item_form', [
            'title' => 'Tambah Item Informasi',
            'formTitle' => 'Tambah Item Informasi',
            'submitLabel' => 'Simpan',
            'formAction' => site_url('daftar-informasi/item/store'),
            'item' => null,
            'grup' => $this->grupModel->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->findAll(),
            'unitKerja' => db_connect()->table('unit_kerja')->select('id, nama, singkatan')->orderBy('singkatan', 'ASC')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'jenisPemilu' => $this->jenisPemiluModel->orderBy('nama', 'ASC')->findAll(),
            'jenisInformasiMap' => $this->jenisInformasiMap(),
            'canManage' => true,
            'itemJenisPemiluIds' => [],
            'jraSelectedLabel' => null,
        ]);
    }

    public function editItem($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $item = $this->itemModel->find((int) $id);
        if (!$item) {
            return redirect()->to(site_url('daftar-informasi'))->with('error', 'Item tidak ditemukan.');
        }
        $itemJenisPemiluIds = $this->loadItemJenisPemiluIds((int) $id, $item);
        $jraSelectedLabel = null;
        if ($this->hasJraKpuIdColumn()) {
            $jraSelectedLabel = $this->loadJraLabelById((int) ($item['jra_kpu_id'] ?? 0));
        }

        return view('Modules\\DaftarInformasi\\Views\\item_form', [
            'title' => 'Edit Item Informasi',
            'formTitle' => 'Edit Item Informasi',
            'submitLabel' => 'Perbarui',
            'formAction' => site_url('daftar-informasi/item/update/' . (int) $id),
            'item' => $item,
            'grup' => $this->grupModel->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->findAll(),
            'unitKerja' => db_connect()->table('unit_kerja')->select('id, nama, singkatan')->orderBy('singkatan', 'ASC')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'jenisPemilu' => $this->jenisPemiluModel->orderBy('nama', 'ASC')->findAll(),
            'jenisInformasiMap' => $this->jenisInformasiMap(),
            'canManage' => true,
            'itemJenisPemiluIds' => $itemJenisPemiluIds,
            'jraSelectedLabel' => $jraSelectedLabel,
        ]);
    }

    public function pengaturan()
    {
        if (!$this->canManage()) {
            return redirect()->to(site_url('daftar-informasi'))->with('error', 'Akses ditolak.');
        }

        $logoPortalPath = 'uploads/logo/logo_portal.png';
        $logoKpuPath = 'uploads/logo/kpukab.png';

        return view('Modules\\DaftarInformasi\\Views\\pengaturan', [
            'title' => 'Pengaturan Portal Informasi Publik',
            'canManage' => true,
            'logoPortalExists' => is_file(FCPATH . $logoPortalPath),
            'logoKpuExists' => is_file(FCPATH . $logoKpuPath),
            'logoPortalPath' => $logoPortalPath,
            'logoKpuPath' => $logoKpuPath,
        ]);
    }

    public function savePengaturan()
    {
        if (!$this->canManage()) {
            return redirect()->to(site_url('daftar-informasi'))->with('error', 'Akses ditolak.');
        }

        try {
            $this->handleLogoUpload('logo_portal', 'logo_portal.png');
            $this->handleLogoUpload('logo_kpu', 'kpukab.png');
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(site_url('permohonan-informasi/pengaturan-logo'))->with('success', 'Pengaturan logo berhasil disimpan.');
    }

    public function storeItem()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $rules = [
            'nama_dokumen' => 'required|max_length[255]',
            'kata_kunci' => 'permit_empty|max_length[255]',
            'ringkasan' => 'required',
            'unit_penguasa' => 'required|integer',
            'publikasi' => 'required|in_list[ya,tidak]',
            'favorit' => 'permit_empty|in_list[0,1]',
            'penanggung_jawab' => 'required|max_length[255]',
            'waktu_tempat' => 'required|max_length[255]',
            'bentuk_informasi' => 'required|max_length[255]',
            'jenis_informasi' => 'required|in_list[setiap_saat,berkala,serta_merta,dikecualikan]',
            'retensi_mulai_dari' => 'required|in_list[tanggal_terbit,custom]',
            'retensi_tanggal_referensi' => 'required|valid_date',
            'retensi_aktif_tahun' => 'required|integer|greater_than_equal_to[0]',
            'retensi_inaktif_tahun' => 'required|integer|greater_than_equal_to[0]',
            'nasib_akhir' => 'required|in_list[permanen,musnah,dinilai_kembali]',
            'sumber_url' => 'permit_empty|valid_url_strict',
        ];

        $messages = [
            'bentuk_informasi' => [
                'required' => 'Bentuk informasi wajib diisi.',
            ],
            'ringkasan' => [
                'required' => 'Ringkasan isi informasi publik wajib diisi.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $jenisPemiluIds = $this->extractJenisPemiluIdsFromRequest();

        $itemId = 0;
        try {
            $upload = $this->request->getFile('sumber_file_upload');
            $coverUpload = $this->request->getFile('cover_upload');
            $payload = $this->mapItemPayload();
            $payload['created_by'] = (int) (session('pegawai_id') ?? 0) ?: null;

            $payload['sumber_file'] = null;
            $payload['cover'] = null;
            $this->itemModel->insert($payload);
            $itemId = (int) $this->itemModel->getInsertID();

            $updates = [];
            if ($itemId > 0 && $upload && $upload->isValid() && !$upload->hasMoved()) {
                $storedFile = $this->storeUploadedFile($upload, $itemId, null);
                $updates['sumber_file'] = $storedFile;
            }
            if ($itemId > 0 && $coverUpload && $coverUpload->isValid() && !$coverUpload->hasMoved()) {
                $storedCover = $this->storeCoverFile($coverUpload, $itemId, null);
                $updates['cover'] = $storedCover;
            }
            if ($itemId > 0 && $updates !== []) {
                $this->itemModel->update($itemId, $updates);
            }
            if ($itemId > 0) {
                $finalFile = $updates['sumber_file'] ?? null;
                $this->itemModel->update($itemId, [
                    'sumber_input' => $this->resolveSumberInput($finalFile, $payload['sumber_url'] ?? null),
                ]);
                $this->syncItemJenisPemiluRelations($itemId, $jenisPemiluIds);
            }
        } catch (\RuntimeException $e) {
            if ($itemId > 0) {
                $this->itemModel->delete($itemId);
            }
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(site_url('daftar-informasi'))->with('success', 'Item informasi berhasil ditambahkan.');
    }

    public function updateItem($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->itemModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }

        $rules = [
            'nama_dokumen' => 'required|max_length[255]',
            'kata_kunci' => 'permit_empty|max_length[255]',
            'ringkasan' => 'required',
            'unit_penguasa' => 'required|integer',
            'publikasi' => 'required|in_list[ya,tidak]',
            'favorit' => 'permit_empty|in_list[0,1]',
            'penanggung_jawab' => 'required|max_length[255]',
            'waktu_tempat' => 'required|max_length[255]',
            'bentuk_informasi' => 'required|max_length[255]',
            'jenis_informasi' => 'required|in_list[setiap_saat,berkala,serta_merta,dikecualikan]',
            'retensi_mulai_dari' => 'required|in_list[tanggal_terbit,custom]',
            'retensi_tanggal_referensi' => 'required|valid_date',
            'retensi_aktif_tahun' => 'required|integer|greater_than_equal_to[0]',
            'retensi_inaktif_tahun' => 'required|integer|greater_than_equal_to[0]',
            'nasib_akhir' => 'required|in_list[permanen,musnah,dinilai_kembali]',
            'sumber_url' => 'permit_empty|valid_url_strict',
        ];

        $messages = [
            'bentuk_informasi' => [
                'required' => 'Bentuk informasi wajib diisi.',
            ],
            'ringkasan' => [
                'required' => 'Ringkasan isi informasi publik wajib diisi.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $jenisPemiluIds = $this->extractJenisPemiluIdsFromRequest();

        try {
            $upload = $this->request->getFile('sumber_file_upload');
            $coverUpload = $this->request->getFile('cover_upload');
            $payload = $this->mapItemPayload($row);

            $currentFile = $row['sumber_file'] ?? null;
            $nextFile = $currentFile;
            $currentCover = $row['cover'] ?? null;
            $nextCover = $currentCover;

            if ($upload && $upload->isValid() && !$upload->hasMoved()) {
                $nextFile = $this->storeUploadedFile($upload, (int) $id, $currentFile);
            }
            if ($coverUpload && $coverUpload->isValid() && !$coverUpload->hasMoved()) {
                $nextCover = $this->storeCoverFile($coverUpload, (int) $id, $currentCover);
            }

            $payload['sumber_input'] = $this->resolveSumberInput($nextFile, $payload['sumber_url'] ?? null);
            $payload['sumber_file'] = $nextFile;
            $payload['cover'] = $nextCover;

            $this->itemModel->update((int) $id, $payload);
            $this->syncItemJenisPemiluRelations((int) $id, $jenisPemiluIds);
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->to(site_url('daftar-informasi'))->with('success', 'Item informasi berhasil diperbarui.');
    }

    public function deleteItem($id)
    {
        $row = $this->itemModel->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Item tidak ditemukan.');
        }
        if (!$this->canDeleteItem($row)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $this->removeStoredFile($row['sumber_file'] ?? null);
        $this->removeStoredFile($row['cover'] ?? null);
        $this->syncItemJenisPemiluRelations((int) $id, []);
        $this->itemModel->delete((int) $id);

        return redirect()->to(site_url('daftar-informasi'))->with('success', 'Item informasi berhasil dihapus.');
    }

    private function mapItemPayload(?array $existing = null): array
    {
        $sumberUrl = trim((string) $this->request->getPost('sumber_url')) ?: null;
        $retensiMulaiDari = (string) $this->request->getPost('retensi_mulai_dari');
        $retensiTanggalReferensi = $this->request->getPost('retensi_tanggal_referensi') ?: null;
        $jenisPemiluIds = $this->extractJenisPemiluIdsFromRequest();
        $jenisPemiluId = $jenisPemiluIds[0] ?? null;

        $payload = [
            'grup_id' => $this->request->getPost('grup_id') !== '' ? (int) $this->request->getPost('grup_id') : null,
            'nama_dokumen' => trim((string) $this->request->getPost('nama_dokumen')),
            'kata_kunci' => trim((string) $this->request->getPost('kata_kunci')),
            'ringkasan' => trim((string) $this->request->getPost('ringkasan')),
            'unit_penguasa' => $this->request->getPost('unit_penguasa') !== '' ? (int) $this->request->getPost('unit_penguasa') : null,
            'kategori_pemilu' => $jenisPemiluId ? 'pemilu' : 'non_pemilu',
            'publikasi' => in_array((string) $this->request->getPost('publikasi'), ['ya', 'tidak'], true)
                ? (string) $this->request->getPost('publikasi')
                : 'tidak',
            'favorit' => (string) $this->request->getPost('favorit') === '1' ? 1 : 0,
            'penanggung_jawab' => trim((string) $this->request->getPost('penanggung_jawab')),
            'waktu_tempat' => trim((string) $this->request->getPost('waktu_tempat')),
            'bentuk_informasi' => trim((string) $this->request->getPost('bentuk_informasi')),
            'jenis_informasi' => (string) $this->request->getPost('jenis_informasi'),
            'sumber_input' => 'kosongi',
            'sumber_url' => $sumberUrl,
            'jra_kpu_id' => null,
            'retensi_aktif_tahun' => $this->request->getPost('retensi_aktif_tahun') !== '' ? (int) $this->request->getPost('retensi_aktif_tahun') : null,
            'retensi_inaktif_tahun' => $this->request->getPost('retensi_inaktif_tahun') !== '' ? (int) $this->request->getPost('retensi_inaktif_tahun') : null,
            'retensi_mulai_dari' => $retensiMulaiDari,
            'retensi_tanggal_referensi' => $retensiTanggalReferensi,
            'nasib_akhir' => (string) $this->request->getPost('nasib_akhir'),
            'retensi_keterangan_manual' => trim((string) $this->request->getPost('retensi_keterangan_manual')) ?: null,
            'catatan' => trim((string) $this->request->getPost('catatan')),
            'updated_by' => (int) (session('pegawai_id') ?? 0) ?: null,
        ];

        if ($this->hasJraKpuIdColumn()) {
            $rawJraId = trim((string) $this->request->getPost('jra_kpu_id'));
            $payload['jra_kpu_id'] = ($rawJraId !== '' && ctype_digit($rawJraId)) ? (int) $rawJraId : null;
        } else {
            unset($payload['jra_kpu_id']);
        }

        // Legacy schema support: jika tabel pivot belum ada, simpan pilihan jenis pemilu
        // ke kolom `dip_item.jenis_pemilu_id` (single select).
        if (!$this->hasItemJenisPemiluPivot() && $this->hasLegacyJenisPemiluIdColumn()) {
            $payload['jenis_pemilu_id'] = $jenisPemiluId ? (int) $jenisPemiluId : null;
        }

        return $payload;
    }

    private function resolveSumberInput(?string $sumberFile, ?string $sumberUrl): string
    {
        $hasFile = !empty($sumberFile);
        $hasUrl = !empty($sumberUrl);

        if ($hasFile && $hasUrl) {
            return 'mixed';
        }
        if ($hasFile) {
            return 'pdf';
        }
        if ($hasUrl) {
            return 'url';
        }

        return 'kosongi';
    }

    private function extractYearValue(?string $value): ?int
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if (preg_match('/(\d+)/', $value, $m) !== 1) {
            return null;
        }

        return (int) $m[1];
    }

    private function normalizeDefinitif(?string $value): ?string
    {
        $value = strtolower(trim((string) $value));
        if ($value === '') {
            return null;
        }

        if (str_contains($value, 'musnah')) {
            return 'musnah';
        }
        if (str_contains($value, 'permanen')) {
            return 'permanen';
        }
        if (str_contains($value, 'nilai')) {
            return 'dinilai_kembali';
        }

        return null;
    }

    private function assertSourceConsistency(string $sumberInput, ?string $sumberUrl, $upload, ?string $existingFile): void
    {
        if ($sumberInput === 'kosongi') {
            return;
        }

        if ($sumberInput === 'url') {
            if ($sumberUrl === null) {
                throw new \RuntimeException('URL sumber wajib diisi untuk tipe URL.');
            }
            return;
        }

        $hasUpload = $upload && $upload->isValid() && !$upload->hasMoved();
        $hasExistingFile = !empty($existingFile);

        if ($sumberInput === 'pdf') {
            if (!$hasUpload && !$hasExistingFile) {
                throw new \RuntimeException('Berkas PDF wajib diunggah untuk tipe PDF.');
            }
            return;
        }

        if ($sumberInput === 'mixed') {
            if (!$hasUpload && !$hasExistingFile) {
                throw new \RuntimeException('Berkas PDF wajib diunggah untuk tipe MIXED.');
            }
            if ($sumberUrl === null) {
                throw new \RuntimeException('URL sumber wajib diisi untuk tipe MIXED.');
            }
        }
    }

    private function storeUploadedFile($upload, int $itemId, ?string $oldRelativePath): string
    {
        if (strtolower((string) $upload->getExtension()) !== 'pdf') {
            throw new \RuntimeException('Berkas harus berformat PDF.');
        }

        if ((int) $upload->getSizeByUnit('kb') > 2048) {
            throw new \RuntimeException('Ukuran berkas maksimal 2MB.');
        }

        $year = date('Y');
        $month = date('m');
        $uploadDir = FCPATH . 'uploads/dip/' . $year . '/' . $month . '/' . $itemId;
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new \RuntimeException('Folder upload DIP gagal dibuat.');
        }

        $newName = 'dip_item_' . $itemId . '_' . date('Ymd') . '_' . random_int(1000, 9999) . '.pdf';
        $upload->move($uploadDir, $newName, true);

        $newRelativePath = 'uploads/dip/' . $year . '/' . $month . '/' . $itemId . '/' . $newName;
        if ($oldRelativePath && $oldRelativePath !== $newRelativePath) {
            $this->removeStoredFile($oldRelativePath);
        }

        return $newRelativePath;
    }

    private function storeCoverFile($upload, int $itemId, ?string $oldRelativePath): string
    {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower((string) $upload->getExtension());
        if (!in_array($ext, $allowed, true)) {
            throw new \RuntimeException('Cover harus berformat JPG/JPEG/PNG/WEBP.');
        }

        if ((int) $upload->getSizeByUnit('kb') > 2048) {
            throw new \RuntimeException('Ukuran cover maksimal 2MB.');
        }

        $year = date('Y');
        $month = date('m');
        $uploadDir = FCPATH . 'uploads/dip/' . $year . '/' . $month . '/' . $itemId;
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new \RuntimeException('Folder upload cover DIP gagal dibuat.');
        }

        $newName = 'cover_item_' . $itemId . '_' . date('Ymd') . '_' . random_int(1000, 9999) . '.' . $ext;
        $upload->move($uploadDir, $newName, true);

        $newRelativePath = 'uploads/dip/' . $year . '/' . $month . '/' . $itemId . '/' . $newName;
        if ($oldRelativePath && $oldRelativePath !== $newRelativePath) {
            $this->removeStoredFile($oldRelativePath);
        }

        return $newRelativePath;
    }

    private function removeStoredFile(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $absolutePath = FCPATH . ltrim($relativePath, '/');
        if (is_file($absolutePath)) {
            @unlink($absolutePath);
        }
    }

    private function handleLogoUpload(string $field, string $fixedFilename): void
    {
        $upload = $this->request->getFile($field);
        if (!$upload || $upload->getError() === UPLOAD_ERR_NO_FILE) {
            return;
        }

        if (!$upload->isValid()) {
            throw new \RuntimeException('Upload file logo tidak valid.');
        }

        $allowed = ['png', 'jpg', 'jpeg', 'webp'];
        $ext = strtolower((string) $upload->getExtension());
        if (!in_array($ext, $allowed, true)) {
            throw new \RuntimeException('Format logo harus PNG/JPG/JPEG/WEBP.');
        }

        if ((int) $upload->getSizeByUnit('kb') > 2048) {
            throw new \RuntimeException('Ukuran logo maksimal 2MB.');
        }

        $uploadDir = FCPATH . 'uploads/logo';
        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            throw new \RuntimeException('Folder uploads/logo gagal dibuat.');
        }

        $upload->move($uploadDir, $fixedFilename, true);
    }

    private function canManage(): bool
    {
        return in_array((string) (session('level') ?? ''), ['admin', 'operator', 'super'], true);
    }

    private function canDeleteItem(array $row): bool
    {
        if ((string) (session('level') ?? '') === 'admin') {
            return true;
        }

        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $ownerPegawaiId = (int) ($row['created_by'] ?? 0);

        return $currentPegawaiId > 0 && $ownerPegawaiId > 0 && $currentPegawaiId === $ownerPegawaiId;
    }

    private function jenisInformasiMap(): array
    {
        return [
            'setiap_saat' => 'Setiap Saat',
            'berkala' => 'Berkala',
            'serta_merta' => 'Serta Merta',
            'dikecualikan' => 'Dikecualikan',
        ];
    }

    private function hasItemJenisPemiluPivot(): bool
    {
        if ($this->hasJenisPemiluPivot !== null) {
            return $this->hasJenisPemiluPivot;
        }

        $this->hasJenisPemiluPivot = db_connect()->tableExists('dip_item_jenis_pemilu');
        return $this->hasJenisPemiluPivot;
    }

    private function hasLegacyJenisPemiluIdColumn(): bool
    {
        if ($this->hasLegacyJenisPemiluIdColumn !== null) {
            return $this->hasLegacyJenisPemiluIdColumn;
        }

        $this->hasLegacyJenisPemiluIdColumn = db_connect()->fieldExists('jenis_pemilu_id', 'dip_item');
        return $this->hasLegacyJenisPemiluIdColumn;
    }

    private function hasJraKpuIdColumn(): bool
    {
        if ($this->hasJraKpuIdColumn !== null) {
            return $this->hasJraKpuIdColumn;
        }

        $this->hasJraKpuIdColumn = db_connect()->fieldExists('jra_kpu_id', 'dip_item');
        return $this->hasJraKpuIdColumn;
    }

    private function loadJraLabelById(int $jraId): ?string
    {
        if ($jraId <= 0) {
            return null;
        }

        $db = db_connect();
        if (!$db->tableExists('jra_kpu')) {
            return null;
        }

        $row = $db->table('jra_kpu')
            ->select('id, kode_level_1, kode_level_2, kode_level_3, kode_level_4, uraian')
            ->where('id', $jraId)
            ->get()
            ->getRowArray();

        if (!$row) {
            return null;
        }

        $kode = implode('.', array_filter([
            $row['kode_level_1'] ?? null,
            $row['kode_level_2'] ?? null,
            $row['kode_level_3'] ?? null,
            $row['kode_level_4'] ?? null,
        ], static fn ($v) => $v !== null && trim((string) $v) !== ''));

        $uraian = trim((string) ($row['uraian'] ?? ''));
        if ($uraian === '') {
            $uraian = trim((string) ($row['kode_level_4'] ?? ''));
        }

        $label = trim(($kode !== '' ? $kode . ' - ' : '') . ($uraian !== '' ? $uraian : '(tanpa uraian)'));
        return $label !== '' ? $label : null;
    }

    private function extractJenisPemiluIdsFromRequest(): array
    {
        return array_values(array_unique(array_filter(array_map(
            static fn($v) => (int) $v,
            (array) $this->request->getPost('jenis_pemilu_ids')
        ))));
    }

    private function loadItemJenisPemiluIds(int $itemId, array $itemRow = []): array
    {
        if ($itemId <= 0) {
            return [];
        }

        if ($this->hasItemJenisPemiluPivot()) {
            $rows = db_connect()
                ->table('dip_item_jenis_pemilu')
                ->select('jenis_pemilu_id')
                ->where('dip_item_id', $itemId)
                ->orderBy('jenis_pemilu_id', 'ASC')
                ->get()
                ->getResultArray();

            return array_values(array_unique(array_filter(array_map(
                static fn($row) => (int) ($row['jenis_pemilu_id'] ?? 0),
                $rows
            ))));
        }

        if (!$this->hasLegacyJenisPemiluIdColumn()) {
            return [];
        }

        $legacyId = (int) ($itemRow['jenis_pemilu_id'] ?? 0);
        return $legacyId > 0 ? [$legacyId] : [];
    }

    private function syncItemJenisPemiluRelations(int $itemId, array $jenisPemiluIds): void
    {
        if ($itemId <= 0 || !$this->hasItemJenisPemiluPivot()) {
            return;
        }

        $db = db_connect();
        $table = $db->table('dip_item_jenis_pemilu');

        $rows = [];
        foreach ($jenisPemiluIds as $jenisPemiluId) {
            $jenisPemiluId = (int) $jenisPemiluId;
            if ($jenisPemiluId <= 0) {
                continue;
            }
            $rows[] = [
                'dip_item_id' => $itemId,
                'jenis_pemilu_id' => $jenisPemiluId,
            ];
        }

        // Pastikan relasi tidak "hilang" jika insert gagal: gunakan transaksi.
        $db->transStart();
        $table->where('dip_item_id', $itemId)->delete();

        if ($rows !== []) {
            $result = $table->insertBatch($rows);
            if ($result === false) {
                $error = $db->error();
                $message = trim((string) ($error['message'] ?? '')) ?: 'Gagal menyimpan relasi jenis pemilu.';
                throw new \RuntimeException($message);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            $error = $db->error();
            $message = trim((string) ($error['message'] ?? '')) ?: 'Gagal menyimpan relasi jenis pemilu.';
            throw new \RuntimeException($message);
        }
    }
}
