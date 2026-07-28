<?php

namespace App\Models;

use App\Core\Model;

class TypeDemande extends Model
{
    public function getAll(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM types_demande ORDER BY nom");
        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM types_demande WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getCircuitValidation(int $typeDemandeId): array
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

    public function getReglesDemandeur(int $typeDemandeId): array
    {
        $sql = "SELECT rd.*, r.nom AS role_nom
                FROM regles_demandeur rd
                JOIN roles r ON r.id = rd.role_id
                WHERE rd.type_demande_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$typeDemandeId]);
        return $stmt->fetchAll();
    }

    public function getCountAll(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM types_demande");
        return (int) $stmt->fetchColumn();
    }
}