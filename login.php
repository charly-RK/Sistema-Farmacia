<?php
/**
 * User Authentication Handler
 */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['btnIniciar'])) {
    require_once __DIR__ . '/Config/Conexion.php';

    if (isset($_POST['username']) && isset($_POST['password'])) {
        $usuario = trim($_POST['username']);
        $contrasena = trim($_POST['password']);

        if (empty($usuario) || empty($contrasena)) {
            $message = 'Por favor complete todos los campos.';
            header("Location: index.php?message=" . urlencode($message));
            exit();
        }

        $stmt = mysqli_prepare($conn, "SELECT contra, rango FROM usuarios WHERE usuario = ?");
        mysqli_stmt_bind_param($stmt, "s", $usuario);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($result && mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $hashContrasena = $row['contra'];

            if (password_verify($contrasena, $hashContrasena)) {
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $_SESSION['usuario'] = $usuario;
                $_SESSION['rango'] = $row['rango'];

                header("Location: ./Vista/conten.php");
                exit();
            } else {
                $message = 'Credenciales inválidas';
                header("Location: index.php?message=" . urlencode($message));
                exit();
            }
        } else {
            $message = 'Usuario no encontrado';
            header("Location: index.php?message=" . urlencode($message));
            exit();
        }
        mysqli_stmt_close($stmt);
    }
}
?>
