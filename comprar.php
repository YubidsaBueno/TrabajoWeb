<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/helpers.php';
protegerCliente();

$carrito = $_SESSION['carrito'] ?? [];
if (empty($carrito)) {
    redireccionar('carrito.php');
}

$ids = array_keys($carrito);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM Celular WHERE id_celular IN ($placeholders)");
$stmt->execute($ids);
$productos = $stmt->fetchAll();

$total = 0;
$pdo->beginTransaction();
try {
    foreach ($productos as $producto) {
        $id = (int)$producto['id_celular'];
        $cantidad = (int)($carrito[$id] ?? 0);
        if ($cantidad <= 0) {
            continue;
        }
        if ($cantidad > (int)$producto['stock']) {
            throw new Exception('No hay suficiente stock para ' . $producto['marca'] . ' ' . $producto['modelo']);
        }
        $total += $cantidad * (float)$producto['precio'];

        $stmtUpdate = $pdo->prepare('UPDATE Celular SET stock = stock - ? WHERE id_celular = ?');
        $stmtUpdate->execute([$cantidad, $id]);
    }

    $stmtVenta = $pdo->prepare('INSERT INTO Venta(id_usuario, fecha, total) VALUES (?, NOW(), ?)');
    $stmtVenta->execute([$_SESSION['id_usuario'], $total]);

    $pdo->commit();
    unset($_SESSION['carrito']);
    $_SESSION['mensaje_compra'] = 'Compra registrada correctamente. Total: ' . precioBs($total);
    redireccionar('productos.php');
} catch (Exception $e) {
    $pdo->rollBack();
    $_SESSION['error_compra'] = $e->getMessage();
    redireccionar('carrito.php');
}
?>
