<?php

namespace App\Models;

use App\Core\Model;

class Utilisateur extends Model
{
    public function authentifier(string $email, string $motDePasse): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM utilisateurs WHERE email = ? AND actif = 1"
        );
        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $this->pdo->prepare("UPDATE utilisateurs SET derniere_connexion = NOW() WHERE id = ?")
                   ->execute([$utilisateur['id']]);
            return $utilisateur;
        }

        return null;
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT u.*, r.nom AS role_nom,
                cp.prenom AS cree_par_prenom, cp.nom AS cree_par_nom,
                mp.prenom AS modifie_par_prenom, mp.nom AS modifie_par_nom
            FROM utilisateurs u
            JOIN roles r ON r.id = u.role_id
            LEFT JOIN utilisateurs cp ON cp.id = u.cree_par
            LEFT JOIN utilisateurs mp ON mp.id = u.modifie_par
            WHERE u.id = ?"
        );
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function aRole(int $utilisateurId, string $nomRole): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM utilisateurs u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ? AND r.nom = ?"
        );
        $stmt->execute([$utilisateurId, $nomRole]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function getDelegationActive(int $utilisateurId, string $date): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM delegations 
             WHERE validateur_absent_id = ? AND actif = 1
             AND ? BETWEEN date_debut AND date_fin"
        );
        $stmt->execute([$utilisateurId, $date]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id, cree_par)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['email'],
            password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
            $data['role_id'],
            $data['cree_par'] ?? null,
        ]);
        return (int) $this->pdo->lastInsertId();
    }
    
    public function getByRoleNom(string $nomRole): array
    {
        $sql = "SELECT u.* FROM utilisateurs u
                JOIN roles r ON r.id = u.role_id
                WHERE r.nom = ? AND u.actif = 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$nomRole]);
        return $stmt->fetchAll();
    }

    public function getAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT u.*, r.nom AS role_nom FROM utilisateurs u JOIN roles r ON r.id = u.role_id ORDER BY u.nom"
        );
        return $stmt->fetchAll();
    }
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, role_id = ?, modifie_par = ?, date_modification = NOW() WHERE id = ?"
        );
        return $stmt->execute([
            $data['nom'], $data['prenom'], $data['email'], $data['role_id'], $data['modifie_par'] ?? null, $id,
        ]);
    }

    public function setActif(int $id, bool $actif): bool
    {
        $stmt = $this->pdo->prepare("UPDATE utilisateurs SET actif = ? WHERE id = ?");
        return $stmt->execute([$actif ? 1 : 0, $id]);
    }
    public function updateAvecMotDePasse(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE utilisateurs SET nom = ?, prenom = ?, email = ?, role_id = ?, mot_de_passe = ?, modifie_par = ?, date_modification = NOW() WHERE id = ?"
        );
        return $stmt->execute([
            $data['nom'], $data['prenom'], $data['email'], $data['role_id'],
            password_hash($data['mot_de_passe'], PASSWORD_DEFAULT), $data['modifie_par'] ?? null, $id,
        ]);
    }

    public function getCounts(): array
    {
        $stmt = $this->pdo->query(
            "SELECT 
                SUM(CASE WHEN actif = 1 THEN 1 ELSE 0 END) AS actifs,
                SUM(CASE WHEN actif = 0 THEN 1 ELSE 0 END) AS desactives
            FROM utilisateurs"
        );
        $row = $stmt->fetch();
        return ['actifs' => (int) $row['actifs'], 'desactives' => (int) $row['desactives']];
    }

    public function getCountsDetailed(): array
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) AS total,
                SUM(CASE WHEN actif=1 THEN 1 ELSE 0 END) AS actifs,
                SUM(CASE WHEN actif=0 THEN 1 ELSE 0 END) AS desactives
            FROM utilisateurs"
        );
        $row = $stmt->fetch();
        $stmtAdmin = $this->pdo->query(
            "SELECT COUNT(*) FROM utilisateurs u JOIN roles r ON r.id = u.role_id WHERE r.nom = 'Administrateur'"
        );
        return [
            'total' => (int) $row['total'],
            'actifs' => (int) $row['actifs'],
            'desactives' => (int) $row['desactives'],
            'admins' => (int) $stmtAdmin->fetchColumn(),
        ];
    }

    public function getByRoleIdExcluant(int $roleId, int $excludeId): array
{
    $stmt = $this->pdo->prepare(
        "SELECT * FROM utilisateurs WHERE role_id = ? AND id != ? AND actif = 1"
    );
    $stmt->execute([$roleId, $excludeId]);
    return $stmt->fetchAll();
}

public function getAllExcluant(int $excludeId): array
{
    $stmt = $this->pdo->prepare(
        "SELECT u.*, r.nom AS role_nom FROM utilisateurs u 
         JOIN roles r ON r.id = u.role_id 
         WHERE u.id != ? AND u.actif = 1 
         ORDER BY u.nom"
    );
    $stmt->execute([$excludeId]);
    return $stmt->fetchAll();
}
}