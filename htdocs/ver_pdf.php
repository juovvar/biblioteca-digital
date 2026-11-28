<?php
require_once __DIR__ . '/config/conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    http_response_code(403);
    exit("Acceso denegado. Debes iniciar sesión para consultar este recurso.");
}
$libro = basename((string)($_GET['file'] ?? ''));
// Lista blanca de caracteres: evita comillas o bytes especiales en la cabecera Content-Disposition
if (!preg_match('/^[A-Za-z0-9_-]{1,100}\.pdf$/', $libro)) {
    http_response_code(404);
    exit("El archivo solicitado no existe o no está disponible.");
}
// Solo se entregan archivos asociados a un libro del catalogo
$stmt = $conexion->prepare("SELECT 1 FROM libros WHERE archivo_pdf = ? LIMIT 1");
$stmt->bind_param("s", $libro);
$stmt->execute();
$registrado = $stmt->get_result()->num_rows > 0;
$stmt->close();
$ruta_archivo = __DIR__ . '/assets/pdfs/' . $libro;
if (!$registrado || !is_file($ruta_archivo)) {
    http_response_code(404);
    exit("El archivo solicitado no existe o no está disponible.");
}
// Libera el bloqueo de sesion y el buffer para no cargar el PDF completo en memoria
session_write_close();
while (ob_get_level() > 0) {
    ob_end_clean();
}
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $libro . '"');
header('Content-Length: ' . filesize($ruta_archivo));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=0, must-revalidate');
readfile($ruta_archivo);
exit();