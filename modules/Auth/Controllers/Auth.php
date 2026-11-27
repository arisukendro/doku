<?php

namespace Modules\Auth\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\User\Models\UserModel;
use Modules\Kepegawaian\Models\PegawaiModel;
use Modules\Auth\Models\RememberTokenModel;

class Auth extends BaseController
{
    private const REMEMBER_TTL_SECONDS = 2592000; // 30 days

    protected $userModel;
    protected $pegawaiModel;
    protected $session;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->pegawaiModel = new PegawaiModel();
        $this->session = session();
        helper(['form']);
    }

    public function login()
    {
        if ((bool) $this->session->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        if ($this->attemptRememberLogin()) {
            return redirect()->to('/dashboard')->withCookies();
        }

        helper('captcha');
        generateCaptcha();
        return view('Modules\Auth\Views\login');
    }

    public function attempt()
    {
        $session = session();


        // --- CAPTCHA ---
        $captcha_input  = $this->request->getPost('captcha');
        $captcha_result = session()->get('captcha.result');
        if ((int)$captcha_input !== (int)$captcha_result) {
            return redirect()->back()->withInput()->with('error', 'Captcha salah.');
        }

        $username = trim($this->request->getPost('username'));
        $password = trim($this->request->getPost('password'));

        // 1️⃣ Cari user berdasarkan username (admin/operator/pegawai)
        $user = $this->userModel
            ->where('username', $username)
            ->first();

        if (!$user) {
            return redirect()->back()->withInput()->with('error', 'Akun tidak ditemukan.');
        }

        // 2️⃣ Status user
        if ($user['status'] !== 'aktif') {
            return redirect()->back()->withInput()->with('error', 'Akun tidak aktif.');
        }

        // 3️⃣ Verifikasi password
        if (!password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Password salah.');
        }

        // 4️⃣ Ambil data pegawai jika user pegawai
        $pegawai = null;
        if ($user['pegawai_id']) {
            $pegawai = $this->pegawaiModel->find($user['pegawai_id']);

            if ($pegawai && $pegawai['status'] !== 'aktif') {
                return redirect()->back()->withInput()->with('error', 'Pegawai ini tidak aktif.');
            }
        }

        $namaPegawai = $pegawai['nama'] ?? null;
        $fotoPegawai = $pegawai['foto'] ?? null;

        $jabatanLevel = null;
        if ($pegawai && !empty($pegawai['id'])) {
            $jabatanLevel = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
                ->getEffectiveJabatanLevel((int) $pegawai['id']);
        }


        $session->set([
            'logged_in'  => true,
            'user_id'    => $user['id'],
            'username'   => $user['username'],
            'level'      => $user['level'],
            'pegawai_id' => $user['pegawai_id'],
            'jabatan_level' => $jabatanLevel ,

            // Aman untuk admin/operator
            'nama'       => $namaPegawai ?: $user['nama'] ?: $user['username'],
            'foto'       => $fotoPegawai ?: 'avatar.png',
            'roles'      => $this->getUserRoles((int) $user['id']),
        ]);

        // 6️⃣ Update last login
        $this->userModel->update($user['id'], [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        if ((int) $this->request->getPost('remember') === 1) {
            $this->issueRememberToken((int) $user['id']);
        } else {
            $this->clearRememberToken();
        }

        $redirectTo = '/dashboard';
        if ((string) ($user['level'] ?? '') === 'super' || empty($user['pegawai_id'])) {
            $redirectTo = '/dashboard';
        }

        return redirect()->to($redirectTo)->withCookies();

    }

    public function logout()
    {
        $this->clearRememberToken();
        session()->destroy();
        return redirect()->to('/auth/login')->withCookies();
    }

    private function issueRememberToken(int $userId): void
    {
        $tokenModel = new RememberTokenModel();

        // Clean up expired tokens for this user
        $tokenModel->where('user_id', $userId)
            ->where('expires_at <', date('Y-m-d H:i:s'))
            ->delete();

        // Ensure selector uniqueness
        do {
            $selector = bin2hex(random_bytes(6));
            $exists = $tokenModel->where('selector', $selector)->first();
        } while ($exists);

        $validator = bin2hex(random_bytes(32));
        $validatorHash = hash('sha256', $validator);
        $expiresAt = (new \DateTimeImmutable('now'))
            ->modify('+30 days')
            ->format('Y-m-d H:i:s');

        $tokenModel->insert([
            'user_id' => $userId,
            'selector' => $selector,
            'validator_hash' => $validatorHash,
            'expires_at' => $expiresAt,
            'created_at' => date('Y-m-d H:i:s'),
            'user_agent' => substr((string) $this->request->getUserAgent()->getAgentString(), 0, 255),
            'ip_address' => $this->request->getIPAddress(),
        ]);

        $cookieValue = base64_encode($selector . ':' . $validator);
        $this->response->setCookie('remember_me', $cookieValue, self::REMEMBER_TTL_SECONDS);
    }

    private function clearRememberToken(): void
    {
        $cookie = (string) $this->request->getCookie('remember_me');
        if ($cookie !== '') {
            $decoded = base64_decode($cookie, true);
            if ($decoded !== false && str_contains($decoded, ':')) {
                [$selector] = explode(':', $decoded, 2);
                if ($selector !== '') {
                    (new RememberTokenModel())->where('selector', $selector)->delete();
                }
            }
        }

        $this->response->deleteCookie('remember_me');
    }

    private function attemptRememberLogin(): bool
    {
        $cookie = (string) $this->request->getCookie('remember_me');
        if ($cookie === '') {
            return false;
        }

        $decoded = base64_decode($cookie, true);
        if ($decoded === false || !str_contains($decoded, ':')) {
            $this->response->deleteCookie('remember_me');
            return false;
        }

        [$selector, $validator] = explode(':', $decoded, 2);
        if ($selector === '' || $validator === '') {
            $this->response->deleteCookie('remember_me');
            return false;
        }

        $tokenModel = new RememberTokenModel();
        $tokenRow = $tokenModel->where('selector', $selector)->first();
        if (!$tokenRow) {
            $this->response->deleteCookie('remember_me');
            return false;
        }

        if (strtotime((string) $tokenRow['expires_at']) < time()) {
            $tokenModel->delete($tokenRow['id']);
            $this->response->deleteCookie('remember_me');
            return false;
        }

        $validatorHash = hash('sha256', $validator);
        if (!hash_equals((string) $tokenRow['validator_hash'], $validatorHash)) {
            $tokenModel->delete($tokenRow['id']);
            $this->response->deleteCookie('remember_me');
            return false;
        }

        $user = $this->userModel->find((int) $tokenRow['user_id']);
        if (!$user || ($user['status'] ?? 'aktif') !== 'aktif') {
            $tokenModel->delete($tokenRow['id']);
            $this->response->deleteCookie('remember_me');
            return false;
        }

        if (!$this->setSessionForUser($user)) {
            $tokenModel->delete($tokenRow['id']);
            $this->response->deleteCookie('remember_me');
            return false;
        }

        $newValidator = bin2hex(random_bytes(32));
        $newHash = hash('sha256', $newValidator);
        $newExpiresAt = (new \DateTimeImmutable('now'))
            ->modify('+30 days')
            ->format('Y-m-d H:i:s');

        $tokenModel->update($tokenRow['id'], [
            'validator_hash' => $newHash,
            'expires_at' => $newExpiresAt,
            'last_used_at' => date('Y-m-d H:i:s'),
            'user_agent' => substr((string) $this->request->getUserAgent()->getAgentString(), 0, 255),
            'ip_address' => $this->request->getIPAddress(),
        ]);

        $newCookieValue = base64_encode($selector . ':' . $newValidator);
        $this->response->setCookie('remember_me', $newCookieValue, self::REMEMBER_TTL_SECONDS);

        return true;
    }

    private function setSessionForUser(array $user): bool
    {
        $pegawai = null;
        if (!empty($user['pegawai_id'])) {
            $pegawai = $this->pegawaiModel->find((int) $user['pegawai_id']);
            if ($pegawai && ($pegawai['status'] ?? 'aktif') !== 'aktif') {
                return false;
            }
        }

        $namaPegawai = $pegawai['nama'] ?? null;
        $fotoPegawai = $pegawai['foto'] ?? null;

        $jabatanLevel = null;
        if ($pegawai && !empty($pegawai['id'])) {
            $jabatanLevel = (new \Modules\Kepegawaian\Models\PengaturanStrukturModel())
                ->getEffectiveJabatanLevel((int) $pegawai['id']);
        }

        $this->session->set([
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
}
