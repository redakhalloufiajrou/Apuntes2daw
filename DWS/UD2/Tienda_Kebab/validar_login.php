<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/usuarios.php';

function mostrarErrorAcceso(): never
{
    http_response_code(401);
    ?>
    <!doctype html>
    <html lang="es">
    <head><meta charset="utf-8"><title>Error de acceso</title></head>
    <body>
        <p>Datos de acceso incorrectos.</p>
        <p><a href="login.php">Volver a iniciar sesión</a></p>
    </body>
    </html>
    <?php
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$correoRaw = $_POST['correo'] ?? $_POST['email'] ?? null;
$claveRaw = $_POST['clave'] ?? null;

if (!is_string($correoRaw) || !is_string($claveRaw) || $correoRaw === '' || $claveRaw === '') {
    mostrarErrorAcceso();
}

$correoNormalizado = mb_strtolower(trim($correoRaw), 'UTF-8');
$nombre = autenticar($correoNormalizado, $claveRaw);

if ($nombre === null) {
    mostrarErrorAcceso();
}

session_regenerate_id(true);
$_SESSION['kebab_usuario'] = [
    'nombre' => $nombre,
    'correo' => $correoNormalizado,
];
$_SESSION['nombre'] = $nombre;

header('Location: panel.php');
exit;