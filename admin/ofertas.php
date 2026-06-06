<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

include "../plantilla/header.php";
include "../plantilla/menu.php";

$ofertas = $conexion->query("SELECT * FROM ofertas ORDER BY id DESC");
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Ofertas</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <a href="ofertas_crear.php" class="btn btn-svb mb-3">
                <i class="fas fa-plus"></i> Nueva Oferta
            </a>

            <div class="card">
                <div class="card-header bg-success text-white">Lista de Ofertas</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Imagen</th>
                                <th>Título</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($o = $ofertas->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $o['id'] ?></td>
                                <td>
                                    <?php if ($o['imagen']): ?>
                                    <img src="../img/ofertas/<?= htmlspecialchars($o['imagen']) ?>" width="80" alt="<?= htmlspecialchars($o['titulo']) ?>">
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($o['titulo']) ?></td>
                                <td><?= $o['estado']==1 ? "Activa" : "Inactiva" ?></td>
                                <td>
                                    <a href="ofertas_editar.php?id=<?= $o['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="ofertas_eliminar.php?id=<?= $o['id'] ?>" 
                                       onclick="return confirm('¿Eliminar esta oferta?')"
                                       class="btn btn-danger btn-sm">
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

