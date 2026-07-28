<div class="dash-header fade-in fade-in-1">
    <div>
        <h3 class="mb-1">Mes demandes</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0;">
            Consultez, recherchez et suivez l'état de toutes vos demandes de validation.
        </p>
    </div>
    <a href="<?= BASE_URL ?>demande/choisirType" class="btn btn-primary">
        <i class="ti ti-plus me-1"></i> Nouvelle demande
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3 col-6 fade-in fade-in-2">
        <div class="kpi-card" style="padding: 1.1rem 1.3rem;">
            <div class="kpi-icon" style="width:38px; height:38px; margin-bottom:0.6rem;"><i class="ti ti-file-text" style="font-size:1.1rem;"></i></div>
            <div class="kpi-title" style="margin-bottom:0.3rem;">Total</div>
            <div class="kpi-value" style="font-size:2rem;" data-count="<?= count($demandes) ?>">0</div>
        </div>
    </div>
    <div class="col-md-3 col-6 fade-in fade-in-2">
        <div class="kpi-card" style="padding: 1.1rem 1.3rem;">
            <div class="kpi-icon" style="width:38px; height:38px; margin-bottom:0.6rem; background:#FEF3C7;"><i class="ti ti-clock" style="font-size:1.1rem; color:#B45309;"></i></div>
            <div class="kpi-title" style="margin-bottom:0.3rem;">En validation</div>
            <div class="kpi-value" style="font-size:2rem;" data-count="<?= $stats['en_validation'] ?>">0</div>
        </div>
    </div>
    <div class="col-md-3 col-6 fade-in fade-in-3">
        <div class="kpi-card" style="padding: 1.1rem 1.3rem;">
            <div class="kpi-icon" style="width:38px; height:38px; margin-bottom:0.6rem; background:#DCFCE7;"><i class="ti ti-circle-check" style="font-size:1.1rem; color:#15803D;"></i></div>
            <div class="kpi-title" style="margin-bottom:0.3rem;">Clôturées</div>
            <div class="kpi-value" style="font-size:2rem;" data-count="<?= $stats['cloturee'] ?>">0</div>
        </div>
    </div>
    <div class="col-md-3 col-6 fade-in fade-in-3">
        <div class="kpi-card" style="padding: 1.1rem 1.3rem;">
            <div class="kpi-icon" style="width:38px; height:38px; margin-bottom:0.6rem; background:#FEE2E2;"><i class="ti ti-x" style="font-size:1.1rem; color:#B91C1C;"></i></div>
            <div class="kpi-title" style="margin-bottom:0.3rem;">Rejetées</div>
            <div class="kpi-value" style="font-size:2rem;" data-count="<?= $stats['rejetee'] ?>">0</div>
        </div>
    </div>
</div>

<?php if (empty($demandes)): ?>

    <div class="empty-state fade-in fade-in-4">
        <div class="empty-icon"><i class="ti ti-file-off"></i></div>
        <h5>Aucune demande pour le moment</h5>
        <p>Vous n'avez encore soumis aucune demande. Créez votre première demande pour lancer un circuit de validation.</p>
        <a href="<?= BASE_URL ?>demande/choisirType" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> Créer une demande
        </a>
    </div>

<?php else: ?>

    <div class="data-table-wrap fade-in fade-in-4">
        <table class="table">
            <thead class="table-light">
                <tr><th>N°</th><th>Type</th><th>Statut</th><th>Date</th><th></th></tr>
            </thead>
            <tbody>
                <?php
                $badges = [
                    'soumise' => ['status-soumise', 'ti-file', 'Soumise'],
                    'en_validation' => ['status-en_validation', 'ti-clock', 'En validation'],
                    'rejetee' => ['status-rejetee', 'ti-x', 'Rejetée'],
                    'validee' => ['status-validee', 'ti-check', 'Validée'],
                    'cloturee' => ['status-cloturee', 'ti-circle-check', 'Clôturée'],
                ];
                ?>
                <?php foreach ($demandes as $i => $d): ?>
                <?php [$classe, $icone, $label] = $badges[$d['statut']] ?? ['status-soumise', 'ti-file', $d['statut']]; ?>
                <tr style="animation-delay: <?= $i * 0.05 ?>s;">
                    <td style="color: var(--text-secondary); font-weight: 500;">#<?= $d['id'] ?></td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($d['type_nom']) ?></td>
                    <td>
                        <span class="status-badge <?= $classe ?>"><i class="ti <?= $icone ?>"></i> <?= $label ?></span>
                    </td>
                    <td style="color: var(--text-secondary);"><?= $d['date_creation'] ?></td>
                    <td>
                        <div class="d-flex gap-3 align-items-center">
                            <a href="<?= BASE_URL ?>demande/detail/<?= $d['id'] ?>" class="row-action-link">
                                Consulter <i class="ti ti-arrow-right"></i>
                            </a>
                            <?php if ($d['statut'] === 'rejetee'): ?>
                                <a href="<?= BASE_URL ?>demande/corriger/<?= $d['id'] ?>" class="btn btn-sm btn-warning">Corriger</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.kpi-value[data-count]').forEach(function(el) {
        const target = parseInt(el.dataset.count, 10) || 0;
        let start = null;
        const duration = 800;
        function step(ts) {
            if (!start) start = ts;
            const progress = Math.min((ts - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased);
            if (progress < 1) requestAnimationFrame(step);
        }
        setTimeout(function() { requestAnimationFrame(step); }, 250);
    });
});
</script>