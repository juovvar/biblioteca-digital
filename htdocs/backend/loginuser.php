<?php
require_once __DIR__ . '/../config/conexion.php';

function fallo_login(string $mensaje): void {
    $_SESSION['error_login'] = $mensaje;
    header("Location: ../login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}
// El formulario no se muestra con sesion iniciada; esto cubre envios directos al endpoint
if (isset($_SESSION['id_usuario'])) {
    header("Location: ../index.php");
    exit();
}
if (!csrf_valido()) {
    fallo_login("Petición no válida o expirada. Intenta nuevamente.");
}
$correo_bruto = post_str('correo');
$password_candidata = post_str('contrasena');
if (strpos($correo_bruto, '+') !== false) {
    fallo_login("No se permite el uso del carácter '+' en el correo electrónico");
}
// Truncado al tamano de la columna para que el registro de intentos no falle con entradas largas
$correo = mb_substr(normalizar_email($correo_bruto), 0, 100, 'UTF-8');

if (intentos_excedidos($conexion, 'login', $correo, LOGIN_MAX_IP, LOGIN_MAX_CORREO, LOGIN_VENTANA)) {
    fallo_login("Demasiados intentos fallidos. Espera 15 minutos e intenta de nuevo.");
}

$stmt = $conexion->prepare("SELECT id_usuario, nombre, contrasena, id_rol, eliminado, version_sesion FROM usuarios WHERE correo = ? LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// password_verify se ejecuta siempre para que el tiempo de respuesta no revele si el correo existe
$hash = $user['contrasena'] ?? HASH_FICTICIO;
$password_ok = password_verify($password_candidata, $hash);

if (!$user || !$password_ok || (int)$user['eliminado'] === 1) {
    registrar_intento($conexion, 'login', $correo);
    fallo_login("Correo o contraseña incorrectos");
}

limpiar_intentos($conexion, 'login', $correo);

// Actualiza hashes antiguos (p. ej. PASSWORD_BCRYPT con costo menor) de forma transparente
if (password_needs_rehash($user['contrasena'], PASSWORD_DEFAULT)) {
    $nuevo_hash = password_hash($password_candidata, PASSWORD_DEFAULT);
    $id_rehash = (int)$user['id_usuario'];
    $stmt = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?");
    $stmt->bind_param("si", $nuevo_hash, $id_rehash);
    $stmt->execute();
    $stmt->close();
}

session_regenerate_id(true);
$_SESSION['id_usuario']       = (int)$user['id_usuario'];
$_SESSION['nombre']           = $user['nombre'];
$_SESSION['id_rol']           = (int)$user['id_rol'];
$_SESSION['version_sesion']   = (int)$user['version_sesion'];
$_SESSION['ultima_actividad'] = time();
csrf_rotar();
header("Location: ../index.php");
exit();