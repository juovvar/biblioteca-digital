<?php
// conexion.php inicia la sesion segura y valida inactividad/cuenta eliminada
require_once 'config/conexion.php';
requerir_login();
$id_libro = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: 0;
$id_usuario_sesion = (int)$_SESSION['id_usuario'];
$sql = "SELECT l.*, c.nombre_categoria, GROUP_CONCAT(a.nombre_autor SEPARATOR ', ') AS nombre_autor 
        FROM libros l 
        JOIN categorias c ON l.id_categoria = c.id_categoria 
        LEFT JOIN libros_autor la ON l.id_libro = la.id_libro 
        LEFT JOIN autores a ON la.id_autor = a.id_autor 
        WHERE l.id_libro = ?
        GROUP BY l.id_libro";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_libro);
$stmt->execute();
$libro = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$libro) {
    http_response_code(404);
    echo "<h1>El libro no existe.</h1><a href='index.php'>Volver al catálogo</a>";
    exit();
}
$cat_folder = strtolower(str_replace(['ó', 'á', 'é', 'í', 'ú'], ['o', 'a', 'e', 'i', 'u'], $libro['nombre_categoria']));
$stmt_check = $conexion->prepare("SELECT id_resena, calificacion, comentario FROM resenas WHERE id_libro = ? AND id_usuario = ?");
$stmt_check->bind_param("ii", $id_libro, $id_usuario_sesion);
$stmt_check->execute();
$datos_resena_propia = $stmt_check->get_result()->fetch_assoc();
$stmt_check->close();
$ya_hizo_resena = (bool)$datos_resena_propia;
$mensajes_estado = [
    'success'         => ['ok', 'Reseña publicada correctamente.'],
    'edit'            => ['ok', 'Reseña editada correctamente.'],
    'duplicate'       => ['error', 'Ya has publicado una reseña para este libro.'],
    'invalid_rating'  => ['error', 'Selecciona una calificación entre 1 y 5 estrellas.'],
    'invalid_comment' => ['error', 'El comentario debe tener entre 1 y ' . RESENA_MAX_LONGITUD . ' caracteres.'],
    'invalid_token'   => ['error', 'La sesión del formulario expiró. Intenta nuevamente.'],
    'invalid_id'      => ['error', 'Reseña no válida.']
];
$estado = $_GET['status'] ?? '';
$mensaje_estado = (is_string($estado) && isset($mensajes_estado[$estado])) ? $mensajes_estado[$estado] : null;
require_once 'views/header.php';
?>
<style>
    .libro-detalle-contenedor {
            display: flex;
            gap: 40px;
            margin-top: 70px;
            margin-bottom: 50px;
            padding: 0 10px;
            align-items: flex-start;
    }
    .libro-columna-izquierda {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 20px;
        align-items: center;
    }
    .libro-columna-derecha {
        flex: 1;
        padding: 30px;
        margin-top: 0 !important;
        margin-right: 40px;
        box-sizing: border-box;
    }
    .libro-botones {
        display: flex;
        flex-direction: column;
        gap: 15px;
        width: 100%;
        align-items: center;
    }
    .libro-botones a.Bt1 {
        width: fit-content !important;
        min-width: 180px;
        max-width: 100%;
        padding: 10px 25px;
        text-decoration: none;
        text-align: center;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        box-sizing: border-box;
    }
    #review-textarea-block {
        box-sizing: border-box;
        width: 100%;
        max-width: 600px;
        margin: 15px auto 0 auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }
    #send-review-btn, .btn-editar-resena {
        width: auto !important;
        max-width: fit-content !important;
        min-width: 160px;
        padding: 10px 25px;
        margin: 15px auto 0 auto !important;
        display: inline-block;
        box-sizing: border-box;
    }
    @media (max-width: 850px) {
        .libro-detalle-contenedor {
            flex-direction: column;
            align-items: center;
            padding: 0 20px;
            margin-top: 40px;
        }
        .libro-columna-izquierda {
            align-items: center;
            text-align: center;
            width: 100%;
        }
        .libro-columna-derecha {
            margin-top: 20px !important;
            margin-right: 0 !important;
            width: 100%;
        }
        .libro-columna-izquierda img {
            margin: 0 auto !important;
            width: 80% !important;
            max-width: 250px !important;
        }
        .libro-columna-izquierda h3 {
            margin-left: 0 !important;
            margin-top: 10px !important;
        }
        .libro-botones {
            flex-direction: row;
            justify-content: center;
            flex-wrap: wrap;
        }
    }
</style>
<?php if ($mensaje_estado): ?>
    <p class="mensaje-flash" style="margin: 20px auto 0 auto; max-width: 600px; padding: 10px; border-radius: 5px; font-size: 14px; text-align: center; <?= $mensaje_estado[0] === 'ok' ? 'color: #28a745; background: #e6ffe6;' : 'color: #ff4d4d; background: #ffe6e6;' ?>">
        <?= htmlspecialchars($mensaje_estado[1], ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>
<section class="libro-detalle-contenedor">
    <div class="libro-columna-izquierda">
        <img src="assets/images/caratula/<?= htmlspecialchars($cat_folder, ENT_QUOTES, 'UTF-8') ?>/<?= htmlspecialchars($libro['portada_url'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?>" class="Brd20 Smbr2" style="width: 100%; max-width: 250px; height: auto;">
        <h3 class="Txtitle20" style="text-shadow: none; font-size: 30px; margin-bottom: 0px;"><?= htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
        <h4 style="color: #555; font-size: 1.2rem; margin-top: 5px; margin-bottom: 15px; font-weight: normal;">
            <?= !empty($libro['nombre_autor']) ? htmlspecialchars($libro['nombre_autor'], ENT_QUOTES, 'UTF-8') : 'Autor desconocido' ?>
        </h4>
		<div class="libro-botones">
            	<!-- Descargar -->
                	<a href="ver_pdf.php?file=<?= htmlspecialchars($libro['archivo_pdf'], ENT_QUOTES, 'UTF-8') ?>"download class="Bt1" style="text-decoration:none; text-align:center;">💾 Descargar</a>
                <!-- Leer en línea -->
                	<a href="ver_pdf.php?file=<?= htmlspecialchars($libro['archivo_pdf'], ENT_QUOTES, 'UTF-8') ?>"target="_blank" class="Bt1" style="text-decoration:none; text-align:center;">📖 Leer en Línea</a>
        </div>
    </div>
    <div class="Contvtl synopsis-box libro-columna-derecha" style="background: #fff;">
        <h3>Sinopsis</h3>
        <p style="font-size: 1.1rem; line-height: 1.6; font-weight: bold; color: #4b4b4b; margin-top: 15px;">
            <?= htmlspecialchars($libro['sinopsis'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    </div>
</section>
<hr style="border-top: 1px solid #ddd; margin-bottom: 50px;">
<section class="Contvcc" style="margin-bottom: 50px; text-align: center; padding: 0 15px; box-sizing: border-box; width: 100%;">
    <?php if (!$ya_hizo_resena): ?>
        <h3>¡Danos tu opinión!</h3>
        <form action="backend/guardar_resena.php" method="POST" style="width: 100%; max-width: 600px; margin: 0 auto;">
            <?= csrf_campo() ?>
            <input type="hidden" name="id_libro" value="<?= (int)$id_libro ?>">
            <div class="star-rating clic">
                <input type="radio" id="star5" name="rating" value="5"><label for="star5">★</label>
                <input type="radio" id="star4" name="rating" value="4"><label for="star4">★</label>
                <input type="radio" id="star3" name="rating" value="3"><label for="star3">★</label>
                <input type="radio" id="star2" name="rating" value="2"><label for="star2">★</label>
                <input type="radio" id="star1" name="rating" value="1"><label for="star1">★</label>
            </div>
            <div id="review-textarea-block" class="Contvtl Brd20 synopsis-box" style="display: none;">
                <label for="user-review-text" style="font-size: 14px; align-self: flex-start;">Cuéntanos más...</label>
<textarea id="user-review-text" name="comentario" rows="5" maxlength="<?= RESENA_MAX_LONGITUD ?>" required class="Brd15" placeholder="Escribe tu reseña aquí..." style="width: 100%; padding: 10px; margin-top: 10px; border: 1px solid #bababa; resize: none; box-sizing: border-box;"></textarea>
                <button type="submit" id="send-review-btn" class="Bt4b" disabled>Enviar Reseña</button>
            </div>
        </form>
    <?php else: ?>
        <h3>Ya has calificado este libro</h3>
        <p style="color: #777; margin-bottom: 15px;">¿Quieres cambiar algo?</p>
            <button type="button" 
        class="Bt4b btn-editar-resena" 
        data-id="<?= (int)$datos_resena_propia['id_resena'] ?>" 
        data-calificacion="<?= (int)$datos_resena_propia['calificacion'] ?>" 
        data-comentario="<?= htmlspecialchars($datos_resena_propia['comentario'], ENT_QUOTES, 'UTF-8') ?>">
    Editar reseña
</button>
    <?php endif; ?>
</section>
<div id="modalOverlay" class="modal-overlay" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 2000; justify-content: center; align-items: center;">
    <div id="modalEditarResena" class="modal-content Frm2" style="display:none;">
        <form id="form-editar-resena" action="backend/procesar_cuenta.php" method="POST" class="Contvcc" style="gap: 10px; width: 100%;">
            <?= csrf_campo() ?>
            <input type="hidden" name="accion" value="editar_resena">
            <input type="hidden" name="id_resena_edit" id="id_resena_edit">
            <input type="hidden" name="redirect_to_libro" value="<?= (int)$id_libro ?>">
            <h7>Calificación</h7>
            <div class="star-rating">
                <input type="radio" id="edit_star5" name="rating" value="5"><label for="edit_star5">★</label>
                <input type="radio" id="edit_star4" name="rating" value="4"><label for="edit_star4">★</label>
                <input type="radio" id="edit_star3" name="rating" value="3"><label for="edit_star3">★</label>
                <input type="radio" id="edit_star2" name="rating" value="2"><label for="edit_star2">★</label>
                <input type="radio" id="edit_star1" name="rating" value="1"><label for="edit_star1">★</label>
            </div>
            <label>Edita tu reseña</label>
            <textarea name="resena_texto_edit" id="resena_texto_edit" rows="6" maxlength="<?= RESENA_MAX_LONGITUD ?>" required style="width: 95%; padding: 10px; border: 2px solid #000; border-radius: 10px; resize: none;"></textarea>
            <div class="Conthcc" style="gap: 10px; margin-top: 15px; display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; width: 100%; justify-content: center;">
                <button type="submit" class="Bt4b" id="btn-guardar-edit-resena">Aceptar</button>
                <button type="button" class="Bt4r" id="btn-cancelar-modal">Cancelar</button>
            </div>
        </form>
    </div>
</div>
<hr style="border-top: 1px solid #ddd; margin-bottom: 50px;">
<section class="Contvtl" style="gap: 25px; margin-bottom: 50px; padding: 0 80px;">
    <h3 style="margin-bottom: 20px;">Reseñas de la comunidad</h3>
    <?php
        $sql_resenas = "SELECT r.calificacion, r.comentario, u.nombre, u.avatar_url 
                        FROM resenas r 
                        JOIN usuarios u ON r.id_usuario = u.id_usuario 
                        WHERE r.id_libro = ? AND u.eliminado = 0
                        ORDER BY r.id_resena DESC";
        $stmt_res = $conexion->prepare($sql_resenas);
        $stmt_res->bind_param("i", $id_libro);
        $stmt_res->execute();
        $res_resenas = $stmt_res->get_result();
    if ($res_resenas && $res_resenas->num_rows > 0):
        while($resena = $res_resenas->fetch_assoc()):
            // Acotado a 1-5 aunque existan registros antiguos fuera de rango en la base de datos
            $estrellas = str_repeat('⭐', max(0, min(5, (int)$resena['calificacion'])));
    ?>
        <div style="display: flex; align-items: flex-start; gap: 20px; margin-bottom: 30px;">
            <img src="<?= htmlspecialchars($resena['avatar_url'], ENT_QUOTES, 'UTF-8') ?>" alt="Usuario" class="user-profile-pic" style="flex-shrink: 0; width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
            <div class="user-review-box Brd20 Smbr2" style="padding: 25px; background: #fff; border: 1px solid #eee; width: fit-content; max-width: 650px;">
                <h4 style="margin: 0 0 10px 0; display: flex; align-items: center; gap: 15px;">
                    <?= htmlspecialchars($resena['nombre'], ENT_QUOTES, 'UTF-8') ?> <span style="font-size: 14px; color: #777;"><?= htmlspecialchars($estrellas, ENT_QUOTES, 'UTF-8') ?></span>
                </h4>
                <p style="font-size: 14px; color: #4b4b4b; margin: 0; line-height: 1.6;">
                    <?= htmlspecialchars($resena['comentario'], ENT_QUOTES, 'UTF-8') ?>
                </p>
            </div>
        </div>
    <?php endwhile; $stmt_res->close(); else: ?>
        <p>Aún no hay reseñas para este libro. ¡Sé el primero en opinar!</p>
    <?php endif; ?>
</section>
<script src="assets/js/libros.js"></script>
<?php require_once 'views/footer.php'; ?>