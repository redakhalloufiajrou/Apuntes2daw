<?php

declare(strict_types=1);

class PartidaRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function listar(?string $juego): array
    {
        if ($juego !== null) {
            $sql = 'SELECT id, alias_jugador, juego, puntos FROM partida WHERE juego = :juego ORDER BY puntos DESC, id DESC LIMIT 10';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['juego' => $juego]);
            return $stmt->fetchAll();
        } else {
            $sql = 'SELECT id, alias_jugador, juego, puntos FROM partida ORDER BY puntos DESC, id DESC LIMIT 10';
            return $this->pdo->query($sql)->fetchAll();
        }
    }

    public function guardar(string $alias, string $juego, int $puntos): void
    {
        $sql = 'INSERT INTO partida (alias_jugador, juego, puntos) VALUES (:alias, :juego, :puntos)';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'alias' => $alias,
            'juego' => $juego,
            'puntos' => $puntos
        ]);
    }
}
