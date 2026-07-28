<?php

namespace App\Models;

use App\Core\Model;

class Demande extends Model
{
    public function getById(int $id): ?array
    {
        $sql = "SELECT d.*, td.nom AS type_nom, u.nom AS demandeur_nom, u.prenom AS demandeur_prenom
                FROM demandes d
                JOIN types_demande td ON td.id = d.type_demande_id
                JOIN utilisateurs u ON u.id = d.demandeur_id
                WHERE d.id = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function getByDemandeur(int $demandeurId): array
    {
        $sql = "SELECT d.*, td.nom AS type_nom
                FROM demandes d
                JOIN types_demande td ON td.id = d.type_demande_id
                WHERE d.demandeur_id = ?
                ORDER BY d.date_creation DESC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$demandeurId]);
        return $stmt->fetchAll();
    }

    public function getEnAttentePourRole(string $nomRole): array
    {
        $sql = "SELECT d.*, td.nom AS type_nom, u.nom AS demandeur_nom, u.prenom AS demandeur_prenom
                FROM demandes d
                JOIN types_demande td ON td.id = d.type_demande_id
                JOIN utilisateurs u ON u.id = d.demandeur_id
                JOIN circuits_validation cv ON cv.type_demande_id = d.type_demande_id 
                    AND cv.ordre = d.etape_courante
                JOIN roles r ON r.id = cv.role_id
                WHERE d.statut = 'en_validation' AND r.nom = ?
                ORDER BY d.date_creation ASC";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nomRole]);
        return $stmt->fetchAll();
    }

    public function getValideesEnAttenteCloture(): array
    {
        $sql = "SELECT d.*, td.nom AS type_nom, u.nom AS demandeur_nom, u.prenom AS demandeur_prenom
                FROM demandes d
                JOIN types_demande td ON td.id = d.type_demande_id
                JOIN utilisateurs u ON u.id = d.demandeur_id
                WHERE d.statut = 'validee'
                ORDER BY d.date_creation ASC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function soumettre(int $typeDemandeId, int $demandeurId, array $donnees): int
    {
        $circuitModel = new CircuitValidation();
        $nombreEtapes = $circuitModel->getNombreEtapes($typeDemandeId);

        // Circuit à 0 étape (ex: Fournisseur Amont Laitier) -> validée directement
        $statutInitial = $nombreEtapes === 0 ? 'validee' : 'en_validation';
        $etapeInitiale = $nombreEtapes === 0 ? 0 : 1;

        $stmt = $this->pdo->prepare(
            "INSERT INTO demandes (type_demande_id, demandeur_id, statut, etape_courante, donnees_json)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $typeDemandeId,
            $demandeurId,
            $statutInitial,
            $etapeInitiale,
            json_encode($donnees, JSON_UNESCAPED_UNICODE),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function valider(int $demandeId, int $utilisateurId, ?string $section = null): bool
    {
        $demande = $this->getById($demandeId);
        if (!$demande) {
            return false;
        }

        $circuitModel = new CircuitValidation();
        $etapeSuivante = $circuitModel->getEtapeSuivante(
            $demande['type_demande_id'],
            $demande['etape_courante']
        );

        if ($etapeSuivante === null) {
            // Dernière étape validée
            $stmt = $this->pdo->prepare(
                "UPDATE demandes SET statut = 'validee' WHERE id = ?"
            );
            $stmt->execute([$demandeId]);
        } else {
            // Passage à l'étape suivante
            $stmt = $this->pdo->prepare(
                "UPDATE demandes SET etape_courante = ? WHERE id = ?"
            );
            $stmt->execute([$etapeSuivante['ordre'], $demandeId]);
        }

        return true;
    }

    public function rejeter(int $demandeId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE demandes SET statut = 'rejetee' WHERE id = ?"
        );
        return $stmt->execute([$demandeId]);
    }

    public function resoumettre(int $demandeId, array $nouvellesDonnees): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE demandes SET statut = 'en_validation', donnees_json = ? WHERE id = ?"
        );
        return $stmt->execute([
            json_encode($nouvellesDonnees, JSON_UNESCAPED_UNICODE),
            $demandeId,
        ]);
    }

    public function cloturer(int $demandeId, int $utilisateurId, string $codeSageX3): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE demandes 
             SET statut = 'cloturee', code_sage_x3 = ?, cloture_par = ?, date_cloture = NOW()
             WHERE id = ?"
        );
        return $stmt->execute([$codeSageX3, $utilisateurId, $demandeId]);
    }

    public function estDerniereEtape(int $demandeId): bool
    {
        $demande = $this->getById($demandeId);
        if (!$demande) {
            return false;
        }

        $circuitModel = new CircuitValidation();
        $nombreEtapes = $circuitModel->getNombreEtapes($demande['type_demande_id']);

        return $demande['etape_courante'] >= $nombreEtapes;
    }
    public function enregistrerCheminPDF(int $id, string $chemin): bool
    {
        $stmt = $this->pdo->prepare("UPDATE demandes SET pdf_path = ? WHERE id = ?");
        return $stmt->execute([$chemin, $id]);
    }
    public function getStatistiquesParStatut(): array
    {
        $sql = "SELECT statut, COUNT(*) AS total FROM demandes GROUP BY statut";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getStatistiquesParType(): array
    {
        $sql = "SELECT td.nom AS type_nom, COUNT(*) AS total
                FROM demandes d JOIN types_demande td ON td.id = d.type_demande_id
                GROUP BY td.nom ORDER BY total DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getDelaiMoyenValidation(): ?float
    {
        $sql = "SELECT AVG(TIMESTAMPDIFF(HOUR, date_creation, date_cloture)) AS delai_moyen
            FROM demandes WHERE statut = 'cloturee' AND date_cloture IS NOT NULL";
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch();
        return $result['delai_moyen'] !== null ? (float) $result['delai_moyen'] : null;
    }

    public function getDemandesRecentes(int $limite = 10): array
    {
        $sql = "SELECT d.id, d.statut, d.date_creation, td.nom AS type_nom, 
                    u.nom AS demandeur_nom, u.prenom AS demandeur_prenom
                FROM demandes d
                JOIN types_demande td ON td.id = d.type_demande_id
                JOIN utilisateurs u ON u.id = d.demandeur_id
                ORDER BY d.date_creation DESC LIMIT " . (int) $limite;
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    public function getTotalDemandes(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM demandes");
        return (int) $stmt->fetchColumn();
    }

    public function getStatistiquesParStatutPourDemandeur(int $demandeurId): array
    {
        $sql = "SELECT statut, COUNT(*) AS total FROM demandes WHERE demandeur_id = ? GROUP BY statut";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$demandeurId]);
        $result = ['soumise' => 0, 'en_validation' => 0, 'rejetee' => 0, 'validee' => 0, 'cloturee' => 0];
        foreach ($stmt->fetchAll() as $row) {
            $result[$row['statut']] = (int) $row['total'];
        }
        return $result;
    }

    public function getToutesAvecContexte(): array
    {
        $sql = "SELECT d.id, d.statut, d.date_creation, d.date_cloture,
                    d.type_demande_id, td.nom AS type_nom,
                    d.demandeur_id, u.nom AS demandeur_nom, u.prenom AS demandeur_prenom,
                    r.nom AS departement
                FROM demandes d
                JOIN types_demande td ON td.id = d.type_demande_id
                JOIN utilisateurs u ON u.id = d.demandeur_id
                JOIN roles r ON r.id = u.role_id
                ORDER BY d.date_creation DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }
}