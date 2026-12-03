<?php
declare(strict_types=1);
require_once __DIR__ . '/funciones.php';
protegerPagina();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/KebabRepositorio.php';
require_once __DIR__ . '/salsas.php';

$repo = new KebabRepositorio(conectar());
$productos = $repo->listarProductos();

$salsaActual = 'Yogur';
if (isset($_COOKIE['kebab_salsa']) && is_string($_COOKIE['kebab_salsa']) && in_array($_COOKIE['kebab_salsa'], $salsas, true)) {
    $salsaActual = $_COOKIE['kebab_salsa'];
}

$idsValidos = [];
foreach ($productos as $p) {
    $idsValidos[(int) $p['id']] = true;
}

$favoritosActuales = [];
if (isset($_COOKIE['kebab_favoritos']) && is_string($_COOKIE['kebab_favoritos'])) {
    $decodificado = json_decode($_COOKIE['kebab_favoritos'], true);
    if (is_array($decodificado)) {
        foreach ($decodificado as $item) {
            if (is_int($item) || (is_string($item) && ctype_digit($item))) {
                $id = (int) $item;
                if (isset($idsValidos[$id])) {
                    $favoritosActuales[] = $id;
                }
            } else {
                $favoritosActuales = [];
                break;
            }
        }
        $favoritosActuales = array_values(array_unique($favoritosActuales));
    }
}
$favoritosSet = array_flip($favoritosActuales);
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Mis preferencias</title></head>
<body>
    <h1>Mis preferencias</h1>
    <form action="guardar_preferencias.php" method="post">
        <p>
            <label>Salsa habitual:
                <select name="salsa" required>
                    <?php foreach ($salsas as $s): ?>
                        <option value="<?= e($s) ?>" <?= $s === $salsaActual ? 'selected' : '' ?>>
                            <?= e($s) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </p>
        <fieldset>
            <legend>Productos favoritos</legend>
            <?php foreach ($productos as $prod): ?>
                <?php $idProd = (int) $prod['id']; ?>
                <label style="display:block;">
                    <input type="checkbox" name="favoritos[]" value="<?= e((string) $idProd) ?>" <?= isset($favoritosSet[$idProd]) ? 'checked' : '' ?>>
                    <?= e((string) $prod['nombre']) ?> (<?= e((string) $prod['categoria']) ?>)
                </label>
            <?php endforeach; ?>
        </fieldset>
        <p><button type="submit">Guardar preferencias</button></p>
    </form>
    <p><a href="panel.php">Volver al panel</a></p>
</body>
</html>
