<?php

namespace App\Models;

use App\Core\Model;

class HistoriqueStatut extends Model
{
    public function enregistrer(
        int $demandeId,
        int $utilisateurId,
        string $action,
        ?int $etapeOrdre = null,
        ?string $section = null,
        ?string $motif = null,
        ?string $signature = null
    ): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO historique_statuts 
            (demande_id, utilisateur_id, etape_ordre, section_concernee, action, motif, signature)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([
            $demandeId, $utilisateurId, $etapeOrdre, $section, $action, $motif, $signature,
        ]);
    }

    public function getDernierMotifRejet(int $demandeId): ?string
    {
        $sql = "SELECT motif FROM historique_statuts 
                WHERE demande_id = ? AND action = 'rejete'
                ORDER BY date DESC LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$demandeId]);
        $result = $stmt->fetchColumn();
        return $result ?: null;
    }

    public function getHistoriqueComplet(int $demandeId): array
    {
        $sql = "SELECT h.*, u.nom, u.prenom
                FROM historique_statuts h
                JOIN utilisateurs u ON u.id = h.utilisateur_id
                WHERE h.demande_id = ?
                ORDER BY h.date ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$demandeId]);
        return $stmt->fetchAll();
    }
    public function getValidationsAvecSignature(int $demandeId): array
    {
        $sql = "SELECT h.*, cv.role_id, r.nom AS role_nom, cv.section_concernee AS section_circuit
                FROM historique_statuts h
                LEFT JOIN demandes d ON d.id = h.demande_id
                LEFT JOIN circuits_validation cv ON cv.type_demande_id = d.type_demande_id 
                    AND cv.ordre = h.etape_ordre
                LEFT JOIN roles r ON r.id = cv.role_id
                WHERE h.demande_id = ? AND h.action = 'valide' AND h.signature IS NOT NULL
                ORDER BY h.date ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$demandeId]);
        return $stmt->fetchAll();
    }
}