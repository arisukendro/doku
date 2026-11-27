<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;
use Modules\Kepegawaian\Models\CutiApprovalModel;
use Modules\Kepegawaian\Models\CutiJenisModel;
use Modules\Kepegawaian\Models\CutiModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Services\CutiService;

class CutiApiController extends ResourceController
{
    protected CutiService $cutiService;

    public function __construct()
    {
        $this->cutiService = new CutiService();
    }

    public function index()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses cuti hanya untuk pegawai.',
            ]);
        }

        $cutiModel = new CutiModel();
        $rows = $cutiModel
            ->select('riwayat_cuti.*, cuti_jenis.nama AS jenis_cuti')
            ->join('cuti_jenis', 'cuti_jenis.id = riwayat_cuti.jenis_cuti_id', 'left')
            ->where('riwayat_cuti.pegawai_id', $pegawaiId)
            ->orderBy('riwayat_cuti.created_at', 'DESC')
            ->findAll(30);

        $sisaCuti = $this->cutiService->getSisaCutiPegawai($pegawaiId);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'sisa_cuti' => $sisaCuti,
                'items'     => $rows,
            ],
        ]);
    }

    public function jenisList()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $pegawai = $pegawaiId > 0 ? (new PegawaiModel())->find($pegawaiId) : null;

        if ($pegawai) {
            $jenis = $this->cutiService->getJenisCutiAllowedForPegawai($pegawai);
        } else {
            $jenis = (new CutiJenisModel())->findAll();
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $jenis,
        ]);
    }

    public function detail(int $id)
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $level     = (string) (session('level') ?? '');

        $cuti = (new CutiModel())
            ->select('riwayat_cuti.*, cuti_jenis.nama AS jenis_cuti, pegawai.nama AS nama_pegawai, pegawai.nip')
            ->join('cuti_jenis', 'cuti_jenis.id = riwayat_cuti.jenis_cuti_id', 'left')
            ->join('pegawai', 'pegawai.id = riwayat_cuti.pegawai_id', 'left')
            ->where('riwayat_cuti.id', $id)
            ->first();

        if (!$cuti) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data cuti tidak ditemukan.',
            ]);
        }

        $approvalModel = new CutiApprovalModel();
        $approvals = $approvalModel
            ->select('cuti_approval.*, pegawai.nama AS nama_approver')
            ->join('pegawai', 'pegawai.id = cuti_approval.approver_id', 'left')
            ->where('cuti_approval.cuti_id', $id)
            ->orderBy('cuti_approval.level', 'ASC')
            ->findAll();

        $isOwner    = (int) $cuti['pegawai_id'] === $pegawaiId;
        $isApprover = in_array($pegawaiId, array_map('intval', array_column($approvals, 'approver_id')), true);
        if (!$isOwner && !$isApprover && $level !== 'admin') {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Anda tidak berhak mengakses data cuti ini.',
            ]);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'cuti'      => $cuti,
                'approvals' => $approvals,
            ],
        ]);
    }

    public function store()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses pengajuan cuti hanya untuk pegawai.',
            ]);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        try {
            $cutiId = $this->cutiService->ajukanCuti($pegawaiId, [
                'jenis_cuti_id'      => (int) ($input['jenis_cuti_id'] ?? 0),
                'tanggal_mulai'      => trim((string) ($input['tanggal_mulai'] ?? '')),
                'tanggal_selesai'    => trim((string) ($input['tanggal_selesai'] ?? '')),
                'alasan_cuti'        => trim((string) ($input['alasan_cuti'] ?? '')),
                'alamat_selama_cuti' => trim((string) ($input['alamat_selama_cuti'] ?? '')),
                'no_hp'              => trim((string) ($input['no_hp'] ?? '')),
            ]);

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Pengajuan cuti berhasil dikirim.',
                'data'    => ['cuti_id' => $cutiId],
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function persetujuanList()
    {
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses persetujuan hanya untuk pegawai.',
            ]);
        }

        $rows = (new CutiApprovalModel())
            ->select('cuti_approval.*, riwayat_cuti.tanggal_mulai, riwayat_cuti.tanggal_selesai, riwayat_cuti.lama_cuti, riwayat_cuti.alasan_cuti, riwayat_cuti.status AS status_cuti, cuti_jenis.nama AS jenis_cuti, pegawai.nama AS nama_pemohon, pegawai.nip')
            ->join('riwayat_cuti', 'riwayat_cuti.id = cuti_approval.cuti_id')
            ->join('cuti_jenis', 'cuti_jenis.id = riwayat_cuti.jenis_cuti_id', 'left')
            ->join('pegawai', 'pegawai.id = riwayat_cuti.pegawai_id', 'left')
            ->where('cuti_approval.approver_id', $pegawaiId)
            ->where('cuti_approval.status', 'menunggu')
            ->orderBy('cuti_approval.created_at', 'DESC')
            ->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $rows,
        ]);
    }

    public function prosesPersetujuan(int $approvalId)
    {
        helper(['tandatangan']);

        $approverId = (int) (session('pegawai_id') ?? 0);
        if ($approverId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Sesi pegawai tidak valid.',
            ]);
        }

        $approval = (new CutiApprovalModel())->find($approvalId);
        if (!$approval || (int) $approval['approver_id'] !== $approverId) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Anda tidak berhak memproses persetujuan ini.',
            ]);
        }

        $input      = $this->request->getJSON(true) ?? $this->request->getPost();
        $status     = trim((string) ($input['status'] ?? ''));
        $keterangan = trim((string) ($input['keterangan'] ?? ''));

        $db = Database::connect();
        $db->transBegin();
        try {
            $this->cutiService->prosesPersetujuan(
                $approvalId,
                $approverId,
                $status,
                $keterangan,
                $input['metode_ttd'] ?? 'qr',
                $input['tanda_tangan_canvas'] ?? null,
                (string) ($input['tanda_tangan_canvas_filled'] ?? '0')
            );
            $db->transCommit();

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Persetujuan cuti berhasil diproses.',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }
}
