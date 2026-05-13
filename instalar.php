<?php
require_once __DIR__ . '/includes/config.php';

$mensaje = '';
$error = '';

try {
    // 1. Crear conexión sin seleccionar base de datos
    $pdoServer = new PDO(
        'mysql:host=' . DB_HOST . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // 2. Crear base de datos si no existe
    $pdoServer->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
    $pdoServer->exec("USE `" . DB_NAME . "`");

    // 3. Crear tabla Usuario
    $pdoServer->exec("CREATE TABLE IF NOT EXISTS Usuario (
        id_usuario INT AUTO_INCREMENT PRIMARY KEY,
        nombre VARCHAR(100) NOT NULL,
        correo VARCHAR(100) NOT NULL UNIQUE,
        contraseña VARCHAR(255) NOT NULL,
        rol ENUM('admin','cliente') NOT NULL DEFAULT 'cliente',
        fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 4. Crear tabla Celular con varias imágenes y videos en JSON
    $pdoServer->exec("CREATE TABLE IF NOT EXISTS Celular (
        id_celular INT AUTO_INCREMENT PRIMARY KEY,
        marca VARCHAR(80) NOT NULL,
        modelo VARCHAR(100) NOT NULL,
        descripcion TEXT NULL,
        precio DECIMAL(10,2) NOT NULL DEFAULT 0,
        stock INT NOT NULL DEFAULT 0,
        imagenes LONGTEXT NULL,
        videos LONGTEXT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB");

    // 5. Crear tabla Venta
    $pdoServer->exec("CREATE TABLE IF NOT EXISTS Venta (
        id_venta INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
        total DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (id_usuario) REFERENCES Usuario(id_usuario) ON DELETE CASCADE
    ) ENGINE=InnoDB");

    // 6. Crear carpetas si no existen
    $carpetas = [
        __DIR__ . '/uploads',
        __DIR__ . '/uploads/imagenes',
        __DIR__ . '/uploads/videos',
        __DIR__ . '/css',
        __DIR__ . '/js',
        __DIR__ . '/crud',
        __DIR__ . '/includes'
    ];

    foreach ($carpetas as $carpeta) {
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }
    }

    // 7. Crear o actualizar admin
    $correoAdmin = 'mapache@gmail.com';
    $passAdmin = password_hash('mapache3000', PASSWORD_DEFAULT);

    $stmt = $pdoServer->prepare("SELECT id_usuario FROM Usuario WHERE correo = ?");
    $stmt->execute([$correoAdmin]);
    $existeAdmin = $stmt->fetch();

    if ($existeAdmin) {
        $stmt = $pdoServer->prepare("UPDATE Usuario SET nombre = ?, contraseña = ?, rol = 'admin' WHERE correo = ?");
        $stmt->execute(['Mapache Admin', $passAdmin, $correoAdmin]);
    } else {
        $stmt = $pdoServer->prepare("INSERT INTO Usuario(nombre, correo, contraseña, rol) VALUES (?, ?, ?, 'admin')");
        $stmt->execute(['Mapache Admin', $correoAdmin, $passAdmin]);
    }

    $mensaje = 'Instalación completa. La base de datos, las tablas, las carpetas y el administrador fueron creados correctamente.';
} catch (PDOException $e) {
    $error = 'Error al instalar: ' . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalador - Tienda de Celulares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 750px;">
        <div class="card-body p-4">
            <h1 class="h3 mb-3">Instalador de la tienda</h1>
            <?php if ($mensaje): ?>
                <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
                <p><strong>Admin:</strong> mapache@gmail.com</p>
                <p><strong>Contraseña:</strong> mapache3000</p>
                <a href="index.php" class="btn btn-primary">Ir al login</a>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <p>Revisa que MySQL esté encendido en XAMPP y que el usuario sea root sin contraseña.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
