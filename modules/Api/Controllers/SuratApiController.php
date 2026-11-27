<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Modules\Kepegawaian\Models\PengaturanStrukturModel;
use Modules\Notifikasi\Services\NotifikasiService;
use Modules\SuratMasuk\Models\SuratDisposisiModel;
use Modules\SuratMasuk\Models\SuratMasukLampiranModel;
use Modules\SuratMasuk\Models\SuratMasukModel;
use Modules\User\Models\UserModel;

class SuratApiController extends ResourceController
{
    public function suratMasuk()
    {
        $userId    = (int) (session('user_id') ?? 0);
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $level     = (string) (session('level') ?? '');
        $q         = trim((string) ($this->request->getGet('q') ?? ''));

        $model = new SuratMasukModel();
        $canViewAll = $level === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk');
        $canViewRahasia = $canViewAll || ($pegawaiId > 0 && (new PengaturanStrukturModel())->isPejabatPegawai($pegawaiId));

        $builder = $model->select('surat_masuk.*');
        if (!$canViewAll && $userId > 0) {
            $builder->join('surat_disposisi sd', 'sd.surat_masuk_id = surat_masuk.id', 'inner')
                ->where('sd.ke_user_id', $userId)
                ->groupBy('surat_masuk.id');
        }
        if (!$canViewRahasia) {
            $builder->where("COALESCE(surat_masuk.sifat_surat, 'Biasa') !=", 'Rahasia');
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('surat_masuk.perihal', $q)
                ->orLike('surat_masuk.pengirim', $q)
                ->orLike('surat_masuk.nomor_surat', $q)
                ->orLike('surat_masuk.no_agenda', $q)
                ->groupEnd();
        }

        $rows = $builder->orderBy('surat_masuk.tanggal_diterima', 'DESC')->findAll(30);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $rows,
        ]);
    }

    public function suratDetail(int $id)
    {
        $surat = (new SuratMasukModel())->find($id);
        if (!$surat) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Surat masuk tidak ditemukan.',
            ]);
        }

        $lampiran  = (new SuratMasukLampiranModel())->where('surat_masuk_id', $id)->findAll();
        $disposisi = (new SuratDisposisiModel())->getBySurat($id);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'surat'     => $surat,
                'lampiran'  => $lampiran,
                'disposisi' => $disposisi,
            ],
        ]);
    }

    public function disposisiInbox()
    {
        $userId    = (int) (session('user_id') ?? 0);
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $level     = (string) (session('level') ?? '');

        if ($userId <= 0 || $pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses disposisi hanya untuk pegawai.',
            ]);
        }

        $disposisiModel = new SuratDisposisiModel();
        $inbox = $disposisiModel->getInbox($userId);

        $canViewRahasia = $level === 'admin'
            || has_legacy_operator_access()
            || has_app_role('operator_surat_masuk')
            || (new PengaturanStrukturModel())->isPejabatPegawai($pegawaiId);

        if (!$canViewRahasia) {
            $inbox = array_values(array_filter($inbox, static function (array $row): bool {
                return ($row['sifat_surat'] ?? 'Biasa') !== 'Rahasia';
            }));
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $inbox,
        ]);
    }

    public function disposisiTujuan()
    {
        $userId    = (int) (session('user_id') ?? 0);
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($userId <= 0 || $pegawaiId <= 0) {
            return $this->response->setJSON(['status' => 'success', 'data' => []]);
        }

        $tujuan = (new PengaturanStrukturModel())->getDisposisiTargetUsers($pegawaiId, $userId);
        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $tujuan,
        ]);
    }

    public function kirimDisposisi()
    {
        $userId    = (int) (session('user_id') ?? 0);
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        if ($userId <= 0 || $pegawaiId <= 0) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akses disposisi hanya untuk pegawai.',
            ]);
        }

        $input     = $this->request->getJSON(true) ?? $this->request->getPost();
        $suratId   = (int) ($input['surat_masuk_id'] ?? 0);
        $catatan   = trim((string) ($input['catatan'] ?? ''));
        $keUserIds = $input['ke_user_id'] ?? [];
        $keUserIds = is_array($keUserIds) ? $keUserIds : [$keUserIds];
        $keUserIds = array_values(array_unique(array_filter(array_map('intval', $keUserIds), static fn (int $id): bool => $id > 0 && $id !== $userId)));

        if ($suratId <= 0 || mb_strlen($catatan) < 3 || empty($keUserIds)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'Surat, tujuan disposisi, dan catatan (min 3 karakter) wajib diisi.',
            ]);
        }

        $surat = (new SuratMasukModel())->find($suratId);
        if (!$surat) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Surat tidak ditemukan.',
            ]);
        }

        $disposisiModel = new SuratDisposisiModel();
        if (!$disposisiModel->hasSuratInInbox($userId, $suratId)) {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Anda tidak berhak meneruskan disposisi surat ini.',
            ]);
        }

        $userModel = new UserModel();
        $dariUser  = $userModel->find($userId);
        $notif     = new NotifikasiService();
        $sent      = 0;

        foreach ($keUserIds as $keUserId) {
            if ($disposisiModel->isDuplicateRecent($suratId, $userId, $keUserId, $catatan, 60)) {
                continue;
            }
            $disposisiModel->insert([
                'surat_masuk_id' => $suratId,
                'dari_user_id'   => $userId,
                'ke_user_id'     => $keUserId,
                'catatan'        => $catatan,
                'status_baca'    => 'belum',
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
            $sent++;

            $keUser = $userModel->find($keUserId);
            if ($keUser && !empty($keUser['pegawai_id'])) {
                $notif->kirim(
                    (int) $keUser['pegawai_id'],
                    'Disposisi Baru',
                    'Anda menerima disposisi dari ' . ($dariUser['nama'] ?? $dariUser['username'] ?? 'atasan') . ' terkait surat: ' . $surat['perihal'],
                    'suratmasuk/detil/' . $suratId
                );
            }
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => $sent > 0 ? 'Disposisi berhasil dikirim.' : 'Disposisi yang sama baru saja dikirim.',
        ]);
    }
}
