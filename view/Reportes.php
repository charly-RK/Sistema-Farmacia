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
?>


<?php

}
// Incluir la función para obtener el rango del usuario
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
                <li class="active" data-menu="inicio" data-link="./Controller/Controlador.php?campo=5">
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



                <!-- Condicionar la visibilidad del botón "AÑADIR PRODUCTO" según el rango -->
                <?php if ($rango === "administrador" || $rango === "Administrador") { ?>

                    <li class="active" data-menu="inicio" data-link="../Controller/Controlador.php?campo=2" data-menu="buscar">
                        <a href="../Controller/Controlador.php?campo=2" class="option">
                            <div class="icon">
                                <ion-icon name="search-outline"></ion-icon>
                            </div>
                            <div class="text">BUSCAR</div>
                        </a>
                    </li>

                    <li class="active" data-menu="inicio" data-link="../Controller/Controlador.php?campo=3" data-menu="agregar">
                        <a href="../Controller/Controlador.php?campo=3">
                            <div class="icon">
                                <ion-icon name="add-circle-outline"></ion-icon>
                            </div>
                            <div class="text">AÑADIR PRODUCTO</div>
                        </a>
                    </li>

                <?php } ?>

                <li class="active" data-menu="inicio" data-link="../Controller/Controlador.php?campo=4" data-menu="catalogo">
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
                <?php if ($rango === "administrador" || $rango === "Administrador") { ?>
                    <li class="active" data-menu="Reportes" data-link="../Controller/Controlador.php?campo=8">
                        <a href="../Controller/Controlador.php?campo=8">
                            <div class="icon">
                                <ion-icon name="folder-outline"></ion-icon>
                            </div>
                            <div class="text">REPORTES</div>
                        </a>
                    </li>
                <?php } ?>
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
                                    <img src="../img/perfil.jpeg" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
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
            <h2 class="medicinas">Reportes de datos</h2>
            <hr>
            <div class="catalog">
                <!--Reporte 1-->
                <div class="product-container">
                    <div class="container">
                        <div class="product-details">
                            <div class="product-name">Reporte de productos con un stock alto</div>
                            <br>
                            <hr>
                            <div class="product-price">
                                Generar un informe que muestre todos los productos
                                las cuales tengan un nivel de stock alto.
                            </div>
                            <div class="quantity-selector">
                            </div>
                            <!-- <button class="add-to-cart-button">Imprimir reporte</button>  -->
                            <a href="../Model/ReporteVentas.php" class="add-to-cart-button">Imprimir reporte</a>

                        </div>
                    </div>
                </div>

                <!--Reporte 2-->
                <div class="product-container">
                    <div class="container">
                        <div class="product-details">
                            <div class="product-name">Reporte de productos con bajo stock</div>
                            <br>
                            <hr>
                            <div class="product-price">
                                Crear un reporte que liste todos los productos que
                                tienen un nivel
                                de stock por debajo de un umbral predeterminado.
                            </div>
                            <div class="quantity-selector">
                            </div>

                            <a href="../Model/ReporteProductosStock.php" class="add-to-cart-button">Imprimir reporte</a>

                        </div>
                    </div>
                </div>

                <!--Reporte 3-->
                <div class="product-container">
                    <div class="container">
                        <div class="product-details">
                            <div class="product-name">Reporte de compras por los usuarios.</div>
                            <br>
                            <hr>
                            <div class="product-price">
                                Generar un informe que muestre las compras
                                realizadas por cada usuario
                                ordenados por la fecha de compra.
                            </div>
                            <div class="quantity-selector">
                            </div>

                            <a href="../Model/ReporteComprasUs.php" class="add-to-cart-button">Imprimir reporte</a>

                        </div>
                    </div>
                </div>

                <!--Reporte 4-->
                <div class="product-container">
                    <div class="container">
                        <div class="product-details">
                            <div class="product-name">Reporte de ventas realizadas.</div>
                            <br>
                            <hr>
                            <div class="product-price">
                                Crear un informe que enumere los productos
                                vendidos por la empresa
                                , junto con la cantidad de unidades vendidas.
                            </div>
                            <div class="quantity-selector">
                            </div>
                            <a href="../Model/ReportePMasVendidos.php" class="add-to-cart-button">Imprimir reporte</a>

                        </div>
                    </div>
                </div>

                <!--Reporte 5-->
                <div class="product-container">
                    <div class="container">
                        <div class="product-details">
                            <div class="product-name">Reporte de todos los usuarios </div>
                            <br>
                            <hr>
                            <div class="product-price">
                                Generar un informe que muestre todos los usuarios
                                comunes que han interactuado con el sistema.
                            </div>
                            <div class="quantity-selector">
                            </div>
                            <a href="../Model/ReporteRentabilidad.php" class="add-to-cart-button">Imprimir reporte</a>

                        </div>
                    </div>
                </div>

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
            /*width: 100%;  */
            box-sizing: border-box;
            padding: 50px;
            margin-left: 100px;
        }

        .main-shifted {
            margin-left: 300px;
            transition: margin-left 0.5s;
            padding: 50px;
        }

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



        .profile-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f7f7f7;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .profile-image {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
        }

        .profile-image img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .profile-details {
            line-height: 1.6;
        }

        .profile-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .profile-username {
            font-size: 18px;
            margin-bottom: 5px;
            color: #777;
        }

        .profile-email,
        .profile-address,
        .profile-phone {
            font-size: 16px;
            margin-bottom: 5px;
        }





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

        .rounded-icons::before,
        .rounded-icons::after {

            background: transparent;
            box-shadow: none;
        }

        .sidebar ul li.active.rounded-icons::before,
        .sidebar ul li.active.rounded-icons::after,
        .sidebar ul li.rounded-icons:hover.active::before,
        .sidebar ul li.rounded-icons:hover.active::after {

            background: #fff;
            box-shadow: 5px 5px 0 5px #fff;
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

        .sidebar ul.has-active li.active {
            background: #fff;
            border-top-left-radius: 50px;
            border-bottom-left-radius: 50px;
        }



        .sidebar ul.has-active li.active::before {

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

        .sidebar ul.has-active li.active::after {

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





        h2.medicinas {
            color: #337ab7;
            font-size: 24px;
            margin-bottom: 10px;
        }


        hr {
            margin: 10px 0;
            border: none;
            border-top: 1px solid #ddd;
        }


        .product-container {
            margin-bottom: 30px;


        }


        .product-details {
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }


        .product-name {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }


        .product-price {
            font-size: 19px;
            color: #555;
            margin-bottom: 20px;
        }


        .add-to-cart-button {
            display: inline-block;
            padding: 6px 12px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            background-color: #337ab7;
            color: #fff;
            border: 1px solid #337ab7;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out, color 0.3s ease-in-out;
        }

        .add-to-cart-button:hover {
            background-color: #23527c;
            border-color: #23527c;
            color: #fff;
        }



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