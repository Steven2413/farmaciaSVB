<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion('admin');

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: usuarios.php");
    exit;
}

if ($id == $_SESSION['id']) {
    header("Location: usuarios.php?error=no_auto_eliminar");
    exit;
}

$stmt = $conexion->prepare("DELETE FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: usuarios.php");
exit;

