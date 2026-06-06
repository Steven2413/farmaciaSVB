<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

include "../plantilla/header.php";
include "../plantilla/menu.php";

// Obtener productos
$productos = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
?>

<div class="content-wrapper">
  <div class="content-header">
    <h1>Productos</h1>
  </div>

  <section class="content">
    <div class="container-fluid">
      <a href="productos_crear.php" class="btn btn-svb mb-3">
        <i class="fas fa-plus"></i> Nuevo Producto
      </a>

      <div class="card">
        <div class="card-header bg-success text-white">
          Lista de Productos
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
              </tr>
            </thead>

            <tbody>
              <?php while ($p = $productos->fetch_assoc()) { ?>
                <tr>
                  <td><?= $p['id'] ?></td>
                  <td>
                    <img src="../img/productos/<?= htmlspecialchars($p['imagen']) ?>" 
                         width="60" style="border-radius:6px;" alt="<?= htmlspecialchars($p['nombre']) ?>">
                  </td>
                  <td><?= htmlspecialchars($p['nombre']) ?></td>
                  <td>$<?= formatearPrecio($p['precio']) ?></td>
                  <td><?= $p['stock'] ?></td>
                  <td>
                    <a href="productos_editar.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-sm">
                      <i class="fas fa-edit"></i>
                    </a>
                    <a href="productos_eliminar.php?id=<?= $p['id'] ?>" 
                       class="btn btn-danger btn-sm" 
                       onclick="return confirm('¿Seguro de eliminar este producto?');">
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

