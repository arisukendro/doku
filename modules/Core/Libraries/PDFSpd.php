<?php

use TCPDF;

class PDFSpd extends TCPDF
{
    public $nomorSpd = '';

    public function Header()
    {
        // Kosongkan header default
    }

    public function Footer()
    {
        // Posisi 15 mm dari bawah
        $this->SetY(-15);
        $this->SetFont('helvetica', '', 9);
        $this->Cell(0, 10, 'Halaman ' . $this->getAliasNumPage() . '/' . $this->getAliasNbPages(), 0, 0, 'R');
    }
}
