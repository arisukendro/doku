<?php

namespace Modules\BukuTamu\Controllers;

use Throwable;
use Modules\Core\Controllers\BaseController;
use Modules\BukuTamu\Models\BukuTamuModel;

class BukuTamu extends BaseController
{
    private const UPLOAD_DIR = FCPATH . 'uploads/buku_tamu';

    protected BukuTamuModel $model;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->model = new BukuTamuModel();
        $this->ensureTableExists();
        $this->ensureUploadDirectory();
    }

    public function index()
    {
        helper('captcha');
        generateCaptcha();

        $instansi = db_connect()->table('pengaturan_aplikasi')
            ->where('id', 1)
            ->get()
            ->getRowArray() ?? [];

        return view('Modules\BukuTamu\Views\public_form', [
            'title'    => 'Buku Tamu — KPU Kabupaten Cilacap',
            'instansi' => $instansi,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost();

        $nama = trim((string) ($data['nama_lengkap'] ?? ''));
        $instansiAlamat = trim((string) ($data['instansi_alamat'] ?? ''));
        $noHp = trim((string) ($data['no_hp'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $tujuanBertemu = trim((string) ($data['tujuan_bertemu'] ?? ''));
        $keperluan = trim((string) ($data['keperluan'] ?? ''));
        $ttdDataUrl = (string) ($data['ttd_data_url'] ?? '');
        $captchaInput = (string) ($data['captcha'] ?? '');

        if ($nama === '' || $instansiAlamat === '' || $tujuanBertemu === '' || $keperluan === '') {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi data wajib.');
        }

        $captchaResult = (string) (session()->get('captcha.result') ?? '');
        if ($captchaResult === '' || $captchaInput === '' || (int) $captchaInput !== (int) $captchaResult) {
            return redirect()->back()->withInput()->with('error', 'Captcha salah.');
        }

        if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return redirect()->back()->withInput()->with('error', 'Format email tidak valid.');
        }

        $ttdFilename = null;
        if ($ttdDataUrl !== '') {
            $ttdFilename = $this->saveSignatureDataUrl($ttdDataUrl);
            if ($ttdFilename === null) {
                return redirect()->back()->withInput()->with('error', 'Tanda tangan tidak valid. Silakan ulangi.');
            }
        } else {
            return redirect()->back()->withInput()->with('error', 'Tanda tangan wajib diisi.');
        }

        $this->model->insert([
            'nama_lengkap' => $nama,
            'instansi_alamat' => $instansiAlamat,
            'no_hp' => $noHp !== '' ? $noHp : null,
            'email' => $email !== '' ? $email : null,
            'tujuan_bertemu' => $tujuanBertemu,
            'keperluan' => $keperluan,
            'ttd_file' => $ttdFilename,
        ]);

        return redirect()->to(site_url('bukutamu'))->with('success', 'Terima kasih. Data buku tamu berhasil disimpan.');
    }

    private function ensureUploadDirectory(): void
    {
        if (!is_dir(self::UPLOAD_DIR)) {
            @mkdir(self::UPLOAD_DIR, 0775, true);
        }
    }

    private function saveSignatureDataUrl(string $dataUrl): ?string
    {
        $dataUrl = trim($dataUrl);
        if ($dataUrl === '') {
            return null;
        }

        // Expect: data:image/png;base64,....
        if (!preg_match('#^data:image/(png|jpeg);base64,#i', $dataUrl)) {
            return null;
        }

        [$meta, $b64] = explode(',', $dataUrl, 2) + [null, null];
        if ($b64 === null) {
            return null;
        }

        $raw = base64_decode($b64, true);
        if ($raw === false || strlen($raw) < 50) {
            return null;
        }

        if ($this->isBlankSignatureImage($raw)) {
            return null;
        }

        $ext = stripos((string) $meta, 'jpeg') !== false ? 'jpg' : 'png';
        $name = 'ttd_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

        $year = date('Y');
        $yearDir = self::UPLOAD_DIR . '/' . $year;
        if (!is_dir($yearDir)) {
            @mkdir($yearDir, 0775, true);
        }

        $path = $yearDir . '/' . $name;

        try {
            $ok = file_put_contents($path, $raw);
            if ($ok === false) {
                return null;
            }
        } catch (Throwable $e) {
            log_message('error', '[BukuTamu] gagal simpan ttd: {msg}', ['msg' => $e->getMessage()]);
            return null;
        }

        return $year . '/' . $name;
    }

    /**
     * Pastikan gambar tanda tangan benar-benar memiliki piksel goresan (tidak transparan kosong).
     */
    private function isBlankSignatureImage(string $raw): bool
    {
        if (!function_exists('imagecreatefromstring')) {
            return false;
        }

        $img = @imagecreatefromstring($raw);
        if ($img === false) {
            return true;
        }

        $w = imagesx($img);
        $h = imagesy($img);
        $stepX = 2;
        $stepY = 2;

        $hasInk = false;
        for ($y = 0; $y < $h; $y += $stepY) {
            for ($x = 0; $x < $w; $x += $stepX) {
                $rgba = imagecolorat($img, $x, $y);
                $alpha = ($rgba >> 24) & 0x7F; // 127 = transparan penuh di GD
                if ($alpha < 127) {
                    $hasInk = true;
                    break 2;
                }
            }
        }

        imagedestroy($img);
        return !$hasInk;
    }

    private function ensureTableExists(): void
    {
        $db = db_connect();
        if ($db->tableExists('buku_tamu')) {
            if (!$db->fieldExists('no_hp', 'buku_tamu')) {
                $db->query("ALTER TABLE `buku_tamu` ADD COLUMN `no_hp` varchar(50) NULL AFTER `instansi_alamat`");
            }
            if (!$db->fieldExists('email', 'buku_tamu')) {
                $db->query("ALTER TABLE `buku_tamu` ADD COLUMN `email` varchar(255) NULL AFTER `no_hp`");
            }
            return;
        }

        $db->query("
            CREATE TABLE IF NOT EXISTS `buku_tamu` (
              `id` bigint unsigned NOT NULL AUTO_INCREMENT,
              `nama_lengkap` varchar(255) NOT NULL,
              `instansi_alamat` varchar(255) DEFAULT NULL,
              `no_hp` varchar(50) DEFAULT NULL,
              `email` varchar(255) DEFAULT NULL,
              `tujuan_bertemu` varchar(255) NOT NULL,
              `keperluan` text NOT NULL,
              `ttd_file` varchar(255) DEFAULT NULL,
              `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_created_at` (`created_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");
    }
}
