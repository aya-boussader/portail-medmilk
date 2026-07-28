<?php

namespace App\Models;

use App\Core\Model;

class RegleDemandeur extends Model
{
    public function getByTypeDemande(int $typeDemandeId): array
    {
        $sql = "SELECT rd.*, r.nom AS role_nom
                FROM regles_demandeur rd
                JOIN roles r ON r.id = rd.role_id
                WHERE rd.type_demande_id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$typeDemandeId]);
        return $stmt->fetchAll();
    }

    public function verifierAutorisation(int $utilisateurId, int $typeDemandeId): bool
    {
        $sql = "SELECT COUNT(*) 
                FROM regles_demandeur rd
                JOIN utilisateurs u ON u.role_id = rd.role_id
                WHERE rd.type_demande_id = ? AND u.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$typeDemandeId, $utilisateurId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO regles_demandeur (type_demande_id, role_id, condition_specifique)
             VALUES (?, ?, ?)"
        );
        $stmt->execute([
            $data['type_demande_id'],
            $data['role_id'],
            $data['condition_specifique'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM regles_demandeur WHERE id = ?");
        return $stmt->execute([$id]);
    }
}