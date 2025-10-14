
<?php

include("../View/PlantillaReporte.php");

include("../Config/LoginBD.php");


$sql = "SELECT *
FROM detallecompra
ORDER BY fecha;
";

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
  $pdf->Cell(0, 15, 'Reporte de compras realizadas por usuarios', 0, 1, 'C');

  $pdf->SetFont('Arial','I',8); 
  $pdf->Cell(45,10,'Usuario',1,0,'C'); 
  $pdf->Cell(45,10,'Producto',1,0,'C'); 
  $pdf->Cell(45,10,'Cantidad',1,0,'C'); 
  $pdf->Cell(45,10,'Fecha de compra',1,0,'C'); 
  $pdf->Ln(); 
  while($mostrar = mysqli_fetch_array($resultado)){ 
    $pdf->Cell(45, 10, $mostrar['D_usuario'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['id_producto'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['cantidad'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['fecha'] , 1, 0, 'C'); 
    $pdf->Ln(); 
}

$pdf->Output('D','Reportes.pdf'); 
?>