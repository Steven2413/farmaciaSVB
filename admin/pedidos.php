<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

include "../plantilla/header.php";
include "../plantilla/menu.php";

$pedidos = $conexion->query("
    SELECT p.id, u.nombre AS usuario, p.fecha, p.total
    FROM pedidos p
    INNER JOIN usuarios u ON p.id_usuario = u.id
    ORDER BY p.id DESC
");
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Pedidos</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header bg-success text-white">Lista de pedidos</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($p = $pedidos->fetch_assoc()){ ?>
                            <tr>
                                <td><?= $p['id'] ?></td>
                                <td><?= htmlspecialchars($p['usuario']) ?></td>
                                <td><?= $p['fecha'] ?></td>
                                <td>$<?= formatearPrecio($p['total']) ?></td>
                                <td>
                                    <a href="pedidos_detalle.php?id=<?= $p['id'] ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="pedidos_eliminar.php?id=<?= $p['id'] ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('¿Eliminar pedido?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

