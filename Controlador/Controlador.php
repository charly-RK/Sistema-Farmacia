<?php
/**
 * Main Controller / View Dispatcher
 */

$campo = isset($_GET['campo']) ? (int)$_GET['campo'] : 5;

switch ($campo) {
    case 1:
        include __DIR__ . "/../Vista/perfilU.php";
        break;
    case 2:
        include __DIR__ . "/../Vista/buscar.php";
        break;
    case 3:
        include __DIR__ . "/../Vista/insertar.php";
        break;
    case 4:
        include __DIR__ . "/../Vista/Catalogo.php";
        break;
    case 5:
        include __DIR__ . "/../Vista/conten.php";
        break;
    case 6:
        include __DIR__ . "/../Vista/ProcesoC.php";
        break;
    case 7:
        include __DIR__ . "/../Vista/HistorialPedidos.php";
        break;
    case 8:
        include __DIR__ . "/../Vista/Reportes.php";
        break;
    default:
        include __DIR__ . "/../Vista/conten.php";
        break;
}
