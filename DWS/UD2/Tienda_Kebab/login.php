<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/usuarios.php';

if (!empty($_SESSION['kebab_usuario']['nombre'])) {
    header('Location: panel.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim((string) ($_POST['correo'] ?? $_POST['email'] ?? ''));
    $clave = (string) ($_POST['clave'] ?? '');

    $nombre = autenticar($correo, $clave);
    if ($nombre !== null) {
        session_regenerate_id(true);
        $_SESSION['kebab_usuario'] = [
            'nombre' => $nombre,
            'correo' => mb_strtolower($correo, 'UTF-8'),
        ];
        $_SESSION['nombre'] = $nombre;
        header('Location: panel.php');
        exit;
    }

    $error = 'Credenciales incorrectas.';
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Acceso - Tienda de kebabs</title></head>
<body>
    <h1>Tienda de kebabs - Acceso</h1>
    <?php if ($error !== ''): ?>
        <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form action="login.php" method="post">
        <label>Correo
            <input name="correo" type="email" required>
        </label>
        <label>Contraseña
            <input name="clave" type="password" required>
        </label>
        <button type="submit">Entrar</button>
    </form>
</body>
</html>