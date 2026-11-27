<?php

namespace Modules\LayarDisplay\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\LayarDisplay\Models\LayarDisplayItemModel;
use Modules\LayarDisplay\Models\LayarDisplaySettingModel;

class LayarDisplay extends BaseController
{
    private const UPLOAD_DIR = FCPATH . 'uploads/layar_display';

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

    public function index()
    {
        $items = $this->model
            ->where('is_active', 1)
            ->orderBy('urutan_no', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();

        $setting = $this->settingModel->first();
        $interval = (int) ($setting['slide_interval'] ?? 8);
        $interval = max(3, min(120, $interval));
        $effect = (string) ($setting['slide_effect'] ?? 'crossfade');
        if (!in_array($effect, ['crossfade', 'slide_left', 'zoom_fade'], true)) {
            $effect = 'crossfade';
        }

        return view('Modules\LayarDisplay\Views\public_screen', [
            'items' => $items,
            'interval' => $interval,
            'effect' => $effect,
        ]);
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
