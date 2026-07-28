<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Utilisateur;
use App\Models\Role;
use App\Models\TypeDemande;
use App\Models\CircuitValidation;
use App\Models\Delegation;
use App\Services\AuthService;

class AdminController extends Controller
{
    private function exigerAdmin(): void
    {
        AuthService::exigerConnexion();
        if (AuthService::getRoleNom() !== 'Administrateur') {
            die('Accès réservé aux administrateurs');
        }
    }

    public function utilisateurs(): void
    {
        $this->exigerAdmin();

        $utilisateurModel = new Utilisateur();
        $roleModel = new Role();

        if ($this->isPost()) {
            $utilisateurModel->create([
                'nom' => $this->input('nom'),
                'prenom' => $this->input('prenom'),
                'email' => $this->input('email'),
                'mot_de_passe' => $this->input('mot_de_passe'),
                'role_id' => $this->input('role_id'),
                'cree_par' => AuthService::getUtilisateurId(),
            ]);
        }

        $this->render('admin/utilisateurs', [
            'roles' => $roleModel->getAll(),
            'utilisateurs' => $utilisateurModel->getAll(),
            'counts' => $utilisateurModel->getCountsDetailed(),
        ]);
    }

    public function utilisateurEdit(int $id): void
    {
        $this->exigerAdmin();

        $utilisateurModel = new Utilisateur();
        $roleModel = new Role();

        $utilisateur = $utilisateurModel->getById($id);
        if (!$utilisateur) {
            die('Utilisateur introuvable');
        }

        if ($this->isPost()) {
            $nouveauMotDePasse = $this->input('mot_de_passe');

            if (!empty($nouveauMotDePasse)) {
                $utilisateurModel->updateAvecMotDePasse($id, [
                    'nom' => $this->input('nom'),
                    'prenom' => $this->input('prenom'),
                    'email' => $this->input('email'),
                    'role_id' => $this->input('role_id'),
                    'mot_de_passe' => $nouveauMotDePasse,
                    'modifie_par' => AuthService::getUtilisateurId(),
                ]);
            } else {
                $utilisateurModel->update($id, [
                    'nom' => $this->input('nom'),
                    'prenom' => $this->input('prenom'),
                    'email' => $this->input('email'),
                    'role_id' => $this->input('role_id'),
                    'modifie_par' => AuthService::getUtilisateurId(),
                ]);
            }

            $_SESSION['flash_user_updated'] = true;
            $this->redirect('admin/utilisateurEdit/' . $id);
            return;
        }

        $flashSuccess = $_SESSION['flash_user_updated'] ?? false;
        unset($_SESSION['flash_user_updated']);

        $this->render('admin/utilisateur_edit', [
            'utilisateur' => $utilisateur,
            'roles' => $roleModel->getAll(),
            'flashSuccess' => $flashSuccess,
        ]);
    }

    public function utilisateurToggle(int $id): void
    {
        $this->exigerAdmin();

        if (!$this->isPost()) {
            die('Méthode non autorisée');
        }

        $utilisateurModel = new Utilisateur();
        $utilisateur = $utilisateurModel->getById($id);
        if (!$utilisateur) {
            die('Utilisateur introuvable');
        }

        $utilisateurModel->setActif($id, !$utilisateur['actif']);
        $this->redirect('admin/utilisateurs');
    }

    public function circuits(int $typeId = null): void
    {
        $this->exigerAdmin();

        $typeModel = new TypeDemande();
        $circuitModel = new CircuitValidation();
        $roleModel = new Role();

        $types = $typeModel->getAll();
        $typeId = $typeId ?? ($types[0]['id'] ?? null);

        if ($this->isPost()) {
            $circuitModel->deleteByTypeDemande($typeId);
            $roles = $_POST['role_id'] ?? [];
            $sections = $_POST['section'] ?? [];

            foreach ($roles as $index => $roleId) {
                $circuitModel->create([
                    'type_demande_id' => $typeId,
                    'ordre' => $index + 1,
                    'role_id' => $roleId,
                    'section_concernee' => $sections[$index] ?? null,
                ]);
            }
        }

        $this->render('admin/circuits', [
            'types' => $types,
            'typeId' => $typeId,
            'etapes' => $circuitModel->getByTypeDemande($typeId),
            'roles' => $roleModel->getAll(),
        ]);
    }

    public function delegations(): void
    {
        $this->exigerAdmin();

        $delegationModel = new Delegation();
        $utilisateurModel = new Utilisateur();

        if ($this->isPost()) {
            $delegationModel->create([
                'validateur_absent_id' => $this->input('validateur_absent_id'),
                'remplacant_id' => $this->input('remplacant_id'),
                'date_debut' => $this->input('date_debut'),
                'date_fin' => $this->input('date_fin'),
            ]);
        }

        $delegations = $delegationModel->getAll();
        $today = date('Y-m-d');
        $counts = ['active' => 0, 'planifiee' => 0, 'expiree' => 0];
        foreach ($delegations as $d) {
            if (!$d['actif']) { $counts['expiree']++; continue; }
            if ($d['date_debut'] > $today) { $counts['planifiee']++; }
            elseif ($d['date_fin'] < $today) { $counts['expiree']++; }
            else { $counts['active']++; }
        }

        $this->render('admin/delegations', [
            'utilisateurs' => $utilisateurModel->getAll(),
            'delegations' => $delegations,
            'counts' => $counts,
        ]);
    }

    public function delegationToggle(int $id): void
    {
        $this->exigerAdmin();

        if (!$this->isPost()) {
            die('Méthode non autorisée');
        }

        (new Delegation())->desactiver($id);
        $this->redirect('admin/delegations');
    }
}