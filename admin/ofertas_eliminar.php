<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: ofertas.php");
    exit;
}

$stmt = $conexion->prepare("SELECT imagen FROM ofertas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$oferta = $result->fetch_assoc();
$stmt->close();

if ($oferta && $oferta['imagen']) {
    eliminarImagen("../img/ofertas/" . $oferta['imagen']);
}

$stmt = $conexion->prepare("DELETE FROM ofertas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: ofertas.php");
exit;

