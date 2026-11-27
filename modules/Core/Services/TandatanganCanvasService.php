<?php

namespace Modules\Core\Services;

use Exception;

class TandatanganCanvasService
{
    /**
     * Simpan tanda tangan canvas (data URL base64) ke uploads/{module}/ttd/{tahun}
     * dan mengembalikan relative path yang siap disimpan ke DB.
     */
    public function save(string $canvasDataUrl, int $pegawaiId, string $module = 'cuti'): string
    {
        if (
            empty($canvasDataUrl) ||
            !is_string($canvasDataUrl) ||
            !str_starts_with($canvasDataUrl, 'data:image')
        ) {
            throw new Exception('Data tanda tangan canvas tidak valid');
        }

        $base64 = preg_replace('#^data:image/\w+;base64,#i', '', $canvasDataUrl);
        $binary = base64_decode((string) $base64);

        if ($binary === false) {
            throw new Exception('Data tanda tangan canvas tidak valid');
        }

        $tahun = date('Y');
        $dir = FCPATH . "uploads/{$module}/ttd/{$tahun}";
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $safePegawaiId = max(0, (int) $pegawaiId);
        $filename = 'ttd_' . $safePegawaiId . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.png';
        $fullPath = $dir . '/' . $filename;

        if (file_put_contents($fullPath, $binary) === false) {
            throw new Exception('Gagal menyimpan tanda tangan canvas');
        }

        return "{$module}/ttd/{$tahun}/{$filename}";
    }
}

