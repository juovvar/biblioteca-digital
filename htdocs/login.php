<?php
require_once 'config/conexion.php';
// Con sesion iniciada no se muestra el formulario: se ofrece cerrar sesion
if (isset($_SESSION['id_usuario'])) {
    $mensaje_sesion_activa = 'Tienes una sesión iniciada. ¿Deseas cerrarla para acceder de nuevo?';
    require 'views/sesion_activa.php';
    exit();
}
$mensajes_login = [
    'cuenta_eliminada' => 'Tu cuenta ha sido eliminada correctamente. No podrás volver a registrarte con este correo.',
    'correo'           => 'Correo actualizado. Inicia sesión con tu nuevo correo.',
    'password'         => 'Contraseña actualizada. Inicia sesión nuevamente.'
];
$success_login = $_GET['success'] ?? '';
require_once 'views/header_publico.php';
?>
<style>
    html {
        height: 100%;
    }
    body {
        min-height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
    }
    .Contptc {
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    footer {
        margin-top: auto;
    }
input[type="password"]:focus + .toggle-password,
input[type="text"]:focus + .toggle-password {
    opacity: 0.3; /* En lugar de 0 para que no desaparezca del todo o no rompa la interacción */
    transition: opacity 0.2s ease;
}

/* Al pasar el mouse por encima del ojo, vuelve a verse al 100% */
.toggle-password:hover {
    opacity: 1 !important;
}
</style>
<div class="Contptc Frm1">
  <?php if (is_string($success_login) && isset($mensajes_login[$success_login])): ?>
      <p class="mensaje-flash" style="color: #28a745; background: #e6ffe6; padding: 10px; border-radius: 5px; font-size: 13px; text-align: center; width: 80%; max-width: 400px; margin-bottom: 20px;">
          <?= htmlspecialchars($mensajes_login[$success_login], ENT_QUOTES, 'UTF-8') ?>
      </p>
  <?php endif; ?>
  <form action="<?= base_url ?>backend/loginuser.php" class="Contvcc Frm2 Brd15"
    method="post" style="margin-top: 20px;">
    <?= csrf_campo() ?>
    <br><h4>Iniciar Sesión</h4><br>
    <?php if (isset($_SESSION['error_login'])): ?>
        <div class="mensaje-flash" style="color: #d9534f; background-color: #fdf7f7; border: 1px solid #f5c6cb; padding: 8px 12px; border-radius: 6px; font-size: 13px; text-align: center; width: 100%; max-width: 280px; box-sizing: border-box; margin: 0 auto 15px auto;">
            <?php
                echo htmlspecialchars($_SESSION['error_login'], ENT_QUOTES, 'UTF-8');
                unset($_SESSION['error_login']);
            ?>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['exito_login'])): ?>
        <div class="mensaje-flash" style="color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 8px 12px; border-radius: 6px; font-size: 13px; text-align: center; width: 100%; max-width: 280px; box-sizing: border-box; margin: 0 auto 15px auto;">
            <?php
                echo htmlspecialchars($_SESSION['exito_login'], ENT_QUOTES, 'UTF-8');
                unset($_SESSION['exito_login']);
            ?>
        </div>
    <?php endif; ?>
    <input type="text" name="correo" placeholder="Correo Electrónico" required maxlength="100" autocomplete="email">
    <div style="position: relative; display: inline-flex; align-items: center; margin-bottom: 7px; width: 100%;">
        <input type="password" name="contrasena" id="login_contrasena" placeholder="Contraseña" required maxlength="64" autocomplete="current-password" style="padding-right: 30px; margin-bottom: 0; width: 100%;">
        <button type="button" class="toggle-password" data-target="login_contrasena" aria-label="Mostrar u ocultar contraseña" aria-pressed="false" style="position: absolute; right: 8px; background: none; border: none; cursor: pointer; user-select: none; display: flex; align-items: center; padding: 0; z-index: 10;">👁️</button>
    </div>
    <div class="Conthcj" style="width: 65%; height: 60px; margin-top:20px;">
      <input type="submit" class="Bt4b" value="Aceptar">
      <a href="<?= base_url ?>index.php" class="Bt4r" style="display: inline-flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box;">Cancelar</a>
    </div>
    <br>
    <br>
    <p>¿No estás registrado?</p>
    <h6><a href="<?= base_url ?>registro.php" style="color: inherit !important;">Regístrate Aquí</a></h6>
    <br>
  </form>
</div>
<?php
// main.js se carga una sola vez desde el footer; incluirlo dos veces registraba dos manejadores y el ojo se anulaba
require_once 'views/footer.php';
?>