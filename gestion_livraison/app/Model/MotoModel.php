<?php
namespace App\Models;

use PDO;

/** Accès à la table moto : tout le SQL est ici. */
class MotoModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM moto ORDER BY marque')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM moto WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
