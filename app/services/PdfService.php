<?php

namespace App\Services;

use Mpdf\Mpdf;

class PdfService
{
    private function getSections(string $typeNom): array
    {
        if (strpos($typeNom, 'Produit Fini') !== false) {
            return [
                'Informations générales' => ['code_article' => 'Code Article', 'designation' => 'Désignation', 'code_barre' => 'Code Barre', 'categorie' => 'Catégorie', 'famille' => 'Famille', 'sous_famille' => 'Sous famille', 'marque' => 'Marque'],
                'Colisage' => ['volume_ml' => 'Volume (ML)', 'unite' => 'Unité', 'unite_casier' => 'Unité/Casier', 'casier_palette' => 'Casier/Palette', 'unite_palette' => 'Unité/Palette'],
                'Tarifs' => ['pu_ttc' => 'PU TTC', 'tva' => 'TVA', 'commission' => 'Commission', 'remise_depositaires' => 'Remise Dépositaires', 'remise_bim' => 'Remise BIM', 'tarif_acima' => 'Tarif ACIMA', 'tarif_marjane' => 'Tarif MARJANE', 'tarif_carrefour' => 'Tarif CARREFOUR', 'tarif_kazyon' => 'Tarif KAZYON', 'autres_tarifs_1' => 'Autres Tarifs', 'autres_tarifs_2' => 'Autres Tarifs', 'autres_tarifs_3' => 'Autres Tarifs'],
                'Fiche Technique' => ['composition_mp' => 'Composition MP'],
                'Compta générale' => ['compte_comptable' => 'Compte Comptable', 'compte_analytique' => 'Compte Analytique'],
            ];
        }

        if (strpos($typeNom, 'MP/EMB/PDR/LABO') !== false) {
            return [
                'Identification du produit' => ['code_article_systeme' => 'Code Article système'],
                'Informations Achat' => ['designation' => 'Désignation', 'gestion_stock' => 'Gestion en stock', 'categorie' => 'Catégorie', 'level_0' => 'Level 0', 'level_1' => 'Level 1', 'level_2' => 'Level 2', 'level_3' => 'Level 3'],
                'Informations Achats / Logistique' => ['fournisseur_principal' => 'Fournisseur principal', 'prix_achat_ht_brut' => "Prix d'achat HT Brut", 'duree_vie' => 'Durée de vie'],
                'Informations Comptabilité Analytique' => ['axe_centre_cout' => 'Axe Centre de coût', 'axe_parc_auto' => 'Axe Parc Auto', 'axe_projet' => 'Axe Projet'],
                'Stockage' => ['unite_achat' => "Unité d'achat", 'unite_stockage' => 'Unité de stockage', 'stock_minimum' => 'Stock minimum', 'stock_maximum' => 'Stock maximum', 'compta_achat' => 'Compta Achat', 'nature_achat' => 'Nature achat', 'tva' => 'TVA'],
            ];
        }

        if (strpos($typeNom, 'Fournisseur Amont Laitier') !== false) {
            return [
                'Informations générales' => ['code_fournisseur' => 'Code fournisseur', 'nom' => 'Nom', 'prenom' => 'Prénom', 'categorie' => 'Catégorie', 'cin' => 'N° CIN', 'adresse' => 'Adresse', 'rib' => 'RIB', 'type_producteur' => 'Type de producteur', 'zone' => 'Zone', 'type_bac_lait' => 'Type de Bac à Lait'],
            ];
        }

        if (strpos($typeNom, 'Fournisseur') !== false) {
            return [
                'Informations générales' => ['code_fournisseur' => 'Code fournisseur', 'raison_sociale' => 'Raison sociale', 'categorie' => 'Catégorie', 'nom_poste_contact' => 'Nom et poste du contact', 'adresse' => 'Adresse', 'email' => 'E-mail', 'adresse_livraison' => 'Adresse livraison', 'identifiant_fiscal' => 'Identifiant fiscal', 'patente' => 'Patente', 'ice' => 'ICE', 'registre_commerce' => 'Registre de commerce', 'fax' => 'Fax', 'pays' => 'Pays', 'ville' => 'Ville', 'tel_mobile' => 'TEL Mobile', 'tel_fixe' => 'TEL FIXE'],
                'Modalités de règlement' => ['mode_paiement' => 'Mode de paiement', 'delai_paiement' => 'Délai de paiement', 'devise_reglement' => 'Devise de règlement', 'categorie_fournisseur' => 'Catégorie fournisseur'],
                'Informations facultatives' => ['banque' => 'Banque', 'agence' => 'Agence', 'rib' => 'RIB', 'ville_facultatif' => 'Ville', 'commentaire' => 'Commentaire'],
            ];
        }

        if (strpos($typeNom, 'Client') !== false) {
            return [
                'Informations générales' => ['identite' => 'Nom / Distributeur', 'categorie' => 'Catégorie', 'ice_cin' => 'I.C.E/C.I.N', 'adresse' => 'Adresse', 'agence' => 'Agence', 'code_edi' => 'Code EDI'],
                'Conditions financières' => ['plafond_credit' => 'Plafond de crédit', 'cheque_caution' => 'Chèque de caution', 'payeur' => 'Payeur'],
            ];
        }

        return [];
    }

    private function getTauxRemise(array $donnees): array
    {
        $taux = [];
        for ($i = 1; $i <= 10; $i++) {
            $article = $donnees["remise_article_$i"] ?? '';
            $remise = $donnees["remise_taux_$i"] ?? '';
            if ($article !== '' || $remise !== '') {
                $taux[] = [$article, $remise];
            }
        }
        return $taux;
    }

    public function genererFichePDF(array $demande, array $historique, array $signatures = []): string
    {
        $mpdf = new Mpdf(['margin_top' => 40, 'margin_bottom' => 20]);

        $donnees = json_decode($demande['donnees_json'], true) ?: [];
        $sections = $this->getSections($demande['type_nom']);
        $tauxRemise = $this->getTauxRemise($donnees);

        $badges = [
            'soumise' => '#6b7488', 'en_validation' => '#f59e0b',
            'rejetee' => '#ef4444', 'validee' => '#3b82f6', 'cloturee' => '#22c55e',
        ];
        $couleurStatut = $badges[$demande['statut']] ?? '#6b7488';

        $logoPath = PROJECT_ROOT . '/public/assets/img/logo.png';
        $logoTag = file_exists($logoPath)
            ? '<img src="' . $logoPath . '" width="70">'
            : '<div style="font-size:20px;font-weight:bold;color:#0a5ca8;">MEDMILK</div>';

        $html = '
        <style>
            body { font-family: sans-serif; color: #1a1a1a; font-size: 10.5px; }
            .header-table { width: 100%; border: 2px solid #1a1a1a; margin-bottom: 15px; }
            .header-table td { padding: 8px 12px; vertical-align: middle; }
            .fiche-title { font-size: 19px; font-weight: bold; color: #0a5ca8; text-align: center; }
            .fiche-meta { font-size: 9px; text-align: right; border-left: 1px solid #1a1a1a; }
            .badge-statut { display: inline-block; padding: 3px 12px; border-radius: 10px; background-color: ' . $couleurStatut . '; color: #ffffff; font-size: 9.5px; font-weight: bold; }
            .info-table { width: 100%; margin-bottom: 14px; }
            .info-table td { padding: 3px 0; font-size: 10.5px; }
            .info-label { color: #6b7488; width: 140px; }
            .section-bar { background-color: #dce9f7; padding: 6px 10px; font-weight: bold; font-size: 10.5px; color: #0a5ca8; margin-top: 14px; border-left: 4px solid #0a5ca8; }
            table.data { width: 100%; border-collapse: collapse; }
            table.data td { padding: 5px 10px; border-bottom: 0.5px solid #dcdfe6; font-size: 10px; }
            table.data td.champ { color: #6b7488; width: 200px; }
            table.remise { width: 100%; border-collapse: collapse; margin-top: 4px; }
            table.remise th { background-color: #1a1a2e; color: #fff; padding: 5px 8px; font-size: 9px; text-align: left; }
            table.remise td { padding: 5px 8px; border-bottom: 0.5px solid #dcdfe6; font-size: 9.5px; }
            .sign-title { background-color: #1a1a2e; color: #fff; padding: 6px 10px; font-size: 10.5px; font-weight: bold; margin-top: 20px; }
            table.sign { width: 100%; border-collapse: collapse; margin-top: 4px; }
            table.sign th { background-color: #f1f4fa; padding: 5px 8px; font-size: 9px; text-align: left; color: #6b7488; text-transform: uppercase; }
            table.sign td { padding: 8px; border-bottom: 0.5px solid #dcdfe6; font-size: 9.5px; vertical-align: middle; }
            .sign-img { border: 0.5px solid #dcdfe6; border-radius: 4px; background: #fff; }
            .no-sign { color: #9aa3b8; font-style: italic; font-size: 9px; }
            .footer-note { margin-top: 24px; padding-top: 8px; border-top: 0.5px solid #dcdfe6; color: #9aa3b8; font-size: 8.5px; text-align: center; }
        </style>

        <table class="header-table">
            <tr>
                <td width="90">' . $logoTag . '</td>
                <td class="fiche-title">Fiche ' . htmlspecialchars($demande['type_nom']) . '</td>
                <td class="fiche-meta" width="140">
                    Fiche : DEM-' . str_pad($demande['id'], 4, '0', STR_PAD_LEFT) . '<br>
                    Date : ' . date('d/m/Y') . '
                </td>
            </tr>
        </table>

        <table class="info-table">
            <tr><td class="info-label">N° demande</td><td><strong>#' . htmlspecialchars($demande['id']) . '</strong></td></tr>
            <tr><td class="info-label">Demandeur</td><td>' . htmlspecialchars($demande['demandeur_prenom'] . ' ' . $demande['demandeur_nom']) . '</td></tr>
            <tr><td class="info-label">Statut</td><td><span class="badge-statut">' . strtoupper($demande['statut']) . '</span></td></tr>';

        if (!empty($demande['code_sage_x3'])) {
            $html .= '<tr><td class="info-label">Code Sage X3</td><td><strong>' . htmlspecialchars($demande['code_sage_x3']) . '</strong></td></tr>';
        }
        $html .= '</table>';

        foreach ($sections as $titre => $champs) {
    $html .= '<div class="section-bar">' . htmlspecialchars($titre) . '</div>';

    if ($titre === 'Nomenclature des composants') {
        $composants = \App\Services\FormSections::getComposants($donnees);
        if (!empty($composants)) {
            $html .= '<table class="data"><tr><td class="champ"><strong>Code Article</strong></td><td><strong>Désignation</strong></td></tr>';
            foreach ($composants as [$code, $desig]) {
                $html .= '<tr><td class="champ">' . htmlspecialchars($code) . '</td><td>' . htmlspecialchars($desig) . '</td></tr>';
            }
            $html .= '</table>';
        } else {
            $html .= '<table class="data"><tr><td class="champ">Aucun composant renseigné</td></tr></table>';
        }
        continue;
    }
    if ($titre === 'Taux de remise' && empty($champs)) {
        $lignesTarif = \App\Services\FormSections::getLignesTarif($donnees);
        if (!empty($lignesTarif)) {
            $html .= '<table class="data"><tr><td class="champ"><strong>Article</strong></td><td><strong>Code</strong></td><td><strong>Famille</strong></td><td><strong>Sous famille</strong></td><td><strong>Remise</strong></td><td><strong>Prix</strong></td></tr>';
            foreach ($lignesTarif as [$art, $code, $fam, $sfam, $rem, $prix]) {
                $html .= '<tr><td class="champ">' . htmlspecialchars($art) . '</td><td>' . htmlspecialchars($code) . '</td><td>' . htmlspecialchars($fam) . '</td><td>' . htmlspecialchars($sfam) . '</td><td>' . htmlspecialchars($rem) . '</td><td>' . htmlspecialchars($prix) . '</td></tr>';
            }
            $html .= '</table>';
        } else {
            $html .= '<table class="data"><tr><td class="champ">Aucune ligne tarifaire renseignée</td></tr></table>';
        }
        continue;
    }

    $html .= '<table class="data">';
    foreach ($champs as $cle => $label) {
        $valeur = $donnees[$cle] ?? '';
        $html .= '<tr><td class="champ">' . htmlspecialchars($label) . '</td><td>' . htmlspecialchars($valeur !== '' ? $valeur : '—') . '</td></tr>';
    }
    $html .= '</table>';
}

        if (!empty($tauxRemise)) {
            $html .= '<div class="section-bar">Taux de remise</div><table class="remise">
                <tr><th>Article</th><th>Code Article</th><th>Famille</th><th>Sous famille</th><th>Remise (%)</th><th>Tarifs</th></tr>';
            foreach ($tauxRemise as [$article, $codeArticle, $famille, $sousFamille, $remise, $tarif]) {
                $html .= '<tr>
                    <td>' . htmlspecialchars($article) . '</td>
                    <td>' . htmlspecialchars($codeArticle) . '</td>
                    <td>' . htmlspecialchars($famille) . '</td>
                    <td>' . htmlspecialchars($sousFamille) . '</td>
                    <td>' . htmlspecialchars($remise) . '</td>
                    <td>' . htmlspecialchars($tarif) . '</td>
                </tr>';
            }
            $html .= '</table>';
        }

        // Bloc de signatures — une ligne par étape validée, avec la vraie image manuscrite
        $html .= '<div class="sign-title">Validation électronique</div>
        <table class="sign">
            <tr><th width="35%">Étape validée par</th><th width="20%">Date</th><th width="45%">Signature</th></tr>';

        if (empty($signatures)) {
            $html .= '<tr><td colspan="3" class="no-sign">Aucune validation signée enregistrée</td></tr>';
        } else {
            foreach ($signatures as $s) {
                $roleLabel = htmlspecialchars($s['role_nom'] ?? 'Rôle inconnu');
                if (!empty($s['section_circuit'])) {
                    $roleLabel .= ' (' . htmlspecialchars($s['section_circuit']) . ')';
                }
                $html .= '<tr>
                    <td><strong>' . $roleLabel . '</strong></td>
                    <td>' . htmlspecialchars($s['date']) . '</td>
                    <td><img class="sign-img" src="' . $s['signature'] . '" width="130"></td>
                </tr>';
            }
        }
        $html .= '</table>';

        $html .= '<div class="footer-note">Ce document est généré et signé électroniquement par le portail de validation MEDMILK — ' . date('d/m/Y à H:i') . '. Toute modification hors du portail invalide ce document.</div>';

        $mpdf->WriteHTML($html);

        $nomFichier = 'demande_' . $demande['id'] . '_' . time() . '.pdf';
        $cheminComplet = STORAGE_PATH . 'pdf/' . $nomFichier;
        $mpdf->Output($cheminComplet, 'F');

        return $cheminComplet;
    }
}