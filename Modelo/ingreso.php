<?php
/**
 * Insert Product Handler
 */
require_once __DIR__ . '/../Config/Sesion.php';
verificarAdmin();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nombre'], $_POST['descripcion'], $_POST['precio'], $_POST['stock_disponible'], $_POST['categoria'])) {
    $nombre           = trim($_POST['nombre']);
    $descripcion      = trim($_POST['descripcion']);
    $precio           = (float)$_POST['precio'];
    $stock_disponible = (int)$_POST['stock_disponible'];
    $categoria        = trim($_POST['categoria']);
    $imagenNombre     = '';

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileInfo = pathinfo($_FILES['imagen']['name']);
        $extension = strtolower($fileInfo['extension'] ?? '');

        if (in_array($extension, $allowedExtensions)) {
            $uploadDir = __DIR__ . '/../imagen/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $safeFileName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fileInfo['filename']) . '_' . time() . '.' . $extension;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $safeFileName)) {
                $imagenNombre = $safeFileName;
            }
        }
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO productos (nombre_producto, imagen, descripcion, precio, stock_disponible, categoria) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssdis", $nombre, $imagenNombre, $descripcion, $precio, $stock_disponible, $categoria);

    if (mysqli_stmt_execute($stmt)) {
        $message = 'Producto registrado correctamente.';
    } else {
        $message = 'Error en la inserción: ' . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
} else {
    $message = 'Producto no fue registrado: datos incompletos.';
}

header("Location: ../Vista/insertar.php?message=" . urlencode($message));
exit;
?>
