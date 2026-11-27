<?php

namespace Modules\Core\Libraries;

use TCPDF;

class PDFWithFooter extends TCPDF
{
    /**
     * Teks footer kiri (opsional)
     * Boleh kosong, boleh diisi dari controller
     */
    public string $footerLeft = '';

    public function Header()
    {
        // kosongkan header bawaan TCPDF
    }

    public function Footer()
    {
        $this->SetFont('dejavusans', 'I', 8);

        $pageWidth  = $this->getPageWidth();
        $pageHeight = $this->getPageHeight();
        $m          = $this->getMargins();

        // Turunkan footer sekitar 0,4 cm (4 mm) dari posisi lama
        $y = $pageHeight - 11;

        // =====================
        // KIRI (pakai margin)
        // =====================
        if (!empty($this->footerLeft)) {
            $this->SetXY($m['left'], $y);
            $this->Cell(0, 6, $this->footerLeft, 0, 0, 'L');
        }

        // =====================
        // KANAN (PAKSA TEPI KERTAS)
        // =====================
        $text = 'Halaman ' . $this->getAliasNumPage();

        // hitung lebar teks
        $textWidth = $this->GetStringWidth($text);

        // X = lebar halaman - lebar teks - 2mm buffer
        $x = $pageWidth - $textWidth - 2;

        $this->SetXY($x, $y);
        $this->Cell($textWidth, 6, $text, 0, 0, 'L');
    }

}
