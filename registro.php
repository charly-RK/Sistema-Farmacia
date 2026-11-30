<?php
/**
 * User Registration Handler
 */

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_once __DIR__ . '/Config/Conexion.php';

    if (isset($_POST['usuario'], $_POST['nombre'], $_POST['apellido'], $_POST['correo'], $_POST['contrasena'])) {
        $usuario    = trim($_POST['usuario']);
        $nombre     = trim($_POST['nombre']);
        $apellido   = trim($_POST['apellido']);
        $correo     = trim($_POST['correo']);
        $contrasena = trim($_POST['contrasena']);

        if (empty($usuario) || empty($nombre) || empty($apellido) || empty($correo) || empty($contrasena)) {
            $message1 = 'Por favor, complete todos los campos.';
            header("Location: index.php?message1=" . urlencode($message1));
            exit();
        }

        // Check if user or email already exists using prepared statement
        $stmt = mysqli_prepare($conn, "SELECT usuario, correo FROM usuarios WHERE usuario = ? OR correo = ?");
        mysqli_stmt_bind_param($stmt, "ss", $usuario, $correo);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) > 0) {
            $message1 = '';
            $message2 = '';
            while ($row = mysqli_fetch_assoc($result)) {
                if ($row['usuario'] === $usuario) {
                    $message2 = 'Usuario ya registrado, por favor inicia sesión.';
                }
                if ($row['correo'] === $correo) {
                    $message1 = 'El correo ya está registrado, por favor usa otro correo.';
                }
            }
            mysqli_stmt_close($stmt);
            header("Location: index.php?message1=" . urlencode($message1) . "&message2=" . urlencode($message2));
            exit();
        }
        mysqli_stmt_close($stmt);

        // Hash password securely
        $contrasena_encriptada = password_hash($contrasena, PASSWORD_DEFAULT);

        // Insert new user
        $stmtInsert = mysqli_prepare($conn, "INSERT INTO usuarios (usuario, Nombre, apellido, correo, contra, rango) VALUES (?, ?, ?, ?, ?, 'usuario')");
        mysqli_stmt_bind_param($stmtInsert, "sssss", $usuario, $nombre, $apellido, $correo, $contrasena_encriptada);

        if (mysqli_stmt_execute($stmtInsert)) {
            mysqli_stmt_close($stmtInsert);
            $message1 = 'Registro exitoso. Ahora puedes iniciar sesión con tu usuario y contraseña.';
            $message2 = 'Registro exitoso. Ahora puedes iniciar sesión con tu usuario y contraseña.';
            header("Location: index.php?message1=" . urlencode($message1) . "&message2=" . urlencode($message2));
            exit();
        } else {
            $error = 'Error en el registro: ' . mysqli_error($conn);
            mysqli_stmt_close($stmtInsert);
            header("Location: index.php?message1=" . urlencode($error));
            exit();
        }
    } else {
        $message1 = 'Por favor, complete todos los campos.';
        header("Location: index.php?message1=" . urlencode($message1));
        exit();
    }
}
?>
