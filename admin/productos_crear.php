<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

// GUARDAR PRODUCTO
if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);

    // SUBIR IMAGEN
    $imagen = "";
    if (!empty($_FILES['imagen']['name'])) {
        $imagen = subirImagen($_FILES['imagen'], "../img/productos/");
        if (!$imagen) {
            $error = "Error al subir la imagen. Verifique el formato.";
        }
    }

    if (!isset($error)) {
        $stmt = $conexion->prepare("INSERT INTO productos(nombre, descripcion, precio, stock, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdis", $nombre, $descripcion, $precio, $stock, $imagen);
        $stmt->execute();
        $stmt->close();

        header("Location: productos.php");
        exit;
    }
}

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
  <div class="content-header">
    <h1>Nuevo Producto</h1>
  </div>

  <section class="content">
    <div class="container-fluid">
      <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form method="POST" enctype="multipart/form-data" class="card p-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" required>

        <label>Descripción</label>
        <textarea name="descripcion" class="form-control"></textarea>

        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" required>

        <label>Stock</label>
        <input type="number" name="stock" class="form-control" required>

        <label>Imagen</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">

        <button class="btn btn-svb mt-3">Guardar</button>
      </form>
    </div>
  </section>
</div>

<?php include "../plantilla/footer.php"; ?>

