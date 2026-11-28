<?php
// La validacion de cuenta eliminada e inactividad se hace en config/conexion.php para todas las peticiones
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <script src="assets/js/theme-check.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="assets/images/logo.webp">
    <style>
        .clic-nav {
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }
        #menu ul {
            display: flex;
            list-style: none;
            gap: 20px;
            margin: 0;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
    <header style="display: flex; justify-content: space-between; align-items: center; padding: 10px; flex-direction: row; flex-wrap: nowrap;">
      <div style="display: flex; align-items: center; flex-wrap: nowrap;">
        <div style="width: 20px"></div>
        <img class="ImgLogo50" src="assets/images/logo.webp" style="width: 50px; height: auto;" alt="Logo">
        <h3 style="margin-left: 20px; white-space: nowrap; margin-bottom: 0;">Biblioteca</h3>
      </div>
      <div style="display: flex; align-items: center; flex-shrink: 0;">
        <button type="button" id="dark-toggle" class="dark-toggle-btn" title="Cambiar tema" style="cursor: pointer; border: none; background: none; font-size: 18px; margin-right: 15px;">🌙</button>
        <!-- Logout por POST con token para impedir cierres de sesion forzados desde otros sitios -->
        <form action="<?= base_url ?>logout.php" method="post" class="form-logout">
          <?= csrf_campo() ?>
          <h4 style="margin-right: 40px; margin-bottom: 0;">
            <button type="submit" class="Bt-Cerrar">Cerrar sesión</button>
          </h4>
        </form>
      </div>
    </header>
    <nav id="menu" class="Conthcl">
        <ul>
          <li><a href="index.php" style="text-decoration: none; color: inherit; font-weight: bold;">Inicio</a></li>
          <li>
            <a href="index.php#catalogo" id="nav-catalogo" class="clic-nav" style="font-weight: bold;">
              Catálogo
            </a>
          </li>
          <li>
            <a href="cuenta.php" style="text-decoration: none; color: inherit; font-weight: bold;">Cuenta</a>
          </li>
        </ul>
    </nav>