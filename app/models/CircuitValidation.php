<?php

namespace App\Models;

use App\Core\Model;

class CircuitValidation extends Model
{
    public function getByTypeDemande(int $typeDemandeId): array
    {
        $sql = "SELECT cv.*, r.nom AS role_nom
                FROM circuits_validation cv
                JOIN roles r ON r.id = cv.role_id
                WHERE cv.type_demande_id = ?
                ORDER BY cv.ordre ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$typeDemandeId]);
        return $stmt->fetchAll();
    }

    public function getEtape(int $typeDemandeId, int $ordre): ?array
    {
        $sql = "SELECT cv.*, r.nom AS role_nom
                FROM circuits_validation cv
                JOIN roles r ON r.id = cv.role_id
                WHERE cv.type_demande_id = ? AND cv.ordre = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$typeDemandeId, $ordre]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getEtapeSuivante(int $typeDemandeId, int $ordreActuel): ?array
    {
        return $this->getEtape($typeDemandeId, $ordreActuel + 1);
    }

    public function getNombreEtapes(int $typeDemandeId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM circuits_validation WHERE type_demande_id = ?"
        );
        $stmt->execute([$typeDemandeId]);
        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO circuits_validation (type_demande_id, ordre, role_id, section_concernee)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['type_demande_id'],
            $data['ordre'],
            $data['role_id'],
            $data['section_concernee'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE circuits_validation 
             SET ordre = ?, role_id = ?, section_concernee = ?
             WHERE id = ?"
        );
        return $stmt->execute([
            $data['ordre'],
            $data['role_id'],
            $data['section_concernee'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM circuits_validation WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function deleteByTypeDemande(int $typeDemandeId): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM circuits_validation WHERE type_demande_id = ?");
        return $stmt->execute([$typeDemandeId]);
    }
}