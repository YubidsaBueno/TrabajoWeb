<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
protegerAdmin();

$buscar = trim($_GET['buscar'] ?? '');

if ($buscar !== '') {
    $stmt = $pdo->prepare('SELECT * FROM Celular WHERE marca LIKE ? OR modelo LIKE ? ORDER BY id_celular DESC');
    $stmt->execute(['%' . $buscar . '%', '%' . $buscar . '%']);
} else {
    $stmt = $pdo->query('SELECT * FROM Celular ORDER BY id_celular DESC');
}
$celulares = $stmt->fetchAll();
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Panel del administrador</h1>
        <p class="text-muted mb-0">Puedes añadir, editar y eliminar todos los celulares.</p>
    </div>
    <a href="<?= BASE_URL ?>crud/crear.php" class="btn btn-success">+ Añadir celular</a>
</div>

<form class="row g-2 mb-4" method="GET">
    <div class="col-md-10">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar por marca o modelo" value="<?= limpiarTexto($buscar) ?>">
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-primary">Buscar</button>
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Videos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($celulares)): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">No hay celulares registrados.</td></tr>
            <?php endif; ?>

            <?php foreach ($celulares as $celular): ?>
                <?php
                $imagenes = obtenerArrayJson($celular['imagenes']);
                $videos = obtenerArrayJson($celular['videos']);
                $imgPrincipal = $imagenes[0] ?? '';
                ?>
                <tr>
                    <td><?= (int)$celular['id_celular'] ?></td>
                    <td>
                        <?php if ($imgPrincipal): ?>
                            <img src="<?= BASE_URL ?>uploads/imagenes/<?= limpiarTexto($imgPrincipal) ?>" class="miniatura-admin" alt="Imagen celular">
                        <?php else: ?>
                            <span class="badge bg-secondary">Sin imagen</span>
                        <?php endif; ?>
                    </td>
                    <td><?= limpiarTexto($celular['marca']) ?></td>
                    <td><?= limpiarTexto($celular['modelo']) ?></td>
                    <td><?= precioBs($celular['precio']) ?></td>
                    <td><?= (int)$celular['stock'] ?></td>
                    <td><?= count($videos) ?> video(s)</td>
                    <td class="acciones-tabla">
                        <a href="<?= BASE_URL ?>detalle.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-info btn-sm">Ver</a>
                        <a href="<?= BASE_URL ?>crud/editar.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="<?= BASE_URL ?>crud/eliminar.php?id=<?= (int)$celular['id_celular'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que quieres eliminar este celular?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
