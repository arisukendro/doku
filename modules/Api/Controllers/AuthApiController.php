<?php

namespace Modules\Api\Controllers;

use CodeIgniter\RESTful\ResourceController;
use Config\Database;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\PengaturanStrukturModel;
use Modules\Kepegawaian\Models\UnitKerjaModel;
use Modules\User\Models\UserModel;

class AuthApiController extends ResourceController
{
    private const TOKEN_TTL_DAYS = 90;

    public function login()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $username   = trim((string) ($input['username'] ?? ''));
        $password   = (string) ($input['password'] ?? '');
        $deviceId   = trim((string) ($input['device_id'] ?? ''));
        $deviceName = trim((string) ($input['device_name'] ?? 'Android'));

        if ($username === '' || $password === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'Username dan password wajib diisi.',
            ]);
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();
        if (!$user) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Akun tidak ditemukan.',
            ]);
        }

        if (($user['status'] ?? '') !== 'aktif') {
            return $this->response->setStatusCode(403)->setJSON([
                'status'  => 'error',
                'message' => 'Akun tidak aktif.',
            ]);
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Password salah.',
            ]);
        }

        $pegawai = null;
        if (!empty($user['pegawai_id'])) {
            $pegawai = (new PegawaiModel())->find((int) $user['pegawai_id']);
            if ($pegawai && ($pegawai['status'] ?? '') !== 'aktif') {
                return $this->response->setStatusCode(403)->setJSON([
                    'status'  => 'error',
                    'message' => 'Status pegawai tidak aktif.',
                ]);
            }
        }

        $plainToken = bin2hex(random_bytes(32));
        $tokenHash  = hash('sha256', $plainToken);
        $now        = date('Y-m-d H:i:s');
        $expiresAt  = date('Y-m-d H:i:s', strtotime('+' . self::TOKEN_TTL_DAYS . ' days'));

        $db = Database::connect();
        $db->table('api_tokens')->insert([
            'user_id'      => (int) $user['id'],
            'pegawai_id'   => !empty($user['pegawai_id']) ? (int) $user['pegawai_id'] : null,
            'token_hash'   => $tokenHash,
            'device_id'    => $deviceId !== '' ? $deviceId : null,
            'device_name'  => $deviceName !== '' ? $deviceName : 'Android',
            'last_used_at' => $now,
            'expires_at'   => $expiresAt,
            'created_at'   => $now,
        ]);

        $userModel->update($user['id'], ['last_login' => $now]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Login berhasil.',
            'data'    => [
                'token'      => $plainToken,
                'expires_at' => $expiresAt,
                'user'       => $this->buildUserPayload($user, $pegawai),
            ],
        ]);
    }

    public function me()
    {
        $userId = (int) session('user_id');
        $user   = (new UserModel())->find($userId);
        if (!$user) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'User tidak ditemukan.',
            ]);
        }

        $pegawai = !empty($user['pegawai_id'])
            ? (new PegawaiModel())->find((int) $user['pegawai_id'])
            : null;

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $this->buildUserPayload($user, $pegawai),
        ]);
    }

    public function logout()
    {
        $tokenId  = (int) session('api_token_id');
        $deviceId = (string) (session('api_device_id') ?? '');
        $userId   = (int) session('user_id');

        $db = Database::connect();
        if ($tokenId > 0) {
            $db->table('api_tokens')->where('id', $tokenId)->delete();
        }
        if ($userId > 0 && $deviceId !== '') {
            $db->table('fcm_tokens')
                ->where('user_id', $userId)
                ->where('device_id', $deviceId)
                ->update([
                    'is_active'  => 0,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Logout berhasil.',
        ]);
    }

    public function registerFcm()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $fcmToken = trim((string) ($input['fcm_token'] ?? ''));
        $deviceId = trim((string) ($input['device_id'] ?? session('api_device_id') ?? ''));

        if ($fcmToken === '') {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'fcm_token wajib diisi.',
            ]);
        }

        $userId    = (int) session('user_id');
        $pegawaiId = session('pegawai_id') ? (int) session('pegawai_id') : null;
        $now       = date('Y-m-d H:i:s');

        $db = Database::connect();
        $existing = $db->table('fcm_tokens')
            ->where('fcm_token', $fcmToken)
            ->get()
            ->getRowArray();

        if ($existing) {
            $db->table('fcm_tokens')
                ->where('id', $existing['id'])
                ->update([
                    'user_id'    => $userId,
                    'pegawai_id' => $pegawaiId,
                    'device_id'  => $deviceId !== '' ? $deviceId : null,
                    'platform'   => 'android',
                    'is_active'  => 1,
                    'updated_at' => $now,
                ]);
        } else {
            if ($deviceId !== '') {
                $db->table('fcm_tokens')
                    ->where('user_id', $userId)
                    ->where('device_id', $deviceId)
                    ->update(['is_active' => 0, 'updated_at' => $now]);
            }

            $db->table('fcm_tokens')->insert([
                'user_id'    => $userId,
                'pegawai_id' => $pegawaiId,
                'device_id'  => $deviceId !== '' ? $deviceId : null,
                'fcm_token'  => $fcmToken,
                'platform'   => 'android',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'FCM token terdaftar.',
        ]);
    }

    public function unregisterFcm()
    {
        $input    = $this->request->getJSON(true) ?? $this->request->getPost();
        $fcmToken = trim((string) ($input['fcm_token'] ?? ''));
        $userId   = (int) session('user_id');

        $db = Database::connect();
        $builder = $db->table('fcm_tokens')->where('user_id', $userId);
        if ($fcmToken !== '') {
            $builder->where('fcm_token', $fcmToken);
        }
        $builder->update([
            'is_active'  => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'FCM token dinonaktifkan.',
        ]);
    }

    private function buildUserPayload(array $user, ?array $pegawai): array
    {
        $pegawaiId = $pegawai ? (int) $pegawai['id'] : null;
        $jabatanLevel = null;
        $unitNama = null;
        if ($pegawaiId) {
            $jabatanLevel = (new PengaturanStrukturModel())->getEffectiveJabatanLevel($pegawaiId);
            if (!empty($pegawai['unit_id'])) {
                $unit = (new UnitKerjaModel())->find((int) $pegawai['unit_id']);
                $unitNama = $unit['nama'] ?? null;
            }
        }

        $fotoFile = $pegawai['foto'] ?? 'avatar.png';
        return [
            'user_id'       => (int) $user['id'],
            'username'      => $user['username'],
            'level'         => $user['level'],
            'pegawai_id'    => $pegawaiId,
            'nama'          => $pegawai['nama'] ?? ($user['nama'] ?? $user['username']),
            'nip'           => $pegawai['nip'] ?? null,
            'unit_kerja'    => $unitNama,
            'jabatan_level' => $jabatanLevel,
            'foto_url'      => base_url('uploads/pegawai/' . $fotoFile),
        ];
    }
}
