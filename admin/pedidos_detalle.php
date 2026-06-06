<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

$id_pedido = intval($_GET['id'] ?? 0);
if ($id_pedido <= 0) {
    header("Location: pedidos.php");
    exit;
}

// Obtener datos del pedido
$stmt = $conexion->prepare("
    SELECT p.id, p.fecha, p.total, u.nombre AS usuario 
    FROM pedidos p 
    INNER JOIN usuarios u ON p.id_usuario = u.id 
    WHERE p.id = ?
");
$stmt->bind_param("i", $id_pedido);
$stmt->execute();
$result_pedido = $stmt->get_result();
$pedido = $result_pedido->fetch_assoc();
$stmt->close();

if (!$pedido) {
    header("Location: pedidos.php");
    exit;
}

// Obtener detalles del pedido
$stmt_detalles = $conexion->prepare("
    SELECT dp.cantidad, dp.precio, pr.nombre 
    FROM detalle_pedidos dp 
    INNER JOIN productos pr ON dp.id_producto = pr.id 
    WHERE dp.id_pedido = ?
");
$stmt_detalles->bind_param("i", $id_pedido);
$stmt_detalles->execute();
$detalles = $stmt_detalles->get_result();
$stmt_detalles->close();

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Detalle del Pedido #<?= $pedido['id'] ?></h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <a href="pedidos.php" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Volver a Pedidos
            </a>

            <div class="card">
                <div class="card-header bg-info text-white">
                    <strong>Usuario:</strong> <?= htmlspecialchars($pedido['usuario']) ?> | 
                    <strong>Fecha:</strong> <?= $pedido['fecha'] ?>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Precio Unitario</th>
                                <th>Cantidad</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total_calculado = 0;
                            while ($d = $detalles->fetch_assoc()) { 
                                $subtotal = $d['precio'] * $d['cantidad'];
                                $total_calculado += $subtotal;
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($d['nombre']) ?></td>
                                    <td>$<?= formatearPrecio($d['precio']) ?></td>
                                    <td><?= $d['cantidad'] ?></td>
                                    <td>$<?= formatearPrecio($subtotal) ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-right">Total:</th>
                                <th>$<?= formatearPrecio($pedido['total']) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>
