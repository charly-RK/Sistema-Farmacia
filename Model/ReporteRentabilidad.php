
<?php
include("../View/PlantillaReporte.php");

 

include("../Config/LoginBD.php");

 

 

$sql = "SELECT id_user,

Nombre, apellido, direccion

FROM usuarios

Where rango = 'usuario'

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

  $pdf->Cell(0, 15, 'Reporte de Usuarios', 0, 1, 'C');

 

  $pdf->SetFont('Arial','I',8);

  $pdf->Cell(45,10,'Id Usuario',1,0,'C');

  $pdf->Cell(45,10,'Nombre',1,0,'C');

  $pdf->Cell(45,10,'Apellido',1,0,'C');

  $pdf->Cell(45,10,utf8_decode('Dirección'),1,0,'C');

  $pdf->Ln();

  while($mostrar = mysqli_fetch_array($resultado)){

    $pdf->Cell(45, 10, $mostrar['id_user'], 1, 0, 'C');

    $pdf->Cell(45, 10, $mostrar['Nombre'] , 1, 0, 'C');

    $pdf->Cell(45, 10, $mostrar['apellido'] , 1, 0, 'C');

    $pdf->Cell(45, 10, $mostrar['direccion'] , 1, 0, 'C');

    $pdf->Ln();

}

 

$pdf->Output('D','Reportes.pdf');

?>