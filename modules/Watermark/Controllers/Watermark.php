<?php
namespace Modules\Watermark\Controllers;

use Modules\Core\Controllers\BaseController;
use Modules\Watermark\Libraries\WatermarkPDF;

class Watermark extends BaseController
{
    public function index()
    {
        return view('Modules\Watermark\Views\upload_form');
    }

    public function upload()
    {
        if (!is_dir(WRITEPATH . 'uploads')) {
            mkdir(WRITEPATH . 'uploads', 0755, true);
        }

        $files = $this->request->getFiles();

        // === WATERMARK INPUT (MULTI BARIS) ===
        $wmText = $this->request->getPost('wm_text') ?? [];
        $wmSize = $this->request->getPost('wm_size') ?? [];
        $wmType = (string) ($this->request->getPost('wm_type') ?? 'text');
        if (!in_array($wmType, ['text', 'image', 'both'], true)) {
            $wmType = 'text';
        }

        // === TAMPILAN ===
        $opacity = (float) $this->request->getPost('opacity');
        $opacity = ($opacity > 0 && $opacity <= 1) ? $opacity : 0.2;

        $imageOpacity = (float) $this->request->getPost('image_opacity');
        $imageOpacity = ($imageOpacity > 0 && $imageOpacity <= 1) ? $imageOpacity : 0.2;

        $imageScale = (float) $this->request->getPost('image_scale');
        $imageScale = ($imageScale >= 5 && $imageScale <= 90) ? $imageScale : 35.0;

        $r = (int) $this->request->getPost('r');
        $g = (int) $this->request->getPost('g');
        $b = (int) $this->request->getPost('b');

        $rgb = [
            ($r >= 0 && $r <= 255) ? $r : 100,
            ($g >= 0 && $g <= 255) ? $g : 100,
            ($b >= 0 && $b <= 255) ? $b : 100,
        ];

        // === VALIDASI FILE ===
        if (empty($files['pdfs'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tidak ada file yang diupload.');
        }

        $pdfUploads = $files['pdfs'];
        if (!is_array($pdfUploads)) {
            $pdfUploads = [$pdfUploads];
        }
        $pdfUploads = array_values(array_filter($pdfUploads, static fn($f) => $f instanceof \CodeIgniter\HTTP\Files\UploadedFile));
        if ($pdfUploads === []) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tidak ada file PDF yang diterima server.');
        }

        // pastikan ada minimal satu teks watermark
        $hasText = false;
        foreach ($wmText as $t) {
            if (trim($t) !== '') {
                $hasText = true;
                break;
            }
        }

        $wmImagePath = null;
        $wmImage = $this->request->getFile('wm_image');
        $hasImage = $wmImage && $wmImage->isValid() && $wmImage->getError() === UPLOAD_ERR_OK;
        if ($hasImage) {
            $imageExt = strtolower((string) $wmImage->getExtension());
            if (!in_array($imageExt, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'File watermark gambar harus PNG/JPG/JPEG/WEBP.');
            }

            $imageName = 'wm_logo_' . time() . '_' . $wmImage->getRandomName();
            $wmImage->move(WRITEPATH . 'uploads/', $imageName, true);
            $wmImagePath = WRITEPATH . 'uploads/' . $imageName;
        }

        if ($wmType === 'text' && !$hasText) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Teks watermark tidak boleh kosong.');
        }

        if ($wmType === 'image' && !$hasImage) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Silakan upload gambar/logo untuk watermark gambar.');
        }

        if ($wmType === 'both' && !$hasText && !$hasImage) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Isi teks watermark atau upload gambar/logo watermark.');
        }

        $outputFiles = [];
        $firstFailure = null;

        foreach ($pdfUploads as $file) {
            if (!$file->isValid()) {
                continue;
            }

            $ext = strtolower((string) $file->getExtension());
            $clientExt = strtolower((string) $file->getClientExtension());
            $mime = strtolower((string) $file->getClientMimeType());
            $isPdf = ($ext === 'pdf')
                || ($clientExt === 'pdf')
                || (str_ends_with(strtolower((string) $file->getClientName()), '.pdf'))
                || str_contains($mime, 'pdf');
            if (!$isPdf) {
                continue;
            }

            $originalName = $file->getRandomName();
            $inputPath    = WRITEPATH . 'uploads/' . $originalName;

            $file->move(WRITEPATH . 'uploads/', $originalName);

            $pathInfo   = pathinfo($originalName);
            $outputFile = WRITEPATH . 'uploads/' . $pathInfo['filename'] . '_watermark.pdf';

            try {
                $pdf = new WatermarkPDF();
                $pdf->addTextMark(
                    $inputPath,
                    $outputFile,
                    $wmText,
                    $opacity,
                    $rgb,
                    $wmSize,
                    $wmImagePath,
                    $imageOpacity,
                    $imageScale,
                    $wmType
                );

                $outputFiles[] = $outputFile;
            } catch (\Throwable $e) {
                @unlink($inputPath);
                if ($firstFailure === null) {
                    $firstFailure = $e->getMessage();
                }
                continue;
            }
        }

        if (empty($outputFiles)) {
            if ($wmImagePath && is_file($wmImagePath)) {
                @unlink($wmImagePath);
            }
            $errorMessage = 'Tidak ada file PDF valid yang berhasil diproses.';
            if ($firstFailure) {
                $errorMessage .= ' Detail: ' . $firstFailure;
            }
            return redirect()->back()
                ->withInput()
                ->with('error', $errorMessage);
        }

        // === JIKA SATU FILE → DOWNLOAD LANGSUNG ===
        if (count($outputFiles) === 1) {
            $downloadPath = $outputFiles[0];
            $downloadName = basename($downloadPath);

            $response = $this->response
                ->download($downloadPath, null)
                ->setFileName($downloadName);

            register_shutdown_function(function () use ($outputFiles, $wmImagePath) {
                foreach ($outputFiles as $f) {
                    @unlink($f);
                }
                if ($wmImagePath && is_file($wmImagePath)) {
                    @unlink($wmImagePath);
                }
            });

            return $response;
        }

        // === JIKA BANYAK FILE → ZIP ===
        $zipFile = WRITEPATH . 'uploads/watermark_results_' . time() . '.zip';
        $zip = new \ZipArchive();

        if ($zip->open($zipFile, \ZipArchive::CREATE) === true) {
            foreach ($outputFiles as $f) {
                $zip->addFile($f, basename($f));
            }
            $zip->close();
        }

        $response = $this->response
            ->download($zipFile, null)
            ->setFileName('watermark_results.zip');

        register_shutdown_function(function () use ($outputFiles, $zipFile, $wmImagePath) {
            foreach ($outputFiles as $f) {
                @unlink($f);
            }
            @unlink($zipFile);
            if ($wmImagePath && is_file($wmImagePath)) {
                @unlink($wmImagePath);
            }
        });

        return $response;
    }
}
