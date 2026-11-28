<?php
require_once __DIR__ . '/../config/conexion.php';
requerir_login();

function volver(string $parametro = ''): void {
    header("Location: ../cuenta.php" . ($parametro !== '' ? '?' . $parametro : ''));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    volver();
}
// Si se supera post_max_size PHP descarta $_POST y $_FILES; sin esto se reportaria como token invalido
if (empty($_POST) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    volver('error=too_large');
}
if (!csrf_valido()) {
    volver('error=invalid_token');
}
$id_usuario = (int)$_SESSION['id_usuario'];

// Reautenticacion con limite de intentos: una sesion robada no permite adivinar la contrasena
function verificar_contrasena_actual(mysqli $c, int $id, string $password): ?string {
    $clave = 'u' . $id;
    if (intentos_excedidos($c, 'reauth', $clave, 50, REAUTH_MAX_USUARIO, REAUTH_VENTANA)) {
        volver('error=too_many_attempts');
    }
    $stmt = $c->prepare("SELECT contrasena FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$fila || !password_verify($password, $fila['contrasena'])) {
        registrar_intento($c, 'reauth', $clave);
        return null;
    }
    limpiar_intentos($c, 'reauth', $clave);
    return $fila['contrasena'];
}

$accion = post_str('accion');

switch ($accion) {
    case 'cambiar_nombre':
        $nuevo_nombre = validar_nombre(post_str('nuevo_nombre'));
        if ($nuevo_nombre === null) {
            volver('error=invalid_name');
        }
        $stmt = $conexion->prepare("SELECT nombre FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $actual = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($actual && $nuevo_nombre === $actual['nombre']) {
            volver('error=same_name');
        }
        $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ? WHERE id_usuario = ?");
        $stmt->bind_param("si", $nuevo_nombre, $id_usuario);
        $stmt->execute();
        $stmt->close();
        $_SESSION['nombre'] = $nuevo_nombre;
        volver('success=nombre');
        break;

    case 'cambiar_correo':
        if (verificar_contrasena_actual($conexion, $id_usuario, post_str('pass_confirmacion')) === null) {
            volver('error=wrong_current_pass');
        }
        $email_bruto = post_str('email_nuevo');
        $email_repita_bruto = post_str('email_repita');
        if (strpos($email_bruto, '+') !== false || strpos($email_repita_bruto, '+') !== false) {
            volver('error=plus_not_allowed');
        }
        $email_nuevo = normalizar_email($email_bruto);
        $email_repita = normalizar_email($email_repita_bruto);
        if (!filter_var($email_nuevo, FILTER_VALIDATE_EMAIL) || strlen($email_nuevo) > 100) {
            volver('error=invalid_email');
        }
        if ($email_nuevo !== $email_repita) {
            volver('error=email_mismatch');
        }
        $stmt = $conexion->prepare("SELECT correo FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $actual = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($actual && $email_nuevo === $actual['correo']) {
            volver('error=same_email');
        }
        // version_sesion + 1 invalida las sesiones abiertas en otros dispositivos
        try {
            $stmt = $conexion->prepare("UPDATE usuarios SET correo = ?, version_sesion = version_sesion + 1 WHERE id_usuario = ?");
            $stmt->bind_param("si", $email_nuevo, $id_usuario);
            $stmt->execute();
            $stmt->close();
        } catch (mysqli_sql_exception $e) {
            // 1062: el correo ya pertenece a otra cuenta (columna UNIQUE)
            if ($e->getCode() === 1062) {
                volver('error=email_exists');
            }
            throw $e;
        }
        cerrar_sesion();
        header("Location: ../login.php?success=correo");
        exit();

    case 'cambiar_contrasena':
        $pass_nueva = post_str('pass_nueva');
        $pass_repita = post_str('pass_repita');
        if (strlen($pass_nueva) < 12 || strlen($pass_nueva) > 64) {
            volver('error=pass_length');
        }
        if (!contrasena_valida($pass_nueva)) {
            volver('error=pass_complexity');
        }
        $hash_actual = verificar_contrasena_actual($conexion, $id_usuario, post_str('pass_actual'));
        if ($hash_actual === null) {
            volver('error=wrong_current_pass');
        }
        if (password_verify($pass_nueva, $hash_actual)) {
            volver('error=same_password');
        }
        if (!hash_equals($pass_nueva, $pass_repita)) {
            volver('error=pass_mismatch');
        }
        $pass_hash = password_hash($pass_nueva, PASSWORD_DEFAULT);
        $stmt = $conexion->prepare("UPDATE usuarios SET contrasena = ?, version_sesion = version_sesion + 1 WHERE id_usuario = ?");
        $stmt->bind_param("si", $pass_hash, $id_usuario);
        $stmt->execute();
        $stmt->close();
        cerrar_sesion();
        header("Location: ../login.php?success=password");
        exit();

    case 'cambiar_avatar':
        $archivo = $_FILES['nuevo_avatar'] ?? null;
        if (!is_array($archivo) || !isset($archivo['error']) || is_array($archivo['error'])) {
            volver('error=upload');
        }
        if (in_array($archivo['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $archivo['size'] > AVATAR_MAX_BYTES) {
            volver('error=too_large');
        }
        if ($archivo['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($archivo['tmp_name'])) {
            volver('error=upload');
        }
        $info = @getimagesize($archivo['tmp_name']);
        if ($info === false) {
            volver('error=upload');
        }
        [$ancho, $alto] = $info;
        // Se valida antes de decodificar: una imagen pequena en bytes puede ocupar cientos de MB en memoria
        if ($ancho < 1 || $alto < 1 || $ancho > AVATAR_MAX_LADO || $alto > AVATAR_MAX_LADO) {
            volver('error=image_dimensions');
        }
        switch ($info['mime']) {
            case 'image/jpeg':
                $origen = @imagecreatefromjpeg($archivo['tmp_name']);
                break;
            case 'image/png':
                $origen = @imagecreatefrompng($archivo['tmp_name']);
                break;
            case 'image/webp':
                $origen = @imagecreatefromwebp($archivo['tmp_name']);
                break;
            default:
                $origen = false;
        }
        if (!$origen) {
            volver('error=upload');
        }
        // Recodificar y reescalar descarta metadatos y cualquier contenido no grafico del archivo original
        $escala = min(1, AVATAR_LADO_FINAL / max($ancho, $alto));
        $nuevo_ancho = max(1, (int)round($ancho * $escala));
        $nuevo_alto = max(1, (int)round($alto * $escala));
        $lienzo = imagecreatetruecolor($nuevo_ancho, $nuevo_alto);
        imagealphablending($lienzo, false);
        imagesavealpha($lienzo, true);
        imagefill($lienzo, 0, 0, imagecolorallocatealpha($lienzo, 0, 0, 0, 127));
        imagecopyresampled($lienzo, $origen, 0, 0, 0, 0, $nuevo_ancho, $nuevo_alto, $ancho, $alto);
        imagedestroy($origen);

        $directorio = __DIR__ . "/../assets/images/avatares/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }
        // Nombre no predecible para impedir enumerar avatares por id de usuario
        $nombre_archivo = "avatar_" . $id_usuario . "_" . bin2hex(random_bytes(8)) . ".webp";
        $guardado = imagewebp($lienzo, $directorio . $nombre_archivo, 80);
        imagedestroy($lienzo);
        if (!$guardado) {
            volver('error=upload');
        }

        $stmt = $conexion->prepare("SELECT avatar_url FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $anterior = (string)($stmt->get_result()->fetch_assoc()['avatar_url'] ?? '');
        $stmt->close();

        $url_bd = "assets/images/avatares/" . $nombre_archivo;
        $stmt = $conexion->prepare("UPDATE usuarios SET avatar_url = ? WHERE id_usuario = ?");
        $stmt->bind_param("si", $url_bd, $id_usuario);
        $stmt->execute();
        $stmt->close();

        // Solo se borran archivos con el patron exacto de avatar para no eliminar nada fuera de esa carpeta
        if ($anterior !== AVATAR_DEFECTO && preg_match('#^assets/images/avatares/avatar_\d+_[A-Za-z0-9]+\.webp$#', $anterior)) {
            $ruta_anterior = __DIR__ . '/../' . $anterior;
            if (is_file($ruta_anterior)) {
                @unlink($ruta_anterior);
            }
        }
        volver('success=avatar');
        break;

    case 'editar_resena':
        $id_libro_origen = filter_var($_POST['redirect_to_libro'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $destino = function (string $estado) use ($id_libro_origen): void {
            if ($id_libro_origen !== false) {
                header("Location: ../libros.php?id=" . $id_libro_origen . "&status=" . $estado);
                exit();
            }
            volver(($estado === 'edit' ? 'success=' : 'error=') . $estado);
        };
        $id_resena = filter_var($_POST['id_resena_edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id_resena === false) {
            $destino('invalid_id');
        }
        $calificacion = validar_calificacion($_POST['rating'] ?? null);
        if ($calificacion === null) {
            $destino('invalid_rating');
        }
        $comentario = validar_comentario(post_str('resena_texto_edit'));
        if ($comentario === null) {
            $destino('invalid_comment');
        }
        $stmt = $conexion->prepare("UPDATE resenas SET calificacion = ?, comentario = ? WHERE id_resena = ? AND id_usuario = ?");
        $stmt->bind_param("isii", $calificacion, $comentario, $id_resena, $id_usuario);
        $stmt->execute();
        $stmt->close();
        $destino('edit');
        break;

    case 'eliminar_cuenta':
        $pass_actual = post_str('pass_actual');
        if (!hash_equals($pass_actual, post_str('pass_repita'))) {
            volver('error=pass_mismatch');
        }
        if (verificar_contrasena_actual($conexion, $id_usuario, $pass_actual) === null) {
            volver('error=wrong_current_pass');
        }
        $stmt = $conexion->prepare("UPDATE usuarios SET eliminado = 1, version_sesion = version_sesion + 1 WHERE id_usuario = ?");
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $stmt->close();
        cerrar_sesion();
        header("Location: ../login.php?success=cuenta_eliminada");
        exit();

    default:
        volver();
}