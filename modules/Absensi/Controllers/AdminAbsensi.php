<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\AbsensiModel;
use Modules\Absensi\Models\JadwalWfaModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Absensi\Models\ShiftModel;
use Modules\Kepegawaian\Models\JabatanModel;
use Modules\Kepegawaian\Models\UnitKerjaModel;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminAbsensi extends BaseController
{
    private const MODE_INTERNET = 'jaringan_internet';
    private const MODE_LOKAL = 'jaringan_lokal';
    protected $absensiModel;
    protected $pegawaiModel;
    protected $shiftModel;
    protected $pengaturanAplikasiModel;
    protected $jadwalWfaModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->shiftModel = new ShiftModel();
        $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
        $this->jadwalWfaModel = new JadwalWfaModel();
    }

    /**
     * Index - tampilan rekap absensi untuk admin
     * Filter: pegawai_id (opsional), tanggal_from, tanggal_to (opsional; default bulan berjalan)
     */
    public function index()
    {
        helper(['tanggal']);

        if (!in_array(session('level'), ['admin', 'operator'])) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        // default periode: awal s.d akhir bulan ini
        $tanggalFrom = $this->request->getGet('tanggal_from') ?? date('Y-m-01');
        $tanggalTo   = $this->request->getGet('tanggal_to') ?? date('Y-m-t');
        $filterPegawai = $this->request->getGet('pegawai_id') ?? '';

        // Rekap 1 baris per pegawai per tanggal (masuk + pulang)
        $builder = $this->absensiModel
            ->select("
                absensi.pegawai_id,
                absensi.tanggal,
                pegawai.nama AS nama_pegawai,
                jabatan.nama AS nama_jabatan,
                unit_kerja.singkatan AS singkatan_unit,
                MAX(shift.nama_shift) AS nama_shift,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.id END) AS masuk_id,
                MIN(CASE WHEN absensi.tipe = 'masuk' THEN absensi.jam END) AS jam_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.menit_telat END) AS menit_telat_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.jarak END) AS jarak_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.selfie END) AS foto_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.status_wajah END) AS status_wajah_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.catatan_khusus END) AS catatan_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN users.nama END) AS created_by_masuk,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.shift_id END) AS shift_id_masuk,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.id END) AS pulang_id,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.jam END) AS jam_pulang,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.menit_pulang_cepat END) AS menit_pulang_cepat,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.jarak END) AS jarak_pulang,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.selfie END) AS foto_pulang,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.status_wajah END) AS status_wajah_pulang,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.catatan_khusus END) AS catatan_pulang,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN users.nama END) AS created_by_pulang,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.shift_id END) AS shift_id_pulang
            ")
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->join('shift', 'shift.id = absensi.shift_id', 'left')
            ->join('users', 'users.id = absensi.created_by', 'left')
            ->where('absensi.tanggal >=', $tanggalFrom)
            ->where('absensi.tanggal <=', $tanggalTo)
            ->groupBy('absensi.pegawai_id, absensi.tanggal')
            ->orderBy('absensi.tanggal', 'DESC')
            ->orderBy('pegawai.nama', 'ASC');

        if (!empty($filterPegawai)) {
            $builder->where('absensi.pegawai_id', (int)$filterPegawai);
        }

        // list pegawai untuk filter dropdown (aktif)
        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, pegawai.status, jabatan.nama AS nama_jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $shiftPegawai = $this->shiftModel
            ->select('shift.id, shift.nama_shift, shift.jam_masuk, shift.jam_pulang')
            ->join('pegawai_shift', 'pegawai_shift.shift_id = shift.id')
            ->groupBy('shift.id')
            ->findAll();

        $pengaturanApp = $this->pengaturanAplikasiModel->find(1);
        $modeAbsensiLokasi = $this->normalizeModeAbsensiLokasi($pengaturanApp['mode_absensi_lokasi'] ?? null);
        $canPersistWfaSchedule = $this->canPersistWfaSchedule();
        $wfaPegawaiIds = [];
        if ($canPersistWfaSchedule) {
            $today = date('Y-m-d');
            $wfaRows = $this->jadwalWfaModel
                ->select('pegawai_id')
                ->where('tanggal_mulai <=', $today)
                ->groupStart()
                    ->where('tanggal_sampai', null)
                    ->orWhere('tanggal_sampai >=', $today)
                ->groupEnd()
                ->groupBy('pegawai_id')
                ->findAll();
            $wfaPegawaiIds = array_map(static fn(array $row): int => (int) ($row['pegawai_id'] ?? 0), $wfaRows);
        }

        $data = [
            'rekap' => $builder->paginate(15, 'rekapabsen'),
            'pager' => $this->absensiModel->pager,
            'tanggal_from' => $tanggalFrom,
            'tanggal_to' => $tanggalTo,
            'pegawaiList' => $pegawaiList,
            'filterPegawai' => $filterPegawai,
            'shiftPegawai' => $shiftPegawai,
            'modeAbsensiLokasi' => $modeAbsensiLokasi,
            'canPersistWfaSchedule' => $canPersistWfaSchedule,
            'wfaPegawaiIds' => $wfaPegawaiIds,
        ];

        return view('Modules\Absensi\Views\admin\rekap_absensi', $data);
    }

    public function updateModeLokasi()
    {
        if (!in_array(session('level'), ['admin', 'super'], true)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $mode = (string) $this->request->getPost('mode_absensi_lokasi');
        $mode = $this->normalizeModeAbsensiLokasi($mode);

        if (!in_array($mode, [self::MODE_INTERNET, self::MODE_LOKAL], true)) {
            return redirect()->back()->with('error', 'Mode absensi tidak valid.');
        }

        $pengaturan = $this->pengaturanAplikasiModel->find(1);
        if (!$pengaturan) {
            return redirect()->back()->with(
                'error',
                'Pengaturan aplikasi belum tersedia. Hubungi administrator.'
            );
        }

        $this->pengaturanAplikasiModel->update(1, [
            'mode_absensi_lokasi' => $mode,
        ]);

        return redirect()->back()->with('success', 'Mode absensi berhasil diperbarui.');
    }

    public function bulkWfa()
    {
        if (!in_array(session('level'), ['admin', 'super'], true)) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        if (!$this->canPersistWfaSchedule()) {
            return redirect()->back()->with('error', 'Tabel jadwal WFA belum tersedia. Jalankan migrasi atau import SQL terlebih dahulu.');
        }

        $action = (string) $this->request->getPost('wfa_action');
        $action = in_array($action, ['enable', 'disable'], true) ? $action : 'enable';
        $applyAll = $this->request->getPost('apply_all') ? true : false;

        $pegawaiIds = $this->request->getPost('pegawai_ids');
        $pegawaiIds = is_array($pegawaiIds) ? $pegawaiIds : [];
        $pegawaiIds = array_values(array_unique(array_filter(array_map(static fn($v): int => (int) $v, $pegawaiIds), static fn($v): bool => $v > 0)));

        $berlakuMulai = trim((string) $this->request->getPost('absensi_berlaku_mulai')) ?: null;
        $berlakuSampai = trim((string) $this->request->getPost('absensi_berlaku_sampai')) ?: null;
        $catatan = trim((string) $this->request->getPost('absensi_catatan'));
        if ($action === 'enable' && $catatan === '') {
            return redirect()->back()->with('error', 'Catatan wajib diisi.');
        }

        $targetPegawaiIds = [];
        if ($applyAll) {
            $targetPegawaiIds = array_map(
                static fn(array $row): int => (int) ($row['id'] ?? 0),
                $this->pegawaiModel->select('id')->where('status', 'aktif')->findAll()
            );
            if ($targetPegawaiIds === []) {
                return redirect()->back()->with('error', 'Tidak ada pegawai aktif untuk diperbarui.');
            }
        } else {
            if ($pegawaiIds === []) {
                return redirect()->back()->with('error', 'Pilih minimal 1 pegawai atau centang "terapkan untuk semua pegawai aktif".');
            }
            $targetPegawaiIds = array_map(
                static fn(array $row): int => (int) ($row['id'] ?? 0),
                $this->pegawaiModel->select('id')->whereIn('id', $pegawaiIds)->findAll()
            );
            if ($targetPegawaiIds === []) {
                return redirect()->back()->with('error', 'Data pegawai yang dipilih tidak ditemukan.');
            }
        }

        $targetCount = count($targetPegawaiIds);
        if ($action === 'enable') {
            $berlakuMulai = $berlakuMulai ?: date('Y-m-d');
            $berlakuSampai = $berlakuSampai ?: $berlakuMulai;
            if ($berlakuMulai > $berlakuSampai) {
                [$berlakuMulai, $berlakuSampai] = [$berlakuSampai, $berlakuMulai];
            }

            $actorId = (int) (session('user_id') ?? 0);
            foreach ($targetPegawaiIds as $pegawaiId) {
                $this->jadwalWfaModel->insert([
                    'pegawai_id' => $pegawaiId,
                    'tanggal_mulai' => $berlakuMulai,
                    'tanggal_sampai' => $berlakuSampai,
                    'catatan' => $catatan,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]);
            }
        } else {
            $this->removeWfaSchedules($targetPegawaiIds, $berlakuMulai, $berlakuSampai);
        }

        $labelAction = $action === 'enable' ? 'WFA diaktifkan' : 'WFA dinonaktifkan';
        return redirect()->back()->with('success', $labelAction . ' untuk ' . $targetCount . ' pegawai.');
    }

    public function wfaIndex()
    {
        helper(['tanggal']);

        if (!$this->canManageWfa()) {
            return redirect()->to('/')->with('error', 'Akses ditolak.');
        }

        $canPersistWfaSchedule = $this->canPersistWfaSchedule();
        $filterPegawai = (int) ($this->request->getGet('pegawai_id') ?? 0);
        $statusFilter = (string) ($this->request->getGet('status') ?? 'semua');
        $statusFilter = in_array($statusFilter, ['aktif', 'akan_datang', 'selesai', 'semua'], true) ? $statusFilter : 'semua';
        $tanggalReferensi = (string) ($this->request->getGet('tanggal_ref') ?? date('Y-m-d'));
        if (strtotime($tanggalReferensi) === false) {
            $tanggalReferensi = date('Y-m-d');
        }

        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, pegawai.status, jabatan.nama AS nama_jabatan')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->where('pegawai.status', 'aktif')
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();

        $rows = [];
        $pager = null;
        if ($canPersistWfaSchedule) {
            $builder = $this->jadwalWfaModel
                ->select('jadwal_wfa.*, pegawai.nama, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit')
                ->join('pegawai', 'pegawai.id = jadwal_wfa.pegawai_id', 'left')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

            if ($filterPegawai > 0) {
                $builder->where('jadwal_wfa.pegawai_id', $filterPegawai);
            }

            if ($statusFilter === 'aktif') {
                $builder->where('jadwal_wfa.tanggal_mulai <=', $tanggalReferensi)
                    ->groupStart()
                        ->where('jadwal_wfa.tanggal_sampai', null)
                        ->orWhere('jadwal_wfa.tanggal_sampai >=', $tanggalReferensi)
                    ->groupEnd();
            } elseif ($statusFilter === 'akan_datang') {
                $builder->where('jadwal_wfa.tanggal_mulai >', $tanggalReferensi);
            } elseif ($statusFilter === 'selesai') {
                $builder->where('jadwal_wfa.tanggal_sampai <', $tanggalReferensi);
            }

            $rows = $builder
                ->orderBy('jadwal_wfa.tanggal_mulai', 'DESC')
                ->orderBy('jadwal_wfa.id', 'DESC')
                ->paginate(20, 'wfa');
            $pager = $this->jadwalWfaModel->pager;

            foreach ($rows as &$row) {
                $mulai = (string) ($row['tanggal_mulai'] ?? '');
                $sampai = (string) ($row['tanggal_sampai'] ?? '');
                if ($mulai !== '' && $mulai > $tanggalReferensi) {
                    $row['status_wfa'] = 'akan_datang';
                } elseif ($sampai !== '' && $sampai < $tanggalReferensi) {
                    $row['status_wfa'] = 'selesai';
                } else {
                    $row['status_wfa'] = 'aktif';
                }
            }
            unset($row);
        }

        return view('Modules\Absensi\Views\admin\wfa_index', [
            'canPersistWfaSchedule' => $canPersistWfaSchedule,
            'pegawaiList' => $pegawaiList,
            'filterPegawai' => $filterPegawai,
            'statusFilter' => $statusFilter,
            'tanggalReferensi' => $tanggalReferensi,
            'wfaRows' => $rows,
            'pager' => $pager,
        ]);
    }

    public function wfaStore()
    {
        if (!$this->canManageWfa()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        if (!$this->canPersistWfaSchedule()) {
            return redirect()->back()->with('error', 'Tabel jadwal WFA belum tersedia.');
        }

        $pegawaiIds = $this->request->getPost('pegawai_ids');
        $pegawaiIds = is_array($pegawaiIds) ? $pegawaiIds : [];
        $pegawaiIds = array_values(array_unique(array_filter(array_map('intval', $pegawaiIds), static fn(int $id): bool => $id > 0)));

        $tanggalMulai = trim((string) $this->request->getPost('tanggal_mulai'));
        $tanggalSampai = trim((string) $this->request->getPost('tanggal_sampai'));
        $catatan = trim((string) $this->request->getPost('catatan'));

        if ($pegawaiIds === [] || strtotime($tanggalMulai) === false) {
            return redirect()->back()->with('error', 'Pegawai dan tanggal mulai wajib diisi.');
        }

        if ($tanggalSampai === '') {
            $tanggalSampai = $tanggalMulai;
        }

        if (strtotime($tanggalSampai) === false) {
            return redirect()->back()->with('error', 'Tanggal sampai tidak valid.');
        }

        if ($tanggalMulai > $tanggalSampai) {
            [$tanggalMulai, $tanggalSampai] = [$tanggalSampai, $tanggalMulai];
        }

        $actorId = (int) (session('user_id') ?? 0);
        foreach ($pegawaiIds as $pegawaiId) {
            if (!$this->pegawaiModel->find($pegawaiId)) {
                continue;
            }

            $this->jadwalWfaModel->insert([
                'pegawai_id' => $pegawaiId,
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_sampai' => $tanggalSampai,
                'catatan' => $catatan !== '' ? $catatan : null,
                'created_by' => $actorId,
                'updated_by' => $actorId,
            ]);
        }

        return redirect()->to(site_url('admin/absensi/wfa'))->with('success', 'Jadwal WFA berhasil ditambahkan.');
    }

    public function wfaDelete($id)
    {
        if (!$this->canManageWfa()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        if (!$this->canPersistWfaSchedule()) {
            return redirect()->back()->with('error', 'Tabel jadwal WFA belum tersedia.');
        }

        $existing = $this->jadwalWfaModel->find((int) $id);
        if (!$existing) {
            return redirect()->back()->with('error', 'Jadwal WFA tidak ditemukan.');
        }

        $this->jadwalWfaModel->delete((int) $id);

        return redirect()->to(site_url('admin/absensi/wfa'))->with('success', 'Jadwal WFA berhasil dihapus.');
    }

    private function normalizeModeAbsensiLokasi(?string $mode): string
    {
        if ($mode === 'online') {
            return self::MODE_INTERNET;
        }

        if ($mode === 'offline') {
            return self::MODE_LOKAL;
        }

        if (in_array($mode, [self::MODE_INTERNET, self::MODE_LOKAL], true)) {
            return $mode;
        }

        return self::MODE_INTERNET;
    }

    private function canPersistWfaSchedule(): bool
    {
        $db = \Config\Database::connect();
        return $db->tableExists('jadwal_wfa');
    }

    private function canManageWfa(): bool
    {
        return in_array((string) session('level'), ['admin', 'super'], true);
    }

    private function removeWfaSchedules(array $pegawaiIds, ?string $tanggalMulai, ?string $tanggalSampai): void
    {
        if ($pegawaiIds === []) {
            return;
        }

        if ($tanggalMulai === null && $tanggalSampai === null) {
            $this->jadwalWfaModel->whereIn('pegawai_id', $pegawaiIds)->delete();
            return;
        }

        $tanggalMulai = $tanggalMulai ?: $tanggalSampai;
        $tanggalSampai = $tanggalSampai ?: $tanggalMulai;
        if ($tanggalMulai > $tanggalSampai) {
            [$tanggalMulai, $tanggalSampai] = [$tanggalSampai, $tanggalMulai];
        }

        $rows = $this->jadwalWfaModel
            ->whereIn('pegawai_id', $pegawaiIds)
            ->where('tanggal_mulai <=', $tanggalSampai)
            ->groupStart()
                ->where('tanggal_sampai', null)
                ->orWhere('tanggal_sampai >=', $tanggalMulai)
            ->groupEnd()
            ->findAll();

        $actorId = (int) (session('user_id') ?? 0);
        foreach ($rows as $row) {
            $rowMulai = (string) ($row['tanggal_mulai'] ?? '');
            $rowSampai = (string) ($row['tanggal_sampai'] ?? $rowMulai);
            if ($rowSampai === '') {
                $rowSampai = $rowMulai;
            }

            if ($tanggalMulai <= $rowMulai && $tanggalSampai >= $rowSampai) {
                $this->jadwalWfaModel->delete((int) $row['id']);
                continue;
            }

            if ($tanggalMulai > $rowMulai && $tanggalSampai < $rowSampai) {
                $this->jadwalWfaModel->update((int) $row['id'], [
                    'tanggal_sampai' => date('Y-m-d', strtotime($tanggalMulai . ' -1 day')),
                    'updated_by' => $actorId,
                ]);

                $this->jadwalWfaModel->insert([
                    'pegawai_id' => (int) ($row['pegawai_id'] ?? 0),
                    'tanggal_mulai' => date('Y-m-d', strtotime($tanggalSampai . ' +1 day')),
                    'tanggal_sampai' => $rowSampai,
                    'catatan' => $row['catatan'] ?? null,
                    'created_by' => $actorId,
                    'updated_by' => $actorId,
                ]);
                continue;
            }

            if ($tanggalMulai <= $rowMulai && $tanggalSampai < $rowSampai) {
                $this->jadwalWfaModel->update((int) $row['id'], [
                    'tanggal_mulai' => date('Y-m-d', strtotime($tanggalSampai . ' +1 day')),
                    'updated_by' => $actorId,
                ]);
                continue;
            }

            if ($tanggalMulai > $rowMulai && $tanggalSampai >= $rowSampai) {
                $this->jadwalWfaModel->update((int) $row['id'], [
                    'tanggal_sampai' => date('Y-m-d', strtotime($tanggalMulai . ' -1 day')),
                    'updated_by' => $actorId,
                ]);
            }
        }
    }

    
    public function create()
    {
        if (!in_array(session('level'), ['admin'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Akses ditolak.'
            ]);
        }

        // ================================
        // Ambil input
        // ================================
        $pegawaiId = $this->request->getPost('pegawai_id');
        $tanggal   = $this->request->getPost('tanggal');
        $jam       = $this->request->getPost('jam');
        $tipe      = $this->request->getPost('tipe'); // masuk / pulang
        $catatan   = trim((string) $this->request->getPost('catatan_khusus'));
        $shiftId   = $this->request->getPost('shift_id');
        $file      = $this->request->getFile('selfie');

        if (!$pegawaiId || !$tanggal || !$jam || !$tipe || !$shiftId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Semua field wajib diisi.'
            ]);
        }

        if ($catatan === '') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Catatan khusus wajib diisi.'
            ]);
        }

        // ================================
        // Validasi upload bukti finger
        // ================================
        if (!$file || !$file->isValid()) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Bukti finger wajib diunggah.'
            ]);
        }

        if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'File harus berupa gambar JPG atau PNG.'
            ]);
        }

        // ================================
        // Ambil shift (berdasarkan pilihan admin)
        // ================================
        $shift = $this->shiftModel->find($shiftId);
        if (!$shift) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Shift tidak valid.'
            ]);
        }

        // ================================
        // Cek pegawai
        // ================================
        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Pegawai tidak ditemukan.'
            ]);
        }

        // ================================
        // Ambil unit kerja (koordinat wajib)
        // ================================
        $unit = (new \Modules\Kepegawaian\Models\UnitKerjaModel())
            ->find($pegawai['unit_id']);

        if (!$unit || !$unit['latitude'] || !$unit['longitude']) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Lokasi unit kerja pegawai belum diatur.'
            ]);
        }

        // ================================
        // Validasi tanggal shift (lintas hari)
        // ================================
        $tanggalMasuk  = $tanggal;
        $tanggalPulang = $tanggal;

        if ($shift['lintas_hari']) {
            $tanggalPulang = date('Y-m-d', strtotime($tanggalMasuk . ' +1 day'));
        }

        if ($tipe === 'masuk' && $tanggal !== $tanggalMasuk) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Tanggal tidak sesuai shift (absen masuk).'
            ]);
        }

        if ($tipe === 'pulang' && $tanggal !== $tanggalPulang) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Tanggal tidak sesuai shift (absen pulang).'
            ]);
        }

        // ================================
        // Cek duplikasi absen
        // ================================
        $existing = $this->absensiModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', $tanggal)
            ->where('tipe', $tipe)
            ->first();

        if ($existing) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Sudah ada absen ' . $tipe . ' pada tanggal ini.'
            ]);
        }

        // ================================
        // Hitung telat / pulang cepat
        // ================================
        $menitTelat = null;
        $menitPulangCepat = null;

        if ($tipe === 'masuk') {
            $menitTelat = max(0, (int) (
                (strtotime("$tanggalMasuk $jam") -
                strtotime("$tanggalMasuk {$shift['jam_masuk']}")) / 60
            ));
        }

        if ($tipe === 'pulang') {
            $menitPulangCepat = max(0, (int) (
                (strtotime("$tanggalPulang {$shift['jam_pulang']}") -
                strtotime("$tanggal $jam")) / 60
            ));
        }

        // ================================
        // Simpan file bukti finger (pakai kolom selfie)
        // ================================
        $path = 'uploads/absensi/' . $pegawaiId . '/' . date('Y') . '/' . date('m');
        if (!is_dir(FCPATH . $path)) {
            mkdir(FCPATH . $path, 0777, true);
        }

        $namaFile = $file->getRandomName();
        $file->move(FCPATH . $path, $namaFile);
        $selfiePath = $path . '/' . $namaFile;

        // ================================
        // Simpan absensi
        // ================================
        $this->absensiModel->insert([
            'pegawai_id' => $pegawaiId,
            'tanggal' => $tanggal,
            'jam' => $jam,
            'tipe' => $tipe,
            'shift_id' => $shiftId,

            'lokasi_lat' => $unit['latitude'],
            'lokasi_lng' => $unit['longitude'],
            'jarak' => 0,

            'selfie' => $selfiePath,
            'device_id' => null,
            'status_wajah' => 'manual',

            'menit_telat' => $menitTelat,
            'status_telat' => $menitTelat > 0 ? 'telat' : 'tepat',

            'menit_pulang_cepat' => $menitPulangCepat,
            'status_pulang_cepat' => $menitPulangCepat > 0 ? 'pulang_cepat' : 'tepat',

            'catatan_khusus' => $catatan,
            'created_by' => (int) (session('user_id') ?? 0),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Absen manual berhasil ditambahkan.'
        ]);
    }

    public function updateManual()
    {
        if (!in_array(session('level'), ['admin'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Akses ditolak.'
            ]);
        }

        $id = (int) $this->request->getPost('id');
        $tanggal   = $this->request->getPost('tanggal');
        $jam       = $this->request->getPost('jam');
        $tipe      = $this->request->getPost('tipe');
        $catatan   = trim((string) $this->request->getPost('catatan_khusus'));
        $shiftId   = $this->request->getPost('shift_id');
        $file      = $this->request->getFile('selfie');

        if ($id <= 0 || !$tanggal || !$jam || !$tipe || !$shiftId) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Semua field wajib diisi.'
            ]);
        }

        if ($catatan === '') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Catatan khusus wajib diisi.'
            ]);
        }

        $existing = $this->absensiModel->find($id);
        if (!$existing || ($existing['status_wajah'] ?? '') !== 'manual') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Data absensi manual tidak ditemukan.'
            ]);
        }

        $pegawaiId = (int) ($existing['pegawai_id'] ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Pegawai tidak valid.'
            ]);
        }

        $shift = $this->shiftModel->find($shiftId);
        if (!$shift) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Shift tidak valid.'
            ]);
        }

        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Pegawai tidak ditemukan.'
            ]);
        }

        $unit = (new \Modules\Kepegawaian\Models\UnitKerjaModel())
            ->find($pegawai['unit_id']);

        if (!$unit || !$unit['latitude'] || !$unit['longitude']) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Lokasi unit kerja pegawai belum diatur.'
            ]);
        }

        $tanggalMasuk  = $tanggal;
        $tanggalPulang = $tanggal;

        if ($shift['lintas_hari']) {
            $tanggalPulang = date('Y-m-d', strtotime($tanggalMasuk . ' +1 day'));
        }

        if ($tipe === 'masuk' && $tanggal !== $tanggalMasuk) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Tanggal tidak sesuai shift (absen masuk).'
            ]);
        }

        if ($tipe === 'pulang' && $tanggal !== $tanggalPulang) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Tanggal tidak sesuai shift (absen pulang).'
            ]);
        }

        $duplicate = $this->absensiModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', $tanggal)
            ->where('tipe', $tipe)
            ->where('id !=', $id)
            ->first();

        if ($duplicate) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Sudah ada absen ' . $tipe . ' pada tanggal ini.'
            ]);
        }

        $menitTelat = null;
        $menitPulangCepat = null;

        if ($tipe === 'masuk') {
            $menitTelat = max(0, (int) (
                (strtotime("$tanggalMasuk $jam") -
                strtotime("$tanggalMasuk {$shift['jam_masuk']}")) / 60
            ));
        }

        if ($tipe === 'pulang') {
            $menitPulangCepat = max(0, (int) (
                (strtotime("$tanggalPulang {$shift['jam_pulang']}") -
                strtotime("$tanggal $jam")) / 60
            ));
        }

        $selfiePath = $existing['selfie'] ?? null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png'])) {
                return $this->response->setJSON([
                    'status' => false,
                    'message' => 'File harus berupa gambar JPG atau PNG.'
                ]);
            }

            $path = 'uploads/absensi/' . $pegawaiId . '/' . date('Y', strtotime($tanggal)) . '/' . date('m', strtotime($tanggal));
            if (!is_dir(FCPATH . $path)) {
                mkdir(FCPATH . $path, 0777, true);
            }

            $namaFile = $file->getRandomName();
            $file->move(FCPATH . $path, $namaFile);
            $selfiePath = $path . '/' . $namaFile;
        }

        $this->absensiModel->update($id, [
            'tanggal' => $tanggal,
            'jam' => $jam,
            'tipe' => $tipe,
            'shift_id' => $shiftId,
            'lokasi_lat' => $unit['latitude'],
            'lokasi_lng' => $unit['longitude'],
            'jarak' => 0,
            'selfie' => $selfiePath,
            'status_wajah' => 'manual',
            'menit_telat' => $menitTelat,
            'status_telat' => $menitTelat > 0 ? 'telat' : 'tepat',
            'menit_pulang_cepat' => $menitPulangCepat,
            'status_pulang_cepat' => $menitPulangCepat > 0 ? 'pulang_cepat' : 'tepat',
            'catatan_khusus' => $catatan,
        ]);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Absen manual berhasil diperbarui.'
        ]);
    }

    public function deleteManual()
    {
        if (!in_array(session('level'), ['admin'])) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Akses ditolak.'
            ]);
        }

        $id = (int) $this->request->getPost('id');
        if ($id <= 0) {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Data tidak valid.'
            ]);
        }

        $existing = $this->absensiModel->find($id);
        if (!$existing || ($existing['status_wajah'] ?? '') !== 'manual') {
            return $this->response->setJSON([
                'status' => false,
                'message' => 'Data absensi manual tidak ditemukan.'
            ]);
        }

        $this->absensiModel->delete($id);

        return $this->response->setJSON([
            'status' => true,
            'message' => 'Absen manual berhasil dihapus.'
        ]);
    }



    /**
     * Cetak PDF rekap absensi.
     * POST params: pegawai_id ('' or 'all' or id), tanggal_from, tanggal_to, tanggal_ttd
     * Output: PDF, setiap pegawai di halaman baru.
     */
    public function cetakPDF()
    {
        helper(['tanggal']);

        $input = $this->request->getPost();
        $pegawaiId = $input['pegawai_id'] ?? 'all';
        $tanggalFrom = $input['tanggal_from'] ?? null;
        $tanggalTo = $input['tanggal_to'] ?? null;
        $tanggalTtd = $input['tanggal_ttd'] ?? date('Y-m-d');
        $penandatanganId = $input['penandatangan'] ?? null;
        $output = strtolower((string) ($input['output'] ?? 'pdf'));

        if (!$tanggalFrom || !$tanggalTo) {
            return redirect()->back()->with('error', 'Periode tanggal harus diisi.');
        }

        $pegawaiList = $this->getPegawaiCetakList($pegawaiId);

        if (empty($pegawaiList)) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan.');
        }

        [$tanggalFromCetak, $tanggalToCetak] = $this->resolveCetakRangeBulanan($tanggalFrom, $tanggalTo);

        $penandatangan = null;
        if (!empty($penandatanganId)) {
            $penandatangan = $this->pegawaiModel
                ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.berkas_tanda_tangan, jabatan.nama AS nama_jabatan')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->where('pegawai.id', (int) $penandatanganId)
                ->first();
        }

        if ($output === 'excel') {
            return $this->cetakExcel($pegawaiList, $tanggalFromCetak, $tanggalToCetak, $tanggalTtd, $penandatangan);
        }

        // inisialisasi TCPDF
        $pengaturanApp = $this->pengaturanAplikasiModel->find(1);

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Doku');
        $pdf->SetAuthor('Doku');
        $pdf->SetTitle('Rekap Absensi');
        $pdf->SetMargins(15, 10, 15);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);

        foreach ($pegawaiList as $peg) {
            $rows = $this->buildCetakRowsForPegawai((int) $peg['id'], $tanggalFromCetak, $tanggalToCetak);

            // new page per pegawai
            $pdf->AddPage();

            $data = [
                'pegawai' => $peg,
                'absensiRows' => $rows,
                'periode_from' => $tanggalFromCetak,
                'periode_to' => $tanggalToCetak,
                'tanggal_ttd' => $tanggalTtd,
                'kota' => $pengaturanApp['nama_kota'] ?? 'Cilacap',
                'penandatangan' => $penandatangan,
            ];

            $html = view('Modules\Absensi\Views\cetak_absensi', $data);
            $pdf->writeHTML($html, true, false, true, false, '');
        }

        $filename = 'rekap_absensi_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }

    private function getPegawaiCetakList($pegawaiId): array
    {
        $builder = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.berkas_tanda_tangan, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit, unit_kerja.nama AS nama_unit')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

        if ($pegawaiId === 'all' || $pegawaiId === '' || $pegawaiId === null) {
            return $builder
                ->where('pegawai.status', 'aktif')
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll();
        }

        $row = $builder
            ->where('pegawai.id', (int) $pegawaiId)
            ->first();

        return $row ? [$row] : [];
    }

    private function getAbsensiRowsForPegawai(int $pegawaiId, string $tanggalFrom, string $tanggalTo): array
    {
        return $this->absensiModel
            ->select('absensi.*, shift.nama_shift')
            ->join('shift', 'shift.id = absensi.shift_id', 'left')
            ->where('absensi.pegawai_id', $pegawaiId)
            ->where('absensi.tanggal >=', $tanggalFrom)
            ->where('absensi.tanggal <=', $tanggalTo)
            ->orderBy('absensi.tanggal', 'ASC')
            ->orderBy('absensi.jam', 'ASC')
            ->findAll();
    }

    private function resolveCetakRangeBulanan(string $tanggalFrom, string $tanggalTo): array
    {
        $base = strtotime($tanggalFrom ?: $tanggalTo);
        if ($base === false) {
            $base = time();
        }

        $bulanRef = date('Y-m', $base);
        $rangeFrom = $bulanRef . '-01';
        $rangeTo = date('Y-m-t', $base);
        $today = date('Y-m-d');

        if (date('Y-m') === $bulanRef && $rangeTo > $today) {
            $rangeTo = $today;
        }

        if ($rangeTo < $rangeFrom) {
            $rangeTo = $rangeFrom;
        }

        return [$rangeFrom, $rangeTo];
    }

    private function buildCetakRowsForPegawai(int $pegawaiId, string $tanggalFrom, string $tanggalTo): array
    {
        $hariLiburRows = (new \Modules\Kepegawaian\Models\HariLiburModel())
            ->select('tanggal, keterangan')
            ->where('tanggal >=', $tanggalFrom)
            ->where('tanggal <=', $tanggalTo)
            ->findAll();
        $hariLiburMap = [];
        foreach ($hariLiburRows as $row) {
            $tanggal = $row['tanggal'] ?? null;
            if (!$tanggal) {
                continue;
            }
            $hariLiburMap[$tanggal] = trim((string) ($row['keterangan'] ?? ''));
        }

        $rawRows = $this->getAbsensiRowsForPegawai($pegawaiId, $tanggalFrom, $tanggalTo);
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

        while ($cur <= $end) {
            $tgl = date('Y-m-d', $cur);
            $masuk = $rowsByDate[$tgl]['masuk'] ?? null;
            $pulang = $rowsByDate[$tgl]['pulang'] ?? null;
            $shiftRow = $this->shiftModel->resolveShift($pegawaiId, $tgl);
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

    private function cetakExcel(array $pegawaiList, string $tanggalFrom, string $tanggalTo, string $tanggalTtd, ?array $penandatangan)
    {
        helper(['tanggal']);

        $spreadsheet = new Spreadsheet();
        $spreadsheet->removeSheetByIndex(0);

        foreach ($pegawaiList as $idx => $peg) {
            $sheet = $spreadsheet->createSheet($idx);
            $rows = $this->getAbsensiRowsForPegawai((int) $peg['id'], $tanggalFrom, $tanggalTo);
            $tableStartCol = 'A';
            $tableEndCol = 'J';
            $signStartCol = 'H';
            $signEndCol = 'J';

            $title = mb_substr((string) ($peg['nama'] ?? ('Pegawai ' . ($idx + 1))), 0, 28);
            $safeTitle = preg_replace('/[\\\\\\/?*\\[\\]:]/', '-', $title);
            $sheet->setTitle($safeTitle ?: ('Pegawai ' . ($idx + 1)));

            $sheet->setCellValue("{$tableStartCol}1", 'ABSENSI PEGAWAI');
            $sheet->mergeCells("{$tableStartCol}1:{$tableEndCol}1");
            $sheet->getStyle("{$tableStartCol}1:{$tableEndCol}1")->applyFromArray([
                'font' => ['bold' => true, 'size' => 15],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);
            $sheet->getRowDimension(1)->setRowHeight(30);

            $sheet->setCellValue('A3', 'Nama');
            $sheet->setCellValue('C3', ':');
            $sheet->setCellValue('D3', $peg['nama'] ?? '-');
            $sheet->setCellValue('A4', 'NIP');
            $sheet->setCellValue('C4', ':');
            $sheet->setCellValueExplicit('D4', (string) ($peg['nip'] ?? '-'), DataType::TYPE_STRING);
            $sheet->setCellValue('A5', 'Jabatan');
            $sheet->setCellValue('C5', ':');
            $sheet->setCellValue('D5', $peg['nama_jabatan'] ?? '-');
            $sheet->setCellValue('A6', 'Unit Kerja');
            $sheet->setCellValue('C6', ':');
            $sheet->setCellValue('D6', $peg['nama_unit'] ?? ($peg['singkatan_unit'] ?? '-'));
            $sheet->setCellValue('A7', 'Periode');
            $sheet->setCellValue('C7', ':');
            $sheet->setCellValue('D7', formatTanggalIndonesia($tanggalFrom) . ' s.d ' . formatTanggalIndonesia($tanggalTo));
            $sheet->mergeCells('A3:B3');
            $sheet->mergeCells('A4:B4');
            $sheet->mergeCells('A5:B5');
            $sheet->mergeCells('A6:B6');
            $sheet->mergeCells('A7:B7');
            $sheet->mergeCells("D3:{$tableEndCol}3");
            $sheet->mergeCells("D4:{$tableEndCol}4");
            $sheet->mergeCells("D5:{$tableEndCol}5");
            $sheet->mergeCells("D6:{$tableEndCol}6");
            $sheet->mergeCells("D7:{$tableEndCol}7");
            $sheet->getStyle('A3:A7')->getFont()->setBold(true);
            $sheet->getStyle('D3')->getFont()->setBold(true);

            $sheet->setCellValue('A9', 'No');
            $sheet->setCellValue('B9', 'Hari, Tanggal');
            $sheet->setCellValue('E9', 'Tipe');
            $sheet->setCellValue('F9', 'Jam');
            $sheet->setCellValue('G9', 'Shift');
            $sheet->setCellValue('H9', "Terlambat\n(menit)");
            $sheet->setCellValue('I9', "Pulang Awal\n(menit)");
            $sheet->setCellValue('J9', 'Jarak (m)');
            $sheet->mergeCells('B9:D9');
            $sheet->getStyle("{$tableStartCol}9:{$tableEndCol}9")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '000000']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '5B8CCB'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ]);
            $sheet->getRowDimension(9)->setRowHeight(42);

            $rowNo = 10;
            if (!empty($rows)) {
                foreach ($rows as $i => $r) {
                    $sheet->setCellValue("A{$rowNo}", $i + 1);
                    $sheet->setCellValue("B{$rowNo}", hari_tanggal($r['tanggal']));
                    $sheet->setCellValue("E{$rowNo}", $r['tipe']);
                    $sheet->setCellValue("F{$rowNo}", $r['jam']);
                    $sheet->setCellValue("G{$rowNo}", $r['nama_shift'] ?? '-');
                    $sheet->setCellValue("H{$rowNo}", $r['menit_telat'] !== null ? (int) $r['menit_telat'] : '-');
                    $sheet->setCellValue("I{$rowNo}", $r['menit_pulang_cepat'] !== null ? (int) $r['menit_pulang_cepat'] : '-');
                    $sheet->setCellValue("J{$rowNo}", $r['jarak'] !== null ? (int) $r['jarak'] : '-');
                    $sheet->mergeCells("B{$rowNo}:D{$rowNo}");
                    $rowNo++;
                }
            } else {
                $sheet->setCellValue("A{$rowNo}", 'Tidak ada data pada periode ini.');
                $sheet->mergeCells("A{$rowNo}:J{$rowNo}");
                $rowNo++;
            }

            $lastDataRow = max(10, $rowNo - 1);
            $sheet->getStyle("{$tableStartCol}9:{$tableEndCol}{$lastDataRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ]);
            $sheet->getStyle("A10:A{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E10:F{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H10:J{$lastDataRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

            $footerStart = $rowNo + 2;
            $pengaturanApp = $this->pengaturanAplikasiModel->find(1);
            $kota = $pengaturanApp['nama_kota'] ?? 'Cilacap';
            $sheet->mergeCells("{$signStartCol}{$footerStart}:{$signEndCol}{$footerStart}");
            $sheet->setCellValue("{$signStartCol}{$footerStart}", "{$kota}, " . formatTanggalIndonesia($tanggalTtd));
            $sheet->getStyle("{$signStartCol}{$footerStart}:{$signEndCol}{$footerStart}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            if ($penandatangan) {
                $sheet->mergeCells("{$signStartCol}" . ($footerStart + 2) . ":{$signEndCol}" . ($footerStart + 2));
                $sheet->mergeCells("{$signStartCol}" . ($footerStart + 5) . ":{$signEndCol}" . ($footerStart + 5));
                $sheet->mergeCells("{$signStartCol}" . ($footerStart + 6) . ":{$signEndCol}" . ($footerStart + 6));
                $sheet->setCellValue("{$signStartCol}" . ($footerStart + 2), $penandatangan['nama_jabatan'] ?? '');
                $sheet->setCellValue("{$signStartCol}" . ($footerStart + 5), $penandatangan['nama'] ?? '');
                $sheet->setCellValue("{$signStartCol}" . ($footerStart + 6), !empty($penandatangan['nip']) ? 'NIP. ' . $penandatangan['nip'] : '');
                $sheet->getStyle("{$signStartCol}" . ($footerStart + 2) . ":{$signEndCol}" . ($footerStart + 6))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle("{$signStartCol}" . ($footerStart + 5))->getFont()->setBold(true);
            }

            $sheet->getColumnDimension('A')->setWidth(6);
            $sheet->getColumnDimension('B')->setWidth(14);
            $sheet->getColumnDimension('C')->setWidth(2.5);
            $sheet->getColumnDimension('D')->setWidth(18);
            $sheet->getColumnDimension('E')->setWidth(12);
            $sheet->getColumnDimension('F')->setWidth(12);
            $sheet->getColumnDimension('G')->setWidth(22);
            $sheet->getColumnDimension('H')->setWidth(15);
            $sheet->getColumnDimension('I')->setWidth(15);
            $sheet->getColumnDimension('J')->setWidth(12);

            $sheet->freezePane('A10');
        }

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'rekap_absensi_' . date('Ymd_His') . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody((function () use ($spreadsheet) {
                ob_start();
                (new Xlsx($spreadsheet))->save('php://output');
                return (string) ob_get_clean();
            })());
    }
}
