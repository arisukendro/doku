<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Kepegawaian\Models\PengaturanStrukturModel;
use Modules\User\Models\UserModel;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $authHeader = $request->getHeaderLine('Authorization');
        if (!preg_match('/^Bearer\s+(.+)$/i', trim($authHeader), $matches)) {
            return $this->unauthorized('Token autentikasi tidak ditemukan.');
        }

        $plainToken = trim($matches[1]);
        if ($plainToken === '') {
            return $this->unauthorized('Token autentikasi kosong.');
        }

        $tokenHash = hash('sha256', $plainToken);
        $db = Database::connect();

        $tokenRow = $db->table('api_tokens')
            ->where('token_hash', $tokenHash)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$tokenRow) {
            return $this->unauthorized('Sesi tidak valid atau sudah kedaluwarsa. Silakan login ulang.');
        }

        $userId = (int) ($tokenRow['user_id'] ?? 0);
        $user = (new UserModel())->find($userId);
        if (!$user || ($user['status'] ?? 'aktif') !== 'aktif') {
            return $this->unauthorized('Akun Anda tidak aktif.');
        }

        $pegawaiId = (int) ($user['pegawai_id'] ?? 0);
        $pegawai = null;
        if ($pegawaiId > 0) {
            $pegawai = (new PegawaiModel())->find($pegawaiId);
            if (!$pegawai || ($pegawai['status'] ?? 'aktif') !== 'aktif') {
                return $this->unauthorized('Status pegawai tidak aktif.');
            }
        }

        $jabatanLevel = null;
        if ($pegawaiId > 0) {
            $jabatanLevel = (new PengaturanStrukturModel())->getEffectiveJabatanLevel($pegawaiId);
        }

        $roles = $this->getUserRoles($db, $userId);

        // Update last_used_at asynchronously/lightweight
        $db->table('api_tokens')
            ->where('id', $tokenRow['id'])
            ->update(['last_used_at' => date('Y-m-d H:i:s')]);

        // Populate session-like context for compatibility with shared helpers/services
        $session = session();
        $session->set([
            'logged_in'     => true,
            'user_id'       => (int) $user['id'],
            'username'      => $user['username'],
            'level'         => $user['level'],
            'pegawai_id'    => $pegawaiId > 0 ? $pegawaiId : null,
            'jabatan_level' => $jabatanLevel,
            'nama'          => $pegawai['nama'] ?? ($user['nama'] ?? $user['username']),
            'foto'          => $pegawai['foto'] ?? 'avatar.png',
            'roles'         => $roles,
            'api_token_id'  => (int) $tokenRow['id'],
            'api_device_id' => $tokenRow['device_id'] ?? null,
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }

    private function unauthorized(string $message): ResponseInterface
    {
        return service('response')
            ->setStatusCode(401)
            ->setJSON([
                'status'  => 'error',
                'message' => $message,
            ]);
    }

    private function getUserRoles($db, int $userId): array
    {
        if (!$db->tableExists('user_roles')) {
            return [];
        }

        $rows = $db->table('user_roles')
            ->select('role_key')
            ->where('user_id', $userId)
            ->get()
            ->getResultArray();

        return array_values(array_unique(array_filter(array_column($rows, 'role_key'))));
    }
}
