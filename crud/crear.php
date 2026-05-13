<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/media.php';
protegerAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marca = trim($_POST['marca'] ?? '');
    $modelo = trim($_POST['modelo'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);

    if ($marca === '' || $modelo === '' || $precio <= 0 || $stock < 0) {
        $error = 'Completa correctamente todos los campos obligatorios.';
    } else {
        $imagenes = subirArchivosMultiples('imagenes', 'imagen');
        $videos = subirArchivosMultiples('videos', 'video');

        $stmt = $pdo->prepare('INSERT INTO Celular(marca, modelo, descripcion, precio, stock, imagenes, videos) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $marca,
            $modelo,
            $descripcion,
            $precio,
            $stock,
            json_encode($imagenes, JSON_UNESCAPED_UNICODE),
            json_encode($videos, JSON_UNESCAPED_UNICODE)
        ]);

        redireccionar('dashboard.php');
    }
}
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2">Añadir celular</h1>
    <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-outline-secondary">Volver</a>
</div>

<?php if ($error): ?><div class="alert alert-danger"><?= limpiarTexto($error) ?></div><?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data" class="validar-formulario">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Marca *</label>
                    <input type="text" name="marca" class="form-control" required placeholder="Samsung, Xiaomi, iPhone...">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Modelo *</label>
                    <input type="text" name="modelo" class="form-control" required placeholder="Galaxy S24, Redmi Note...">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Precio en Bs. *</label>
                    <input type="number" name="precio" class="form-control" step="0.01" min="0.01" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Stock *</label>
                    <input type="number" name="stock" class="form-control" min="0" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="4" placeholder="RAM, almacenamiento, cámara, batería, estado, color..."></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Imágenes del celular</label>
                    <input type="file" name="imagenes[]" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif" multiple>
                    <div class="form-text">Puedes subir varias imágenes.</div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Videos del celular</label>
                    <input type="file" name="videos[]" class="form-control" accept="video/mp4,video/webm,video/ogg" multiple>
                    <div class="form-text">Puedes subir varios videos.</div>
                </div>
            </div>
            <div class="mt-4 d-grid d-md-flex gap-2">
                <button type="submit" class="btn btn-success">Guardar celular</button>
                <a href="<?= BASE_URL ?>dashboard.php" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
