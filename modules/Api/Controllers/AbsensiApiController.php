<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Modules\Absensi\Controllers\AbsensiController;
use Modules\Absensi\Controllers\DeviceController;
use Modules\Absensi\Models\AbsensiModel;
use Modules\Absensi\Models\DeviceModel;
use Modules\Absensi\Models\JadwalWfaModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\UnitKerjaModel;
use Modules\PengaturanAplikasi\Models\PengaturanAplikasiModel;

class AbsensiApiController extends ResourceController
{
    public function status()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akun tidak terhubung dengan data pegawai.',
            ]);
        }

        $pegawai = (new PegawaiModel())->find($pegawaiId);
        if (!$pegawai) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data pegawai tidak ditemukan.',
            ]);
        }

        $unit = !empty($pegawai['unit_id'])
            ? (new UnitKerjaModel())->find((int) $pegawai['unit_id'])
            : null;

        $today = date('Y-m-d');
        $absensiModel = new AbsensiModel();
        $masuk  = $absensiModel->where(['pegawai_id' => $pegawaiId, 'tanggal' => $today, 'tipe' => 'masuk'])->first();
        $pulang = $absensiModel->where(['pegawai_id' => $pegawaiId, 'tanggal' => $today, 'tipe' => 'pulang'])->first();

        $deviceId = trim((string) ($this->request->getGet('device_id') ?? session('api_device_id') ?? ''));
        $deviceModel = new DeviceModel();
        $device = $deviceId !== '' ? $deviceModel->where('device_id', $deviceId)->first() : null;

        $deviceStatus = 'unregistered';
        if ($device) {
            if ((int) $device['pegawai_id'] !== $pegawaiId) {
                $deviceStatus = 'owned_by_other';
            } else {
                $deviceStatus = (string) ($device['status'] ?? 'pending');
            }
        }

        $pengaturan = (new PengaturanAplikasiModel())->find(1);
        $modeLokasi = strtolower(trim((string) ($pengaturan['mode_absensi_lokasi'] ?? 'online')));

        $wfaToday = (new JadwalWfaModel())
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal', $today)
            ->first();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'tanggal'          => $today,
                'sudah_masuk'      => $masuk !== null,
                'jam_masuk'        => $masuk['jam'] ?? null,
                'sudah_pulang'     => $pulang !== null,
                'jam_pulang'       => $pulang['jam'] ?? null,
                'device_status'    => $deviceStatus,
                'mode_lokasi'      => $modeLokasi,
                'is_wfa_today'     => $wfaToday !== null,
                'unit_kerja'       => $unit ? [
                    'nama'      => $unit['nama'] ?? '',
                    'latitude'  => isset($unit['latitude']) ? (float) $unit['latitude'] : null,
                    'longitude' => isset($unit['longitude']) ? (float) $unit['longitude'] : null,
                    'radius'    => isset($unit['radius']) ? (int) $unit['radius'] : 100,
                ] : null,
            ],
        ]);
    }

    public function submit()
    {
        $controller = new AbsensiController();
        $controller->initController($this->request, $this->response, $this->logger);
        return $controller->submit();
    }

    public function registerDevice()
    {
        $controller = new DeviceController();
        $controller->initController($this->request, $this->response, $this->logger);
        return $controller->register();
    }

    public function riwayat()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akun tidak terhubung dengan data pegawai.',
            ]);
        }

        $bulan = (string) ($this->request->getGet('bulan') ?? date('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = date('Y-m');
        }

        $startDate = $bulan . '-01';
        $endDate   = date('Y-m-t', strtotime($startDate));

        $rows = (new AbsensiModel())
            ->where('pegawai_id', $pegawaiId)
            ->where('tanggal >=', $startDate)
            ->where('tanggal <=', $endDate)
            ->orderBy('tanggal', 'DESC')
            ->orderBy('jam', 'ASC')
            ->findAll();

        $grouped = [];
        foreach ($rows as $row) {
            $tgl = $row['tanggal'];
            if (!isset($grouped[$tgl])) {
                $grouped[$tgl] = [
                    'tanggal'    => $tgl,
                    'jam_masuk'  => null,
                    'jam_pulang' => null,
                    'status_masuk' => null,
                    'jarak_masuk'  => null,
                ];
            }
            if (($row['tipe'] ?? '') === 'masuk') {
                $grouped[$tgl]['jam_masuk']    = $row['jam'] ?? null;
                $grouped[$tgl]['status_masuk'] = $row['status'] ?? null;
                $grouped[$tgl]['jarak_masuk']  = isset($row['jarak_meter']) ? (int) $row['jarak_meter'] : null;
            } elseif (($row['tipe'] ?? '') === 'pulang') {
                $grouped[$tgl]['jam_pulang'] = $row['jam'] ?? null;
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'bulan' => $bulan,
                'items' => array_values($grouped),
            ],
        ]);
    }
}
