<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: productos.php");
    exit;
}

$stmt = $conexion->prepare("SELECT imagen FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$p = $result->fetch_assoc();
$stmt->close();

if ($p && $p['imagen']) {
    eliminarImagen("../img/productos/" . $p['imagen']);
}

$stmt = $conexion->prepare("DELETE FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: productos.php");
exit;

