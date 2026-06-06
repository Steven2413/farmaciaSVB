<?php

/**
 * Verifica si el usuario está autenticado
 * @param string $rol_requerido Rol requerido (opcional)
 * @return bool
 */
function verificarSesion($rol_requerido = null) {
    if (!isset($_SESSION)) {
        session_start();
    }
    
    if (!isset($_SESSION['id'])) {
        // Determinar ruta relativa según desde dónde se llama
        $ruta_base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
        header("Location: " . $ruta_base . "login.php");
        exit;
    }
    
    if ($rol_requerido && $_SESSION['rol'] != $rol_requerido) {
        $ruta_base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
        header("Location: " . $ruta_base . "login.php");
        exit;
    }
    
    return true;
}

/**
 * Valida y sube un archivo de imagen
 * @param array 
 * @param string 
 * @return string|false
 */
function subirImagen($archivo, $directorio) {
    if (empty($archivo['name'])) {
        return false;
    }
    
    // Validar tipo de archivo
    $tipos_permitidos = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $tipo_archivo = $archivo['type'];
    
    if (!in_array($tipo_archivo, $tipos_permitidos)) {
        return false;
    }
    
    // Crear directorio si no existe
    if (!file_exists($directorio)) {
        mkdir($directorio, 0777, true);
    }
    
    // Sanitizar nombre de archivo
    $nombre_archivo = preg_replace('/[^a-zA-Z0-9._-]/', '', $archivo['name']);
    $nombre_final = time() . "_" . $nombre_archivo;
    
    // Mover archivo
    if (move_uploaded_file($archivo['tmp_name'], $directorio . $nombre_final)) {
        return $nombre_final;
    }
    
    return false;
}

/**
 * Elimina un archivo de imagen
 * @param string
 * @return bool
 */
function eliminarImagen($ruta) {
    if (!empty($ruta) && file_exists($ruta)) {
        return unlink($ruta);
    }
    return false;
}

/**
 * Sanitiza entrada de texto
 * @param string
 * @return string
 */
function limpiarTexto($texto) {
    return trim(htmlspecialchars($texto, ENT_QUOTES, 'UTF-8'));
}

/**
 * Formatea precio
 * @param float 
 * @return string
 */
function formatearPrecio($precio) {
    return number_format($precio, 2);
}
