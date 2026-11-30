<?php
/**
 * Update Product Handler
 */
require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin();

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["editar_producto"])) {
    $nombre = trim($_POST["nombre"] ?? '');
    $descripcion = trim($_POST["descripcion"] ?? '');
    $precio = (float)($_POST["precio"] ?? 0.0);
    $categoria = trim($_POST["categoria"] ?? '');
    $stock = (int)($_POST["stock"] ?? 0);

    if ($id > 0 && !empty($nombre) && !empty($categoria)) {
        $stmt = mysqli_prepare($conn, "UPDATE productos SET nombre_producto = ?, descripcion = ?, precio = ?, categoria = ?, stock_disponible = ? WHERE id_producto = ?");
        mysqli_stmt_bind_param($stmt, "ssdsii", $nombre, $descripcion, $precio, $categoria, $stock, $id);

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Producto actualizado correctamente.';
        } else {
            $message = 'Error al actualizar el producto: ' . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = 'Datos de producto inválidos o incompletos.';
    }
}

header("Location: ../Vista/Modificar.php?id=" . $id . "&message=" . urlencode($message));
exit;
?>
