<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Demande;
use App\Models\TypeDemande;
use App\Models\RegleDemandeur;
use App\Models\HistoriqueStatut;
use App\Models\Utilisateur;
use App\Services\AuthService;
use App\Services\CircuitNotificationService;
use App\Models\CircuitValidation;

class DemandeController extends Controller
{
    public function choisirType(): void
    {
        AuthService::exigerConnexion();

        $typeModel = new TypeDemande();
        $regleModel = new RegleDemandeur();
        $circuitModel = new CircuitValidation();
        $utilisateurId = AuthService::getUtilisateurId();

        $tous = $typeModel->getAll();
        $typesAutorises = array_values(array_filter($tous, function ($type) use ($regleModel, $utilisateurId) {
            return $regleModel->verifierAutorisation($utilisateurId, $type['id']);
        }));

        foreach ($typesAutorises as &$type) {
            $type['nb_etapes'] = $circuitModel->getNombreEtapes($type['id']);
        }
        unset($type);

        $this->render('demandes/choisir_type', ['types' => $typesAutorises]);
    }

    public function soumettre(int $typeId): void
    {
        AuthService::exigerConnexion();

        $typeModel = new TypeDemande();
        $regleModel = new RegleDemandeur();
        $utilisateurId = AuthService::getUtilisateurId();

        $type = $typeModel->getById($typeId);
        if (!$type) {
            die('Type de demande introuvable');
        }

        if (!$regleModel->verifierAutorisation($utilisateurId, $typeId)) {
            die('Vous n\'êtes pas autorisé à soumettre ce type de demande');
        }

        if ($this->isPost()) {
            $donnees = $_POST;
            unset($donnees['type_id']);

            $demandeModel = new Demande();
            $demandeId = $demandeModel->soumettre($typeId, $utilisateurId, $donnees);

            $historiqueModel = new HistoriqueStatut();
            $historiqueModel->enregistrer($demandeId, $utilisateurId, 'soumis', 1);

            (new CircuitNotificationService())->declencherNotificationEtape($demandeId);

            $this->redirect('demande/detail/' . $demandeId);
            return;
        }

        $vueFormulaire = 'demandes/formulaire_' . $this->slugType($type['nom']);
        $this->render($vueFormulaire, ['type' => $type]);
    }

    public function mesDemandes(): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $utilisateurId = AuthService::getUtilisateurId();
        $demandes = $demandeModel->getByDemandeur($utilisateurId);
        $stats = $demandeModel->getStatistiquesParStatutPourDemandeur($utilisateurId);

        $this->render('demandes/liste', ['demandes' => $demandes, 'stats' => $stats]);
    }

    public function detail(int $id): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $historiqueModel = new HistoriqueStatut();
        $circuitModel = new CircuitValidation();
        $utilisateurModel = new Utilisateur();

        $demande = $demandeModel->getById($id);
        if (!$demande) {
            die('Demande introuvable');
        }

        $historique = $historiqueModel->getHistoriqueComplet($id);
        $motifRejet = $demande['statut'] === 'rejetee'
            ? $historiqueModel->getDernierMotifRejet($id)
            : null;

        $etapeActuelle = null;
        $peutValider = false;
        if ($demande['statut'] === 'en_validation') {
            $etapeActuelle = $circuitModel->getEtape($demande['type_demande_id'], $demande['etape_courante']);
            if ($etapeActuelle && $etapeActuelle['role_nom'] === AuthService::getRoleNom()) {
                $peutValider = true;
            }
        }

        $peutCloturer = $demande['statut'] === 'validee' && AuthService::getRoleNom() === 'Service Informatique';

        $demandeurInfo = $utilisateurModel->getById($demande['demandeur_id']);
        $circuitEtapes = $circuitModel->getByTypeDemande($demande['type_demande_id']);

        $this->render('demandes/detail', [
            'demande' => $demande,
            'historique' => $historique,
            'motifRejet' => $motifRejet,
            'donnees' => json_decode($demande['donnees_json'], true),
            'etapeActuelle' => $etapeActuelle,
            'peutValider' => $peutValider,
            'peutCloturer' => $peutCloturer,
            'demandeurRole' => $demandeurInfo['role_nom'] ?? '',
            'circuitEtapes' => $circuitEtapes,
        ]);
    }

    public function corriger(int $id): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $demande = $demandeModel->getById($id);

        if (!$demande || $demande['statut'] !== 'rejetee') {
            die('Cette demande ne peut pas être corrigée');
        }
        if ((int)$demande['demandeur_id'] !== AuthService::getUtilisateurId()) {
            die('Action non autorisée');
        }

        if ($this->isPost()) {
            $nouvellesDonnees = $_POST;
            unset($nouvellesDonnees['id']);

            $demandeModel->resoumettre($id, $nouvellesDonnees);

            $historiqueModel = new HistoriqueStatut();
            $historiqueModel->enregistrer($id, AuthService::getUtilisateurId(), 'resoumis', $demande['etape_courante']);

            (new CircuitNotificationService())->declencherNotificationEtape($id);

            $this->redirect('demande/detail/' . $id);
            return;
        }

        $this->render('demandes/corriger', [
            'demande' => $demande,
            'donnees' => json_decode($demande['donnees_json'], true),
        ]);
    }

    private function slugType(string $nom): string
    {
        $map = [
            'Article Produit Fini' => 'produit_fini',
            'Article MP/EMB/PDR/LABO/Autre' => 'mp_emb_pdr_labo',
            'Fournisseur Standard' => 'fournisseur',
            'Fournisseur Amont Laitier' => 'fournisseur_amont_laitier',
            'Client Dépositaire' => 'client',
            'Client CHR' => 'client',
            'Client GMS' => 'client',
        ];
        return $map[$nom] ?? 'generique';
    }

    public function pdf(int $id): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $demande = $demandeModel->getById($id);

        if (!$demande || empty($demande['pdf_path']) || !file_exists($demande['pdf_path'])) {
            die('PDF introuvable pour cette demande');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="fiche_demande_' . $id . '.pdf"');
        header('Content-Length: ' . filesize($demande['pdf_path']));
        readfile($demande['pdf_path']);
        exit;
    }
}