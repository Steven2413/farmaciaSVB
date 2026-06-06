<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

$usuario_id = $_SESSION['id'];
$carrito = $_SESSION['carrito'] ?? array();

if(empty($carrito)) {
    header("Location: carrito_ver.php?error=carrito_vacio");
    exit;
}

// Calcular total
$total = 0;
$productos_data = [];

foreach($carrito as $id => $cant) {
    $id_producto = intval($id);
    $cantidad = intval($cant);
    
    if ($id_producto > 0 && $cantidad > 0) {
        $stmt = $conexion->prepare("SELECT * FROM productos WHERE id=?");
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $result = $stmt->get_result();
        $producto = $result->fetch_assoc();
        $stmt->close();
        
        if ($producto && $producto['stock'] >= $cantidad) {
            $productos_data[] = [
                'id' => $id_producto,
                'cantidad' => $cantidad,
                'precio' => $producto['precio']
            ];
            $total += $producto['precio'] * $cantidad;
        }
    }
}

if (empty($productos_data)) {
    header("Location: carrito_ver.php?error=carrito_vacio");
    exit;
}

// Insertar pedido
$stmt = $conexion->prepare("INSERT INTO pedidos (id_usuario, total) VALUES (?, ?)");
$stmt->bind_param("id", $usuario_id, $total);
$stmt->execute();
$id_pedido = $conexion->insert_id;
$stmt->close();

// Insertar detalle pedidos
$stmt = $conexion->prepare("INSERT INTO detalle_pedidos (id_pedido, id_producto, cantidad, precio) VALUES (?, ?, ?, ?)");
foreach($productos_data as $item) {
    $stmt->bind_param("iiid", $id_pedido, $item['id'], $item['cantidad'], $item['precio']);
    $stmt->execute();
    
    // Actualizar stock
    $stmt_stock = $conexion->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
    $stmt_stock->bind_param("ii", $item['cantidad'], $item['id']);
    $stmt_stock->execute();
    $stmt_stock->close();
}
$stmt->close();

// Vaciar carrito
unset($_SESSION['carrito']);

header("Location: pedidos.php?success=1");
exit;

