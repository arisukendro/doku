<?php
namespace Modules\Core\Libraries;

use TCPDF;

class PDFSuratTugas extends TCPDF
{
    public $nomorSurat = '';

    public function Footer()
    {
        $this->SetY(-16); // sedikit lebih tinggi untuk garis
        $this->SetDrawColor(0, 0, 0); // hitam
        $this->SetLineWidth(0.1); // tipis (default 0.57)
        $this->Line($this->original_lMargin, $this->GetY(), $this->w - $this->original_rMargin, $this->GetY());

        $this->SetY(-15);
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, 'Nomor: ' . $this->nomorSurat, 0, 0, 'L');
        $this->Cell(8, 10, 'Halaman ' . $this->getAliasNbPages(), 0, 0, 'R');
    }
}