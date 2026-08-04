<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Portail de validation MEDMILK</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="<?= BASE_URL ?>assets/css/style.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= BASE_URL ?>assets/img/logo.png">
</head>
<body>

<div class="aurora-bg" aria-hidden="true"></div>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>dashboard">
            <img src="<?= BASE_URL ?>assets/img/logo.png" alt="MEDMILK" style="height:45px; width:auto;">
            <span style="color: #000000; font-weight: 800;">MEDMILK<span style="font-weight: 500; color: #000000;"> — Portail de validation</span></span>
        </a>
        <?php if (\App\Services\AuthService::estConnecte()): ?>
        <div class="d-flex align-items-center gap-4">
            <?php if (\App\Services\AuthService::getRoleNom() !== 'Administrateur'): ?>
                <a href="<?= BASE_URL ?>demande/mesDemandes" class="text-decoration-none">Mes demandes</a>
                <a href="<?= BASE_URL ?>validation/enAttente" class="text-decoration-none">À valider</a>
                <a href="<?= BASE_URL ?>delegation/mes" class="text-decoration-none">Mes délégations</a>
            <?php endif; ?>
            <?php if (\App\Services\AuthService::getRoleNom() === 'Service Informatique'): ?>
                <a href="<?= BASE_URL ?>cloture/enAttente" class="text-decoration-none">À clôturer</a>
                <a href="<?= BASE_URL ?>dashboard/suivi" class="text-decoration-none">Suivi</a>
            <?php endif; ?>
            <?php if (\App\Services\AuthService::getRoleNom() === 'Administrateur'): ?>
                <a href="<?= BASE_URL ?>dashboard/suivi" class="text-decoration-none">Suivi</a>
                <a href="<?= BASE_URL ?>admin/circuits" class="text-decoration-none">Circuits</a>
                <a href="<?= BASE_URL ?>admin/utilisateurs" class="text-decoration-none">Utilisateurs</a>
                <a href="<?= BASE_URL ?>admin/parametres" class="text-decoration-none">Paramètres</a>
            <?php endif; ?>
            <span style="width:1px; height:20px; background: var(--border-subtle);"></span>
            <span style="color: var(--text-primary); font-weight:600; font-size:0.9rem;"><?= htmlspecialchars($_SESSION['utilisateur_nom']) ?></span>
            <a href="<?= BASE_URL ?>auth/logout" class="btn btn-outline-light btn-sm">Déconnexion</a>
        </div>
        <?php endif; ?>
    </div>
</nav>

<div class="container pb-5 pt-4">