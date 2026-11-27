<?php
namespace Modules\AgendaKegiatan\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\AgendaKegiatan\Models\AgendaKegiatanModel;
use Modules\AgendaKegiatan\Models\AgendaKegiatanLampiranModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Core\Services\TandatanganCanvasService;
use Modules\Core\Libraries\PDFWithFooter;

use Modules\User\Models\UserModel;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;


class AgendaKegiatan extends BaseController
{
    protected $kegiatanModel;
    protected $lampiranModel;
    protected $pegawaiModel;
    protected $tandatanganCanvasService;

    public function __construct()
    {
        $this->kegiatanModel = new AgendaKegiatanModel();
        $this->lampiranModel = new AgendaKegiatanLampiranModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->tandatanganCanvasService = new TandatanganCanvasService();

        helper(['form','global_helper']);
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $pegawaiId = (int) (session('pegawai_id') ?? 0);

        $applyFilter = static function ($builder, ?string $keywordValue, ?string $tahunValue) {
            if (!empty($keywordValue)) {
                $keywords = preg_split('/\s+/', trim($keywordValue)) ?: [];
                $builder->groupStart();
                foreach ($keywords as $word) {
                    if ($word === '') {
                        continue;
                    }
                    $builder->orLike('agenda_kegiatan.judul', $word)
                        ->orLike('agenda_kegiatan.tags', $word);
                }
                $builder->groupEnd();
            }

            if (!empty($tahunValue)) {
                $builder->where('YEAR(agenda_kegiatan.tanggal)', (int) $tahunValue);
            }

            return $builder;
        };

        $builder = (clone $this->kegiatanModel)
            ->select('agenda_kegiatan.*, pegawai.nama')
            ->join('pegawai', 'pegawai.id = agenda_kegiatan.created_by');

        $applyFilter($builder, $keyword, $tahun);

        $tahunList = (clone $this->kegiatanModel)
            ->select('YEAR(tanggal) as tahun')
            ->groupBy('YEAR(tanggal)')
            ->orderBy('tahun', 'DESC')
            ->findAll();

        // =========================
        // PENANDATANGAN (UNTUK CETAK)
        // =========================
        $penandatanganList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            // ->orderBy('jabatan.urutan', 'ASC')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        // =========================
        // STATISTIK
        // =========================
        $today = date('Y-m-d');
        $startWeek = date('Y-m-d', strtotime('-6 days'));
        $startMonth = date('Y-m-01');

        $statsFilteredBuilder = (clone $this->kegiatanModel)
            ->builder('agenda_kegiatan')
            ->select('agenda_kegiatan.id');
        $statsTotalFiltered = (int) $applyFilter($statsFilteredBuilder, $keyword, $tahun)->countAllResults();

        $statsWeekBuilder = (clone $this->kegiatanModel)
            ->builder('agenda_kegiatan')
            ->select('agenda_kegiatan.id')
            ->where('agenda_kegiatan.tanggal >=', $startWeek)
            ->where('agenda_kegiatan.tanggal <=', $today);
        $statsMingguIni = (int) $applyFilter($statsWeekBuilder, $keyword, $tahun)->countAllResults();

        $statsMonthBuilder = (clone $this->kegiatanModel)
            ->builder('agenda_kegiatan')
            ->select('agenda_kegiatan.id')
            ->where('agenda_kegiatan.tanggal >=', $startMonth)
            ->where('agenda_kegiatan.tanggal <=', $today);
        $statsBulanIni = (int) $applyFilter($statsMonthBuilder, $keyword, $tahun)->countAllResults();

        $statsByMe = 0;
        if ($pegawaiId > 0) {
            $statsMeBuilder = (clone $this->kegiatanModel)
                ->builder('agenda_kegiatan')
                ->select('agenda_kegiatan.id')
                ->where('agenda_kegiatan.created_by', $pegawaiId);
            $statsByMe = (int) $applyFilter($statsMeBuilder, $keyword, $tahun)->countAllResults();
        }

        $topContributor = (clone $this->kegiatanModel)
            ->select('agenda_kegiatan.created_by, pegawai.nama, COUNT(agenda_kegiatan.id) AS total')
            ->join('pegawai', 'pegawai.id = agenda_kegiatan.created_by', 'left')
            ->where('agenda_kegiatan.created_by IS NOT NULL', null, false)
            ->where('agenda_kegiatan.created_by >', 0);
        $applyFilter($topContributor, $keyword, $tahun);
        $topContributor = $topContributor
            ->groupBy('agenda_kegiatan.created_by, pegawai.nama')
            ->orderBy('total', 'DESC')
            ->orderBy('pegawai.nama', 'ASC')
            ->first();

        $topContributorMonth = (clone $this->kegiatanModel)
            ->select('agenda_kegiatan.created_by, pegawai.nama, COUNT(agenda_kegiatan.id) AS total')
            ->join('pegawai', 'pegawai.id = agenda_kegiatan.created_by', 'left')
            ->where('agenda_kegiatan.created_by IS NOT NULL', null, false)
            ->where('agenda_kegiatan.created_by >', 0)
            ->where('agenda_kegiatan.tanggal >=', $startMonth)
            ->where('agenda_kegiatan.tanggal <=', $today)
            ->groupBy('agenda_kegiatan.created_by, pegawai.nama')
            ->orderBy('total', 'DESC')
            ->orderBy('pegawai.nama', 'ASC')
            ->first();

        $data['tahunList'] = array_column($tahunList, 'tahun');
        $data['penandatanganList'] =  $penandatanganList;
        $data['kegiatan'] = $builder->orderBy('tanggal', 'DESC')
                                    ->orderBy('agenda_kegiatan.id', 'DESC')
                                    ->paginate(10, 'agenda_kegiatan');

        $data['pager'] = $builder->pager;
        $data['keyword'] = $keyword;
        $data['tahun'] = $tahun;
        $data['currentPage'] = $this->request->getVar('page_agenda_kegiatan') ?? 1;
        $data['stats'] = [
            'total_filtered' => $statsTotalFiltered,
            'minggu_ini' => $statsMingguIni,
            'bulan_ini' => $statsBulanIni,
            'dibuat_saya' => $statsByMe,
            'top_contributor_nama' => $topContributor['nama'] ?? '-',
            'top_contributor_total' => (int) ($topContributor['total'] ?? 0),
            'top_contributor_month_nama' => $topContributorMonth['nama'] ?? '-',
            'top_contributor_month_total' => (int) ($topContributorMonth['total'] ?? 0),
            'start_week' => $startWeek,
            'start_month' => $startMonth,
            'today' => $today,
        ];
        $data['title'] = 'Agenda Kegiatan';

        return view('Modules\AgendaKegiatan\Views\index', $data);
    }

    public function store()
    {
        $rules = [
            'judul' => 'required|min_length[10]',
            'tanggal' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $this->kegiatanModel->save([
            'created_by' => session()->get('pegawai_id'),
            'judul'      => $this->request->getPost('judul'),
            'tanggal'    => $this->request->getPost('tanggal'),
            'tags'       => $this->request->getPost('tags')
        ]);


        return redirect()->back()->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function update($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->back()->with('error', 'Kegiatan tidak ditemukan.');
        }
        if (!$this->canManageAgenda($kegiatan)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengubah agenda ini.');
        }

        $rules = [
            'judul' => 'required|min_length[10]',
            'tanggal' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors())->withInput();
        }

        $this->kegiatanModel->update($id, [
            'judul' => $this->request->getPost('judul'),
            'tanggal' => $this->request->getPost('tanggal'),
            'tags' => $this->request->getPost('tags')
        ]);

        return redirect()->back()->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return redirect()->back()->with('error', 'Kegiatan tidak ditemukan.');
        }
        if (!$this->canDeleteAgenda($kegiatan)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus agenda ini.');
        }

        // Ambil semua lampiran terkait
        $lampiranList = $this->lampiranModel->where('kegiatan_id', $id)->findAll();

        // Hapus file fisik satu per satu
        foreach ($lampiranList as $lampiran) {
            $fullPath = FCPATH . 'uploads/kegiatan/' . $lampiran['nama_file'];
            if (is_file($fullPath)) {
                unlink($fullPath);
            }
        }

        // Hapus data lampiran di database
        $this->lampiranModel->where('kegiatan_id', $id)->delete();

        // Hapus data kegiatan
        $this->kegiatanModel->delete($id);

        return redirect()->back()->with('success', 'Kegiatan & semua lampiran berhasil dihapus.');
    }

    private function canManageAgenda(array $kegiatan): bool
    {
        if (in_array((string) session('level'), ['admin', 'operator'], true)) {
            return true;
        }

        return (int) ($kegiatan['created_by'] ?? 0) === (int) (session('pegawai_id') ?? 0);
    }

    private function canDeleteAgenda(array $kegiatan): bool
    {
        if ((string) (session('level') ?? '') === 'admin') {
            return true;
        }

        return (int) ($kegiatan['created_by'] ?? 0) === (int) (session('pegawai_id') ?? 0);
    }

    public function detil($id)
    {
        $kegiatan = $this->kegiatanModel
            ->select('agenda_kegiatan.*, pegawai.nama')
            ->join('pegawai', 'pegawai.id = agenda_kegiatan.created_by')
            ->where('agenda_kegiatan.id', $id)
            ->first();
            
        // $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kegiatan tidak ditemukan.');
        }

        $lampiran = $this->lampiranModel
            ->where('kegiatan_id', $id)
            // ->where('tipe', 'video')
            ->orderBy('uploaded_at', 'DESC')
            ->findAll();

        $data = [
            'title' => 'Detil Agenda Kegiatan',
            'kegiatan' => $kegiatan,
            'canManageAgenda' => $this->canManageAgenda($kegiatan),
            'dokumen' => array_filter($lampiran, fn($f) => $f['tipe'] == 'dokumen'),
            'gambar' => array_filter($lampiran, fn($f) => $f['tipe'] == 'gambar'),
            'audio'  => array_filter($lampiran, fn($f) => $f['tipe'] == 'audio'),
            'video'  => array_filter($lampiran, fn($f) => $f['tipe'] == 'video'),
        ];

        return view('Modules\AgendaKegiatan\Views\detil', $data);
    }

    public function simpanCatatan($id)
    {
        $isAjax = $this->request->isAJAX();
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            if ($isAjax) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'Kegiatan tidak ditemukan.',
                ]);
            }
            return redirect()->back()->with('catatan_error', 'Kegiatan tidak ditemukan.');
        }
        if (!$this->canManageAgenda($kegiatan)) {
            if ($isAjax) {
                return $this->response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk mengubah catatan ini.',
                ]);
            }
            return redirect()->back()->with('catatan_error', 'Anda tidak memiliki izin untuk mengubah catatan ini.');
        }

        $catatan = (string) $this->request->getPost('catatan');
        $plainText = trim(str_replace("\xc2\xa0", ' ', strip_tags($catatan)));
        if ($plainText === '') {
            if ($isAjax) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'Catatan tidak boleh kosong.',
                ]);
            }
            return redirect()->back()->with('catatan_error', 'Catatan tidak boleh kosong.');
        }

        $this->kegiatanModel->update($id, ['catatan' => $catatan]);
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Data disimpan.',
                'saved_at' => date('H:i:s'),
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }
        return redirect()->back()->with('catatan_success', 'Data disimpan...');
    }

    public function upload($id, $tipe)
    {
        $isAjax = $this->request->isAJAX();
        $respondError = function (string $message, int $statusCode = 400) use ($isAjax) {
            if ($isAjax) {
                return $this->response
                    ->setStatusCode($statusCode)
                    ->setJSON([
                        'success' => false,
                        'message' => $message,
                        'csrf_name' => csrf_token(),
                        'csrf_hash' => csrf_hash(),
                    ]);
            }
            return redirect()->back()->with('error', $message);
        };
        $respondSuccess = function (string $message, array $extra = []) use ($isAjax) {
            if ($isAjax) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => $message,
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ] + $extra);
            }
            return redirect()->back()->with('success', $message);
        };

        $file = $this->request->getFile('lampiran');
        if (!$file || !$file->isValid()) {
            $file = $this->request->getFile('file'); // default Dropzone
            if (!$file || !$file->isValid()) {
                return $respondError('File tidak ditemukan atau tidak valid.', 422);
            }
        }

        $allowed = [
            'dokumen' => ['pdf', 'doc', 'docx', 'xls', 'xlsx'],
            'gambar' => ['jpg', 'jpeg', 'png', 'webp'],
            'audio' => ['mp3', 'wav', 'ogg', 'webm'],
            'video' => ['mp4', 'mkv', 'ogg', 'webm']
        ];

        if (!isset($allowed[$tipe])) {
            return $respondError('Tipe lampiran tidak dikenal.', 400);
        }

        $extension = strtolower((string) $file->getExtension());
        if (!in_array($extension, $allowed[$tipe], true)) {
            return $respondError('Jenis file tidak diizinkan.', 422);
        }

        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            return $respondError('Kegiatan tidak ditemukan.', 404);
        }
        if (!$this->canManageAgenda($kegiatan)) {
            return $respondError('Anda tidak memiliki izin untuk mengunggah lampiran pada agenda ini.', 403);
        }

        $tahun = date('Y', strtotime($kegiatan['tanggal']));
        $folder = "uploads/kegiatan/$tipe/$tahun";
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        $originalName = pathinfo($file->getName(), PATHINFO_FILENAME);
        $extension = $file->getExtension();
        $timestamp = time();
        $namaBaru = url_title($originalName, '_', true) . "_$timestamp.$extension";

        $file->move($folder, $namaBaru);

        $lampiranData = [
            'kegiatan_id' => $id,
            'nama_file' => "$tipe/$tahun/$namaBaru",
            'tipe' => $tipe
        ];
        $this->lampiranModel->insert($lampiranData);
        $lampiranId = (int) $this->lampiranModel->getInsertID();

        return $respondSuccess(ucfirst($tipe) . ' berhasil diunggah.', [
            'item' => [
                'id' => $lampiranId,
                'tipe' => $tipe,
                'nama_file' => $lampiranData['nama_file'],
                'basename' => basename($lampiranData['nama_file']),
                'url' => base_url('uploads/kegiatan/' . $lampiranData['nama_file']),
            ],
        ]);
    }

    public function uploadAudio($id)
    {
        $isAjax = $this->request->isAJAX();
        $kegiatan = $this->kegiatanModel->find($id);
        if (!$kegiatan) {
            if ($isAjax) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'Kegiatan tidak ditemukan.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Kegiatan tidak ditemukan.");
        }
        if (!$this->canManageAgenda($kegiatan)) {
            if ($isAjax) {
                return $this->response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk mengunggah audio pada agenda ini.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk mengunggah audio pada agenda ini.');
        }

        $file = $this->request->getFile('audioBlob');
        if (!$file || !$file->isValid()) {
            if ($isAjax) {
                return $this->response->setStatusCode(422)->setJSON([
                    'success' => false,
                    'message' => 'File tidak valid.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        // Nama file random agar unik dan tidak bentrok.
        $ext = strtolower((string) $file->getExtension());
        if ($ext === '') {
            $ext = 'webm';
        }

        $tahun = date('Y', strtotime($kegiatan['tanggal']));
        $folder = "uploads/kegiatan/audio/$tahun";

        if (!is_dir(FCPATH . $folder)) {
            mkdir(FCPATH . $folder, 0777, true);
        }

        $newName = 'audio_' . bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;

        // Simpan file ke folder yang benar
        $file->move(FCPATH . $folder, $newName);

        // Simpan ke database
        $lampiranData = [
            'kegiatan_id' => $id,
            'nama_file' => "audio/$tahun/$newName", // <== SIMPAN path relatif ini
            'tipe' => 'audio'
        ];
        $this->lampiranModel->insert($lampiranData);
        $lampiranId = (int) $this->lampiranModel->getInsertID();

        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Audio berhasil diunggah.',
                'item' => [
                    'id' => $lampiranId,
                    'tipe' => 'audio',
                    'nama_file' => $lampiranData['nama_file'],
                    'basename' => basename($lampiranData['nama_file']),
                    'url' => base_url('uploads/kegiatan/' . $lampiranData['nama_file']),
                ],
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }
        return redirect()->back()->with('success', 'Audio berhasil diunggah.');
    }
    
    public function transkripAudio($id)
    {
        helper('transkrip_helper'); 

        $lampiran = $this->lampiranModel->find($id);
        if (!$lampiran || $lampiran['tipe'] !== 'audio') {
            return $this->response->setJSON(['success' => false, 'message' => 'Audio tidak ditemukan.']);
        }

        $force = $this->request->getGet('force'); // gunakan ?force=1 di URL untuk retranskripsi paksa

        // ✅ Jika sudah ada dan tidak dipaksa, tampilkan hasil dari DB
        if (!$force && !empty($lampiran['transkrip'])) {
            return $this->response->setJSON([
                'success' => true,
                'text' => $lampiran['transkrip']
            ]);
        }

        $fullPath = FCPATH . 'uploads/kegiatan/' . $lampiran['nama_file'];
        if (!file_exists($fullPath)) {
            return $this->response->setJSON(['success' => false, 'message' => 'File audio tidak ditemukan.']);
        }

        try {
            $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL, 'http://host.docker.internal:5000/transkrip');
            curl_setopt($ch, CURLOPT_URL, 'http://whisper-app:5000/transkrip');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);

            $cfile = new \CURLFile($fullPath, mime_content_type($fullPath), basename($fullPath));
            curl_setopt($ch, CURLOPT_POSTFIELDS, ['file' => $cfile]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlError = curl_error($ch);
            curl_close($ch);

            if ($httpCode != 200 || !$response) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Gagal menghubungi server Flask. ' . ($curlError ?: 'HTTP ' . $httpCode)
                ]);
            }

            $data = json_decode($response, true);
            if (!isset($data['success']) || !$data['success']) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $data['message'] ?? 'Gagal memproses transkripsi.'
                ]);
            }

            // ✅ Format hasil transkripsi
            if (!empty($data['segments']) && is_array($data['segments'])) {
                $teksFormatted = formatTranskripWithTime($data['segments']);
            } else {
                $teksFormatted = formatTranskrip($data['text'] ?? '');
            }

            // ✅ Tambahkan sumber file
            $namaFile = basename($lampiran['nama_file']);
            $teksFormatted = "<p><em>Sumber: $namaFile</em></p>" . $teksFormatted;

            // ✅ Simpan ke DB
            $this->lampiranModel->update($id, ['transkrip' => $teksFormatted]);

            return $this->response->setJSON([
                'success' => true,
                'text' => $teksFormatted
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Kesalahan sistem: ' . $e->getMessage()
            ]);
        }
    }


    public function hapusLampiran($id)
    {
        $isAjax = $this->request->isAJAX();
        $lampiran = $this->lampiranModel->find($id);
        if (!$lampiran) {
            if ($isAjax) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'Lampiran tidak ditemukan.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return redirect()->back()->with('error', 'Lampiran tidak ditemukan.');
        }
        $kegiatan = $this->kegiatanModel->find((int) ($lampiran['kegiatan_id'] ?? 0));
        if (!$kegiatan || !$this->canDeleteAgenda($kegiatan)) {
            if ($isAjax) {
                return $this->response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'message' => 'Anda tidak memiliki izin untuk menghapus lampiran ini.',
                    'csrf_name' => csrf_token(),
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menghapus lampiran ini.');
        }

        $fullPath = FCPATH . 'uploads/kegiatan/' . $lampiran['nama_file'];
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        $this->lampiranModel->delete($id);
        if ($isAjax) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Lampiran berhasil dihapus.',
                'deleted_id' => (int) $id,
                'csrf_name' => csrf_token(),
                'csrf_hash' => csrf_hash(),
            ]);
        }
        return redirect()->back()->with('success', 'Lampiran berhasil dihapus.');
    }

    public function cetak()
    {
        $format = $this->request->getVar('format');

        if ($format === 'xls') {
            return $this->cetakExcel();
        }

        return $this->cetakPDF();
    }

    public function cetakPDF()
    {
        $input = $this->request->getVar();

        $tglAwal  = $input['tanggal_awal'] ?? null;
        $tglAkhir = $input['tanggal_akhir'] ?? null;
        $tglCetak = $input['tanggal_cetak'] ?? date('Y-m-d');
        $ttdId    = $input['penandatangan_id'] ?? null;
        $metodeTtd = $input['metode_ttd'] ?? 'file';
        $ttdCanvas = $input['tanda_tangan_canvas'] ?? null;
        $ttdCanvasFilled = (string) ($input['tanda_tangan_canvas_filled'] ?? '0');

        if (!$tglAwal || !$tglAkhir) {
            return redirect()->back()->with('error', 'Data cetak belum lengkap.');
        }

        if (!in_array($metodeTtd, ['file', 'canvas'], true)) {
            $metodeTtd = 'file';
        }

        /* =====================
        * DATA KEGIATAN
        * ===================== */
        $kegiatanList = $this->kegiatanModel
            ->where('tanggal >=', $tglAwal)
            ->where('tanggal <=', $tglAkhir)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        /* =====================
        * PENANDATANGAN
        * ===================== */
        $penandatangan = null;
        $ttdImagePath = null;
        
        if ($ttdId) {
            $penandatangan = $this->pegawaiModel
                ->select([
                    'pegawai.nama',
                    'pegawai.nip',
                    'pegawai.berkas_tanda_tangan',
                    'jabatan.nama AS jabatan_penandatangan'
                ])
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $ttdId)
                ->first();
        }

        if ($metodeTtd === 'canvas') {
            if (
                $ttdCanvasFilled !== '1' ||
                empty($ttdCanvas) ||
                !is_string($ttdCanvas) ||
                !str_starts_with($ttdCanvas, 'data:image')
            ) {
                return redirect()->back()->with('error', 'Tanda tangan canvas wajib diisi.');
            }

            try {
                $canvasPath = $this->tandatanganCanvasService->save(
                    $ttdCanvas,
                    (int) (session('pegawai_id') ?? 0),
                    'kegiatan'
                );
                $ttdImagePath = FCPATH . 'uploads/' . $canvasPath;
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal menyimpan tanda tangan canvas.');
            }
        } elseif (!empty($penandatangan['berkas_tanda_tangan'])) {
            $path = FCPATH . 'uploads/tanda_tangan/' . $penandatangan['berkas_tanda_tangan'];
            if (is_file($path)) {
                $ttdImagePath = $path;
            }
        }

        /* =====================
        * TCPDF (PORTRAIT)
        * ===================== */
        $pdf = new PDFWithFooter('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('DOKU');
        $pdf->SetTitle('Katalog Agenda Kegiatan');
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        $data = [
            'kegiatanList' => $kegiatanList,
            'tanggalAwal'  => $tglAwal,
            'tanggalAkhir' => $tglAkhir,
            'tanggalCetak' => $tglCetak,
            'penandatangan'=> $penandatangan,
            'ttdImagePath' => $ttdImagePath,
            'kota'         => app_setting('nama_kota'),
        ];

        $html = view('Modules\AgendaKegiatan\Views\katalog_pdf', $data);
        $pdf->writeHTML($html, true, false, true, false, '');

        $pdf->Output('Katalog_Agenda_Kegiatan_' . date('Ymd_His') . '.pdf', 'I');
        exit;
    }

    public function cetakExcel()
    {
        $tglAwal  = $this->request->getVar('tanggal_awal');
        $tglAkhir = $this->request->getVar('tanggal_akhir');
        $ttdId    = $this->request->getVar('penandatangan_id');
        $metodeTtd = $this->request->getVar('metode_ttd') ?? 'file';
        $ttdCanvas = $this->request->getVar('tanda_tangan_canvas');
        $ttdCanvasFilled = (string) ($this->request->getVar('tanda_tangan_canvas_filled') ?? '0');

        if (!$tglAwal || !$tglAkhir) {
            return redirect()->back()->with('error', 'Data cetak belum lengkap.');
        }

        if (!in_array($metodeTtd, ['file', 'canvas'], true)) {
            $metodeTtd = 'file';
        }

        /* =========================
        * DATA KEGIATAN
        * ========================= */
        $kegiatanList = $this->kegiatanModel
            ->where('tanggal >=', $tglAwal)
            ->where('tanggal <=', $tglAkhir)
            ->orderBy('tanggal', 'ASC')
            ->findAll();

        /* =========================
        * PENANDATANGAN (OPSIONAL)
        * ========================= */
        $ttd = null;
        $ttdImagePath = null;

        if ($ttdId) {
            $ttd = $this->pegawaiModel
                ->select([
                    'pegawai.nama',
                    'pegawai.nip',
                    'pegawai.berkas_tanda_tangan',
                    'jabatan.nama AS jabatan'
                ])
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $ttdId)
                ->first();
        }

        if ($metodeTtd === 'canvas') {
            if (
                $ttdCanvasFilled !== '1' ||
                empty($ttdCanvas) ||
                !is_string($ttdCanvas) ||
                !str_starts_with($ttdCanvas, 'data:image')
            ) {
                return redirect()->back()->with('error', 'Tanda tangan canvas wajib diisi.');
            }

            try {
                $canvasPath = $this->tandatanganCanvasService->save(
                    $ttdCanvas,
                    (int) (session('pegawai_id') ?? 0),
                    'kegiatan'
                );
                $ttdImagePath = FCPATH . 'uploads/' . $canvasPath;
            } catch (\Throwable $e) {
                return redirect()->back()->with('error', 'Gagal menyimpan tanda tangan canvas.');
            }
        } elseif (!empty($ttd['berkas_tanda_tangan'])) {
            $path = FCPATH . 'uploads/tanda_tangan/' . $ttd['berkas_tanda_tangan'];
            if (is_file($path)) {
                $ttdImagePath = $path;
            }
        }

        /* ==========================
        * SPREADSHEET
        * ========================== */
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Agenda Kegiatan');

        /* ==========================
        * LOGO
        * ========================== */
        $logoPath = FCPATH . 'assets/images/logo.png';
        if (file_exists($logoPath)) {
            $drawing = new Drawing();
            $drawing->setPath($logoPath);
            $drawing->setHeight(70);
            $drawing->setCoordinates('A1');
            $drawing->setWorksheet($sheet);
        }

        /* ==========================
        * JUDUL
        * ========================== */
        $sheet->mergeCells('C1:F1');
        $sheet->setCellValue('C1', 'KATALOG CATATAN KEGIATAN');
        $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);

        $sheet->mergeCells('C2:F2');
        $sheet->setCellValue(
            'C2',
            'KOMISI PEMILIHAN UMUM ' . strtoupper(app_setting('kabkota'))
        );
        $sheet->getStyle('C2')->getFont()->setBold(true)->setSize(13);

        $sheet->mergeCells('C3:F3');
        $sheet->setCellValue(
            'C3',
            'PERIODE: ' .
            formatTanggalIndonesia($tglAwal) .
            ' s.d. ' .
            formatTanggalIndonesia($tglAkhir)
        );

        /* ==========================
        * HEADER TABEL
        * ========================== */
        $startRow = 5;
        $headers = ['No', 'Tanggal', 'Judul Kegiatan', 'Tags'];

        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col.$startRow, $h);
            $sheet->getStyle($col.$startRow)->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4F4F4F']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER
                ]
            ]);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        /* ==========================
        * DATA
        * ========================== */
        $row = $startRow + 1;
        $no  = 1;

        foreach ($kegiatanList as $k) {
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", formatTanggalIndonesia($k['tanggal']));
            $sheet->setCellValue("C{$row}", $k['judul']);
            $sheet->setCellValue("D{$row}", $k['tags'] ?: '-');

            $sheet->getStyle("A{$row}:D{$row}")->applyFromArray([
                'alignment' => [
                    'wrapText' => true,
                    'vertical' => Alignment::VERTICAL_TOP
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN
                    ]
                ]
            ]);

            $sheet->getRowDimension($row)->setRowHeight(-1);
            $row++;
        }

        /* ==========================
        * TANDA TANGAN (OPSIONAL)
        * ========================== */
        $row += 2;
        $sheet->mergeCells("C{$row}:D{$row}");
        $sheet->setCellValue(
            "C{$row}",
            app_setting('nama_kota') . ', ' . formatTanggalIndonesia(date('Y-m-d'))
        );

        if ($ttd || $ttdImagePath) {
            $row += 2;
            $sheet->mergeCells("C{$row}:D{$row}");
            $sheet->setCellValue("C{$row}", $ttd['jabatan'] ?? '');

            if (!empty($ttdImagePath) && is_file($ttdImagePath)) {
                $ttdDrawing = new Drawing();
                $ttdDrawing->setPath($ttdImagePath);
                $ttdDrawing->setHeight(48);
                $ttdDrawing->setCoordinates("C{$row}");
                $ttdDrawing->setWorksheet($sheet);
            }

            $row += 3;
            $sheet->mergeCells("C{$row}:D{$row}");
            $sheet->setCellValue("C{$row}", $ttd['nama'] ?? '');
            $sheet->getStyle("C{$row}")->getFont()->setBold(true);

            if (!empty($ttd['nip'])) {
                $row++;
                $sheet->mergeCells("C{$row}:D{$row}");
                $sheet->setCellValue("C{$row}", 'NIP. '.$ttd['nip']);
            }
        }

        /* ==========================
        * OUTPUT
        * ========================== */
        $filename = 'Katalog_Agenda_Kegiatan_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    
}
