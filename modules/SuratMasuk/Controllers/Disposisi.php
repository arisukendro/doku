<?php

namespace Modules\SuratMasuk\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\SuratMasuk\Models\SuratDisposisiModel;
use Modules\SuratMasuk\Models\SuratMasukModel;
use Modules\User\Models\UserModel;
use Modules\Notifikasi\Services\NotifikasiService;

class Disposisi extends BaseController
{
    protected $disposisiModel;
    protected $suratMasukModel;
    protected $userModel;

    public function __construct()
    {
        $this->disposisiModel = new SuratDisposisiModel();
        $this->suratMasukModel = new SuratMasukModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = (int) (session('user_id') ?? 0);
        $pegawaiId = (int) (session('pegawai_id') ?? 0);
        $level = (string) (session('level') ?? '');

        if ($userId < 1 || $pegawaiId < 1) {
            return redirect()->to('/dashboard')->with('error', 'Akses disposisi hanya untuk pegawai.');
        }

        $canViewRahasia = $this->canViewRahasia($level, $pegawaiId);
        $inbox = $this->disposisiModel->getInboxPaginated($userId, 10, 'default', $canViewRahasia);
        $this->disposisiModel->markIdsRead($userId, array_column($inbox, 'id'));
        $tujuan = $this->getBawahanUserList($pegawaiId, $userId);

        return view('Modules\SuratMasuk\Views\disposisi_index', [
            'title' => 'Disposisi',
            'inbox' => $inbox,
            'tujuanDisposisi' => $tujuan,
            'pager' => $this->disposisiModel->pager,
        ]);
    }

    public function kirim()
    {
        $userId = (int) (session('user_id') ?? 0);
        $pegawaiId = (int) (session('pegawai_id') ?? 0);

        if ($userId < 1 || $pegawaiId < 1) {
            return redirect()->to('/dashboard')->with('error', 'Akses disposisi hanya untuk pegawai.');
        }

        $rules = [
            'surat_masuk_id' => 'required|integer',
            'catatan' => 'required|string|min_length[3]',
            'ke_user_id' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $suratId = (int) $this->request->getPost('surat_masuk_id');
        $catatan = trim((string) $this->request->getPost('catatan'));
        if (mb_strlen($catatan) < 3) {
            return redirect()->back()->withInput()->with('error', 'Catatan disposisi minimal 3 karakter.');
        }

        $keUserIds = $this->request->getPost('ke_user_id');
        $keUserIds = is_array($keUserIds) ? $keUserIds : [$keUserIds];
        $keUserIds = array_values(array_unique(array_filter(array_map('intval', $keUserIds), static fn(int $id): bool => $id > 0 && $id !== $userId)));

        if (empty($keUserIds)) {
            return redirect()->back()->withInput()->with('error', 'Tujuan disposisi wajib dipilih.');
        }

        $surat = $this->suratMasukModel->find($suratId);
        if (! $surat) {
            return redirect()->back()->withInput()->with('error', 'Surat tidak ditemukan.');
        }

        $level = (string) (session('level') ?? '');
        $isRahasia = ($surat['sifat_surat'] ?? 'Biasa') === 'Rahasia';
        if ($isRahasia && ! $this->canViewRahasia($level, $pegawaiId)) {
            return redirect()->to('/disposisi')->with('error', 'Surat bersifat rahasia hanya dapat diakses pejabat/admin/operator.');
        }

        if (! $this->disposisiModel->hasSuratInInbox($userId, $suratId)) {
            return redirect()->back()->withInput()->with('error', 'Anda tidak berhak meneruskan disposisi surat ini.');
        }

        $tujuanDisposisi = $this->getBawahanUserList($pegawaiId, $userId);
        if ($isRahasia) {
            $tujuanDisposisi = $this->filterTujuanRahasia($tujuanDisposisi);
        }
        $allowedUserIds = array_map(static fn(array $u): int => (int) $u['id'], $tujuanDisposisi);
        $allowedMap = array_fill_keys($allowedUserIds, true);

        foreach ($keUserIds as $keUserId) {
            if (! isset($allowedMap[$keUserId])) {
                return redirect()->back()->withInput()->with('error', $isRahasia
                    ? 'Untuk surat Rahasia, disposisi hanya dapat ditujukan kepada pejabat/admin/operator.'
                    : 'Terdapat tujuan disposisi yang tidak valid (bukan selevel/bawahan).');
            }
        }

        $dariUser = $this->userModel->find($userId);
        $notif = new NotifikasiService();
        $insertedCount = 0;

        foreach ($keUserIds as $keUserId) {
            if ($this->disposisiModel->isDuplicateRecent($suratId, $userId, $keUserId, $catatan, 60)) {
                continue;
            }

            $this->disposisiModel->insert([
                'surat_masuk_id' => $suratId,
                'dari_user_id' => $userId,
                'ke_user_id' => $keUserId,
                'catatan' => $catatan,
                'status_baca' => 'belum',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            $insertedCount++;

            $keUser = $this->userModel->find($keUserId);
            if ($keUser && ! empty($keUser['pegawai_id'])) {
                $notif->kirim(
                    (int) $keUser['pegawai_id'],
                    'Disposisi Baru',
                    'Anda menerima disposisi dari ' . ($dariUser['nama'] ?? $dariUser['username'] ?? 'atasan') . ' terkait surat: ' . $surat['perihal'],
                    'suratmasuk/detil/' . $suratId
                );
            }
        }

        if ($insertedCount === 0) {
            return redirect()->back()->with('error', 'Disposisi yang sama baru saja dikirim.');
        }

        return redirect()->to('/disposisi')->with('success', 'Disposisi berhasil diteruskan.');
    }

    private function getBawahanUserList(int $pegawaiId, int $currentUserId): array
    {
        return (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->getDisposisiTargetUsers($pegawaiId, $currentUserId);
    }

    private function canViewRahasia(string $level, int $pegawaiId): bool
    {
        if ($level === 'admin' || has_legacy_operator_access() || has_app_role('operator_surat_masuk')) {
            return true;
        }

        return (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
            ->isPejabatPegawai($pegawaiId);
    }

    private function filterTujuanRahasia(array $tujuanList): array
    {
        if (empty($tujuanList)) {
            return [];
        }

        $userIds = array_values(array_filter(array_map(static fn(array $u): int => (int) ($u['id'] ?? 0), $tujuanList)));
        if (empty($userIds)) {
            return [];
        }

        $users = $this->userModel
            ->select('id, pegawai_id, level')
            ->whereIn('id', $userIds)
            ->findAll();

        $userMap = [];
        foreach ($users as $u) {
            $userMap[(int) $u['id']] = $u;
        }

        $struktur = new \Modules\Kepegawaian\Models\PengaturanStrukturModel();

        return array_values(array_filter($tujuanList, static function (array $item) use ($userMap, $struktur): bool {
            $u = $userMap[(int) ($item['id'] ?? 0)] ?? null;
            if (! $u) {
                return false;
            }
            if (in_array((string) ($u['level'] ?? ''), ['admin', 'operator'], true)) {
                return true;
            }
            return $struktur->isPejabatPegawai((int) ($u['pegawai_id'] ?? 0));
        }));
    }
}
