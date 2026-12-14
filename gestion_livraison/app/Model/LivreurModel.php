<?php
namespace App\Models;

use PDO;

/** Accès à la table livreur : tout le SQL est ici. */
class LivreurModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query('SELECT * FROM livreur ORDER BY nom')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->db->prepare('SELECT * FROM livreur WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
