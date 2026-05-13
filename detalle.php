<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
protegerRuta();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM Celular WHERE id_celular = ? LIMIT 1');
$stmt->execute([$id]);
$celular = $stmt->fetch();

if (!$celular) {
    echo '<div class="alert alert-danger">Producto no encontrado.</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$imagenes = obtenerArrayJson($celular['imagenes']);
$videos = obtenerArrayJson($celular['videos']);
?>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <?php if (!empty($imagenes)): ?>
                    <div id="carouselProducto" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner rounded-3 bg-light">
                            <?php foreach ($imagenes as $index => $img): ?>
                                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                    <img src="<?= BASE_URL ?>uploads/imagenes/<?= limpiarTexto($img) ?>" class="d-block w-100 detalle-img" alt="Imagen del producto">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (count($imagenes) > 1): ?>
                            <button class="carousel-control-prev" type="button" data-bs-target="#carouselProducto" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carouselProducto" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="sin-imagen grande">Sin imágenes</div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($videos)): ?>
            <h3 class="h5 mt-4">Videos del celular</h3>
            <div class="row g-3">
                <?php foreach ($videos as $video): ?>
                    <div class="col-md-6">
                        <video class="w-100 rounded-3 shadow-sm" controls>
                            <source src="<?= BASE_URL ?>uploads/videos/<?= limpiarTexto($video) ?>">
                            Tu navegador no soporta video.
                        </video>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0 sticky-detalle">
            <div class="card-body p-4">
                <h1 class="h2 fw-bold"><?= limpiarTexto($celular['marca']) ?> <?= limpiarTexto($celular['modelo']) ?></h1>
                <p class="precio-detalle my-3"><?= precioBs($celular['precio']) ?></p>
                <p><strong>Stock:</strong> <?= (int)$celular['stock'] ?></p>
                <p class="text-muted"><?= nl2br(limpiarTexto($celular['descripcion'] ?? 'Sin descripción.')) ?></p>

                <div class="d-grid gap-2 mt-4">
                    <?php if (esAdmin()): ?>
                        <a href="<?= BASE_URL ?>crud/editar.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-warning">Editar producto</a>
                        <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-outline-secondary">Volver al panel</a>
                    <?php else: ?>
                        <a href="<?= BASE_URL ?>agregar_carrito.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-dark">Añadir al carrito</a>
                        <a href="<?= BASE_URL ?>productos.php" class="btn btn-outline-secondary">Volver a productos</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
