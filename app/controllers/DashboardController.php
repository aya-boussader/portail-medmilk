<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Demande;
use App\Models\TypeDemande;
use App\Models\Utilisateur;
use App\Models\Delegation;
use App\Services\AuthService;

class DashboardController extends Controller
{
    public function index(): void
    {
        AuthService::exigerConnexion();

        $demandeModel = new Demande();
        $role = AuthService::getRoleNom();
        $utilisateurId = AuthService::getUtilisateurId();

        $donnees = [];

        if ($role !== 'Administrateur') {
            $donnees['mesDemandes'] = $demandeModel->getByDemandeur($utilisateurId);
            $donnees['nbDelegationsMoi'] = (new \App\Models\Delegation())->getCountActivesParAbsent($utilisateurId);
            if ($role !== null) {
                $donnees['aValider'] = $demandeModel->getEnAttentePourRole($role);
            }
        }

        if ($role === 'Service Informatique') {
            $donnees['aCloturer'] = $demandeModel->getValideesEnAttenteCloture();
        }

        if ($role === 'Administrateur') {
            $typeModel = new TypeDemande();
            $utilisateurModel = new Utilisateur();
            $delegationModel = new Delegation();

            $donnees['nbCircuits'] = $typeModel->getCountAll();
            $donnees['utilisateursCounts'] = $utilisateurModel->getCounts();
            $donnees['nbDelegationsActives'] = $delegationModel->getCountActives();
        }

        $this->render('dashboard/index', $donnees);
    }

    public function suivi(): void
    {
        AuthService::exigerConnexion();

        $role = AuthService::getRoleNom();
        if (!in_array($role, ['Administrateur', 'Service Informatique'], true)) {
            die('Accès réservé aux administrateurs et au service informatique');
        }

        $demandeModel = new Demande();
        $toutes = $demandeModel->getToutesAvecContexte();

        // Options de filtre (déduites des données réelles)
        $typesOptions = [];
        $demandeursOptions = [];
        $departementsOptions = [];
        foreach ($toutes as $d) {
            $typesOptions[$d['type_demande_id']] = $d['type_nom'];
            $demandeursOptions[$d['demandeur_id']] = $d['demandeur_prenom'] . ' ' . $d['demandeur_nom'];
            $departementsOptions[$d['departement']] = $d['departement'];
        }
        asort($typesOptions);
        asort($demandeursOptions);
        asort($departementsOptions);

        // Lecture des filtres
        $periode = $_GET['periode'] ?? 'tout';
        $filtreType = $_GET['type_id'] ?? '';
        $filtreStatut = $_GET['statut'] ?? '';
        $filtreDemandeur = $_GET['demandeur_id'] ?? '';
        $filtreDept = $_GET['departement'] ?? '';

        [$dateDebut, $dateFin, $prevDebut, $prevFin] = $this->calculerPeriode($periode);

        $filtrer = function (array $liste, ?string $debut, ?string $fin) use ($filtreType, $filtreStatut, $filtreDemandeur, $filtreDept) {
            return array_values(array_filter($liste, function ($d) use ($debut, $fin, $filtreType, $filtreStatut, $filtreDemandeur, $filtreDept) {
                if ($debut && $d['date_creation'] < $debut) return false;
                if ($fin && $d['date_creation'] > $fin) return false;
                if ($filtreType !== '' && (int) $d['type_demande_id'] !== (int) $filtreType) return false;
                if ($filtreStatut !== '' && $d['statut'] !== $filtreStatut) return false;
                if ($filtreDemandeur !== '' && (int) $d['demandeur_id'] !== (int) $filtreDemandeur) return false;
                if ($filtreDept !== '' && $d['departement'] !== $filtreDept) return false;
                return true;
            }));
        };

        $filtrees = $filtrer($toutes, $dateDebut, $dateFin);
        $precedentes = $prevDebut ? $filtrer($toutes, $prevDebut, $prevFin) : null;

        // Statistiques calculées en PHP
        $total = count($filtrees);
        $parStatut = ['soumise' => 0, 'en_validation' => 0, 'rejetee' => 0, 'validee' => 0, 'cloturee' => 0];
        $parType = [];
        $delais = [];
        foreach ($filtrees as $d) {
            $parStatut[$d['statut']] = ($parStatut[$d['statut']] ?? 0) + 1;
            $parType[$d['type_nom']] = ($parType[$d['type_nom']] ?? 0) + 1;
            if ($d['statut'] === 'cloturee' && $d['date_cloture']) {
                $delais[] = (strtotime($d['date_cloture']) - strtotime($d['date_creation'])) / 3600;
            }
        }
        $enCours = $parStatut['en_validation'];
        $rejetees = $parStatut['rejetee'];
        $cloturees = $parStatut['cloturee'];
        $tauxRejet = $total > 0 ? round(($rejetees / $total) * 100, 1) : 0;
        $delaiMoyen = !empty($delais) ? array_sum($delais) / count($delais) : null;

        $deltaTotal = $precedentes !== null ? $total - count($precedentes) : null;

        $this->render('dashboard/suivi', [
            'demandes' => $filtrees,
            'total' => $total,
            'enCours' => $enCours,
            'rejetees' => $rejetees,
            'cloturees' => $cloturees,
            'tauxRejet' => $tauxRejet,
            'delaiMoyen' => $delaiMoyen,
            'parStatut' => $parStatut,
            'parType' => $parType,
            'deltaTotal' => $deltaTotal,
            'typesOptions' => $typesOptions,
            'demandeursOptions' => $demandeursOptions,
            'departementsOptions' => $departementsOptions,
            'periode' => $periode,
            'filtreType' => $filtreType,
            'filtreStatut' => $filtreStatut,
            'filtreDemandeur' => $filtreDemandeur,
            'filtreDept' => $filtreDept,
        ]);
    }

    private function calculerPeriode(string $periode): array
    {
        $now = new \DateTime();
        switch ($periode) {
            case 'today':
                $debut = (clone $now)->setTime(0, 0, 0);
                $fin = $now;
                $prevDebut = (clone $debut)->modify('-1 day');
                $prevFin = (clone $debut)->modify('-1 second');
                break;
            case '7j':
                $debut = (clone $now)->modify('-6 days')->setTime(0, 0, 0);
                $fin = $now;
                $prevFin = (clone $debut)->modify('-1 second');
                $prevDebut = (clone $debut)->modify('-7 days');
                break;
            case '30j':
                $debut = (clone $now)->modify('-29 days')->setTime(0, 0, 0);
                $fin = $now;
                $prevFin = (clone $debut)->modify('-1 second');
                $prevDebut = (clone $debut)->modify('-30 days');
                break;
            case 'annee':
                $debut = new \DateTime($now->format('Y') . '-01-01 00:00:00');
                $fin = $now;
                $prevDebut = new \DateTime(($now->format('Y') - 1) . '-01-01 00:00:00');
                $prevFin = new \DateTime(($now->format('Y') - 1) . '-12-31 23:59:59');
                break;
            default:
                return [null, null, null, null];
        }
        return [$debut->format('Y-m-d H:i:s'), $fin->format('Y-m-d H:i:s'), $prevDebut->format('Y-m-d H:i:s'), $prevFin->format('Y-m-d H:i:s')];
    }
}