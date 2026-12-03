<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();

$salsaSeleccionada = 'Yogur';
if (isset($_COOKIE['kebab_salsa']) && is_string($_COOKIE['kebab_salsa']) && in_array($_COOKIE['kebab_salsa'], $salsas, true)) {
    $salsaSeleccionada = $_COOKIE['kebab_salsa'];
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Nuevo pedido</title></head>
<body>
    <h1>Registrar pedido</h1>
    <form action="guardar_pedido.php" method="post">
        <p>
            <label>Cliente:
                <input type="text" name="cliente" maxlength="60" required>
            </label>
        </p>
        <p>
            <label>Producto:
                <select name="producto_id" required>
                    <?php foreach ($productos as $prod): ?>
                        <option value="<?= e((string) $prod['id']) ?>">
                            <?= e((string) $prod['nombre']) ?> (<?= e(number_format((float) $prod['precio'], 2, ',', '.')) ?> €)
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <p>
            <label>Cantidad (1-5):
                <input type="number" name="cantidad" min="1" max="5" value="1" required>
            </label>
        </p>
        <p>
            <label>Salsa:
                <select name="salsa" required>
                    <?php foreach ($salsas as $s): ?>
                        <option value="<?= e($s) ?>" <?= $s === $salsaSeleccionada ? 'selected' : '' ?>>
                            <?= e($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <button type="submit">Guardar pedido</button>
    </form>
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
