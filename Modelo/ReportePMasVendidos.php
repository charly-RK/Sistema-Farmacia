<?php
/**
 * Best Selling Products / Sales Details PDF Report
 */
require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$sql = "SELECT id_detalle, D_usuario, id_producto, cantidad FROM detallecompra ORDER BY cantidad DESC";
$resultado = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(10);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 15, utf8_decode('Reporte de ventas y productos más vendidos'), 0, 1, 'C');

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(45, 10, utf8_decode('ID Detalle'), 1, 0, 'C');
$pdf->Cell(45, 10, utf8_decode('Usuario'), 1, 0, 'C');
$pdf->Cell(45, 10, utf8_decode('ID Producto'), 1, 0, 'C');
$pdf->Cell(45, 10, utf8_decode('Cantidad de productos'), 1, 0, 'C');
$pdf->Ln();

$pdf->SetFont('Arial', '', 9);
if ($resultado) {
    while ($mostrar = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(45, 10, utf8_decode($mostrar['id_detalle']), 1, 0, 'C');
        $pdf->Cell(45, 10, utf8_decode($mostrar['D_usuario']), 1, 0, 'C');
        $pdf->Cell(45, 10, utf8_decode($mostrar['id_producto']), 1, 0, 'C');
        $pdf->Cell(45, 10, utf8_decode($mostrar['cantidad']), 1, 0, 'C');
        $pdf->Ln();
    }
}

$pdf->Output('I', 'Reporte_Ventas_Productos.pdf');
?>
