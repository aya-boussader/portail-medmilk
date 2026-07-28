<div class="dash-header fade-in fade-in-1">
    <h3>Tableau de bord</h3>
    <?php if (\App\Services\AuthService::getRoleNom() !== 'Administrateur'): ?>
        <a href="<?= BASE_URL ?>demande/choisirType" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Nouvelle demande
        </a>
    <?php endif; ?>
</div>

<?php if (\App\Services\AuthService::getRoleNom() === 'Administrateur'): ?>

    <p class="fade-in fade-in-1" style="color: var(--text-secondary); font-size: 0.88rem; margin-top: -1rem; margin-bottom: 1.75rem;">
        <?= $nbCircuits ?> types de demande paramétrés · <?= $utilisateursCounts['actifs'] ?> utilisateurs actifs · <?= $nbDelegationsActives ?> délégation<?= $nbDelegationsActives > 1 ? 's' : '' ?> en cours
    </p>

    <div class="row g-4 justify-content-center">
        <div class="col-md-4 fade-in fade-in-2">
            <a href="<?= BASE_URL ?>admin/circuits" class="type-card">
                <div class="feature-icon-circle"><i class="ti ti-route"></i></div>
                <h6>Circuits de validation</h6>
                <p>Configurer l'ordre des validateurs par type de demande</p>
                <div class="type-meta"><?= $nbCircuits ?> types configurés</div>
                <span class="type-cta">Gérer <i class="ti ti-arrow-right"></i></span>
            </a>
        </div>
        <div class="col-md-4 fade-in fade-in-3">
            <a href="<?= BASE_URL ?>admin/utilisateurs" class="type-card">
                <div class="feature-icon-circle"><i class="ti ti-users"></i></div>
                <h6>Utilisateurs</h6>
                <p>Créer et gérer les comptes du portail</p>
                <div class="type-meta"><?= $utilisateursCounts['actifs'] ?> actifs · <?= $utilisateursCounts['desactives'] ?> désactivés</div>
                <span class="type-cta">Gérer <i class="ti ti-arrow-right"></i></span>
            </a>
        </div>
        <div class="col-md-4 fade-in fade-in-4">
            <a href="<?= BASE_URL ?>admin/delegations" class="type-card">
                <div class="feature-icon-circle"><i class="ti ti-user-exclamation"></i></div>
                <h6>Délégations</h6>
                <p>Gérer les remplacements de validateurs absents</p>
                <div class="type-meta"><?= $nbDelegationsActives ?> active<?= $nbDelegationsActives > 1 ? 's' : '' ?></div>
                <span class="type-cta">Gérer <i class="ti ti-arrow-right"></i></span>
            </a>
        </div>
    </div>

<?php else: ?>

    <div class="row g-4">
        <?php if (isset($mesDemandes)): ?>
        <div class="col-md-4 fade-in fade-in-2">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="ti ti-file-text"></i></div>
                <div class="kpi-title">Mes demandes</div>
                <div class="kpi-value" data-count="<?= count($mesDemandes) ?>">0</div>
                <div class="kpi-sub">Demandes créées</div>
                <a href="<?= BASE_URL ?>demande/mesDemandes" class="kpi-link">Voir les détails <i class="ti ti-arrow-right"></i></a>
            </div>
        </div>
        <?php endif; ?>

        <?php if (isset($aValider)): ?>
        <div class="col-md-4 fade-in fade-in-3">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="ti ti-checklist"></i></div>
                <div class="kpi-title">Demandes à valider</div>
                <div class="kpi-value" data-count="<?= count($aValider) ?>">0</div>
                <div class="kpi-sub">En attente de votre décision</div>
                <a href="<?= BASE_URL ?>validation/enAttente" class="kpi-link">Voir les détails <i class="ti ti-arrow-right"></i></a>
            </div>
        </div>
        <?php endif; ?>

        <?php if (isset($aCloturer)): ?>
        <div class="col-md-4 fade-in fade-in-4">
            <div class="kpi-card">
                <div class="kpi-icon"><i class="ti ti-clipboard-check"></i></div>
                <div class="kpi-title">À clôturer</div>
                <div class="kpi-value" data-count="<?= count($aCloturer) ?>">0</div>
                <div class="kpi-sub">Demandes validées, prêtes pour Sage X3</div>
                <a href="<?= BASE_URL ?>cloture/enAttente" class="kpi-link">Voir les détails <i class="ti ti-arrow-right"></i></a>
            </div>
        </div>
        <?php endif; ?>
    </div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.kpi-value[data-count]').forEach(function(el) {
        const target = parseInt(el.dataset.count, 10) || 0;
        let start = null;
        const duration = 900;
        function step(ts) {
            if (!start) start = ts;
            const progress = Math.min((ts - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased);
            if (progress < 1) requestAnimationFrame(step);
        }
        setTimeout(function() { requestAnimationFrame(step); }, 300);
    });
});
</script>