<?php

namespace Modules\Absensi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Absensi\Models\DeviceModel;
use Modules\Notifikasi\Libraries\NotifikasiService;

class AdminDeviceController extends BaseController
{

    public function index()
    {
        $deviceModel = new DeviceModel();

        $q      = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));
        $os     = trim((string) $this->request->getGet('os'));

        $builder = $deviceModel
            ->select('pegawai_device.*, pegawai.nama as nama_pegawai, jabatan.nama as nama_jabatan, unit_kerja.singkatan as singkatan_unit')
            ->join('pegawai', 'pegawai.id = pegawai_device.pegawai_id', 'left')
            ->join('jabatan', 'jabatan.id = pegawai.jabatan_id', 'left')
            ->join('unit_kerja', 'unit_kerja.id = pegawai.unit_id', 'left');

        // FILTER q (nama pegawai / device_id)
        if ($q) {
            $builder->groupStart()
                ->like('pegawai.nama', $q)
                ->orLike('pegawai_device.device_id', $q)
                ->groupEnd();
        }

        // FILTER status
        if ($status) {
            $builder->where('pegawai_device.status', $status);
        }

        // FILTER OS (berdasarkan user_agent/platform)
        if ($os !== '') {
            switch ($os) {
                case 'android':
                    $builder->like('LOWER(pegawai_device.user_agent)', 'android', false);
                    break;
                case 'ios':
                    $builder->groupStart()
                        ->like('LOWER(pegawai_device.user_agent)', 'iphone', false)
                        ->orLike('LOWER(pegawai_device.user_agent)', 'ipad', false)
                        ->orLike('LOWER(pegawai_device.user_agent)', 'ipod', false)
                        ->groupEnd();
                    break;
                case 'windows':
                    $builder->groupStart()
                        ->like('LOWER(pegawai_device.user_agent)', 'windows nt', false)
                        ->orLike('LOWER(pegawai_device.platform)', 'win', false)
                        ->groupEnd();
                    break;
                case 'macos':
                    $builder->groupStart()
                        ->like('LOWER(pegawai_device.user_agent)', 'mac os x', false)
                        ->orLike('LOWER(pegawai_device.platform)', 'mac', false)
                        ->groupEnd();
                    break;
                case 'linux':
                    $builder->groupStart()
                        ->like('LOWER(pegawai_device.user_agent)', 'linux', false)
                        ->orLike('LOWER(pegawai_device.platform)', 'linux', false)
                        ->groupEnd();
                    break;
                case 'chromeos':
                    $builder->like('LOWER(pegawai_device.user_agent)', 'cros', false);
                    break;
            }
        }

        $builder->orderBy('pegawai_device.created_at', 'DESC');

        $devices = $builder->paginate(10, 'default');
        $pager   = $deviceModel->pager;

        return view('Modules\Absensi\Views\admin\device_list', [
            'devices' => $devices,
            'pager'   => $pager,
            'q'       => $q,
            'status'  => $status,
            'os'      => $os,
        ]);
    }


    /* ==============================================================
       APPROVE → Nonaktifkan device lain milik pegawai
       ============================================================== */
    public function approve($id)
    {
        $deviceModel = new DeviceModel();

        // Ambil device yang akan diapprove
        $device = $deviceModel->find($id);

        if (!$device) {
            return redirect()->back()->with('error', 'Perangkat tidak ditemukan.');
        }

        $pegawaiId = $device['pegawai_id'];

        // 1️⃣ Disable semua device lainnya
        $deviceModel->where('pegawai_id', $pegawaiId)
                    ->where('id !=', $id)
                    ->set(['status' => 'disabled'])
                    ->update();

        // 2️⃣ Approve device ini
        $deviceModel->update($id, ['status' => 'approved']);

        // ===kirim notif ke pegawai ===
        $this->notifikasiService->kirim(
            $pegawaiId,
            'Perangkat Disetujui',
            'Perangkat Anda telah diaktifkan dan dapat digunakan.',
            '/perangkat-hp' 
        );

        return redirect()->back()->with('success', 'Perangkat disetujui. Perangkat lain milik pegawai ini otomatis dinonaktifkan.');
    }


    public function reject($id)
    {
        $deviceModel = new DeviceModel();
        $deviceModel->update($id, ['status' => 'rejected']);

        // ===kirim notif ke pegawai ===
        $this->notifikasiService->kirim(
            $pegawaiId,
            'Perangkat Ditolak',
            'Perangkat Anda ditolak. Silakan ajukan perangkat lain jika diperlukan atau hubungi Admin.',
            '/perangkat-hp' 
        );
        return redirect()->back()->with('success', 'Perangkat ditolak.');
    }


    public function disable($id)
    {
        $deviceModel = new DeviceModel();
        $deviceModel->update($id, ['status' => 'disabled']);

        return redirect()->back()->with('success', 'Perangkat dinonaktifkan.');
    }
}
