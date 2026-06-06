<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

// OBTENER PRODUCTO
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: productos.php");
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM productos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$p = $result->fetch_assoc();
$stmt->close();

if (!$p) {
    header("Location: productos.php");
    exit;
}

// GUARDAR CAMBIOS
if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $imagen = $p['imagen'];

    // NUEVA IMAGEN
    if (!empty($_FILES['imagen']['name'])) {
        $imagenNueva = subirImagen($_FILES['imagen'], "../img/productos/");
        if ($imagenNueva) {
            eliminarImagen("../img/productos/" . $p['imagen']);
            $imagen = $imagenNueva;
        }
    }

    $stmt = $conexion->prepare("UPDATE productos SET nombre=?, descripcion=?, precio=?, stock=?, imagen=? WHERE id=?");
    $stmt->bind_param("ssdisi", $nombre, $descripcion, $precio, $stock, $imagen, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: productos.php");
    exit;
}

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
  <div class="content-header">
    <h1>Editar Producto</h1>
  </div>

  <section class="content">
    <div class="container-fluid">
      <form method="POST" enctype="multipart/form-data" class="card p-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($p['nombre']) ?>" required>

        <label>Descripción</label>
        <textarea name="descripcion" class="form-control"><?= htmlspecialchars($p['descripcion']) ?></textarea>

        <label>Precio</label>
        <input type="number" step="0.01" name="precio" class="form-control" value="<?= $p['precio'] ?>" required>

        <label>Stock</label>
        <input type="number" name="stock" class="form-control" value="<?= $p['stock'] ?>" required>

        <?php if ($p['imagen']): ?>
        <label>Imagen Actual</label><br>
        <img src="../img/productos/<?= htmlspecialchars($p['imagen']) ?>" width="120" class="mb-2"><br>
        <?php endif; ?>

        <label>Subir Nueva Imagen</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">

        <button class="btn btn-svb mt-3">Guardar Cambios</button>
      </form>
    </div>
  </section>
</div>

<?php include "../plantilla/footer.php"; ?>

