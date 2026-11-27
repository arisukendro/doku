<?php
namespace Modules\User\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\User\Models\UserModel;
use Modules\Kepegawaian\Models\PegawaiModel;

class AdminUser extends BaseController
{
    protected $userModel;
    protected $pegawaiModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->pegawaiModel = new PegawaiModel();
        helper(['form']);
    }

    private function ensurePrivilegedAccess()
    {
        $level = (string) (session('level') ?? '');
        if (!in_array($level, ['admin', 'operator', 'super'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Akses ditolak.');
        }

        return null;
    }

    // ============================================================
    // LIST USERS
    // ============================================================
    public function index()
    {
        if ($redirect = $this->ensurePrivilegedAccess()) {
            return $redirect;
        }
        $this->ensureUserRolesTable();

        $search = $this->request->getGet('search');
        $level  = $this->request->getGet('level');
        $status = $this->request->getGet('status');

        $builder = $this->userModel->builder();

        $builder->select('users.*, pegawai.nama AS nama_pegawai, pegawai.email, pegawai.nip')
            ->join('pegawai', 'pegawai.id = users.pegawai_id', 'left')
            ->where('users.level !=', 'super') // Exclude super admin
            ->orderBy('pegawai.nama', 'ASC');


        if ($search) {
            $builder->groupStart()
                ->like('users.username', $search)
                ->orLike('pegawai.nama', $search)
                ->orLike('pegawai.nip', $search)
                ->orderBy('pegawai.nama', 'ASC')
                ->groupEnd();
        }

        if ($level) {
            $builder->where('users.level', $level);
        }

        if ($status) {
            $builder->where('users.status', $status);
        }

        $users = $builder->get()->getResultArray();

        $rolesByUser = [];
        $db = db_connect();
        if ($db->tableExists('user_roles') && !empty($users)) {
            $userIds = array_map(static fn(array $row): int => (int) $row['id'], $users);
            foreach ($db->table('user_roles')->whereIn('user_id', $userIds)->get()->getResultArray() as $roleRow) {
                $rolesByUser[(int) $roleRow['user_id']][] = (string) $roleRow['role'];
            }
        }
        foreach ($users as &$userRow) {
            $userRow['operator_roles'] = $rolesByUser[(int) $userRow['id']] ?? [];
        }
        unset($userRow);

        // ========================
        // PAGINATION (manual)
        // ========================
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = 10;
        $total   = count($users);
        $offset  = ($page - 1) * $perPage;
        $users   = array_slice($users, $offset, $perPage);

        $pager = \Config\Services::pager();
        $pager->makeLinks($page, $perPage, $total, 'bootstrap');

        $pegawaiList = $this->pegawaiModel
            ->select('pegawai.id, pegawai.nama, pegawai.nip, pegawai.email')
            ->join('users', 'users.pegawai_id = pegawai.id', 'left')
            ->where('users.id IS NULL') // ⬅️ HANYA pegawai tanpa user
            ->orderBy('pegawai.nama', 'ASC')
            ->findAll();


        return view('Modules\User\Views\index', [
            'users'       => $users,
            'pager'       => $pager,
            'search'      => $search,
            'level'       => $level,
            'status'      => $status,
            'pegawaiList' => $pegawaiList,
            'operatorRoles' => $this->operatorRoles(),
            'canAssignOperatorRoles' => in_array((string) session('level'), ['admin', 'super'], true),
        ]);
    }



    // ============================================================
    // CREATE USER 
    // ============================================================
    public function create()
    {
        if ($redirect = $this->ensurePrivilegedAccess()) {
            return $redirect;
        }
        $this->ensureUserRolesTable();

        $validation = \Config\Services::validation();

        $pegawaiId = $this->request->getPost('pegawai_id');
        $username  = $this->request->getPost('username_auto')
                ?: $this->request->getPost('username');
        $password  = $this->request->getPost('password');
        $level     = $this->request->getPost('level') ?? 'biasa';
        $status    = $this->request->getPost('status') ?? 'aktif';
        $canAssignOperatorRoles = in_array((string) session('level'), ['admin', 'super'], true);
        $operatorRoles = $canAssignOperatorRoles ? $this->validatedOperatorRoles() : [];
        if ($operatorRoles === null) {
            return redirect()->back()->withInput()->with('error', 'Role operator tidak valid.');
        }
        if ($level !== 'operator') {
            $operatorRoles = [];
        }
        if ($level === 'operator' && $operatorRoles === []) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu Role Operator untuk level Operator.');
        }

        // ======================================================
        // VALIDASI DASAR
        // ======================================================
        $rules = [
            'pegawai_id'    => 'required|numeric',
            'username_auto' => 'required|valid_email|is_unique[users.username]',
            'password'      => 'required|min_length[6]',
            'level'         => 'required|' . ($canAssignOperatorRoles ? 'in_list[admin,operator,biasa,pejabat]' : 'in_list[biasa,pejabat]'),
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode('<br>', $validation->getErrors()));
        }

        // ======================================================
        // CEK: Pegawai sudah punya user?
        // ======================================================
        $existUser = $this->userModel
            ->where('pegawai_id', $pegawaiId)
            ->first();

        if ($existUser) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pegawai ini sudah memiliki akun user.');
        }

        // ======================================================
        // CEK: Username sudah dipakai?
        // (double guard, walau sudah di rule)
        // ======================================================
        $usernameUsed = $this->userModel
            ->where('username', $username)
            ->first();

        if ($usernameUsed) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email ini sudah digunakan sebagai username.');
        }

        // ======================================================
        // SIMPAN USER
        // ======================================================
        $this->userModel->insert([
            'pegawai_id'    => $pegawaiId, // ✅ TIDAK NULL
            'username'      => $username,  // email pegawai
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'level'         => $level,
            'status'        => $status,
        ]);
        if ($canAssignOperatorRoles) {
            $this->saveOperatorRoles((int) $this->userModel->getInsertID(), $operatorRoles);
        }

        return redirect()
            ->to($this->buildAdminUserReturnUrl())
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // ============================================================
    // EDIT USER — Pegawai & Admin diperlakukan berbeda
    // ============================================================
    public function edit($id)
    {
        if ($redirect = $this->ensurePrivilegedAccess()) {
            return $redirect;
        }
        $this->ensureUserRolesTable();

        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }

        $isSuperAdmin = in_array(session('level'), ['admin', 'super']);
        $canAssignOperatorRoles = in_array((string) session('level'), ['admin', 'super'], true);
        $operatorRoles = $canAssignOperatorRoles ? $this->validatedOperatorRoles() : [];
        if ($operatorRoles === null) {
            return redirect()->back()->with('error', 'Role operator tidak valid.');
        }
        $postedLevel = (string) $this->request->getPost('level');
        if ($postedLevel !== 'operator') {
            $operatorRoles = [];
        }
        if ($postedLevel === 'operator' && $operatorRoles === []) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu Role Operator untuk level Operator.');
        }

        // ==================================
        // VALIDASI
        // ==================================
        if ($isSuperAdmin) {
            // ADMIN / SUPER: BOLEH EDIT APA SAJA
            $rules = [
                'level'  => 'required|in_list[admin,operator,biasa,pejabat]',
                'status' => 'required|in_list[aktif,nonaktif]',
            ];

            if ($this->request->getPost('password')) {
                $rules['password'] = 'min_length[6]';
            }
        } else {
            // NON ADMIN: BATASAN KETAT
            if ($user['pegawai_id']) {
                $rules = [
                    'level'  => 'required|in_list[biasa,pejabat]',
                    'status' => 'required|in_list[aktif,nonaktif]',
                ];
            } else {
                $rules = [
                    'level'  => 'required|in_list[admin,operator,biasa,pejabat]',
                    'status' => 'required|in_list[aktif,nonaktif]',
                ];
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        // ==================================
        // DATA UPDATE
        // ==================================
        $data = [
            'level'  => $this->request->getPost('level'),
            'status' => $this->request->getPost('status'),
        ];

        // if ($isSuperAdmin) {
        //     $data['nama'] = $this->request->getPost('nama');
        //     $data['username'] = $this->request->getPost('username');
        // }

        if ($this->request->getPost('password')) {
            $data['password_hash'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_BCRYPT
            );
        }

        $this->userModel->update($id, $data);
        if ($canAssignOperatorRoles) {
            $this->saveOperatorRoles((int) $id, $operatorRoles);
        }

        return redirect()->to($this->buildAdminUserReturnUrl())->with('success', 'User berhasil diperbarui.');
    }

    private function buildAdminUserReturnUrl(): string
    {
        $raw = trim((string) $this->request->getPost('return_query'));
        if ($raw === '') {
            return '/admin/user';
        }

        parse_str(ltrim($raw, '?'), $params);
        $allowed = array_intersect_key($params, array_flip(['search', 'level', 'status', 'page']));
        $qs = http_build_query($allowed);

        return $qs !== '' ? '/admin/user?' . $qs : '/admin/user';
    }

    private function operatorRoles(): array
    {
        return [
            'operator_surat_masuk' => 'Operator Surat Masuk',
            'operator_surat_keluar' => 'Operator Surat Keluar',
            'operator_produk_hukum' => 'Operator Produk Hukum',
            'operator_agenda_kegiatan' => 'Operator Agenda Kegiatan',
            'operator_gudang_arsip' => 'Operator Gudang Arsip',
            'operator_daftar_informasi' => 'Operator Daftar Informasi',
            'operator_permohonan_informasi' => 'Operator Permohonan Informasi',
            'operator_perjalanan_dinas' => 'Operator Perjalanan Dinas',
            'operator_jadwal_piket' => 'Operator Jadwal Piket',
            'operator_buku_tamu' => 'Operator Buku Tamu',
            'operator_layar_display' => 'Operator Layar Display',
            'operator_backdrop' => 'Operator Backdrop',
            'operator_watermark' => 'Operator Watermark',
        ];
    }

    private function validatedOperatorRoles(): ?array
    {
        $roles = $this->request->getPost('roles');
        if ($roles === null) {
            return [];
        }
        if (!is_array($roles)) {
            return null;
        }

        $allowed = array_keys($this->operatorRoles());
        $roles = array_values(array_unique(array_map('strval', $roles)));
        return array_diff($roles, $allowed) ? null : $roles;
    }

    private function saveOperatorRoles(int $userId, array $roles): void
    {
        $db = db_connect();
        $db->table('user_roles')->where('user_id', $userId)->delete();
        if ($roles === []) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $db->table('user_roles')->insertBatch(array_map(
            static fn(string $role): array => ['user_id' => $userId, 'role' => $role, 'created_at' => $now],
            $roles
        ));
    }

    private function ensureUserRolesTable(): void
    {
        $db = db_connect();
        if ($db->tableExists('user_roles')) {
            return;
        }

        $forge = \Config\Database::forge();
        $forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'role' => ['type' => 'VARCHAR', 'constraint' => 80],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $forge->addKey('id', true);
        $forge->addKey(['user_id', 'role'], false, true);
        $forge->addKey('role');
        $forge->createTable('user_roles', true);
    }


    // ============================================================
    // NONAKTIFKAN USER (tanpa hard delete)
    // ============================================================
    public function delete($id)
    {
        if ($redirect = $this->ensurePrivilegedAccess()) {
            return $redirect;
        }

        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'Data user tidak ditemukan.');
        }

        if (($user['status'] ?? '') === 'nonaktif') {
            return redirect()->back()->with('info', 'User sudah berstatus nonaktif.');
        }

        $this->userModel->update($id, [
            'status' => 'nonaktif',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'User berhasil dinonaktifkan.');
    }

    // ============================================================
    // GANTI PASSWORD
    // ============================================================
    // public function changePassword()
    // {
    //     $userId = session('user_id');
    //     $user = $this->userModel->find($userId);

    //     $passwordLama = $this->request->getPost('password_lama');
    //     $passwordBaru = $this->request->getPost('password_baru');
    //     $konfirmasi   = $this->request->getPost('konfirmasi');

    //     if (!password_verify($passwordLama, $user['password_hash'])) {
    //         return redirect()->back()->with('error', 'Password lama salah.');
    //     }

    //     if ($passwordBaru !== $konfirmasi) {
    //         return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
    //     }

    //     $this->userModel->update($userId, [
    //         'password_hash' => password_hash($passwordBaru, PASSWORD_DEFAULT)
    //     ]);

    //     return redirect()->to('/profil')->with('success', 'Password berhasil diubah.');
    // }

    public function updatePassword()
    {
        if ($redirect = $this->ensurePrivilegedAccess()) {
            return $redirect;
        }

        $userId = session('user_id');
        $user   = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->back()->with('error', 'Pengguna tidak ditemukan.');
        }

        $passwordLama = $this->request->getPost('password_lama');
        $passwordBaru = $this->request->getPost('password_baru');
        $konfirmasi   = $this->request->getPost('konfirmasi');

        // Cek password lama
        if (!password_verify($passwordLama, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }

        // Pastikan password baru cocok
        if ($passwordBaru !== $konfirmasi) {
            return redirect()->back()->with('error', 'Konfirmasi password tidak cocok.');
        }

        // Pastikan password baru tidak sama dengan lama
        if (password_verify($passwordBaru, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Password baru tidak boleh sama dengan password lama.');
        }

        // Update password
        $this->userModel->update($userId, [
            'password_hash' => password_hash($passwordBaru, PASSWORD_BCRYPT),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }


}
