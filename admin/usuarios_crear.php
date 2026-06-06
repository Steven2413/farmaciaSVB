<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion('admin');

if ($_POST) {
    $nombre = trim($_POST['nombre']);
    $usuario = trim($_POST['usuario']);
    $password = md5($_POST['password']);
    $rol = trim($_POST['rol']);

    if (!in_array($rol, ['admin', 'cliente'])) {
        $rol = 'cliente';
    }

    $stmt = $conexion->prepare("INSERT INTO usuarios(nombre, usuario, password, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $usuario, $password, $rol);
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
        <h1>Nuevo Usuario</h1>
    </div>

    <section class="content">
        <div class="container-fluid">
            <form method="POST" class="card p-3">
                <label>Nombre</label>
                <input type="text" name="nombre" class="form-control" required>

                <label>Usuario</label>
                <input type="text" name="usuario" class="form-control" required>

                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required>

                <label>Rol</label>
                <select name="rol" class="form-control">
                    <option value="admin">Administrador</option>
                    <option value="cliente">Cliente</option>
                </select>

                <button class="btn btn-svb mt-3">Guardar</button>
            </form>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

