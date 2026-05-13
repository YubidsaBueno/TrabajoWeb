<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
protegerRuta();

$buscar = trim($_GET['buscar'] ?? '');

if ($buscar !== '') {
    $stmt = $pdo->prepare('SELECT * FROM Celular WHERE marca LIKE ? OR modelo LIKE ? ORDER BY id_celular DESC');
    $stmt->execute(['%' . $buscar . '%', '%' . $buscar . '%']);
} else {
    $stmt = $pdo->query('SELECT * FROM Celular ORDER BY id_celular DESC');
}
$celulares = $stmt->fetchAll();
?>
<?php if (isset($_SESSION['mensaje_compra'])): ?>
    <div class="alert alert-success"><?= limpiarTexto($_SESSION['mensaje_compra']) ?></div>
    <?php unset($_SESSION['mensaje_compra']); ?>
<?php endif; ?>

<section class="hero-tienda rounded-4 p-4 p-md-5 mb-4 text-white shadow">
    <h1 class="display-6 fw-bold">Celulares disponibles</h1>
    <p class="lead mb-0">Mira los productos con más claridad en tarjetas, con imágenes y videos.</p>
</section>

<form class="row g-2 mb-4" method="GET">
    <div class="col-md-10">
        <input type="text" name="buscar" class="form-control form-control-lg" placeholder="Buscar por marca o modelo" value="<?= limpiarTexto($buscar) ?>">
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-primary btn-lg">Buscar</button>
    </div>
</form>

<div class="row g-4">
    <?php if (empty($celulares)): ?>
        <div class="col-12">
            <div class="alert alert-info">Todavía no hay celulares registrados.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($celulares as $celular): ?>
        <?php
        $imagenes = obtenerArrayJson($celular['imagenes']);
        $videos = obtenerArrayJson($celular['videos']);
        $imgPrincipal = $imagenes[0] ?? '';
        ?>
        <div class="col-sm-6 col-lg-4">
            <div class="card producto-card h-100 shadow-sm border-0">
                <div class="producto-img-box">
                    <?php if ($imgPrincipal): ?>
                        <img src="<?= BASE_URL ?>uploads/imagenes/<?= limpiarTexto($imgPrincipal) ?>" class="card-img-top producto-img" alt="<?= limpiarTexto($celular['marca'] . ' ' . $celular['modelo']) ?>">
                    <?php else: ?>
                        <div class="sin-imagen">Sin imagen</div>
                    <?php endif; ?>
                    <?php if (count($videos) > 0): ?>
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">Tiene video</span>
                    <?php endif; ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fw-bold"><?= limpiarTexto($celular['marca']) ?> <?= limpiarTexto($celular['modelo']) ?></h5>
                    <p class="card-text text-muted flex-grow-1"><?= limpiarTexto(truncarTexto($celular['descripcion'] ?? '', 85)) ?></p>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="precio-card"><?= precioBs($celular['precio']) ?></span>
                        <span class="badge <?= (int)$celular['stock'] > 0 ? 'bg-success' : 'bg-secondary' ?>">Stock: <?= (int)$celular['stock'] ?></span>
                    </div>
                    <div class="d-grid gap-2">
                        <a href="<?= BASE_URL ?>detalle.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-primary">Ver más claro</a>
                        <?php if (esCliente()): ?>
                            <a href="<?= BASE_URL ?>agregar_carrito.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-outline-dark">Añadir al carrito</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
