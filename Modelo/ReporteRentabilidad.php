<?php
/**
 * Registered Users PDF Report
 */
require_once __DIR__ . '/../Vista/PlantillaReporte.php';

$sql = "SELECT id_user, Nombre, apellido, correo, direccion, telefono FROM usuarios WHERE rango = 'usuario' ORDER BY id_user ASC";
$resultado = mysqli_query($conn, $sql);

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, utf8_decode('Reporte de Clientes / Usuarios Registrados'), 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(20, 10, utf8_decode('ID'), 1, 0, 'C');
$pdf->Cell(45, 10, utf8_decode('Nombre'), 1, 0, 'C');
$pdf->Cell(45, 10, utf8_decode('Apellido'), 1, 0, 'C');
$pdf->Cell(45, 10, utf8_decode('Correo'), 1, 0, 'C');
$pdf->Cell(35, 10, utf8_decode('Teléfono'), 1, 0, 'C');
$pdf->Ln();

$pdf->SetFont('Arial', '', 8);
if ($resultado) {
    while ($mostrar = mysqli_fetch_assoc($resultado)) {
        $pdf->Cell(20, 10, utf8_decode($mostrar['id_user']), 1, 0, 'C');
        $pdf->Cell(45, 10, utf8_decode($mostrar['Nombre']), 1, 0, 'L');
        $pdf->Cell(45, 10, utf8_decode($mostrar['apellido']), 1, 0, 'L');
        $pdf->Cell(45, 10, utf8_decode($mostrar['correo']), 1, 0, 'L');
        $pdf->Cell(35, 10, utf8_decode($mostrar['telefono'] ?: 'N/A'), 1, 0, 'C');
        $pdf->Ln();
    }
}

$pdf->Output('I', 'Reporte_Usuarios.pdf');
?>
