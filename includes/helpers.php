<?php
function limpiarTexto(string $texto): string
{
    return htmlspecialchars(trim($texto), ENT_QUOTES, 'UTF-8');
}

function precioBs($precio): string
{
    return number_format((float)$precio, 2, '.', ',') . ' Bs.';
}

function obtenerArrayJson($valor): array
{
    if (!$valor) {
        return [];
    }
    $datos = json_decode($valor, true);
    return is_array($datos) ? $datos : [];
}


function truncarTexto(string $texto, int $limite = 85): string
{
    $texto = trim($texto);
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($texto, 0, $limite, '...', 'UTF-8');
    }
    return strlen($texto) > $limite ? substr($texto, 0, $limite) . '...' : $texto;
}

function redireccionar(string $ruta): void
{
    header('Location: ' . BASE_URL . $ruta);
    exit;
}
?>
