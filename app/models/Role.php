<?php

namespace App\Models;

use App\Core\Model;

class Role extends Model
{
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM roles ORDER BY nom");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM roles WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getByNom(string $nom): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM roles WHERE nom = ?");
        $stmt->execute([$nom]);
        $result = $stmt->fetch();
        return $result ?: null;
    }
}