<?php
function typeIcon($nom) {
    if (strpos($nom, 'Produit Fini') !== false) return 'ti-milk';
    if (strpos($nom, 'MP/EMB') !== false) return 'ti-box';
    if (strpos($nom, 'Amont Laitier') !== false) return 'ti-truck';
    if (strpos($nom, 'Fournisseur') !== false) return 'ti-truck-delivery';
    if (strpos($nom, 'Client') !== false) return 'ti-users';
    return 'ti-file-text';
}
$nbTypes = count($types);
?>

<div class="fade-in fade-in-1 mb-4">
    <h3 class="mb-1">Nouvelle demande</h3>
    <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0;">
        Sélectionnez le type de donnée que vous souhaitez créer ou modifier.
    </p>
</div>

<?php if (empty($types)): ?>

    <div class="empty-state fade-in fade-in-2">
        <div class="empty-icon"><i class="ti ti-file-off"></i></div>
        <h5>Aucun type disponible</h5>
        <p>Votre rôle ne vous permet de soumettre aucun type de demande pour le moment.</p>
    </div>

<?php elseif ($nbTypes === 1): ?>

    <div class="row justify-content-center">
        <?php $type = $types[0]; ?>
        <div class="col-md-5 fade-in fade-in-2">
            <a href="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="type-card">
                <div class="feature-icon-circle"><i class="ti <?= typeIcon($type['nom']) ?>"></i></div>
                <h6><?= htmlspecialchars($type['nom']) ?></h6>
                <p><?= htmlspecialchars($type['description'] ?? '') ?></p>
                <div class="type-meta"><i class="ti ti-git-branch me-1"></i><?= $type['nb_etapes'] ?> étape<?= $type['nb_etapes'] > 1 ? 's' : '' ?> de validation</div>
                <span class="type-cta">Commencer <i class="ti ti-arrow-right"></i></span>
            </a>
        </div>
    </div>

<?php else: ?>

    <div class="row g-4">
        <?php foreach ($types as $i => $type): ?>
        <div class="col-md-4 col-sm-6 fade-in fade-in-<?= min(4, ($i % 4) + 1) ?>">
            <a href="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="type-card">
                <div class="feature-icon-circle"><i class="ti <?= typeIcon($type['nom']) ?>"></i></div>
                <h6><?= htmlspecialchars($type['nom']) ?></h6>
                <p><?= htmlspecialchars($type['description'] ?? '') ?></p>
                <div class="type-meta"><i class="ti ti-git-branch me-1"></i><?= $type['nb_etapes'] ?> étape<?= $type['nb_etapes'] > 1 ? 's' : '' ?> de validation</div>
                <span class="type-cta">Sélectionner <i class="ti ti-arrow-right"></i></span>
            </a>
        </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>