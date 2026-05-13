<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

function crearCarpetasSiNoExisten(): void
{
    $carpetas = [UPLOAD_IMG_DIR, UPLOAD_VIDEO_DIR];
    foreach ($carpetas as $carpeta) {
        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0777, true);
        }
    }
}

function subirArchivosMultiples(string $inputName, string $tipo): array
{
    crearCarpetasSiNoExisten();

    if (!isset($_FILES[$inputName]) || empty($_FILES[$inputName]['name'][0])) {
        return [];
    }

    $permitidosImagen = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $permitidosVideo = ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/ogg' => 'ogv'];

    $permitidos = $tipo === 'imagen' ? $permitidosImagen : $permitidosVideo;
    $directorio = $tipo === 'imagen' ? UPLOAD_IMG_DIR : UPLOAD_VIDEO_DIR;
    $guardados = [];

    $cantidad = count($_FILES[$inputName]['name']);
    for ($i = 0; $i < $cantidad; $i++) {
        if ($_FILES[$inputName]['error'][$i] !== UPLOAD_ERR_OK) {
            continue;
        }

        $tmp = $_FILES[$inputName]['tmp_name'][$i];
        $mime = mime_content_type($tmp);

        if (!array_key_exists($mime, $permitidos)) {
            continue;
        }

        $extension = $permitidos[$mime];
        $nombreSeguro = uniqid($tipo . '_', true) . '.' . $extension;
        $destino = $directorio . $nombreSeguro;

        if (move_uploaded_file($tmp, $destino)) {
            $guardados[] = $nombreSeguro;
        }
    }

    return $guardados;
}

function eliminarArchivoMedia(string $archivo, string $tipo): void
{
    if ($archivo === '') {
        return;
    }

    $directorio = $tipo === 'imagen' ? UPLOAD_IMG_DIR : UPLOAD_VIDEO_DIR;
    $ruta = $directorio . basename($archivo);

    if (file_exists($ruta) && is_file($ruta)) {
        unlink($ruta);
    }
}
?>
