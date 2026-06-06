<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: ofertas.php");
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM ofertas WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$oferta = $result->fetch_assoc();
$stmt->close();

if (!$oferta) {
    header("Location: ofertas.php");
    exit;
}

if ($_POST) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $estado = intval($_POST['estado']);

    if (!empty($_FILES['imagen']['name'])) {
        $imagenNueva = subirImagen($_FILES['imagen'], "../img/ofertas/");
        if ($imagenNueva) {
            eliminarImagen("../img/ofertas/" . $oferta['imagen']);
            $imagen = $imagenNueva;
            $stmt = $conexion->prepare("UPDATE ofertas SET titulo=?, descripcion=?, estado=?, imagen=? WHERE id=?");
            $stmt->bind_param("ssisi", $titulo, $descripcion, $estado, $imagen, $id);
        } else {
            $stmt = $conexion->prepare("UPDATE ofertas SET titulo=?, descripcion=?, estado=? WHERE id=?");
            $stmt->bind_param("ssii", $titulo, $descripcion, $estado, $id);
        }
    } else {
        $stmt = $conexion->prepare("UPDATE ofertas SET titulo=?, descripcion=?, estado=? WHERE id=?");
        $stmt->bind_param("ssii", $titulo, $descripcion, $estado, $id);
    }
    
    $stmt->execute();
    $stmt->close();

    header("Location: ofertas.php");
    exit;
}

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Editar Oferta</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form method="POST" enctype="multipart/form-data" class="card p-3">
                <label>Título</label>
                <input type="text" name="titulo" class="form-control" value="<?= htmlspecialchars($oferta['titulo']) ?>" required>

                <label>Descripción</label>
                <textarea name="descripcion" class="form-control"><?= htmlspecialchars($oferta['descripcion']) ?></textarea>

                <?php if ($oferta['imagen']): ?>
                <label>Imagen Actual</label><br>
                <img src="../img/ofertas/<?= htmlspecialchars($oferta['imagen']) ?>" width="200" class="mb-2"><br>
                <?php endif; ?>

                <label>Nueva Imagen (opcional)</label>
                <input type="file" name="imagen" class="form-control" accept="image/*">

                <label>Estado</label>
                <select name="estado" class="form-control">
                    <option value="1" <?= $oferta['estado']==1?"selected":"" ?>>Activa</option>
                    <option value="0" <?= $oferta['estado']==0?"selected":"" ?>>Inactiva</option>
                </select>

                <button class="btn btn-svb mt-3">Guardar Cambios</button>
            </form>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

