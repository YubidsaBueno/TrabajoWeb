<?php
if (!ob_get_level()) {
    ob_start();
}
// Configuración principal del proyecto para XAMPP.
// Si usas XAMPP, coloca esta carpeta dentro de htdocs.
define('DB_HOST', 'localhost');
define('DB_NAME', 'tienda_celulares');
define('DB_USER', 'root');
define('DB_PASS', '');

// Detecta automáticamente el nombre de la carpeta del proyecto.
$scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/');
$partesRuta = explode('/', trim($scriptName, '/'));
$carpetaProyecto = $partesRuta[0] ?? '';
define('BASE_URL', $carpetaProyecto !== '' ? '/' . $carpetaProyecto . '/' : '/');

define('UPLOAD_IMG_DIR', __DIR__ . '/../uploads/imagenes/');
define('UPLOAD_VIDEO_DIR', __DIR__ . '/../uploads/videos/');
?>
