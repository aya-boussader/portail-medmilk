<?php

namespace App\Services;

use App\Models\Demande;
use App\Models\CircuitValidation;
use App\Models\Utilisateur;

class CircuitNotificationService
{
    public function declencherNotificationEtape(int $demandeId): void
    {
        $demandeModel = new Demande();
        $circuitModel = new CircuitValidation();
        $utilisateurModel = new Utilisateur();
        $notifService = new NotificationService();

        $demande = $demandeModel->getById($demandeId);

        if ($demande['statut'] === 'validee') {
            $utilisateursIT = $utilisateurModel->getByRoleNom('Service Informatique');
            foreach ($utilisateursIT as $it) {
                $notifService->notifierServiceInformatique($demande, $it);
            }
            return;
        }

        $etape = $circuitModel->getEtape($demande['type_demande_id'], $demande['etape_courante']);
        if (!$etape) {
            return;
        }

        $validateurs = $utilisateurModel->getByRoleNom($etape['role_nom']);
        foreach ($validateurs as $validateur) {
            $notifService->notifierNouvelleEtape($demande, $validateur);
        }
    }
}