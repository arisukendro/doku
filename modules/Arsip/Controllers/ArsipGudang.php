<?php

namespace Modules\Arsip\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\Arsip\Models\ArsipGudangModel;
use Modules\Arsip\Models\ArsipJudulModel;
use Modules\Arsip\Models\ArsipBoksModel;

use Modules\Arsip\Models\KlasifikasiArsipModel;
use Modules\Core\Libraries\PDFWithFooter;
use Modules\Kepegawaian\Models\UnitKerjaModel;
use Modules\JenisPemilu\Models\JenisPemiluModel;
use Modules\Kepegawaian\Models\PegawaiModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;


class ArsipGudang extends BaseController
{
    protected $model;
    protected $arsipJudulModel;
    protected $klasifikasiModel;
    protected $unitModel;
    protected $jenisPemiluModel;
    protected $pegawaiModel;
    protected ?bool $hasJraKpuIdColumn = null;

    public function __construct()
    {
        $this->model            = new ArsipGudangModel();
        $this->arsipJudulModel  = new ArsipJudulModel();
        $this->klasifikasiModel = new KlasifikasiArsipModel();
        $this->unitModel        = new UnitKerjaModel();
        $this->pegawaiModel     = new PegawaiModel();
        $this->jenisPemiluModel = new JenisPemiluModel();
    }

    /**
     * =========================
     * INDEX
     * =========================
     */
    public function index()
    {
        $q = trim($this->request->getGet('q'));

        $builder = $this->model->withRelation();
        // 🔍 pencarian fleksibel (multi kata, multi kolom)
        if (!empty($q)) {
            $keywords = preg_split('/\s+/', $q, -1, PREG_SPLIT_NO_EMPTY);

            foreach ($keywords as $word) {
                $builder->groupStart()
                    ->like('klasifikasi_arsip.kode', $word)
                    ->orLike('klasifikasi_arsip.nama', $word)
                    ->orLike('arsip_judul.judul_arsip', $word)
                    ->orLike('arsip_gudang.kata_kunci', $word) 
                    ->orLike('pembuat.nama', $word)
                    ->orLike('arsip_gudang.kode_boks', $word)
                    ->orLike('arsip_gudang.kode_register', $word)
                    ->groupEnd();
            }
        }

        // ======================
        // FILTER TAMBAHAN
        // ======================
        if ($this->request->getGet('klasifikasi_id')) {
            $builder->where('arsip_gudang.klasifikasi_id', $this->request->getGet('klasifikasi_id'));
        }

        if ($this->request->getGet('unit_pengolah')) {
            $builder->where('arsip_gudang.unit_pengolah', $this->request->getGet('unit_pengolah'));
        }

        if ($this->request->getGet('tahun')) {
            $builder->where('arsip_gudang.tahun', $this->request->getGet('tahun'));
        }

        if ($this->request->getGet('definitif')) {
            $builder->where('arsip_gudang.definitif', $this->request->getGet('definitif'));
        }

        if ($this->request->getGet('kode_boks')) {
            $builder->where(
                'arsip_gudang.kode_boks',
                $this->request->getGet('kode_boks')
            );
        }

        if ($this->request->getGet('kode_register')) {
            $builder->like(
                'arsip_gudang.kode_register',
                $this->request->getGet('kode_register')
            );
        }

        $arsip = $builder
            ->orderBy('arsip_gudang.created_at', 'DESC')
            ->paginate(10, 'arsip');

        foreach ($arsip as &$a) {
            $a['status_otomatis'] = $this->model->hitungStatusArsip($a);
        }
        unset($a);


        $data['arsip'] = $arsip;


        $data['pager'] = $this->model->pager;
        $data['q']     = $q;
        $data['title'] = 'Arsip Gudang';

        // ======================
        // DATA FORM
        // ======================
        $data['klasifikasi'] = $this->klasifikasiModel
            ->where('aktif', 1)
            ->orderBy('kode', 'ASC')
            ->findAll();

        $data['unit'] = $this->unitModel
            ->where('kelompok', 'sekretariat')
            ->orderBy('nama', 'ASC')
            ->findAll();

        $data['jenisPemilu'] = $this->jenisPemiluModel
            ->orderBy('nama', 'ASC')
            ->findAll();

        $data['pegawai'] = $this->pegawaiModel->getWithRelations();
        $data['registerList'] = db_connect()
            ->table('arsip_gudang')
            ->select('kode_register')
            ->where('kode_register IS NOT NULL', null, false)
            ->where('kode_register !=', '')
            ->groupBy('kode_register')
            ->orderBy('kode_register', 'DESC')
            ->get()
            ->getResultArray();

        return view('Modules\Arsip\Views\arsip_gudang/index', $data);
    }

    public function detail($id)
    {
        $arsip = $this->model->getDetail($id);

        if (!$arsip) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Prioritaskan JRA yang benar-benar tersimpan (jra_kpu_id) agar konsisten
        // antara layar Edit (Tersimpan di Database) dan layar Detail.
        $storedJra = null;
        if ($this->hasJraKpuIdColumn()) {
            $storedJra = $this->loadJraKpuById((int) ($arsip['jra_kpu_id'] ?? 0));
        }
        $arsip['jra_kpu'] = $storedJra ?? $this->findJraKpuForArsip($arsip);

        // hitung tahun akhir retensi
        $totalRetensi = (int)$arsip['retensi_aktif'] + (int)$arsip['retensi_inaktif'];
        $tahunAkhir   = (int)$arsip['tahun'] + $totalRetensi;
        // bulan tetap bulan penciptaan
        $bulanAkhir   = bulan_nama($arsip['bulan']);

        $arsip['nasib_keterangan'] =
            ucfirst($arsip['definitif']) . ' setelah ' . $bulanAkhir . ' ' . $tahunAkhir;

        
        $arsip['judul_list'] = $this->arsipJudulModel
            ->where('arsip_gudang_id', $id)
            ->orderBy('urutan', 'ASC')
            ->findAll();


        // $arsip['file_list'] = !empty($arsip['daftar_file'])
        //     ? explode('||', $arsip['daftar_file'])
        //     : [];

        $bulanMap = [
            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',
            5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',
            9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
        ];

        $arsip['bulan_nama'] = $arsip['bulan']
            ? ($bulanMap[(int)$arsip['bulan']] ?? '-')
            : '-';

        $arsip['status_otomatis'] = $this->model->hitungStatusArsip($arsip);

        return view('Modules\Arsip\Views\arsip_gudang\detail', [
            'arsip' => $arsip,
        ]);
    }

    private function findJraKpuForArsip(array $arsip): ?array
    {
        $aktif = (int) ($arsip['retensi_aktif'] ?? 0);
        $inaktif = (int) ($arsip['retensi_inaktif'] ?? 0);
        $definitif = (string) ($arsip['definitif'] ?? '');
        if ($aktif < 0 || $inaktif < 0 || !in_array($definitif, ['musnah', 'permanen'], true)) {
            return null;
        }

        $db = db_connect();
        if (!$db->tableExists('jra_kpu')) {
            return null;
        }

        $nasibLike = $definitif === 'musnah' ? 'musnah' : 'permanen';

        $rows = $db->table('jra_kpu')
            ->select('id, kode_level_1, kode_level_2, kode_level_3, kode_level_4, uraian, retensi_aktif, retensi_inaktif, nasib_akhir')
            ->groupStart()
                ->where('retensi_aktif IS NOT NULL', null, false)
                ->orWhere('retensi_inaktif IS NOT NULL', null, false)
                ->orWhere('nasib_akhir IS NOT NULL', null, false)
            ->groupEnd()
            ->like('retensi_aktif', (string) $aktif)
            ->like('retensi_inaktif', (string) $inaktif)
            ->like('nasib_akhir', $nasibLike)
            ->orderBy('id', 'ASC')
            ->limit(120)
            ->get()
            ->getResultArray();

        if (empty($rows)) {
            return null;
        }

        $best = null;
        foreach ($rows as $r) {
            if ($this->extractYearValue($r['retensi_aktif'] ?? null) !== $aktif) {
                continue;
            }
            if ($this->extractYearValue($r['retensi_inaktif'] ?? null) !== $inaktif) {
                continue;
            }
            if (($this->normalizeDefinitif($r['nasib_akhir'] ?? null) ?? '') !== $definitif) {
                continue;
            }

            $kode = implode('.', array_filter([
                $r['kode_level_1'] ?? null,
                $r['kode_level_2'] ?? null,
                $r['kode_level_3'] ?? null,
                $r['kode_level_4'] ?? null,
            ], static fn($v) => $v !== null && trim((string) $v) !== ''));
            $uraian = trim((string) ($r['uraian'] ?? ''));

            $cand = [
                'id' => (int) ($r['id'] ?? 0),
                'kode' => $kode !== '' ? $kode : null,
                'nama' => $uraian !== '' ? $uraian : null,
                '_has_kode_4' => trim((string) ($r['kode_level_4'] ?? '')) !== '',
            ];

            if ($best === null) {
                $best = $cand;
                continue;
            }

            if (!empty($cand['_has_kode_4']) && empty($best['_has_kode_4'])) {
                $best = $cand;
            }
        }

        if (is_array($best)) {
            unset($best['_has_kode_4']);
        }
        return $best;
    }


    public function create()
    {
        $klasifikasi = $this->klasifikasiModel->where('aktif', 1)->orderBy('kode')->findAll();

        $data = [
            'title'        => 'Tambah Arsip ',
            'arsip'        => null,
            'klasifikasi'  => $klasifikasi,
            'unit'         => $this->unitModel->where('kelompok', 'sekretariat')->orderBy('nama')->findAll(),
            'pegawai'      => $this->pegawaiModel->getWithRelations(),
            'jenisPemilu'  => $this->jenisPemiluModel->orderBy('nama')->findAll(),
            'register_klasifikasi_prefix' => null,
            'arsip_jenis_pemilu_ids' => [],
            'jraSelectedLabel' => null,
        ];

        return view('Modules\Arsip\Views\arsip_gudang\form', $data);
    }

    public function edit($id)
    {
        $arsip = $this->model
            ->withRelation()
            ->where('arsip_gudang.id', (int)$id)
            ->first();

        if (!$arsip) {
            return redirect()->to('arsipgudang')->with('error', 'Data tidak ditemukan');
        }

        // AMBIL JUDUL ARSIP
        $judulList = $this->arsipJudulModel
            ->where('arsip_gudang_id', $id)
            ->orderBy('urutan', 'ASC')
            ->findAll();

        $arsip['judul_list'] = $judulList;
        $arsip['register_klasifikasi_prefix'] = $this->extractRegisterKlasifikasiPrefix((string) ($arsip['kode_register'] ?? ''));
        $arsip['jenis_pemilu_ids'] = $this->loadArsipJenisPemiluIds((int) $id);
        $jraSelectedLabel = null;
        if ($this->hasJraKpuIdColumn()) {
            $jraSelectedLabel = $this->loadJraLabelById((int) ($arsip['jra_kpu_id'] ?? 0));
        }

        return view('Modules\Arsip\Views\arsip_gudang\form', [
            'title'        => 'Edit Arsip',
            'arsip'        => $arsip,
            'klasifikasi'  => $this->klasifikasiModel->where('aktif', 1)->orderBy('kode')->findAll(),
            'unit'         => $this->unitModel->where('kelompok', 'sekretariat')->orderBy('nama')->findAll(),
            'pegawai'      => $this->pegawaiModel->getWithRelations(),
            'jenisPemilu'  => $this->jenisPemiluModel->orderBy('nama')->findAll(),
            'register_klasifikasi_prefix' => $arsip['register_klasifikasi_prefix'],
            'arsip_jenis_pemilu_ids' => $arsip['jenis_pemilu_ids'],
            'jraSelectedLabel' => $jraSelectedLabel,
        ]);
    }

    public function boksByUnit($unitId)
    {
        $boksModel = new ArsipBoksModel();

        $data = $boksModel
            ->select('boks')
            ->where('unit_pengolah', (int)$unitId)
            ->orderBy('boks', 'ASC')
            ->findAll();

        return $this->response->setJSON($data);
    }

    public function klasifikasiOptions()
    {
        $data = $this->klasifikasiModel
            ->select('id, kode, nama')
            ->where('aktif', 1)
            ->orderBy('kode', 'ASC')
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
            ->select('id, kode_level_1, kode_level_2, kode_level_3, kode_level_4, uraian, retensi_aktif, retensi_inaktif, nasib_akhir')
            ->groupStart()
                ->where('retensi_aktif IS NOT NULL', null, false)
                ->orWhere('retensi_inaktif IS NOT NULL', null, false)
                ->orWhere('nasib_akhir IS NOT NULL', null, false)
            ->groupEnd();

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
            ], static fn($v) => $v !== null && trim((string)$v) !== ''));

            $uraian = trim((string)($r['uraian'] ?? ''));
            if ($uraian === '') {
                $uraian = trim((string)($r['kode_level_4'] ?? ''));
            }

            return [
                'id' => (int)$r['id'],
                'text' => trim(($kode !== '' ? $kode.' - ' : '').($uraian !== '' ? $uraian : '(tanpa uraian)')),
                'retensi_aktif' => $this->extractYearValue($r['retensi_aktif'] ?? null),
                'retensi_inaktif' => $this->extractYearValue($r['retensi_inaktif'] ?? null),
                'definitif' => $this->normalizeDefinitif($r['nasib_akhir'] ?? null),
                'retensi_aktif_raw' => $r['retensi_aktif'] ?? null,
                'retensi_inaktif_raw' => $r['retensi_inaktif'] ?? null,
                'nasib_akhir_raw' => $r['nasib_akhir'] ?? null,
            ];
        }, $rows);

        return $this->response->setJSON(['items' => $items]);
    }

    private function extractYearValue(?string $value): ?int
    {
        $value = trim((string)$value);
        if ($value === '') {
            return null;
        }

        if (preg_match('/(\d+)/', $value, $m) !== 1) {
            return null;
        }

        return (int)$m[1];
    }

    private function normalizeDefinitif(?string $value): ?string
    {
        $value = strtolower(trim((string)$value));
        if ($value === '') {
            return null;
        }

        if (str_contains($value, 'musnah')) {
            return 'musnah';
        }
        if (str_contains($value, 'permanen')) {
            return 'permanen';
        }

        return null;
    }


    /**
     * =========================
     * STORE (CREATE + UPDATE)
     * =========================
     */
    public function store()
    {
        $data = $this->request->getPost();
        $id   = $data['id'] ?? null;
        $jenisPemiluIds = array_values(array_unique(array_filter(array_map(
            static fn($v) => (int) $v,
            (array) ($data['jenis_pemilu_ids'] ?? [])
        ))));

        $db = db_connect();
        $db->transStart();

        $retensiTanggalReferensi = trim((string)($data['retensi_tanggal_referensi'] ?? ''));
        if ($retensiTanggalReferensi === '') {
            $bulan = (int)($data['bulan'] ?? 0);
            $tahun = (int)($data['tahun'] ?? 0);
            if ($tahun > 0 && $bulan >= 1 && $bulan <= 12) {
                $retensiTanggalReferensi = sprintf('%04d-%02d-01', $tahun, $bulan);
            } else {
                $retensiTanggalReferensi = null;
            }
        }

        /* ===============================
        * DATA ARSIP GUDANG (SAMPUL)
        * =============================== */
        $saveData = [
            'jenis_pemilu_id'      => $jenisPemiluIds[0] ?? null,
            'kata_kunci'           => $data['kata_kunci'] ?: null,
            'jumlah_berkas'        => $data['jumlah_berkas'] ?? null,
            'klasifikasi_id'       => $data['klasifikasi_id'],
            'definitif'            => $data['definitif'],
            'bulan'                => $data['bulan'] ?: null,
            'tahun'                => $data['tahun'],
            'unit_pengolah'        => $data['unit_pengolah'],
            'kode_boks'            => !empty($data['kode_boks']) ? $data['kode_boks'] : null,
            'keterangan'           => implode(',', $data['keterangan'] ?? []),
            'retensi_aktif'        => $data['retensi_aktif'],
            'retensi_inaktif'      => $data['retensi_inaktif'],
            'retensi_tanggal_referensi' => $retensiTanggalReferensi,
            'korektor'             => $data['korektor'] ?: null,
        ];
        if ($this->hasJraKpuIdColumn()) {
            $rawJraId = trim((string) ($data['jra_kpu_id'] ?? ''));
            $saveData['jra_kpu_id'] = ($rawJraId !== '' && ctype_digit($rawJraId)) ? (int) $rawJraId : null;
        }

        // ===============================
        // VALIDASI BOKS vs UNIT (WAJIB)
        // ===============================
        if (!empty($data['kode_boks'])) {

            $boksModel = new ArsipBoksModel();

        $boksValid = $boksModel
            ->where('boks', $data['kode_boks'])   // arsip_rak.boks
            ->where('unit_pengolah', $data['unit_pengolah'])
            ->first();


            if (!$boksValid) {
                $db->transRollback();
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Boks arsip tidak sesuai dengan unit pengolah.');
            }
        }


        /* ===============================
        * INSERT / UPDATE ARSIP
        * =============================== */
        if (!$id) {

            $saveData['sementara']  = $this->model->getNextSementara(session('pegawai_id'));
            $saveData['created_by'] = session('pegawai_id');

            $kodeRegisterInput = trim((string) ($data['kode_register'] ?? ''));
            if ($kodeRegisterInput !== '') {
                $saveData['kode_register'] = $kodeRegisterInput;
            } else {
                $saveData['kode_register'] = $this->buildSuggestedKodeRegister((int) ($data['klasifikasi_id'] ?? 0));
            }

            $isDuplicateRegister = $this->model
                ->where('kode_register', $saveData['kode_register'])
                ->countAllResults() > 0;
            if ($isDuplicateRegister) {
                $db->transRollback();
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Nomor register sudah digunakan. Silakan simpan ulang.');
            }

            $arsipGudangId = $this->model->insert($saveData);

        } else {
            $kodeRegister = trim((string) ($data['kode_register'] ?? ''));
            if ($kodeRegister !== '') {
                $saveData['kode_register'] = $kodeRegister;
            }

            if (!empty($saveData['kode_register'])) {
                $isDuplicateRegister = $this->model
                    ->where('kode_register', $saveData['kode_register'])
                    ->where('id !=', (int) $id)
                    ->countAllResults() > 0;
                if ($isDuplicateRegister) {
                    $db->transRollback();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Nomor register sudah dipakai arsip lain.');
                }
            }

            $this->model->update($id, $saveData);
            $arsipGudangId = $id;

            // hapus judul lama (akan diinsert ulang)
            $this->arsipJudulModel
                ->where('arsip_gudang_id', $id)
                ->delete();
        }

        $this->syncJenisPemiluRelations((int) $arsipGudangId, $jenisPemiluIds);

        /* ===============================
        * SIMPAN JUDUL ARSIP (FISIK)
        * =============================== */

        $judulList = $this->request->getPost('judul_arsip') ?? [];

        foreach ($judulList as $i => $judul) {

            $judul = trim($judul);
            if ($judul === '') continue;

            $this->arsipJudulModel->insert([
                'arsip_gudang_id' => $arsipGudangId,
                'judul_arsip'     => $judul,
                'urutan'          => $i + 1,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan arsip.');
        }

        return redirect()
            ->to(site_url('arsipgudang'))
            ->with('success', 'Data arsip berhasil disimpan.');
    }

    private function buildSuggestedKodeRegister(?int $klasifikasiId = null): string
    {
        $tahunRegister = date('Y');
        $bulanRomawi   = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        $urutRegister  = $this->model->getNextRegisterNumber((int) $tahunRegister);

        $kodeUtama = 'X';
        if (!empty($klasifikasiId)) {
            $klasifikasi = $this->klasifikasiModel->find((int) $klasifikasiId);
            $kode = trim((string) ($klasifikasi['kode'] ?? ''));
            if ($kode !== '') {
                $kodeUtama = explode('.', $kode)[0];
            }
        }

        return $urutRegister . '/Arsip-' . $kodeUtama . '/' . $bulanRomawi[(int) date('n') - 1] . '/' . $tahunRegister;
    }

    private function resolveKlasifikasiPrefix(int $klasifikasiId): ?string
    {
        $klasifikasi = $this->klasifikasiModel->find($klasifikasiId);
        $kode = trim((string) ($klasifikasi['kode'] ?? ''));
        if ($kode === '') {
            return null;
        }

        return strtoupper(trim((string) explode('.', $kode)[0]));
    }

    private function extractRegisterKlasifikasiPrefix(string $kodeRegister): ?string
    {
        if (preg_match('#/Arsip-([^/]+)/#', $kodeRegister, $m) !== 1) {
            return null;
        }

        $prefix = strtoupper(trim((string) ($m[1] ?? '')));
        return $prefix !== '' ? $prefix : null;
    }

    private function loadArsipJenisPemiluIds(int $arsipGudangId): array
    {
        if ($arsipGudangId <= 0) {
            return [];
        }

        $db = db_connect();
        if ($db->tableExists('arsip_gudang_jenis_pemilu')) {
            $rows = $db->table('arsip_gudang_jenis_pemilu')
                ->select('jenis_pemilu_id')
                ->where('arsip_gudang_id', $arsipGudangId)
                ->orderBy('jenis_pemilu_id', 'ASC')
                ->get()
                ->getResultArray();

            return array_values(array_unique(array_filter(array_map(
                static fn($r) => (int) ($r['jenis_pemilu_id'] ?? 0),
                $rows
            ))));
        }

        $arsip = $this->model->find($arsipGudangId);
        $legacyId = (int) ($arsip['jenis_pemilu_id'] ?? 0);
        return $legacyId > 0 ? [$legacyId] : [];
    }

    private function syncJenisPemiluRelations(int $arsipGudangId, array $jenisPemiluIds): void
    {
        if ($arsipGudangId <= 0) {
            return;
        }

        $db = db_connect();
        if (!$db->tableExists('arsip_gudang_jenis_pemilu')) {
            return;
        }

        $table = $db->table('arsip_gudang_jenis_pemilu');
        $table->where('arsip_gudang_id', $arsipGudangId)->delete();

        if ($jenisPemiluIds === []) {
            return;
        }

        $rows = [];
        foreach ($jenisPemiluIds as $jenisPemiluId) {
            $jenisPemiluId = (int) $jenisPemiluId;
            if ($jenisPemiluId <= 0) {
                continue;
            }
            $rows[] = [
                'arsip_gudang_id' => $arsipGudangId,
                'jenis_pemilu_id' => $jenisPemiluId,
            ];
        }

        if ($rows !== []) {
            $table->insertBatch($rows);
        }
    }


    /**
     * =========================
     * DELETE
     * =========================
     */
    public function delete($id)
    {
        $arsip = $this->model->find((int) $id);
        if (!$arsip) {
            return redirect()->back()->with('error', 'Data arsip tidak ditemukan.');
        }
        if (!$this->canDeleteArsip($arsip)) {
            return redirect()->back()->with('error', 'Anda tidak berhak menghapus data arsip ini.');
        }

        $this->model->delete($id);
        return redirect()->back()->with('success', 'Data arsip berhasil dihapus.');
    }

    private function canDeleteArsip(array $arsip): bool
    {
        if ((string) (session('level') ?? '') === 'admin') {
            return true;
        }

        $currentPegawaiId = (int) (session('pegawai_id') ?? 0);
        $ownerPegawaiId = (int) ($arsip['created_by'] ?? 0);

        return $currentPegawaiId > 0 && $ownerPegawaiId > 0 && $currentPegawaiId === $ownerPegawaiId;
    }


    /**
     * =========================
     * CETAK LABEL SAMPUL
     * =========================
     */
    public function cetakLabelSampul($id)
    {
        helper(['tanggal']);

        $arsip = $this->model
            ->withRelation()
            ->where('arsip_gudang.id', (int)$id)
            ->first();

        $arsip['judul_list'] = !empty($arsip['daftar_judul'])
            ? explode('||', $arsip['daftar_judul'])
            : [];
            
        if (!$arsip) {
            return redirect()->back()->with('error', 'Data arsip tidak ditemukan.');
        }

        // TCPDF - ukuran 8 x 13 cm (80 x 130 mm)
        // $pdf = new \TCPDF('L', 'mm', [130, 180], true, 'UTF-8', false);
        $pdf = new \TCPDF('L', 'mm', [148, 105], true, 'UTF-8', false); // Ukuran A6

        $pdf->SetCreator('DOKU');
        $pdf->SetAuthor('DOKU');
        $pdf->SetTitle('Form Arsip Gudang');
        $pdf->SetMargins(5, 5, 5);
        $pdf->SetAutoPageBreak(true, 5);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 9);

        $pdf->AddPage();

        /* =====================================================
        * WATERMARK LOGO
        * ===================================================== */
        $logoPath = FCPATH . 'assets/images/logo_kpu_watermark.png';

        if (file_exists($logoPath)) {

            // ambil ukuran asli gambar (pixel)
            [$imgWidthPx, $imgHeightPx] = getimagesize($logoPath);

            // tentukan lebar watermark (mm)
            $logoWidth = 50; // mm (kontrol utama)

            // hitung tinggi otomatis sesuai rasio
            $logoHeight = ($imgHeightPx / $imgWidthPx) * $logoWidth;

            $pdf->StartTransform();
            $pdf->SetAlpha(0.08);

            // posisi tengah halaman
            $pageWidth  = $pdf->getPageWidth();
            $pageHeight = $pdf->getPageHeight();

            // posisi X tetap center
            $x = ($pageWidth - $logoWidth) / 2;

            // posisi Y dinaikkan 25% dari tinggi halaman
            $y = (($pageHeight - $logoHeight) / 2) - ($pageHeight * 0.25);

            // jaga-jaga supaya tidak keluar halaman
            if ($y < 5) {
                $y = 5;
            }

            $pdf->Image(
                $logoPath,
                $x,
                $y,
                $logoWidth,
                $logoHeight,
                'PNG',
                '',
                '',
                false,
                300,
                '',
                false,
                false,
                0
            );


            $pdf->StopTransform();
            $pdf->SetAlpha(1);
        }


        // render HTML
        $html = view('Modules\Arsip\Views\arsip_gudang\cetak_label_sampul', [
            'arsip' => $arsip
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');

        $filename = 'form_arsip_'.$arsip['id'].'.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }

    public function registerOptions()
    {
        $q = trim((string) ($this->request->getGet('q') ?? ''));

        $builder = $this->model
            ->select('arsip_gudang.kode_register')
            ->where('arsip_gudang.kode_register IS NOT NULL', null, false)
            ->where('arsip_gudang.kode_register !=', '');

        if ($q !== '') {
            $builder->like('arsip_gudang.kode_register', $q);
        }

        $rows = $builder
            ->groupBy('arsip_gudang.kode_register')
            ->orderBy('arsip_gudang.kode_register', 'DESC')
            ->limit(30)
            ->findAll();

        $results = [];
        foreach ($rows as $row) {
            $register = trim((string) ($row['kode_register'] ?? ''));
            if ($register === '') {
                continue;
            }
            $results[] = [
                'id' => $register,
                'text' => $register,
            ];
        }

        return $this->response->setJSON([
            'results' => $results,
        ]);
    }

    public function registerSuggestion()
    {
        $klasifikasiId = (int) ($this->request->getGet('klasifikasi_id') ?? 0);

        return $this->response->setJSON([
            'kode_register' => $this->buildSuggestedKodeRegister($klasifikasiId > 0 ? $klasifikasiId : null),
            'prefix' => $klasifikasiId > 0 ? $this->resolveKlasifikasiPrefix($klasifikasiId) : null,
        ]);
    }

    public function cetakLabelSampulBanyak()
    {
        helper(['tanggal']);

        $registerList = (array) ($this->request->getPost('kode_register_list') ?? []);
        $registerList = array_values(array_unique(array_filter(array_map(static fn($v) => trim((string) $v), $registerList))));

        if ($registerList === []) {
            return redirect()->back()->with('error', 'Nomor register wajib dipilih.');
        }

        $rows = $this->model
            ->withRelation()
            ->whereIn('arsip_gudang.kode_register', $registerList)
            ->findAll();

        if ($rows === []) {
            return redirect()->back()->with('error', 'Data arsip dengan register terpilih tidak ditemukan.');
        }

        $byRegister = [];
        foreach ($rows as $row) {
            $kode = (string) ($row['kode_register'] ?? '');
            if ($kode === '' || isset($byRegister[$kode])) {
                continue;
            }
            $row['judul_list'] = !empty($row['daftar_judul']) ? explode('||', $row['daftar_judul']) : [];
            $byRegister[$kode] = $row;
        }

        $labels = [];
        foreach ($registerList as $register) {
            if (!isset($byRegister[$register])) {
                continue;
            }
            $labels[] = $byRegister[$register];
        }

        if ($labels === []) {
            return redirect()->back()->with('error', 'Tidak ada label yang bisa dicetak.');
        }

        $pdf = new \TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetAuthor('DOKU');
        $pdf->SetTitle('Label Sampul Arsip Massal');
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 9);

        $slotWidth = 148.5;
        $slotHeight = 105.0;
        $labelInset = 7.0; // 0.7 cm
        $labelWidth = $slotWidth - (2 * $labelInset);
        $labelHeight = $slotHeight - (2 * $labelInset);
        $logoPath = FCPATH . 'assets/images/logo_kpu_watermark.png';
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
        $drawLabelWatermark = static function (\TCPDF $pdfObj, string $imagePath, float $x, float $y, float $w, float $h): void {
            if (!is_file($imagePath)) {
                return;
            }
            $size = getimagesize($imagePath);
            if ($size === false || (int) ($size[0] ?? 0) <= 0 || (int) ($size[1] ?? 0) <= 0) {
                return;
            }

            $imgWidthPx = (float) $size[0];
            $imgHeightPx = (float) $size[1];
            $wmWidth = $w * 0.45;
            $wmHeight = ($imgHeightPx / $imgWidthPx) * $wmWidth;
            $wmX = $x + (($w - $wmWidth) / 2);
            $wmY = $y + (($h - $wmHeight) / 2);

            $pdfObj->StartTransform();
            $pdfObj->SetAlpha(0.08);
            $pdfObj->Image($imagePath, $wmX, $wmY, $wmWidth, $wmHeight, '', '', '', false, 300, '', false, false, 0);
            $pdfObj->StopTransform();
            $pdfObj->SetAlpha(1);
        };

        foreach ($labels as $idx => $arsip) {
            if ($idx % 4 === 0) {
                $pdf->AddPage();
                $drawCutGuides($pdf);
            }

            $slotIndex = $idx % 4;
            $row = intdiv($slotIndex, 2);
            $col = $slotIndex % 2;

            $x = ($col * $slotWidth) + $labelInset;
            $y = ($row * $slotHeight) + $labelInset;

            $drawLabelWatermark($pdf, $logoPath, $x, $y, $labelWidth, $labelHeight);

            $html = view('Modules\Arsip\Views\arsip_gudang\cetak_label_sampul', [
                'arsip' => $arsip,
            ]);

            $pdf->writeHTMLCell($labelWidth, $labelHeight, $x, $y, $html, 0, 0, false, true, 'L', true);
        }

        $pdf->Output('label_sampul_arsip_massal_' . date('Ymd_His') . '.pdf', 'I');
        exit;
    }


    public function cetakRekap()
    {
        $format = $this->request->getGet('format');

        if ($format === 'xls') {
            return $this->rekapExcel();
        }

        return $this->rekapPDF();
    }


    public function rekapPDF()
    {
        helper(['tanggal']);

        $input = $this->request->getGet();

        $tglAwal       = $input['tanggal_awal'] ?? null;
        $tglAkhir      = $input['tanggal_akhir'] ?? null;
        $tglCetak      = $input['tanggal_cetak'] ?? date('Y-m-d');
        $ttdId         = $input['penandatangan_id'] ?? null;
        $periode       = $input['periode_berdasar'] ?? 'pengarsipan';
        $unitPengolah  = $input['unit_pengolah'] ?? null;

        if (!$tglAwal || !$tglAkhir ) {
            return redirect()->back()->with('error', 'Data cetak belum lengkap.');
        }

        $arsipModel   = new ArsipGudangModel();
        $pegawaiModel = new PegawaiModel();
        $unitModel    = new UnitKerjaModel();

        /* =====================================================
        * QUERY DATA ARSIP
        * ===================================================== */
        if ($periode === 'penciptaan') {

            $builder = $arsipModel
                ->withRelation()
                ->where(
                    "STR_TO_DATE(
                        CONCAT(arsip_gudang.tahun,'-',
                        LPAD(arsip_gudang.bulan,2,'0'),'-01'),
                        '%Y-%m-%d'
                    ) >= ",
                    $tglAwal
                )
                ->where(
                    "STR_TO_DATE(
                        CONCAT(arsip_gudang.tahun,'-',
                        LPAD(arsip_gudang.bulan,2,'0'),'-01'),
                        '%Y-%m-%d'
                    ) <= ",
                    $tglAkhir
                );

        } else {

            $builder = $arsipModel
                ->withRelation()
                ->where('arsip_gudang.created_at >=', $tglAwal.' 00:00:00')
                ->where('arsip_gudang.created_at <=', $tglAkhir.' 23:59:59');
        }

        if (!empty($unitPengolah)) {
            $builder->where('arsip_gudang.unit_pengolah', $unitPengolah);
        }

        $arsipList = $builder
            ->orderBy('arsip_gudang.created_at', 'ASC')
            ->findAll();

        /* =====================================================
        * STATUS OTOMATIS (AMAN MESKI KOSONG)
        * ===================================================== */
        foreach ($arsipList as &$a) {
            $a['status_otomatis'] = $arsipModel->hitungStatusArsip($a);
        }
        unset($a);

        /* =====================================================
        * PENANDATANGAN
        * ===================================================== */
        $penandatangan = null;

        if (!empty($ttdId)) {
            $penandatangan = $pegawaiModel
                ->select('pegawai.nama, pegawai.nip, jabatan.nama AS nama_jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $ttdId)
                ->first();
        }


        /* =====================================================
        * UNIT (OPSIONAL)
        * ===================================================== */
        $unitNama = null;
        if (!empty($unitPengolah)) {
            $unitRow  = $unitModel->find($unitPengolah);
            $unitNama = $unitRow['nama'] ?? null;
        }

        /* =====================================================
        * PDF
        * ===================================================== */
        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->footerLeft = 'Rekapitulasi Penataan Arsip';
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->SetFont('dejavusans', '', 9);
        $pdf->AddPage();

        $html = view('Modules\Arsip\Views\arsip_gudang\rekap_pdf', [
            'arsipList'     => $arsipList,   // BISA KOSONG
            'tanggalAwal'   => $tglAwal,
            'tanggalAkhir'  => $tglAkhir,
            'tanggalCetak'  => $tglCetak,
            'penandatangan' => $penandatangan,
            'instansi'      => 'KOMISI PEMILIHAN UMUM ' . strtoupper(app_setting('kabkota')),
            'kota'          => app_setting('nama_kota'),
            'periode'       => $periode,
            'unitNama'      => $unitNama
        ]);

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('rekap_arsip_' . date('Ymd_His') . '.pdf', 'I');
        exit;
    }

    public function rekapExcel()
    {
        // helper(['tanggal']);

        $tglAwal      = $this->request->getGet('tanggal_awal');
        $tglAkhir     = $this->request->getGet('tanggal_akhir');
        $ttdId        = $this->request->getGet('penandatangan_id');
        $unitPengolah = $this->request->getGet('unit_pengolah'); // OPSIONAL

        // =========================
        // BUILDER
        // =========================
        $builder = $this->model->withRelation();

        // FILTER PERIODE
        if ($tglAwal && $tglAkhir) {
            $builder->where('arsip_gudang.created_at >=', $tglAwal.' 00:00:00')
                    ->where('arsip_gudang.created_at <=', $tglAkhir.' 23:59:59');
        }

        // FILTER UNIT KERJA (OPSIONAL)
        if (!empty($unitPengolah)) {
            $builder->where('arsip_gudang.unit_pengolah', $unitPengolah);
        }

        $arsipList = $builder
            ->orderBy('arsip_gudang.created_at', 'ASC')
            ->findAll();

        $isNihil = empty($arsipList);

        // =========================
        // STATUS OTOMATIS (AMAN)
        // =========================
        foreach ($arsipList as &$a) {
            $a['status_otomatis'] = $this->model->hitungStatusArsip($a);
        }
        unset($a);

        // =========================
        // UNIT KERJA (UNTUK HEADER)
        // =========================
        $unitNama = '-';
        if (!empty($unitPengolah)) {
            $unitModel = new \Modules\Kepegawaian\Models\UnitKerjaModel();
            $unit = $unitModel->find($unitPengolah);
            if ($unit) {
                $unitNama = $unit['nama'];
            }
        }

        // =========================
        // PENANDATANGAN (OPSIONAL)
        // =========================
        $pegawaiModel = new PegawaiModel();
        $ttd = null;
        if (!empty($ttdId)) {
            $ttd = $pegawaiModel
                ->select('pegawai.nama, pegawai.nip, jabatan.nama AS jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $ttdId)
                ->first();
        }

        /* ==========================
        * SPREADSHEET
        * ========================== */
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Arsip');

        /* ==========================
        * LOGO
        * ========================== */
        $logoPath = FCPATH . 'assets/images/logo.png';
        if (file_exists($logoPath)) {
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        /* ==========================
        * JUDUL
        * ========================== */
        $sheet->mergeCells('C1:U1');
        $sheet->setCellValue('C1', 'DAFTAR ARSIP');
        $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);

        $sheet->mergeCells('C2:U2');
        $sheet->setCellValue('C2', 'KOMISI PEMILIHAN UMUM KABUPATEN CILACAP');
        $sheet->getStyle('C2')->getFont()->setBold(true);

        $sheet->mergeCells('C3:U3');
        $sheet->setCellValue(
            'C3',
            'UNIT PENGOLAH: '.$unitNama
        );

        $sheet->mergeCells('C4:U4');
        $sheet->setCellValue(
            'C4',
            'PERIODE PENATAAN: '.
            ($tglAwal ? formatTanggalIndonesia($tglAwal) : '-') .
            ' s.d. ' .
            ($tglAkhir ? formatTanggalIndonesia($tglAkhir) : '-')
        );

        /* ==========================
        * HEADER TABEL
        * ========================== */
        $startRow = 6;

        $headers = [
            'No','Kode Register','Nomor Boks','Judul Arsip','Bulan','Tahun','Jumlah Berkas',
            'Retensi Aktif','Retensi Inaktif','Status Arsip',
            'Status Akhir','Jenis Pemilu','Hak Akses',
            'Klasifikasi Keamanan','Informasi Publik','Klasifikasi Arsip',
            'Unit Pengolah','Korektor','Operator','Waktu Diarsipkan','ID'
        ];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col.$startRow, $h);
            $sheet->getStyle($col.$startRow)->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F4F4F']
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                ]
            ]);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        /* ==========================
        * DATA / NIHIL
        * ========================== */
        $row = $startRow + 1;

        if ($isNihil) {

            $sheet->mergeCells("A{$row}:U{$row}");
            $sheet->setCellValue("A{$row}", 'NIHIL');
            $sheet->getStyle("A{$row}")->applyFromArray([
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
                'font' => ['italic' => true]
            ]);

            $sheet->getRowDimension($row)->setRowHeight(25);
            $row++;

        } else {

            $no = 1;
            foreach ($arsipList as $a) {

                $judul = '-';
                if (!empty($a['daftar_judul'])) {
                    $judul = implode("\n", array_map('trim', explode('||', $a['daftar_judul'])));
                }

                $sheet->setCellValue("A{$row}", $no++);
                $sheet->setCellValue("B{$row}", $a['kode_register']);
                $sheet->setCellValue("C{$row}", $a['kode_boks'] ?? '-');
                $sheet->setCellValue("D{$row}", $judul);
                $sheet->setCellValue("E{$row}", bulan_nama($a['bulan']));
                $sheet->setCellValue("F{$row}", $a['tahun']);
                $sheet->setCellValue("G{$row}", $a['jumlah_berkas'] ?? '-');
                $sheet->setCellValue("H{$row}", $a['retensi_aktif']);
                $sheet->setCellValue("I{$row}", $a['retensi_inaktif']);
                $sheet->setCellValue("J{$row}", $a['status_otomatis']);
                $sheet->setCellValue("K{$row}", ucfirst($a['definitif']));
                $sheet->setCellValue("L{$row}", $a['jenis_pemilu_nama'] ?? '-');
                $sheet->setCellValue("M{$row}", ucfirst($a['hak_akses']));
                $sheet->setCellValue("N{$row}", ucfirst($a['klasifikasi_keamanan']));
                $sheet->setCellValue("O{$row}", $a['informasi_publik'] ?: '-');
                $sheet->setCellValue("P{$row}", $a['klasifikasi_kode'].' - '.$a['klasifikasi_nama']);
                $sheet->setCellValue("Q{$row}", $a['unit_nama']);
                $sheet->setCellValue("R{$row}", $a['korektor_nama'] ?? '-');
                $sheet->setCellValue("S{$row}", $a['created_by_nama'] ?? '-');
                $sheet->setCellValue("T{$row}", $a['created_at']);
                $sheet->setCellValue("U{$row}", $a['id']);

                $sheet->getStyle("A{$row}:U{$row}")->applyFromArray([
                    'alignment' => [
                        'wrapText' => true,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
                    ],
                    'borders' => [
                        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
                    ]
                ]);

                $sheet->getRowDimension($row)->setRowHeight(-1);
                $row++;
            }
        }

        /* ==========================
        * TANDA TANGAN (OPSIONAL)
        * ========================== */
        if (!empty($ttd)) {

            $row += 2;
            $sheet->mergeCells("R{$row}:U{$row}");
            $sheet->setCellValue("R{$row}", 'Cilacap, '.formatTanggalIndonesia(date('Y-m-d')));

            $row += 2;
            $sheet->mergeCells("R{$row}:U{$row}");
            $sheet->setCellValue("R{$row}", $ttd['jabatan'] ?? '-');

            $row += 4;
            $sheet->mergeCells("R{$row}:U{$row}");
            $sheet->setCellValue("R{$row}", $ttd['nama'] ?? '-');
            $sheet->getStyle("R{$row}")->getFont()->setBold(true);

            if (!empty($ttd['nip'])) {
                $row++;
                $sheet->mergeCells("R{$row}:U{$row}");
                $sheet->setCellValue("R{$row}", 'NIP. '.$ttd['nip']);
            }
        }

        /* ==========================
        * OUTPUT
        * ========================== */
        $filename = 'Daftar_Arsip_' . date('Ymd_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    private function hasJraKpuIdColumn(): bool
    {
        if ($this->hasJraKpuIdColumn !== null) {
            return $this->hasJraKpuIdColumn;
        }

        $this->hasJraKpuIdColumn = db_connect()->fieldExists('jra_kpu_id', 'arsip_gudang');
        return $this->hasJraKpuIdColumn;
    }

    private function loadJraLabelById(int $jraId): ?string
    {
        $jra = $this->loadJraKpuById($jraId);
        if (!$jra) {
            return null;
        }

        $label = trim(((string) ($jra['kode'] ?? '') !== '' ? ($jra['kode'] . ' - ') : '') . (string) ($jra['nama'] ?? ''));
        return $label !== '' ? $label : null;
    }

    private function loadJraKpuById(int $jraId): ?array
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
        ], static fn($v) => $v !== null && trim((string) $v) !== ''));

        $uraian = trim((string) ($row['uraian'] ?? ''));
        if ($uraian === '') {
            $uraian = trim((string) ($row['kode_level_4'] ?? ''));
        }

        $result = [
            'id' => (int) ($row['id'] ?? 0),
            'kode' => $kode !== '' ? $kode : null,
            'nama' => $uraian !== '' ? $uraian : null,
        ];

        if (empty($result['kode']) && empty($result['nama'])) {
            return null;
        }

        return $result;
    }

}
