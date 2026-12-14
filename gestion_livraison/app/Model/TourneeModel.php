<?php
namespace App\Models;

use PDO;

/** Accès à la table tournee : tout le SQL est ici. */
class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM tournee ORDER BY date_debut')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM tournee WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
