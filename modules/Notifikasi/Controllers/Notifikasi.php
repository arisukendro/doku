<?php

namespace Modules\Notifikasi\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Notifikasi\Services\NotifikasiService;
use Modules\Notifikasi\Models\NotifikasiModel;

class Notifikasi extends BaseController
{
    protected $notifService;
    protected $notifModel;

    public function __construct()
    {
        $this->notifService = new NotifikasiService();

    }

    public function index()
    {
        $pegawaiId = session('pegawai_id');
        $filter = $this->request->getGet('filter'); // 'unread' atau null

        $result = $this->notifService->getPaginatedByPegawai(
            $pegawaiId,
            10,
            $filter === 'unread'
        );

        return view('Modules\Notifikasi\Views\index', [
            'title'  => 'Notifikasi',
            'notifs' => $result['data'],
            'pager'  => $result['pager'],
            'filter' => $filter
        ]);
    }

    public function baca($id)
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $notif = $this->notifService->find($id);

        if (!$notif || (int) ($notif['pegawai_id'] ?? 0) !== $pegawaiId) {
            return redirect()->back()->with('error', 'Notifikasi tidak ditemukan.');
        }

        if ($notif) {
            $this->notifService->tandaiDibaca($id);
            if (!empty($notif['open_url'])) {
                return redirect()->to($notif['open_url']);
            }
        }

        return redirect()->back();
    }

    public function tandaiSemuaDibaca()
    {
        $pegawaiId = session('pegawai_id');
        if (!$pegawaiId) {
            return redirect()->back()->with('error', 'Pegawai tidak ditemukan di sesi.');
        }

        $this->notifService->getModel()
            ->where('pegawai_id', $pegawaiId)
            ->where('read_at', null)
            ->set('read_at', date('Y-m-d H:i:s'))
            ->update();

        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
