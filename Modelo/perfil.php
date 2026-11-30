<?php
/**
 * User Profile Component
 */
require_once __DIR__ . '/../Config/Conexion.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['usuario'])) {
    $session_user = $_SESSION['usuario'];
    $stmt = mysqli_prepare($conn, "SELECT Nombre, apellido, rango, correo, direccion, telefono, cedula, fotoU FROM usuarios WHERE usuario = ?");
    mysqli_stmt_bind_param($stmt, "s", $session_user);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        $nombre = htmlspecialchars($usuario['Nombre'] ?? '');
        $apellido = htmlspecialchars($usuario['apellido'] ?? '');
        $rango = htmlspecialchars($usuario['rango'] ?? '');
        $correo = htmlspecialchars($usuario['correo'] ?? '');
        $direccion = htmlspecialchars($usuario['direccion'] ?? '');
        $telefono = htmlspecialchars($usuario['telefono'] ?? '');
        $cedula = htmlspecialchars($usuario['cedula'] ?? '');
        $fotoU = $usuario['fotoU'] ?? '';
?>

        <div class="profile-container">
            <div class="profile-image">
                <?php if (!empty($fotoU) && file_exists(__DIR__ . '/../' . ltrim($fotoU, './'))) { ?>
                    <img src="<?php echo htmlspecialchars($fotoU); ?>" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                <?php } else { ?>
                    <img src="../img/logo.png" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                <?php } ?>
            </div>
            <div class="profile-details">
                <div class="profile-name"><?php echo $nombre . ' ' . $apellido; ?></div>
                <div class="profile-username"><?php echo $rango; ?></div>
                <div class="pot1">
                    <div class="profile-email">Correo: <?php echo $correo; ?></div>
                    <div class="profile-address">Dirección: <?php echo $direccion; ?></div>
                    <div class="profile-phone">Teléfono: <?php echo $telefono; ?></div>
                    <div class="profile-cedula">Cédula: <?php echo $cedula; ?></div>
                </div>
                <a href="../Vista/editarPer.php" class="edit-button">Editar</a>
            </div>
        </div>

<?php
    }
    mysqli_stmt_close($stmt);
}
?>
