<?php
/**
 * Update User Profile Handler
 */
require_once __DIR__ . '/../Config/Sesion.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["editar_perfil"])) {
    $nombre    = trim($_POST["nombre"] ?? '');
    $apellido  = trim($_POST["apellido"] ?? '');
    $correo    = trim($_POST["correo"] ?? '');
    $direccion = trim($_POST["direccion"] ?? '');
    $telefono  = trim($_POST["telefono"] ?? '');
    $cedula    = trim($_POST["cedula"] ?? '');

    $usuario = $_SESSION['usuario'];
    $fotoU = null;

    if (isset($_FILES["fotoU"]) && $_FILES["fotoU"]["error"] === UPLOAD_ERR_OK) {
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $fileInfo = pathinfo($_FILES["fotoU"]["name"]);
        $extension = strtolower($fileInfo['extension'] ?? '');

        if (in_array($extension, $allowedExtensions)) {
            $uploadDir = __DIR__ . '/../img/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $safeFileName = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $fileInfo['filename']) . '_' . time() . '.' . $extension;
            $destination = $uploadDir . $safeFileName;

            if (move_uploaded_file($_FILES["fotoU"]["tmp_name"], $destination)) {
                $fotoU = "../img/" . $safeFileName;
            }
        }
    }

    if ($fotoU) {
        $stmt = mysqli_prepare($conn, "UPDATE usuarios SET Nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, cedula = ?, fotoU = ? WHERE usuario = ?");
        mysqli_stmt_bind_param($stmt, "ssssssss", $nombre, $apellido, $correo, $direccion, $telefono, $cedula, $fotoU, $usuario);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE usuarios SET Nombre = ?, apellido = ?, correo = ?, direccion = ?, telefono = ?, cedula = ? WHERE usuario = ?");
        mysqli_stmt_bind_param($stmt, "sssssss", $nombre, $apellido, $correo, $direccion, $telefono, $cedula, $usuario);
    }

    if (mysqli_stmt_execute($stmt)) {
        $message = 'Perfil actualizado correctamente.';
        $_SESSION['Nombre'] = $nombre;
        $_SESSION['apellido'] = $apellido;
    } else {
        $message = 'Error al actualizar el perfil: ' . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);

    header("Location: ../Vista/editarPer.php?message=" . urlencode($message));
    exit;
}

header("Location: ../Vista/editarPer.php");
exit;
?>
