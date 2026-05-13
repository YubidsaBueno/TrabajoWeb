<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (estaLogueado()) {
    redireccionar(esAdmin() ? 'dashboard.php' : 'productos.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM Usuario WHERE correo = ? LIMIT 1');
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario['contraseña'])) {
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['correo'] = $usuario['correo'];
        $_SESSION['rol'] = $usuario['rol'];

        redireccionar($usuario['rol'] === 'admin' ? 'dashboard.php' : 'productos.php');
    } else {
        $error = 'Correo o contraseña incorrectos.';
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h1 class="h3 text-center mb-4">Iniciar sesión</h1>

                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= limpiarTexto($error) ?></div>
                <?php endif; ?>

                <form method="POST" class="validar-formulario">
                    <div class="mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" required placeholder="ejemplo@gmail.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" required placeholder="Tu contraseña">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                </form>

                <div class="text-center mt-3">
                    <a href="register.php">Crear cuenta de cliente</a>
                </div>
                <hr>
                <div class="alert alert-info mb-0 small">
                    <strong>Admin de prueba:</strong><br>
                    Correo: mapache@gmail.com<br>
                    Contraseña: mapache3000
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
