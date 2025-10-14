<?php
session_start(); // Inicia la sesión

include("../config/LoginBD.php");

if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
    $usuario = $_SESSION['usuario'];
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
    $resultado = mysqli_query($conn, $sql);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $usuario = mysqli_fetch_assoc($resultado);
        // Obtener los datos del usuario
        $rango = isset($usuario['rango']) ? $usuario['rango'] : '';
    }
}

$_SESSION['rango'] = $rango;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmacia</title>

</head>

<body>
    <div class="menuLateral"></div>
    <div class="sidebar">
        <ul>
            <li class="logo">
                <a href="../Controller/Controlador.php?campo=5">
                    <div class="icon">
                        <ion-icon name="logo-flickr"></ion-icon>
                    </div>
                    <div class="text">JCVidaSaludable</div>
                </a>
            </li>

            <div class="Menulist">
                <li class="active" data-menu="inicio" data-link="../Controller/Controlador.php?campo=5">
                    <a href="../Controller/Controlador.php?campo=5">
                        <div class="icon">
                            <ion-icon name="home-outline"></ion-icon>
                        </div>
                        <div class="text">INICIO</div>
                    </a>
                </li>
                <li class="active" data-menu="inicio" data-link="../Controller/Controlador.php?campo=1" data-menu="perfil">
                    <a href="../Controller/Controlador.php?campo=1">
                        <div class="icon">
                            <ion-icon name="person-circle-outline"></ion-icon>
                        </div>
                        <div class="text">PERFIL</div>
                    </a>
                </li>


                <!--ACTIVAR BOTON ADMION || USER -->
                <?php if ($rango === "administrador" || $rango === "Administrador") { ?>

                    <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=2" data-menu="buscar">
                        <a href="../Controller/Controlador.php?campo=2" class="option">
                            <div class="icon">
                                <ion-icon name="search-outline"></ion-icon>
                            </div>
                            <div class="text">BUSCAR</div>
                        </a>
                    </li>

                    <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=3" data-menu="agregar">
                        <a href="../Controller/Controlador.php?campo=3">
                            <div class="icon">
                                <ion-icon name="add-circle-outline"></ion-icon>
                            </div>
                            <div class="text">AÑADIR PRODUCTO</div>
                        </a>
                    </li>
                <?php } ?>

                <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=4" data-menu="catalogo">
                    <a href="../Controller/Controlador.php?campo=4">
                        <div class="icon">
                            <ion-icon name="apps-outline"></ion-icon>
                        </div>
                        <div class="text">CATÁLOGO</div>
                    </a>
                </li>
                <li class="active" data-menu="compra" data-link="./Controller/Controlador.php?campo=6" data-menu="compra">
                    <a href="../Controller/Controlador.php?campo=6">
                        <div class="icon">
                            <ion-icon name="cash-outline"></ion-icon>
                        </div>
                        <div class="text">PROCESO DE COMPRA</div>
                    </a>
                </li>
                <li class="active" data-menu="HistorialP" data-link="../Controller/Controlador.php?campo=7">
                    <a href="../Controller/Controlador.php?campo=7">
                        <div class="icon">
                            <ion-icon name="reader-outline"></ion-icon>
                        </div>
                        <div class="text">HISTORIAL DE PEDIDOS</div>
                    </a>
                </li>
                <li class="active" data-menu="Reportes" data-link="../Controller/Controlador.php?campo=8">
                    <a href="../Controller/Controlador.php?campo=8">
                        <div class="icon">
                            <ion-icon name="folder-outline"></ion-icon>
                        </div>
                        <div class="text">REPORTES</div>
                    </a>
                </li>
            </div>

            <div class="bottom">
                <li>
                    <a href="">
                        <div class="icon">
                            <div class="imgBox">
                                <?php
                                include("../Model/perfil.php");
                                if (!empty($fotoU)) { ?>
                                    <!-- Muestra la imagen del perfil si está disponible -->
                                    <img src="<?php echo $fotoU; ?>" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                                <?php } else { ?>
                                    <!-- Si no hay imagen, muestra una imagen por defecto -->
                                    <img src="../img/default_profile_image.jpg" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                                <?php } ?>
                            </div>
                        </div>
                        <div class="text"><?php echo $nombre . ' ' . $apellido; ?></div>
                    </a>
                </li>

                <li>
                    <a href="../index.php"> <!-- Redirige al usuario al archivo "index.php" -->
                        <div class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </div>
                        <div class="text1">SALIR</div>
                    </a>
                </li>
            </div>
        </ul>
    </div>

    <?php
    include("../config/LoginBD.php");

    if (isset($_SESSION['usuario'])) { // Verifica si la variable $_SESSION['usuario'] está establecida
        $usuario = $_SESSION['usuario'];
        $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario'";
        $resultado = mysqli_query($conn, $sql);

        if ($resultado && mysqli_num_rows($resultado) > 0) {
            $usuario = mysqli_fetch_assoc($resultado);
            // Obtener los datos del usuario para mostrarlos en los campos del formulario
            $nombre = isset($usuario['Nombre']) ? $usuario['Nombre'] : '';
            $apellido = isset($usuario['apellido']) ? $usuario['apellido'] : '';
            $correo = isset($usuario['correo']) ? $usuario['correo'] : '';
            $direccion = isset($usuario['direccion']) ? $usuario['direccion'] : '';
            $telefono = isset($usuario['telefono']) ? $usuario['telefono'] : '';
            $cedula = isset($usuario['cedula']) ? $usuario['cedula'] : '';
            $fotoU = isset($usuario['fotoU']) ? $usuario['fotoU'] : '';
        } else {
            echo "Error al obtener la información del usuario.";
        }
    } else {
        echo "La sesión no ha sido iniciada o el usuario no está establecido.";
    }

    // Si se envió el formulario, se actualizarán los datos en la base de datos
    if (isset($_POST['editar_perfil'])) {
        $nuevoNombre = $_POST['nombre'];
        $nuevoApellido = $_POST['apellido'];
        $nuevoCorreo = $_POST['correo'];
        $nuevaDireccion = $_POST['direccion'];
        $nuevoTelefono = $_POST['telefono'];
        $nuevaCedula = $_POST['cedula'];

        // Si se seleccionó una nueva imagen de perfil, se actualizará también
        if ($_FILES['fotoU']['name'] != '') {
            $fotoNombre = $_FILES['fotoU']['name'];
            $fotoTmp = $_FILES['fotoU']['tmp_name'];
            $fotoTamaño = $_FILES['fotoU']['size'];
            $fotoError = $_FILES['fotoU']['error'];
            $fotoTipo = $_FILES['fotoU']['type'];

            // Verificar si la imagen es válida
            $permitidos = array("image/jpg", "image/jpeg", "image/png");
            if (in_array($fotoTipo, $permitidos) && $fotoTamaño < 5000000) {
                $ruta = "../img/fotos_perfil/" . $fotoNombre;
                move_uploaded_file($fotoTmp, $ruta);
                $fotoU = $ruta;
            } else {
                echo "Error al cargar la imagen. Asegúrate de que sea en formato JPG, JPEG o PNG y que su tamaño sea menor a 5MB.";
            }
        }

        // Actualizar los datos del usuario en la base de datos
        $sql = "UPDATE usuarios SET Nombre = '$nuevoNombre', apellido = '$nuevoApellido', correo = '$nuevoCorreo', direccion = '$nuevaDireccion', telefono = '$nuevoTelefono', cedula = '$nuevaCedula', fotoU = '$fotoU' WHERE usuario = '$usuario'";
        if (mysqli_query($conn, $sql)) {
            // Redireccionar a la página de perfil después de guardar los cambios
            header("Location: perfil.php");
            exit();
        } else {
            echo "Error al actualizar los datos del usuario: " . mysqli_error($conn);
        }
    }
    ?>


    <section>
        <main>
            <!-- Formulario para editar el perfil -->
            <div class="product-container">
                <form action="../Model/editarP.php" method="post" class="Formulario" enctype="multipart/form-data">
                    <h3>Editar Perfil</h3>
                    <div class="form-group">
                        <label for="user-name">Nombre</label>
                        <input type="text" id="user-name" name="nombre" value="<?php echo $nombre; ?>" required pattern="[A-Za-záéíóúÁÉÍÓÚñÑ]+" title="Ingrese solo un nombre, no se permiten números">
                    </div>

                    <div class="form-group">
                        <label for="user-lastname">Apellido</label>
                        <input type="text" id="user-lastname" name="apellido" value="<?php echo $apellido; ?>" required pattern="[A-Za-záéíóúÁÉÍÓÚñÑ]+" title="Ingrese solo un apellido, no se permiten números">
                    </div>

                    <div class="form-group">
                        <label for="user-email">Correo</label>
                        <input type="email" id="user-email" name="correo" value="<?php echo $correo; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="user-address">Dirección</label>
                        <input type="text" id="user-address" name="direccion" value="<?php echo $direccion; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="user-address">Cédula</label>
                        <input type="number" id="user-cedula" name="cedula" value="<?php echo $cedula; ?>" required>
                        <span class="error-message" style="color: black;"></span>
                    </div>

                    <div class="form-group">
                        <label for="user-phone">Teléfono</label>
                        <input type="tel" id="user-phone" name="telefono" value="<?php echo $telefono; ?>" required pattern="09[0-9]{8}" title="Ingrese un número de teléfono válido que empiece con 09 y tenga 10 dígitos en total">
                    </div>

                    <div class="form-group">
                        <label for="user-photo">Foto de Perfil</label>
                        <input type="file" id="user-photo" name="fotoU" accept="image/*">
                    </div>

                    <?php
                    // Mostrar el mensaje si existe
                    if (isset($_GET['message'])) {
                        echo '<p class="mensaje">' . $_GET['message'] . '</p>';
                    }
                    ?>

                    <button type="submit" class="add-to-cart-button" name="editar_perfil">Guardar Cambios</button>
                </form>
            </div>
        </main>
    </section>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script>
        let menuLateral = document.querySelector('.menuLateral');
        let sidebar = document.querySelector('.sidebar');
        let mainContent = document.querySelector('main');
        menuLateral.onclick = function() {
            menuLateral.classList.toggle('active');
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('main-shifted');
        }

        let menuItems = document.querySelectorAll('.Menulist li');

        function activateIcon() {
            menuItems.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        }

        // Función para redirigir a la URL especificada en el atributo href
        function redirectToLink(event) {
            event.preventDefault();
            const link = this.getAttribute('href');
            if (link) {
                window.location.href = link;
            }
        }

        menuItems.forEach(item => {
            item.addEventListener('mouseover', activateIcon);
            item.querySelector('a').addEventListener('click', redirectToLink);
        });


        menuLateral.onclick = function() {
            menuLateral.classList.toggle('active');
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('main-shifted');
        }

        function validarCedula(cedula) {
            if (cedula.length !== 10) {
                return false;
            }

            const coeficientes = [2, 1, 2, 1, 2, 1, 2, 1, 2];
            let suma = 0;

            for (let i = 0; i < 9; i++) {
                let digito = parseInt(cedula.charAt(i)) * coeficientes[i];
                suma += (digito > 9) ? digito - 9 : digito;
            }

            const ultimoDigitoCalculado = (10 - (suma % 10)) % 10;
            const ultimoDigitoCedula = parseInt(cedula.charAt(9));

            return ultimoDigitoCalculado === ultimoDigitoCedula;
        }

        // Función para validar el formulario antes de enviarlo
        function validarFormulario() {
            const cedulaInput = document.getElementById('user-cedula');
            const errorMessage = document.querySelector('.error-message');

            const cedula = cedulaInput.value.trim();

            if (!validarCedula(cedula)) {
                errorMessage.textContent = 'Ingrese un número de cédula válido (10 dígitos)';
                errorMessage.style.display = 'block';
                return false;
            } else {
                errorMessage.textContent = '';
                errorMessage.style.display = 'none';
                return true;
            }
        }

        // Evento submit del formulario
        const form = document.querySelector('form');
        form.addEventListener('submit', (event) => {
            if (!validarFormulario()) {
                event.preventDefault();
            }
        });
    </script>

    <style>
        .bottom {

            position: relative;
            bottom: -10%;
            width: 100%;
            transition: 0.5s;
        }

        .bottom .imgBox {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-top: auto 0;
            position: absolute;
            left: 5px;
        }

        .bottom .imgBox img {
            width: 100%;
            height: 100%;
            object-fit: cover;

        }

        .bottom .text {
            position: relative;
            height: 70px;
            top: 15px;
            align-items: center;
            font-size: 1em;
            color: #fff;
            padding-left: 80px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: 0.5s;
            white-space: nowrap;
        }

        .bottom .text1 {
            position: relative;
            height: 70px;
            top: 25px;
            align-items: center;
            font-size: 1em;
            color: #fff;
            padding-left: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: 0.5s;
            white-space: nowrap;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --clr: #fff;
        }

        body {

            background: var(--clr);
        }

        /*----------------*/
        /*  CONTENIDO      */
        /*----------------*/
        main {
            /*width: 100%;   */
            box-sizing: border-box;
            padding: 50px;
            margin-left: 100px;
            animation: slideIn 1s ease-out;
        }

        .main-shifted {
            margin-left: 300px;
            transition: margin-left 0.5s;
            padding: 50px;
            animation: slideIn 1s ease-out;
        }

        /*----------------*/
        /*  MENU LATERAL  */
        /*----------------*/

        .rounded-icons {
            background: #48216c;
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        .rounded-icons::before {
            content: '';
            position: absolute;
            top: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 5px 5px 0 5px #fff;
            background: transparent;
        }

        .rounded-icons::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-top-right-radius: 20px;
            box-shadow: 5px -5px 0 5px #fff;
            background: transparent;
        }

        .sidebar ul li.active.rounded-icons::before,
        .sidebar ul li.active.rounded-icons::after,
        .sidebar ul li.rounded-icons:hover.active::before,
        .sidebar ul li.rounded-icons:hover.active::after {

            background: #fff;
        }

        .sidebar ul li.active.rounded-icons::before {
            box-shadow: 5px 5px 0 5px #fff;
        }

        .sidebar ul li.active.rounded-icons::after {
            box-shadow: 5px -5px 0 5px #fff;
        }


        .sidebar {
            position: fixed;
            width: 80px;
            background: #48216c;
            ;
            transition: 0.5s;
            padding-left: 10px;
            overflow: hidden;
        }

        .sidebar.active {
            width: 300px;
        }

        .sidebar ul {
            position: relative;
            height: 100vh;
        }

        .sidebar ul li {
            position: relative;
            list-style: none;
        }

        .sidebar ul li.active {
            background: #fff;
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
        }

        .sidebar ul li.active::before {
            content: '';
            position: absolute;
            top: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-bottom-right-radius: 20px;
            box-shadow: 5px 5px 0 5px #fff;
            background: transparent;
        }

        .sidebar ul li.active::after {
            content: '';
            position: absolute;
            bottom: -20px;
            right: 0;
            width: 20px;
            height: 20px;
            border-top-right-radius: 20px;
            box-shadow: 5px -5px 0 5px #fff;
            background: transparent;
        }

        .sidebar ul li.logo {
            margin-bottom: 50px;
        }

        .sidebar ul li.logo .icon {
            font-size: 2em;
            color: var(--clr);
        }

        .sidebar ul li.logo .text {
            font-size: 1.2em;
            font-weight: 500;
            color: var(--clr);
        }


        .sidebar ul li a {
            position: relative;
            display: flex;
            white-space: nowrap;
            text-decoration: none;
        }


        .sidebar ul li a .icon {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-width: 60px;
            padding-left: 10px;
            height: 70px;
            font-size: 1.5em;
            color: #fff;
            transition: 0.5s;
        }

        .sidebar ul li a .text {
            position: relative;
            height: 70px;
            display: flex;
            align-items: center;
            font-size: 1em;
            color: #fff;
            padding-left: 15px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: 0.5s;
        }

        .sidebar ul li.active a .icon {
            color: #fff;
        }

        .sidebar ul li.active a .text {
            font-weight: 700;
            color: #000000;
        }

        .sidebar ul li.active a .icon::before {
            content: '';
            position: absolute;
            inset: 5px;
            width: 60px;
            background: #48216c;
            border-radius: 50%;
            transition: 0.5s;
        }

        .sidebar ul li:hover.active a .icon::before {
            background: #48216c;
        }


        .sidebar ul li:hover a .icon,
        .sidebar ul li:hover a .text {

            color: #e26767;
            /* color: #dcc2fc;*/
        }

        .bottom {
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .imgBox {
            position: relative;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
        }


        .imgBox img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menuLateral {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background: #894e99;
            z-index: 1000;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .menuLateral::before {
            content: '';
            position: absolute;
            width: 30px;
            height: 3px;
            background: #fff;
            transform: translateY(-9px);
            transition: 0.5s;
            box-shadow: 0 9px 0 #fff;
        }

        .menuLateral::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 3px;
            background: #fff;
            transform: translateY(9px);
            transition: 0.5s;
        }

        .menuLateral.active::before {
            transform: translateY(0px) rotate(45deg);
            box-shadow: 0 0 0 #48216c;
        }

        .menuLateral.active::after {
            transform: translateY(0px) rotate(-45deg);
        }

        /*----------------*/
        /*  PRODUCTOS     */
        /*----------------*/

        .catalog-container {
            margin: 50px auto;
            max-width: 800px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .catalog-title {
            width: 100%;
            font-size: 1.5em;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        /*/////////////////////////////*/
        /* Estilos para el formulario de ingreso de 
    detalles del nuevo producto */
        /*/////////////////////////////*/

        .product-container {
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 50px;
            margin-bottom: 20px;
            width: 600px;
            margin: 0 auto;
            height: 700px;

        }



        .product-container form {
            flex-direction: column;
            align-items: center;
        }

        .product-container form h3 {
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;

        }

        .product-container form .form-group {
            margin-bottom: 25px;
        }

        .product-container form label {
            font-size: 1em;
            font-weight: bold;
        }

        .product-container form input[type="text"],
        .product-container form input[type="number"],
        .product-container form input[type="email"],
        .product-container form input[type="tel"],
        .product-container form select,
        .product-container form textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            outline: none;
        }

        .product-container form textarea {
            resize: vertical;
        }

        .product-container form select {
            appearance: none;
            background: transparent;
            padding-right: 25px;
            background-image: linear-gradient(45deg, transparent 50%, #ccc 50%),
                linear-gradient(135deg, #ccc 50%, transparent 50%);
            background-position: calc(100% - 10px) center, calc(100% - 15px) center;
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
        }

        .product-container form button {
            background-color: #894e99;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .product-container form button:hover {
            background-color: #6c3075;
        }

        /*ANIMACION DE CARGA*/
        @keyframes slideIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</body>

</html>