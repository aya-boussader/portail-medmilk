<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Demande;
use App\Models\HistoriqueStatut;
use App\Models\Utilisateur;
use App\Services\AuthService;
use App\Services\NotificationService;
use App\Services\CircuitNotificationService;

class ValidationController extends Controller
{
    public function enAttente(): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $demandes = $demandeModel->getEnAttentePourRole(AuthService::getRoleNom());

        $count = count($demandes);
        if ($count === 0) {
            $badgeClasse = 'pending-zero';
            $badgeIcone = 'ti-circle-check';
        } elseif ($count <= 12) {
            $badgeClasse = 'pending-medium';
            $badgeIcone = 'ti-clock';
        } else {
            $badgeClasse = 'pending-high';
            $badgeIcone = 'ti-alert-triangle';
        }

        $this->render('validation/liste', [
            'demandes' => $demandes,
            'badgeClasse' => $badgeClasse,
            'badgeIcone' => $badgeIcone,
        ]);
    }

    public function traiter(int $id): void
    {
        AuthService::exigerConnexion();

        if (!$this->isPost()) {
            die('Méthode non autorisée');
        }

        $action = $this->input('action');
        $motif = $this->input('motif');
        $signature = $this->input('signature_data');
        $utilisateurId = AuthService::getUtilisateurId();

        $demandeModel = new Demande();
        $historiqueModel = new HistoriqueStatut();
        $demande = $demandeModel->getById($id);

        if (!$demande || $demande['statut'] !== 'en_validation') {
            die('Cette demande ne peut pas être traitée actuellement');
        }

        if ($action === 'rejeter') {
            if (empty($motif)) {
                $this->afficherErreurDetail($id, 'Le motif de rejet est obligatoire.');
                return;
            }
            $demandeModel->rejeter($id);
            $historiqueModel->enregistrer($id, $utilisateurId, 'rejete', $demande['etape_courante'], null, $motif);

            $utilisateurModel = new Utilisateur();
            $demandeur = $utilisateurModel->getById($demande['demandeur_id']);
            (new NotificationService())->notifierRejet($demande, $demandeur, $motif);

        } elseif ($action === 'valider') {
            if (empty($signature)) {
                $this->afficherErreurDetail($id, 'La signature est obligatoire pour valider.');
                return;
            }
            $demandeModel->valider($id, $utilisateurId);
            $historiqueModel->enregistrer($id, $utilisateurId, 'valide', $demande['etape_courante'], null, null, $signature);

            (new CircuitNotificationService())->declencherNotificationEtape($id);
        } else {
            die('Action invalide');
        }

        $this->redirect('validation/enAttente');
    }

    private function afficherErreurDetail(int $id, string $erreur): void
    {
        $demandeModel = new Demande();
        $historiqueModel = new HistoriqueStatut();
        $circuitModel = new \App\Models\CircuitValidation();

        $demande = $demandeModel->getById($id);
        $historique = $historiqueModel->getHistoriqueComplet($id);
        $motifRejet = $demande['statut'] === 'rejetee' ? $historiqueModel->getDernierMotifRejet($id) : null;

        $etapeActuelle = null;
        $peutValider = false;
        if ($demande['statut'] === 'en_validation') {
            $etapeActuelle = $circuitModel->getEtape($demande['type_demande_id'], $demande['etape_courante']);
            if ($etapeActuelle && $etapeActuelle['role_nom'] === AuthService::getRoleNom()) {
                $peutValider = true;
            }
        }

        $this->render('demandes/detail', [
            'demande' => $demande,
            'historique' => $historique,
            'motifRejet' => $motifRejet,
            'donnees' => json_decode($demande['donnees_json'], true),
            'etapeActuelle' => $etapeActuelle,
            'peutValider' => $peutValider,
            'peutCloturer' => false,
            'erreurValidation' => $erreur,
        ]);
    }
}