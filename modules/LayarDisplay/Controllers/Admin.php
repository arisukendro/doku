<?php

namespace Modules\LayarDisplay\Controllers;

use Throwable;
use Modules\Core\Controllers\BaseController;
use Modules\LayarDisplay\Models\LayarDisplayItemModel;
use Modules\LayarDisplay\Models\LayarDisplaySettingModel;

class Admin extends BaseController
{
    private const UPLOAD_DIR = FCPATH . 'uploads/layar_display';
    private const MAX_UPLOAD_BYTES = 52428800; // 50MB

    protected LayarDisplayItemModel $model;
    protected LayarDisplaySettingModel $settingModel;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->model = new LayarDisplayItemModel();
        $this->settingModel = new LayarDisplaySettingModel();
        $this->ensureTableExists();
        $this->ensureUploadDirectory();
    }

    private function canManage(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator', 'super'], true);
    }

    public function index()
    {
        $items = $this->model
            ->orderBy('urutan_no', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();

        $setting = $this->settingModel->first();
        if (!is_array($setting)) {
            $setting = ['slide_interval' => 8, 'slide_effect' => 'crossfade'];
        }

        return view('Modules\LayarDisplay\Views\admin_index', [
            'title' => 'Layar Display',
            'items' => $items,
            'setting' => $setting,
            'canManage' => $this->canManage(),
        ]);
    }

    public function saveSetting()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $interval = (int) ($this->request->getPost('slide_interval') ?? 8);
        $interval = max(3, min(120, $interval));

        $effect = (string) ($this->request->getPost('slide_effect') ?? 'crossfade');
        if (!in_array($effect, ['crossfade', 'slide_left', 'zoom_fade'], true)) {
            $effect = 'crossfade';
        }

        $existing = $this->settingModel->first();
        if ($existing) {
            $this->settingModel->update((int) $existing['id'], [
                'slide_interval' => $interval,
                'slide_effect' => $effect,
            ]);
        } else {
            $this->settingModel->insert([
                'id' => 1,
                'slide_interval' => $interval,
                'slide_effect' => $effect,
            ]);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function upload()
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $upload = $this->request->getFile('media');
        if (!$upload || !$upload->isValid()) {
            return redirect()->back()->with('error', 'File upload tidak valid.');
        }

        if ($upload->getSize() > self::MAX_UPLOAD_BYTES) {
            return redirect()->back()->with('error', 'File terlalu besar. Maksimum 50MB.');
        }

        $rotation = (int) ($this->request->getPost('rotation') ?? 0);
        $allowedRotation = [-90, 0, 90, 180];
        if (!in_array($rotation, $allowedRotation, true)) {
            $rotation = 0;
        }

        $mime = strtolower((string) $upload->getClientMimeType());
        $ext = strtolower((string) $upload->getClientExtension());

        $isImage = str_starts_with($mime, 'image/') || in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
        $isVideo = str_starts_with($mime, 'video/') || in_array($ext, ['mp4', 'webm', 'ogg'], true);
        if (!$isImage && !$isVideo) {
            return redirect()->back()->with('error', 'Format tidak didukung. Upload gambar (jpg/png/webp/gif) atau video (mp4/webm/ogg).');
        }

        $mediaType = $isVideo ? 'video' : 'image';
        $newName = 'layar_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . ($ext !== '' ? $ext : ($mediaType === 'video' ? 'mp4' : 'jpg'));

        try {
            $upload->move(self::UPLOAD_DIR, $newName);
        } catch (Throwable $e) {
            log_message('error', '[LayarDisplay] Gagal move upload: {msg}', ['msg' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menyimpan file di server.');
        }

        $this->model->insert([
            'media_type' => $mediaType,
            'filename' => $newName,
            'rotation' => $rotation,
            'is_active' => 1,
            'urutan_no' => 1,
        ]);

        return redirect()->to(site_url('admin/layar_display'))->with('success', 'Media berhasil diupload.');
    }

    public function toggle($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $item = $this->model->find((int) $id);
        if (!$item) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $this->model->update((int) $id, [
            'is_active' => empty($item['is_active']) ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }

    public function rotate($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $item = $this->model->find((int) $id);
        if (!$item) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $rotation = (int) ($this->request->getPost('rotation') ?? 0);
        $allowedRotation = [-90, 0, 90, 180];
        if (!in_array($rotation, $allowedRotation, true)) {
            $rotation = 0;
        }

        $this->model->update((int) $id, ['rotation' => $rotation]);
        return redirect()->back()->with('success', 'Rotasi berhasil diperbarui.');
    }

    public function delete($id)
    {
        if (!$this->canManage()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $item = $this->model->find((int) $id);
        if (!$item) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $filePath = self::UPLOAD_DIR . '/' . (string) ($item['filename'] ?? '');
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        $this->model->delete((int) $id);
        return redirect()->back()->with('success', 'Media berhasil dihapus.');
    }

    private function ensureUploadDirectory(): void
    {
        if (!is_dir(self::UPLOAD_DIR)) {
            @mkdir(self::UPLOAD_DIR, 0775, true);
        }
    }

    private function ensureTableExists(): void
    {
        $db = db_connect();
        if ($db->tableExists('layar_display_items')) {
            if (!$db->tableExists('layar_display_setting')) {
                $db->query($this->getCreateSettingSql());
                $db->query("INSERT IGNORE INTO `layar_display_setting` (`id`,`slide_interval`,`slide_effect`) VALUES (1, 8, 'crossfade')");
            }
            return;
        }

        $db->query("
            CREATE TABLE IF NOT EXISTS `layar_display_items` (
              `id` bigint unsigned NOT NULL AUTO_INCREMENT,
              `media_type` enum('image','video') NOT NULL,
              `filename` varchar(255) NOT NULL,
              `rotation` int NOT NULL DEFAULT 0,
              `is_active` tinyint(1) NOT NULL DEFAULT 1,
              `urutan_no` int unsigned NOT NULL DEFAULT 1,
              `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`),
              KEY `idx_active` (`is_active`),
              KEY `idx_urutan` (`urutan_no`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ");

        $db->query($this->getCreateSettingSql());
        $db->query("INSERT IGNORE INTO `layar_display_setting` (`id`,`slide_interval`,`slide_effect`) VALUES (1, 8, 'crossfade')");
    }

    private function getCreateSettingSql(): string
    {
        return "
            CREATE TABLE IF NOT EXISTS `layar_display_setting` (
              `id` int unsigned NOT NULL,
              `slide_interval` int unsigned NOT NULL DEFAULT 8,
              `slide_effect` varchar(32) NOT NULL DEFAULT 'crossfade',
              `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
              `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
        ";
    }
}
