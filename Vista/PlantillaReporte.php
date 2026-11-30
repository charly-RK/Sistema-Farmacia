<?php
/**
 * PDF Report Template using FPDF
 */
require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin();

require_once __DIR__ . '/../Fpdf/fpdf.php';

class PDF extends FPDF
{
    function Header()
    {
        $logoPath = __DIR__ . '/../img/LogoP.png';
        if (file_exists($logoPath)) {
            $this->Image($logoPath, 10, 10, 30);
        }
        $this->SetFont('Arial', 'B', 17);
        $this->Cell(0, 10, 'JC Vida Saludable', 0, 1, 'C');

        $this->SetFont('Arial', '', 12);
        $nombreResponsable = ($_SESSION['Nombre'] ?? '') . ' ' . ($_SESSION['apellido'] ?? '');
        $this->Cell(0, 10, utf8_decode('Farmacéutico responsable: ') . utf8_decode(trim($nombreResponsable)), 0, 1, 'C');

        $this->Line(10, 45, 200, 45);

        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Fecha del reporte: ' . date('d/m/Y'), 0, 1, 'C');
        $this->Ln(5);
    }

    function Footer()
    {
        $this->SetY(-25);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, utf8_decode('Página ') . $this->PageNo() . ' de {nb}', 0, 1, 'C');
        $this->Cell(0, 5, utf8_decode('Dirección: Calle Principal #123, Riobamba'), 0, 1, 'C');
        $this->Cell(0, 5, utf8_decode('Teléfono: (123) 456-7890 | Email: jcvidasaludable@gmail.com'), 0, 1, 'C');
        $this->Line(10, $this->GetY(), 200, $this->GetY());
    }
}
?>
