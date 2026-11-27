<?php
namespace Modules\Watermark\Libraries;

require_once __DIR__ . '/../../../vendor/autoload.php';

use setasign\Fpdi\Tcpdf\Fpdi;

class WatermarkPDF extends Fpdi
{
    protected $fontName = 'bookmanoldstyle';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @param string $sourceFile
     * @param string $outputFile
     * @param array  $texts   Array teks watermark (multi baris)
     * @param float  $opacity Transparansi
     * @param array  $rgb     Warna [R,G,B]
     * @param array  $sizes   Ukuran font per baris
     */
    public function addTextMark(
        $sourceFile,
        $outputFile,
        array $texts,
        float $opacity = 0.2,
        array $rgb = [100, 100, 100],
        array $sizes = [],
        ?string $imagePath = null,
        float $imageOpacity = 0.2,
        float $imageScalePercent = 35.0,
        string $wmType = 'text'
    ) {
        $sourceFile = realpath($sourceFile);
        if (!$sourceFile) {
            throw new \Exception("File PDF tidak ditemukan: $sourceFile");
        }

        // === PRE-CONVERT PDF (FPDI SAFE) ===
        $tmpFile = tempnam(sys_get_temp_dir(), 'pdf_');
        $cmd = sprintf(
            'gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.3 -o %s -f %s',
            escapeshellarg($tmpFile),
            escapeshellarg($sourceFile)
        );
        exec($cmd, $out, $ret);

        if ($ret !== 0 || !file_exists($tmpFile)) {
            throw new \Exception("Pre-convert PDF gagal.");
        }

        // === LOAD PDF ===
        $pdf = new Fpdi();
        $pageCount = $pdf->setSourceFile($tmpFile);

        for ($p = 1; $p <= $pageCount; $p++) {
            $tplId = $pdf->importPage($p);
            $size  = $pdf->getTemplateSize($tplId);

            $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $pdf->useTemplate($tplId);

            // === CENTER PAGE ===
            $centerX = $size['width'] / 2;
            $centerY = $size['height'] / 2;

            // === HITUNG TOTAL TINGGI TEKS ===
            $totalHeight = 0;
            foreach ($texts as $i => $t) {
                if (trim($t) === '') continue;
                $fontSize = $sizes[$i] ?? 30;
                $totalHeight += ($fontSize + 4);
            }

            $startY = $centerY - ($totalHeight / 2);

            $drawText = in_array($wmType, ['text', 'both'], true);
            $drawImage = in_array($wmType, ['image', 'both'], true) && $imagePath && is_file($imagePath);

            if ($drawText) {
                // === WATERMARK TEXT ===
                $pdf->StartTransform();
                $pdf->Rotate(45, $centerX, $centerY);

                $pdf->SetAlpha($opacity);
                $pdf->SetTextColor($rgb[0], $rgb[1], $rgb[2]);

                $currentY = $startY;

                foreach ($texts as $i => $t) {
                    if (trim($t) === '') {
                        continue;
                    }

                    $fontSize = $sizes[$i] ?? 30;
                    $pdf->SetFont($this->fontName, '', $fontSize);

                    $pdf->SetXY(0, $currentY);
                    $pdf->Cell(
                        $size['width'],
                        $fontSize + 2,
                        $t,
                        0,
                        1,
                        'C'
                    );

                    $currentY += ($fontSize + 4);
                }

                $pdf->StopTransform();
                $pdf->SetAlpha(1);
            }

            if ($drawImage) {
                $info = @getimagesize($imagePath);
                if ($info && !empty($info[0]) && !empty($info[1])) {
                    $imgWidthPx = (float) $info[0];
                    $imgHeightPx = (float) $info[1];
                    $ratio = $imgHeightPx / $imgWidthPx;

                    $targetWidth = $size['width'] * (max(5.0, min(90.0, $imageScalePercent)) / 100);
                    $targetHeight = $targetWidth * $ratio;

                    $maxHeight = $size['height'] * 0.7;
                    if ($targetHeight > $maxHeight) {
                        $targetHeight = $maxHeight;
                        $targetWidth = $targetHeight / $ratio;
                    }

                    $imgX = ($size['width'] - $targetWidth) / 2;
                    $imgY = ($size['height'] - $targetHeight) / 2;

                    $pdf->SetAlpha(max(0.1, min(1.0, $imageOpacity)));
                    $pdf->Image($imagePath, $imgX, $imgY, $targetWidth, $targetHeight, '', '', '', true, 300, '', false, false, 0, false, false, false);
                    $pdf->SetAlpha(1);
                }
            }
        }

        $pdf->Output($outputFile, 'F');

        // === CLEANUP ===
        @unlink($tmpFile);
        @unlink($sourceFile);
    }
}
