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

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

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

            <h1>Farmacia JC VidaSaludable</h1>
            <div class="swiper-container">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="../imgCarr/carr1.png" alt="Imagen 1">
                    </div>
                    <div class="swiper-slide">
                        <img src="../imgCarr/carr2.jpg" alt="Imagen 2">
                    </div>
                    <div class="swiper-slide">
                        <img src="../imgCarr/carr3.jpeg" alt="Imagen 3">
                    </div>
                </div>
                <!-- Flechas de navegación -->
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>

            <h1 class="titulo" id="d">Descripción</h1>
            <div class="descripcion-container">
                <div class="descripcion-wrapper">
                    <img src="../imgCarr/log1.jpg" alt="Imagen 3" class="imagen-descripcion">
                    <div class="descripcion">
                        <p>Bienvenido a JC Vida Saludable. Somos una farmacia comprometida con tu bienestar y salud. Nuestro objetivo es brindarte productos y servicios de la más alta calidad para que puedas llevar una vida saludable y feliz. Contamos con un equipo de profesionales altamente capacitados que te asesorarán y ayudarán a encontrar lo que necesitas. Ven a visitarnos y descubre todo lo que tenemos para ofrecerte.</p>
                    </div>
                </div>
            </div>


            <h1 class="titulo" style="text-align: center;" id="desa">Desarrolladores</h1>
            <div class="desarrolladores-container">
                <div class="user">
                    <img src="../imgCarr/j1.jpg" alt="Usuario 1">
                    <h2>Carlos Quishpe</h2>
                    <p>Ocupación: Desarrollador</p>
                    <p>Carrera: Software</p>
                    <p>Edad: 20 años</p>
                    <p>Código: 7208</p>
                </div>

            </div>



            <footer class="footer">
                <div class="contenido contenido-footer">
                    <div class="menu-footer">
                        <div class="contact-info" id="contac">
                            <p class="titulo-footer">Información de Contacto</p>
                            <ul>
                                <li>
                                    Dirección:
                                </li>
                                <li>Teléfono: 0967077338</li>


                            </ul>

                            <div class="social-icons">
                                <a href="#"><ion-icon name="logo-facebook"></ion-icon></a>
                                <a href="#"><ion-icon name="logo-twitter"></ion-icon></a>
                                <a href="#"><ion-icon name="logo-instagram"></ion-icon></a>
                            </div>

                        </div>

                        <div class="informacion">
                            <p class="titulo-footer1">Información</p>
                            <ul>
                                <li><a href="#d">Descripción</a>
                                <li><a href="#desa">Desarrolladores</a>

                                <li><a href="#ac">Acerca de Nosotros </a>
                                    <p class="infoS" id="ac">Somos una farmacia comprometida con la salud y bienestar de nuestros clientes. Nuestra misión es ofrecer productos de calidad a precios accesibles.</p>
                                </li>
                            </ul>

                            <ul>
                                <li><a href="#"></a></li>

                            </ul>




                        </div>

                    </div>

                    <div class="copyright">
                        <div class="fade">
                            Desarrollado por R-K
                        </div>
                    </div>
                </div>
            </footer>

        </main>

        <div class="chatbot-container">

            <div class="chatbot-icon-container">

                <img class="robot-icon" src="../imgCarr/CHATBOT.jpg" alt="Robot Icon">
            </div>
            <div class="chatbot-widget">
                <div class="chatbot-header">
                    Chatbot
                    <button class="close-button">X</button>
                </div>
                <div class="chatbot-messages">
                    <!-- Aquí se mostrarán los mensajes del chatbot y del usuario -->
                    <div class="message chatbot-message">Hola, ¿en qué puedo ayudarte hoy?</div>
                </div>
                <div class="chatbot-input">
                    <input type="text" placeholder="Escribe tu mensaje...">
                    <button class="send-button">Enviar</button>
                </div>
            </div>
        </div>
        </div>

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

        let swiper;
        let autoPlayTimer;

        function startAutoPlay() {
            autoPlayTimer = setInterval(function() {
                swiper.slideNext();
            }, 7000); // Tiempo entre cada cambio de imagen (en milisegundos)
        }

        function stopAutoPlay() {
            clearInterval(autoPlayTimer);
        }

        document.addEventListener('DOMContentLoaded', function() {
            swiper = new Swiper('.swiper-container', {
                loop: true,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                },
                grabCursor: true,
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                }
            });

            swiper.on('slideChange', function() {
                startAutoPlay(); // Reiniciar el temporizador cuando cambie de diapositiva automáticamente
            });

            swiper.on('touchStart', function() {
                stopAutoPlay(); // Detener el temporizador cuando el usuario interactúa manualmente
            });

            swiper.on('touchEnd', function() {
                startAutoPlay(); // Reiniciar el temporizador cuando el usuario deja de interactuar manualmente
            });

            startAutoPlay(); // Iniciar el temporizador al cargar la página
        });

        ////////////////
        // CHATBOT  ////
        ////////////////
        const chatbotIcon = document.querySelector('.robot-icon');
        const chatbotWidget = document.querySelector('.chatbot-widget');
        const closeButton = document.querySelector('.close-button');
        const chatbotMessages = document.querySelector('.chatbot-messages');
        const chatbotInput = document.querySelector('.chatbot-input input');
        const sendButton = document.querySelector('.send-button');

        // Función para mostrar el chatbot al hacer clic en el ícono
        chatbotIcon.addEventListener('click', () => {
            chatbotIcon.style.display = 'none';
            chatbotWidget.classList.add('active');
        });

        // Función para ocultar el chatbot al hacer clic en el botón de cerrar
        closeButton.addEventListener('click', () => {
            chatbotIcon.style.display = 'block';
            chatbotWidget.classList.remove('active');
        });

        // Función para enviar el mensaje del usuario y obtener una respuesta del chatbot
        function sendMessage() {
            const userInput = chatbotInput.value;
            appendMessage(userInput, 'user-message');

            // Aquí agregamos la lógica para ofrecer el PDF si el mensaje del usuario contiene "manual"
            if (userInput.toLowerCase().includes('manual')) {
                // Crea el enlace para descargar el PDF
                const pdfLink = document.createElement('a');
                pdfLink.href = '../pdf/manual.htm'; // Reemplaza 'ruta/al/manual.pdf' con la ruta real al archivo PDF
                //pdfLink.download = 'manual.pdf';
                pdfLink.textContent = 'Ir al manual';

                // Agrega el enlace como respuesta del chatbot
                appendMessage(pdfLink.outerHTML, 'chatbot-message');
            } else {
                // Respuesta predeterminada si no se encuentra una coincidencia
                const chatbotResponse = 'Lo siento, no entiendo tu solicitud.';
                appendMessage(chatbotResponse, 'chatbot-message');
            }

            // Simula un retardo de respuesta del chatbot (puedes eliminar esto en la implementación real)
            setTimeout(() => {
                chatbotInput.value = '';
            }, 1000); // Retardo de 1 segundo para simular la respuesta del chatbot
        }

        // Función para agregar un mensaje al contenedor de mensajes
        function appendMessage(message, type) {
            const messageContainer = document.createElement('div');
            messageContainer.classList.add('message', type);
            messageContainer.innerHTML = message;
            chatbotMessages.appendChild(messageContainer);
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }

        // Escucha el evento clic en el botón de enviar
        sendButton.addEventListener('click', sendMessage);

        // Escucha el evento 'Enter' en el input para enviar el mensaje al presionar la tecla Enter
        chatbotInput.addEventListener('keypress', (event) => {
            if (event.key === 'Enter') {
                sendMessage();
            }
        });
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
            /*width: 100%;   */
            box-sizing: border-box;
            padding: 50px;
            margin-left: 100px;
            animation: slideIn 1s ease-out;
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
            display: block;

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

        /* ////////////////////////// */
        /* ////////////////////////// */
        /* Estilos para el carrusel de fotos */
        .carousel {
            display: flex;
            overflow: hidden;
            height: 300px;
        }

        .carousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }


        p {
            font-size: 18px;
            margin-bottom: 20px;
        }


        .user-container {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;

        }

        .user {
            text-align: center;
            width: 16%;

            background-color: #ccc;
            padding: 20px;
            border-radius: 20px;
        }


        .user img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 10px;
        }

        .user h2 {
            font-size: 20px;
            margin-bottom: 5px;
        }

        .user p {
            font-size: 16px;
            margin-bottom: 5px;
        }


        h1 {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .swiper-container {
            width: 100%;
            height: 700px;
            margin: 0 auto;
            position: relative;
            overflow: hidden;
        }

        .swiper-slide {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .swiper-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 30px;
        }



        .swiper-button-prev,
        .swiper-button-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            color: #fff;
            font-size: 20px;
            line-height: 40px;
            text-align: center;
            cursor: pointer;
            z-index: 10;
            border-radius: 20px;
            background-color: rgba(0, 0, 0, 0.1);
            opacity: 0.7;
        }

        .swiper-button-prev {

            left: 60px;
        }

        .swiper-button-next {
            right: 50px;
        }


        .titulo {
            margin: 25px auto;
            margin-bottom: 25px;
            text-align: center;
        }

        .descripcion {
            flex: 1;
            text-align: justify;
            margin-right: 20px;
        }

        .descripcion img {
            display: block;
            max-width: 100%;
            margin: 0 auto;
        }

        .desarrolladores-container {
            margin-bottom: 10%;
            display: flex;
            justify-content: space-between;
        }



        .descripcion-container {
            background-color: #f7f7f7;
            padding: 0px;
            text-align: center;
            max-width: 900px;
            border-radius: 20px;
            margin: 0 auto;
            height: 400px;
            margin-bottom: 0%;
            display: flex;
            align-items: center;

        }

        .descripcion p {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .descripcion-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 800px;
            margin: 0 auto;

        }

        .descripcion {

            flex: 1;
            text-align: justify;
        }

        .imagen-descripcion {
            max-width: 30%;
            margin-right: 20px;
        }


        /* ********************************** */
        /*               FOOTER               */
        /* ********************************** */

        .footer {
            background-color: #f7f7f7;
            border-radius: 20px;
        }

        .contenido-footer {
            display: flex;
            flex-direction: column;
            gap: 0rem;
            padding: 3rem;

        }

        .menu-footer {
            display: grid;
            grid-template-columns: repeat(1, 1fr) 55rem;
            gap: 0rem;
            justify-items: center;
        }



        .infoS {
            width: 400px;
            font-size: 15px;
            margin-top: 12px;
        }

        .titulo-footer {
            margin-left: auto;
            font-weight: 600;
            font-size: 15px;
            text-transform: uppercase;
            align-items: center;
            color: #000000;
        }

        .titulo-footer1 {
            margin-left: 35%;
            font-weight: 600;
            font-size: 15px;
            text-transform: uppercase;
            align-items: center;
            color: #000000;
        }

        .social-icons {
            font-size: 24px;
            margin-left: 70px;
            text-decoration: none;
        }

        .social-icons a {
            color: #000000;
        }

        .contact-info,
        .informacion {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }


        .contact-info ul,
        .informacion ul {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .contact-info ul,
        .informacion ul {
            list-style: none;
            color: #000000;
            font-size: 16px;
            font-weight: 300;
            align-items: center;
        }

        .informacion ul li a,
        .my-account ul li a {
            text-decoration: none;
            color: #000000;
            font-weight: 300;
        }



        .copyright {
            display: flex;
            justify-content: space-between;
            padding-top: 2rem;
            border-top: 1px solid #d2b495;
        }

        .copyright p {
            font-weight: 400;
            font-size: 5.6rem;
        }

        .fade {
            margin-left: 40%;
        }


        /*///////////// */
        /*    CHATBOT   */
        /*///////////// */


        .robot-icon {
            width: 80px;
            height: 80px;
            color: #fff;
            border-radius: 50%;
            cursor: pointer;
            animation: robotBounce 1s infinite alternate;
        }

        @keyframes robotBounce {
            0% {
                transform: translateY(0);
            }

            100% {
                transform: translateY(-10px);
            }
        }

        .chatbot-icon-container {
            position: absolute;
            top: 0;
            right: 0;
        }

        .chatbot-widget {
            position: absolute;
            top: calc(100% + -300px);
            left: 0;
            display: none;
            animation: slideUp 0.5s ease;
            background-color: #f9f2ff;
            border-radius: 20px;
            height: 350px;
            width: 280px;
        }

        .chatbot-widget.active {
            display: block;
        }

        @keyframes slideUp {
            0% {
                transform: translateY(100%);
            }

            100% {
                transform: translateY(0);
            }
        }

        .chatbot-header {
            background-color: #6c63ff;
            color: #fff;
            padding: 10px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            display: flex;
            justify-content: space-between;
        }

        .close-button {
            background: none;
            border: none;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }

        .chatbot-messages {
            max-height: 300px;
            overflow-y: auto;
            padding: 10px;
        }

        .message {
            background-color: #fff;
            padding: 8px;
            margin-bottom: 8px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            font-size: 14px;
            clear: both;
        }

        .user-message {
            background-color: #edf5ff;
            margin-left: auto;
            margin-right: 10px;
            float: right;
        }

        .chatbot-message {
            background-color: #f9f2ff;
            margin-left: 10px;
            float: left;
        }

        .chatbot-input {
            display: flex;
            padding: 10px;
            position: relative;
            top: 170px;
            left: 0px;
        }

        input[type="text"] {
            flex: 1;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 5px 0 0 5px;
        }

        .send-button {
            padding: 8px 15px;
            background-color: #6c63ff;
            color: #fff;
            border: none;
            border-radius: 0 5px 5px 0;
            cursor: pointer;
        }

        .user-message {
            background-color: #edf5ff;
            margin-left: auto;
        }

        .chatbot-message {
            background-color: #f9f2ff;
            margin-right: auto;
        }

        .chatbot-container {
            position: fixed;
            bottom: 10%;
            right: 20px;
            border-radius: 10px;
            font-family: Arial, sans-serif;
            width: 280px;
            max-width: 100%;
            z-index: 9999;
        }



        .message {
            background-color: #fff;
            padding: 8px;
            margin-bottom: 8px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            font-size: 14px;
        }

        .user-message {
            background-color: #edf5ff;
            margin-left: auto;
            margin-right: 10px;
        }

        .chatbot-message {
            background-color: #f9f2ff;
            margin-left: auto;
            margin-left: 10px;

        }
    </style>

</body>

</html>