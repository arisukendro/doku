<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\DeviceModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class PerangkatPegawaiController extends BaseController
{
    protected $deviceModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->deviceModel  = new DeviceModel();
        $this->pegawaiModel = new PegawaiModel();
    }

    public function index()
    {
        $pegawaiId = session('pegawai_id');

        if (!$pegawaiId) {
            return redirect()->to('/auth/login')->with('error', 'Silakan login ulang.');
        }

        // Semua device milik pegawai
        $devices = $this->deviceModel
            ->where('pegawai_id', $pegawaiId)
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        $pager = $this->deviceModel->pager;

        return view('Modules\Absensi\Views\perangkat_pegawai', [
            'devices' => $devices,
            'pager'   => $pager
        ]);
    }

    /**
     * Ajukan perangkat baru → disable perangkat lama + insert pending
     */
    public function ajukan()
    {
        $pegawaiId = session('pegawai_id');
        if (!$pegawaiId) {
            return $this->response->setJSON(['status'=>'error','message'=>'Silakan login ulang.']);
        }

        $input = $this->request->getJSON(true);
        $deviceId = $input['device_id'] ?? null;

        if (!$deviceId) {
            return $this->response->setJSON(['status'=>'error','message'=>'Device ID tidak ditemukan.']);
        }

        // Device baru yang sedang dipakai (localStorage)
        $hash = hash('sha256', $deviceId);

        // DATA DEVICE BARU
        $dataBaru = [
            'pegawai_id'        => $pegawaiId,
            'device_id'         => $deviceId,
            'device_token_hash' => $hash,
            'user_agent'        => $input['user_agent'],
            'platform'          => $input['platform'],
            'browser'           => $input['browser'],
            'device_memory'     => $input['device_memory'],
            'cpu_core'          => $input['cpu_core'],
            'touch_points'      => $input['touch_points'],
            'screen_width'      => $input['screen_width'],
            'screen_height'     => $input['screen_height'],
            'fingerprint_json'  => json_encode($input),
            'ip_register'       => $this->request->getIPAddress(),
            'status'            => 'pending'
        ];

        // 🔥 Disable SEMUA perangkat lama yg approved
        $this->deviceModel
            ->where('pegawai_id', $pegawaiId)
            ->where('status', 'approved')
            ->set(['status' => 'disabled'])
            ->update();

        // Insert perangkat baru (pending)
        $this->deviceModel->insert($dataBaru);
        session()->setFlashdata('success', 'Pengajuan perangkat baru berhasil. Menunggu persetujuan admin.');

        return $this->response->setJSON([
            'status' => 'success',
            'message' => null
        ]);
    }
}
