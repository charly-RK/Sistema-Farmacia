
<?php

include("../View/PlantillaReporte.php");

include("../Config/LoginBD.php");


$sql = "SELECT
* from detallecompra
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
  $pdf->Cell(0, 15, 'Reporte de ventas realizadas', 0, 1, 'C');

  $pdf->SetFont('Arial','I',8); 
  $pdf->Cell(45,10,'ID detalle',1,0,'C'); 
  $pdf->Cell(45,10,'Usuario',1,0,'C'); 
  $pdf->Cell(45,10,'ID producto',1,0,'C'); 
  $pdf->Cell(45,10,'Catidad de productos',1,0,'C'); 
  $pdf->Ln(); 
  while($mostrar = mysqli_fetch_array($resultado)){ 
    $pdf->Cell(45, 10, $mostrar['id_detalle'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['D_usuario'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['id_producto'], 1, 0, 'C'); 
    $pdf->Cell(45, 10, $mostrar['cantidad'] , 1, 0, 'C'); 
    $pdf->Ln(); 
}

$pdf->Output('D','Reportes.pdf'); 
?>