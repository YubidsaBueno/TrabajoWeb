<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/media.php';
protegerAdmin();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM Celular WHERE id_celular = ? LIMIT 1');
$stmt->execute([$id]);
$celular = $stmt->fetch();

if (!$celular) {
    echo '<div class="alert alert-danger">Celular no encontrado.</div>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

$error = '';
$imagenesActuales = obtenerArrayJson($celular['imagenes']);
$videosActuales = obtenerArrayJson($celular['videos']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    if ($marca === '' || $modelo === '' || $precio <= 0 || $stock < 0) {
        $error = 'Completa correctamente todos los campos obligatorios.';
    } else {
        $eliminarImagenes = $_POST['eliminar_imagenes'] ?? [];
        $eliminarVideos = $_POST['eliminar_videos'] ?? [];

        foreach ($eliminarImagenes as $img) {
            eliminarArchivoMedia($img, 'imagen');
        }
        foreach ($eliminarVideos as $video) {
            eliminarArchivoMedia($video, 'video');
        }

        $imagenesActualizadas = array_values(array_filter($imagenesActuales, function ($img) use ($eliminarImagenes) {
            return !in_array($img, $eliminarImagenes, true);
        }));

        $videosActualizados = array_values(array_filter($videosActuales, function ($video) use ($eliminarVideos) {
            return !in_array($video, $eliminarVideos, true);
        }));

        $nuevasImagenes = subirArchivosMultiples('imagenes', 'imagen');
        $nuevosVideos = subirArchivosMultiples('videos', 'video');

        $imagenesFinales = array_merge($imagenesActualizadas, $nuevasImagenes);
        $videosFinales = array_merge($videosActualizados, $nuevosVideos);

        $stmtUpdate = $pdo->prepare('UPDATE Celular SET marca = ?, modelo = ?, descripcion = ?, precio = ?, stock = ?, imagenes = ?, videos = ? WHERE id_celular = ?');
        $stmtUpdate->execute([
            $marca,
            $modelo,
            $descripcion,
            $precio,
            $stock,
            json_encode($imagenesFinales, JSON_UNESCAPED_UNICODE),
            json_encode($videosFinales, JSON_UNESCAPED_UNICODE),
            $id
        ]);

        redireccionar('dashboard.php');
    }
}
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Editar celular</h1>
    <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-outline-secondary">Volver</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= limpiarTexto($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data" class="validar-formulario">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Marca *</label>
                    <input type="text" name="marca" class="form-control" required value="<?= limpiarTexto($celular['marca']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Modelo *</label>
                    <input type="text" name="modelo" class="form-control" required value="<?= limpiarTexto($celular['modelo']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Precio en Bs. *</label>
                    <input type="number" name="precio" class="form-control" step="0.01" min="0.01" required value="<?= limpiarTexto($celular['precio']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control" min="0" required value="<?= (int)$celular['stock'] ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4"><?= limpiarTexto($celular['descripcion'] ?? '') ?></textarea>
                </div>
            </div>

            <hr class="my-4">
            <h2 class="h5">Imágenes actuales</h2>
            <?php if (empty($imagenesActuales)): ?>
                <p class="text-muted">No hay imágenes.</p>
            <?php else: ?>
                <div class="row g-3 mb-3">
                    <?php foreach ($imagenesActuales as $img): ?>
                        <div class="col-6 col-md-3">
                            <div class="card h-100">
                                <img src="<?= BASE_URL ?>uploads/imagenes/<?= limpiarTexto($img) ?>" class="card-img-top img-edit" alt="Imagen">
                                <div class="card-body p-2">
                                    <label class="form-check-label small">
                                        <input type="checkbox" name="eliminar_imagenes[]" value="<?= limpiarTexto($img) ?>" class="form-check-input">
                                        Eliminar
                                    </label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <label class="form-label">Añadir más imágenes</label>
            <input type="file" name="imagenes[]" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" multiple>

            <hr class="my-4">
            <h2 class="h5">Videos actuales</h2>
            <?php if (empty($videosActuales)): ?>
                <p class="text-muted">No hay videos.</p>
            <?php else: ?>
                <div class="row g-3 mb-3">
                    <?php foreach ($videosActuales as $video): ?>
                        <div class="col-md-4">
                            <div class="card h-100">
                                <video class="w-100" controls>
                                    <source src="<?= BASE_URL ?>uploads/videos/<?= limpiarTexto($video) ?>">
                                </video>
                                <div class="card-body p-2">
                                    <label class="form-check-label small">
                                        <input type="checkbox" name="eliminar_videos[]" value="<?= limpiarTexto($video) ?>" class="form-check-input">
                                        Eliminar
                                    </label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <label class="form-label">Añadir más videos</label>
            <input type="file" name="videos[]" class="form-control" accept="video/mp4,video/webm,video/ogg" multiple>

            <div class="mt-4 d-grid d-md-flex gap-2">
                <button type="submit" class="btn btn-warning">Actualizar celular</button>
                <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
