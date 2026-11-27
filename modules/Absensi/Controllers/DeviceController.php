<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\DeviceModel;

class DeviceController extends BaseController
{
    protected $deviceModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->deviceModel  = new \Modules\Absensi\Models\DeviceModel();
        $this->pegawaiModel = new \Modules\Kepegawaian\Models\PegawaiModel();
    }

    public function register()
    {
        $input = $this->request->getJSON(true);
        $pegawaiId = session()->get('pegawai_id');

        if (!$pegawaiId) {
            return $this->response->setJSON(['status'=>'error','message'=>'Silakan login ulang.']);
        }

        $deviceId = $input['device_id'];
        $hash = hash('sha256', $deviceId);

        $model = new DeviceModel();

        // Cek device_id apakah sudah ada
        $exist = $model->where('device_id', $deviceId)->first();

        // ---------------------------------------------------------------------
        // 1. DEVICE SUDAH ADA DAN MILIK ORANG LAIN
        // ---------------------------------------------------------------------
        if ($exist && $exist['pegawai_id'] != $pegawaiId) {
            return $this->response->setJSON([
                'status'=>'error',
                'message'=>'Perangkat ini sudah terdaftar untuk pegawai lain.'
            ]);
        }

        // ---------------------------------------------------------------------
        // 2. DEVICE SUDAH ADA DAN MILIK PEGawai INI → UPDATE SAJA
        // ---------------------------------------------------------------------
        if ($exist && $exist['pegawai_id'] == $pegawaiId) {

            $model->update($exist['id'], [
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
                'status'            => 'pending'
            ]);

            return $this->response->setJSON([
                'status'=>'success',
                'message'=>'Perangkat diperbarui & menunggu persetujuan admin.'
            ]);
        }

        // ---------------------------------------------------------------------
        // 3. DEVICE BARU → INSERT
        // ---------------------------------------------------------------------

        // Disable perangkat lama pegawai (jangan delete!)
        $model->where('pegawai_id', $pegawaiId)->set(['status' => 'disabled'])->update();

        $model->insert([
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
        ]);

        return $this->response->setJSON([
            'status'=>'success',
            'message'=>'Perangkat berhasil didaftarkan & menunggu persetujuan admin.'
        ]);
    }


    public function check()
    {
        $pegawaiId = session('pegawai_id');
        $deviceId  = $this->request->getJSON(true)['device_id'] ?? null;

        if (!$pegawaiId || !$deviceId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request'
            ]);
        }

        // Device yg sedang dipakai sekarang
        $current = $this->deviceModel
            ->where('device_id', $deviceId)
            ->first();

        // Device yg terdaftar milik user
        $registered = $this->deviceModel
            ->where('pegawai_id', $pegawaiId)
            ->first();

        // ======================================================
        // 1. DEVICE TIDAK ADA DI DB
        // ======================================================
        if (!$current) {

            // User belum punya device → boleh daftar
            if (!$registered) {
                return $this->response->setJSON([
                    'status' => 'available_for_registration'
                ]);
            }

            // User sudah punya device → device ini bukan device miliknya
            return $this->response->setJSON([
                'status' => 'not_your_registered_device',
                'message' => 'Anda sudah memiliki perangkat terdaftar.'
            ]);
        }

        // ======================================================
        // 2. DEVICE ADA, TAPI MILIK ORANG LAIN
        // ======================================================
        if ($current['pegawai_id'] != $pegawaiId) {

            $pemilik = $this->pegawaiModel->find($current['pegawai_id']);

            return $this->response->setJSON([
                'status'  => 'owned_by_other',
                'owner'   => $pemilik['nama'] ?? 'Tidak diketahui'
            ]);
        }

        // ======================================================
        // 3. DEVICE MILIK USER → OK
        // ======================================================
        return $this->response->setJSON([
            'status' => 'owned_by_you',
            'device' => $current
        ]);
    }


}
