<?php

namespace Modules\Notifikasi\Services;

use Modules\Notifikasi\Models\NotifikasiModel;

class NotifikasiService
{
    protected $model;

    public function __construct()
    {
        $this->model = new NotifikasiModel();
    }

    public function getModel()
    {
        return $this->model;
    }


    public function find(int $id)
    {
        return $this->model->find($id);
    }


    /**
     * Kirim notifikasi ke pegawai tertentu
     */
    public function kirim(int $pegawaiId, string $judul, string $pesan, ?string $url = null)
    {
        if (!$pegawaiId) {
            return false;
        }

        $insertId = $this->model->insert([
            'pegawai_id' => $pegawaiId,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'open_url'   => $url,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($insertId) {
            try {
                $fcm = new \Modules\Notifikasi\Libraries\FcmService();
                $fcm->sendToPegawai($pegawaiId, $judul, $pesan, [
                    'notif_id' => (string) $insertId,
                    'open_url' => (string) ($url ?? ''),
                ]);
            } catch (\Throwable $e) {
                log_message('warning', '[NotifikasiService] FCM push gagal: ' . $e->getMessage());
            }
        }

        return $insertId;
    }

    /**
     * Ambil daftar notifikasi pegawai
     */
    public function getByPegawai(int $pegawaiId, int $limit = 10)
    {
        return $this->model
            ->where('pegawai_id', $pegawaiId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Ambil notifikasi belum dibaca
     */
    public function getUnreadByPegawai(int $pegawaiId, int $limit = 10, ?int $recentDays = null)
    {
        $builder = $this->model
            ->where('pegawai_id', $pegawaiId)
            ->where('read_at', null)
            ->orderBy('created_at', 'DESC');

        if ($recentDays !== null && $recentDays > 0) {
            $threshold = date('Y-m-d H:i:s', strtotime("-{$recentDays} days"));
            $builder->where('created_at >=', $threshold);
        }

        return $builder
            ->limit($limit)
            ->findAll();
    }

    /**
     * Tandai notifikasi dibaca
     */
    public function tandaiDibaca(int $id)
    {
        return $this->model->update($id, [
            'read_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Pagination notifikasi
     */
    public function getPaginatedByPegawai(int $pegawaiId, int $perPage = 10, bool $onlyUnread = false)
    {
        $builder = $this->model->where('pegawai_id', $pegawaiId);

        if ($onlyUnread) {
            $builder->where('read_at', null);
        }

        return [
            'data'  => $builder->orderBy('created_at', 'DESC')->paginate($perPage),
            'pager' => $this->model->pager
        ];
    }
}
