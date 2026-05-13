<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda de Celulares</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>css/estilos.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>productos.php">📱 Mapache Store</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (estaLogueado()): ?>
                    <?php if (esAdmin()): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>dashboard.php">Panel Admin</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>crud/crear.php">Añadir celular</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>productos.php">Productos</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>carrito.php">Carrito</a></li>
                    <?php endif; ?>
                    <li class="nav-item"><span class="nav-link text-warning"><?= limpiarTexto($_SESSION['nombre'] ?? '') ?></span></li>
                    <li class="nav-item"><a class="btn btn-outline-light btn-sm mt-1" href="<?= BASE_URL ?>logout.php">Cerrar sesión</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>index.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= BASE_URL ?>register.php">Registro</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
