<?php
/**
 * Delete Product Handler
 */
require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin();

if (isset($_GET['nombrePr'])) {
    $nombreP = trim($_GET['nombrePr']);

    $stmt = mysqli_prepare($conn, "DELETE FROM productos WHERE nombre_producto = ?");
    mysqli_stmt_bind_param($stmt, "s", $nombreP);
    $ejecution = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if ($ejecution) {
        header("Location: ../Vista/buscar.php?message=" . urlencode("Producto eliminado correctamente."));
        exit;
    } else {
        header("Location: ../Vista/buscar.php?error=" . urlencode("Error: datos no eliminados."));
        exit;
    }
} else {
    header("Location: ../Vista/buscar.php");
    exit;
}
?>
