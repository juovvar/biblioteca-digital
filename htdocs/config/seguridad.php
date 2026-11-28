<?php
// Politicas centralizadas para no repetir valores en cada script
const SESION_INACTIVIDAD  = 1800;
const LOGIN_MAX_IP        = 20;
const LOGIN_MAX_CORREO    = 5;
const LOGIN_VENTANA       = 900;
const REGISTRO_MAX_IP     = 5;
const REGISTRO_VENTANA    = 3600;
const REAUTH_MAX_USUARIO  = 5;
const REAUTH_VENTANA      = 900;
const RESENA_MAX_LONGITUD = 1000;
const AVATAR_MAX_BYTES    = 2097152;
const AVATAR_MAX_LADO     = 2000;
const AVATAR_LADO_FINAL   = 400;
const AVATAR_DEFECTO      = 'assets/images/usuario.webp';
// Limites desactivados en local para pruebas; en produccion siempre activos aunque se olvide cambiarlo
//define('LIMITES_ACTIVOS', !ES_LOCAL);
// Hash bcrypt sin contrasena real: iguala el tiempo de respuesta cuando el correo no existe
const HASH_FICTICIO = '$2y$10$Mo7R4M6v.HunagJN1uMNoOFZEtGxvmsoHm19W0AfRe5k7/8./Gvrm';

function manejar_excepcion(Throwable $e): void {
    error_log('[biblioteca] ' . get_class($e) . ': ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
    }
    echo 'Ocurrió un error interno. Por favor, intenta más tarde.';
    exit(1);
}

function iniciar_sesion_segura(): void {
    if (session_status() !== PHP_SESSION_NONE) {
        return;
    }
    // strict_mode rechaza IDs de sesion no generados por el servidor (session fixation)
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => !ES_LOCAL,
        //'secure'   => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Vacia la sesion pero conserva una nueva para tokens CSRF y mensajes
function reiniciar_sesion(): void {
    $_SESSION = [];
    session_regenerate_id(true);
}

// Cierre completo: destruye datos en servidor y expira la cookie en el navegador
function cerrar_sesion(): void {
    $_SESSION = [];
    if (session_status() === PHP_SESSION_ACTIVE) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires'  => time() - 42000,
            'path'     => $p['path'],
            'domain'   => $p['domain'],
            'secure'   => $p['secure'],
            'httponly' => $p['httponly'],
            'samesite' => $p['samesite'] ?? 'Lax'
        ]);
        session_destroy();
    }
}

// Se ejecuta en cada peticion: inactividad, cuenta eliminada y sesiones invalidadas por cambio de credenciales
function validar_sesion(mysqli $conexion): void {
    if (!isset($_SESSION['id_usuario'])) {
        return;
    }
    $ahora = time();
    if (isset($_SESSION['ultima_actividad']) && ($ahora - (int)$_SESSION['ultima_actividad']) > SESION_INACTIVIDAD) {
        reiniciar_sesion();
        return;
    }
    $id = (int)$_SESSION['id_usuario'];
    $stmt = $conexion->prepare("SELECT eliminado, version_sesion FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $fila = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$fila || (int)$fila['eliminado'] === 1 || (int)$fila['version_sesion'] !== (int)($_SESSION['version_sesion'] ?? -1)) {
        reiniciar_sesion();
        return;
    }
    $_SESSION['ultima_actividad'] = $ahora;
}

function requerir_login(): void {
    if (!isset($_SESSION['id_usuario'])) {
        header('Location: ' . base_url . 'login.php');
        exit();
    }
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_campo(): string {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

function csrf_valido(): bool {
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_rotar(): void {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Evita TypeError cuando se envian arrays (campo[]=x) en lugar de cadenas
function post_str(string $clave): string {
    $valor = $_POST[$clave] ?? '';
    return is_string($valor) ? $valor : '';
}

function normalizar_email(string $email): string {
    $email = strtolower(trim($email));
    $partes = explode('@', $email);
    if (count($partes) !== 2) {
        return $email;
    }
    [$usuario, $dominio] = $partes;
    if ($dominio === 'gmail.com' || $dominio === 'googlemail.com') {
        $usuario = str_replace('.', '', $usuario);
    }
    return $usuario . '@' . $dominio;
}

function validar_nombre(string $nombre): ?string {
    $nombre = preg_replace('/\s+/u', ' ', trim($nombre));
    if ($nombre === null || !preg_match('/^[\p{L}\p{N} ._-]{3,50}$/u', $nombre)) {
        return null;
    }
    return $nombre;
}

function validar_calificacion($valor): ?int {
    $r = filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
    return $r === false ? null : $r;
}

function validar_comentario(string $texto): ?string {
    $texto = trim($texto);
    if (!mb_check_encoding($texto, 'UTF-8')) {
        return null;
    }
    $largo = mb_strlen($texto, 'UTF-8');
    return ($largo < 1 || $largo > RESENA_MAX_LONGITUD) ? null : $texto;
}

function contrasena_valida(string $p): bool {
    $largo = strlen($p);
    return $largo >= 12 && $largo <= 64
        && preg_match('/[A-Z]/', $p) && preg_match('/[a-z]/', $p)
        && preg_match('/[0-9]/', $p) && preg_match('/[\W_]/', $p);
}

// Solo REMOTE_ADDR: las cabeceras X-Forwarded-For las controla el cliente
function ip_cliente(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function intentos_excedidos(mysqli $c, string $accion, ?string $identificador, int $max_ip, int $max_id, int $ventana): bool {
    //
    /*
    if (!LIMITES_ACTIVOS) {
        return false;
    }
    */    
    //
    $ip = ip_cliente();
    $stmt = $c->prepare("SELECT COUNT(*) FROM intentos_acceso WHERE accion = ? AND ip = ? AND fecha > (NOW() - INTERVAL ? SECOND)");
    $stmt->bind_param("ssi", $accion, $ip, $ventana);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_row()[0];
    $stmt->close();
    if ($total >= $max_ip) {
        return true;
    }
    if ($identificador === null || $max_id <= 0) {
        return false;
    }
    $stmt = $c->prepare("SELECT COUNT(*) FROM intentos_acceso WHERE accion = ? AND identificador = ? AND fecha > (NOW() - INTERVAL ? SECOND)");
    $stmt->bind_param("ssi", $accion, $identificador, $ventana);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_row()[0];
    $stmt->close();
    return $total >= $max_id;
}

function registrar_intento(mysqli $c, string $accion, ?string $identificador): void {
    $ip = ip_cliente();
    $stmt = $c->prepare("INSERT INTO intentos_acceso (accion, ip, identificador) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $accion, $ip, $identificador);
    $stmt->execute();
    $stmt->close();
    // Purga ocasional para que la tabla no crezca indefinidamente
    if (random_int(1, 50) === 1) {
        $c->query("DELETE FROM intentos_acceso WHERE fecha < (NOW() - INTERVAL 1 DAY)");
    }
}

function limpiar_intentos(mysqli $c, string $accion, string $identificador): void {
    $stmt = $c->prepare("DELETE FROM intentos_acceso WHERE accion = ? AND identificador = ?");
    $stmt->bind_param("ss", $accion, $identificador);
    $stmt->execute();
    $stmt->close();
}