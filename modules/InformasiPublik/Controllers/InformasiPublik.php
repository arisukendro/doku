<?php

namespace Modules\InformasiPublik\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\DaftarInformasi\Models\DipGrupModel;
use Modules\DaftarInformasi\Models\DipItemModel;
use Modules\DaftarInformasi\Models\DipLinkReportModel;
use Modules\DaftarInformasi\Models\DipPermohonanInformasiModel;
use Modules\JenisPemilu\Models\JenisPemiluModel;

class InformasiPublik extends BaseController
{
    protected DipItemModel $itemModel;
    protected DipGrupModel $grupModel;
    protected JenisPemiluModel $jenisPemiluModel;
    protected DipLinkReportModel $linkReportModel;
    protected DipPermohonanInformasiModel $permohonanModel;
    protected ?bool $hasJenisPemiluPivot = null;
    protected ?bool $hasLegacyJenisPemiluIdColumn = null;

    public function __construct()
    {
        $this->itemModel = new DipItemModel();
        $this->grupModel = new DipGrupModel();
        $this->jenisPemiluModel = new JenisPemiluModel();
        $this->linkReportModel = new DipLinkReportModel();
        $this->permohonanModel = new DipPermohonanInformasiModel();
        helper(['url', 'text']);
    }

    public function index()
    {
        $q = trim((string) $this->request->getGet('q'));
        $grupId = trim((string) $this->request->getGet('grup_id'));
        $kategoriPemilu = trim((string) $this->request->getGet('kategori_pemilu'));
        if ($kategoriPemilu === '') {
            $kategoriPemilu = trim((string) $this->request->getGet('kategori'));
        }
        $jenisPemiluId = trim((string) $this->request->getGet('jenis_pemilu_id'));
        $unitPenguasa = trim((string) $this->request->getGet('unit_penguasa'));
        $jenisInformasi = trim((string) $this->request->getGet('jenis_informasi'));
        $sort = trim((string) $this->request->getGet('sort'));

        $builder = $this->publicItemBuilder();

        if ($q !== '') {
            $terms = preg_split('/\s+/', trim($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if (empty($terms)) {
                $terms = [$q];
            }

            // Flexible keyword matching:
            // each token must appear in any of target fields (AND between tokens),
            // so reversed word order is still matched.
            foreach ($terms as $term) {
                $builder->groupStart()
                    ->like('dip_item.nama_dokumen', $term)
                    ->orLike('dip_item.kata_kunci', $term)
                    ->orLike('dip_item.ringkasan', $term)
                    ->orLike('dip_item.penanggung_jawab', $term)
                    ->groupEnd();
            }
        }

        if ($grupId !== '' && ctype_digit($grupId)) {
            $builder->where('dip_item.grup_id', (int) $grupId);
        }
        if (in_array($kategoriPemilu, ['pemilu', 'non_pemilu'], true)) {
            $builder->where('dip_item.kategori_pemilu', $kategoriPemilu);
        }

        if ($jenisPemiluId !== '' && ctype_digit($jenisPemiluId)) {
            $this->applyJenisPemiluFilter($builder, (int) $jenisPemiluId);
        }

        if ($unitPenguasa !== '' && ctype_digit($unitPenguasa)) {
            $builder->where('dip_item.unit_penguasa', (int) $unitPenguasa);
        }

        if (in_array($jenisInformasi, ['setiap_saat', 'berkala', 'serta_merta', 'dikecualikan'], true)) {
            $builder->where('dip_item.jenis_informasi', $jenisInformasi);
        }

        if ($sort === 'dilihat') {
            $builder->orderBy('view_count', 'DESC')->orderBy('dip_item.id', 'DESC');
        } elseif ($sort === 'diunduh') {
            $builder->orderBy('download_count', 'DESC')->orderBy('dip_item.id', 'DESC');
        } else {
            $builder->orderBy('dip_item.created_at', 'DESC')->orderBy('dip_item.id', 'DESC');
            $sort = 'terbaru';
        }

        $items = $builder->paginate(12, 'public');
        $pager = $this->itemModel->pager;

        $stats = $this->summaryStats();
        $latestItems = $this->publicItemBuilder()
            ->orderBy('dip_item.created_at', 'DESC')
            ->orderBy('dip_item.id', 'DESC')
            ->findAll(6);

        return view('Modules\\InformasiPublik\\Views\\index', [
            'title' => 'Graha Cerdas Pemilu',
            'publicNavActive' => 'pencarian',
            'heroSliderImages' => $this->heroSliderImages(),
            'items' => $items,
            'pager' => $pager,
            'stats' => $stats,
            'latestItems' => $latestItems,
            'favoriteItems' => $this->favoriteItems(5),
            'popularViewed' => $this->topItems('view_count', 5),
            'jenisInformasiStats' => $this->jenisInformasiStats(),
            'grup' => $this->grupModel->where('aktif', 1)->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->findAll(),
            'jenisPemilu' => $this->jenisPemiluWithCount(),
            'unitKerja' => db_connect()->table('unit_kerja')->select('id, nama, singkatan')->orderBy('singkatan', 'ASC')->orderBy('nama', 'ASC')->get()->getResultArray(),
            'q' => $q,
            'grupId' => $grupId,
            'kategoriPemilu' => $kategoriPemilu,
            'jenisPemiluId' => $jenisPemiluId,
            'unitPenguasa' => $unitPenguasa,
            'jenisInformasi' => $jenisInformasi,
            'sort' => $sort,
            'jenisInformasiMap' => $this->jenisInformasiMap(),
        ]);
    }

    public function pencarian()
    {
        $q = trim((string) $this->request->getGet('q'));
        $items = [];
        $pager = null;
        $total = 0;

        if ($q !== '') {
            $db = db_connect();
            $terms = preg_split('/\s+/', trim($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if ($terms === []) {
                $terms = [$q];
            }

            $scoreParts = [];
            foreach ($terms as $term) {
                $termLower = mb_strtolower($term);
                $like = '%' . $db->escapeLikeString($termLower) . '%';
                $likeEscaped = $db->escape($like);
                $scoreParts[] = "(CASE WHEN LOWER(dip_item.nama_dokumen) LIKE {$likeEscaped} ESCAPE '!' THEN 16 ELSE 0 END)";
                $scoreParts[] = "(CASE WHEN LOWER(dip_item.kata_kunci) LIKE {$likeEscaped} ESCAPE '!' THEN 14 ELSE 0 END)";
                $scoreParts[] = "(CASE WHEN LOWER(dip_item.ringkasan) LIKE {$likeEscaped} ESCAPE '!' THEN 6 ELSE 0 END)";
            }

            $phraseLower = mb_strtolower($q);
            $phraseLike = '%' . $db->escapeLikeString($phraseLower) . '%';
            $phraseEscaped = $db->escape($phraseLike);
            $scoreParts[] = "(CASE WHEN LOWER(dip_item.nama_dokumen) LIKE {$phraseEscaped} ESCAPE '!' THEN 28 ELSE 0 END)";
            $scoreParts[] = "(CASE WHEN LOWER(dip_item.kata_kunci) LIKE {$phraseEscaped} ESCAPE '!' THEN 20 ELSE 0 END)";

            $scoreExpr = implode(' + ', $scoreParts);
            $builder = $this->publicItemBuilder()
                ->select("({$scoreExpr}) AS relevansi_skor", false);

            $builder->groupStart();
            foreach ($terms as $term) {
                $builder->orLike('dip_item.nama_dokumen', $term)
                    ->orLike('dip_item.kata_kunci', $term)
                    ->orLike('dip_item.ringkasan', $term);
            }
            $builder->groupEnd();

            $builder->orderBy('relevansi_skor', 'DESC')
                ->orderBy('dip_item.created_at', 'DESC')
                ->orderBy('dip_item.id', 'DESC');

            $items = $builder->paginate(20, 'publicSearch');
            $pager = $this->itemModel->pager;
            $total = (int) $pager->getTotal('publicSearch');
        }

        return view('Modules\\InformasiPublik\\Views\\pencarian', [
            'title' => 'Pencarian Informasi Publik',
            'publicNavActive' => 'pencarian',
            'q' => $q,
            'items' => $items,
            'pager' => $pager,
            'total' => $total,
            'jenisInformasiMap' => $this->jenisInformasiMap(),
        ]);
    }

    public function detil($id)
    {
        $item = $this->findPublicItem((int) $id);
        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Informasi tidak ditemukan.');
        }

        helper('captcha');
        generateCaptcha();

        $this->incrementStat((int) $id, 'view');
        $item = $this->findPublicItem((int) $id) ?? $item;

        return view('Modules\\InformasiPublik\\Views\\detil', [
            'title' => 'Detail Informasi Publik',
            'publicNavActive' => '',
            'item' => $item,
            'jenisInformasiMap' => $this->jenisInformasiMap(),
        ]);
    }

    public function jenisPemilu()
    {
        $jenisPemilu = $this->jenisPemiluWithCount();
        $selectedId = trim((string) $this->request->getGet('jenis_pemilu_id'));
        $q = trim((string) $this->request->getGet('q'));
        $selectedJenisPemiluId = ctype_digit($selectedId) ? (int) $selectedId : 0;

        $items = [];
        $pager = null;
        $selectedJenis = null;
        $topViewed = [];

        if ($selectedJenisPemiluId > 0) {
            foreach ($jenisPemilu as $row) {
                if ((int) ($row['id'] ?? 0) === $selectedJenisPemiluId) {
                    $selectedJenis = $row;
                    break;
                }
            }

            $builder = $this->publicItemBuilder()
                ->orderBy('view_count', 'DESC')
                ->orderBy('dip_item.id', 'DESC');
            $this->applyJenisPemiluFilter($builder, $selectedJenisPemiluId);

            if ($q !== '') {
                $terms = preg_split('/\s+/', trim($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                if (empty($terms)) {
                    $terms = [$q];
                }
                foreach ($terms as $term) {
                    $builder->groupStart()
                        ->like('dip_item.nama_dokumen', $term)
                        ->orLike('dip_item.kata_kunci', $term)
                        ->orLike('dip_item.ringkasan', $term)
                        ->orLike('dip_item.penanggung_jawab', $term)
                        ->groupEnd();
                }
            }

            $items = $builder->paginate(12, 'publicJenisPemilu');
            $pager = $this->itemModel->pager;

            $topBuilder = $this->publicItemBuilder()
                ->orderBy('view_count', 'DESC')
                ->orderBy('dip_item.id', 'DESC');
            $this->applyJenisPemiluFilter($topBuilder, $selectedJenisPemiluId);
            if ($q !== '') {
                $terms = preg_split('/\s+/', trim($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
                if (empty($terms)) {
                    $terms = [$q];
                }
                foreach ($terms as $term) {
                    $topBuilder->groupStart()
                        ->like('dip_item.nama_dokumen', $term)
                        ->orLike('dip_item.kata_kunci', $term)
                        ->orLike('dip_item.ringkasan', $term)
                        ->orLike('dip_item.penanggung_jawab', $term)
                        ->groupEnd();
                }
            }
            $topViewed = $topBuilder->findAll(8);
        } else {
            $topViewed = $this->topItems('view_count', 8);
        }

        return view('Modules\\InformasiPublik\\Views\\jenis_pemilu', [
            'title' => 'Jelajahi Berdasarkan Jenis Pemilu',
            'publicNavActive' => 'jenis_pemilu',
            'jenisPemilu' => $jenisPemilu,
            'selectedJenisPemiluId' => $selectedJenisPemiluId,
            'selectedJenis' => $selectedJenis,
            'items' => $items,
            'pager' => $pager,
            'q' => $q,
            'topViewed' => $topViewed,
            'jenisInformasiMap' => $this->jenisInformasiMap(),
        ]);
    }

    public function jenisInformasi($jenis = 'setiap_saat')
    {
        $jenis = trim((string) $jenis);
        $allowed = ['setiap_saat', 'berkala', 'serta_merta', 'dikecualikan'];
        if (!in_array($jenis, $allowed, true)) {
            $jenis = 'setiap_saat';
        }

        $q = trim((string) $this->request->getGet('q'));
        $builder = $this->publicItemBuilder()
            ->where('dip_item.jenis_informasi', $jenis)
            ->orderBy('dip_item.created_at', 'DESC')
            ->orderBy('dip_item.id', 'DESC');

        if ($q !== '') {
            $terms = preg_split('/\s+/', trim($q), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if (empty($terms)) {
                $terms = [$q];
            }
            foreach ($terms as $term) {
                $builder->groupStart()
                    ->like('dip_item.nama_dokumen', $term)
                    ->orLike('dip_item.kata_kunci', $term)
                    ->orLike('dip_item.ringkasan', $term)
                    ->orLike('dip_item.penanggung_jawab', $term)
                    ->groupEnd();
            }
        }

        $items = $builder->paginate(20, 'publicJenisInformasi');
        $pager = $this->itemModel->pager;
        $jenisInformasiMap = $this->jenisInformasiMap();
        $jenisLabel = (string) ($jenisInformasiMap[$jenis] ?? $jenis);

        return view('Modules\\InformasiPublik\\Views\\jenis_informasi', [
            'title' => 'Informasi ' . $jenisLabel,
            'publicNavActive' => 'jenis_informasi_' . $jenis,
            'jenisInformasiKey' => $jenis,
            'jenisInformasiLabel' => $jenisLabel,
            'q' => $q,
            'items' => $items,
            'pager' => $pager,
            'jenisInformasiMap' => $jenisInformasiMap,
        ]);
    }

    public function reportLink($id)
    {
        $item = $this->itemModel->select('id, sumber_url, sumber_file')->find((int) $id);
        if (!$item) {
            return redirect()->to(site_url('informasi-publik'))->with('error', 'Data informasi tidak ditemukan.');
        }

        $captchaInput = $this->request->getPost('captcha');
        $captchaResult = session()->get('captcha.result');
        if ((int) $captchaInput !== (int) $captchaResult) {
            return redirect()->back()->withInput()->with('error', 'Captcha salah.');
        }

        $rules = [
            'jenis_masalah' => 'required|in_list[broken,tidak_sesuai,tidak_bisa_diakses,lainnya]',
            'deskripsi' => 'required|min_length[5]|max_length[1000]',
            'pelapor_nama' => 'permit_empty|max_length[150]',
            'pelapor_kontak' => 'permit_empty|max_length[150]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Form laporan link belum lengkap/valid.');
        }

        $this->linkReportModel->insert([
            'item_id' => (int) $item['id'],
            'url_sumber' => !empty($item['sumber_url']) ? (string) $item['sumber_url'] : (!empty($item['sumber_file']) ? (string) $item['sumber_file'] : null),
            'jenis_masalah' => (string) $this->request->getPost('jenis_masalah'),
            'deskripsi' => trim((string) $this->request->getPost('deskripsi')),
            'pelapor_nama' => trim((string) $this->request->getPost('pelapor_nama')) ?: null,
            'pelapor_kontak' => trim((string) $this->request->getPost('pelapor_kontak')) ?: null,
            'status' => 'baru',
        ]);

        $judulNotif = 'Laporan Broken Link Baru';
        $pesanNotif = 'Ada laporan broken link baru pada item #' . (int) $item['id'] . '. Segera ditindaklanjuti.';
        $this->kirimNotifikasiKeLevel(['admin', 'operator'], $judulNotif, $pesanNotif, site_url('permohonan-informasi'));

        return redirect()->to(site_url('informasi-publik/detil/' . (int) $id))->with('success', 'Laporan link berhasil dikirim. Terima kasih.');
    }

    public function permohonan()
    {
        helper('captcha');
        generateCaptcha();

        return view('Modules\\InformasiPublik\\Views\\permohonan', [
            'title' => 'Form Permohonan Informasi',
            'publicNavActive' => '',
        ]);
    }

    public function storePermohonan()
    {
        $captchaInput = $this->request->getPost('captcha');
        $captchaResult = session()->get('captcha.result');
        if ((int) $captchaInput !== (int) $captchaResult) {
            return redirect()->back()->withInput()->with('error', 'Captcha salah.');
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
            'tanda_tangan_canvas' => 'required',
            'tanda_tangan_canvas_filled' => 'required|in_list[1]',
            'dokumen_pelengkap' => 'permit_empty|max_size[dokumen_pelengkap,4096]|ext_in[dokumen_pelengkap,pdf,jpg,jpeg,png,doc,docx]',
        ];
        $messages = [
            'alamat' => [
                'required' => 'Alamat wajib diisi.',
                'min_length' => 'Alamat minimal 8 karakter.',
            ],
            'informasi_diminta' => [
                'required' => 'Rincian Informasi yang Diminta wajib diisi.',
                'min_length' => 'Rincian Informasi yang Diminta minimal 10 karakter.',
            ],
            'tujuan_penggunaan' => [
                'required' => 'Tujuan Penggunaan Informasi wajib diisi.',
                'min_length' => 'Tujuan Penggunaan Informasi minimal 10 karakter.',
            ],
            'tanda_tangan_canvas' => [
                'required' => 'Tanda tangan pemohon wajib diisi.',
            ],
            'tanda_tangan_canvas_filled' => [
                'required' => 'Tanda tangan pemohon wajib diisi.',
                'in_list' => 'Tanda tangan pemohon wajib diisi.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            $errors = $this->validator ? $this->validator->getErrors() : [];
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon periksa kembali input formulir.')
                ->with('validation_errors', $errors);
        }

        $ttdCanvas = trim((string) $this->request->getPost('tanda_tangan_canvas'));
        if (!preg_match('#^data:image/png;base64,#', $ttdCanvas)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon periksa kembali input formulir.')
                ->with('validation_errors', ['Tanda tangan pemohon tidak valid.']);
        }

        $ttdBase64 = substr($ttdCanvas, strpos($ttdCanvas, ',') + 1);
        $decodedTtd = base64_decode($ttdBase64, true);
        if ($decodedTtd === false || strlen($decodedTtd) < 100) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Mohon periksa kembali input formulir.')
                ->with('validation_errors', ['Tanda tangan pemohon tidak valid atau kosong.']);
        }

        $nomor = $this->generateNomorPermohonan();
        $lampiran = null;
        $upload = $this->request->getFile('dokumen_pelengkap');
        if ($upload && $upload->isValid() && !$upload->hasMoved()) {
            $lampiran = $this->storePermohonanLampiran($upload, $nomor);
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

        $this->permohonanModel->insert([
            'nomor_permohonan' => $nomor,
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
            'dokumen_pelengkap' => $lampiran,
            'status' => 'diajukan',
        ]);

        $newId = (int) $this->permohonanModel->getInsertID();
        if ($newId > 0) {
            try {
                $ttdPath = $this->storePermohonanTandaTangan($decodedTtd, $newId);
                $this->permohonanModel->update($newId, [
                    'tanda_tangan_path' => $ttdPath,
                ]);
            } catch (\Throwable $e) {
                log_message('error', 'Gagal simpan tanda tangan permohonan: {message}', ['message' => $e->getMessage()]);
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Tanda tangan gagal disimpan. Silakan coba lagi.');
            }
        }

        if ($newId > 0 && db_connect()->tableExists('dip_permohonan_riwayat')) {
            db_connect()->table('dip_permohonan_riwayat')->insert([
                'permohonan_id' => $newId,
                'status' => 'diajukan',
                'catatan' => 'Permohonan berhasil diajukan oleh pemohon.',
                'processed_by' => null,
                'processed_nama' => 'Pemohon',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $judulNotif = 'Permohonan Informasi Baru';
        $pesanNotif = 'Ada permohonan informasi baru dengan tiket ' . $nomor . '.';
        $this->kirimNotifikasiKeLevel(
            ['admin', 'operator'],
            $judulNotif,
            $pesanNotif,
            site_url('permohonan-informasi')
        );

        $telepon = trim((string) (app_setting('telepon') ?? '-'));
        $successMessage = 'Terima kasih, permohonan informasi Anda berhasil dikirim dan akan segera diproses. '
            . 'Simpan ID tiket dengan baik karena digunakan untuk pelacakan status. '
            . 'Jika membutuhkan informasi lebih lanjut, hubungi layanan telepon: ' . $telepon . '.';

        return redirect()->to(site_url('informasi-publik/permohonan/lacak'))
            ->with('success', $successMessage)
            ->with('nomor_tiket', $nomor);
    }

    public function lacakPermohonan()
    {
        helper('captcha');

        $tiket = strtoupper(trim((string) $this->request->getGet('tiket')));
        $item = null;
        $riwayat = [];
        $captchaInput = $this->request->getGet('captcha');
        $searched = $tiket !== '' && $captchaInput !== null;

        if ($searched) {
            $captchaInput = (string) $captchaInput;
            $captchaResult = (string) (session()->get('captcha.result') ?? '');
            if ($captchaInput === '' || (int) $captchaInput !== (int) $captchaResult) {
                generateCaptcha();
                return view('Modules\\InformasiPublik\\Views\\lacak_permohonan', [
                    'title' => 'Lacak Permohonan Informasi',
                    'publicNavActive' => '',
                    'tiket' => $tiket,
                    'item' => null,
                    'searched' => true,
                    'captchaError' => 'Captcha salah. Silakan coba lagi.',
                    'statusMap' => [
                        'diajukan' => 'Diajukan',
                        'diverifikasi' => 'Diverifikasi',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        'ditolak' => 'Ditolak',
                    ],
                    'riwayat' => [],
                ]);
            }

            $item = $this->permohonanModel
                ->where('nomor_permohonan', $tiket)
                ->first();

            if ($item && db_connect()->tableExists('dip_permohonan_riwayat')) {
                $riwayat = db_connect()->table('dip_permohonan_riwayat')
                    ->where('permohonan_id', (int) ($item['id'] ?? 0))
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getResultArray();
            }
        }

        generateCaptcha();

        return view('Modules\\InformasiPublik\\Views\\lacak_permohonan', [
            'title' => 'Lacak Permohonan Informasi',
            'publicNavActive' => '',
            'tiket' => $tiket,
            'item' => $item,
            'searched' => $searched,
            'statusMap' => [
                'diajukan' => 'Diajukan',
                'diverifikasi' => 'Diverifikasi',
                'diproses' => 'Diproses',
                'selesai' => 'Selesai',
                'ditolak' => 'Ditolak',
            ],
            'riwayat' => $riwayat,
        ]);
    }

    public function unduh($id)
    {
        $item = $this->itemModel
            ->select('id, nama_dokumen, sumber_file')
            ->where('id', (int) $id)
            ->where('sumber_input !=', 'kosongi')
            ->first();

        if (!$item || empty($item['sumber_file'])) {
            return redirect()->to(site_url('informasi-publik'));
        }

        $this->incrementStat((int) $id, 'download');

        return redirect()->to(base_url($item['sumber_file']));
    }

    public function sumberUrl($id)
    {
        $item = $this->itemModel
            ->select('id, sumber_url')
            ->where('id', (int) $id)
            ->where('sumber_input !=', 'kosongi')
            ->first();

        if (!$item || empty($item['sumber_url'])) {
            return redirect()->to(site_url('informasi-publik'))->with('error', 'Tautan sumber tidak tersedia.');
        }

        $url = trim((string) $item['sumber_url']);
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect()->to(site_url('informasi-publik/detil/' . (int) $id))->with('error', 'Format URL sumber tidak valid.');
        }

        $this->incrementStat((int) $id, 'download');

        return redirect()->to($url);
    }

    private function publicItemBuilder()
    {
        $builder = $this->itemModel
            ->select("dip_item.*, dip_grup.nama AS grup_nama, dip_grup.kode AS grup_kode, COALESCE(NULLIF(jp_agg.jenis_pemilu_nama, ''), 'Non Pemilu') AS jenis_pemilu_nama, CONCAT(COALESCE(uk.singkatan,'-'),' - ',COALESCE(uk.nama,'-')) AS unit_penguasa_label")
            ->join('dip_grup', 'dip_grup.id = dip_item.grup_id', 'left')
            ->join('unit_kerja uk', 'uk.id = dip_item.unit_penguasa', 'left')
            ->where('dip_item.sumber_input !=', 'kosongi')
            ->where('dip_item.publikasi', 'ya');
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

        if ($this->hasStatTable()) {
            $statSubquery = '(SELECT item_id, SUM(view_count) AS view_count, SUM(download_count) AS download_count, MAX(last_viewed_at) AS last_viewed_at, MAX(last_downloaded_at) AS last_downloaded_at FROM dip_item_public_stat GROUP BY item_id) ps';
            $builder->select('COALESCE(ps.view_count, 0) AS view_count, COALESCE(ps.download_count, 0) AS download_count, ps.last_viewed_at, ps.last_downloaded_at')
                ->join($statSubquery, 'ps.item_id = dip_item.id', 'left', false);
        } else {
            $builder->select('0 AS view_count, 0 AS download_count, NULL AS last_viewed_at, NULL AS last_downloaded_at');
        }

        return $builder;
    }

    private function findPublicItem(int $id): ?array
    {
        $builder = $this->publicItemBuilder();
        $builder->where('dip_item.id', $id);
        return $builder->first();
    }

    private function summaryStats(): array
    {
        $db = db_connect();

        $totalItem = (int) $db->table('dip_item')->where('sumber_input !=', 'kosongi')->where('publikasi', 'ya')->countAllResults();
        $punyaPdf = (int) $db->table('dip_item')->whereIn('sumber_input', ['pdf', 'mixed'])->where('publikasi', 'ya')->countAllResults();
        $punyaUrl = (int) $db->table('dip_item')->whereIn('sumber_input', ['url', 'mixed'])->where('publikasi', 'ya')->countAllResults();
        $totalGrup = (int) $db->table('dip_grup')->where('aktif', 1)->countAllResults();
        $totalJenisPemilu = (int) $db->table('jenis_pemilu')->countAllResults();
        $item30Hari = (int) $db->table('dip_item')
            ->where('sumber_input !=', 'kosongi')
            ->where('publikasi', 'ya')
            ->where('created_at >=', date('Y-m-d H:i:s', strtotime('-30 days')))
            ->countAllResults();

        $totalLihat = 0;
        $totalUnduh = 0;

        if ($this->hasStatTable()) {
            $row = $db->table('dip_item_public_stat')
                ->select('COALESCE(SUM(view_count), 0) AS total_lihat, COALESCE(SUM(download_count), 0) AS total_unduh')
                ->get()
                ->getRowArray();

            $totalLihat = (int) ($row['total_lihat'] ?? 0);
            $totalUnduh = (int) ($row['total_unduh'] ?? 0);
        }

        return [
            'total_item' => $totalItem,
            'punya_pdf' => $punyaPdf,
            'punya_url' => $punyaUrl,
            'total_grup' => $totalGrup,
            'total_jenis_pemilu' => $totalJenisPemilu,
            'item_30_hari' => $item30Hari,
            'total_lihat' => $totalLihat,
            'total_unduh' => $totalUnduh,
        ];
    }

    private function jenisInformasiStats(): array
    {
        $rows = db_connect()->table('dip_item')
            ->select('jenis_informasi, COUNT(*) AS total')
            ->where('sumber_input !=', 'kosongi')
            ->where('publikasi', 'ya')
            ->groupBy('jenis_informasi')
            ->get()
            ->getResultArray();

        $stats = [
            'setiap_saat' => 0,
            'berkala' => 0,
            'serta_merta' => 0,
            'dikecualikan' => 0,
        ];

        foreach ($rows as $row) {
            $key = (string) ($row['jenis_informasi'] ?? '');
            if (array_key_exists($key, $stats)) {
                $stats[$key] = (int) ($row['total'] ?? 0);
            }
        }

        return $stats;
    }

    private function topItems(string $metric, int $limit = 5): array
    {
        $metric = $metric === 'download_count' ? 'download_count' : 'view_count';

        if (!$this->hasStatTable()) {
            return $this->itemModel
                ->select('dip_item.id, dip_item.nama_dokumen')
                ->where('dip_item.sumber_input !=', 'kosongi')
                ->where('dip_item.publikasi', 'ya')
                ->orderBy('dip_item.created_at', 'DESC')
                ->findAll($limit);
        }

        $statSubquery = '(SELECT item_id, SUM(view_count) AS view_count, SUM(download_count) AS download_count FROM dip_item_public_stat GROUP BY item_id) ps';

        return $this->itemModel
            ->select("dip_item.id, dip_item.nama_dokumen, COALESCE(ps.{$metric}, 0) AS metric_total")
            ->join($statSubquery, 'ps.item_id = dip_item.id', 'left', false)
            ->where('dip_item.sumber_input !=', 'kosongi')
            ->where('dip_item.publikasi', 'ya')
            ->orderBy($metric, 'DESC')
            ->orderBy('dip_item.id', 'DESC')
            ->findAll($limit);
    }

    private function favoriteItems(int $limit = 5): array
    {
        return $this->publicItemBuilder()
            ->where('dip_item.favorit', 1)
            ->orderBy('view_count', 'DESC')
            ->orderBy('dip_item.id', 'DESC')
            ->findAll($limit);
    }

    private function jenisPemiluWithCount(): array
    {
        if ($this->hasItemJenisPemiluPivot()) {
            return db_connect()->table('jenis_pemilu jp')
                ->select('jp.id, jp.nama, jp.nama_singkat, COUNT(DISTINCT di.id) AS total_item')
                ->join('dip_item_jenis_pemilu dip', 'dip.jenis_pemilu_id = jp.id', 'left')
                ->join('dip_item di', "di.id = dip.dip_item_id AND di.sumber_input != 'kosongi' AND di.publikasi = 'ya'", 'left')
                ->groupBy('jp.id, jp.nama, jp.nama_singkat')
                ->having('COUNT(DISTINCT di.id) >', 0)
                ->orderBy('jp.nama', 'ASC')
                ->get()
                ->getResultArray();
        }

        if (!$this->hasLegacyJenisPemiluIdColumn()) {
            return [];
        }

        return db_connect()->table('jenis_pemilu jp')
            ->select('jp.id, jp.nama, jp.nama_singkat, COUNT(di.id) AS total_item')
            ->join('dip_item di', "di.jenis_pemilu_id = jp.id AND di.sumber_input != 'kosongi' AND di.publikasi = 'ya'", 'left')
            ->groupBy('jp.id, jp.nama, jp.nama_singkat')
            ->having('COUNT(di.id) >', 0)
            ->orderBy('jp.nama', 'ASC')
            ->get()
            ->getResultArray();
    }

    private function applyJenisPemiluFilter($builder, int $jenisPemiluId): void
    {
        if ($jenisPemiluId <= 0) {
            return;
        }

        if ($this->hasItemJenisPemiluPivot()) {
            $builder->where("EXISTS (
                SELECT 1 FROM dip_item_jenis_pemilu dipf
                WHERE dipf.dip_item_id = dip_item.id
                  AND dipf.jenis_pemilu_id = " . (int) $jenisPemiluId . "
            )", null, false);
            return;
        }

        if (!$this->hasLegacyJenisPemiluIdColumn()) {
            $builder->where('1=0', null, false);
            return;
        }

        $builder->where('dip_item.jenis_pemilu_id', $jenisPemiluId);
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

    private function heroSliderImages(): array
    {
        $dir = rtrim((string) FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'slider';
        if (!is_dir($dir)) {
            return [base_url('assets/images/home_dip.png')];
        }

        $patterns = ['*.jpg', '*.jpeg', '*.png', '*.webp', '*.gif', '*.JPG', '*.JPEG', '*.PNG', '*.WEBP', '*.GIF'];
        $files = [];
        foreach ($patterns as $pattern) {
            $found = glob($dir . DIRECTORY_SEPARATOR . $pattern);
            if (!empty($found)) {
                $files = array_merge($files, $found);
            }
        }

        $files = array_values(array_unique($files));
        sort($files, SORT_NATURAL | SORT_FLAG_CASE);

        $urls = [];
        foreach ($files as $file) {
            $name = basename((string) $file);
            if ($name === '') {
                continue;
            }
            $urls[] = base_url('assets/images/slider/' . $name);
        }

        if ($urls === []) {
            $urls[] = base_url('assets/images/home_dip.png');
        }

        return $urls;
    }

    private function kirimNotifikasiKeLevel(array $levels, string $judul, string $pesan, ?string $url = null): void
    {
        $pegawaiIds = $this->getPegawaiIdsByUserLevels($levels);
        foreach ($pegawaiIds as $pegawaiId) {
            $this->notifikasiService->kirim((int) $pegawaiId, $judul, $pesan, $url);
        }
    }

    private function getPegawaiIdsByUserLevels(array $levels): array
    {
        $levels = array_values(array_unique(array_filter(array_map('strval', $levels))));
        if ($levels === []) {
            return [];
        }

        $rows = db_connect()
            ->table('users')
            ->select('pegawai_id')
            ->whereIn('level', $levels)
            ->where('status', 'aktif')
            ->where('pegawai_id IS NOT NULL', null, false)
            ->get()
            ->getResultArray();

        $ids = [];
        foreach ($rows as $row) {
            $id = (int) ($row['pegawai_id'] ?? 0);
            if ($id > 0) {
                $ids[$id] = $id;
            }
        }

        return array_values($ids);
    }

    private function incrementStat(int $itemId, string $type): void
    {
        if (!$this->hasStatTable()) {
            return;
        }

        $db = db_connect();

        if ($type === 'download') {
            $sql = "INSERT INTO dip_item_public_stat (item_id, view_count, download_count, last_downloaded_at, created_at, updated_at)\n"
                . "VALUES (?, 0, 1, NOW(), NOW(), NOW())\n"
                . "ON DUPLICATE KEY UPDATE download_count = download_count + 1, last_downloaded_at = NOW(), updated_at = NOW()";
            $db->query($sql, [$itemId]);
            return;
        }

        $sql = "INSERT INTO dip_item_public_stat (item_id, view_count, download_count, last_viewed_at, created_at, updated_at)\n"
            . "VALUES (?, 1, 0, NOW(), NOW(), NOW())\n"
            . "ON DUPLICATE KEY UPDATE view_count = view_count + 1, last_viewed_at = NOW(), updated_at = NOW()";
        $db->query($sql, [$itemId]);
    }

    private function hasStatTable(): bool
    {
        static $checked = false;
        static $exists = false;

        if ($checked) {
            return $exists;
        }

        $exists = db_connect()->tableExists('dip_item_public_stat');
        $checked = true;

        return $exists;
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

    private function generateNomorPermohonan(): string
    {
        $prefix = 'PPID-' . date('Ymd') . '-';
        $random = strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        return $prefix . $random;
    }

    private function storePermohonanLampiran($upload, string $nomor): string
    {
        $year = date('Y');
        $month = date('m');
        $dir = FCPATH . 'uploads/permohonan/' . $year . '/' . $month;
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Folder upload lampiran permohonan gagal dibuat.');
        }

        $ext = strtolower((string) $upload->getExtension());
        $safeNomor = preg_replace('/[^A-Za-z0-9\\-]/', '', $nomor);
        $filename = 'permohonan_' . $safeNomor . '_' . date('His') . '.' . $ext;
        $upload->move($dir, $filename, true);

        return 'uploads/permohonan/' . $year . '/' . $month . '/' . $filename;
    }

    private function storePermohonanTandaTangan(string $decodedTtd, int $permohonanId): string
    {
        $year = date('Y');
        $month = date('m');
        $baseDir = FCPATH . 'uploads/permohonan/' . $year . '/' . $month . '/' . $permohonanId;
        if (!is_dir($baseDir) && !mkdir($baseDir, 0755, true) && !is_dir($baseDir)) {
            throw new \RuntimeException('Folder tanda tangan permohonan gagal dibuat.');
        }

        $filename = 'ttd_permohonan_' . $permohonanId . '_' . date('His') . '.png';
        $fullPath = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        $written = @file_put_contents($fullPath, $decodedTtd);
        if ($written === false || $written <= 0) {
            throw new \RuntimeException('File tanda tangan permohonan gagal disimpan.');
        }

        return 'uploads/permohonan/' . $year . '/' . $month . '/' . $permohonanId . '/' . $filename;
    }
}
