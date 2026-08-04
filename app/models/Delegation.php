<?php

namespace App\Models;

use App\Core\Model;

class Delegation extends Model
{
    public function estActive(int $validateurId, string $date): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM delegations
             WHERE validateur_absent_id = ? AND actif = 1
             AND ? BETWEEN date_debut AND date_fin"
        );
        $stmt->execute([$validateurId, $date]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getRemplacant(int $validateurId, string $date): ?array
    {
        $sql = "SELECT u.* FROM delegations d
                JOIN utilisateurs u ON u.id = d.remplacant_id
                WHERE d.validateur_absent_id = ? AND d.actif = 1
                AND ? BETWEEN d.date_debut AND d.date_fin
                LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$validateurId, $date]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO delegations (validateur_absent_id, remplacant_id, date_debut, date_fin)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['validateur_absent_id'],
            $data['remplacant_id'],
            $data['date_debut'],
            $data['date_fin'],
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function desactiver(int $id): bool
    {
        $stmt = $this->pdo->prepare("UPDATE delegations SET actif = 0 WHERE id = ?");
        return $stmt->execute([$id]);
    }
    public function getAll(): array
    {
        $sql = "SELECT d.*, 
                    ua.nom AS absent_nom, ua.prenom AS absent_prenom,
                    ur.nom AS remplacant_nom, ur.prenom AS remplacant_prenom
                FROM delegations d
                JOIN utilisateurs ua ON ua.id = d.validateur_absent_id
                JOIN utilisateurs ur ON ur.id = d.remplacant_id
                ORDER BY d.date_debut DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getCountActives(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM delegations WHERE actif = 1");
        return (int) $stmt->fetchColumn();
    }

    public function getById(int $id): ?array
{
    $stmt = $this->pdo->prepare("SELECT * FROM delegations WHERE id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    return $result ?: null;
}

public function getByValidateurAbsent(int $userId): array
{
    $sql = "SELECT d.*, ur.nom AS remplacant_nom, ur.prenom AS remplacant_prenom
            FROM delegations d
            JOIN utilisateurs ur ON ur.id = d.remplacant_id
            WHERE d.validateur_absent_id = ?
            ORDER BY d.date_debut DESC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

public function getByRemplacant(int $userId): array
{
    $sql = "SELECT d.*, ua.nom AS absent_nom, ua.prenom AS absent_prenom
            FROM delegations d
            JOIN utilisateurs ua ON ua.id = d.validateur_absent_id
            WHERE d.remplacant_id = ?
            ORDER BY d.date_debut DESC";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

public function getCountActivesParAbsent(int $userId): int
{
    $stmt = $this->pdo->prepare(
        "SELECT COUNT(*) FROM delegations WHERE validateur_absent_id = ? AND actif = 1"
    );
    $stmt->execute([$userId]);
    return (int) $stmt->fetchColumn();
}
}