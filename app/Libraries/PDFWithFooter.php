<?php

namespace App\Libraries;

use TCPDF;

class PDFWithFooter extends TCPDF
{
    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 9);

        //$app = new \Config\Aplikasi();
        //$this->Cell(0, 6, $app->email . ' | ' . $app->website, 0, 1, 'L');
        $this->Cell(0, 6, 'Halaman ' . $this->getAliasNumPage() . ' dari ' . $this->getAliasNbPages(), 0, 0, 'R');
    }


    // (Optional) Jika Anda ingin hapus semua header bawaan TCPDF
    public function Header() {}
}
