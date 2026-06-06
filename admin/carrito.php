<?php
session_start();

if(!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

$id_producto = intval($_GET['id'] ?? 0);
$cantidad = intval($_GET['cantidad'] ?? 1);

if($id_producto > 0) {
    if(isset($_SESSION['carrito'][$id_producto])) {
        $_SESSION['carrito'][$id_producto] += $cantidad;
    } else {
        $_SESSION['carrito'][$id_producto] = $cantidad;
    }
}

header("Location: carrito_ver.php");
exit;

