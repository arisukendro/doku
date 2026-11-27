<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Modules\AgendaKegiatan\Models\AgendaKegiatanLampiranModel;
use Modules\AgendaKegiatan\Models\AgendaKegiatanModel;
use Modules\JadwalPiket\Models\JadwalPiketModel;

class AgendaPiketApiController extends ResourceController
{
    public function agendaList()
    {
        $bulan = trim((string) ($this->request->getGet('bulan') ?? ''));
        $model = new AgendaKegiatanModel();

        $builder = $model->select('agenda_kegiatan.*');
        if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $builder->where('tanggal >=', $bulan . '-01')
                ->where('tanggal <=', date('Y-m-t', strtotime($bulan . '-01')));
        }

        $rows = $builder->orderBy('tanggal', 'DESC')->findAll(40);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $rows,
        ]);
    }

    public function agendaDetail(int $id)
    {
        $agenda = (new AgendaKegiatanModel())->find($id);
        if (!$agenda) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Agenda kegiatan tidak ditemukan.',
            ]);
        }

        $lampiran = (new AgendaKegiatanLampiranModel())
            ->where('agenda_id', $id)
            ->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'agenda'   => $agenda,
                'lampiran' => $lampiran,
            ],
        ]);
    }

    public function jadwalPiket()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $bulan     = trim((string) ($this->request->getGet('bulan') ?? date('Y-m')));
        $onlyMine  = ($this->request->getGet('mine') ?? '0') === '1';

        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = date('Y-m');
        }

        $model = new JadwalPiketModel();
        $builder = $model->select('jadwal_piket.*, pegawai.nama AS nama_pegawai')
            ->join('pegawai', 'pegawai.id = jadwal_piket.pegawai_id', 'left')
            ->where('jadwal_piket.tanggal >=', $bulan . '-01')
            ->where('jadwal_piket.tanggal <=', date('Y-m-t', strtotime($bulan . '-01')));

        if ($onlyMine && $pegawaiId > 0) {
            $builder->where('jadwal_piket.pegawai_id', $pegawaiId);
        }

        $rows = $builder
            ->orderBy('jadwal_piket.tanggal', 'ASC')
            ->orderBy('jadwal_piket.shift_key', 'ASC')
            ->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'bulan' => $bulan,
                'items' => $rows,
            ],
        ]);
    }
}
