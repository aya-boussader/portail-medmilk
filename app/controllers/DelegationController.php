<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Delegation;
use App\Models\Utilisateur;
use App\Services\AuthService;

class DelegationController extends Controller
{
    private function exigerNonAdmin(): void
    {
        AuthService::exigerConnexion();
        if (AuthService::getRoleNom() === 'Administrateur') {
            die('Cette page n\'est pas disponible pour ce rôle');
        }
    }

    public function mes(): void
{
    $this->exigerNonAdmin();

    $utilisateurId = AuthService::getUtilisateurId();

    $delegationModel = new Delegation();
    $utilisateurModel = new Utilisateur();

    if ($this->isPost()) {
        $delegationModel->create([
            'validateur_absent_id' => $utilisateurId,
            'remplacant_id' => $this->input('remplacant_id'),
            'date_debut' => $this->input('date_debut'),
            'date_fin' => $this->input('date_fin'),
        ]);
    }

    $this->render('delegations/mes', [
        'collegues' => $utilisateurModel->getAllExcluant($utilisateurId),
        'delegations' => $delegationModel->getByValidateurAbsent($utilisateurId),
        'delegationsRemplacant' => $delegationModel->getByRemplacant($utilisateurId),
    ]);
}

    public function toggle(int $id): void
    {
        $this->exigerNonAdmin();

        if (!$this->isPost()) {
            die('Méthode non autorisée');
        }

        $delegationModel = new Delegation();
        $delegation = $delegationModel->getById($id);

        if (!$delegation || (int) $delegation['validateur_absent_id'] !== AuthService::getUtilisateurId()) {
            die('Action non autorisée');
        }

        $delegationModel->desactiver($id);
        $this->redirect('delegation/mes');
    }
}