<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function estaLogueado(): bool
{
    return isset($_SESSION['id_usuario']);
}

function esAdmin(): bool
{
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function esCliente(): bool
{
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'cliente';
}

function protegerRuta(): void
{
    if (!estaLogueado()) {
        header('Location: ' . BASE_URL . 'index.php');
        exit;
    }
}

function protegerAdmin(): void
{
    protegerRuta();
    if (!esAdmin()) {
        header('Location: ' . BASE_URL . 'productos.php');
        exit;
    }
}

function protegerCliente(): void
{
    protegerRuta();
    if (!esCliente()) {
        header('Location: ' . BASE_URL . 'dashboard.php');
        exit;
    }
}
?>
