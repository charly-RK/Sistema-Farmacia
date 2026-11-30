<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style.css" />
  <title>Registro e Inicio de Sesión - Farmacia</title>
</head>

<body>
  <div class="container">
    <div class="forms-container">
      <div class="signin-signup">
        <form action="login.php" class="sign-in-form" method="POST">
          <h2 class="title">Iniciar Sesión</h2>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" placeholder="Usuario" name="username" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" placeholder="Contraseña" name="password" required />
          </div>
          <?php
          if (isset($_GET['message'])) {
            echo '<p class="message" id="message">' . htmlspecialchars($_GET['message']) . '</p>';
          }
          if (isset($_GET['message2'])) {
            echo '<p class="message2" id="message2">' . htmlspecialchars($_GET['message2']) . '</p>';
          }
          ?>
          <input name="btnIniciar" type="submit" value="Iniciar" class="btn solid" />
        </form>

        <form action="registro.php" class="sign-up-form" method="POST" id="signup-form">
          <h2 class="title">Regístrate</h2>
          <div class="input-field">
            <i class="fas fa-user"></i>
            <input type="text" placeholder="Usuario" name="usuario" maxlength="20" required />
          </div>
          <div class="input-fields">
            <div class="input-field" style="width: 300px;">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="Nombre" name="nombre" pattern="^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$" title="Solo se permiten letras" maxlength="50" required />
            </div>
            <div class="input-field" style="width: 300px;">
              <i class="fas fa-user"></i>
              <input type="text" placeholder="Apellido" name="apellido" pattern="^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$" title="Solo se permiten letras" maxlength="50" required />
            </div>
          </div>
          <div class="input-field">
            <i class="fas fa-envelope"></i>
            <input type="email" placeholder="Correo" name="correo" id="correo" pattern="[^\s@]+@[^\s@]+\.[^\s@]+" required />
          </div>
          <div class="input-field">
            <i class="fas fa-lock"></i>
            <input type="password" placeholder="Contraseña" name="contrasena" id="contrasena" pattern="(?=.*\d)(?=.*[a-zA-Z]).{8,}" title="La contraseña debe tener al menos 8 caracteres, incluyendo al menos un número y una letra." required />
          </div>
          <?php
          if (isset($_GET['message1'])) {
            echo '<p class="message1" id="message1">' . htmlspecialchars($_GET['message1']) . '</p>';
          }
          ?>
          <input type="submit" class="btn" value="Registrarse" />
        </form>
      </div>
    </div>
    <div class="panels-container">
      <div class="panel left-panel">
        <div class="content">
          <h3>¿Aún no tienes una cuenta?</h3>
          <p>
            No te preocupes, ¡registrarte es fácil y te abrirá un mundo de beneficios para cuidar de ti y tu bienestar!
          </p>
          <button class="btn transparent" id="sign-up-btn">
            Regístrate
          </button>
        </div>
        <img src="img/register2.svg" class="image" alt="Registro" />
      </div>
      <div class="panel right-panel">
        <div class="content">
          <h3>¿Ya tienes una cuenta?</h3>
          <p>
            Si ya eres parte de nuestra comunidad, ¡es hora de disfrutar de todos los beneficios que te ofrecemos! Simplemente inicia sesión y déjanos cuidar de ti.
          </p>
          <button class="btn transparent" id="sign-in-btn">
            Ingresar
          </button>
        </div>
        <img src="img/register.svg" class="image" alt="Ingreso" />
      </div>
    </div>
  </div>

  <script src="app.js"></script>
</body>
</html>
