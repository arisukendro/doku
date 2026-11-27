<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Core\Services\TandatanganCanvasService;
use Modules\Kepegawaian\Services\CutiService;
use Modules\Kepegawaian\Models\CutiApprovalModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\RiwayatSkModel;

use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;

use Exception;


class Cuti extends BaseController
{
    protected CutiService $cutiService;
    protected CutiApprovalModel $approvalModel;
    protected PengaturanAplikasiModel $pengaturanAplikasiModel;
    protected RiwayatSkModel $riwayatSkModel;
    protected PegawaiModel $pegawaiModel;
    protected TandatanganCanvasService $tandatanganCanvasService;

    public function __construct()
    {
        $this->cutiService = new CutiService();
        $this->approvalModel = new CutiApprovalModel();
        $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
        $this->riwayatSkModel = new RiwayatSkModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->tandatanganCanvasService = new TandatanganCanvasService();

    }

    /* =====================================================
     * INDEX CUTI SAYA (PEGAWAI)
     * ===================================================== */
    public function index()
    {
        $pegawaiId = session('pegawai_id');

        $status         = $this->request->getGet('status');
        $tanggalMulai   = $this->request->getGet('tanggal_mulai');
        $tanggalSelesai = $this->request->getGet('tanggal_selesai');

        $cutiModel    = new \Modules\Kepegawaian\Models\CutiModel();
        $pegawaiModel = new \Modules\Kepegawaian\Models\PegawaiModel();

        // ===============================
        // DATA PEGAWAI (SOURCE OF TRUTH)
        // ===============================
        $pegawai = $pegawaiModel
            ->select('id, jabatan_id, unit_id, nama_jabatan_fungsional, no_hp, jenis_kepegawaian')
            ->find($pegawaiId);


        if (!$pegawai) {
            throw new \Exception('Pegawai tidak ditemukan');
        }

        // ===============================
        // HITUNG MASA KERJA (DARI SK TERBARU, MASA KERJA != 0)
        // ===============================
        $masaKerja = $this->cutiService->getMasaKerjaPegawai((int) $pegawaiId);

        // ===============================
        // LOGIC BOLEH AJUKAN CUTI
        // ===============================
        $bolehAjukan = true;
        $alasanTidakBoleh = null;

        if (!in_array(($pegawai['jenis_kepegawaian'] ?? ''), ['PNS', 'PPPK'], true)) {
            $bolehAjukan = false;
            $alasanTidakBoleh = 'Pengajuan cuti hanya untuk pegawai berstatus PNS atau PPPK.';
        } elseif ($this->cutiService->isSekretarisPegawai($pegawai)) {
            $bolehAjukan = false;
            $alasanTidakBoleh = 'Pengajuan cuti Sekretaris dilakukan melalui sistem Provinsi.';
        } elseif (empty($pegawai['jabatan_id']) || empty($pegawai['unit_id'])) {
            $bolehAjukan = false;
            $alasanTidakBoleh = 'Jabatan atau unit kerja belum lengkap. Silakan lengkapi profil.';
        } elseif (!(new \Modules\Kepegawaian\Models\PengaturanCutiModel())->getPejabatBerwenang()) {
            $bolehAjukan = false;
            $alasanTidakBoleh = 'Pejabat berwenang cuti belum ditetapkan oleh admin.';
        } elseif (!(new \Modules\Kepegawaian\Models\PengaturanStrukturModel())->getAtasanPegawai((int) $pegawaiId)) {
            $bolehAjukan = false;
            $alasanTidakBoleh = 'Struktur atasan langsung belum ditetapkan.';
        }

        // ===============================
        // DATA CUTI
        // ===============================
        $cutiModel->where('pegawai_id', $pegawaiId);

        if (!empty($status)) {
            $cutiModel->where('status', $status);
        }

        if (!empty($tanggalMulai)) {
            $cutiModel->where('tanggal_mulai >=', $tanggalMulai);
        }

        if (!empty($tanggalSelesai)) {
            $cutiModel->where('tanggal_selesai <=', $tanggalSelesai);
        }

        $cuti = $cutiModel
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        // ===============================
        // VIEW
        // ===============================
        return view('Modules\Kepegawaian\Views\cuti\index', [
            'cuti'              => $cuti,
            'pager'             => $cutiModel->pager,
            'sisaCuti'          => $this->cutiService->getSisaCutiPegawai($pegawaiId),
            'bolehAjukan'       => $bolehAjukan,
            'alasanTidakBoleh'  => $alasanTidakBoleh,
            'masaKerja'         => $masaKerja, 
            'noHpPegawai'       => $pegawai['no_hp'] ?? null,
            'pegawai'           => $pegawai,
        ]);
    }


    public function detail($id)
    {
        $pegawaiId = session('pegawai_id');

        $cutiModel     = new \Modules\Kepegawaian\Models\CutiModel();
        $approvalModel = new \Modules\Kepegawaian\Models\CutiApprovalModel();
        $pegawaiModel  = new \Modules\Kepegawaian\Models\PegawaiModel();
        $jenisModel    = new \Modules\Kepegawaian\Models\CutiJenisModel();

        $cuti = $cutiModel->find($id);
        if (!$cuti) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data cuti tidak ditemukan');
        }

        if (!$this->canAccessCuti($cuti, (int) $pegawaiId, (string) session('level'))) {
            throw new \CodeIgniter\Exceptions\PageForbiddenException(
                'Anda tidak berhak mengakses data cuti ini'
            );
        }

        $pegawai = $pegawaiModel->find($cuti['pegawai_id']);
        $jenis   = $jenisModel->find($cuti['jenis_cuti_id']);

        $jabatanApproverExpr = db_connect()->fieldExists('jabatan_approver_label', 'cuti_approval')
            ? 'COALESCE(cuti_approval.jabatan_approver_label, jabatan.nama) AS jabatan_approver'
            : 'jabatan.nama AS jabatan_approver';

        $approval = $approvalModel
            ->select([
                'cuti_approval.*',
                'pegawai.nama AS nama_approver',
                $jabatanApproverExpr,
            ])
            ->join('pegawai', 'pegawai.id = cuti_approval.approver_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('cuti_approval.cuti_id', $id)
            ->orderBy('cuti_approval.level', 'ASC')
            ->findAll();


        return view('Modules\Kepegawaian\Views\cuti\detail', [
            'cuti'     => $cuti,
            'pegawai'  => $pegawai,
            'jenis'    => $jenis,
            'approval' => $approval,
        ]);
    }


    /* =====================================================
     * FORM AJUKAN CUTI 
     * ===================================================== */
    public function form()
    {
        $pegawaiId = session('pegawai_id');

        $pegawai = (new \Modules\Kepegawaian\Models\PegawaiModel())
            ->find($pegawaiId);

        if (!$pegawai) {
            throw new \Exception('Pegawai tidak ditemukan');
        }

        if (!in_array(($pegawai['jenis_kepegawaian'] ?? ''), ['PNS', 'PPPK'], true)) {
            return redirect()->to('/cuti')->with('error', 'Pengajuan cuti hanya untuk pegawai berstatus PNS atau PPPK.');
        }

        if ($this->cutiService->isSekretarisPegawai($pegawai)) {
            return redirect()->to('/cuti')->with('error', 'Pengajuan cuti Sekretaris dilakukan melalui sistem Provinsi.');
        }

        if (!(new \Modules\Kepegawaian\Models\PengaturanCutiModel())->getPejabatBerwenang()) {
            return redirect()->to('/cuti')->with('error', 'Pejabat berwenang cuti belum ditetapkan.');
        }

        if (!(new \Modules\Kepegawaian\Models\PengaturanStrukturModel())->getAtasanPegawai((int) $pegawaiId)) {
            return redirect()->to('/cuti')->with('error', 'Struktur atasan langsung belum ditetapkan.');
        }

        $sisaCuti = $this->cutiService->getSisaCutiPegawai((int) $pegawaiId);
        $sisaTahunan = array_sum(array_column($sisaCuti, 'sisa'));

        return view('Modules\Kepegawaian\Views\cuti\form_ajukan', [
            'pegawai'     => $pegawai,
            'jenisCuti'   => $this->cutiService->getJenisCutiAllowedForPegawai($pegawai),
            'masaKerja'   => $this->cutiService->getMasaKerjaPegawai($pegawaiId),
            'noHpPegawai' => $pegawai['no_hp'] ?? '',
            'sisaTahunan' => (int) $sisaTahunan,
        ]);
    }


    public function uploadLampiran(int $cutiId)
    {
        try {
            $pegawaiId = session('pegawai_id');
            $file = $this->request->getFile('berkas');

            if (!$file || !$file->isValid()) {
                throw new \Exception('Berkas tidak valid');
            }

            if ($file->getClientExtension() !== 'pdf') {
                throw new \Exception('Berkas harus berupa PDF');
            }

            if ($file->getSize() > 5 * 1024 * 1024) {
                throw new \Exception('Ukuran berkas maksimal 5 MB');
            }

            $this->cutiService->uploadLampiran(
                $cutiId,
                $pegawaiId,
                $file
            );

            return redirect()->back()
                ->with('success', 'Berkas lampiran berhasil diunggah');

        } catch (\Throwable $e) {

            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function store()
    {
        try {
            $pegawaiId = session('pegawai_id');

            if (!$pegawaiId) {
                throw new Exception('Sesi pegawai tidak valid');
            }

            /* ===============================
            * UPLOAD BERKAS LAMPIRAN (PDF)
            * =============================== */
            $berkasLampiran = null;
            $file = $this->request->getFile('berkas');

            if ($file && $file->isValid() && !$file->hasMoved()) {

                if ($file->getMimeType() !== 'application/pdf') {
                    throw new Exception('Berkas lampiran harus berupa PDF');
                }

                if ($file->getSizeByUnit('mb') > 5) {
                    throw new Exception('Ukuran berkas maksimal 5 MB');
                }

                $tahun  = date('Y');
                $folder = FCPATH . "uploads/cuti/lampiran/{$tahun}";

                if (!is_dir($folder)) {
                    mkdir($folder, 0775, true);
                }

                $namaFile = $file->getRandomName();
                $file->move($folder, $namaFile);

                $berkasLampiran = "cuti/lampiran/{$tahun}/{$namaFile}";
            }
            
        // ===============================
        // TANDA TANGAN PEGAWAI
        // ===============================
        $metodeTTD = $this->request->getPost('metode_ttd');
        $ttdPegawaiPath = null;

        $tahun = date('Y');
        $targetDir = FCPATH . "uploads/cuti/ttd/{$tahun}";

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        if ($metodeTTD === 'canvas') {

            $canvas = $this->request->getPost('ttd_canvas');
            $canvasFilled = $this->request->getPost('ttd_canvas_filled');

            if (empty($canvas) || $canvasFilled !== '1') {
                throw new Exception('Tanda tangan pegawai wajib diisi');
            }

            $ttdPegawaiPath = $this->tandatanganCanvasService->save(
                $canvas,
                $pegawaiId,
                'cuti'
            );

        } else {

            // ===============================
            // SNAPSHOT DARI TTD PEGAWAI (FILE)
            // ===============================
            $pegawai = $this->pegawaiModel->find($pegawaiId);

            if (!$pegawai || empty($pegawai['berkas_tanda_tangan'])) {
                throw new Exception('Tanda tangan pegawai belum tersedia');
            }

            // PATH FILE SUMBER (MASTER)
            $sourcePath = FCPATH . 'uploads/tanda_tangan/' . $pegawai['berkas_tanda_tangan'];

            if (!is_file($sourcePath)) {
                throw new Exception('File tanda tangan pegawai tidak ditemukan');
            }

            // NAMA FILE BARU (SNAPSHOT)
            $ext = pathinfo($sourcePath, PATHINFO_EXTENSION);
            $filename = 'ttd_pegawai_' . $pegawaiId . '_' . time() . '.' . $ext;

            $destinationPath = $targetDir . '/' . $filename;

            // COPY FILE
            if (!copy($sourcePath, $destinationPath)) {
                throw new Exception('Gagal menyalin tanda tangan pegawai');
            }

            // SIMPAN RELATIVE PATH KE DB
            $ttdPegawaiPath = "cuti/ttd/{$tahun}/{$filename}";
        }



            /* ===============================
            * DATA CUTI
            * =============================== */
            $data = [
                'jenis_cuti_id'               => $this->request->getPost('jenis_cuti_id'),
                'tanggal_mulai'               => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai'             => $this->request->getPost('tanggal_selesai'),
                'alasan_cuti'                 => $this->request->getPost('alasan_cuti'),
                'masa_kerja'                  => $this->request->getPost('masa_kerja'),
                'alamat_selama_cuti'          => $this->request->getPost('alamat_selama_cuti'),
                'no_hp'                       => $this->request->getPost('no_hp'),
                'berkas_lampiran'             => $berkasLampiran,

                // 🔥 SNAPSHOT TTD
                'metode_tanda_tangan_pegawai' => $metodeTTD,
                'tanda_tangan_pegawai'        => $ttdPegawaiPath,
            ];

            $this->cutiService->ajukanCuti($pegawaiId, $data);

            return redirect()->to('/cuti')
                ->with('success', 'Pengajuan cuti berhasil dikirim');

        } catch (Exception $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }


    public function formEdit($cutiId)
    {
        $pegawaiId = session('pegawai_id');

        $cutiModel    = new \Modules\Kepegawaian\Models\CutiModel();
        $jenisModel   = new \Modules\Kepegawaian\Models\CutiJenisModel();
        $pegawaiModel = new \Modules\Kepegawaian\Models\PegawaiModel();

        $cuti = $cutiModel->find($cutiId);

        if (!$cuti) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data cuti tidak ditemukan');
        }

        if (
            (int)$cuti['pegawai_id'] !== (int)$pegawaiId ||
            $cuti['status'] !== 'perubahan'
        ) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cuti tidak dapat diedit');
        }

        $pegawai = $pegawaiModel->find($pegawaiId);

        return view('Modules\Kepegawaian\Views\cuti\form_edit', [
            'cuti'      => $cuti,
            'jenisCuti' => $pegawai ? $this->cutiService->getJenisCutiAllowedForPegawai($pegawai) : $jenisModel->findAll(),
            'pegawai'   => $pegawai, // 🔥 WAJIB
        ]);
    }


    public function update($cutiId)
    {
        helper(['tandatangan']);

        try {
            $pegawaiId = session('pegawai_id');

            if (!$pegawaiId) {
                throw new \Exception('Sesi pegawai tidak valid');
            }

            /* ===============================
            * UPLOAD BERKAS LAMPIRAN (PDF)
            * =============================== */
            $berkasLampiran = null;
            $file = $this->request->getFile('berkas');

            if ($file && $file->isValid() && !$file->hasMoved()) {

                if ($file->getMimeType() !== 'application/pdf') {
                    throw new \Exception('Berkas lampiran harus berupa PDF');
                }

                if ($file->getSizeByUnit('mb') > 5) {
                    throw new \Exception('Ukuran berkas maksimal 5 MB');
                }

                $tahun  = date('Y');
                $folder = FCPATH . "uploads/cuti/lampiran/{$tahun}";

                if (!is_dir($folder)) {
                    mkdir($folder, 0775, true);
                }

                $namaFile = $file->getRandomName();
                $file->move($folder, $namaFile);

                $berkasLampiran = "cuti/lampiran/{$tahun}/{$namaFile}";
            }

            /* ===============================
            * TANDA TANGAN PEGAWAI (SAMA DENGAN STORE)
            * =============================== */
            $metodeTTD = $this->request->getPost('metode_ttd');
            $ttdPath   = null;

            $tahun = date('Y');
            $targetDir = FCPATH . "uploads/cuti/ttd/{$tahun}";

            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0775, true);
            }

            if ($metodeTTD === 'canvas') {

                $canvas = $this->request->getPost('ttd_canvas');
                $canvasFilled = $this->request->getPost('ttd_canvas_filled');

                if (empty($canvas) || $canvasFilled !== '1') {
                    throw new \Exception('Tanda tangan pegawai wajib diisi');
                }

                $ttdPath = $this->tandatanganCanvasService->save(
                    $canvas,
                    $pegawaiId,
                    'cuti'
                );

            } elseif ($metodeTTD === 'file') {

                $pegawai = $this->pegawaiModel->find($pegawaiId);

                if (!$pegawai || empty($pegawai['berkas_tanda_tangan'])) {
                    throw new \Exception('Tanda tangan pegawai belum tersedia');
                }

                $sourcePath = FCPATH . 'uploads/tanda_tangan/' . $pegawai['berkas_tanda_tangan'];

                if (!is_file($sourcePath)) {
                    throw new \Exception('File tanda tangan pegawai tidak ditemukan');
                }

                $ext = pathinfo($sourcePath, PATHINFO_EXTENSION);
                $filename = 'ttd_pegawai_' . $pegawaiId . '_' . time() . '.' . $ext;

                $destinationPath = $targetDir . '/' . $filename;

                if (!copy($sourcePath, $destinationPath)) {
                    throw new \Exception('Gagal menyalin tanda tangan pegawai');
                }

                $ttdPath = "cuti/ttd/{$tahun}/{$filename}";

            } else {
                throw new \Exception('Metode tanda tangan tidak valid');
            }

            /* ===============================
            * DATA CUTI (UNTUK SERVICE)
            * =============================== */
            $data = [
                'jenis_cuti_id'               => $this->request->getPost('jenis_cuti_id'),
                'tanggal_mulai'               => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai'             => $this->request->getPost('tanggal_selesai'),
                'alasan_cuti'                 => $this->request->getPost('alasan_cuti'),
                'masa_kerja'                  => $this->request->getPost('masa_kerja'),
                'alamat_selama_cuti'          => $this->request->getPost('alamat_selama_cuti'),
                'no_hp'                       => $this->request->getPost('no_hp'),
                'berkas_lampiran'             => $berkasLampiran,

                // 🔥 SNAPSHOT TTD BARU
                'metode_tanda_tangan_pegawai' => $metodeTTD,
                'tanda_tangan_pegawai'        => $ttdPath,
            ];

            /* ===============================
            * SERAHKAN KE SERVICE
            * =============================== */
            $this->cutiService->perbaikiCuti(
                $cutiId,
                $pegawaiId,
                $data
            );

            return redirect()->to('/cuti')
                ->with('success', 'Pengajuan cuti diperbaiki dan diajukan ulang');

        } catch (\Throwable $e) {

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }



    /* =====================================================
     * HALAMAN PERSETUJUAN CUTI (APPROVER)
     * ===================================================== */
    public function persetujuan()
    {
        $pegawaiId = session('pegawai_id');
        $mode = $this->request->getGet('mode') ?? 'menunggu'; // default

        $approvalModel = new \Modules\Kepegawaian\Models\CutiApprovalModel();

        $builder = $approvalModel
            ->select([
                'cuti_approval.*',
                'riwayat_cuti.tanggal_mulai',
                'riwayat_cuti.tanggal_selesai',
                'riwayat_cuti.lama_cuti',
                'riwayat_cuti.status AS status_cuti',
                'pegawai.nama AS nama_pegawai',
            ])
            ->join('riwayat_cuti', 'riwayat_cuti.id = cuti_approval.cuti_id')
            ->join('pegawai', 'pegawai.id = riwayat_cuti.pegawai_id')
            ->where('cuti_approval.approver_id', $pegawaiId);

        if ($mode === 'menunggu') {
            $builder->where('cuti_approval.status', 'menunggu');
        } else {
            // arsip
            $builder->whereIn('cuti_approval.status', [
                'disetujui',
                'tidak_disetujui',
                'ditangguhkan',
                'perubahan'
            ]);
        }

        $approvals = $builder
            ->orderBy('cuti_approval.created_at', 'DESC')
            ->paginate(10);

        return view('Modules\Kepegawaian\Views\cuti\persetujuan\index', [
            'approvals' => $approvals,
            'pager'     => $approvalModel->pager,
            'mode'      => $mode,
        ]);
    }


    /* =====================================================
    * PROSES PERSETUJUAN
    * ===================================================== */
    public function prosesPersetujuanOLD(int $approvalId)
    {
        helper(['tandatangan']); // 🔥 pastikan helper termuat

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $approverId = (int) session('pegawai_id');

            if (!$approverId) {
                throw new Exception('Sesi pegawai tidak valid');
            }

            $approval = $this->approvalModel->find($approvalId);

            if (!$approval) {
                throw new Exception('Data persetujuan tidak ditemukan');
            }

            if ((int) $approval['approver_id'] !== $approverId) {
                throw new Exception('Anda tidak berhak memproses persetujuan ini');
            }

            $status     = $this->request->getPost('status');
            $keterangan = trim((string) $this->request->getPost('keterangan'));
            $ttdCanvas  = $this->request->getPost('tanda_tangan_canvas');

            /* ===============================
            * VALIDASI STATUS
            * =============================== */
            $statusValid = [
                'disetujui',
                'perubahan',
                'ditangguhkan',
                'tidak_disetujui',
            ];

            if (!in_array($status, $statusValid, true)) {
                throw new Exception('Status persetujuan tidak valid');
            }

            /* ===============================
            * VALIDASI TTD (WAJIB SEMUA STATUS)
            * =============================== */
            
            if (
                empty($ttdCanvas) ||
                !is_string($ttdCanvas) ||
                !str_starts_with($ttdCanvas, 'data:image')
            ) {
                throw new Exception('Tanda tangan wajib diisi');
            }

            /* ===============================
            * VALIDASI KETERANGAN
            * =============================== */
            if ($status !== 'disetujui' && $keterangan === '') {
                throw new Exception('Keterangan wajib diisi');
            }

            /* =====================================================
            * SERAHKAN KE SERVICE (NO FILE LOGIC HERE)
            * ===================================================== */
            $this->cutiService->prosesPersetujuan(
                $approvalId,
                $approverId,
                $status,
                $keterangan,
                $ttdCanvas
            );

            if ($db->transStatus() === false) {
                throw new Exception('Gagal memproses persetujuan');
            }

            $db->transCommit();

            return redirect()
                ->to(site_url('cuti/persetujuan'))
                ->with('success', 'Persetujuan cuti berhasil diproses');

        } catch (\Throwable $e) {

            $db->transRollback();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function prosesPersetujuan(int $approvalId)
    {
        helper(['tandatangan']);

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $approverId = (int) session('pegawai_id');
            if (!$approverId) {
                throw new Exception('Sesi pegawai tidak valid');
            }

            $approval = $this->approvalModel->find($approvalId);
            if (!$approval || (int)$approval['approver_id'] !== $approverId) {
                throw new Exception('Anda tidak berhak memproses persetujuan ini');
            }

            $status     = $this->request->getPost('status');
            $keterangan = trim((string)$this->request->getPost('keterangan'));
            $metodeTTD  = $this->request->getPost('metode_ttd');
            $ttdCanvas  = $this->request->getPost('tanda_tangan_canvas');
            $ttdCanvasFilled = (string) $this->request->getPost('tanda_tangan_canvas_filled');

            $this->cutiService->prosesPersetujuan(
                $approvalId,
                $approverId,
                $status,
                $keterangan,
                $metodeTTD,
                $ttdCanvas,
                $ttdCanvasFilled
            );

            $db->transCommit();

            return redirect()
                ->to(site_url('cuti/persetujuan'))
                ->with('success', 'Persetujuan cuti berhasil diproses');

        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function persetujuanDetail(int $approvalId)
    {
        $pegawaiLoginId = session('pegawai_id');

        $approvalModel = new \Modules\Kepegawaian\Models\CutiApprovalModel();
        $pegawaiModel  = new \Modules\Kepegawaian\Models\PegawaiModel();

        /* =========================================
        * AMBIL DATA PERSETUJUAN + CUTI + PEGAWAI PEMOHON
        * ========================================= */
        $data = $approvalModel
            ->select([
                'cuti_approval.id',
                'cuti_approval.level',
                'cuti_approval.status AS status_approval',
                'cuti_approval.approver_id',
                'cuti_approval.tanda_tangan_canvas',

                'riwayat_cuti.id AS cuti_id',
                'riwayat_cuti.tanggal_mulai',
                'riwayat_cuti.tanggal_selesai',
                'riwayat_cuti.lama_cuti',
                'riwayat_cuti.alasan_cuti',
                'riwayat_cuti.masa_kerja',
                'riwayat_cuti.no_hp',
                'riwayat_cuti.alamat_selama_cuti',
                'riwayat_cuti.berkas_lampiran',
                'riwayat_cuti.status',

                'pegawai.id AS pegawai_id',
                'pegawai.nama AS nama_pegawai',
                'pegawai.nip',

                'jabatan.nama AS nama_jabatan',
                'unit_kerja.nama AS nama_unit_kerja',

                'cuti_jenis.nama AS nama_jenis_cuti'
            ])
            ->join('riwayat_cuti', 'riwayat_cuti.id = cuti_approval.cuti_id')
            ->join('pegawai', 'pegawai.id = riwayat_cuti.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join('cuti_jenis', 'cuti_jenis.id = riwayat_cuti.jenis_cuti_id')
            ->where('cuti_approval.id', $approvalId)
            ->first();

        if (!$data) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException(
                'Data persetujuan tidak ditemukan'
            );
        }

        /* =========================================
        * VALIDASI AKSES APPROVER
        * ========================================= */
        if ((int) $data['approver_id'] !== (int) $pegawaiLoginId) {
            throw new \CodeIgniter\Exceptions\PageForbiddenException(
                'Anda tidak berhak mengakses persetujuan ini'
            );
        }

        /* =========================================
        * AMBIL DATA PEGAWAI APPROVER (🔥 INI YANG KURANG)
        * ========================================= */
        $approver = $pegawaiModel->find($data['approver_id']);

        if (!$approver) {
            throw new \Exception('Data pejabat penyetuju tidak ditemukan');
        }

        /* =========================================
        * NORMALISASI PATH TTD CANVAS (UNTUK VIEW)
        * ========================================= */
        if (!empty($data['tanda_tangan_canvas'])) {
            $data['tanda_tangan_canvas_url'] =
                base_url('uploads/' . $data['tanda_tangan_canvas']);
        } else {
            $data['tanda_tangan_canvas_url'] = null;
        }

        /* =========================================
        * AMBIL SISA CUTI
        * ========================================= */
        $sisaCuti = (new \Modules\Kepegawaian\Services\CutiService())
            ->getSisaCutiPegawai($data['pegawai_id']);

        /* =========================================
        * KIRIM KE VIEW (🔥 APPROVER WAJIB DIKIRIM)
        * ========================================= */
        return view('Modules\Kepegawaian\Views\cuti\persetujuan\detail', [
            'data'     => $data,
            'approver' => $approver, // 🔥 KUNCI UTAMA
            'sisaCuti' => $sisaCuti,
        ]);
    }



    /* =====================================================
     * PEMBATALAN CUTI
     * ===================================================== */
    public function batal($cutiId)
    {
        try {
            $this->cutiService->batalkanCuti(
                (int) $cutiId,
                session('pegawai_id'),
                $this->request->getPost('alasan')
            );

            return redirect()->to('/cuti')
                ->with('success', 'Cuti berhasil dibatalkan');

        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }


    public function cetakCuti(int $id)
    {
        helper(['tanggal', 'Modules\Core\Helpers\text']);

        $cutiModel     = new \Modules\Kepegawaian\Models\CutiModel();
        $approvalModel = new \Modules\Kepegawaian\Models\CutiApprovalModel();
        $pegawaiModel  = new \Modules\Kepegawaian\Models\PegawaiModel();
        $jenisModel    = new \Modules\Kepegawaian\Models\CutiJenisModel();
        $jabatanModel  = new \Modules\Kepegawaian\Models\JabatanModel();
        $unitModel     = new \Modules\Kepegawaian\Models\UnitKerjaModel();
        $pengaturanApp = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->find(1);

        /* =====================================================
        * AMBIL DATA CUTI
        * ===================================================== */
        $cuti = $cutiModel->find($id);
        if (!$cuti) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data cuti tidak ditemukan');
        }

        if (
            !$this->canAccessCuti(
                $cuti,
                (int) session('pegawai_id'),
                (string) session('level')
            )
        ) {
            throw new \CodeIgniter\Exceptions\PageForbiddenException(
                'Anda tidak berhak mencetak data cuti ini'
            );
        }

        // WAJIB SUDAH FINAL
        if ($cuti['status'] !== 'disetujui') {
            return redirect()->back()
                ->with('error', 'Cuti belum disetujui pejabat berwenang dan belum dapat dicetak');
        }

        /* =====================================================
        * DATA PEGAWAI
        * ===================================================== */
        $pegawai = $pegawaiModel->find($cuti['pegawai_id']);
        $jabatan = $jabatanModel->find($pegawai['jabatan_id'] ?? null);
        $unit    = $unitModel->find($pegawai['unit_id'] ?? null);
        $jenis   = $jenisModel->find($cuti['jenis_cuti_id']);

        /* =====================================================
        * AMBIL APPROVAL + TTD CANVAS
        * ===================================================== */
        $jabatanPrintExpr = db_connect()->fieldExists('jabatan_approver_label', 'cuti_approval')
            ? 'COALESCE(cuti_approval.jabatan_approver_label, jabatan.nama) AS jabatan'
            : 'jabatan.nama AS jabatan';

        $approvalRows = $approvalModel
            ->select([
                'cuti_approval.level',
                'cuti_approval.tanda_tangan_canvas',
                'pegawai.nama',
                'pegawai.nip',
                $jabatanPrintExpr
            ])
            ->join('pegawai', 'pegawai.id = cuti_approval.approver_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('cuti_approval.cuti_id', $id)
            ->where('cuti_approval.status', 'disetujui')
            ->orderBy('cuti_approval.level', 'ASC')
            ->findAll();

        $atasan  = null;
        $pejabat = null;

        foreach ($approvalRows as $row) {
            if ((int)$row['level'] === 1) {
                $atasan = $row;
            }
            if ((int)$row['level'] === 2) {
                $pejabat = $row;
            }
        }

        /* =====================================================
        * DATA UNTUK VIEW PDF
        * ===================================================== */
        $data = [
            'cuti' => [
                'tanggal_mulai'      => $cuti['tanggal_mulai'],
                'tanggal_selesai'    => $cuti['tanggal_selesai'],
                'lama_cuti'          => $cuti['lama_cuti'],
                'alasan_cuti'        => $cuti['alasan_cuti'],
                'alamat_selama_cuti' => $cuti['alamat_selama_cuti'],
                'jenis_cuti'         => $jenis['nama'] ?? '-',
                'sisa_cuti_n'        => $cuti['sisa_cuti_n'],
                'sisa_cuti_n1'       => $cuti['sisa_cuti_n1'],
                'sisa_cuti_n2'       => $cuti['sisa_cuti_n2'],
                'created_at'         => $cuti['created_at'],
                'masa_kerja'         => $cuti['masa_kerja'],
                'tanda_tangan_pegawai' => $cuti['tanda_tangan_pegawai'],
            ],

            'pegawai' => [
                'nama'   => $pegawai['nama'],
                'nip'    => $pegawai['nip'],
                'jabatan'=> $jabatan['nama'] ?? '-',
                'unit'   => $unit['nama'] ?? '-',
                'no_hp'  => $cuti['no_hp'],
            ],

            'atasan' => [
                'nama'   => $atasan['nama'] ?? '-',
                'nip'    => $atasan['nip'] ?? '-',
                'jabatan'=> $atasan['jabatan'] ?? '-',
                'tanda_tangan' => $atasan['tanda_tangan_canvas'] ?? null,
            ],

            'pejabat' => [
                'nama'   => $pejabat['nama'] ?? '-',
                'nip'    => $pejabat['nip'] ?? '-',
                'jabatan'=> $pejabat['jabatan'] ?? '-',
                'tanda_tangan' => $pejabat['tanda_tangan_canvas'] ?? null,
            ],

            'pengaturanApp' => $pengaturanApp,
            'lama_cuti_hari_kerja' => $cuti['lama_cuti'],
        ];

        /* =====================================================
        * RENDER PDF
        * ===================================================== */
        require_once APPPATH . 'Libraries/PDFSpd.php';

        $pdf = new \PDFSpd('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(15, 10, 10);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetFont('dejavusans', '', 10);

        ob_start();
        extract($data);
        include(ROOTPATH . 'modules/Kepegawaian/Views/cuti/cetak_form.php');
        $html = ob_get_clean();

        $pdf->AddPage();
        $pdf->writeHTML($html, true, false, true, true, '');

        $filename = 'Form Cuti - ' . slugify($pegawai['nama']) . '.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }

    protected function canAccessCuti(array $cuti, int $pegawaiId, string $level): bool
    {
        if ($pegawaiId <= 0) {
            return false;
        }

        if (in_array($level, ['admin', 'operator', 'super'], true)) {
            return true;
        }

        if ((int) ($cuti['pegawai_id'] ?? 0) === $pegawaiId) {
            return true;
        }

        return $this->approvalModel
            ->where('cuti_id', (int) ($cuti['id'] ?? 0))
            ->where('approver_id', $pegawaiId)
            ->countAllResults() > 0;
    }


}
