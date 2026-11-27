<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Modules\Auth\Models\RememberTokenModel;
use Modules\User\Models\UserModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            if ($this->attemptRememberLogin($request)) {
                return;
            }

            if ($this->expectsJson($request)) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON([
                        'status' => 'error',
                        'message' => 'Sesi login tidak ditemukan. Silakan login ulang.',
                    ]);
            }

            return redirect()
                ->to('/auth/login')
                ->with('error', 'Silakan login terlebih dahulu.')
                ->withCookies();
        }

        $userId = (int) ($session->get('user_id') ?? 0);
        if ($userId <= 0) {
            $session->destroy();
            if ($this->expectsJson($request)) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON([
                        'status' => 'error',
                        'message' => 'Sesi tidak valid. Silakan login ulang.',
                    ]);
            }
            return redirect()->to('/auth/login')->with('error', 'Sesi tidak valid. Silakan login ulang.')->withCookies();
        }

        $user = (new \Modules\User\Models\UserModel())->find($userId);
        if (!$user || ($user['status'] ?? 'aktif') !== 'aktif') {
            $session->destroy();
            if ($this->expectsJson($request)) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON([
                        'status' => 'error',
                        'message' => 'Akun Anda tidak aktif.',
                    ]);
            }
            return redirect()->to('/auth/login')->with('error', 'Akun Anda tidak aktif.')->withCookies();
        }

        // Refresh assigned module roles each request so updates and revocations
        // take effect without waiting for the next login.
        $session->set('roles', $this->getUserRoles($userId));

        $pegawaiId = (int) ($session->get('pegawai_id') ?? 0);
        if ($pegawaiId > 0) {
            $pegawai = (new \Modules\Kepegawaian\Models\PegawaiModel())->find($pegawaiId);
            if (!$pegawai || ($pegawai['status'] ?? 'aktif') !== 'aktif') {
                $session->destroy();
                if ($this->expectsJson($request)) {
                    return service('response')
                        ->setStatusCode(401)
                        ->setJSON([
                            'status' => 'error',
                            'message' => 'Status pegawai tidak aktif.',
                        ]);
                }
                return redirect()->to('/auth/login')->with('error', 'Status pegawai tidak aktif.')->withCookies();
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no action
    }

    private function attemptRememberLogin(RequestInterface $request): bool
    {
        $cookie = (string) $request->getCookie('remember_me');
        if ($cookie === '') {
            return false;
        }

        $decoded = base64_decode($cookie, true);
        if ($decoded === false || !str_contains($decoded, ':')) {
            service('response')->deleteCookie('remember_me');
            return false;
        }

        [$selector, $validator] = explode(':', $decoded, 2);
        if ($selector === '' || $validator === '') {
            service('response')->deleteCookie('remember_me');
            return false;
        }

        $tokenModel = new RememberTokenModel();
        $tokenRow = $tokenModel->where('selector', $selector)->first();
        if (!$tokenRow) {
            service('response')->deleteCookie('remember_me');
            return false;
        }

        if (strtotime($tokenRow['expires_at']) < time()) {
            $tokenModel->delete($tokenRow['id']);
            service('response')->deleteCookie('remember_me');
            return false;
        }

        $validatorHash = hash('sha256', $validator);
        if (!hash_equals($tokenRow['validator_hash'], $validatorHash)) {
            $tokenModel->delete($tokenRow['id']);
            service('response')->deleteCookie('remember_me');
            return false;
        }

        $user = (new UserModel())->find((int) $tokenRow['user_id']);
        if (!$user || ($user['status'] ?? 'aktif') !== 'aktif') {
            $tokenModel->delete($tokenRow['id']);
            service('response')->deleteCookie('remember_me');
            return false;
        }

        if (!$this->setSessionForUser($user)) {
            $tokenModel->delete($tokenRow['id']);
            service('response')->deleteCookie('remember_me');
            return false;
        }

        // Extend expiry (sliding window) without rotating validator here.
        // Rotating in a global filter risks DB-cookie desync if the new cookie
        // is not attached by a downstream response.
        $newExpiresAt = (new \DateTimeImmutable('now'))
            ->modify('+30 days')
            ->format('Y-m-d H:i:s');

        $tokenModel->update($tokenRow['id'], [
            'expires_at' => $newExpiresAt,
            'last_used_at' => date('Y-m-d H:i:s'),
            'user_agent' => substr((string) $request->getUserAgent()->getAgentString(), 0, 255),
            'ip_address' => $request->getIPAddress(),
        ]);

        return true;
    }

    private function setSessionForUser(array $user): bool
    {
        $pegawai = null;
        if (!empty($user['pegawai_id'])) {
            $pegawai = (new PegawaiModel())->find((int) $user['pegawai_id']);
            if ($pegawai && ($pegawai['status'] ?? 'aktif') !== 'aktif') {
                return false;
            }
        }

        $namaPegawai = $pegawai['nama'] ?? null;
        $fotoPegawai = $pegawai['foto'] ?? null;

        $jabatanLevel = null;
        if ($pegawai && !empty($pegawai['jabatan_id'])) {
            $jabatan = model('Modules\Kepegawaian\Models\JabatanModel')
                ->find((int) $pegawai['jabatan_id']);

            if ($jabatan) {
                $jabatanLevel = $jabatan['level'] ?? null;
            }
        }

        session()->set([
            'logged_in'  => true,
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'level'      => $user['level'],
            'pegawai_id' => $user['pegawai_id'],
            'jabatan_level' => $jabatanLevel,
            'nama'       => $namaPegawai ?: $user['nama'] ?: $user['username'],
            'foto'       => $fotoPegawai ?: 'avatar.png',
            'roles'      => $this->getUserRoles((int) $user['id']),
        ]);

        return true;
    }

    private function getUserRoles(int $userId): array
    {
        $db = db_connect();
        if (!$db->tableExists('user_roles')) {
            return [];
        }

        return array_values(array_map(
            static fn(array $row): string => (string) $row['role'],
            $db->table('user_roles')->select('role')->where('user_id', $userId)->get()->getResultArray()
        ));
    }

    private function expectsJson(RequestInterface $request): bool
    {
        $accept = strtolower((string) $request->getHeaderLine('Accept'));
        $contentType = strtolower((string) $request->getHeaderLine('Content-Type'));
        $xRequestedWith = strtolower((string) $request->getHeaderLine('X-Requested-With'));

        return str_contains($accept, 'application/json')
            || str_contains($contentType, 'application/json')
            || $xRequestedWith === 'xmlhttprequest';
    }
}
