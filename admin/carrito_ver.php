<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

include "../plantilla/header.php";
include "../plantilla/menu.php";

$carrito = $_SESSION['carrito'] ?? array();
$total = 0;
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Mi Carrito</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php if (empty($carrito)): ?>
                <div class="alert alert-info">
                    <p>Tu carrito está vacío.</p>
                </div>
            <?php else: ?>
                <div class="card">
                    <div class="card-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($carrito as $id => $cant): 
                                    $id_producto = intval($id);
                                    $cantidad = intval($cant);
                                    
                                    if ($id_producto > 0) {
                                        $stmt = $conexion->prepare("SELECT * FROM productos WHERE id=?");
                                        $stmt->bind_param("i", $id_producto);
                                        $stmt->execute();
                                        $result = $stmt->get_result();
                                        $producto = $result->fetch_assoc();
                                        $stmt->close();
                                        
                                        if ($producto) {
                                            $subtotal = $producto['precio'] * $cantidad;
                                            $total += $subtotal;
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($producto['nombre']) ?></td>
                                    <td>$<?= formatearPrecio($producto['precio']) ?></td>
                                    <td><?= $cantidad ?></td>
                                    <td>$<?= formatearPrecio($subtotal) ?></td>
                                    <td>
                                        <a href="carrito_quitar.php?id=<?= $id_producto ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('¿Quitar este producto del carrito?')">
                                            <i class="fas fa-trash"></i> Quitar
                                        </a>
                                    </td>
                                </tr>
                                <?php 
                                        }
                                    }
                                endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="mt-3 text-right">
                            <h3>Total: $<?= formatearPrecio($total) ?></h3>
                            <a href="pedido_finalizar.php" class="btn btn-svb btn-lg">
                                <i class="fas fa-check"></i> Finalizar Compra
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

