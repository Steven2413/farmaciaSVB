<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion('admin');

include "../plantilla/header.php";
include "../plantilla/menu.php";

$usuarios = $conexion->query("SELECT * FROM usuarios ORDER BY id DESC");
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Usuarios</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <a href="usuarios_crear.php" class="btn btn-svb mb-3">
                <i class="fas fa-user-plus"></i> Nuevo Usuario
            </a>

            <div class="card">
                <div class="card-header bg-primary text-white">Lista de Usuarios</div>
                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Usuario</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($u = $usuarios->fetch_assoc()) { ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= htmlspecialchars($u['nombre']) ?></td>
                                <td><?= htmlspecialchars($u['usuario']) ?></td>
                                <td><?= htmlspecialchars($u['rol']) ?></td>
                                <td><?= $u['estado'] == 1 ? "Activo" : "Inactivo" ?></td>
                                <td>
                                    <a href="usuarios_editar.php?id=<?= $u['id'] ?>" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="usuarios_eliminar.php?id=<?= $u['id'] ?>" 
                                       onclick="return confirm('¿Eliminar este usuario?')"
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

