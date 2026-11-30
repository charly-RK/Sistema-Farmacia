<?php
require_once __DIR__ . '/../Config/Sesion.php';
$idUsuario = $idU;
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
                <a href="../Controlador/Controlador.php?campo=5">
                    <div class="icon">
                        <ion-icon name="logo-flickr"></ion-icon>
                    </div>
                    <div class="text">JCVidaSaludable</div>
                </a>
            </li>

            <div class="Menulist">
                <li class="active" data-menu="inicio" data-link="../Controlador/Controlador.php?campo=5">
                    <a href="../Controlador/Controlador.php?campo=5">
                        <div class="icon">
                            <ion-icon name="home-outline"></ion-icon>
                        </div>
                        <div class="text">INICIO</div>
                    </a>
                </li>
                <li class="active" data-menu="inicio" data-link="../Controlador/Controlador.php?campo=1" data-menu="perfil">
                    <a href="../Controlador/Controlador.php?campo=1">
                        <div class="icon">
                            <ion-icon name="person-circle-outline"></ion-icon>
                        </div>
                        <div class="text">PERFIL</div>
                    </a>
                </li>



                <!-- Condicionar la visibilidad del botón "AÑADIR PRODUCTO" según el rango -->
                <?php if ($rango === "administrador" || $rango === "Administrador") { ?>

                    <li class="active" data-menu="inicio" data-link="../Controlador/Controlador.php?campo=2" data-menu="buscar">
                        <a href="../Controlador/Controlador.php?campo=2" class="option">
                            <div class="icon">
                                <ion-icon name="search-outline"></ion-icon>
                            </div>
                            <div class="text">BUSCAR</div>
                        </a>
                    </li>

                    <li class="active" data-menu="inicio" data-link="../Controlador/Controlador.php?campo=3" data-menu="agregar">
                        <a href="../Controlador/Controlador.php?campo=3">
                            <div class="icon">
                                <ion-icon name="add-circle-outline"></ion-icon>
                            </div>
                            <div class="text">AÑADIR PRODUCTO</div>
                        </a>
                    </li>

                <?php } ?>

                <li class="active" data-menu="inicio" data-link="../Controlador/Controlador.php?campo=4" data-menu="catalogo">
                    <a href="../Controlador/Controlador.php?campo=4">
                        <div class="icon">
                            <ion-icon name="apps-outline"></ion-icon>
                        </div>
                        <div class="text">CATÁLOGO</div>
                    </a>
                </li>
                <li class="active" data-menu="compra" data-link="../Controlador/Controlador.php?campo=6" data-menu="compra">
                    <a href="../Controlador/Controlador.php?campo=6">
                        <div class="icon">
                            <ion-icon name="cash-outline"></ion-icon>
                        </div>
                        <div class="text">PROCESO DE COMPRA</div>
                    </a>
                </li>
                <li class="active" data-menu="HistorialP" data-link="../Controlador/Controlador.php?campo=7">
                    <a href="../Controlador/Controlador.php?campo=7">
                        <div class="icon">
                            <ion-icon name="reader-outline"></ion-icon>
                        </div>
                        <div class="text">HISTORIAL DE PEDIDOS</div>
                    </a>
                </li>
                <?php if ($rango === "administrador" || $rango === "Administrador") { ?>
                    <li class="active" data-menu="Reportes" data-link="../Controlador/Controlador.php?campo=8">
                        <a href="../Controlador/Controlador.php?campo=8">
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

                                include("../Modelo/perfil.php");

                                if (!empty($fotoU)) { ?>
                                    <!-- Muestra la imagen del perfil si está disponible -->
                                    <img src="<?php echo $fotoU; ?>" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
                                <?php } else { ?>
                                    <!-- Si no hay imagen, muestra una imagen por defecto -->
                                    <img src="../img/logo.png" alt="Foto de <?php echo $nombre . ' ' . $apellido; ?>">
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
            <div class="p1">
                <h2 class="tit">Historial de Compra</h2>

                <div class="profile-container">
                    <h2>Usuario</h2>
                    <p><strong>Nombre:</strong> <?php echo $nombre . ' ' . $apellido; ?></p>

                </div>

                <div class="cart-items-container">
                    <h2>Compras</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Número de Compra</th>
                                <th>Número de Cliente</th>
                                <th>Productos Adquiridos</th>
                                <th>Cantidad Adquirida</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmtDetalle = mysqli_prepare($conn, "SELECT id_detalle, id_usuario, id_producto, cantidad, productos FROM detallecompra WHERE id_usuario = ? ORDER BY id_detalle DESC");
                            mysqli_stmt_bind_param($stmtDetalle, "i", $idUsuario);
                            mysqli_stmt_execute($stmtDetalle);
                            $resultado1 = mysqli_stmt_get_result($stmtDetalle);

                            if ($resultado1 && mysqli_num_rows($resultado1) > 0) {
                                while ($producto = mysqli_fetch_assoc($resultado1)) {
                                    $itemsDesc = '';
                                    $itemsArray = json_decode($producto['productos'] ?? '[]', true);
                                    if (is_array($itemsArray) && !empty($itemsArray)) {
                                        $names = [];
                                        foreach ($itemsArray as $it) {
                                            $names[] = htmlspecialchars($it['producto'] ?? '') . ' (x' . (int)($it['cantidad'] ?? 1) . ')';
                                        }
                                        $itemsDesc = implode(', ', $names);
                                    } else {
                                        $itemsDesc = 'Producto ID: ' . htmlspecialchars($producto['id_producto']);
                                    }
                                    echo '<tr>';
                                    echo '<td>#' . htmlspecialchars($producto['id_detalle']) . '</td>';
                                    echo '<td>' . htmlspecialchars($producto['id_usuario']) . '</td>';
                                    echo '<td>' . $itemsDesc . '</td>';
                                    echo '<td>' . htmlspecialchars($producto['cantidad']) . '</td>';
                                    echo '</tr>';
                                }
                            } else {
                                echo '<tr><td colspan="4" style="text-align:center;">No tiene compras registradas aún.</td></tr>';
                            }
                            mysqli_stmt_close($stmtDetalle);
                            ?>
                        </tbody>
                    </table>
                </div>
                <!-- Contenedor para el mensaje -->
                <div id="mensaje-container">
                    <div class="mensaje">

                        <span class="close" onclick="cerrarMensaje()">&times;</span>
                        <p id="mensaje-text">Completa todos los datos de perfil para continuar con la compra.</p>
                    </div>
                </div>
                <!-- Contenedor para el mensaje del carrito vacio-->
                <div id="mensaje-carrito-vacio" style="display: none;">
                    <div class="mensaje">
                        <span class="close" onclick="cerrarMensajeCarritoVacio()">&times;</span>
                        <p id="mensaje-text">No se ha añadido ningún producto al carrito. Por favor, agrega al menos un producto antes de proceder con la compra.</p>
                    </div>
                </div>
            </div>
        </main>
    </section>




    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script>
        function validarFormulario() {
            // Validar el formato del correo electrónico
            const emailInput = document.getElementById('email');
            const emailValue = emailInput.value;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailValue)) {
                alert('Ingresa un correo electrónico válido.');
                return false;
            }

            return true;
        }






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
        .custom-confirm {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            display: none;
        }

        .custom-confirm-content {
            text-align: center;
        }


        .custom-confirm1 {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            display: none;
        }

        .custom-confirm1-content {
            text-align: center;
        }




        .btn-continuar-pago {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            background-color: #4CAF50;
            color: #fff;
            cursor: pointer;
            border-radius: 4px;
        }


        .btn-continuar-pago:hover {
            background-color: #45a049;
        }


        .btn-continuar-pago:active {
            background-color: #3e8e41;
        }


        #mensaje-carrito-vacio {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
        }

        #mensaje-carrito-vacio .mensaje {
            background-color: #f9f9f9;
            border: 2px solid #7E57C2;
            border-radius: 10px;
            padding: 16px;
            width: 70%;
            max-width: 260px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        #mensaje-carrito-vacio #mensaje-text {
            font-size: 18px;
            margin-bottom: 10px;
            width: 200px;
            text-align: center;
        }

        #mensaje-carrito-vacio .close {
            color: #FFFFFF;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #7E57C2;
            line-height: 30px;
            text-align: center;
            position: absolute;
            top: -15px;
            right: -15px;
        }






        /* Estilos generales del modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            z-index: 9999;
            color: #ccc;
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #ccc;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 90%;
        }

        .close {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 20px;
            color: #666;
            cursor: pointer;
        }

        /* Estilos específicos para el formulario de PayPal */
        #modal-paypal {
            display: none;

        }

        #modal-paypal .modal-content {
            max-width: 300px;
            background-color: #5825cc;
        }

        #modal-paypal h2 {
            color: #fff;
            font-size: 18px;
            margin-bottom: 20px;

            text-align: center;
        }

        #modal-paypal form label {
            display: block;
            margin-bottom: 8px;
            color: #fff;
        }

        #modal-paypal form input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        #modal-paypal form button {
            background-color: #4CAF50;
            color: #fff;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 16px;
        }

        #modal-pago-tarjeta .modal-content {
            max-width: 400px;
            background-color: #5825cc;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
            color: #fff;
        }

        #modal-pago-tarjeta h2 {
            color: #fff;
            font-size: 24px;
            margin-bottom: 20px;
        }

        #modal-pago-tarjeta form label {
            display: block;
            margin-bottom: 8px;
            color: #fff;
            font-size: 16px;
        }

        #modal-pago-tarjeta form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }

        #modal-pago-tarjeta form input::placeholder {
            color: #999;
        }

        #modal-pago-tarjeta form button {
            background-color: #fad218;
            color: #000000;
            border: none;
            padding: 14px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }

        #modal-pago-tarjeta form button:hover {
            background-color: #0056b3;
        }

        #modal-pago-tarjeta .form-group {
            display: flex;
            flex-direction: column;
        }

        #modal-pago-tarjeta .form-row {
            display: flex;
            gap: 16px;
        }

        #modal-pago-tarjeta .form-row .form-group {
            flex: 1;
        }

        #modal-pago-tarjeta .form-row .form-group:last-child {
            flex: 2;
        }







        .payment-option.selected .circle {
            border: 2px solid #007bff;
        }


        .selected-circle {
            background-color: #42b72a;
        }

        /*///////////////////////// */
        /* Estilos para el menú de pago */
        .payment-menu {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            animation: fade-in 0.5s ease-in;
        }

        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .payment-menu h2 {
            font-size: 20px;
            margin-bottom: 10px;
        }

        .payment-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .circle {
            width: 20px;
            height: 20px;
            border: 2px solid #ccc;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
        }

        .circle-selected {
            border: 2px solid #7E57C2;
            background-color: #7E57C2;
        }

        .payment-option.selected .circle {
            border: 2px solid #007bff;
        }


        .payment-option.selected .circle:before {
            content: '';
            display: block;
            width: 12px;
            height: 12px;
            background-color: #42b72a;
            border-radius: 50%;
        }

        /*//////////////////////// */



        #mensaje-container {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
        }

        .mensaje {
            background-color: #f9f9f9;
            border: 2px solid #7E57C2;
            border-radius: 10px;
            padding: 16px;
            width: 70%;
            max-width: 260px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }


        #mensaje-text {
            font-size: 18px;
            margin-bottom: 10px;
            width: 200px;
            text-align: center;
        }


        .close {
            color: #FFFFFF;
            float: right;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #7E57C2;
            line-height: 30px;
            text-align: center;
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .close:hover {
            background-color: #6A1B9A;
        }


        .profile-container {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .profile-container h2 {
            margin-bottom: 20px;
        }

        .profile-container p {
            margin: 5px 0;
        }

        .cart-items-container {
            margin-top: 30px;
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
        }

        .cart-items-container h2 {
            margin-bottom: 20px;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
        }

        th,
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        th {
            text-align: center;
        }

        .btn-continuar-compra {

            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
            background-color: #894e99;
            font-size: 16px;
        }

        .btn-continuar-compra:hover {
            background-color: #915e9f;
            font-size: 16px;
        }


        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-shifted {
                margin-left: 0;
            }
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

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f5f5;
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