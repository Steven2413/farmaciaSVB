<?php
session_start();
require_once "../config/conexion.php";
require_once "../config/functions.php";

verificarSesion();

include "../plantilla/header.php";
include "../plantilla/menu.php";
?>

<div class="content-wrapper">
    <section class="content">
        <div class="container-fluid text-center">
            <h1>Bienvenido <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>
            <p>Rol: <?php echo htmlspecialchars($_SESSION['rol']); ?></p>
        </div>
    </section>
</div>

<?php include "../plantilla/footer.php"; ?>

