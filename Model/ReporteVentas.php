<?php

include("../View/PlantillaReporte.php");

include("../Config/LoginBD.php");


$sql = "SELECT
nombre_producto,
descripcion,
precio,
stock_disponible
FROM
productos
WHERE
stock_disponible >90;";

$resultado = mysqli_query($conn,$sql);

$pdf = new PDF();
 $pdf->AliasNbPages();
  $pdf->AddPage(); 
  $pdf->Ln(); 
  $pdf->Ln(); 
  $pdf->Ln(); 
  $pdf->Ln(); 




  // Título del reporte
  $pdf->SetFont('Arial', 'B', 14);
  $pdf->Cell(0, 15, 'Reporte de productos con un stock alto', 0, 1, 'C');

  $pdf->SetFont('Arial', 'I', 10);
  $pdf->Cell(0, 15, 'Umbral predeterminado para un stock alto: 90', 0, 1, 'C');




  $pdf->SetFont('Arial','I',8); 
  $pdf->Cell(45,10,'Producto',1,0,'C'); 
  $pdf->Cell(45,10,utf8_decode('Descripción'),1,0,'C'); 
  $pdf->Cell(45,10,'Precio',1,0,'C'); 
  $pdf->Cell(45,10,'Stock disponible',1,0,'C'); 
  $pdf->Ln(); 
  while($mostrar = mysqli_fetch_array($resultado)){ 
    $pdf->Cell(45, 10, $mostrar['nombre_producto'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['descripcion'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['precio'].' $', 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['stock_disponible'], 1, 0, 'C'); 
    $pdf->Ln(); 
}

$pdf->Output('D','Reportes.pdf'); 
?>