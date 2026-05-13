<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
protegerCliente();

if (isset($_GET['quitar'])) {
    $quitar = (int)$_GET['quitar'];
    unset($_SESSION['carrito'][$quitar]);
    redireccionar('carrito.php');
}

$carrito = $_SESSION['carrito'] ?? [];
$productos = [];
$total = 0;

if (!empty($carrito)) {
    $ids = array_keys($carrito);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM Celular WHERE id_celular IN ($placeholders)");
    $stmt->execute($ids);
    $productos = $stmt->fetchAll();
}
?>
<h1 class="h2 mb-4">Mi carrito</h1>

<?php if (isset($_SESSION['error_compra'])): ?>
    <div class="alert alert-danger"><?= limpiarTexto($_SESSION['error_compra']) ?></div>
    <?php unset($_SESSION['error_compra']); ?>
<?php endif; ?>

<?php if (empty($productos)): ?>
    <div class="alert alert-info">Tu carrito está vacío.</div>
    <a href="productos.php" class="btn btn-primary">Ver productos</a>
<?php else: ?>
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive">
            <table class="table align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($productos as $producto): ?>
                    <?php
                    $cantidad = (int)($carrito[$producto['id_celular']] ?? 1);
                    $subtotal = $cantidad * (float)$producto['precio'];
                    $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= limpiarTexto($producto['marca']) ?> <?= limpiarTexto($producto['modelo']) ?></td>
                        <td><?= $cantidad ?></td>
                        <td><?= precioBs($producto['precio']) ?></td>
                        <td><?= precioBs($subtotal) ?></td>
                        <td><a href="carrito.php?quitar=<?= (int)$producto['id_celular'] ?>" class="btn btn-outline-danger btn-sm">Quitar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th><?= precioBs($total) ?></th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <div class="d-flex gap-2 mt-3">
        <a href="productos.php" class="btn btn-outline-secondary">Seguir viendo</a>
        <a href="comprar.php" class="btn btn-success" onclick="return confirm('¿Confirmar compra?')">Confirmar compra</a>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
