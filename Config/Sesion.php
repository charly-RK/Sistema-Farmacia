<?php
/**
 * Session and Authentication Middleware
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/Conexion.php';

// Verify authentication
if (!isset($_SESSION['usuario']) || empty($_SESSION['usuario'])) {
    header("Location: ../index.php?message=" . urlencode("Debe iniciar sesión para continuar."));
    exit;
}

$session_username = $_SESSION['usuario'];
$stmt = mysqli_prepare($conn, "SELECT id_user, usuario, Nombre, apellido, correo, rango, direccion, telefono, cedula, fotoU FROM usuarios WHERE usuario = ?");
mysqli_stmt_bind_param($stmt, "s", $session_username);
mysqli_stmt_execute($stmt);
$user_result = mysqli_stmt_get_result($stmt);

if ($user_result && mysqli_num_rows($user_result) > 0) {
    $usuario_data = mysqli_fetch_assoc($user_result);
    $idU = $usuario_data['id_user'];
    $nombre = $usuario_data['Nombre'];
    $apellido = $usuario_data['apellido'];
    $rango = $usuario_data['rango'];
    $fotoU = $usuario_data['fotoU'];
    $correo = $usuario_data['correo'];
    $direccion = $usuario_data['direccion'];
    $telefono = $usuario_data['telefono'];
    $cedula = $usuario_data['cedula'];

    $_SESSION['id_user'] = $idU;
    $_SESSION['rango'] = $rango;
    $_SESSION['Nombre'] = $nombre;
    $_SESSION['apellido'] = $apellido;
} else {
    // Session user no longer exists in database
    session_destroy();
    header("Location: ../index.php?message=" . urlencode("Sesión inválida. Inicie sesión nuevamente."));
    exit;
}
mysqli_stmt_close($stmt);

/**
 * Enforce administrator privileges
 */
function verificarAdmin() {
    global $rango;
    if (strtolower($rango) !== 'administrador') {
        header("Location: ../Vista/conten.php?message=" . urlencode("Acceso denegado. Se requieren permisos de administrador."));
        exit;
    }
}
