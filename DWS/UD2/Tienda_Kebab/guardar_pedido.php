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

$cliente = trim((string) ($_POST['cliente'] ?? ''));
$productoIdRaw = $_POST['producto_id'] ?? null;
$cantidadRaw = $_POST['cantidad'] ?? null;
$salsa = (string) ($_POST['salsa'] ?? '');

$productoId = filter_var($productoIdRaw, FILTER_VALIDATE_INT);
$cantidad = filter_var($cantidadRaw, FILTER_VALIDATE_INT);

if (
    $cliente === '' ||
    strlen($cliente) > 60 ||
    $productoId === false ||
    $productoId <= 0 ||
    $cantidad === false ||
    $cantidad < 1 ||
    $cantidad > 5 ||
    !in_array($salsa, $salsas, true)
) {
    exit('Datos de pedido no válidos.');
}

$repo = new KebabRepositorio(conectar());
if ($repo->buscarProducto($productoId) === null) {
    exit('Datos de pedido no válidos.');
}

$repo->guardarPedido($cliente, $productoId, $cantidad, $salsa);
header('Location: panel.php');
exit;
