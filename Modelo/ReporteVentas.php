<?php
/**
 * High Stock Products PDF Report
 */
require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$sql = "SELECT nombre_producto, descripcion, precio, stock_disponible FROM productos WHERE stock_disponible >= 90 ORDER BY stock_disponible DESC";
$resultado = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Reporte de productos con stock alto'), 0, 1, 'C');
$pdf->SetFont('Arial', 'I', 10);
$pdf->Cell(0, 8, utf8_decode('Umbral predeterminado: 90 unidades o más'), 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(50, 10, utf8_decode('Producto'), 1, 0, 'C');
$pdf->Cell(70, 10, utf8_decode('Descripción'), 1, 0, 'C');
$pdf->Cell(30, 10, utf8_decode('Precio'), 1, 0, 'C');
$pdf->Cell(40, 10, utf8_decode('Stock disponible'), 1, 0, 'C');
$pdf->Ln();

$pdf->SetFont('Arial', '', 8);
if ($resultado) {
    while ($mostrar = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(50, 10, utf8_decode($mostrar['nombre_producto']), 1, 0, 'L');
        $desc = strlen($mostrar['descripcion']) > 45 ? substr($mostrar['descripcion'], 0, 42) . '...' : $mostrar['descripcion'];
        $pdf->Cell(70, 10, utf8_decode($desc), 1, 0, 'L');
        $pdf->Cell(30, 10, '$' . number_format($mostrar['precio'], 2), 1, 0, 'C');
        $pdf->Cell(40, 10, utf8_decode($mostrar['stock_disponible']), 1, 0, 'C');
        $pdf->Ln();
    }
}

$pdf->Output('I', 'Reporte_Alto_Stock.pdf');
?>
