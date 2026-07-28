<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Demande;
use App\Models\HistoriqueStatut;
use App\Models\Utilisateur;
use App\Services\AuthService;
use App\Services\PdfService;
use App\Services\NotificationService;

class ClotureController extends Controller
{
    public function enAttente(): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $demandes = $demandeModel->getValideesEnAttenteCloture();

        $flashSuccess = $_SESSION['flash_cloture'] ?? null;
        unset($_SESSION['flash_cloture']);

        $this->render('cloture/liste', [
            'demandes' => $demandes,
            'flashSuccess' => $flashSuccess,
            'maintenant' => date('d/m/Y à H:i'),
        ]);
    }

    public function cloturer(int $id): void
    {
        AuthService::exigerConnexion();

        if (!$this->isPost()) {
            die('Méthode non autorisée');
        }

        $codeSageX3 = $this->input('code_sage_x3');
        if (empty($codeSageX3)) {
            die('Le code Sage X3 est requis pour clôturer');
        }

        $utilisateurId = AuthService::getUtilisateurId();

        $demandeModel = new Demande();
        $historiqueModel = new HistoriqueStatut();

        $demandeModel->cloturer($id, $utilisateurId, $codeSageX3);
        $historiqueModel->enregistrer($id, $utilisateurId, 'cloture');

        $demande = $demandeModel->getById($id);
        $historique = $historiqueModel->getHistoriqueComplet($id);
        $signatures = $historiqueModel->getValidationsAvecSignature($id);

        $cheminPdf = (new PdfService())->genererFichePDF($demande, $historique, $signatures);
        $demandeModel->enregistrerCheminPDF($id, $cheminPdf);

        $utilisateurModel = new Utilisateur();
        $demandeur = $utilisateurModel->getById($demande['demandeur_id']);
        (new NotificationService())->notifierCloture($demande, $demandeur, $codeSageX3);

        $_SESSION['flash_cloture'] = "Demande #{$id} clôturée avec succès.";

        $this->redirect('demande/pdf/' . $id);
    }
}