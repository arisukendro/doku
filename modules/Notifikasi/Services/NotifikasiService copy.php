<?php

namespace Modules\Notifikasi\Services;

use Modules\Notifikasi\Models\NotifikasiModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class NotifikasiService
{
    protected $model;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->model = new NotifikasiModel();
        $this->pegawaiModel = new PegawaiModel();
    }

    public function getModel()
    {
        return $this->model;
    }

    /**
     * Kirim notifikasi ke pegawai tertentu
     */
    public function kirim($pegawaiId, $judul, $pesan, $url = null)
    {
        return $this->model->insert([
            'pegawai_id' => $pegawaiId,
            'judul'      => $judul,
            'pesan'      => $pesan,
            'open_url'   => $url,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Kirim notifikasi ke atasan dari pegawai tertentu
     */
    public function kirimKeAtasanPegawai($pegawaiId, $judul, $pesan, $url = null)
    {
        $pegawai = $this->pegawaiModel->find($pegawaiId);
        if (!$pegawai || empty($pegawai['atasan_id'])) {
            return false;
        }

        return $this->kirim($pegawai['atasan_id'], $judul, $pesan, $url);
    }

    /**
     * Ambil daftar notifikasi berdasarkan pegawai_id
     */
    public function getByPegawai($pegawaiId, $limit = 10)
    {
        return $this->model
            ->where('pegawai_id', $pegawaiId)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Tandai notifikasi sebagai dibaca
     */
    public function tandaiDibaca($id)
    {
        return $this->model->update($id, ['read_at' => date('Y-m-d H:i:s')]);
    }

    public function getUnreadByPegawai($pegawaiId, $limit = 10)
    {
        return $this->model
            ->where('pegawai_id', $pegawaiId)
            ->where('read_at', null)
            ->orderBy('created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function getPaginatedByPegawai($pegawaiId, $perPage = 10, $onlyUnread = false)
    {
        $builder = $this->model->where('pegawai_id', $pegawaiId);

        if ($onlyUnread) {
            $builder->where('read_at', null);
        }

        return [
            'data' => $builder->orderBy('created_at', 'DESC')->paginate($perPage),
            'pager' => $this->model->pager
        ];
    }

}
