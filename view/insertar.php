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
                <a href="./Controlador.php?campo=5">
                    <div class="icon">
                        <ion-icon name="logo-flickr"></ion-icon>
                    </div>
                    <div class="text">JCVidaSaludable</div>
                </a>
            </li>

            <div class="Menulist">
                <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=5">
                    <a href="./Controlador.php?campo=5">
                        <div class="icon">
                            <ion-icon name="home-outline"></ion-icon>
                        </div>
                        <div class="text">INICIO</div>
                    </a>
                </li>
                <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=1" data-menu="perfil">
                    <a href="./Controlador.php?campo=1">
                        <div class="icon">
                            <ion-icon name="person-circle-outline"></ion-icon>
                        </div>
                        <div class="text">PERFIL</div>
                    </a>
                </li>



                <!--ACTIVAR BOTON ADMION || USER -->
                <?php if ($rango === "administrador" || $rango === "Administrador") { ?>

                    <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=2" data-menu="buscar">
                        <a href="./Controlador.php?campo=2" class="option">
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

    <section>
        <main>
            <h2 class="catalog-title">Ingreso de Productos</h2>

            <!-- Agregar formulario para nuevo producto -->
            <div class="product-container">
                <form action="../Model/ingreso.php" method="post" class="Formulario" enctype="multipart/form-data">
                    <h3>Nuevo Producto</h3>
                    <div class="form-group">
                        <label for="product-name">Nombre del producto</label>
                        <input type="text" id="product-name" name="nombre" pattern="[A-Za-z ]+" title="Solo se permiten letras." required>
                    </div>

                    <div class="form-group">
                        <label for="product-photo">Imagen del Producto</label>
                        <input type="file" id="product-photo" name="imagen" accept="image/*" required>
                    </div>

                    <div class="form-group">
                        <label for="product-description">Descripción</label>
                        <textarea id="product-description" name="descripcion" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="product-price">Precio</label>
                        <input type="number" id="product-price" name="precio" min="1" max="100" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="product-stock">Stock Disponible</label>
                        <input type="number" id="product-stock" name="stock_disponible" min="1" max="100" required>
                    </div>

                    <div class="form-group">
                        <label for="product-category">Categoría</label>
                        <select id="product-category" name="categoria" required>
                            <option value="" disabled selected>Selecciona una categoría</option>
                            <option value="Vitamina">Vitamina</option>
                            <option value="Suplemento">Suplemento</option>
                            <option value="Analgésicos">Analgésicos</option>
                            <option value="Antibióticos">Antibióticos</option>
                            <option value="Medicamentos">Medicamentos</option>
                        </select>
                    </div>

                    <?php
                    // Mostrar el mensaje si existe
                    if (isset($_GET['message'])) {
                        echo '<p class="mensaje">' . $_GET['message'] . '</p>';
                    }
                    ?>

                    <button type="submit" class="add-to-cart-button">Agregar al catálogo</button>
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
            padding-bottom: 20px;
            text-align: center;
            margin: 0 auto;
        }

        .sidebar.active+section .catalog-title {
            margin: 0 auto;
        }

        /*/////////////////////////////*/
        /* Estilos para el formulario de ingreso de 
    detalles del nuevo producto */
        /*/////////////////////////////*/


        .product-container {
            align-items: center;
            border: 1px solid #ccc;
            border-radius: 20px;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #f9f9f9;
            width: 600px;
            margin: 0 auto;
            height: 700px;
        }


        .sidebar.active+section .product-container {
            margin: 0 450px;
        }

        .product-container h3 {
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 25px;
            text-align: center;
        }

        .product-container .form-group {
            margin-bottom: 23px;
        }

        .product-container label {
            margin-bottom: 30px;
            font-size: 1em;
            font-weight: bold;
        }

        .product-container input[type="text"],
        .product-container input[type="number"],
        .product-container select,
        .product-container textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
            outline: none;
        }

        .product-container textarea {
            resize: vertical;
        }

        .product-container select {
            appearance: none;
            background: transparent;
            padding-right: 25px;
            background-image: linear-gradient(45deg, transparent 50%, #ccc 50%),
                linear-gradient(135deg, #ccc 50%, transparent 50%);
            background-position: calc(100% - 10px) center, calc(100% - 15px) center;
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
        }

        .product-container button {
            background-color: #894e99;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 20px;
            font-size: 1.1em;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .product-container button:hover {
            background-color: #6c3075;
        }
    </style>

</body>

</html>