<?php
declare(strict_types=1);

function obtenerUsuariosDemo(): array
{
    return [
        'empleado@kebab.test' => [
            'nombre' => 'Empleado',
            'hash' => password_hash('Kebab2026!', PASSWORD_DEFAULT)
        ]
    ];
}

function autenticar(string $email, string $clave): ?string
{
    $cuentas = obtenerUsuariosDemo();
    $email = strtolower(trim($email));
    if (!isset($cuentas[$email])) {
        return null;
    }
    if (!password_verify($clave, $cuentas[$email]['hash'])) {
        return null;
    }
    return $cuentas[$email]['nombre'];
}