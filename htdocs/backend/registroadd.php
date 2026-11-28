<?php
require_once __DIR__ . '/../config/conexion.php';

function error_registro(string $mensaje): void {
    $_SESSION['error_registro'] = $mensaje;
    header("Location: ../registro.php");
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
    error_registro("Petición no válida o expirada. Intenta nuevamente.");
}
if (intentos_excedidos($conexion, 'registro', null, REGISTRO_MAX_IP, 0, REGISTRO_VENTANA)) {
    error_registro("Demasiados intentos de registro. Intenta más tarde.");
}
// Cada envio cuenta para frenar la creacion masiva de cuentas
registrar_intento($conexion, 'registro', null);

$nombre = validar_nombre(post_str('nombre'));
if ($nombre === null) {
    error_registro("El nombre debe tener entre 3 y 50 caracteres (letras, números, espacios, punto, guion o guion bajo).");
}
$correo_bruto = post_str('correo');
if (strpos($correo_bruto, '+') !== false) {
    error_registro("No se permite el uso del carácter '+' en la dirección de correo electrónico");
}
$correo = normalizar_email($correo_bruto);
if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 100) {
    error_registro("El correo electrónico no es válido");
}
$password_ingresada   = post_str('contrasena');
$password_reingresada = post_str('contrasena2');
if (!contrasena_valida($password_ingresada)) {
    error_registro("La contraseña debe tener entre 12 y 64 caracteres e incluir mayúscula, minúscula, número y carácter especial");
}
if (!hash_equals($password_ingresada, $password_reingresada)) {
    error_registro("Las contraseñas no coinciden");
}

// Mensaje unico para correo existente o eliminado: no revela el estado de la cuenta
$mensaje_no_disponible = "No es posible registrar este correo electrónico. Si ya tienes una cuenta, inicia sesión.";

$stmt = $conexion->prepare("SELECT 1 FROM usuarios WHERE correo = ? LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$existe = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($existe) {
    error_registro($mensaje_no_disponible);
}

$password_hash = password_hash($password_ingresada, PASSWORD_DEFAULT);
$id_rol = 2;
try {
    $stmt = $conexion->prepare("INSERT INTO usuarios (id_rol, nombre, correo, contrasena) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $id_rol, $nombre, $correo, $password_hash);
    $stmt->execute();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    // Solo el duplicado del indice de correo es un conflicto de usuario; cualquier otro 1062
    // (p. ej. clave primaria sin AUTO_INCREMENT) es un error de esquema y debe llegar al log
    if ($e->getCode() === 1062 && strpos($e->getMessage(), "'correo'") !== false) {
        error_registro($mensaje_no_disponible);
    }
    throw $e;
}

csrf_rotar();
$_SESSION['exito_login'] = "Registro exitoso. Ya puedes iniciar sesión.";
header("Location: ../login.php");
exit();