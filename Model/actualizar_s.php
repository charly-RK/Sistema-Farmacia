<?php
// Paso 1. Conexion a una base de datos de php
$servername = "localhost";
$username = "root";
$password = '';
$databasename = "farmacia";

// Create a connection to the database
$conn = mysqli_connect($servername, $username, $password, $databasename);

session_start(); // Inicia la sesión
if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
    $usuario = $_SESSION['usuario'];
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        // Obtener los datos del usuario
        $idU = isset($usuario['id_user']) ? $usuario['id_user'] : '';
        $nombre = isset($usuario['Nombre']) ? $usuario['Nombre'] : '';
        $apellido = isset($usuario['apellido']) ? $usuario['apellido'] : '';
    }
}
$_SESSION['id_user'] = $idU;
$_SESSION['Nombre'] = $nombre; // guarda el nombre de la seccion 
$_SESSION['apellido'] = $apellido; // guarda el el ape de la seccion 
$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();

// Verificar la conexión
if (!$conn) {
    die("Error al conectar a la base de datos: " . mysqli_connect_error());
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
    // Obtener los datos enviados desde el formulario
    $carrito = json_decode($_POST['carrito'], true);


    if (isset($_POST['confirmarCompra1']) && $_POST['confirmarCompra1'] === 'si') {
        // Actualizar el stock de los productos
        foreach ($carrito as $producto) {
            $Producto = $producto['producto'];
            $cantidadComprada = $producto['cantidad'];

            // Consultar el stock actual del producto en la base de datos
            $query = "SELECT stock_disponible FROM productos WHERE nombre_producto = '$Producto'";
            $result = mysqli_query($conn, $query);

            // Verificar si la consulta fue exitosa
            if (!$result) {
                die("Error en la consulta: " . mysqli_error($conn));
            }

            // Obtener el resultado de la consulta
            $row = mysqli_fetch_assoc($result);

            if ($row) {
                $stockActual = $row['stock_disponible'];
                $nuevoStock = $stockActual - $cantidadComprada;

                // Actualizar el stock en la base de datos
                $queryUpdate = "UPDATE productos SET stock_disponible = $nuevoStock WHERE nombre_producto = '$Producto'";
                $updateResult = mysqli_query($conn, $queryUpdate);


                if (!$updateResult) {
                    die("Error al actualizar el stock: " . mysqli_error($conn));
                }
            }
        }


        $productosJSON = json_encode($carrito);


        $nombreUsuario = mysqli_real_escape_string($conn, $nombre);
        $fecha = date('Y-m-d');
        $idUsuario = mysqli_real_escape_string($conn, $idU);
        $min = 1;
        $max = 10000;
        $idP = rand($min, $max);


        $query = "INSERT INTO detallecompra (D_usuario, fecha, id_usuario, id_producto, cantidad, productos)
              VALUES ('$nombreUsuario', '$fecha', '$idUsuario', $idP, '$cantidadComprada', '$productosJSON')";

        // Ejecuta la sentencia SQL
        if (mysqli_query($conn, $query)) {
        } else {
        }

        // Redirigir a una página de confirmación o a la página que desees
        header("Location: ../Controller/Controlador.php?campo=4");
        exit();
    } else {
        // Si el usuario cancela, no se realiza ninguna acción
        //$message = 'Compra Cancelada';
        //header("Location: ../Controller/Controlador.php?campo=6?message=" . urlencode($message));
        header("Location: ../Controller/Controlador.php?campo=6");
    }
}
