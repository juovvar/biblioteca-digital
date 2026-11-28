<?php
require_once __DIR__ . '/../config/conexion.php';
requerir_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}
$id_libro = filter_var($_POST['id_libro'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id_libro === false) {
    header("Location: ../index.php");
    exit();
}
$destino = "../libros.php?id=" . $id_libro . "&status=";

if (!csrf_valido()) {
    header("Location: " . $destino . "invalid_token");
    exit();
}
$calificacion = validar_calificacion($_POST['rating'] ?? null);
if ($calificacion === null) {
    header("Location: " . $destino . "invalid_rating");
    exit();
}
$comentario = validar_comentario(post_str('comentario'));
if ($comentario === null) {
    header("Location: " . $destino . "invalid_comment");
    exit();
}
$id_usuario = (int)$_SESSION['id_usuario'];

$stmt = $conexion->prepare("SELECT 1 FROM libros WHERE id_libro = ? LIMIT 1");
$stmt->bind_param("i", $id_libro);
$stmt->execute();
$libro_existe = $stmt->get_result()->num_rows > 0;
$stmt->close();
if (!$libro_existe) {
    header("Location: ../index.php");
    exit();
}

// La restriccion ya no depende solo de la interfaz; el indice UNIQUE cubre peticiones simultaneas
$stmt = $conexion->prepare("SELECT 1 FROM resenas WHERE id_libro = ? AND id_usuario = ? LIMIT 1");
$stmt->bind_param("ii", $id_libro, $id_usuario);
$stmt->execute();
$duplicada = $stmt->get_result()->num_rows > 0;
$stmt->close();
if ($duplicada) {
    header("Location: " . $destino . "duplicate");
    exit();
}

try {
    $stmt = $conexion->prepare("INSERT INTO resenas (id_libro, id_usuario, calificacion, comentario) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiis", $id_libro, $id_usuario, $calificacion, $comentario);
    $stmt->execute();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {
        header("Location: " . $destino . "duplicate");
        exit();
    }
    throw $e;
}
header("Location: " . $destino . "success");
exit();