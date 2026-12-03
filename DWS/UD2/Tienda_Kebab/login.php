<?php
declare(strict_types=1);
session_start();

if (!empty($_SESSION['kebab_usuario']['nombre'])) {
    header('Location: panel.php');
    exit;
}
?>
<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Acceso - Tienda de kebabs</title></head>
<body>
    <h1>Tienda de kebabs - Acceso</h1>
    <form action="validar_login.php" method="post">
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
