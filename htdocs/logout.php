<?php
require_once __DIR__ . '/config/conexion.php';
// Solo POST con token: un enlace o imagen externa ya no puede cerrar la sesion del usuario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valido()) {
    cerrar_sesion();
}
header("Location: " . base_url . "index.php");
exit();