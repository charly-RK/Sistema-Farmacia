<?php

$valorRecibido = $_GET['campo']; 
if($valorRecibido == 1)
    include("../view/perfilU.php");
if($valorRecibido == 2)
    include("../view/buscar.php");
if($valorRecibido == 3)
    include("../view/insertar.php");
if($valorRecibido == 4)
    include("../view/Catalogo.php");
if($valorRecibido == 5)
    include("../view/conten.php");    
if($valorRecibido == 6)
    include("../view/ProcesoC.php");
if($valorRecibido == 7)
    include("../view/HistorialPedidos.php");       
if($valorRecibido == 8)
    include("../view/Reportes.php"); 
else
echo("");
?>