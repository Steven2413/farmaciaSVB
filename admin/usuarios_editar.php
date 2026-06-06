<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion('admin');

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: usuarios.php");
    exit;
}

$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$u = $result->fetch_assoc();
$stmt->close();

if (!$u) {
    header("Location: usuarios.php");
    exit;
}

if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $rol = trim($_POST['rol']);

    if (!in_array($rol, ['admin', 'cliente'])) {
        $rol = 'cliente';
    }

    if (!empty($_POST['password'])) {
        $password = md5($_POST['password']);
        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, rol=?, password=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $usuario, $rol, $password, $id);
    } else {
        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, usuario=?, rol=? WHERE id=?");
        $stmt->bind_param("sssi", $nombre, $usuario, $rol, $id);
    }
    
    $stmt->execute();
    $stmt->close();

    header("Location: usuarios.php");
    exit;
}

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
    <div class="content-header">
        <h1>Editar Usuario</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form method="POST" class="card p-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($u['nombre']) ?>" required>

                <label>Usuario</label>
                <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($u['usuario']) ?>" required>

                <label>Contraseña (opcional)</label>
                <input type="password" name="password" class="form-control">

                <label>Rol</label>
                <select name="rol" class="form-control">
                    <option value="admin" <?= $u['rol']=="admin"?"selected":"" ?>>Administrador</option>
                    <option value="cliente" <?= $u['rol']=="cliente"?"selected":"" ?>>Cliente</option>
                </select>

                <button class="btn btn-svb mt-3">Guardar Cambios</button>
            </form>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

