<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\UnitKerjaModel;
use Modules\Kepegawaian\Models\LaporanHarianModel;
use Modules\Kepegawaian\Models\CutiModel;
use Modules\Kepegawaian\Models\HariLiburModel;
use Modules\Kepegawaian\Services\KepatuhanLaporanService;
use Modules\Absensi\Models\DeviceModel;
use Modules\Absensi\Models\ShiftModel;
use Modules\Absensi\Models\AbsensiModel;
use Modules\Absensi\Models\JadwalWfaModel;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;
use Modules\JadwalPiket\Models\JadwalPiketModel;

class AbsensiController extends BaseController
{
    protected $pegawaiModel;
    protected $unitKerjaModel;
    protected $deviceModel;
    protected $shiftModel;
    protected $absensiModel;
    protected $jadwalWfaModel;
    protected $pengaturanAplikasiModel;
    protected $kepatuhanLaporanService;
    protected $jadwalPiketModel;
    private const MODE_INTERNET = 'jaringan_internet';
    private const MODE_LOKAL = 'jaringan_lokal';
    private const BYPASS_DEVICE_VALIDATION = false; // mode normal (darurat nonaktif)

    public function __construct()
    {
        $this->pegawaiModel    = new PegawaiModel();
        $this->unitKerjaModel  = new UnitKerjaModel();
        $this->deviceModel     = new DeviceModel();
        $this->shiftModel      = new ShiftModel();
        $this->absensiModel    = new AbsensiModel();
        $this->jadwalWfaModel  = new JadwalWfaModel();
        $this->laporanModel    = new LaporanHarianModel();
        $this->pengaturanAplikasiModel = new PengaturanAplikasiModel();
        $this->kepatuhanLaporanService = new KepatuhanLaporanService();
        $this->jadwalPiketModel = new JadwalPiketModel();

    }

    public function index()
    {

        $pegawaiId = session()->get('pegawai_id');

        if (!$pegawaiId) {
            return redirect()->to('/login')->with('error', 'Silakan login kembali.');
        }

        $pegawai = $this->pegawaiModel->find($pegawaiId);

        // ------ CEK UNIT KERJA -------
        $unit = null;
        $errorUnit = "";

        if (!$pegawai['unit_id']) {
            $errorUnit = "Unit kerja belum diset.";
        } else {
            $unit = $this->unitKerjaModel->find($pegawai['unit_id']);
            $policy = $this->resolvePegawaiAbsensiPolicy($pegawai, $unit);

            if (!$unit) {
                $errorUnit = "Unit kerja tidak ditemukan.";
            } elseif (!$policy['is_bebas_radius'] && (!$unit['latitude'] || !$unit['longitude'])) {
                $errorUnit = "Lokasi unit kerja belum memiliki koordinat.";
            }
        }

        // ------- CEK DEVICE -------
        $currentDevice = $this->request->getUserAgent()->getBrowser();
        $deviceId = $this->request->getVar("device_id");
        $localDeviceId = $this->deviceModel->where("pegawai_id", $pegawaiId)->first();
        $device = $this->deviceModel->where("pegawai_id", $pegawaiId)->first();

        // ------- CEK FOTO WAJAH -------
        $fotoWajahAda = !empty($pegawai['foto_wajah']);

        // ------- SHIFT -------
        $shiftToday = $this->shiftModel->getShiftToday($pegawaiId);

        // ------- ABSEN HARI INI -------
        $absenHariIni = $this->absensiModel->getHariIni($pegawaiId);

        $adaMasuk = false;
        $adaPulang = false;

        $jamMasuk = null;
        $jamPulang = null;

        foreach ($absenHariIni as $a) {
            if ($a['tipe'] == 'masuk') {
                $adaMasuk = true;
                $jamMasuk = $a['jam'];
            }
            if ($a['tipe'] == 'pulang') {
                $adaPulang = true;
                $jamPulang = $a['jam'];
            }
        }

        // ====================================================================================
        // PERHITUNGAN PULANG SEHARUSNYA (Menggunakan toleransi)
        // ====================================================================================

        $jamPulangSeharusnya = null;

        if ($shiftToday) {

            $jamPulangSeharusnya = $shiftToday['jam_pulang'];

            if ($adaMasuk && $jamMasuk) {

                $jamMasukActual = strtotime($jamMasuk);
                $jamMasukShift  = strtotime($shiftToday['jam_masuk']);

                if ($jamMasukActual > $jamMasukShift) {

                    $menitTelat = floor(($jamMasukActual - $jamMasukShift) / 60);

                    $toleransiMasuk = (int) ($shiftToday['toleransi_masuk'] ?? 0);

                    if ($menitTelat <= $toleransiMasuk) {

                        // Masih dalam toleransi → wajib mengganti
                        $jamPulangSeharusnya = date(
                            "H:i",
                            strtotime($shiftToday['jam_pulang'] . " +{$menitTelat} minutes")
                        );

                    } else {

                        // Lewat toleransi → tidak ada penggantian
                        $jamPulangSeharusnya = $shiftToday['jam_pulang'];
                    }
                }
            }
        }

        // ------- LAPORAN HARI INI -------
        $laporanHariIni = $this->laporanModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', date('Y-m-d'))
            ->first();

        $filterBulan = $this->request->getGet('bulan') ?? date('Y-m');
        if (!preg_match('/^\d{4}\-\d{2}$/', (string) $filterBulan) || strtotime($filterBulan . '-01') === false) {
            $filterBulan = date('Y-m');
        }

        $periodeAwal = $filterBulan . '-01';
        $periodeAkhirBulan = date('Y-m-t', strtotime($periodeAwal));
        $hariIni = date('Y-m-d');
        $periodeAkhir = ($periodeAkhirBulan <= $hariIni) ? $periodeAkhirBulan : $hariIni;

        $riwayatWaktuAbsensi = [];
        if ($periodeAwal <= $periodeAkhir) {
            $riwayatWaktuAbsensi = $this->buildRiwayatWaktuAbsensiBulanan($pegawaiId, $periodeAwal, $periodeAkhir);
        }
        $page = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = 10;
        $riwayatWaktuPagination = $this->paginateArray($riwayatWaktuAbsensi, $page, $perPage);

        $statistikPegawai = $this->buildStatistikPegawai($pegawaiId);

            
        // ========================================
        // KIRIM DATA KE VIEW
        // ========================================
        $pengaturanApp = $this->pengaturanAplikasiModel->find(1);
        $modeAbsensiLokasi = $this->normalizeModeAbsensiLokasi($pengaturanApp['mode_absensi_lokasi'] ?? null);
        $policy = $this->resolvePegawaiAbsensiPolicy($pegawai, $unit);

        $data = [
            'pegawai'        => $pegawai,
            'device'         => $device,
            'errorUnit'      => $errorUnit,
            'unit'           => $unit,
            'fotoWajahAda'   => $fotoWajahAda,
            'shiftToday'     => $shiftToday,
            'hariIni'        => hari_tanggal(date('Y-m-d')),
            'adaMasuk'       => $adaMasuk,
            'adaPulang'      => $adaPulang,
            'absenHariIni'   => $absenHariIni,
            'statusTelat'    => $absenHariIni[0]['status_telat'] ?? null,
            'statusPulangCepat' => $absenHariIni[1]['status_pulang_cepat'] ?? null,
            'jamPulangSeharusnya' => $jamPulangSeharusnya,
            'laporanHariIni' => $laporanHariIni,
            'filterBulan' => $filterBulan,
            'riwayatWaktuAbsensi' => $riwayatWaktuPagination['items'],
            'riwayatWaktuPagination' => $riwayatWaktuPagination,
            'modeAbsensiLokasi' => $modeAbsensiLokasi,
            'isBebasRadius' => $policy['is_bebas_radius'],
            'effectiveRadius' => $policy['effective_radius'],
            'statistikPegawai' => $statistikPegawai,
            'piketPersonalReminder' => $this->buildPiketPersonalReminder((int) $pegawaiId),
        ];

        return view('Modules\Absensi\Views\absensi', $data);
    }

    public function semuaPegawai()
    {
        helper(['tanggal']);

        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $jabatanLevel = (string) (pegawai_jabatan_level_efektif($pegawaiId) ?? '');

        if ($pegawaiId < 1) {
            return redirect()->to('/')->with('error', 'Anda belum login sebagai pegawai.');
        }

        if (!in_array($jabatanLevel, ['pejabat_struktural', 'pimpinan'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        $tanggalFrom = $this->request->getGet('tanggal_from') ?? date('Y-m-01');
        $tanggalTo = $this->request->getGet('tanggal_to') ?? date('Y-m-t');
        $filterPegawai = $this->request->getGet('pegawai_id') ?? '';
        $filterPegawai = ($filterPegawai === '') ? '' : (int) $filterPegawai;

        $startTs = strtotime((string) $tanggalFrom);
        $endTs = strtotime((string) $tanggalTo);
        if ($startTs === false || $endTs === false || $startTs > $endTs) {
            $tanggalFrom = date('Y-m-01');
            $tanggalTo = date('Y-m-t');
        }

        $bawahanIds = $this->getBawahanPegawaiIds($pegawaiId);

        $builder = $this->absensiModel
            ->select("
                absensi.pegawai_id,
                absensi.tanggal,
                pegawai.nama AS nama_pegawai,
                jabatan.nama AS nama_jabatan,
                unit_kerja.singkatan AS singkatan_unit,
                MIN(CASE WHEN absensi.tipe = 'masuk' THEN absensi.jam END) AS jam_masuk,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.jam END) AS jam_pulang,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.menit_telat END) AS menit_telat_masuk,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.menit_pulang_cepat END) AS menit_pulang_cepat,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.jarak END) AS jarak_masuk,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.jarak END) AS jarak_pulang,
                MAX(CASE WHEN absensi.tipe = 'masuk' THEN absensi.selfie END) AS foto_masuk,
                MAX(CASE WHEN absensi.tipe = 'pulang' THEN absensi.selfie END) AS foto_pulang
            ")
            ->join('pegawai', 'pegawai.id = absensi.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
            ->where('absensi.tanggal >=', $tanggalFrom)
            ->where('absensi.tanggal <=', $tanggalTo)
            ->groupBy('absensi.pegawai_id, absensi.tanggal')
            ->orderBy('absensi.tanggal', 'DESC')
            ->orderBy('pegawai.nama', 'ASC');

        if (empty($bawahanIds)) {
            $builder->where('1 = 0', null, false);
        } else {
            $builder->whereIn('absensi.pegawai_id', $bawahanIds);
        }

        if ($filterPegawai !== '') {
            if (in_array((int) $filterPegawai, $bawahanIds, true)) {
                $builder->where('absensi.pegawai_id', (int) $filterPegawai);
            } else {
                $builder->where('1 = 0', null, false);
            }
        }

        $pegawaiList = [];
        if (!empty($bawahanIds)) {
            $pegawaiList = $this->pegawaiModel
                ->select('pegawai.id, pegawai.nama, jabatan.nama AS nama_jabatan, unit_kerja.singkatan AS singkatan_unit')
                ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
                ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left')
                ->whereIn('pegawai.id', $bawahanIds)
                ->orderBy('pegawai.nama', 'ASC')
                ->findAll();
        }

        $statsPegawaiIds = $filterPegawai !== '' ? [(int) $filterPegawai] : array_map(static fn(array $p): int => (int) $p['id'], $pegawaiList);
        $statsPegawaiIds = array_values(array_filter(array_unique($statsPegawaiIds), static fn(int $id): bool => in_array($id, $bawahanIds, true)));

        $today = date('Y-m-d');
        $statistikTanggalTo = ($tanggalTo > $today) ? $today : $tanggalTo;

        $statsMap = [];
        foreach ($statsPegawaiIds as $id) {
            $statsMap[$id] = $this->buildStatistikPegawai($id, $tanggalFrom, $statistikTanggalTo);
        }

        $statistikBawahan = [];
        foreach ($pegawaiList as $pegawaiRow) {
            $id = (int) $pegawaiRow['id'];
            if (!isset($statsMap[$id])) {
                continue;
            }

            $statistikBawahan[] = [
                'pegawai_id' => $id,
                'nama' => $pegawaiRow['nama'] ?? '-',
                'nama_jabatan' => $pegawaiRow['nama_jabatan'] ?? '-',
                'singkatan_unit' => $pegawaiRow['singkatan_unit'] ?? '-',
                'stats' => $statsMap[$id],
            ];
        }

        return view('Modules\Absensi\Views\bawahan\rekap_absensi_bawahan', [
            'rekap' => $builder->paginate(15, 'rekapbawahan'),
            'pager' => $this->absensiModel->pager,
            'tanggal_from' => $tanggalFrom,
            'tanggal_to' => $tanggalTo,
            'pegawaiList' => $pegawaiList,
            'filterPegawai' => $filterPegawai,
            'statistikBawahan' => $statistikBawahan,
            'totalBawahan' => count($bawahanIds),
        ]);
    }



    // ============================================================
    // SUBMIT ABSENSI + SELFIE
    // ============================================================
    public function submit()
    {

        $pegawaiId = session()->get('pegawai_id');
        if (!$pegawaiId) {
            return $this->response->setJSON(['status'=>'error','message'=>'Silakan login ulang.']);
        }

        $input = $this->request->getJSON(true);
        if (!is_array($input)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Payload absensi tidak valid.']);
        }

        if (!$this->isAllowedAbsensiClient($input)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Absensi hanya dapat dilakukan melalui APK Android (WebView) atau browser iOS / iPhone.',
            ]);
        }

        $tipe     = $input['tipe'] ?? null;
        $lat      = $input['lat'] ?? null;
        $lng      = $input['lng'] ?? null;
        $deviceId = $input['device_id'] ?? null;
        $fotoBase = $input['foto'] ?? null;

        $pengaturanApp = $this->pengaturanAplikasiModel->find(1);
        $modeAbsensiLokasi = $this->normalizeModeAbsensiLokasi($pengaturanApp['mode_absensi_lokasi'] ?? null);
        $isOfflineMode = $modeAbsensiLokasi === self::MODE_LOKAL;

        if (!$isOfflineMode) {
            if (!is_numeric($lat) || !is_numeric($lng)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Lokasi belum terbaca.']);
            }
            $latFloat = (float) $lat;
            $lngFloat = (float) $lng;
            if ($latFloat < -90 || $latFloat > 90 || $lngFloat < -180 || $lngFloat > 180) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Koordinat lokasi tidak valid.']);
            }
        }

        if (!in_array($tipe, ['masuk', 'pulang'], true)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tipe absen tidak valid.']);
        }

        // ---- Validasi device ----
        $device = $this->deviceModel->where("device_id", $deviceId)->first();
        if (!self::BYPASS_DEVICE_VALIDATION) {
            if (!$device) {
                return $this->response->setJSON(['status'=>'error','message'=>'Perangkat ini belum terdaftar.']);
            }
            if ($device['pegawai_id'] != $pegawaiId) {
                return $this->response->setJSON(['status'=>'error','message'=>'Perangkat ini terdaftar untuk pegawai lain.']);
            }
            if ($device['status'] !== 'approved') {
                return $this->response->setJSON(['status'=>'error','message'=>'Perangkat belum disetujui admin.']);
            }
        } else {
            // Mode darurat: tetap isi device_id jika ada, jika tidak pakai device milik pegawai (atau null).
            if (!$device || (int) ($device['pegawai_id'] ?? 0) !== (int) $pegawaiId) {
                $device = $this->deviceModel
                    ->where('pegawai_id', $pegawaiId)
                    ->orderBy('id', 'DESC')
                    ->first();
            }
        }

        // ---- Validasi pegawai aktif & area kantor ----
        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai || ($pegawai['status'] ?? '') !== 'aktif') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Status pegawai tidak aktif.']);
        }

        $unit = $this->unitKerjaModel->find($pegawai['unit_id']);

        if (!$unit) {
            return $this->response->setJSON(['status'=>'error','message'=>'Unit kerja tidak ditemukan.']);
        }

        $policy = $this->resolvePegawaiAbsensiPolicy($pegawai, $unit);
        $jarakServer = 0;
        if (!$isOfflineMode) {
            if (!empty($unit['latitude']) && !empty($unit['longitude'])) {
                $jarakServer = $this->hitungJarakMeter(
                    (float) $lat,
                    (float) $lng,
                    (float) $unit['latitude'],
                    (float) $unit['longitude']
                );
            }
            if (!$policy['is_bebas_radius']) {
                $radiusLimit = (int) ($policy['effective_radius'] ?? 0);
                if ($radiusLimit > 0 && $jarakServer > $radiusLimit) {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Anda berada di luar area kantor.']);
                }
            }
        }

        // ---- Cek sudah absen hari ini & syarat absen pulang ----
        $today = date('Y-m-d');
        $abs = $this->absensiModel;

        if ($tipe === 'masuk') {
            $cek = $abs->where(['pegawai_id'=>$pegawaiId,'tanggal'=>$today,'tipe'=>'masuk'])->first();
            if ($cek) return $this->response->setJSON(['status'=>'error','message'=>'Anda sudah absen masuk.']);
        }

        if ($tipe === 'pulang') {
            $cekMasuk = $abs->where(['pegawai_id' => $pegawaiId, 'tanggal' => $today, 'tipe' => 'masuk'])->first();
            if (!$cekMasuk) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Anda belum absen masuk hari ini.']);
            }
            $cek = $abs->where(['pegawai_id'=>$pegawaiId,'tanggal'=>$today,'tipe'=>'pulang'])->first();
            if ($cek) return $this->response->setJSON(['status'=>'error','message'=>'Anda sudah absen pulang.']);

            $laporanAda = $this->laporanModel
                ->where('pegawai_id', $pegawaiId)
                ->where('tanggal', $today)
                ->first();
            if (!$laporanAda) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Silakan isi laporan harian terlebih dahulu sebelum absen pulang.']);
            }
        }

        // ---- Hitung telat / cepat (berdasarkan shift server) ----
        $shift = $this->shiftModel->getShiftToday($pegawaiId);
        if (!$shift) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Shift hari ini belum ditentukan.']);
        }
        $shiftId = (int) $shift['id'];
        $now = date('H:i:s');
        $menitTelat = 0;
        $menitCepat = 0;
        $statusTelat = null;
        $statusCepat = null;
        
        // TELAT MASUK
        if ($tipe == 'masuk' && $now > $shift['jam_masuk']) {
            $menitTelat  = floor((strtotime($now) - strtotime($shift['jam_masuk'])) / 60);
            $statusTelat = "Terlambat " . formatMenit($menitTelat);
        }

        // PULANG CEPAT
        if ($tipe == 'pulang' && $now < $shift['jam_pulang']) {
            $menitCepat  = floor((strtotime($shift['jam_pulang']) - strtotime($now)) / 60);
            $statusCepat = "Pulang cepat " . formatMenit($menitCepat);
        }

        // ---- Simpan foto selfie / fallback placeholder ----
        $fotoPath = null;
        if (!$isOfflineMode) {
            if (empty($fotoBase) || !is_string($fotoBase) || !preg_match('#^data:image/(jpeg|jpg|png);base64,#i', $fotoBase, $m)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Foto selfie wajib diambil.']);
            }
            $b64 = substr($fotoBase, strpos($fotoBase, ',') + 1);
            $fotoBin = base64_decode($b64, true);
            if ($fotoBin === false || strlen($fotoBin) < 200) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Foto selfie tidak valid.']);
            }

            $folder = FCPATH . "uploads/absensi/{$pegawaiId}/" . date('Y') . "/" . date('m') . "/";
            if (!is_dir($folder)) {
                mkdir($folder, 0775, true);
            }

            $ext = strtolower($m[1]) === 'png' ? 'png' : 'jpg';
            $namaFile = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $fileFull = $folder . $namaFile;
            file_put_contents($fileFull, $fotoBin);

            $fotoPath = "uploads/absensi/{$pegawaiId}/" . date('Y') . "/" . date('m') . "/" . $namaFile;
        }

        if (empty($fotoPath)) {
            $defaultPhoto = 'assets/no_image_available.jpg';
            if (!is_file(FCPATH . $defaultPhoto)) {
                $defaultPhoto = 'assets/images/no_image_available.jpg';
            }
            $fotoPath = $defaultPhoto;
        }

        // ---- SIMPAN ABSENSI ----
        $catatanKhusus = $this->buildWfaCatatanKhusus($pegawai, $policy);
        $abs->insert([
            'pegawai_id'          => $pegawaiId,
            'tanggal'             => $today,
            'jam'                 => $now,
            'tipe'                => $tipe,
            'lokasi_lat'          => $isOfflineMode ? 0 : $lat,
            'lokasi_lng'          => $isOfflineMode ? 0 : $lng,
            'jarak'               => $isOfflineMode ? 0 : $jarakServer,
            'device_id'           => $device['id'] ?? null,
            'shift_id'            => $shiftId,
            'menit_telat'         => $menitTelat,
            'status_telat'        => $statusTelat,
            'menit_pulang_cepat'  => $menitCepat,
            'status_pulang_cepat' => $statusCepat,
            'catatan_khusus'      => $catatanKhusus,
            'selfie'              => $fotoPath,
            'created_at'          => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON(['status'=>'success','message'=>'Absen berhasil!']);
    }

    /**
     * Izinkan absensi hanya dari Android WebView (APK) atau browser iOS/iPhone.
     */
    private function isAllowedAbsensiClient(array $input = []): bool
    {
        // 0. Native Android app authenticated via Bearer API token
        if (!empty(session()->get('api_token_id')) && !empty($input['is_android_app'])) {
            return true;
        }

        $ua = (string) $this->request->getUserAgent()->getAgentString();
        $uaLower = strtolower($ua);

        // 1. iOS / iPhone / iPad browser
        if (preg_match('/iphone|ipad|ipod/i', $ua)) {
            return true;
        }
        // iPadOS mode desktop melaporkan Macintosh
        if (str_contains($uaLower, 'macintosh') && !empty($input['is_ios'])) {
            return true;
        }

        // 2. Android WebView (APK)
        if (str_contains($uaLower, 'android') && (preg_match('/;\s*wv\)/i', $ua) || !empty($input['is_android_app']))) {
            return true;
        }

        return false;
    }

    /**
     * Hitung jarak Haversine dalam meter antara dua koordinat.
     */
    private function hitungJarakMeter(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $earthRadius = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLon / 2) ** 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return (int) round($earthRadius * $c);
    }

    private function resolvePegawaiAbsensiPolicy(array $pegawai, ?array $unit): array
    {
        $today = date('Y-m-d');
        $wfaSchedule = $this->findActiveWfaSchedule((int) ($pegawai['id'] ?? 0), $today);
        if ($wfaSchedule !== null) {
            return [
                'is_bebas_radius' => true,
                'effective_radius' => 0,
                'wfa_catatan' => $wfaSchedule['catatan'] ?? null,
            ];
        }

        $mode = (string) ($pegawai['absensi_mode'] ?? 'unit_radius');
        if (!in_array($mode, ['unit_radius', 'bebas_radius'], true)) {
            $mode = 'unit_radius';
        }

        $mulai = $pegawai['absensi_berlaku_mulai'] ?? null;
        $sampai = $pegawai['absensi_berlaku_sampai'] ?? null;

        $inPeriod = true;
        if (!empty($mulai) && $today < $mulai) {
            $inPeriod = false;
        }
        if (!empty($sampai) && $today > $sampai) {
            $inPeriod = false;
        }

        $isBebasRadius = $mode === 'bebas_radius' && $inPeriod;

        $radiusOverride = isset($pegawai['absensi_radius_override']) ? (int) $pegawai['absensi_radius_override'] : 0;
        $unitRadius = isset($unit['radius']) ? (int) $unit['radius'] : 0;
        $effectiveRadius = $radiusOverride > 0 ? $radiusOverride : max(0, $unitRadius);

        return [
            'is_bebas_radius' => $isBebasRadius,
            'effective_radius' => $effectiveRadius,
            'wfa_catatan' => $isBebasRadius ? ($pegawai['absensi_catatan'] ?? null) : null,
        ];
    }

    private function buildWfaCatatanKhusus(array $pegawai, array $policy): ?string
    {
        if (empty($policy['is_bebas_radius'])) {
            return null;
        }

        $alasan = trim((string) ($policy['wfa_catatan'] ?? ''));
        if ($alasan === '') {
            $alasan = 'Tanpa keterangan';
        }

        return 'Mode WFA: ' . $alasan;
    }

    private function findActiveWfaSchedule(int $pegawaiId, string $tanggal): ?array
    {
        if ($pegawaiId <= 0) {
            return null;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('jadwal_wfa')) {
            return null;
        }

        return $this->jadwalWfaModel
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal_mulai <=', $tanggal)
            ->groupStart()
                ->where('tanggal_sampai', null)
                ->orWhere('tanggal_sampai >=', $tanggal)
            ->groupEnd()
            ->orderBy('tanggal_mulai', 'DESC')
            ->first();
    }

    public function riwayatAbsen()
    {
        helper('tanggal');

        $pegawaiId = session()->get('pegawai_id');
        if (!$pegawaiId) {
            return redirect()->to('/login')->with('error', 'Silakan login kembali.');
        }

        $bulan = $this->request->getGet('bulan') ?? date('m');
        $tahun = $this->request->getGet('tahun') ?? date('Y');
        $page = $this->request->getGet('page') ?? 1;
        $perPage = 10;

        // Query
        $builder = $this->absensiModel
            ->where('pegawai_id', $pegawaiId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam', 'ASC');

        $total = $builder->countAllResults(false);
        $dataAbsensi = $builder->findAll($perPage, ($page - 1) * $perPage);

        $pagination = [
            'page'     => $page,
            'perPage'  => $perPage,
            'total'    => $total,
            'pages'    => ceil($total / $perPage)
        ];

        // Dropdown bulan & tahun
        $bulanList = [
            '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
            '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
        ];

        $tahunList = range(date('Y') - 3, date('Y') + 1);

        return view('Modules\Absensi\Views\riwayat-absen', [
            'absensi'     => $dataAbsensi,
            'bulan'       => $bulan,
            'tahun'       => $tahun,
            'bulanList'   => $bulanList,
            'tahunList'   => $tahunList,
            'pagination'  => $pagination
        ]);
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

    private function buildStatistikPegawai(int $pegawaiId, ?string $start = null, ?string $end = null): array
    {
        $start = $start ?: date('Y-m-01');
        $end = $end ?: date('Y-m-d');

        $recordsMasuk = (new AbsensiModel())
            ->select('tanggal, jam, menit_telat')
            ->where('pegawai_id', $pegawaiId)
            ->where('tipe', 'masuk')
            ->where('tanggal >=', $start)
            ->where('tanggal <=', $end)
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        $recordsPulang = (new AbsensiModel())
            ->select('tanggal, jam, menit_pulang_cepat')
            ->where('pegawai_id', $pegawaiId)
            ->where('tipe', 'pulang')
            ->where('tanggal >=', $start)
            ->where('tanggal <=', $end)
            ->findAll();

        $hariLiburRows = (new HariLiburModel())
            ->select('tanggal')
            ->where('tanggal >=', $start)
            ->where('tanggal <=', $end)
            ->findAll();
        $hariLiburSet = [];
        foreach ($hariLiburRows as $row) {
            if (!empty($row['tanggal'])) {
                $hariLiburSet[$row['tanggal']] = true;
            }
        }

        $hariKerjaSet = [];
        $periodStart = strtotime($start);
        $periodEnd = strtotime($end);

        for ($cursor = $periodStart; $cursor <= $periodEnd; $cursor += 86400) {
            $tanggal = date('Y-m-d', $cursor);
            if (isset($hariLiburSet[$tanggal])) {
                continue;
            }
            $shift = $this->shiftModel->resolveShift($pegawaiId, $tanggal);
            if ($shift) {
                $hariKerjaSet[$tanggal] = true;
            }
        }

        $hadirSet = [];
        foreach ($recordsMasuk as $row) {
            $tanggal = $row['tanggal'] ?? null;
            if ($tanggal && isset($hariKerjaSet[$tanggal])) {
                $hadirSet[$tanggal] = true;
            }
        }

        $cutiRows = (new CutiModel())
            ->select('tanggal_mulai, tanggal_selesai')
            ->where('pegawai_id', $pegawaiId)
            ->where('status', 'disetujui')
            ->where('tanggal_mulai <=', $end)
            ->where('tanggal_selesai >=', $start)
            ->findAll();

        $cutiSet = [];
        foreach ($cutiRows as $cuti) {
            $mulai = $cuti['tanggal_mulai'] ?? null;
            $selesai = $cuti['tanggal_selesai'] ?? null;
            if (!$mulai || !$selesai) {
                continue;
            }

            $cutiStart = max(strtotime($mulai), $periodStart);
            $cutiEnd = min(strtotime($selesai), $periodEnd);

            for ($cursor = $cutiStart; $cursor <= $cutiEnd; $cursor += 86400) {
                $tanggal = date('Y-m-d', $cursor);
                if (isset($hariKerjaSet[$tanggal])) {
                    $cutiSet[$tanggal] = true;
                }
            }
        }

        // Hindari hitung ganda: jika ada absen masuk di hari cuti, diperlakukan sebagai hadir.
        $cutiTanpaHadirSet = array_diff_key($cutiSet, $hadirSet);
        $hariHadir = count($hadirSet);
        $hariKerja = count($hariKerjaSet);
        $hariCuti = count($cutiTanpaHadirSet);
        $tidakAbsenSet = array_diff_key($hariKerjaSet, $hadirSet + $cutiTanpaHadirSet);
        $hariTidakAbsen = count($tidakAbsenSet);

        $masukByTanggal = [];
        foreach ($recordsMasuk as $row) {
            $tgl = $row['tanggal'] ?? null;
            if ($tgl) {
                $masukByTanggal[$tgl] = $row;
            }
        }

        $pulangByTanggal = [];
        foreach ($recordsPulang as $row) {
            $tgl = $row['tanggal'] ?? null;
            if ($tgl) {
                $pulangByTanggal[$tgl] = $row;
            }
        }

        // Samakan dengan evaluateAbsensi:
        // telat valid jika melewati toleransi masuk, atau masih dalam toleransi
        // tetapi jam pulang tidak mengganti keterlambatan.
        $totalTerlambat = 0;
        foreach ($masukByTanggal as $tanggal => $masuk) {
            $menitTelat = (int) ($masuk['menit_telat'] ?? 0);
            if ($menitTelat <= 0) {
                continue;
            }

            $shift = $this->shiftModel->resolveShift($pegawaiId, $tanggal);
            if (!$shift) {
                continue;
            }

            $toleransiMasuk = (int) ($shift['toleransi_masuk'] ?? 0);
            if ($menitTelat > $toleransiMasuk) {
                $totalTerlambat++;
                continue;
            }

            $pulang = $pulangByTanggal[$tanggal] ?? null;
            if (!$pulang || empty($pulang['jam'])) {
                $totalTerlambat++;
                continue;
            }

            $jamShiftPulang = strtotime((string) ($shift['jam_pulang'] ?? ''));
            $jamPulangAktual = strtotime((string) $pulang['jam']);
            if ($jamShiftPulang === false || $jamPulangAktual === false) {
                continue;
            }

            $minimalPulang = $jamShiftPulang + ($menitTelat * 60);
            if ($jamPulangAktual < $minimalPulang) {
                $totalTerlambat++;
            }
        }

        $totalPulangCepat = 0;

        foreach ($recordsPulang as $row) {
            if ((int)($row['menit_pulang_cepat'] ?? 0) > 0) {
                $totalPulangCepat++;
            }
        }

        $kepatuhan = $this->kepatuhanLaporanService
            ->summarizeForPegawai($pegawaiId, $start, $end);
        $laporanTerisi = (int) ($kepatuhan['laporan_terisi'] ?? 0);
        $targetLaporan = (int) ($kepatuhan['target_hari'] ?? 0);
        $persenLaporan = (int) round((float) ($kepatuhan['persen'] ?? 0));

        return [
            'hari_hadir' => $hariHadir,
            'hari_kerja' => $hariKerja,
            'hari_cuti' => $hariCuti,
            'hari_tidak_absen' => $hariTidakAbsen,
            'total_telat' => $totalTerlambat,
            'total_pulang_cepat' => $totalPulangCepat,
            'laporan_terisi' => $laporanTerisi,
            'laporan_target' => $targetLaporan,
            'persen_laporan' => $persenLaporan,
        ];
    }

    private function buildRiwayatWaktuAbsensiBulanan(int $pegawaiId, string $startDate, string $endDate): array
    {
        $hariLiburRows = (new HariLiburModel())
            ->select('tanggal, keterangan')
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->findAll();
        $hariLiburMap = [];
        foreach ($hariLiburRows as $row) {
            $tanggal = $row['tanggal'] ?? null;
            if (!$tanggal) {
                continue;
            }
            $hariLiburMap[$tanggal] = trim((string) ($row['keterangan'] ?? ''));
        }

        $records = (new AbsensiModel())
            ->select('tanggal, tipe, jam, menit_telat, jarak, selfie')
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam', 'ASC')
            ->findAll();

        $map = [];
        foreach ($records as $row) {
            $tanggal = $row['tanggal'] ?? null;
            if (!$tanggal) {
                continue;
            }

            if (!isset($map[$tanggal])) {
                $map[$tanggal] = [
                    'tanggal' => $tanggal,
                    'masuk_row' => null,
                    'pulang_row' => null,
                ];
            }

            if (($row['tipe'] ?? '') === 'masuk') {
                if (
                    $map[$tanggal]['masuk_row'] === null
                    || strcmp((string) $row['jam'], (string) ($map[$tanggal]['masuk_row']['jam'] ?? '')) < 0
                ) {
                    $map[$tanggal]['masuk_row'] = $row;
                }
            }

            if (($row['tipe'] ?? '') === 'pulang') {
                if (
                    $map[$tanggal]['pulang_row'] === null
                    || strcmp((string) $row['jam'], (string) ($map[$tanggal]['pulang_row']['jam'] ?? '')) > 0
                ) {
                    $map[$tanggal]['pulang_row'] = $row;
                }
            }
        }

        $result = [];
        $cursor = strtotime($startDate);
        $end = strtotime($endDate);

        while ($cursor <= $end) {
            $date = date('Y-m-d', $cursor);
            $entry = $map[$date] ?? null;
            $masukRow = $entry['masuk_row'] ?? null;
            $pulangRow = $entry['pulang_row'] ?? null;
            $shift = $this->shiftModel->resolveShift($pegawaiId, $date);
            $keteranganLibur = $hariLiburMap[$date] ?? null;
            $keterangan = $this->buildKeteranganRekapAbsensi($date, $shift, $masukRow, $pulangRow, $keteranganLibur);
            $isWeekend = in_array((int) date('N', strtotime($date)), [6, 7], true);
            $isHariLibur = array_key_exists($date, $hariLiburMap);
            $hasShift = (bool) $shift;
            $isRedDayNoShift = $isHariLibur || ($isWeekend && !$hasShift);

            $result[] = [
                'tanggal' => $date,
                'hari' => function_exists('nama_hari_indonesia') ? nama_hari_indonesia($date) : date('l', strtotime($date)),
                'label' => function_exists('tanggal_indonesia') ? tanggal_indonesia($date) : date('d M Y', strtotime($date)),
                'masuk' => $masukRow['jam'] ?? null,
                'pulang' => $pulangRow['jam'] ?? null,
                'jarak_masuk' => isset($masukRow['jarak']) ? (int) $masukRow['jarak'] : null,
                'jarak_pulang' => isset($pulangRow['jarak']) ? (int) $pulangRow['jarak'] : null,
                'foto_masuk' => $masukRow['selfie'] ?? null,
                'foto_pulang' => $pulangRow['selfie'] ?? null,
                'keterangan' => $keterangan,
                'is_weekend' => $isWeekend,
                'is_hari_libur' => $isHariLibur,
                'has_shift' => $hasShift,
                'is_red_day_no_shift' => $isRedDayNoShift,
            ];

            $cursor = strtotime('+1 day', $cursor);
        }

        return array_reverse($result);
    }

    private function buildKeteranganRekapAbsensi(string $tanggal, ?array $shift, ?array $masuk, ?array $pulang, ?string $keteranganLibur = null): string
    {
        if ($keteranganLibur !== null) {
            $keteranganLibur = trim($keteranganLibur);
            if ($keteranganLibur === '') {
                return 'Hari libur';
            }

            return 'Hari libur (' . $keteranganLibur . ')';
        }

        $isWeekend = in_array((int) date('N', strtotime($tanggal)), [6, 7], true);
        if ($isWeekend && !$shift && !$masuk && !$pulang) {
            return 'Tidak ada shift';
        }

        if (!$masuk && !$pulang) {
            return 'Tidak absen';
        }

        if (!$shift) {
            return 'Absen tercatat (tanpa shift)';
        }

        $toleransiMasuk  = (int) ($shift['toleransi_masuk'] ?? 0);
        $toleransiPulang = (int) ($shift['toleransi_pulang'] ?? 0);

        $tl = false;
        $psw = false;
        $menitTelat = 0;
        $menitPulangCepat = 0;

        if ($masuk) {
            $menitTelat = max(0, (int) ($masuk['menit_telat'] ?? 0));

            if ($menitTelat > 0) {
                if ($menitTelat > $toleransiMasuk) {
                    $tl = true;
                } else {
                    if ($pulang) {
                        $jamShiftPulang  = strtotime((string) $shift['jam_pulang']);
                        $jamPulangAktual = strtotime((string) $pulang['jam']);
                        $minimalPulang   = $jamShiftPulang + ($menitTelat * 60);

                        if ($jamPulangAktual < $minimalPulang) {
                            $tl = true;
                        }
                    } else {
                        $tl = true;
                    }
                }
            }
        }

        if ($pulang) {
            $jamShiftPulang  = strtotime((string) $shift['jam_pulang']);
            $jamPulangAktual = strtotime((string) $pulang['jam']);
            $menitPulangCepat = max(0, (int) floor(($jamShiftPulang - $jamPulangAktual) / 60));
            $batasPulang = strtotime((string) $shift['jam_pulang'] . " -{$toleransiPulang} minutes");

            if ($jamPulangAktual < $batasPulang) {
                $psw = true;
            }
        }

        if ($tl && $psw) {
            return 'Terlambat ' . $this->formatMenitText($menitTelat) . ' + Pulang cepat ' . $this->formatMenitText($menitPulangCepat);
        }

        if ($tl) {
            return 'Terlambat ' . $this->formatMenitText($menitTelat);
        }

        if ($psw) {
            return 'Pulang cepat ' . $this->formatMenitText($menitPulangCepat);
        }

        if (!$masuk || !$pulang) {
            return 'Absen tidak lengkap';
        }

        return '';
    }

    private function formatMenitText(int $totalMenit): string
    {
        $totalMenit = max(0, $totalMenit);
        $jam = intdiv($totalMenit, 60);
        $menit = $totalMenit % 60;

        if ($jam > 0 && $menit > 0) {
            return "{$jam} jam {$menit} menit";
        }

        if ($jam > 0) {
            return "{$jam} jam";
        }

        return "{$menit} menit";
    }

    private function paginateArray(array $items, int $page, int $perPage): array
    {
        $total = count($items);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        return [
            'items' => array_slice($items, $offset, $perPage),
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ];
    }

    private function getBawahanPegawaiIds(int $pegawaiId): array
    {
        return (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getBawahanPegawaiIds($pegawaiId);
    }

    private function buildPiketPersonalReminder(int $pegawaiId): array
    {
        if ($pegawaiId <= 0) {
            return [];
        }

        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));
        $jenisMap = [
            'front_office' => 'Front Office',
            'ppid' => 'PPID',
        ];

        $db = \Config\Database::connect();
        if (!$db->tableExists('jadwal_piket')) {
            return [];
        }

        $rows = $this->jadwalPiketModel
            ->where('pegawai_id', $pegawaiId)
            ->whereIn('tanggal', [$today, $tomorrow])
            ->orderBy('tanggal', 'ASC')
            ->orderBy('shift_key', 'ASC')
            ->findAll();

        if (empty($rows)) {
            return [];
        }

        foreach ($rows as &$row) {
            $jenisPiket = (string) ($row['jenis_piket'] ?? '');
            $shiftKey = (string) ($row['shift_key'] ?? '');
            $row['jenis_label'] = $jenisMap[$jenisPiket] ?? ucfirst(str_replace('_', ' ', $jenisPiket));

            if ($jenisPiket === 'front_office') {
                $row['nama_piket'] = $shiftKey === 'malam'
                    ? 'Front Office Shift Malam'
                    : 'Front Office Shift Pagi';
            } else {
                $row['nama_piket'] = 'PPID';
            }
        }
        unset($row);

        return $rows;
    }

}
