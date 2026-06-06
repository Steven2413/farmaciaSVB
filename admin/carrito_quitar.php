<?php
session_start();

$id = intval($_GET['id'] ?? 0);
if($id > 0 && isset($_SESSION['carrito'][$id])) {
    unset($_SESSION['carrito'][$id]);
}

header("Location: carrito_ver.php");
exit;

