<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion('admin'); // Solo el admin debería poder eliminar pedidos

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    // Primero eliminar los detalles del pedido
    $stmt1 = $conexion->prepare("DELETE FROM detalle_pedidos WHERE id_pedido = ?");
    $stmt1->bind_param("i", $id);
    $stmt1->execute();
    $stmt1->close();

    // Luego eliminar el pedido
    $stmt2 = $conexion->prepare("DELETE FROM pedidos WHERE id = ?");
    $stmt2->bind_param("i", $id);
    $stmt2->execute();
    $stmt2->close();
}

header("Location: pedidos.php?success=eliminado");
exit;
