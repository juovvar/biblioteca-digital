<?php
require_once __DIR__ . '/../config/conexion.php';
requerir_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../cuenta.php");
    exit();
}
if (!csrf_valido()) {
    header("Location: ../cuenta.php?error=invalid_token");
    exit();
}
$id_resena = filter_var($_POST['id_resena'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id_resena === false) {
    header("Location: ../cuenta.php?error=invalid_id");
    exit();
}
$id_usuario = (int)$_SESSION['id_usuario'];
// El filtro por id_usuario impide borrar resenas ajenas
$stmt = $conexion->prepare("DELETE FROM resenas WHERE id_resena = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_resena, $id_usuario);
$stmt->execute();
$borradas = $stmt->affected_rows;
$stmt->close();
header("Location: ../cuenta.php?" . ($borradas > 0 ? "success=deleted" : "error=no_permission"));
exit();