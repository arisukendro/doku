<?php

namespace Modules\Kepegawaian\Controllers;

use Modules\Core\Controllers\BaseController;

use Modules\Kepegawaian\Models\PeriodePenggajianModel;
use Modules\Kepegawaian\Models\RekapKehadiranBulananModel;
use Modules\Kepegawaian\Models\RekapTukinBulananModel;
use Modules\Kepegawaian\Models\RekapUangMakanBulananModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\JabatanModel;

use Modules\Kepegawaian\Services\RekapKehadiranService;
use Modules\Kepegawaian\Services\KepatuhanLaporanService;
use Modules\Kepegawaian\Services\RekapTukinService;
use Modules\Kepegawaian\Services\RekapUangMakanService;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

use Modules\Core\Libraries\PDFWithFooter;


/**
 * Controller Periode Penggajian
 *
 * Tanggung jawab:
 * - CRUD periode
 * - Generate rekap kehadiran
 * - Generate rekap TUKIN
 * - Generate rekap uang makan
 * - Finalisasi / kunci periode
 *
 * ❗ Tidak ada business logic perhitungan di sini
 * ❗ Mengikuti pola BaseController (seperti AdminPegawai)
 */
class PeriodePenggajian extends BaseController
{
    private function guardPayrollWriteAccess()
    {
        if (!in_array(session('level'), ['admin', 'super'], true)) {
            return redirect()->to(site_url('admin/periode-penggajian'))
                ->with('error', 'Akses ditolak. Hanya admin/super yang dapat melakukan aksi ini.');
        }

        return null;
    }

    /**
     * 📋 List periode
     */
    public function index()
    {
        $model = new PeriodePenggajianModel();
        $jabatanModel = new JabatanModel();

        $q      = trim($this->request->getGet('q'));
        $status = $this->request->getGet('status');

        $builder = $model;

        if ($q) {
            $builder->like('periode_label', $q);
        }

        if ($status) {
            $builder->where('status', $status);
        }

        $periode = $builder
            ->orderBy('tanggal_mulai', 'DESC')
            ->paginate(10, 'periode_penggajian');

        // ✅ AMBIL DAFTAR JABATAN (UNTUK GENERATE)
        $jabatanList = $jabatanModel
            ->select('id, nama')
            ->orderBy('urutan', 'ASC')
            ->findAll();

        return view('Modules\Kepegawaian\Views\periode\index', [
            'periode'     => $periode,
            'pager'       => $model->pager,
            'request'     => $this->request,
            'jabatanList' => $jabatanList, 
        ]);
    }



    /**
     * ✏️ Form tambah / edit periode
     */
    public function form($id = null)
    {
        $model = new PeriodePenggajianModel();

        return view('Modules\Kepegawaian\Views\periode\form', [
            'periode' => $id ? $model->find($id) : null
        ]);
    }

    /*/**
    * 💾 Simpan periode penggajian (HYBRID FIXED)
    */
    public function save()
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $model = new PeriodePenggajianModel();

        $id = $this->request->getPost('id');

        // ======================
        // MODE EDIT
        // ======================
        if ($id) {
            $periodeLama = $model->find($id);

            //cek apakah sudah ada range tanggal periode yang sama                
            $exists = $model
                ->where('tanggal_mulai', $this->request->getPost('tanggal_mulai'))
                ->where('tanggal_selesai', $this->request->getPost('tanggal_selesai'))
                ->where('id !=', $id)
                ->first();

            if ($exists) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Periode dengan rentang tanggal tersebut sudah ada');
            }


            if (!$periodeLama) {
                return redirect()->back()
                    ->with('error', 'Periode penggajian tidak ditemukan');
            }

            // 🔒 SUDAH DIKUNCI
            if ($periodeLama['status'] === 'dikunci') {
                return redirect()->back()
                    ->with('error', 'Periode sudah dikunci dan tidak dapat diubah');
            }

            // ======================
            // AMBIL DATA DARI FORM
            // ======================
            $isRekapTukinPost      = $this->request->getPost('is_rekap_tukin');
            $isRekapUangMakanPost  = $this->request->getPost('is_rekap_uang_makan');

            // ======================
            // FIX CHECKBOX DISABLED
            // ======================
            $isRekapTukin = ($isRekapTukinPost !== null)
                ? 1
                : (int) $periodeLama['is_rekap_tukin'];

            $isRekapUangMakan = ($isRekapUangMakanPost !== null)
                ? 1
                : (int) $periodeLama['is_rekap_uang_makan'];

            // ======================
            // VALIDASI HYBRID (AKTIF)
            // ======================
            if ($periodeLama['status'] === 'aktif') {

                // ❌ Tidak boleh mematikan rekap TUKIN
                if (
                    $periodeLama['is_rekap_tukin'] == 1 &&
                    $isRekapTukin == 0
                ) {
                    return redirect()->back()
                        ->with('error', 'Rekap Tunjangan Kinerja (TUKIN) tidak boleh dinonaktifkan setelah periode aktif');
                }

                // ❌ Tidak boleh mematikan rekap uang makan
                if (
                    $periodeLama['is_rekap_uang_makan'] == 1 &&
                    $isRekapUangMakan == 0
                ) {
                    return redirect()->back()
                        ->with('error', 'Rekap Uang Makan tidak boleh dinonaktifkan setelah periode aktif');
                }
            }

            // ======================
            // DATA UPDATE
            // ======================
            $dataUpdate = [
                'periode_label'       => $this->request->getPost('periode_label'),
                'tanggal_mulai'       => $this->request->getPost('tanggal_mulai'),
                'tanggal_selesai'     => $this->request->getPost('tanggal_selesai'),
                'keterangan'          => $this->request->getPost('keterangan'),
                'is_rekap_tukin'      => $isRekapTukin,
                'is_rekap_uang_makan' => $isRekapUangMakan,
            ];

            $model->update($id, $dataUpdate);

            return redirect()
                ->to(site_url('admin/periode-penggajian'))
                ->with('success', 'Periode penggajian berhasil diperbarui');
        }

        // ======================
        // MODE TAMBAH
        // ======================

        //cek apakah sudah ada range tanggal periode yang sama
        $exists = $model
            ->where('tanggal_mulai', $this->request->getPost('tanggal_mulai'))
            ->where('tanggal_selesai', $this->request->getPost('tanggal_selesai'))
            ->first();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Periode dengan rentang tanggal tersebut sudah ada');
        }

        $model->insert([
            'periode_label'       => $this->request->getPost('periode_label'),
            'tanggal_mulai'       => $this->request->getPost('tanggal_mulai'),
            'tanggal_selesai'     => $this->request->getPost('tanggal_selesai'),
            'keterangan'          => $this->request->getPost('keterangan'),
            'is_rekap_tukin'      => $this->request->getPost('is_rekap_tukin') ? 1 : 0,
            'is_rekap_uang_makan' => $this->request->getPost('is_rekap_uang_makan') ? 1 : 0,
            'status'              => 'draft',
        ]);

        return redirect()
            ->to(site_url('admin/periode-penggajian'))
            ->with('success', 'Periode penggajian berhasil ditambahkan');
    }

    public function generate(int $periodeId)
    {
        return redirect()->back()
            ->with('error', 'Generate terpadu sudah tidak digunakan. Gunakan generate per jenis (Kehadiran / TUKIN / Uang Makan).');
    }
    public function generatePegawai(int $periodeId, int $pegawaiId)
    {
        return redirect()->back()
            ->with('error', 'Generate pegawai terpadu sudah tidak digunakan.');
    }


    /**
     * 🔒 Finalisasi / kunci periode
     */
    public function finalisasi(int $periodeId)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $periodeModel = new PeriodePenggajianModel();
        $periode = $periodeModel->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            return redirect()->back()->with('error', 'Periode sudah dikunci');
        }

        $db = db_connect();

        try {
            $db->transBegin();

            // 1️⃣ Kunci periode
            $periodeModel->update($periodeId, [
                'status' => 'dikunci'
            ]);

            // 2️⃣ Kunci seluruh snapshot
            $db->table('rekap_kehadiran_bulanan')
                ->where('periode_id', $periodeId)
                ->update(['status_snapshot' => 'final']);

            $db->table('rekap_tukin_bulanan')
                ->where('periode_id', $periodeId)
                ->update(['status_snapshot' => 'final']);

            $db->table('rekap_uang_makan_bulanan')
                ->where('periode_id', $periodeId)
                ->update(['status_snapshot' => 'final']);

            $db->transCommit();

            return redirect()->back()
                ->with('success', 'Periode berhasil difinalisasi dan dikunci');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', '[FINALISASI PERIODE] ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal finalisasi periode');
        }
    }

    public function delete(int $periodeId)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $periodeModel = new PeriodePenggajianModel();
        $periode = $periodeModel->find($periodeId);

        if (!$periode) {
            return redirect()->back()
                ->with('error', 'Periode penggajian tidak ditemukan');
        }

        // ❌ Tidak boleh hapus jika sudah dikunci
        if ($periode['status'] === 'dikunci') {
            return redirect()->back()
                ->with('error', 'Periode sudah dikunci dan tidak dapat dihapus');
        }

        $db = db_connect();

        try {
            $db->transBegin();

            // ======================
            // HAPUS SNAPSHOT TERKAIT
            // ======================
            (new RekapKehadiranBulananModel())
                ->where('periode_id', $periodeId)
                ->delete();

            (new RekapTukinBulananModel())
                ->where('periode_id', $periodeId)
                ->delete();

            (new RekapUangMakanBulananModel())
                ->where('periode_id', $periodeId)
                ->delete();

            // ======================
            // HAPUS PERIODE
            // ======================
            $periodeModel->delete($periodeId);

            $db->transCommit();

            return redirect()
                ->to(site_url('admin/periode-penggajian'))
                ->with('success', 'Periode penggajian berhasil dihapus');

        } catch (\Throwable $e) {
            $db->transRollback();

            log_message('error', '[DELETE PERIODE] ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal menghapus periode');
        }
    }

    public function monitoring($periodeId)
    {
        $periodeModel = new PeriodePenggajianModel();
        $jabatanModel = new JabatanModel();

        $periode = $periodeModel->find($periodeId);
        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        $jabatanList = $jabatanModel
            ->select('id, nama')
            ->orderBy('urutan', 'ASC')
            ->findAll();

        return view('Modules\Kepegawaian\Views\periode\monitoring', [
            'periode'     => $periode,
            'jabatanList' => $jabatanList,
        ]);
    }


    /**
     * 🟦 Generate Rekap Kehadiran 
     */
    public function generateKehadiran(int $periodeId)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $periodeModel = new PeriodePenggajianModel();
        $periode = $periodeModel->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            return redirect()->back()->with('error', 'Periode sudah dikunci');
        }

        $jabatanIds = $this->request->getPost('jabatan_ids');
        if (!is_array($jabatanIds) || empty($jabatanIds)) {
            $jabatanIds = null;
        }

        $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
        if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
            $jenisKepegawaian = null;
        }

        $db = db_connect();

        try {
            $db->transBegin();

            // 🔥 HAPUS SNAPSHOT KEHADIRAN LAMA
            $db->table('rekap_kehadiran_bulanan')
                ->where('periode_id', $periodeId)
                ->delete();

            // 🔄 GENERATE BARU
            $service = new RekapKehadiranService($db);
            $service->generate(
                $periodeId,
                null,
                $jabatanIds,
                $jenisKepegawaian
            );

            // 🟢 UBAH STATUS PERIODE
            if ($periode['status'] === 'draft') {
                $periodeModel->update($periodeId, ['status' => 'aktif']);
            }

            $db->transCommit();

            return redirect()->back()
                ->with('success', 'Rekap kehadiran berhasil digenerate');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[GENERATE KEHADIRAN] '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal generate rekap kehadiran');
        }
    }


    public function rekapKehadiran($periodeId)
    {
        $periode = (new PeriodePenggajianModel())->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        $model = new RekapKehadiranBulananModel();

        // ======================
        // Ambil filter dari GET
        // ======================
        $keyword = $this->request->getGet('keyword');

        // ======================
        // Base query
        // ======================
        $builder = $model
            ->select('
                rekap_kehadiran_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                unit_kerja.singkatan AS singkatan_unit,
                jabatan.nama AS jabatan
            ')
            ->join('pegawai', 'pegawai.id = rekap_kehadiran_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('rekap_kehadiran_bulanan.periode_id', $periodeId);

        // ======================
        // Filter: Nama Pegawai
        // ======================
        if (!empty($keyword)) {
            $builder->like('pegawai.nama', $keyword);
        }

        // ======================
        // Pagination
        // ======================
        $rekap = $builder
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->paginate(15, 'rekap_kehadiran');

        // LIST PEGAWAI UNTUK PENANDATANGAN
        $pegawaiModel = new PegawaiModel();
        $pegawaiList = $pegawaiModel
            ->select('id, nama')
            ->where('status', 'aktif')
            ->orderBy('nama', 'ASC')
            ->findAll();

        return view('Modules\Kepegawaian\Views\periode\rekap_kehadiran', [
            'rekap'     => $rekap,
            'pager'     => $model->pager,
            'periodeId'=> $periodeId,
            'periodeLabel'  => $periode['periode_label'],
            'pegawaiList' => $pegawaiList,
            'request'  => $this->request, //  isi ulang filter di view
        ]);
    }

    public function koreksiKehadiran($id)
    {
        return redirect()->back()->with('error', 'Fitur koreksi rekap dinonaktifkan.');

        $model = new RekapKehadiranBulananModel();

        $rekap = $model
            ->select('
                rekap_kehadiran_bulanan.*,
                pegawai.nama,
                periode_penggajian.periode_label
            ')
            ->join('pegawai', 'pegawai.id = rekap_kehadiran_bulanan.pegawai_id')
            ->join('periode_penggajian', 'periode_penggajian.id = rekap_kehadiran_bulanan.periode_id')
            ->where('rekap_kehadiran_bulanan.id', $id)
            ->first();

        if (!$rekap) {
            return redirect()->back()->with('error', 'Data rekap tidak ditemukan');
        }

        if ($rekap['status_snapshot'] === 'final') {
            return redirect()->back()
                ->with('error', 'Data sudah difinalisasi dan tidak dapat dikoreksi');
        }

        return view('Modules\Kepegawaian\Views\periode\koreksi_kehadiran', [
            'rekap' => $rekap
        ]);
    }

    public function simpanKoreksiKehadiran($id)
    {
        return redirect()->back()->with('error', 'Fitur koreksi rekap dinonaktifkan.');

        $model = new RekapKehadiranBulananModel();
        $rekap = $model->find($id);

        if (!$rekap) {
            return redirect()->back()->with('error', 'Data rekap tidak ditemukan');
        }

        if ($rekap['status_snapshot'] === 'final') {
            return redirect()->back()
                ->with('error', 'Data sudah difinalisasi');
        }

        // ======================
        // AMBIL INPUT
        // ======================
        $hadir      = (int) $this->request->getPost('hadir_kantor');
        $cuti       = (int) $this->request->getPost('cuti');
        $alpa       = (int) $this->request->getPost('alpa');
        $spdDalam   = (int) $this->request->getPost('spd_dalam');
        $spdLuar    = (int) $this->request->getPost('spd_luar');

        // ======================
        // HITUNG TOTAL BARU
        // ======================
        $totalBaru =
            $hadir +
            $cuti +
            $alpa +
            $spdDalam +
            $spdLuar;

        // ======================
        // VALIDASI KERAS
        // ======================
        if ($totalBaru !== (int) $rekap['hari_kerja']) {
            return redirect()->back()
                ->withInput()
                ->with(
                    'error',
                    'Jumlah hari tidak sesuai hari kerja awal (' .
                    $rekap['hari_kerja'] .
                    ' hari)'
                );
        }

        // ======================
        // SIMPAN
        // ======================
        $model->update($id, [
            'hadir_kantor' => $hadir,
            'cuti'         => $cuti,
            'alpa'         => $alpa,
            'spd_dalam'    => $spdDalam,
            'spd_luar'     => $spdLuar,
            'catatan'      => $this->request->getPost('catatan'),
            'status_snapshot' => 'dikoreksi',
        ]);

        return redirect()
            ->to(
                site_url(
                    'admin/periode-penggajian/monitoring/' .
                    $rekap['periode_id'] . '/kehadiran'
                )
            )
            ->with('success', 'Koreksi kehadiran berhasil disimpan');
    }

    public function cetakRekapKehadiran(int $periodeId)
    {
        $output = $this->request->getPost('output');

        return $output === 'excel'
            ? $this->xlsRekapKehadiran($periodeId)
            : $this->pdfRekapKehadiran($periodeId);
    }

    public function pdfRekapKehadiran(int $periodeId)
{
    helper(['tanggal']);

    $periode = (new PeriodePenggajianModel())->find($periodeId);
    if (!$periode) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

        $tanggalCetak    = $this->request->getPost('tanggal_cetak') ?? date('Y-m-d');
        $penandatanganId = $this->request->getPost('penandatangan');
        $withDetail      = (bool) $this->request->getPost('with_detail');
        $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
        if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
            $jenisKepegawaian = null;
        }

    // ======================
    // PENANDATANGAN (SUMMARY)
    // ======================
    $penandatangan = null;
    if ($penandatanganId) {
        $penandatangan = (new PegawaiModel())
            ->select('pegawai.nama, pegawai.nip, jabatan.nama AS jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.id', $penandatanganId)
            ->first();
    }

    // ======================
    // DATA REKAP SUMMARY
    // ======================
        $rekapBuilder = (new RekapKehadiranBulananModel())
            ->select('
                rekap_kehadiran_bulanan.*,
                pegawai.id AS pegawai_id,
                pegawai.nama,
                jabatan.nama AS jabatan,
                unit_kerja.nama AS unit
            ')
            ->join('pegawai', 'pegawai.id = rekap_kehadiran_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('rekap_kehadiran_bulanan.periode_id', $periodeId);

        if ($jenisKepegawaian !== null) {
            $rekapBuilder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
        }

        $rekap = $rekapBuilder
            ->orderBy('COALESCE(jabatan.urutan,999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

    // ======================
    // INIT TCPDF (MEMORY SAFE)
    // ======================
    $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
    $pdf->SetMargins(15, 10, 10);
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->SetPrintHeader(false);
    $pdf->SetPrintFooter(true);

    // ======================
    // HALAMAN 1: SUMMARY
    // ======================
    $pdf->AddPage();

    ob_start();
    include ROOTPATH . 'modules/Kepegawaian/Views/periode/rekap_kehadiran_pdf.php';
    $htmlSummary = ob_get_clean();

    $pdf->writeHTML($htmlSummary, true, false, true, false, '');
    unset($htmlSummary);



    // ======================
    // DETAIL ABSENSI (OPTIONAL)
    // ======================
    if ($withDetail && !empty($rekap)) {

        $pegawaiModel = new PegawaiModel();
        $absensiModel = new \Modules\Absensi\Models\AbsensiModel();
        $pengaturan   = (new \Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel())->find(1);

        // CHUNK = 10 PEGAWAI (AMAN MEMORY)
        foreach (array_chunk($rekap, 10) as $chunk) {

            foreach ($chunk as $r) {

                // ambil data pegawai lengkap
                $pegawai = $pegawaiModel
                    ->select('
                        pegawai.id,
                        pegawai.nama,
                        pegawai.nip,
                        pegawai.berkas_tanda_tangan,
                        jabatan.nama AS nama_jabatan,
                        unit_kerja.nama AS nama_unit,
                        unit_kerja.singkatan AS singkatan_unit
                    ')
                    ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                    ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                    ->where('pegawai.id', $r['pegawai_id'])
                    ->first();

                if (!$pegawai) {
                    continue;
                }

                // ambil absensi detail
                $absensiRows = $this->buildDetailAbsensiRowsForPegawaiInPeriod(
                    (int) $pegawai['id'],
                    (string) $periode['tanggal_mulai'],
                    (string) $periode['tanggal_selesai']
                );

                $pdf->AddPage('P');

                $htmlDetail = view(
                    'Modules\Absensi\Views\cetak_absensi',
                    [
                        'pegawai'       => $pegawai,
                        'absensiRows'   => $absensiRows,
                        'periode_from'  => $periode['tanggal_mulai'],
                        'periode_to'    => $periode['tanggal_selesai'],
                        'tanggal_ttd'   => $tanggalCetak,
                        'kota'          => $pengaturan['nama_kota'] ?? app_setting('nama_kota'),
                    ]
                );

                $pdf->writeHTML($htmlDetail, true, false, true, false, '');
                unset($htmlDetail);
            }

            // bersihkan memory per chunk
            gc_collect_cycles();
        }
    }

    // ======================
    // OUTPUT
    // ======================
    $pdf->Output(
        'Rekap Kehadiran Lengkap - ' . $periode['periode_label'] . '.pdf',
        'D'
    );
    exit;
}

private function buildDetailAbsensiRowsForPegawaiInPeriod(int $pegawaiId, string $tanggalFrom, string $tanggalTo): array
{
    $hariLiburRows = (new \Modules\Kepegawaian\Models\HariLiburModel())
        ->select('tanggal, keterangan')
        ->where('tanggal >=', $tanggalFrom)
        ->where('tanggal <=', $tanggalTo)
        ->findAll();

    $hariLiburMap = [];
    foreach ($hariLiburRows as $row) {
        $tgl = $row['tanggal'] ?? null;
        if (!$tgl) {
            continue;
        }
        $hariLiburMap[$tgl] = trim((string) ($row['keterangan'] ?? ''));
    }

    $rawRows = (new \Modules\Absensi\Models\AbsensiModel())
        ->select('absensi.*, shift.nama_shift')
        ->join('shift', 'shift.id = absensi.shift_id', 'left')
        ->where('absensi.pegawai_id', $pegawaiId)
        ->where('absensi.tanggal >=', $tanggalFrom)
        ->where('absensi.tanggal <=', $tanggalTo)
        ->orderBy('absensi.tanggal', 'ASC')
        ->orderBy('absensi.jam', 'ASC')
        ->findAll();

    $rowsByDate = [];
    foreach ($rawRows as $row) {
        $tanggal = (string) ($row['tanggal'] ?? '');
        if ($tanggal === '') {
            continue;
        }
        if (!isset($rowsByDate[$tanggal])) {
            $rowsByDate[$tanggal] = ['masuk' => null, 'pulang' => null];
        }
        $tipe = strtolower((string) ($row['tipe'] ?? ''));
        if ($tipe === 'masuk' || $tipe === 'pulang') {
            $rowsByDate[$tanggal][$tipe] = $row;
        }
    }

    $result = [];
    $cur = strtotime($tanggalFrom);
    $end = strtotime($tanggalTo);
    if ($cur === false || $end === false || $cur > $end) {
        return $result;
    }

    $shiftModel = new \Modules\Absensi\Models\ShiftModel();

    while ($cur <= $end) {
        $tgl = date('Y-m-d', $cur);
        $masuk = $rowsByDate[$tgl]['masuk'] ?? null;
        $pulang = $rowsByDate[$tgl]['pulang'] ?? null;
        $shiftRow = $shiftModel->resolveShift($pegawaiId, $tgl);
        $shift = $shiftRow['nama_shift'] ?? ($masuk['nama_shift'] ?? ($pulang['nama_shift'] ?? '-'));

        $catatanMasuk = trim((string) ($masuk['catatan_khusus'] ?? ''));
        $catatanPulang = trim((string) ($pulang['catatan_khusus'] ?? ''));
        $keteranganLibur = $hariLiburMap[$tgl] ?? null;
        if ($keteranganLibur !== null) {
            $keterangan = $keteranganLibur === '' ? 'Libur' : ('Libur ' . $keteranganLibur);
        } elseif (
            in_array((int) date('N', strtotime($tgl)), [6, 7], true)
            && !$shiftRow
            && !$masuk
            && !$pulang
        ) {
            $keterangan = 'Libur';
        } elseif ($catatanMasuk !== '' && $catatanPulang !== '') {
            $keterangan = 'Masuk: ' . $catatanMasuk . '; Pulang: ' . $catatanPulang;
        } elseif ($catatanMasuk !== '') {
            $keterangan = $catatanMasuk;
        } elseif ($catatanPulang !== '') {
            $keterangan = $catatanPulang;
        } elseif (!$masuk && !$pulang) {
            $keterangan = $shiftRow ? 'Tidak absen' : '-';
        } elseif (!$masuk) {
            $keterangan = 'Belum absen masuk';
        } elseif (!$pulang) {
            $keterangan = 'Belum absen pulang';
        } else {
            $keterangan = '-';
        }

        $result[] = [
            'tanggal' => $tgl,
            'nama_shift' => $shift ?: '-',
            'masuk_jam' => $masuk['jam'] ?? '-',
            'masuk_telat' => $masuk['menit_telat'] ?? '-',
            'masuk_jarak' => $masuk['jarak'] ?? '-',
            'pulang_jam' => $pulang['jam'] ?? '-',
            'pulang_psw' => $pulang['menit_pulang_cepat'] ?? '-',
            'pulang_jarak' => $pulang['jarak'] ?? '-',
            'keterangan' => $keterangan,
        ];

        $cur = strtotime('+1 day', $cur);
    }

    return $result;
}



    public function xlsRekapKehadiran($periodeId)
    {
        $periode = (new \Modules\Kepegawaian\Models\PeriodePenggajianModel())
            ->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

            $tanggalCetak    = $this->request->getPost('tanggal_cetak');
            $penandatanganId = $this->request->getPost('penandatangan');
            $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
            if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
                $jenisKepegawaian = null;
            }

        $penandatangan = null;
        if ($penandatanganId) {
            $penandatangan = (new \Modules\Kepegawaian\Models\PegawaiModel())
                ->select('pegawai.nama, pegawai.nip, jabatan.nama AS jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $penandatanganId)
                ->first();
        }

        $keyword = $this->request->getGet('keyword');

        $model = new \Modules\Kepegawaian\Models\RekapKehadiranBulananModel();

        $builder = $model
            ->select('
                rekap_kehadiran_bulanan.*,
                pegawai.nama,
                pegawai.nip,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan
            ')
            ->join('pegawai', 'pegawai.id = rekap_kehadiran_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('rekap_kehadiran_bulanan.periode_id', $periodeId)
            ->orderBy('COALESCE(jabatan.urutan, 999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC');

        if (!empty($keyword)) {
            $builder->like('pegawai.nama', $keyword);
        }

            if ($jenisKepegawaian !== null) {
                $builder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
            }

	        $data = $builder->findAll();

        // ================== SPREADSHEET ==================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Kehadiran');

        // ======================
        // JUDUL LAPORAN
        // ======================
        $sheet->setCellValue('A1', 'Rekapitulasi Kehadiran Pegawai');
        $sheet->setCellValue('A2', 'Komisi Pemilihan Umum ' . (app_setting('kabkota') ?? ''));
        $sheet->setCellValue('A3', 'Periode ' . $periode['periode_label']);

        $lastCol = 'M';

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->mergeCells("A3:{$lastCol}3");

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:A3')->getFont()->setBold(true);
        $sheet->getStyle('A1:A3')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ======================
        // HEADER TABEL (BARIS 5)
        // ======================
        $headers = [
            'No',
            'Nama Pegawai',
            'Jabatan & Unit',
            'Hari Kerja',
            'Hadir',
            'Cuti',
            'Alpa',
            'SPD Dalam',
            'SPD Luar',
            'Absen Tidak Lengkap',
            'TL',
            'PSW',
            'Status'
        ];

        $headerRow = 5;
        $col = 'A';

        foreach ($headers as $h) {
            $sheet->setCellValue($col.$headerRow, $h);

            $sheet->getStyle($col.$headerRow)->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '343A40'], // gelap
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);

            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // ======================
        // DATA (MULAI BARIS 6)
        // ======================
        $row = 6;
        $no  = 1;

        foreach ($data as $r) {

            // ZEBRA ROW
            if ($row % 2 === 0) {
                $sheet->getStyle("A{$row}:M{$row}")->applyFromArray([
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'F2F2F2'],
                    ],
                ]);
            }

            $sheet->setCellValue("A{$row}", $no++);

            $sheet->setCellValue(
                "B{$row}",
                $r['nama'] . "\nNIP. " . ($r['nip'] ?? '-')
            );
            $sheet->getStyle("B{$row}")->getAlignment()->setWrapText(true);

            $sheet->setCellValue(
                "C{$row}",
                strtoupper($r['jabatan'] ?? '-') . "\n" . ($r['unit'] ?? '-')
            );
            $sheet->getStyle("C{$row}")->getAlignment()->setWrapText(true);

            $sheet->setCellValue("D{$row}", $r['hari_kerja']);
            $sheet->setCellValue("E{$row}", $r['hadir_kantor']);
            $sheet->setCellValue("F{$row}", $r['cuti']);
            $sheet->setCellValue("G{$row}", $r['alpa']);
            $sheet->setCellValue("H{$row}", $r['spd_dalam']);
            $sheet->setCellValue("I{$row}", $r['spd_luar']);
            $sheet->setCellValue("J{$row}", $r['hari_absen_tidak_lengkap']);
            $sheet->setCellValue("K{$row}", $r['hari_tl']);
            $sheet->setCellValue("L{$row}", $r['hari_psw']);
            $sheet->setCellValue("M{$row}", ucfirst($r['status_snapshot']));

            foreach (['A','D','E','F','G','H','I','J','K','L','M'] as $c) {
                $sheet->getStyle($c.$row)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            $row++;
        }

        // ======================
        // BORDER SELURUH TABEL
        // ======================
        $lastDataRow = $row - 1;

        $sheet->getStyle("A{$headerRow}:M{$lastDataRow}")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);

        // ======================
        // FOOTER TANDA TANGAN
        // ======================
        if ($penandatangan) {

            $footerRow = $row + 2;

            if ($tanggalCetak) {
                $sheet->mergeCells("J{$footerRow}:M{$footerRow}");
                $sheet->getStyle("J{$footerRow}")
                    ->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue(
                    "J{$footerRow}",
                    app_setting('kabkota') . ', ' . formatTanggalIndonesia($tanggalCetak)
                );
                $footerRow++;
            }

            if (!empty($penandatangan['jabatan'])) {
                $sheet->mergeCells("J{$footerRow}:M{$footerRow}");
                $sheet->setCellValue(
                    "J{$footerRow}",
                    strtoupper($penandatangan['jabatan'])
                );
                $footerRow++;
            }

            $footerRow += 2;

            $sheet->mergeCells("J{$footerRow}:M{$footerRow}");
            $sheet->getStyle("J{$footerRow}")->getFont()->setBold(true);
            $sheet->setCellValue("J{$footerRow}", $penandatangan['nama']);
            $footerRow++;

            if (!empty($penandatangan['nip'])) {
                $sheet->mergeCells("J{$footerRow}:M{$footerRow}");
                $sheet->setCellValue("J{$footerRow}", 'NIP. ' . $penandatangan['nip']);
            }
        }

        $filename = 'Rekap Kehadiran - ' . $periode['periode_label'] . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }


    /**
     * 🟩 Generate Rekap TUKIN SAJA
     * - Wajib sudah ada rekap kehadiran
     */
    public function generateTukin(int $periodeId)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $periodeModel = new PeriodePenggajianModel();
        $periode = $periodeModel->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            return redirect()->back()->with('error', 'Periode sudah dikunci');
        }

        // pastikan kehadiran sudah ada
        $adaKehadiran = (new RekapKehadiranBulananModel())
            ->where('periode_id', $periodeId)
            ->countAllResults();

        if ($adaKehadiran === 0) {
            return redirect()->back()
                ->with('error', 'Generate kehadiran terlebih dahulu');
        }

        $db = db_connect();

        try {
            $db->transBegin();

            // hapus snapshot TUKIN lama
            $db->table('rekap_tukin_bulanan')
                ->where('periode_id', $periodeId)
                ->delete();

            // generate baru
            (new RekapTukinService($db))
                ->generate($periodeId);

            $db->transCommit();

            return redirect()->back()
                ->with('success', 'Rekap TUKIN berhasil digenerate');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[GENERATE TUKIN] '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal generate rekap TUKIN');
        }
    }

    public function rekapTukin($periodeId)
    {
        $periode = (new \Modules\Kepegawaian\Models\PeriodePenggajianModel())->find($periodeId);
        
        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }
        
        $model = new \Modules\Kepegawaian\Models\RekapTukinBulananModel();

        $nama   = $this->request->getGet('nama');

        $builder = $model
            ->select('
                rekap_tukin_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan,
                rekap_kehadiran_bulanan.hari_kerja,
                rekap_kehadiran_bulanan.hadir_kantor,
                rekap_kehadiran_bulanan.cuti,
                rekap_kehadiran_bulanan.alpa,
                rekap_kehadiran_bulanan.spd_dalam,
                rekap_kehadiran_bulanan.spd_luar,
                rekap_kehadiran_bulanan.hari_absen_tidak_lengkap,
                rekap_kehadiran_bulanan.hari_tl,
                rekap_kehadiran_bulanan.hari_psw,
                rekap_kehadiran_bulanan.hari_tl_psw,
                rekap_kehadiran_bulanan.hari_tl_psw,
                rekap_kehadiran_bulanan.detail_cuti,
                rekap_kehadiran_bulanan.detail_alpa,
                rekap_kehadiran_bulanan.detail_spd_dalam,
                rekap_kehadiran_bulanan.detail_spd_luar,
                rekap_kehadiran_bulanan.detail_absen_tidak_lengkap,
                rekap_kehadiran_bulanan.detail_tl,
                rekap_kehadiran_bulanan.detail_psw,
                rekap_kehadiran_bulanan.detail_tl_psw
            ')
            ->join('pegawai', 'pegawai.id = rekap_tukin_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join(
                'rekap_kehadiran_bulanan',
                'rekap_kehadiran_bulanan.periode_id = rekap_tukin_bulanan.periode_id AND rekap_kehadiran_bulanan.pegawai_id = rekap_tukin_bulanan.pegawai_id',
                'left'
            )
            ->where('rekap_tukin_bulanan.periode_id', $periodeId);

        // =========================
        // FILTER NAMA PEGAWAI
        // =========================
        if (!empty($nama)) {
            $builder->like('pegawai.nama', $nama);
        }

        // =========================
        // ORDER & PAGINATION
        // =========================
        $rekap = $builder
            ->orderBy('pegawai.nama', 'ASC')
            ->paginate(15, 'rekap_tukin');

        $pegawaiIds = array_values(array_filter(array_map(
            static fn(array $r): int => (int) ($r['pegawai_id'] ?? 0),
            $rekap
        )));

        $laporanMap = [];
        if (!empty($pegawaiIds)) {
            $laporanMap = (new KepatuhanLaporanService())->summarizeForPegawaiBulk(
                $pegawaiIds,
                (string) ($periode['tanggal_mulai'] ?? date('Y-m-01')),
                (string) ($periode['tanggal_selesai'] ?? date('Y-m-t'))
            );
        }

        foreach ($rekap as &$r) {
            $summary = $laporanMap[(int) ($r['pegawai_id'] ?? 0)] ?? [
                'target_hari' => 0,
                'laporan_terisi' => 0,
                'hari_belum_isi' => 0,
                'persen' => 0.0,
                'tanggal_belum_isi' => [],
            ];

            $r['laporan_target_hari'] = (int) ($summary['target_hari'] ?? 0);
            $r['laporan_harian_terisi'] = (int) ($summary['laporan_terisi'] ?? 0);
            $r['kekurangan_lh'] = (int) ($summary['hari_belum_isi'] ?? 0);
            $r['detail_kekurangan_lh'] = array_values($summary['tanggal_belum_isi'] ?? []);
            $r['laporan_harian_persen'] = (float) ($summary['persen'] ?? 0.0);
        }
        unset($r);

        // LIST PEGAWAI UNTUK PENANDATANGAN
        $pegawaiModel = new \Modules\Kepegawaian\Models\PegawaiModel();
        $pegawaiList = $pegawaiModel
            ->select('id, nama')
            ->where('status', 'aktif')
            ->orderBy('nama', 'ASC')
            ->findAll();

        return view('Modules\Kepegawaian\Views\periode\rekap_tukin', [
            'rekap'        => $rekap,
            'pager'        => $model->pager,
            'periodeId'    => $periodeId,
            'periode'      => $periode,
            'pegawaiList'  => $pegawaiList,
            'periodeLabel' => $periode['periode_label'],
            'request'      => $this->request
        ]);
    }

    public function simpanRapelTukin(int $periodeId)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $periodeModel = new PeriodePenggajianModel();
        $periode = $periodeModel->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode penggajian tidak ditemukan.');
        }

        if ($periode['status'] === 'dikunci') {
            return redirect()->back()->with('error', 'Periode sudah dikunci dan tidak dapat diubah.');
        }

        $rekapId = (int) $this->request->getPost('rekap_id');
        $model = new RekapTukinBulananModel();
        $rekap = $model->find($rekapId);

        if (!$rekap || (int) $rekap['periode_id'] !== $periodeId) {
            return redirect()->back()->with('error', 'Data rekap TUKIN pegawai tidak ditemukan.');
        }

        // Parse nilai rapel (bisa format ribuan dan tanda minus jika koreksi kelebihan)
        $rawRapel = trim((string) $this->request->getPost('rapel'));
        $isNegative = str_starts_with($rawRapel, '-');
        $cleanRapel = (int) preg_replace('/[^0-9]/', '', $rawRapel);
        $rapel = $isNegative ? -$cleanRapel : $cleanRapel;

        $catatan = trim((string) $this->request->getPost('catatan'));

        $hakKehadiran = max(0, (int) $rekap['tukin_kehadiran'] - (int) $rekap['potongan_kehadiran']);
        $hakPrestasi  = max(0, (int) $rekap['tukin_prestasi'] - (int) $rekap['potongan_prestasi']);
        $potLain      = (int) ($rekap['potongan_lain'] ?? 0);
        $hakBersih    = max(0, ($hakKehadiran + $hakPrestasi) - $potLain);
        $tukinDiterima = max(0, $hakBersih + $rapel);

        $statusSnapshot = ($rapel !== 0 || !empty($catatan))
            ? 'dikoreksi'
            : ($rekap['status_snapshot'] === 'dikoreksi' ? 'draft' : $rekap['status_snapshot']);

        $model->update($rekapId, [
            'rapel'           => $rapel,
            'tukin_diterima'  => $tukinDiterima,
            'catatan'         => $catatan ?: null,
            'status_snapshot' => $statusSnapshot,
            'updated_by'      => session('id') ?? null,
        ]);

        return redirect()->back()->with('success', 'Komponen Rapel TUKIN berhasil disimpan.');
    }

    public function koreksiTukin($periodeId, $id = null)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $rekapId = $id !== null ? (int) $id : (int) $periodeId;

        $model = new \Modules\Kepegawaian\Models\RekapTukinBulananModel();
        $rekap = $model
            ->select('rekap_tukin_bulanan.*, pegawai.nama')
            ->join('pegawai', 'pegawai.id = rekap_tukin_bulanan.pegawai_id')
            ->find($rekapId);

        if (!$rekap) {
            return redirect()->back()->with('error', 'Data rekap tidak ditemukan');
        }

        $periode = (new PeriodePenggajianModel())->find($rekap['periode_id']);
        if (!$periode || $periode['status'] === 'dikunci' || $rekap['status_snapshot'] === 'final') {
            return redirect()->back()
                ->with('error', 'Data sudah difinalisasi dan tidak dapat dikoreksi');
        }

        return view('Modules\Kepegawaian\Views\periode\koreksi_tukin', [
            'rekap' => $rekap
        ]);
    }

    public function simpanKoreksiTukin($periodeId, $id = null)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $rekapId = $id !== null ? (int) $id : (int) $periodeId;
        $model = new \Modules\Kepegawaian\Models\RekapTukinBulananModel();
        $rekap = $model->find($rekapId);

        if (!$rekap) {
            return redirect()->back()->with('error', 'Data rekap tidak ditemukan');
        }

        $periode = (new PeriodePenggajianModel())->find($rekap['periode_id']);
        if (!$periode || $periode['status'] === 'dikunci' || $rekap['status_snapshot'] === 'final') {
            return redirect()->back()
                ->with('error', 'Periode/data sudah difinalisasi dan tidak dapat dikoreksi');
        }

        $rawRapel = trim((string) $this->request->getPost('rapel'));
        $isNegative = str_starts_with($rawRapel, '-');
        $cleanRapel = (int) preg_replace('/[^0-9]/', '', $rawRapel);
        $rapel = $isNegative ? -$cleanRapel : $cleanRapel;

        $potKehadiran = (int) preg_replace('/[^0-9]/', '', (string) $this->request->getPost('potongan_kehadiran'));
        $potPrestasi  = (int) preg_replace('/[^0-9]/', '', (string) $this->request->getPost('potongan_prestasi'));
        $catatan      = trim((string) $this->request->getPost('catatan'));

        $hakKehadiran = max(0, (int) $rekap['tukin_kehadiran'] - $potKehadiran);
        $hakPrestasi  = max(0, (int) $rekap['tukin_prestasi'] - $potPrestasi);
        $potLain      = (int) ($rekap['potongan_lain'] ?? 0);
        $hakBersih    = max(0, ($hakKehadiran + $hakPrestasi) - $potLain);
        $tukinDiterima = max(0, $hakBersih + $rapel);

        $model->update($rekapId, [
            'potongan_kehadiran' => $potKehadiran,
            'potongan_prestasi'  => $potPrestasi,
            'rapel'              => $rapel,
            'tukin_diterima'     => $tukinDiterima,
            'catatan'            => $catatan ?: null,
            'status_snapshot'    => 'dikoreksi',
            'updated_by'         => session('id') ?? null,
        ]);

        return redirect()->to(site_url('admin/periode-penggajian/monitoring/' . $rekap['periode_id'] . '/tukin'))
            ->with('success', 'Koreksi dan rapel TUKIN berhasil disimpan');
    }

    public function cetakRekapTukin(int $periodeId)
    {
        $output = $this->request->getPost('output');

        return $output === 'excel'
            ? $this->xlsRekapTukin($periodeId)
            : $this->pdfRekapTukin($periodeId);
    }

    public function pdfRekapTukin(int $periodeId)
    {
        helper(['Modules\Core\Helpers\text']);

        $periode = (new PeriodePenggajianModel())->find($periodeId);
        if (!$periode) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
        if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
            $jenisKepegawaian = null;
        }

        $rekapBuilder = (new RekapTukinBulananModel())
            ->select('
                rekap_tukin_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan,
                rekap_kehadiran_bulanan.hari_kerja,
                rekap_kehadiran_bulanan.hadir_kantor,
                rekap_kehadiran_bulanan.cuti,
                rekap_kehadiran_bulanan.alpa,
                rekap_kehadiran_bulanan.spd_dalam,
                rekap_kehadiran_bulanan.spd_luar,
                rekap_kehadiran_bulanan.hari_absen_tidak_lengkap,
                rekap_kehadiran_bulanan.hari_tl,
                rekap_kehadiran_bulanan.hari_psw,
                rekap_kehadiran_bulanan.hari_tl_psw
            ')
            ->join('pegawai', 'pegawai.id = rekap_tukin_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join(
                'rekap_kehadiran_bulanan',
                'rekap_kehadiran_bulanan.periode_id = rekap_tukin_bulanan.periode_id AND rekap_kehadiran_bulanan.pegawai_id = rekap_tukin_bulanan.pegawai_id',
                'left'
            )
            ->where('rekap_tukin_bulanan.periode_id', $periodeId);

        if ($jenisKepegawaian !== null) {
            $rekapBuilder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
        }

        $rekap = $rekapBuilder
            ->orderBy('COALESCE(jabatan.urutan,999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $pegawaiIds = array_values(array_filter(array_map(
            static fn(array $r): int => (int) ($r['pegawai_id'] ?? 0),
            $rekap
        )));
        $laporanMap = [];
        if (!empty($pegawaiIds)) {
            $laporanMap = (new KepatuhanLaporanService())->summarizeForPegawaiBulk(
                $pegawaiIds,
                (string) ($periode['tanggal_mulai'] ?? date('Y-m-01')),
                (string) ($periode['tanggal_selesai'] ?? date('Y-m-t'))
            );
        }
        foreach ($rekap as &$r) {
            $summary = $laporanMap[(int) ($r['pegawai_id'] ?? 0)] ?? [
                'target_hari' => 0,
                'laporan_terisi' => 0,
                'hari_belum_isi' => 0,
                'tanggal_belum_isi' => [],
            ];
            $r['laporan_target_hari'] = (int) ($summary['target_hari'] ?? 0);
            $r['laporan_harian_terisi'] = (int) ($summary['laporan_terisi'] ?? 0);
            $r['kekurangan_lh'] = (int) ($summary['hari_belum_isi'] ?? 0);
            $r['detail_kekurangan_lh'] = array_values($summary['tanggal_belum_isi'] ?? []);
        }
        unset($r);

        $tanggalCetak    = $this->request->getPost('tanggal_cetak');
        $penandatanganId = $this->request->getPost('penandatangan');

        $penandatangan = null;
        if ($penandatanganId) {
            $penandatangan = (new PegawaiModel())
                ->select('pegawai.nama, pegawai.nip, jabatan.nama AS jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $penandatanganId)
                ->first();
        }

        // INIT PDF
        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(15, 10, 10);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        // BODY
        ob_start();
        include ROOTPATH.'modules/Kepegawaian/Views/periode/rekap_tukin_pdf.php';
        $html = ob_get_clean();
        $parts = explode('<!--PAGE_BREAK_DASAR_PERHITUNGAN-->', (string) $html, 2);
        $pdf->writeHTML($parts[0] ?? '', true, false, true, false, '');
        if (isset($parts[1])) {
            $pdf->AddPage();
            $pdf->writeHTML($parts[1], true, false, true, false, '');
        }

        if (ob_get_length()) ob_end_clean();

        $pdf->Output(
            'Rekap Tukin - '.$periode['periode_label'].'.pdf',
            'D'
        );
        exit;
    }

    public function xlsRekapTukin($periodeId)
    {
        $periode = (new \Modules\Kepegawaian\Models\PeriodePenggajianModel())
            ->find($periodeId);

        $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
        if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
            $jenisKepegawaian = null;
        }

        $nama   = $this->request->getGet('nama');

        $model = new \Modules\Kepegawaian\Models\RekapTukinBulananModel();

        $builder = $model
            ->select('
                rekap_tukin_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan,
                rekap_kehadiran_bulanan.hari_kerja,
                rekap_kehadiran_bulanan.hadir_kantor,
                rekap_kehadiran_bulanan.cuti,
                rekap_kehadiran_bulanan.alpa,
                rekap_kehadiran_bulanan.spd_dalam,
                rekap_kehadiran_bulanan.spd_luar,
                rekap_kehadiran_bulanan.hari_absen_tidak_lengkap,
                rekap_kehadiran_bulanan.hari_tl,
                rekap_kehadiran_bulanan.hari_psw,
                rekap_kehadiran_bulanan.hari_tl_psw
            ')
            ->join('pegawai', 'pegawai.id = rekap_tukin_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join(
                'rekap_kehadiran_bulanan',
                'rekap_kehadiran_bulanan.periode_id = rekap_tukin_bulanan.periode_id AND rekap_kehadiran_bulanan.pegawai_id = rekap_tukin_bulanan.pegawai_id',
                'left'
            )
            ->where('rekap_tukin_bulanan.periode_id', $periodeId);

        if (!empty($nama)) {
            $builder->like('pegawai.nama', $nama);
        }
        if ($jenisKepegawaian !== null) {
            $builder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
        }

        $data = $builder
            ->orderBy('COALESCE(jabatan.urutan,999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $pegawaiIds = array_values(array_filter(array_map(
            static fn(array $r): int => (int) ($r['pegawai_id'] ?? 0),
            $data
        )));
        $laporanMap = [];
        if (!empty($pegawaiIds)) {
            $laporanMap = (new KepatuhanLaporanService())->summarizeForPegawaiBulk(
                $pegawaiIds,
                (string) ($periode['tanggal_mulai'] ?? date('Y-m-01')),
                (string) ($periode['tanggal_selesai'] ?? date('Y-m-t'))
            );
        }
        foreach ($data as &$r) {
            $summary = $laporanMap[(int) ($r['pegawai_id'] ?? 0)] ?? [
                'target_hari' => 0,
                'laporan_terisi' => 0,
                'hari_belum_isi' => 0,
                'tanggal_belum_isi' => [],
            ];
            $r['laporan_target_hari'] = (int) ($summary['target_hari'] ?? 0);
            $r['laporan_harian_terisi'] = (int) ($summary['laporan_terisi'] ?? 0);
            $r['kekurangan_lh'] = (int) ($summary['hari_belum_isi'] ?? 0);
            $r['detail_kekurangan_lh'] = array_values($summary['tanggal_belum_isi'] ?? []);
        }
        unset($r);


        // SPREADSHEET 
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap TUKIN');

        // ======================
        // JUDUL LAPORAN
        // ======================
        $sheet->setCellValue('A1', 'Rekapitulasi Perhitungan Tunjangan Kinerja');
        $sheet->setCellValue('A2', 'Pegawai Komisi Pemilihan Umum ' . app_setting('kabkota') ?? '');
        $sheet->setCellValue('A3', 'Periode ' . $periode['periode_label']);

        // merge sampai kolom terakhir
        $lastCol = 'L';

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->mergeCells("A3:{$lastCol}3");

        // style judul
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:A3')->getFont()->setBold(true);

        $sheet->getStyle("A1:A3")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ======================
        // HEADER TABEL (MULAI BARIS 5)
        // ======================
        $headers = [
            'No',
            'Nama Pegawai',
            'Unit Kerja',
            'Tunjangan Kehadiran',
            'Tunjangan Prestasi',
            'Potongan Kehadiran',
            'Potongan Prestasi',
            'Tot. Potongan',
            'Rapel',
            'Diterima',
            'Keterangan / Catatan',
            'Status'
        ];

        $headerRow = 5;
        $col = 'A';

        foreach ($headers as $h) {
            $sheet->setCellValue($col.$headerRow, $h);
            $sheet->getStyle($col.$headerRow)->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        $row = 6;
        $no  = 1;

        foreach ($data as $r) {
            $totalPotongan = (int) $r['potongan_kehadiran'] + (int) $r['potongan_prestasi'];
            $hakBersih = max(
                0,
                ((int) $r['tukin_kehadiran'] - (int) $r['potongan_kehadiran']) +
                ((int) $r['tukin_prestasi'] - (int) $r['potongan_prestasi']) -
                (int) ($r['potongan_lain'] ?? 0)
            );
            $rapel = (int) ($r['rapel'] ?? 0);
            $tukinDiterima = max(0, $hakBersih + $rapel);

            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $r['nama']);
            $sheet->setCellValue("C{$row}", $r['unit']);
            $sheet->setCellValue("D{$row}", $r['tukin_kehadiran']);
            $sheet->setCellValue("E{$row}", $r['tukin_prestasi']);
            $sheet->setCellValue("F{$row}", $r['potongan_kehadiran']);
            $sheet->setCellValue("G{$row}", $r['potongan_prestasi']);
            $sheet->setCellValue("H{$row}", $totalPotongan);
            $sheet->setCellValue("I{$row}", $rapel);
            $sheet->setCellValue("J{$row}", $tukinDiterima);
            $sheet->setCellValue("K{$row}", $r['catatan'] ?? '');
            $sheet->setCellValue("L{$row}", ucfirst($r['status_snapshot']));
            $row++;
        }

        $sheetDasar = $spreadsheet->createSheet();
        $sheetDasar->setTitle('Dasar Perhitungan');

        $judulDasar = 'Rekap Kehadiran Pegawai KPU ' . strtoupper((string) app_setting('kabkota'));
        $sheetDasar->setCellValue('A1', $judulDasar);
        $sheetDasar->setCellValue('A2', 'Periode ' . ($periode['periode_label'] ?? '-'));
        $sheetDasar->mergeCells('A1:N1');
        $sheetDasar->mergeCells('A2:N2');
        $sheetDasar->getStyle('A1')->getFont()->setBold(true)->setSize(13);
        $sheetDasar->getStyle('A2')->getFont()->setBold(true);
        $sheetDasar->getStyle('A1:N2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $headersDasar = [
            'No',
            'Nama Pegawai',
            'Jabatan & Unit',
            'Hari Kerja',
            'Hadir',
            'Cuti',
            'Alpa',
            'SPD Dalam',
            'SPD Luar',
            'Tdk Lengkap',
            'TL',
            'PSW',
            'TL+PSW',
            'Kekurangan LH'
        ];
        $headerDasarRow = 4;
        $col = 'A';
        foreach ($headersDasar as $h) {
            $sheetDasar->setCellValue($col.$headerDasarRow, $h);
            $sheetDasar->getStyle($col.$headerDasarRow)->getFont()->setBold(true);
            $sheetDasar->getStyle($col.$headerDasarRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheetDasar->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        $rowDasar = 5;
        $no = 1;
        foreach ($data as $r) {
            $sheetDasar->setCellValue("A{$rowDasar}", $no++);
            $sheetDasar->setCellValue("B{$rowDasar}", (string) ($r['nama'] ?? '-'));
            $sheetDasar->setCellValue("C{$rowDasar}", (string) (($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')));
            $sheetDasar->setCellValue("D{$rowDasar}", (int) ($r['hari_kerja'] ?? 0));
            $sheetDasar->setCellValue("E{$rowDasar}", (int) ($r['hadir_kantor'] ?? 0));
            $sheetDasar->setCellValue("F{$rowDasar}", (int) ($r['cuti'] ?? 0));
            $sheetDasar->setCellValue("G{$rowDasar}", (int) ($r['alpa'] ?? 0));
            $sheetDasar->setCellValue("H{$rowDasar}", (int) ($r['spd_dalam'] ?? 0));
            $sheetDasar->setCellValue("I{$rowDasar}", (int) ($r['spd_luar'] ?? 0));
            $sheetDasar->setCellValue("J{$rowDasar}", (int) ($r['hari_absen_tidak_lengkap'] ?? 0));
            $sheetDasar->setCellValue("K{$rowDasar}", (int) ($r['hari_tl'] ?? 0));
            $sheetDasar->setCellValue("L{$rowDasar}", (int) ($r['hari_psw'] ?? 0));
            $sheetDasar->setCellValue("M{$rowDasar}", (int) ($r['hari_tl_psw'] ?? 0));
            $sheetDasar->setCellValue("N{$rowDasar}", (int) ($r['kekurangan_lh'] ?? 0));

            foreach (['A','D','E','F','G','H','I','J','K','L','M','N'] as $c) {
                $sheetDasar->getStyle($c.$rowDasar)->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            }

            $rowDasar++;
        }

        $lastDasarRow = max($headerDasarRow, $rowDasar - 1);
        $sheetDasar->getStyle("A{$headerDasarRow}:N{$lastDasarRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN);

        $spreadsheet->setActiveSheetIndex(0);


        $filename = 'Rekap Tukin - '.$periode['periode_label'].'.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    /**
     * 🟨 Generate Rekap Uang Makan SAJA
     * - Wajib sudah ada rekap kehadiran
     */
    public function generateUangMakan(int $periodeId)
    {
        if ($guard = $this->guardPayrollWriteAccess()) {
            return $guard;
        }

        $periodeModel = new PeriodePenggajianModel();
        $periode = $periodeModel->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        if ($periode['status'] === 'dikunci') {
            return redirect()->back()->with('error', 'Periode sudah dikunci');
        }

        $adaKehadiran = (new RekapKehadiranBulananModel())
            ->where('periode_id', $periodeId)
            ->countAllResults();

        if ($adaKehadiran === 0) {
            return redirect()->back()
                ->with('error', 'Generate kehadiran terlebih dahulu');
        }

        $db = db_connect();

        try {
            $db->transBegin();

            $db->table('rekap_uang_makan_bulanan')
                ->where('periode_id', $periodeId)
                ->delete();

            (new RekapUangMakanService($db))
                ->generate($periodeId);

            $db->transCommit();

            return redirect()->back()
                ->with('success', 'Rekap Uang Makan berhasil digenerate');

        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', '[GENERATE UANG MAKAN] '.$e->getMessage());

            return redirect()->back()
                ->with('error', 'Gagal generate rekap uang makan');
        }
    }

    public function rekapUangMakan($periodeId)
    {
        $periode = (new \Modules\Kepegawaian\Models\PeriodePenggajianModel())
            ->find($periodeId);

        if (!$periode) {
            return redirect()->back()->with('error', 'Periode tidak ditemukan');
        }

        $model = new \Modules\Kepegawaian\Models\RekapUangMakanBulananModel();

        $nama   = $this->request->getGet('nama');

        $builder = $model
            ->select('
                rekap_uang_makan_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan,
                rekap_kehadiran_bulanan.hari_kerja,
                pegawai_tunjangan.pajak_persen
            ')
            ->join('pegawai', 'pegawai.id = rekap_uang_makan_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join(
                'rekap_kehadiran_bulanan',
                'rekap_kehadiran_bulanan.periode_id = rekap_uang_makan_bulanan.periode_id AND rekap_kehadiran_bulanan.pegawai_id = rekap_uang_makan_bulanan.pegawai_id',
                'left'
            )
            ->join('pegawai_tunjangan', 'pegawai_tunjangan.pegawai_id = rekap_uang_makan_bulanan.pegawai_id', 'left')
            ->where('rekap_uang_makan_bulanan.periode_id', $periodeId);

        // FILTER (AMAN)
        if (!empty($nama)) {
            $builder->like('pegawai.nama', $nama);
        }

        $rekap = $builder
            ->orderBy('pegawai.nama', 'ASC')
            ->paginate(10, 'uang_makan');

        // LIST PEGAWAI UNTUK PENANDATANGAN
        $pegawaiModel = new \Modules\Kepegawaian\Models\PegawaiModel();
        $pegawaiList = $pegawaiModel
            ->select('id, nama')
            ->where('status', 'aktif')
            ->orderBy('nama', 'ASC')
            ->findAll();

        return view('Modules\Kepegawaian\Views\periode\rekap_uang_makan', [
            'rekap'        => $rekap,
            'pager'        => $model->pager,
            'periodeId'    => $periodeId,
            'periodeLabel' => $periode['periode_label'],
            'pegawaiList' => $pegawaiList,
            'filterNama'   => $nama,
        ]);
    }

    public function koreksiUangMakan($id)
    {
        return redirect()->back()->with('error', 'Fitur koreksi rekap dinonaktifkan.');

        $model = new \Modules\Kepegawaian\Models\RekapUangMakanBulananModel();

        $rekap = $model
            ->select('
                rekap_uang_makan_bulanan.*,
                pegawai.nama
            ')
            ->join('pegawai', 'pegawai.id = rekap_uang_makan_bulanan.pegawai_id')
            ->find($id);

        if (!$rekap) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        if ($rekap['status_snapshot'] === 'final') {
            return redirect()->back()
                ->with('error', 'Data sudah difinalisasi dan tidak dapat dikoreksi');
        }

        return view('Modules\Kepegawaian\Views\periode\koreksi_uang_makan', [
            'rekap' => $rekap
        ]);
    }

    public function simpanKoreksiUangMakan($id)
    {
        return redirect()->back()->with('error', 'Fitur koreksi rekap dinonaktifkan.');

        $model = new \Modules\Kepegawaian\Models\RekapUangMakanBulananModel();

        $hari = (int) $this->request->getPost('hari_dibayar');
        $tarif = (int) $this->request->getPost('tarif_per_hari');

        $total = max(0, $hari * $tarif);

        $model->update($id, [
            'hari_dibayar'   => $hari,
            'total_uang_makan' => $total,
            'catatan'        => $this->request->getPost('catatan'),
            'status_snapshot'=> 'dikoreksi',
        ]);

        return redirect()->back()
            ->with('success', 'Koreksi uang makan berhasil disimpan');
    }

    public function cetakRekapUangMakan(int $periodeId)
    {
        $output = $this->request->getPost('output');

        return $output === 'excel'
            ? $this->xlsRekapUangMakan($periodeId)
            : $this->pdfRekapUangMakan($periodeId);
    }

    public function pdfRekapUangMakan(int $periodeId)
    {
        helper(['Modules\Core\Helpers\text']);

        $periode = (new PeriodePenggajianModel())->find($periodeId);
        if (!$periode) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
        if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
            $jenisKepegawaian = null;
        }
        $jenisKepegawaianLabel = $jenisKepegawaian === null
            ? 'Semua'
            : implode(', ', array_map(static fn($v): string => (string) $v, $jenisKepegawaian));

        $rekapBuilder = (new RekapUangMakanBulananModel())
            ->select('
                rekap_uang_makan_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan,
                rekap_kehadiran_bulanan.hari_kerja,
                pegawai_tunjangan.pajak_persen
            ')
            ->join('pegawai', 'pegawai.id = rekap_uang_makan_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join(
                'rekap_kehadiran_bulanan',
                'rekap_kehadiran_bulanan.periode_id = rekap_uang_makan_bulanan.periode_id AND rekap_kehadiran_bulanan.pegawai_id = rekap_uang_makan_bulanan.pegawai_id',
                'left'
            )
            ->join('pegawai_tunjangan', 'pegawai_tunjangan.pegawai_id = rekap_uang_makan_bulanan.pegawai_id', 'left')
            ->where('rekap_uang_makan_bulanan.periode_id', $periodeId);

        if ($jenisKepegawaian !== null) {
            $rekapBuilder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
        }

        $rekap = $rekapBuilder
            ->orderBy('COALESCE(jabatan.urutan,999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $tanggalCetak    = $this->request->getPost('tanggal_cetak');
        $penandatanganId = $this->request->getPost('penandatangan');

        $penandatangan = null;
        if ($penandatanganId) {
            $penandatangan = (new PegawaiModel())
                ->select('pegawai.nama, pegawai.nip, jabatan.nama AS jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', $penandatanganId)
                ->first();
        }

        // ======================
        // INIT PDF
        // ======================
        $pdf = new PDFWithFooter('L', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetMargins(15, 10, 10);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(true);
        $pdf->AddPage();

        // ======================
        // BODY PDF
        // ======================
        ob_start();
        include ROOTPATH.'modules/Kepegawaian/Views/periode/rekap_uang_makan_pdf.php';
        $html = ob_get_clean();
        $pdf->writeHTML($html, true, false, true, false, '');


        if (ob_get_length()) ob_end_clean();

        $pdf->Output(
            'Rekap Uang Makan - '.$periode['periode_label'].'.pdf',
            'D'
        );
        exit;
    }

    public function xlsRekapUangMakan($periodeId)
    {
        $periode = (new \Modules\Kepegawaian\Models\PeriodePenggajianModel())
            ->find($periodeId);

        $jenisKepegawaian = $this->request->getPost('jenis_kepegawaian');
        if (!is_array($jenisKepegawaian) || empty($jenisKepegawaian)) {
            $jenisKepegawaian = null;
        }
        $jenisKepegawaianLabel = $jenisKepegawaian === null
            ? 'Semua'
            : implode(', ', array_map(static fn($v): string => (string) $v, $jenisKepegawaian));

        $nama   = $this->request->getGet('nama');

        $model = new \Modules\Kepegawaian\Models\RekapUangMakanBulananModel();

        $builder = $model
            ->select('
                rekap_uang_makan_bulanan.*,
                pegawai.nama,
                unit_kerja.nama AS unit,
                jabatan.nama AS jabatan,
                rekap_kehadiran_bulanan.hari_kerja,
                pegawai_tunjangan.pajak_persen
            ')
            ->join('pegawai','pegawai.id = rekap_uang_makan_bulanan.pegawai_id')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja','unit_kerja.id = pegawai.unit_id','left')
            ->join(
                'rekap_kehadiran_bulanan',
                'rekap_kehadiran_bulanan.periode_id = rekap_uang_makan_bulanan.periode_id AND rekap_kehadiran_bulanan.pegawai_id = rekap_uang_makan_bulanan.pegawai_id',
                'left'
            )
            ->join('pegawai_tunjangan', 'pegawai_tunjangan.pegawai_id = rekap_uang_makan_bulanan.pegawai_id', 'left')
            ->where('rekap_uang_makan_bulanan.periode_id',$periodeId);

        if (!empty($nama)) {
            $builder->like('pegawai.nama',$nama);
        }
        if ($jenisKepegawaian !== null) {
            $builder->whereIn('pegawai.jenis_kepegawaian', $jenisKepegawaian);
        }

        $data = $builder
            ->orderBy('COALESCE(jabatan.urutan,999)', 'ASC', false)
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        // ================== SPREADSHEET ==================
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Uang Makan');

        // ======================
        // JUDUL LAPORAN
        // ======================
        $sheet->setCellValue('A1', 'Rekapitulasi Perhitungan Uang Makan');
        $sheet->setCellValue('A2', 'Pegawai Komisi Pemilihan Umum ' . app_setting('kabkota') ?? '');
        $sheet->setCellValue('A3', 'Periode ' . $periode['periode_label']);

        // jumlah kolom = 9 (A–I)
        $lastCol = 'I';

        $sheet->mergeCells("A1:{$lastCol}1");
        $sheet->mergeCells("A2:{$lastCol}2");
        $sheet->mergeCells("A3:{$lastCol}3");
        $sheet->setCellValue('A4', 'Filter Status Kepegawaian: ' . $jenisKepegawaianLabel);
        $sheet->mergeCells("A4:{$lastCol}4");

        // style judul
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:A3')->getFont()->setBold(true);

        $sheet->getStyle('A1:A3')->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // ======================
        // HEADER TABEL (BARIS 6)
        // ======================
        $headers = [
            'No',
            'Nama Pegawai',
            'Hari Kerja',
            'Hari Dibayar',
            'Tarif/Hari',
            'Jumlah',
            'Pajak',
            'Total Terima',
            'Status'
        ];

        $headerRow = 6;
        $col = 'A';

        foreach ($headers as $h) {
            $sheet->setCellValue($col.$headerRow, $h);
            $sheet->getStyle($col.$headerRow)->getFont()->setBold(true);
            $sheet->getColumnDimension($col)->setAutoSize(true);
            $col++;
        }

        // ======================
        // DATA (MULAI BARIS 7)
        // ======================
        $row = 7;
        $no  = 1;

        foreach ($data as $r) {
            $totalBruto = (float) ($r['total_uang_makan'] ?? 0);
            $pajakPersen = (float) ($r['pajak_persen'] ?? 0);
            $pajakNominal = $totalBruto * ($pajakPersen / 100);
            $totalTerima = max(0, $totalBruto - $pajakNominal);

            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", (string) ($r['nama'] ?? '-') . "\n" . (string) (($r['jabatan'] ?? '-') . ' - ' . ($r['unit'] ?? '-')));
            $sheet->setCellValue("C{$row}", (int) ($r['hari_kerja'] ?? 0));
            $sheet->setCellValue("D{$row}", (int) ($r['hari_dibayar'] ?? 0));
            $sheet->setCellValue("E{$row}", (float) ($r['tarif_per_hari'] ?? 0));
            $sheet->setCellValue("F{$row}", $totalBruto);
            $sheet->setCellValue("G{$row}", $pajakNominal . ' (' . number_format($pajakPersen, 2, ',', '.') . '%)');
            $sheet->setCellValue("H{$row}", $totalTerima);
            $sheet->setCellValue("I{$row}", ucfirst((string) ($r['status_snapshot'] ?? '')));
            $sheet->getStyle("B{$row}")->getAlignment()->setWrapText(true);
            $row++;
        }

        $filename = 'Rekap Uang Makan - '.$periode['periode_label'].'.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');

        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }


}
