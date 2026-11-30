<?php
/**
 * Process Checkout - Credit Card Payment
 */
require_once __DIR__ . '/../Config/Sesion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $carritoRaw = $_POST['carrito'] ?? '[]';
    $carrito = json_decode($carritoRaw, true);
    $confirmar = $_POST['confirmarCompra'] ?? 'no';

    if ($confirmar === 'si' && !empty($carrito) && is_array($carrito)) {
        mysqli_begin_transaction($conn);

        try {
            $totalCantidad = 0;
            $stmtStock = mysqli_prepare($conn, "SELECT id_producto, stock_disponible FROM productos WHERE nombre_producto = ? FOR UPDATE");
            $stmtUpdate = mysqli_prepare($conn, "UPDATE productos SET stock_disponible = ? WHERE id_producto = ?");

            $lastProductoId = null;

            foreach ($carrito as $item) {
                $nombreProducto = trim($item['producto'] ?? '');
                $cantidadComprada = (int)($item['cantidad'] ?? 0);

                if (empty($nombreProducto) || $cantidadComprada <= 0) {
                    continue;
                }

                $totalCantidad += $cantidadComprada;

                mysqli_stmt_bind_param($stmtStock, "s", $nombreProducto);
                mysqli_stmt_execute($stmtStock);
                $resStock = mysqli_stmt_get_result($stmtStock);

                if ($resStock && $row = mysqli_fetch_assoc($resStock)) {
                    $idProd = (int)$row['id_producto'];
                    $lastProductoId = $idProd;
                    $stockActual = (int)$row['stock_disponible'];
                    $nuevoStock = max(0, $stockActual - $cantidadComprada);

                    mysqli_stmt_bind_param($stmtUpdate, "ii", $nuevoStock, $idProd);
                    mysqli_stmt_execute($stmtUpdate);
                }
            }

            mysqli_stmt_close($stmtStock);
            mysqli_stmt_close($stmtUpdate);

            // Record purchase order in detallecompra
            $nombreUsuario = $nombre . ' ' . $apellido;
            $fecha = date('Y-m-d');
            $idUsuario = (int)$idU;
            $productosJSON = json_encode($carrito, JSON_UNESCAPED_UNICODE);

            $stmtDetalle = mysqli_prepare($conn, "INSERT INTO detallecompra (D_usuario, fecha, id_usuario, id_producto, cantidad, productos) VALUES (?, ?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmtDetalle, "ssiiis", $nombreUsuario, $fecha, $idUsuario, $lastProductoId, $totalCantidad, $productosJSON);
            mysqli_stmt_execute($stmtDetalle);
            mysqli_stmt_close($stmtDetalle);

            mysqli_commit($conn);

            header("Location: ../Controlador/Controlador.php?campo=4&success=" . urlencode("Pago con tarjeta procesado con éxito."));
            exit();
        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: ../Controlador/Controlador.php?campo=6&error=" . urlencode("Error al procesar el pago con tarjeta: " . $e->getMessage()));
            exit();
        }
    } else {
        header("Location: ../Controlador/Controlador.php?campo=6");
        exit();
    }
} else {
    header("Location: ../Controlador/Controlador.php?campo=4");
    exit();
}
?>
