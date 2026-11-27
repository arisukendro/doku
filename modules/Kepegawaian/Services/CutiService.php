<?php

namespace Modules\Kepegawaian\Services;

use Exception;
use DatePeriod;
use DateInterval;
use DateTime;
use Modules\Core\Services\TandatanganCanvasService;

use Modules\Kepegawaian\Models\{
    CutiModel,
    CutiApprovalModel,
    CutiJenisModel,
    SisaCutiModel,
    PegawaiModel,
    PengaturanStrukturModel,
    PengaturanCutiModel,
    HariLiburModel,
    RiwayatSkModel
};

use Modules\Notifikasi\Services\NotifikasiService;

class CutiService
{
    protected CutiModel $cutiModel;
    protected CutiApprovalModel $approvalModel;
    protected CutiJenisModel $jenisModel;
    protected SisaCutiModel $sisaCutiModel;
    protected PegawaiModel $pegawaiModel;
    protected PengaturanStrukturModel $strukturModel;
    protected PengaturanCutiModel $pengaturanCutiModel;
    protected HariLiburModel $hariLiburModel;
    protected NotifikasiService $notifikasi;
    protected TandatanganCanvasService $tandatanganCanvasService;

    public function __construct()
    {
        $this->cutiModel           = new CutiModel();
        $this->approvalModel       = new CutiApprovalModel();
        $this->jenisModel          = new CutiJenisModel();
        $this->sisaCutiModel       = new SisaCutiModel();
        $this->pegawaiModel        = new PegawaiModel();
        $this->strukturModel       = new PengaturanStrukturModel();
        $this->pengaturanCutiModel = new PengaturanCutiModel();
        $this->hariLiburModel      = new HariLiburModel();
        $this->notifikasi          = new NotifikasiService();
        $this->tandatanganCanvasService = new TandatanganCanvasService();
    }

    /* =====================================================
     * HITUNG MASA KERJA PEGAWAI
     * ===================================================== */
    public function getMasaKerjaPegawai(int $pegawaiId): ?string
    {
        $skModel = new RiwayatSkModel();

        $sk = $skModel
            ->where('pegawai_id', $pegawaiId)
            ->groupStart()
                ->where('masa_kerja_tahun >', 0)
                ->orWhere('masa_kerja_bulan >', 0)
            ->groupEnd()
            ->orderBy('tanggal_sk', 'DESC')
            ->first();

        if (!$sk) {
            return null;
        }

        $tanggalSk = new \DateTime($sk['tanggal_sk']);
        $hariIni   = new \DateTime();

        $selisih = $tanggalSk->diff($hariIni);

        $tahun = (int)$sk['masa_kerja_tahun'] + $selisih->y;
        $bulan = (int)$sk['masa_kerja_bulan'] + $selisih->m;

        // Normalisasi bulan > 12
        if ($bulan >= 12) {
            $tahun += floor($bulan / 12);
            $bulan = $bulan % 12;
        }

        $masaKerja = trim(
            ($tahun > 0 ? $tahun . ' Tahun ' : '') .
            ($bulan > 0 ? $bulan . ' Bulan' : '')
        );

        return $masaKerja !== '' ? $masaKerja : null;
    }


    /* =====================================================
     * AJUKAN CUTI
     * ===================================================== */
    
    public function ajukanCuti(int $pegawaiId, array $data): int
    {
        $db = db_connect();
        $db->transBegin();

        try {
        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai) {
            throw new Exception('Pegawai tidak ditemukan');
        }

        if (!in_array(($pegawai['jenis_kepegawaian'] ?? ''), ['PNS', 'PPPK'], true)) {
            throw new Exception('Pengajuan cuti hanya untuk pegawai berstatus PNS atau PPPK');
        }

        if ($this->isSekretarisPegawai($pegawai)) {
            throw new Exception('Pengajuan cuti Sekretaris dilakukan melalui sistem Provinsi');
        }

        $validated = $this->validasiPengajuanCuti($pegawai, $data);
        $lamaCuti  = $validated['lama_cuti'];
        $snapshot  = $validated['snapshot'];

        // ===============================
        // SIMPAN RIWAYAT CUTI + SNAPSHOT
        // ===============================
        $cutiId = $this->cutiModel->insert([
            'pegawai_id'         => $pegawaiId,
            'jenis_cuti_id'      => $data['jenis_cuti_id'],
            'tanggal_mulai'      => $data['tanggal_mulai'],
            'tanggal_selesai'    => $data['tanggal_selesai'],
            'lama_cuti'          => $lamaCuti, // 🔒 BEKU
            'alasan_cuti'        => $data['alasan_cuti'],
            'masa_kerja'         => $data['masa_kerja'],
            'no_hp'              => $data['no_hp'],
            'alamat_selama_cuti' => $data['alamat_selama_cuti'],
            'berkas_lampiran'    => $data['berkas_lampiran'] ?? null, 
            'tanda_tangan_pegawai'     => $data['tanda_tangan_pegawai'],
            'metode_tanda_tangan_pegawai' => $data['metode_tanda_tangan_pegawai'],
            'status'             => 'diajukan',

            // 🔒 SNAPSHOT SISA CUTI SAAT PENGAJUAN
            'sisa_cuti_n'        => $snapshot['sisa_cuti_n'],
            'sisa_cuti_n1'       => $snapshot['sisa_cuti_n1'],
            'sisa_cuti_n2'       => $snapshot['sisa_cuti_n2'],
        ]);

        // ===============================
        // BUAT APPROVAL
        // ===============================
        $this->buatApproval($cutiId, $pegawai);

        // NOTIFIKASI ATASAN
        $atasanId = $this->strukturModel->getAtasanPegawai($pegawaiId);
        if ($atasanId) {
            $this->notifikasi->kirim(
                $atasanId,
                'Pengajuan Cuti',
                'Ada pengajuan cuti baru yang perlu diproses',
                site_url('cuti/persetujuan')
            );
        }

        if ($db->transStatus() === false) {
            throw new Exception('Gagal menyimpan pengajuan cuti');
        }

        $db->transCommit();
        return $cutiId;
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }


    public function perbaikiCuti(
        int $cutiId,
        int $pegawaiId,
        array $data
    ): void {
        $db = db_connect();
        $db->transBegin();

        try {

        $cuti = $this->cutiModel->find($cutiId);

        if (!$cuti || (int)$cuti['pegawai_id'] !== $pegawaiId) {
            throw new Exception('Data cuti tidak valid');
        }

        if ($cuti['status'] !== 'perubahan') {
            throw new Exception('Cuti tidak dapat diperbaiki');
        }

        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai) {
            throw new Exception('Pegawai tidak ditemukan');
        }

        $validated = $this->validasiPengajuanCuti($pegawai, $data, $cutiId);
        $lama      = $validated['lama_cuti'];
        $snapshot  = $validated['snapshot'];

        // Update cuti → kembali ke diajukan
        $this->cutiModel->update($cutiId, [
            'jenis_cuti_id'      => $data['jenis_cuti_id'],
            'tanggal_mulai'      => $data['tanggal_mulai'],
            'tanggal_selesai'    => $data['tanggal_selesai'],
            'lama_cuti'          => $lama,
            'alasan_cuti'        => $data['alasan_cuti'],
            'masa_kerja'         => $data['masa_kerja'],
            'no_hp'              => $data['no_hp'],
            'alamat_selama_cuti' => $data['alamat_selama_cuti'],
            'berkas_lampiran'    => !empty($data['berkas_lampiran'])
                ? $data['berkas_lampiran']
                : ($cuti['berkas_lampiran'] ?? null),
            'tanda_tangan_pegawai' => !empty($data['tanda_tangan_pegawai'])
                ? $data['tanda_tangan_pegawai']
                : ($cuti['tanda_tangan_pegawai'] ?? null),
            'metode_tanda_tangan_pegawai' => !empty($data['metode_tanda_tangan_pegawai'])
                ? $data['metode_tanda_tangan_pegawai']
                : ($cuti['metode_tanda_tangan_pegawai'] ?? null),
            'status'             => 'diajukan',
            'sisa_cuti_n'        => $snapshot['sisa_cuti_n'],
            'sisa_cuti_n1' => $snapshot['sisa_cuti_n1'],
            'sisa_cuti_n2' => $snapshot['sisa_cuti_n2'],
            'updated_at'         => date('Y-m-d H:i:s'),
        ]);


        // Reset approval lama
        $this->approvalModel
            ->where('cuti_id', $cutiId)
            ->delete();

        // Buat ulang approval dari awal
        $pegawai = $this->pegawaiModel->find($pegawaiId);
        $this->buatApproval($cutiId, $pegawai);

        // Notifikasi atasan
        $atasanId = $this->strukturModel->getAtasanPegawai($pegawaiId);
        if ($atasanId) {
            $this->notifikasi->kirim(
                $atasanId,
                'Pengajuan Cuti (Perbaikan)',
                'Ada pengajuan cuti yang diperbaiki dan menunggu persetujuan',
                site_url('cuti/persetujuan')
            );
        }

        if ($db->transStatus() === false) {
            throw new Exception('Gagal memproses perbaikan cuti');
        }
        $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }
    
    public function uploadLampiran(
        int $cutiId,
        int $pegawaiId,
        \CodeIgniter\HTTP\Files\UploadedFile $file
    ): void {

        $cuti = $this->cutiModel->find($cutiId);

        if (!$cuti) {
            throw new Exception('Data cuti tidak ditemukan');
        }

        if ((int)$cuti['pegawai_id'] !== $pegawaiId) {
            throw new Exception('Anda tidak berhak mengunggah lampiran cuti ini');
        }

        // ===============================
        // SIMPAN FILE
        // ===============================
        $tahun = date('Y');
        $folder = FCPATH . "uploads/cuti/lampiran/{$tahun}";

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $namaFile = time() . '_' . $file->getRandomName();
        $file->move($folder, $namaFile);

        $pathBaru = "cuti/lampiran/{$tahun}/{$namaFile}";

        // ===============================
        // HAPUS FILE LAMA (JIKA ADA)
        // ===============================
        if (!empty($cuti['berkas_lampiran'])) {
            $pathLama = str_starts_with($cuti['berkas_lampiran'], 'cuti/')
                ? FCPATH . 'uploads/' . $cuti['berkas_lampiran']
                : FCPATH . 'uploads/cuti/' . $cuti['berkas_lampiran'];
            if (is_file($pathLama)) {
                @unlink($pathLama);
            }
        }

        // ===============================
        // UPDATE DATABASE
        // ===============================
        $this->cutiModel->update($cutiId, [
            'berkas_lampiran' => $pathBaru,
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);
    }


    /* =====================================================
     * APPROVAL
     * ===================================================== */


    protected function buatApproval(int $cutiId, array $pegawai): void
    {
        $pejabat = $this->pengaturanCutiModel->getPejabatBerwenang();
        if (!$pejabat || empty($pejabat['id'])) {
            throw new \Exception('Pejabat berwenang cuti belum ditetapkan. Hubungi admin.');
        }

        // ===============================
        // LEVEL 1 : ATASAN LANGSUNG
        // ===============================
        $atasanDetail = $this->strukturModel->getAtasanPegawaiDetail((int) $pegawai['id']);
        $atasanId     = $atasanDetail['pegawai_id'] ?? null;

        if (!$atasanId) {
            throw new \Exception('Atasan belum ditetapkan. Hubungi admin.');
        }

        $approvalData = [
            'cuti_id'     => $cutiId,
            'level'       => 1,
            'approver_id' => $atasanId,
            'status'      => 'menunggu',
            'created_at'  => date('Y-m-d H:i:s'),
        ];
        if (db_connect()->fieldExists('jabatan_approver_label', 'cuti_approval')) {
            $approvalData['jabatan_approver_label'] = $atasanDetail['jabatan_label'] ?? null;
        }
        $this->approvalModel->insert($approvalData);

        // ===============================
        // LEVEL 2 : PEJABAT BERWENANG
        // (NONAKTIF DULU)
        // ===============================
        $this->approvalModel->insert([
            'cuti_id'     => $cutiId,
            'level'       => 2,
            'approver_id' => $pejabat['id'],
            'status'      => 'nonaktif',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Alihkan seluruh approval cuti level 1 yang masih 'menunggu' untuk bawahan
     * di bawah posisi (jabatan_id, unit_kerja_id) ke pejabat Plt/definitif baru.
     */
    public function alihkanApprovalMenunggu(
        int $jabatanId,
        int $unitKerjaId,
        int $newApproverId,
        ?string $jabatanLabel = null
    ): int {
        $db = db_connect();

        $relasiRows = $db->table('pengaturan_struktur')
            ->select('jabatan_id, unit_kerja_id')
            ->where('atasan_jabatan_id', $jabatanId)
            ->where('atasan_unit_kerja_id', $unitKerjaId)
            ->get()
            ->getResultArray();

        if (empty($relasiRows)) {
            return 0;
        }

        $bawahanIds = [];
        foreach ($relasiRows as $rel) {
            $pegRows = $db->table('pegawai')
                ->select('id')
                ->where('jabatan_id', (int) $rel['jabatan_id'])
                ->where('unit_id', (int) $rel['unit_kerja_id'])
                ->where('id !=', $newApproverId)
                ->get()
                ->getResultArray();

            foreach ($pegRows as $pr) {
                $bawahanIds[] = (int) $pr['id'];
            }
        }

        $bawahanIds = array_values(array_unique(array_filter($bawahanIds)));
        if (empty($bawahanIds)) {
            return 0;
        }

        $pendingRows = $db->table('cuti_approval ca')
            ->select('ca.id')
            ->join('riwayat_cuti rc', 'rc.id = ca.cuti_id')
            ->where('ca.level', 1)
            ->where('ca.status', 'menunggu')
            ->where('ca.approver_id !=', $newApproverId)
            ->whereIn('rc.pegawai_id', $bawahanIds)
            ->whereIn('rc.status', ['diajukan', 'perubahan'])
            ->get()
            ->getResultArray();

        if (empty($pendingRows)) {
            return 0;
        }

        $approvalIds = array_map(static fn(array $r): int => (int) $r['id'], $pendingRows);
        $updatePayload = [
            'approver_id' => $newApproverId,
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        if ($jabatanLabel !== null && $db->fieldExists('jabatan_approver_label', 'cuti_approval')) {
            $updatePayload['jabatan_approver_label'] = $jabatanLabel;
        }

        $db->table('cuti_approval')
            ->whereIn('id', $approvalIds)
            ->update($updatePayload);

        $count = count($approvalIds);
        if ($count > 0) {
            $this->notifikasi->kirim(
                $newApproverId,
                'Pengajuan Cuti (Alih Tugas)',
                "Terdapat {$count} pengajuan cuti bawahan yang dialihkan kepada Anda untuk diproses.",
                site_url('cuti/persetujuan')
            );
        }

        return $count;
    }

    /* =====================================================
    * SERVICE: PROSES PERSETUJUAN
    * ===================================================== */
    public function prosesPersetujuan(
        int $approvalId,
        int $approverId,
        string $status,
        string $keterangan,
        string $metodeTTD,
        ?string $ttdCanvas,
        ?string $ttdCanvasFilled = null
    ): void
    {

        /* =====================================================
        * VALIDASI STATUS
        * ===================================================== */
        $statusValid = [
            'disetujui',
            'perubahan',
            'ditangguhkan',
            'tidak_disetujui'
        ];

        if (!in_array($status, $statusValid, true)) {
            throw new Exception('Status persetujuan tidak valid');
        }

        /* =====================================================
        * DATA APPROVAL & CUTI
        * ===================================================== */
        $approval = $this->approvalModel->find($approvalId);
        if (!$approval) {
            throw new Exception('Data persetujuan tidak ditemukan');
        }

        if ((int) $approval['approver_id'] !== $approverId) {
            throw new Exception('Anda tidak berhak memproses persetujuan ini');
        }

        if (($approval['status'] ?? '') !== 'menunggu') {
            throw new Exception('Persetujuan ini sudah diproses');
        }

        $cuti = $this->cutiModel->find($approval['cuti_id']);
        if (!$cuti) {
            throw new Exception('Data cuti tidak ditemukan');
        }

        /* =====================================================
        * GUARD FINAL (TIDAK BOLEH DIUBAH)
        * ===================================================== */
        if (in_array($cuti['status'], ['disetujui', 'dibatalkan', 'tidak_disetujui'], true)) {
            throw new Exception('Pengajuan cuti ini sudah final dan tidak dapat diproses ulang');
        }

        if ($status !== 'disetujui' && empty(trim($keterangan))) {
            throw new Exception('Keterangan wajib diisi');
        }

        /* =====================================================
        * SIMPAN TANDA TANGAN (FILE / CANVAS)
        * ===================================================== */
        if ($metodeTTD === 'canvas') {

            if (
                $ttdCanvasFilled !== '1' ||
                empty($ttdCanvas) ||
                !is_string($ttdCanvas) ||
                !str_starts_with($ttdCanvas, 'data:image')
            ) {
                throw new Exception('Tanda tangan wajib diisi');
            }

            $ttdPath = $this->tandatanganCanvasService->save(
                $ttdCanvas,
                $approverId,
                'cuti'
            );

        } elseif ($metodeTTD === 'file') {

            $pegawai = $this->pegawaiModel->find($approverId);

            if (!$pegawai || empty($pegawai['berkas_tanda_tangan'])) {
                throw new Exception('Tanda tangan pejabat belum tersedia');
            }

            $src = FCPATH . 'uploads/tanda_tangan/' . $pegawai['berkas_tanda_tangan'];
            if (!is_file($src)) {
                throw new Exception('File tanda tangan tidak ditemukan');
            }

            $tahun = date('Y');
            $dir = FCPATH . "uploads/cuti/ttd/{$tahun}";
            if (!is_dir($dir)) mkdir($dir, 0775, true);

            $filename = 'ttd_' . $approverId . '_' . time() . '.png';
            if (!copy($src, $dir . '/' . $filename)) {
                throw new Exception('Gagal menyalin tanda tangan pejabat');
            }

            $ttdPath = "cuti/ttd/{$tahun}/{$filename}";

        } else {
            throw new Exception('Metode tanda tangan tidak valid');
        }

        /* =====================================================
        * UPDATE APPROVAL 
        * ===================================================== */
        $this->approvalModel->update($approvalId, [
            'status'                => $status,
            'keterangan'            => $keterangan,
            'tanda_tangan_canvas'   => $ttdPath,
            'metode_tanda_tangan'   => $metodeTTD, 
            'tanggal_keputusan'     => date('Y-m-d H:i:s'),
            'updated_at'            => date('Y-m-d H:i:s'),
        ]);


        /* =====================================================
        * ===== STATUS: PERUBAHAN (REVISI)
        * ===================================================== */
        if ($status === 'perubahan') {

            $this->cutiModel->update($cuti['id'], [
                'status'     => 'perubahan',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Nonaktifkan semua approval lain
            $builder = $this->approvalModel
                ->where('cuti_id', $cuti['id'])
                ->where('id !=', $approvalId)
                ->where('status !=', 'nonaktif');

            if ($builder->countAllResults(false) > 0) {
                $builder->update([
                    'status'     => 'nonaktif',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }



            $this->notifikasi->kirim(
                $cuti['pegawai_id'],
                'Pengajuan Cuti Perlu Perbaikan',
                $keterangan,
                site_url('cuti')
            );

            return;
        }

        /* =====================================================
        * ===== STATUS: DITOLAK / DITANGGUHKAN
        * ===================================================== */
        if ($status !== 'disetujui') {

            $this->cutiModel->update($cuti['id'], [
                'status'     => $status,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $this->notifikasi->kirim(
                $cuti['pegawai_id'],
                'Status Pengajuan Cuti',
                'Pengajuan cuti Anda: ' . ucwords(str_replace('_', ' ', $status)),
                site_url('cuti')
            );

            return;
        }

        /* =====================================================
        * ===== LEVEL 1 → AKTIFKAN LEVEL 2
        * ===================================================== */
        if ((int)$approval['level'] === 1) {
            $this->approvalModel
                ->where('cuti_id', $cuti['id'])
                ->where('level', 2)
                ->where('status !=', 'menunggu') // ⬅️ PENTING
                ->set([
                    'status'     => 'menunggu',
                    'updated_at' => date('Y-m-d H:i:s'),
                ])
                ->update();

            $pejabat = $this->pengaturanCutiModel->getPejabatBerwenang();

            if ($pejabat) {
                $this->notifikasi->kirim(
                    $pejabat['id'],
                    'Persetujuan Cuti',
                    'Ada pengajuan cuti yang menunggu persetujuan Anda',
                    site_url('cuti/persetujuan')
                );
            }

            return;
        }

        /* =====================================================
        * ===== LEVEL 2 (FINAL)
        * ===================================================== */
        $jenis = $this->jenisModel->find($cuti['jenis_cuti_id']);

        if ($jenis && (int)$jenis['potong_saldo'] === 1) {
            $this->potongSaldoCuti($cuti);
        }

        $this->cutiModel->update($cuti['id'], [
            'status'     => 'disetujui',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->notifikasi->kirim(
            $cuti['pegawai_id'],
            'Cuti Disetujui',
            'Pengajuan cuti Anda telah disetujui',
            site_url('cuti')
        );
    }

    public function getCutiById(int $cutiId): array
    {
        $cuti = $this->cutiModel->find($cutiId);

        if (!$cuti) {
            throw new \Exception('Data cuti tidak ditemukan');
        }

        return $cuti;
    }

    /* =====================================================
     * PENGAJUAN ULANG
     * ===================================================== */
    public function ajukanUlang(int $cutiId, array $data)
    {
        $cuti = $this->cutiModel->find($cutiId);

        if (!$cuti) {
            throw new Exception('Data cuti tidak ditemukan');
        }

        if ($cuti['status'] !== 'perubahan') {
            throw new Exception('Tidak bisa diajukan ulang');
        }

        $pegawai = $this->pegawaiModel->find((int) $cuti['pegawai_id']);
        if (!$pegawai) {
            throw new Exception('Data pegawai tidak ditemukan');
        }

        $payloadValidasi = [
            'jenis_cuti_id'   => $data['jenis_cuti_id'] ?? $cuti['jenis_cuti_id'],
            'tanggal_mulai'   => (string) $data['tanggal_mulai'],
            'tanggal_selesai' => (string) $data['tanggal_selesai'],
        ];
        $validated = $this->validasiPengajuanCuti($pegawai, $payloadValidasi, $cutiId);
        $lamaCuti  = $validated['lama_cuti'];
        $snapshot  = $validated['snapshot'];

        // Update data cuti
        $this->cutiModel->update($cutiId, [
            'tanggal_mulai'   => $data['tanggal_mulai'],
            'tanggal_selesai' => $data['tanggal_selesai'],
            'lama_cuti'       => $lamaCuti,
            'alasan_cuti'     => $data['alasan_cuti'] ?? ($data['keterangan'] ?? $cuti['alasan_cuti']),
            'sisa_cuti_n'     => $snapshot['sisa_cuti_n'],
            'sisa_cuti_n1'    => $snapshot['sisa_cuti_n1'],
            'sisa_cuti_n2'    => $snapshot['sisa_cuti_n2'],
            'status'          => 'diajukan',
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        $this->approvalModel->where('cuti_id', $cutiId)->delete();

        // Buat approval BARU
        $this->buatApproval($cutiId, $pegawai);
    }


    /* =====================================================
     * PEMBATALAN CUTI (FULL ROLLBACK)
     * ===================================================== */
    public function batalkanCuti(int $cutiId, int $pegawaiId, string $alasan): void
    {
        $db = db_connect();
        $db->transBegin();

        try {
        if (empty(trim($alasan))) {
            throw new Exception('Alasan pembatalan wajib diisi');
        }

        $cuti = $this->cutiModel->find($cutiId);
        if (!$cuti) {
            throw new Exception('Data cuti tidak ditemukan');
        }

        if ((int)$cuti['pegawai_id'] !== $pegawaiId) {
            throw new Exception('Anda tidak berhak membatalkan cuti ini');
        }

        if (!in_array($cuti['status'], ['diajukan', 'perubahan', 'disetujui'], true)) {
            throw new Exception('Cuti tidak dapat dibatalkan');
        }

        if ($cuti['status'] === 'disetujui' && (string) $cuti['tanggal_selesai'] < date('Y-m-d')) {
            throw new Exception('Cuti yang sudah selesai dilaksanakan tidak dapat dibatalkan oleh pegawai. Hubungi admin kepegawaian jika diperlukan koreksi.');
        }

        /* === HITUNG HARI SUDAH TERPAKAI === */
        $hariTerpakai = 0;
        $hariSekarang = new DateTime(date('Y-m-d'));
        $mulai = new DateTime($cuti['tanggal_mulai']);

        if ($hariSekarang > $mulai) {
            $hariTerpakai = $this->hitungLamaCuti(
                $cuti['tanggal_mulai'],
                min($cuti['tanggal_selesai'], $hariSekarang->format('Y-m-d'))
            );
        }

        $hariBelumDipakai = max(0, (int)$cuti['lama_cuti'] - $hariTerpakai);

        /* === ROLLBACK SALDO === */
        if ($cuti['status'] === 'disetujui' && $hariBelumDipakai > 0) {

            $logs = db_connect()->table('cuti_saldo_log')
                ->where('cuti_id', $cutiId)
                ->orderBy('tahun', 'DESC')
                ->get()
                ->getResultArray();

            $sisaRollback = $hariBelumDipakai;

            foreach ($logs as $log) {

                if ($sisaRollback <= 0) break;

                $rollback = min($log['jumlah'], $sisaRollback);

                $saldo = $this->sisaCutiModel->find($log['sisa_cuti_id']);
                if (!$saldo) continue;

                $this->sisaCutiModel->update($saldo['id'], [
                    'terpakai' => max(0, $saldo['terpakai'] - $rollback),
                ]);


                db_connect()->table('cuti_saldo_log')
                    ->where('id', $log['id'])
                    ->update([
                        'jumlah'     => $log['jumlah'] - $rollback,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                $sisaRollback -= $rollback;
            }
        }

        $this->cutiModel->update($cutiId, [
            'status'     => 'dibatalkan',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $atasanId = $this->strukturModel->getAtasanPegawai($pegawaiId);
        if ($atasanId) {
            $this->notifikasi->kirim(
                $atasanId,
                'Cuti Dibatalkan',
                'Pengajuan cuti telah dibatalkan oleh pegawai. Alasan: ' . $alasan,
                site_url('cuti')
            );
        }
        if ($db->transStatus() === false) {
            throw new Exception('Gagal membatalkan cuti');
        }
        $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /* =====================================================
     * SISA CUTI
     * ===================================================== */
    public function getSisaCutiPegawai(int $pegawaiId): array
    {
        $tahun = (int)date('Y');
        $hasil = [];

        foreach ([$tahun - 2, $tahun - 1, $tahun] as $t) {
            $saldo = $this->sisaCutiModel
                ->where('pegawai_id', $pegawaiId)
                ->where('tahun', $t)
                ->first();

            $hasil[] = [
                'tahun'    => $t,
                'hak'      => (int)($saldo['hak_cuti'] ?? 0),
                'terpakai' => (int)($saldo['terpakai'] ?? 0),
                'sisa'     => (int)($saldo['sisa'] ?? 0),
            ];
        }

        return $hasil;
    }

    /* =====================================================
     * HITUNG HARI KERJA
     * ===================================================== */
    public function hitungLamaCuti(string $mulai, string $selesai): int
    {
        $start = new DateTime($mulai);
        $end   = new DateTime($selesai);
        $end->modify('+1 day');

        $libur = $this->hariLiburModel
            ->where('tanggal >=', $mulai)
            ->where('tanggal <=', $selesai)
            ->findAll();

        $tanggalLibur = array_column($libur, 'tanggal');

        $periode = new DatePeriod($start, new DateInterval('P1D'), $end);
        $jumlah  = 0;

        foreach ($periode as $tgl) {
            if ($tgl->format('N') >= 6) continue;
            if (in_array($tgl->format('Y-m-d'), $tanggalLibur)) continue;
            $jumlah++;
        }

        return $jumlah;
    }


    /* =====================================================
     * POTONG SALDO CUTI (LOG + N-2 → N)
     * ===================================================== */
    protected function potongSaldoCuti(array $cuti): void
    {
        $pegawaiId = (int)$cuti['pegawai_id'];
        $sisaButuh = (int)$cuti['lama_cuti'];
        $tahun     = (int)date('Y');

        foreach ([$tahun - 2, $tahun - 1, $tahun] as $t) {

            if ($sisaButuh <= 0) break;

            $saldo = $this->sisaCutiModel
                ->where('pegawai_id', $pegawaiId)
                ->where('tahun', $t)
                ->first();

            if (!$saldo || $saldo['sisa'] <= 0) {
                continue;
            }

            $pakai = min($saldo['sisa'], $sisaButuh);

            // UPDATE HANYA TERPAKAI
            $this->sisaCutiModel->update($saldo['id'], [
                'terpakai' => $saldo['terpakai'] + $pakai,
            ]);

            // LOG
            db_connect()->table('cuti_saldo_log')->insert([
                'cuti_id'      => $cuti['id'],
                'sisa_cuti_id' => $saldo['id'],
                'tahun'        => $t,
                'jumlah'       => $pakai,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);

            $sisaButuh -= $pakai;
        }

        if ($sisaButuh > 0) {
            throw new Exception('Sisa cuti tidak mencukupi');
        }
    }

    /**
     * Potong saldo cuti dengan opsi fleksibel untuk pencatatan cuti eksternal / SK Provinsi.
     */
    protected function potongSaldoCutiEksternal(array $cuti, bool $abaikanSaldo = false): void
    {
        $pegawaiId = (int)$cuti['pegawai_id'];
        $sisaButuh = (int)$cuti['lama_cuti'];
        $tahun     = (int)date('Y');

        foreach ([$tahun - 2, $tahun - 1, $tahun] as $t) {
            if ($sisaButuh <= 0) break;

            $saldo = $this->sisaCutiModel
                ->where('pegawai_id', $pegawaiId)
                ->where('tahun', $t)
                ->first();

            if (!$saldo || (int)$saldo['sisa'] <= 0) {
                continue;
            }

            $pakai = min((int)$saldo['sisa'], $sisaButuh);

            $this->sisaCutiModel->update($saldo['id'], [
                'terpakai' => (int)$saldo['terpakai'] + $pakai,
            ]);

            db_connect()->table('cuti_saldo_log')->insert([
                'cuti_id'      => $cuti['id'],
                'sisa_cuti_id' => $saldo['id'],
                'tahun'        => $t,
                'jumlah'       => $pakai,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);

            $sisaButuh -= $pakai;
        }

        if ($sisaButuh > 0 && !$abaikanSaldo) {
            throw new Exception('Sisa cuti tidak mencukupi');
        }
    }

    /**
     * =====================================================
     * PENCATATAN CUTI EKSTERNAL / SK PROVINSI OLEH ADMIN
     * =====================================================
     * Digunakan khusus untuk mencatatkan cuti pegawai yang
     * izin cutinya diterbitkan secara eksternal (misal: Sekretaris KPU
     * yang izin cutinya dari KPU Provinsi). Cuti langsung berstatus 'disetujui'
     * sehingga otomatis terhitung pada Rekap Kehadiran dan tidak terkena
     * penalti Alpa pada perhitungan TUKIN.
     */
    public function catatCutiEksternal(int $pegawaiId, array $data, ?int $adminId = null): int
    {
        $db = db_connect();
        $db->transBegin();

        try {
            $pegawai = $this->pegawaiModel->find($pegawaiId);
            if (!$pegawai) {
                throw new Exception('Pegawai tidak ditemukan');
            }

            $jenis = $this->jenisModel->find($data['jenis_cuti_id']);
            if (!$jenis) {
                throw new Exception('Jenis cuti tidak valid');
            }

            if (empty($data['tanggal_mulai']) || empty($data['tanggal_selesai'])) {
                throw new Exception('Tanggal mulai dan selesai cuti wajib diisi');
            }

            if ($data['tanggal_mulai'] > $data['tanggal_selesai']) {
                throw new Exception('Tanggal mulai tidak boleh melebihi tanggal selesai');
            }

            // Hitung lama hari kerja
            $lamaCuti = $this->hitungLamaCuti(
                $data['tanggal_mulai'],
                $data['tanggal_selesai']
            );

            if ($lamaCuti <= 0) {
                throw new Exception('Tanggal cuti tidak valid (tidak ada hari kerja dalam periode yang dipilih)');
            }

            // Cek apakah ada cuti aktif/disetujui pada periode yang bersinggungan
            $overlap = $this->cutiModel
                ->where('pegawai_id', $pegawaiId)
                ->whereIn('status', ['diajukan', 'disetujui'])
                ->where('tanggal_mulai <=', $data['tanggal_selesai'])
                ->where('tanggal_selesai >=', $data['tanggal_mulai'])
                ->first();

            if ($overlap) {
                throw new Exception('Pegawai sudah memiliki cuti aktif/disetujui pada rentang tanggal tersebut');
            }

            // Snapshot saldo cuti
            $tahunSekarang = (int)date('Y', strtotime($data['tanggal_mulai']));
            $snapshot = [
                'sisa_cuti_n'  => 0,
                'sisa_cuti_n1' => 0,
                'sisa_cuti_n2' => 0,
            ];

            foreach ([
                'sisa_cuti_n'  => $tahunSekarang,
                'sisa_cuti_n1' => $tahunSekarang - 1,
                'sisa_cuti_n2' => $tahunSekarang - 2,
            ] as $field => $t) {
                $saldo = $this->sisaCutiModel
                    ->where('pegawai_id', $pegawaiId)
                    ->where('tahun', $t)
                    ->first();
                $snapshot[$field] = (int)($saldo['sisa'] ?? 0);
            }

            $abaikanSaldo = !empty($data['abaikan_saldo']);
            $totalSaldo = array_sum($snapshot);

            // Validasi sisa cuti jika jenis memotong saldo dan tidak diabaikan
            if ((int)($jenis['potong_saldo'] ?? 0) === 1 && !$abaikanSaldo && $totalSaldo < $lamaCuti) {
                throw new Exception("Sisa cuti pegawai tidak mencukupi (tersedia: {$totalSaldo} hari, dibutuhkan: {$lamaCuti} hari). Centang opsi 'Tetap catat meskipun saldo tidak mencukupi' jika SK Provinsi tetap harus diberlakukan.");
            }

            // Rangkum alasan & SK Provinsi
            $alasan = trim($data['alasan_cuti'] ?? '');
            $noSk = trim($data['nomor_sk'] ?? '');
            $tglSk = trim($data['tanggal_sk'] ?? '');

            $catatanSk = [];
            if (!empty($noSk)) {
                $catatanSk[] = "SK/Izin Provinsi No: {$noSk}";
            }
            if (!empty($tglSk)) {
                $catatanSk[] = "Tgl: " . date('d-m-Y', strtotime($tglSk));
            }

            $alasanFinal = $alasan;
            if (!empty($catatanSk)) {
                $skStr = '[' . implode(', ', $catatanSk) . ']';
                $alasanFinal = !empty($alasanFinal) ? "{$skStr} {$alasanFinal}" : $skStr;
            }

            // Insert riwayat cuti langsung status 'disetujui'
            $cutiId = $this->cutiModel->insert([
                'pegawai_id'                  => $pegawaiId,
                'jenis_cuti_id'               => $data['jenis_cuti_id'],
                'tanggal_mulai'               => $data['tanggal_mulai'],
                'tanggal_selesai'             => $data['tanggal_selesai'],
                'lama_cuti'                   => $lamaCuti,
                'alasan_cuti'                 => $alasanFinal,
                'masa_kerja'                  => $data['masa_kerja'] ?? ($pegawai['masa_kerja'] ?? '-'),
                'no_hp'                       => $data['no_hp'] ?? ($pegawai['no_hp'] ?? '-'),
                'alamat_selama_cuti'          => $data['alamat_selama_cuti'] ?? ($pegawai['alamat'] ?? '-'),
                'berkas_lampiran'             => $data['berkas_lampiran'] ?? null,
                'tanda_tangan'                => 'Ya',
                'status'                      => 'disetujui',
                'sisa_cuti_n'                 => $snapshot['sisa_cuti_n'],
                'sisa_cuti_n1'                => $snapshot['sisa_cuti_n1'],
                'sisa_cuti_n2'                => $snapshot['sisa_cuti_n2'],
                'tanda_tangan_pegawai'        => null,
                'metode_tanda_tangan_pegawai' => null,
            ]);

            // Jika jenis cuti memotong saldo
            if ((int)($jenis['potong_saldo'] ?? 0) === 1) {
                $cutiRecord = [
                    'id'         => $cutiId,
                    'pegawai_id' => $pegawaiId,
                    'lama_cuti'  => $lamaCuti,
                ];
                $this->potongSaldoCutiEksternal($cutiRecord, $abaikanSaldo);
            }

            // Catat approval otomatis untuk audit trail
            $pejabat = $this->pengaturanCutiModel->getPejabatBerwenang();
            $approverId = $pejabat['id'] ?? ($adminId ?? $pegawaiId);
            $tglKeputusan = !empty($tglSk) ? date('Y-m-d H:i:s', strtotime($tglSk)) : date('Y-m-d H:i:s');

            // Level 1: Verifikasi Eksternal
            $this->approvalModel->insert([
                'cuti_id'             => $cutiId,
                'level'               => 1,
                'approver_id'         => $approverId,
                'status'              => 'disetujui',
                'keterangan'          => 'Diverifikasi Admin Kepegawaian (SK/Izin Provinsi)',
                'tanggal_keputusan'   => $tglKeputusan,
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);

            // Level 2: Pejabat Berwenang / SK Provinsi
            $this->approvalModel->insert([
                'cuti_id'             => $cutiId,
                'level'               => 2,
                'approver_id'         => $approverId,
                'status'              => 'disetujui',
                'keterangan'          => !empty($noSk) 
                    ? "Disetujui berdasarkan SK KPU Provinsi No: {$noSk}" 
                    : 'Disetujui melalui SK / Izin Eksternal Provinsi',
                'tanggal_keputusan'   => $tglKeputusan,
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);

            // Kirim notifikasi ke pegawai
            $this->notifikasi->kirim(
                $pegawaiId,
                'Cuti Eksternal Dicatatkan',
                'Data cuti Anda berdasarkan SK/Izin Eksternal telah dicatatkan dan disetujui dalam sistem.',
                site_url('cuti')
            );

            if ($db->transStatus() === false) {
                throw new Exception('Gagal menyimpan pencatatan cuti eksternal');
            }

            $db->transCommit();
            return (int) $cutiId;

        } catch (\Throwable $e) {
            $db->transRollback();
            throw $e;
        }
    }

    /**
     * Periksa apakah pegawai merupakan Sekretaris (pengajuan cuti melalui Provinsi).
     */
    public function isSekretarisPegawai(array $pegawai): bool
    {
        if (strtolower(trim((string) ($pegawai['nama_jabatan_fungsional'] ?? ''))) === 'sekretaris') {
            return true;
        }

        $jabatanId = (int) ($pegawai['jabatan_id'] ?? 0);
        if ($jabatanId > 0) {
            $jab = db_connect()->table('jabatan')
                ->select('nama')
                ->where('id', $jabatanId)
                ->get()
                ->getRowArray();

            if ($jab && strtolower(trim((string) ($jab['nama'] ?? ''))) === 'sekretaris') {
                return true;
            }
        }

        return false;
    }

    /**
     * Ambil daftar jenis cuti yang diizinkan sesuai status kepegawaian (PNS vs PPPK).
     */
    public function getJenisCutiAllowedForPegawai(array $pegawai): array
    {
        $all = $this->jenisModel->orderBy('id', 'ASC')->findAll();
        if (($pegawai['jenis_kepegawaian'] ?? '') !== 'PPPK') {
            return $all;
        }

        $allowedNames = ['cuti tahunan', 'cuti sakit', 'cuti melahirkan'];
        return array_values(array_filter($all, static function (array $j) use ($allowedNames): bool {
            return in_array(strtolower(trim((string) ($j['nama'] ?? ''))), $allowedNames, true);
        }));
    }

    /**
     * Validasi terpusat untuk pengajuan baru maupun perbaikan cuti:
     * tanggal valid, batas max_hari, hak jenis cuti PPPK, bebas overlap, dan kecukupan saldo.
     */
    private function validasiPengajuanCuti(array $pegawai, array $data, ?int $excludeCutiId = null): array
    {
        $pegawaiId = (int) $pegawai['id'];
        $jenis = $this->jenisModel->find($data['jenis_cuti_id'] ?? null);
        if (!$jenis) {
            throw new Exception('Jenis cuti tidak valid');
        }

        if (($pegawai['jenis_kepegawaian'] ?? '') === 'PPPK') {
            $allowedNames = ['cuti tahunan', 'cuti sakit', 'cuti melahirkan'];
            if (!in_array(strtolower(trim((string) ($jenis['nama'] ?? ''))), $allowedNames, true)) {
                throw new Exception('Pegawai PPPK hanya dapat mengajukan Cuti Tahunan, Cuti Sakit, atau Cuti Melahirkan.');
            }
        }

        $mulai = trim((string) ($data['tanggal_mulai'] ?? ''));
        $selesai = trim((string) ($data['tanggal_selesai'] ?? ''));
        if ($mulai === '' || $selesai === '') {
            throw new Exception('Tanggal mulai dan tanggal selesai wajib diisi');
        }
        if ($mulai > $selesai) {
            throw new Exception('Tanggal mulai tidak boleh melebihi tanggal selesai');
        }

        $lamaCuti = $this->hitungLamaCuti($mulai, $selesai);
        if ($lamaCuti <= 0) {
            throw new Exception('Tanggal cuti tidak valid (tidak ada hari kerja pada rentang tersebut)');
        }

        if (!empty($jenis['max_hari']) && (int) $jenis['max_hari'] > 0 && $lamaCuti > (int) $jenis['max_hari']) {
            throw new Exception('Maksimal pengajuan untuk jenis cuti ini adalah ' . (int) $jenis['max_hari'] . ' hari');
        }

        $overlapBuilder = $this->cutiModel
            ->where('pegawai_id', $pegawaiId)
            ->whereIn('status', ['diajukan', 'perubahan', 'disetujui'])
            ->where('tanggal_mulai <=', $selesai)
            ->where('tanggal_selesai >=', $mulai);

        if ($excludeCutiId !== null) {
            $overlapBuilder->where('id !=', $excludeCutiId);
        }

        if ($overlapBuilder->first()) {
            throw new Exception('Tanggal cuti bersinggungan dengan pengajuan cuti Anda yang masih aktif atau sudah disetujui.');
        }

        $tahun = (int) date('Y');
        $snapshot = [
            'sisa_cuti_n'  => 0,
            'sisa_cuti_n1' => 0,
            'sisa_cuti_n2' => 0,
        ];

        foreach ([
            'sisa_cuti_n'  => $tahun,
            'sisa_cuti_n1' => $tahun - 1,
            'sisa_cuti_n2' => $tahun - 2,
        ] as $field => $t) {
            $saldo = $this->sisaCutiModel
                ->where('pegawai_id', $pegawaiId)
                ->where('tahun', $t)
                ->first();

            $snapshot[$field] = (int) ($saldo['sisa'] ?? 0);
        }

        if ((int) ($jenis['potong_saldo'] ?? 0) === 1 && array_sum($snapshot) < $lamaCuti) {
            throw new Exception('Sisa cuti tidak mencukupi');
        }

        return [
            'jenis'     => $jenis,
            'lama_cuti' => $lamaCuti,
            'snapshot'  => $snapshot,
        ];
    }

}
