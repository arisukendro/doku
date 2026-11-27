<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Modules\Notifikasi\Services\NotifikasiService;

class NotifikasiApiController extends ResourceController
{
    protected NotifikasiService $notifService;

    public function __construct()
    {
        $this->notifService = new NotifikasiService();
    }

    public function index()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setJSON([
                'status' => 'success',
                'data'   => [
                    'items'        => [],
                    'unread_count' => 0,
                    'page'         => 1,
                    'has_more'     => false,
                ],
            ]);
        }

        $filter  = (string) ($this->request->getGet('filter') ?? '');
        $page    = max(1, (int) ($this->request->getGet('page') ?? 1));
        $perPage = min(50, max(5, (int) ($this->request->getGet('per_page') ?? 20)));

        $model = $this->notifService->getModel();

        $unreadCount = (int) $model
            ->where('pegawai_id', $pegawaiId)
            ->where('read_at', null)
            ->countAllResults(true);

        $builder = $model->where('pegawai_id', $pegawaiId);
        if ($filter === 'unread') {
            $builder->where('read_at', null);
        }

        $items = $builder
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, 'default', $page);

        $pager = $model->pager;
        $hasMore = $pager ? ($pager->getCurrentPage() < $pager->getPageCount()) : false;

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'items'        => $items,
                'unread_count' => $unreadCount,
                'page'         => $page,
                'has_more'     => $hasMore,
            ],
        ]);
    }

    public function markRead(int $id)
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $notif = $this->notifService->find($id);

        if (!$notif || (int) ($notif['pegawai_id'] ?? 0) !== $pegawaiId) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Notifikasi tidak ditemukan.',
            ]);
        }

        if (empty($notif['read_at'])) {
            $this->notifService->tandaiDibaca($id);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Notifikasi ditandai sudah dibaca.',
        ]);
    }

    public function markAllRead()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Pegawai tidak ditemukan.',
            ]);
        }

        $this->notifService->getModel()
            ->where('pegawai_id', $pegawaiId)
            ->where('read_at', null)
            ->set('read_at', date('Y-m-d H:i:s'))
            ->update();

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Semua notifikasi ditandai sudah dibaca.',
        ]);
    }
}
