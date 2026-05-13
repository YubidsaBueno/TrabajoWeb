<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (estaLogueado()) {
    redireccionar(esAdmin() ? 'dashboard.php' : 'productos.php');
}

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if ($nombre === '' || $correo === '' || $password === '') {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo no es válido.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener mínimo 6 caracteres.';
    } elseif ($password !== $confirmar) {
        $error = 'Las contraseñas no coinciden.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO Usuario(nombre, correo, contraseña, rol) VALUES (?, ?, ?, "cliente")');
            $stmt->execute([$nombre, $correo, $hash]);
            $exito = 'Registro exitoso. Ya puedes iniciar sesión.';
        } catch (PDOException $e) {
            $error = 'No se pudo registrar. Puede que el correo ya exista.';
        }
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h1 class="h3 text-center mb-4">Registro de cliente</h1>

                <?php if ($error): ?><div class="alert alert-danger"><?= limpiarTexto($error) ?></div><?php endif; ?>
                <?php if ($exito): ?><div class="alert alert-success"><?= limpiarTexto($exito) ?> <a href="index.php">Ir al login</a></div><?php endif; ?>

                <form method="POST" class="validar-formulario">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" minlength="6" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirmar contraseña</label>
                        <input type="password" name="confirmar" class="form-control" minlength="6" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Registrarme</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
