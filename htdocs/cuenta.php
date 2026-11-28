<?php
// conexion.php inicia la sesion segura y valida inactividad/cuenta eliminada
require_once 'config/conexion.php';
requerir_login();

$id_user = (int)$_SESSION['id_usuario'];

// Obtener datos del usuario mediante Stmt
$stmt_user = $conexion->prepare("SELECT nombre, correo, avatar_url FROM usuarios WHERE id_usuario = ?");
$stmt_user->bind_param("i", $id_user);
$stmt_user->execute();
$user_data = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

require_once 'views/header.php';
?>

<section style="padding: 20px 80px; background-color: #fcfcfc; display: flex; justify-content: flex-start;">
    <a href="<?= base_url ?>index.php" class="Bt4b" style="text-decoration: none; display: inline-block; line-height: 40px; padding: 0 20px; border-radius: 5px; width: fit-content;">← Volver al Inicio</a>
</section>

<section class="Conthcl" style="gap: 50px; padding: 40px; margin-left: 80px; width: 900px; max-width: calc(100% - 160px); flex-direction: row !important; flex-wrap: wrap; border-radius: 20px; box-sizing: border-box;">
    
    <?php 
    $error_type = filter_input(INPUT_GET, 'error', FILTER_DEFAULT);
    // Solo se muestran mensajes de la lista blanca; nunca el valor recibido por GET
    if ($error_type): 
        $mensajes_error = [
            'same_email'         => 'El nuevo correo no puede ser igual al actual.',
            'invalid_email'      => 'La sintaxis del correo electrónico es incorrecta.',
            'plus_not_allowed'   => 'El signo + no se puede usar en un correo electrónico.',
            'same_password'      => 'La nueva contraseña no puede ser igual a la actual.',
            'email_mismatch'     => 'Los correos electrónicos no coinciden.',
            'pass_mismatch'      => 'Las contraseñas no coinciden.',
            'wrong_current_pass' => 'La contraseña actual es incorrecta.',
            'pass_length'        => 'La contraseña debe tener entre 12 y 64 caracteres.',
            'pass_complexity'    => 'La contraseña debe incluir mayúscula, minúscula, número y carácter especial.',
            'same_name'          => 'El nombre de usuario es el mismo que el actual.',
            'upload'             => 'Error al subir la imagen.',
            'email_exists'       => 'El correo electrónico que tratas de usar ya está en uso.',
            'db_error'           => 'Ocurrió un error en la base de datos. Inténtalo de nuevo.',
            'db'                 => 'Ocurrió un error al actualizar la reseña.',
            'invalid_token'      => 'La sesión del formulario expiró. Intenta nuevamente.',
            'invalid_name'       => 'El nombre debe tener entre 3 y 50 caracteres (letras, números, espacios, punto, guion o guion bajo).',
            'invalid_rating'     => 'Selecciona una calificación entre 1 y 5 estrellas.',
            'invalid_comment'    => 'El comentario debe tener entre 1 y ' . RESENA_MAX_LONGITUD . ' caracteres.',
            'invalid_id'         => 'Reseña no válida.',
            'no_permission'      => 'No tienes permiso para realizar esta acción.',
            'too_large'          => 'La imagen no puede superar los 2 MB.',
            'image_dimensions'   => 'La imagen no puede superar los ' . AVATAR_MAX_LADO . ' x ' . AVATAR_MAX_LADO . ' píxeles.',
            'too_many_attempts'  => 'Demasiados intentos fallidos. Espera 15 minutos e intenta de nuevo.'
        ];
        if (array_key_exists($error_type, $mensajes_error)):
    ?>
        <div class="mensaje-flash" style="width: 100%; flex-basis: 100%; margin-bottom: 20px;">
            <p style="color: #ff4d4d; background: #ffe6e6; padding: 10px; border-radius: 5px; font-size: 14px; text-align: center; margin: 0 auto; max-width: 600px;">
                <?= htmlspecialchars($mensajes_error[$error_type], ENT_QUOTES, 'UTF-8'); ?>
            </p>
        </div>
    <?php 
        endif;
    endif; 
    ?>

    <?php 
    $success_type = filter_input(INPUT_GET, 'success', FILTER_DEFAULT);
    if ($success_type): 
        $mensajes_exito = [
            'nombre' => 'Nombre actualizado correctamente.',
            'avatar' => 'Avatar actualizado correctamente.',
            'edit'   => 'Reseña editada correctamente.',
            'deleted' => 'Reseña eliminada correctamente.'
        ];
        if (array_key_exists($success_type, $mensajes_exito)):
    ?>
        <div class="mensaje-flash" style="width: 100%; margin-bottom: 20px;">
            <p style="color: #28a745; background: #e6ffe6; padding: 10px; border-radius: 5px; font-size: 14px; text-align: center; margin: 0 auto; max-width: 600px;">
                <?= htmlspecialchars($mensajes_exito[$success_type], ENT_QUOTES, 'UTF-8'); ?>
            </p>
        </div>
    <?php 
        endif;
    endif; 
    ?>

    <div class="Contvtc" style="gap: 15px;">
        <img src="<?= htmlspecialchars($user_data['avatar_url'], ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar" class="user-profile-pic" style="width: 150px; height: 150px; border: 4px solid #a180f5; border-radius: 50%; object-fit: cover;">        
        
        <form action="backend/procesar_cuenta.php" method="POST" enctype="multipart/form-data" id="formAvatar">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="cambiar_avatar">
            <input type="file" name="nuevo_avatar" id="inputAvatar" accept="image/jpeg,image/png,image/webp" style="display: none;">
            <button type="button" class="Bt2" id="btnCambiarAvatar" style="width: 120px;">Cambiar avatar</button>
        </form>        
        
        <div class="Contvcc" style="margin-top: 10px;">
            <h4 style="margin: 0;"><?= htmlspecialchars($user_data['nombre'], ENT_QUOTES, 'UTF-8'); ?></h4>
            <p style="color: #777;"><?= htmlspecialchars($user_data['correo'], ENT_QUOTES, 'UTF-8'); ?></p>
        </div>
    </div>

    <div class="Contvtl" style="gap: 15px; justify-content: center;">
        <button class="Bt4b btn-abrir-modal" type="button" data-modal="modal-usuario" style="width: 250px;">Cambiar nombre de usuario</button>
        <button class="Bt4b btn-abrir-modal" type="button" data-modal="modal-correo" style="width: 250px;">Cambiar correo electrónico</button>
        <button class="Bt4b btn-abrir-modal" type="button" data-modal="modal-contrasena" style="width: 250px;">Cambiar contraseña</button>
        <button class="Bt4b btn-abrir-modal" type="button" data-modal="modal-eliminar" style="width: 250px;">Eliminar cuenta</button>
    </div>
</section>

<section style="display: flex; flex-direction: column; gap: 25px; margin-top: 30px; margin-bottom: 50px; padding: 0 80px;">
    <h3>Mis Reseñas</h3>
    <?php
    $stmt_res = $conexion->prepare("SELECT r.id_resena, r.calificacion, r.comentario, l.titulo FROM resenas r JOIN libros l ON r.id_libro = l.id_libro WHERE r.id_usuario = ? ORDER BY r.id_resena DESC");
    $stmt_res->bind_param("i", $id_user);
    $stmt_res->execute();
    $res_resenas = $stmt_res->get_result();

    if ($res_resenas && $res_resenas->num_rows > 0):
        while($row = $res_resenas->fetch_assoc()): 
            $estrellas = str_repeat('⭐', max(0, min(5, (int)$row['calificacion'])));
    ?>
    <div style="display: flex; align-items: flex-start; gap: 20px; margin-bottom: 30px; width: 100%; background: transparent !important; border: none !important; box-shadow: none !important;">
        <img src="<?= htmlspecialchars($user_data['avatar_url'], ENT_QUOTES, 'UTF-8'); ?>" alt="Usuario" style="flex-shrink: 0; width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
        <div class="user-review-box Brd20 Smbr2" style="padding: 20px; background: #fff; border: 1px solid #eee; flex: 1; max-width: 1000px; position: relative; z-index: 1;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; padding-right: 0;">
                <h4 style="margin: 0; display: flex; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <?= htmlspecialchars($row['titulo'], ENT_QUOTES, 'UTF-8'); ?> 
                    <span style="font-size: 14px; color: #FFD700; white-space: nowrap;"><?= htmlspecialchars($estrellas, ENT_QUOTES, 'UTF-8'); ?></span>
                </h4>                
                <div style="display: flex; gap: 8px; flex-shrink: 0;">
                    <button type="button" class="Bt2 btn-editar-resena" 
                            data-id="<?= (int)$row['id_resena']; ?>" 
                            data-calificacion="<?= (int)$row['calificacion']; ?>" 
                            data-comentario="<?= htmlspecialchars($row['comentario'], ENT_QUOTES, 'UTF-8'); ?>"
                            style="cursor: pointer; border: none; background: none; padding: 2px;">
                        <img src="assets/images/editarcomentario.webp" style="width:18px; height:18px;" alt="Editar">
                    </button>
                    <button type="button" class="Bt2r btn-eliminar-resena" 
                            data-id="<?= (int)$row['id_resena']; ?>"
                            style="cursor: pointer; border: none; background: none; padding: 2px;">
                        <img src="assets/images/eliminarcomentario.webp" style="width:18px; height:18px;" alt="Borrar">
                    </button>
                </div>
            </div>
            <p style="font-size: 14px; color: #4b4b4b; margin: 0; line-height: 1.6; word-break: break-word;">
                <?= htmlspecialchars($row['comentario'], ENT_QUOTES, 'UTF-8'); ?>
            </p>
        </div>        
    </div>
    <?php 
        endwhile; 
    else:
        echo "<p style='color: #777;'>Aún no has escrito ninguna reseña.</p>";
    endif;
    $stmt_res->close();
    ?>
</section>

<!-- CONTENEDOR MODALES -->
<div id="modalOverlay" class="modal-overlay" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center;">
    
    <!-- MODAL USUARIO -->
    <div id="modal-usuario" class="modal-content Frm2" style="display:none;">
        <form action="backend/procesar_cuenta.php" method="POST" class="Contvcc" style="gap: 15px; width: 100%;">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="cambiar_nombre">
            <h4>Ingresa el nuevo nombre de usuario</h4>
            <input type="text" name="nuevo_nombre" placeholder="<?= htmlspecialchars($user_data['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required minlength="3" maxlength="50" style="width: 90%;">
            <div class="Conthcc" style="gap: 10px; display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100%; justify-content: center;">
                <button type="submit" class="Bt4b">Aceptar</button>
                <button type="button" class="Bt4r btn-cerrar-modal">Cancelar</button>
            </div>
        </form>
    </div>

    <!-- MODAL CORREO -->
    <div id="modal-correo" class="modal-content Frm2" style="display:none;">
        <form action="backend/procesar_cuenta.php" method="POST" class="Contvcc" style="gap: 10px; width: 100%;">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="cambiar_correo">
            <label>Correo electrónico nuevo</label>
            <input type="email" name="email_nuevo" required maxlength="100" style="width: 90%;" autocomplete="email">
            <label>Repite el correo electrónico</label>
            <input type="email" name="email_repita" required maxlength="100" style="width: 90%;" autocomplete="email">
            <!-- Reautenticacion: una sesion abierta por si sola no basta para cambiar el correo -->
            <label>Contraseña actual</label>
            <div class="password-wrapper">
                <input type="password" id="mail_pass" name="pass_confirmacion" class="input-pass" required maxlength="64" autocomplete="current-password">
                <span class="toggle-password" data-target="mail_pass">👁️</span>
            </div>
            <div class="Conthcc" style="gap: 10px; margin-top: 10px; display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100%; justify-content: center;">
                <button type="submit" class="Bt4b">Aceptar</button>
                <button type="button" class="Bt4r btn-cerrar-modal">Cancelar</button>
            </div>
        </form>
    </div>

    <!-- MODAL CONTRASEÑA -->
    <div id="modal-contrasena" class="modal-content Frm2" style="display:none;">
        <form action="backend/procesar_cuenta.php" method="POST" class="Contvcc" style="gap: 10px; width: 100%;">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="cambiar_contrasena">
<!-- Asocia la contrasena a la cuenta para los gestores de contrasenas; el backend lo ignora -->
            <input type="text" name="username" value="<?= htmlspecialchars($user_data['correo'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="username" hidden>
            <label>Contraseña actual</label>
            <div class="password-wrapper">
                <input type="password" id="pass1" name="pass_actual" class="input-pass" required maxlength="64" autocomplete="current-password">
                <span class="toggle-password" data-target="pass1">👁️</span>
            </div>            
            <label>Nueva contraseña</label>
            <div class="password-wrapper">
                <input type="password" id="pass2" name="pass_nueva" class="input-pass" required maxlength="64" autocomplete="new-password">
                <span class="toggle-password" data-target="pass2">👁️</span>
            </div>            
            <label>Confirmar nueva contraseña</label>
            <div class="password-wrapper">
                <input type="password" id="pass3" name="pass_repita" class="input-pass" required maxlength="64" autocomplete="new-password">
                <span class="toggle-password" data-target="pass3">👁️</span>
            </div>
            <p style="font-size: 11px; color: #666; text-align: center; margin: 8px 0 0 0; width: 100%; line-height: 1.3;">
                La nueva contraseña debe tener entre 12 y 64 caracteres e incluir mayúscula, minúscula, número y carácter especial.
            </p>
            <p id="pass-modal-error" style="color: #ff4d4d; font-size: 12px; margin: 5px 0 0 0; text-align: center; min-height: 15px;"></p>
            <div class="Conthcc" style="gap: 10px; margin-top: 10px; display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100%; justify-content: center;">
                <button type="submit" id="btn-submit-pass" class="Bt4b" disabled>Aceptar</button>
                <button type="button" class="Bt4r btn-cerrar-modal">Cancelar</button>
            </div>
        </form>
    </div>

    <!-- MODAL ELIMINAR CUENTA -->
    <div id="modal-eliminar" class="modal-content Frm2" style="display:none;">
        <form action="backend/procesar_cuenta.php" method="POST" class="Contvcc" style="gap: 10px; width: 100%;">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="eliminar_cuenta">
<!-- Asocia la contrasena a la cuenta para los gestores de contrasenas; el backend lo ignora -->
            <input type="text" name="username" value="<?= htmlspecialchars($user_data['correo'], ENT_QUOTES, 'UTF-8'); ?>" autocomplete="username" hidden>
            <h4>Esta acción es irreversible</h4>            
            <label>Contraseña para confirmar</label>
            <div class="password-wrapper">
                <input type="password" id="del_pass1" name="pass_actual" class="input-pass" required maxlength="64" autocomplete="current-password">
                <span class="toggle-password" data-target="del_pass1">👁️</span>
            </div>            
            <label>Repite la contraseña</label>
            <div class="password-wrapper">
                <input type="password" id="del_pass2" name="pass_repita" class="input-pass" required maxlength="64" autocomplete="current-password">
                <span class="toggle-password" data-target="del_pass2">👁️</span>
            </div>            
            <div class="Conthcc" style="gap: 10px; margin-top: 10px; display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100%; justify-content: center;">
                <button type="submit" class="Bt4b">Aceptar</button>
                <button type="button" class="Bt4r btn-cerrar-modal">Cancelar</button>
            </div>
        </form>
    </div>

    <!-- MODAL EDITAR RESEÑA -->
    <div id="modalEditarResena" class="modal-content Frm2" style="display:none;">
        <form id="form-editar-resena-cuenta" action="backend/procesar_cuenta.php" method="POST" class="Contvcc" style="gap: 10px; width: 100%;">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="editar_resena">
            <input type="hidden" name="id_resena_edit" id="id_resena_edit">

            <h4>Calificación</h4>
            <div class="star-rating">
                <input type="radio" id="edit_star5" name="rating" value="5"><label for="edit_star5">★</label>
                <input type="radio" id="edit_star4" name="rating" value="4"><label for="edit_star4">★</label>
                <input type="radio" id="edit_star3" name="rating" value="3"><label for="edit_star3">★</label>
                <input type="radio" id="edit_star2" name="rating" value="2"><label for="edit_star2">★</label>
                <input type="radio" id="edit_star1" name="rating" value="1"><label for="edit_star1">★</label>
            </div>

			<label for="resena_texto_edit">Edita tu reseña</label>
            <textarea name="resena_texto_edit" id="resena_texto_edit" rows="6" maxlength="<?= RESENA_MAX_LONGITUD ?>" required style="width: 95%; padding: 10px; border: 2px solid #000; border-radius: 10px; resize: none;"></textarea>

            <div class="Conthcc modal-acciones">
                <button type="submit" class="Bt4b" id="btn-guardar-edit-resena">Aceptar</button>
                <button type="button" class="Bt4r btn-cerrar-modal">Cancelar</button>
            </div>
        </form>
    </div>

    <!-- MODAL ELIMINAR RESEÑA -->
    <div id="modalEliminarResena" class="modal-content Frm2" style="display:none;">
        <form action="backend/eliminar_resena.php" method="POST" class="Contvcc" style="gap: 15px; width: 100%; text-align: center;">
            <?= csrf_campo() ?>
            <input type="hidden" name="id_resena" id="id_resena_eliminar" value="">

            <h4>¿Estás seguro de que deseas eliminar esta reseña?</h4>

            <div class="Conthcc modal-acciones">
                <button type="submit" class="Bt4b btn-eliminar-confirmar">Eliminar</button>
                <button type="button" class="Bt4r btn-cerrar-modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<script src="assets/js/cuenta.js"></script>
<?php require_once 'views/footer.php'; ?>