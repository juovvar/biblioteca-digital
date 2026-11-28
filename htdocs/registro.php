<?php
// conexion.php inicia la sesion con los flags seguros antes de cualquier salida
require_once 'config/conexion.php';
// Con sesion iniciada no se muestra el formulario de registro: se ofrece cerrar sesion
if (isset($_SESSION['id_usuario'])) {
    $mensaje_sesion_activa = 'Tienes una sesión iniciada. ¿Deseas cerrarla para crear una cuenta nueva?';
    require 'views/sesion_activa.php';
    exit();
}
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
        justify-content: center;
        align-items: center;
    }
    footer {
        margin-top: auto;
    }
    input[type="password"]:focus + .toggle-password,
    input[type="text"]:focus + .toggle-password {
        opacity: 0.3;
        transition: opacity 0.2s ease;
    }
    .toggle-password:hover {
        opacity: 1 !important;
    }
</style>
<div class="Contptc Frm1">
  <form action="<?= base_url ?>backend/registroadd.php" class="Contvcc Frm2 Brd15"
    method="post" style="margin-top: 40px;" id="registroForm">
    <?= csrf_campo() ?>
    <br><h4>Registro</h4><br>
    <?php if (isset($_SESSION['error_registro'])): ?>
        <div class="mensaje-flash" style="color: #d9534f; background-color: #fdf7f7; border: 1px solid #f5c6cb; padding: 8px 12px; border-radius: 6px; font-size: 13px; text-align: center; width: 100%; max-width: 280px; box-sizing: border-box; margin: 0 auto 15px auto;">
            <?php
                echo htmlspecialchars($_SESSION['error_registro'], ENT_QUOTES, 'UTF-8');
                unset($_SESSION['error_registro']);
            ?>
        </div>
    <?php endif; ?>
    <input type="text" name="nombre" placeholder="Nombre del usuario" required minlength="3" maxlength="50">
    <input type="text" name="correo" placeholder="Correo Electrónico" required maxlength="100" autocomplete="email">
    <!-- Los botones del ojo usan data-target; main.js los gestiona por delegacion (sin onclick por el CSP) -->
    <div style="position: relative; display: inline-flex; align-items: center; margin-bottom: 7px;">
        <input type="password" name="contrasena" id="contrasena" placeholder="Contraseña" required maxlength="64" autocomplete="new-password" style="padding-right: 8px; margin-bottom: 0;">
        <button type="button" class="toggle-password" data-target="contrasena" aria-label="Mostrar u ocultar contraseña" aria-pressed="false" style="position: absolute; right: 8px; background: none; border: none; cursor: pointer; user-select: none; display: flex; align-items: center; padding: 0; z-index: 10;">👁️</button>
    </div>
    <div style="position: relative; display: inline-flex; align-items: center; margin-bottom: 7px;">
        <input type="password" name="contrasena2" id="contrasena2" placeholder="Reingrese contraseña" required maxlength="64" autocomplete="new-password" style="padding-right: 8px; margin-bottom: 0;">
        <button type="button" class="toggle-password" data-target="contrasena2" aria-label="Mostrar u ocultar contraseña" aria-pressed="false" style="position: absolute; right: 8px; background: none; border: none; cursor: pointer; user-select: none; display: flex; align-items: center; padding: 0; z-index: 10;">👁️</button>
    </div>
    <p id="password-validation-error" style="color: #ff4d4d; font-size: 13px; margin: 5px 0; text-align: center;"></p>
    <div style="display: flex; flex-direction: column; width: 100%; gap: 5px; margin-top: 5px; align-items: center;">
      <input type="submit" id="btn-submit" class="Bt4b" value="Registrarse" style="width: 90%; max-width: 220px; margin: 0;" disabled>
      <a href="<?= base_url ?>index.php" class="Bt4r" style="width: 90%; max-width: 220px; margin: 0; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; box-sizing: border-box; height: 35px;">Cancelar</a>
    </div>
  </form>
</div>
<script src="assets/js/registro.js"></script>
<?php
  require_once 'views/footer.php';
?>