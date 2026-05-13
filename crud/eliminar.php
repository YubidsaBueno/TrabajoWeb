<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/media.php';
protegerAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM Celular WHERE id_celular = ? LIMIT 1');
$stmt->execute([$id]);
$celular = $stmt->fetch();

if ($celular) {
    $imagenes = obtenerArrayJson($celular['imagenes']);
    $videos = obtenerArrayJson($celular['videos']);

    foreach ($imagenes as $img) {
        eliminarArchivoMedia($img, 'imagen');
    }
    foreach ($videos as $video) {
        eliminarArchivoMedia($video, 'video');
    }

    $stmtDelete = $pdo->prepare('DELETE FROM Celular WHERE id_celular = ?');
    $stmtDelete->execute([$id]);
}

redireccionar('dashboard.php');
?>
