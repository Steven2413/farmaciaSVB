<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

if ($_POST) {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $imagen = "";

    if (!empty($_FILES['imagen']['name'])) {
        $imagen = subirImagen($_FILES['imagen'], "../img/ofertas/");
        if (!$imagen) {
            $error = "Error al subir la imagen. Verifique el formato.";
        }
    }

    if (!isset($error)) {
        $stmt = $conexion->prepare("INSERT INTO ofertas(titulo, descripcion, imagen) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $titulo, $descripcion, $imagen);
        $stmt->execute();
        $stmt->close();

        header("Location: ofertas.php");
        exit;
    }
}

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Nueva Oferta</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="card p-3">
                <label>Título</label>
                <input type="text" name="titulo" class="form-control" required>

                <label>Descripción</label>
                <textarea name="descripcion" class="form-control"></textarea>

                <label>Imagen</label>
                <input type="file" name="imagen" class="form-control" accept="image/*" required>

                <button class="btn btn-svb mt-3">Guardar</button>
            </form>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

