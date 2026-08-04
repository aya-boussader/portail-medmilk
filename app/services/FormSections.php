<?php

namespace App\Services;

class FormSections
{
    public static function getSections(string $typeNom): array
    {
        if (strpos($typeNom, 'Produit Fini') !== false) {
            return [
                'Informations générales' => ['code_article' => 'Code Article', 'designation' => 'Désignation', 'code_barre' => 'Code Barre', 'categorie' => 'Catégorie', 'famille' => 'Famille', 'sous_famille' => 'Sous famille', 'marque' => 'Marque'],
                'Colisage' => ['volume_ml' => 'Volume (ML)', 'unite' => 'Unité', 'unite_casier' => 'Unité/Casier', 'casier_palette' => 'Casier/Palette', 'unite_palette' => 'Unité/Palette'],
                'Tarifs' => ['pu_ttc' => 'PU TTC', 'tva' => 'TVA', 'commission' => 'Commission', 'remise_depositaires' => 'Remise Dépositaires', 'remise_bim' => 'Remise BIM', 'tarif_acima' => 'Tarif ACIMA', 'tarif_marjane' => 'Tarif MARJANE', 'tarif_carrefour' => 'Tarif CARREFOUR', 'tarif_kazyon' => 'Tarif KAZYON', 'autres_tarifs_1' => 'Autres Tarifs', 'autres_tarifs_2' => 'Autres Tarifs', 'autres_tarifs_3' => 'Autres Tarifs'],
                'Nomenclature des composants' => [],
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
                'Informations générales' => [
                    'code_fournisseur' => 'Code fournisseur', 'nom' => 'Nom', 'prenom' => 'Prénom', 'categorie' => 'Catégorie',
                    'cin' => 'N° CIN', 'adresse' => 'Adresse', 'rib' => 'RIB',
                    'type_producteur' => 'Type de producteur',
                    'zone' => 'Zone', 'tourniquet' => 'Tourniquet',
                    'type_bac_lait' => 'Type de Bac à Lait',
                ],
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
                'Informations générales' => [
                    'identite' => 'Nom / Distributeur', 'categorie' => 'Catégorie',
                    'identifiant_fiscal' => 'Identifiant fiscal', 'patente' => 'Patente',
                    'email' => 'E-mail', 'tel' => 'Téléphone', 'identifiant_externe' => 'Identifiant externe',
                    'adresse' => 'Adresse', 'agence' => 'Agence', 'code_edi' => 'Code EDI',
                ],
                'Conditions financières' => ['plafond_credit' => 'Plafond de crédit', 'cheque_caution' => 'Chèque de caution', 'payeur_site' => 'Payeur/Site'],
            ];
        }
        if (strpos($typeNom, 'Tarif') !== false) {
            return [
                'Taux de remise' => [],
            ];
        }

        return [];
    }

    public static function getTauxRemise(array $donnees): array
    {
        $taux = [];
        for ($i = 1; $i <= 10; $i++) {
            $article = $donnees["remise_article_$i"] ?? '';
            $codeArticle = $donnees["remise_code_article_$i"] ?? '';
            $famille = $donnees["remise_famille_$i"] ?? '';
            $sousFamille = $donnees["remise_sous_famille_$i"] ?? '';
            $remise = $donnees["remise_taux_$i"] ?? '';
            $tarif = $donnees["remise_tarif_$i"] ?? '';

            if ($article !== '' || $codeArticle !== '' || $famille !== '' || $sousFamille !== '' || $remise !== '' || $tarif !== '') {
                $taux[] = [$article, $codeArticle, $famille, $sousFamille, $remise, $tarif];
            }
        }
        return $taux;
    }

    public static function getComposants(array $donnees): array
    {
        $codes = $donnees['composant_code'] ?? [];
        $designations = $donnees['composant_designation'] ?? [];
        if (!is_array($codes)) $codes = [$codes];
        if (!is_array($designations)) $designations = [$designations];

        $result = [];
        $max = max(count($codes), count($designations));
        for ($i = 0; $i < $max; $i++) {
            $code = $codes[$i] ?? '';
            $desig = $designations[$i] ?? '';
            if ($code !== '' || $desig !== '') {
                $result[] = [$code, $desig];
            }
        }
        return $result;
    }

    public static function getLignesTarif(array $donnees): array
    {
        $articles = $donnees['tarif_article'] ?? [];
        $codes = $donnees['tarif_code_article'] ?? [];
        $familles = $donnees['tarif_famille'] ?? [];
        $sousFamilles = $donnees['tarif_sous_famille'] ?? [];
        $remises = $donnees['tarif_remise'] ?? [];
        $prix = $donnees['tarif_prix'] ?? [];

        foreach ([&$articles, &$codes, &$familles, &$sousFamilles, &$remises, &$prix] as &$arr) {
            if (!is_array($arr)) $arr = [$arr];
        }
        unset($arr);

        $max = max(count($articles), count($codes), count($familles), count($sousFamilles), count($remises), count($prix));
        $result = [];
        for ($i = 0; $i < $max; $i++) {
            $ligne = [
                $articles[$i] ?? '', $codes[$i] ?? '', $familles[$i] ?? '',
                $sousFamilles[$i] ?? '', $remises[$i] ?? '', $prix[$i] ?? '',
            ];
            if (implode('', $ligne) !== '') {
                $result[] = $ligne;
            }
        }
        return $result;
    }
}