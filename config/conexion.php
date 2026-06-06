<?php

define('DB_SERVIDOR', 'localhost');
define('DB_USUARIO', 'root'); 
define('DB_CLAVE', ''); 
define('DB_NOMBRE', 'farmacia_svb');
define('DB_PUERTO', '3307');

$conexion = new mysqli(DB_SERVIDOR, DB_USUARIO, DB_CLAVE, DB_NOMBRE, DB_PUERTO);

// Configura
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("ERROR: No se pudo conectar a la base de datos. " . $conexion->connect_error);
}
?>