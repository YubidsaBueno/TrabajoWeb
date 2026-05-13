<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
protegerCliente();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT id_celular, stock FROM Celular WHERE id_celular = ? LIMIT 1');
$stmt->execute([$id]);
$producto = $stmt->fetch();

if (!$producto || (int)$producto['stock'] <= 0) {
    redireccionar('productos.php');
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$actual = $_SESSION['carrito'][$id] ?? 0;
if ($actual < (int)$producto['stock']) {
    $_SESSION['carrito'][$id] = $actual + 1;
}

redireccionar('carrito.php');
?>
