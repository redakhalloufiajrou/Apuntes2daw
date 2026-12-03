<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido.');
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$salsa = $_POST['salsa'] ?? '';
if (!is_string($salsa) || !in_array($salsa, $salsas, true)) {
    exit('Preferencias no válidas.');
}

$favoritosRaw = $_POST['favoritos'] ?? [];
if (!is_array($favoritosRaw)) {
    exit('Preferencias no válidas.');
}

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$idsValidos = [];
foreach ($productos as $p) {
    $idsValidos[(int) $p['id']] = true;
}

$favoritos = [];
foreach ($favoritosRaw as $fav) {
    $idInt = filter_var($fav, FILTER_VALIDATE_INT);
    if ($idInt === false || !isset($idsValidos[$idInt])) {
        exit('Preferencias no válidas.');
    }
    $favoritos[] = $idInt;
}

$favoritos = array_values(array_unique($favoritos));

$opcionesCookie = [
    'expires' => time() + (7 * 24 * 60 * 60),
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
];

setcookie('kebab_salsa', $salsa, $opcionesCookie);
setcookie('kebab_favoritos', json_encode($favoritos), $opcionesCookie);

header('Location: panel.php');
exit;
