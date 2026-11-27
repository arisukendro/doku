<?php

namespace Modules\BukuTamu\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\BukuTamu\Models\BukuTamuModel;

class Admin extends BaseController
{
    private const UPLOAD_DIR = FCPATH . 'uploads/buku_tamu';

    protected BukuTamuModel $model;

    public function __construct()
    {
        helper(['form', 'url']);
        $this->model = new BukuTamuModel();
        $this->ensureTableExists();
    }

    private function canWrite(): bool
    {
        return in_array((string) session('level'), ['admin', 'operator'], true);
    }

    public function index()
    {
        helper('Modules\Core\Helpers\text');

        $items = $this->model
            ->orderBy('created_at', 'DESC')
            ->paginate(20, 'bukutamu');

        return view('Modules\BukuTamu\Views\admin_index', [
            'title' => 'Buku Tamu',
            'items' => $items,
            'pager' => $this->model->pager,
            'canWrite' => $this->canWrite(),
        ]);
    }

    public function delete($id)
    {
        if (!$this->canWrite()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $row = $this->model->find((int) $id);
        if (!$row) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        if (!empty($row['ttd_file'])) {
            $path = self::UPLOAD_DIR . '/' . (string) $row['ttd_file'];
            if (is_file($path)) {
                @unlink($path);
            }
        }

        $this->model->delete((int) $id);
        return redirect()->back()->with('success', 'Data berhasil dihapus.');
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
