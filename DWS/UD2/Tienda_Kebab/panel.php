<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();
$pedidos = $repo->listarPedidos();

// 1. Leer la cookie kebab_salsa; si falta o no es válida, usar Yogur.
$salsaDefecto = 'Yogur';
$salsaCookie = $_COOKIE['kebab_salsa'] ?? null;
$salsasValidas = isset($salsas) && is_array($salsas) ? $salsas : ['Yogur', 'Picante', 'Mixta', 'César', 'Barbacoa'];

if (is_string($salsaCookie) && in_array($salsaCookie, $salsasValidas, true)) {
    $salsaHabitual = $salsaCookie;
} else {
    $salsaHabitual = $salsaDefecto;
}

// 2. Leer kebab_favoritos y convertir el JSON en array con json_decode(..., true).
// Si no es un array de IDs válidos, utilizar [].
$idsProductosValidos = [];
foreach ($productos as $producto) {
    if (isset($producto['id'])) {
        $idsProductosValidos[(int) $producto['id']] = true;
    }
}

$favoritos = [];
$favoritosCookie = $_COOKIE['kebab_favoritos'] ?? null;
if (is_string($favoritosCookie) && $favoritosCookie !== '') {
    $decodificado = json_decode($favoritosCookie, true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decodificado)) {
        $candidatos = [];
        foreach ($decodificado as $item) {
            if (is_int($item) || (is_string($item) && ctype_digit($item))) {
                $id = (int) $item;
                if (isset($idsProductosValidos[$id])) {
                    $candidatos[] = $id;
                }
            } else {
                $candidatos = [];
                break;
            }
        }
        $favoritos = array_values(array_unique($candidatos));
    }
}

$favoritosSet = array_flip($favoritos);
$nombreUsuario = (string) ($_SESSION['kebab_usuario']['nombre'] ?? $_SESSION['nombre'] ?? '');
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Panel - Tienda de kebabs</title></head>
<body>
    <h1>Tienda de kebabs</h1>
    <p>Hola, <?= e($nombreUsuario) ?>.</p>
    <p>Salsa habitual: <strong><?= e($salsaHabitual) ?></strong>.</p>
    <p><a href="nuevo_pedido.php">Nuevo pedido</a> | <a href="preferencias.php">Mis preferencias</a></p>

    <h2>Carta</h2>
    <table border="1">
        <thead><tr><th>ID</th><th>Producto</th><th>Categoría</th><th>Precio</th><th>Favorito</th></tr></thead>
        <tbody>
            <?php foreach ($productos as $producto): ?>
                <?php
                $idProducto = (int) ($producto['id'] ?? 0);
                $esFavorito = isset($favoritosSet[$idProducto]);
                $precio = isset($producto['precio']) ? number_format((float) $producto['precio'], 2, ',', '.') . ' €' : '';
                ?>
                <tr>
                    <td><?= e((string) $idProducto) ?></td>
                    <td><?= e((string) ($producto['nombre'] ?? '')) ?></td>
                    <td><?= e((string) ($producto['categoria'] ?? '')) ?></td>
                    <td><?= e($precio) ?></td>
                    <td><?= $esFavorito ? 'Sí' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Pedidos registrados</h2>
    <table border="1">
        <thead><tr><th>ID</th><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Salsa</th></tr></thead>
        <tbody>
            <?php foreach ($pedidos as $pedido): ?>
                <tr>
                    <td><?= e((string) ($pedido['id'] ?? '')) ?></td>
                    <td><?= e((string) ($pedido['cliente'] ?? '')) ?></td>
                    <td><?= e((string) ($pedido['producto'] ?? '')) ?></td>
                    <td><?= e((string) ($pedido['cantidad'] ?? '')) ?></td>
                    <td><?= e((string) ($pedido['salsa'] ?? '')) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <form action="logout.php" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>