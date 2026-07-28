<div class="dash-header fade-in fade-in-1">
    <div>
        <h3 class="mb-1">Demandes validées, en attente de création dans Sage X3</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0;">
            <?= count($demandes) === 0 ? 'Aucune demande en attente.' : count($demandes) . ' demande' . (count($demandes) > 1 ? 's' : '') . ' en attente.' ?>
        </p>
    </div>
    <div class="text-end">
        <div style="font-size: 0.78rem; color: var(--text-muted);">Actualisé le <?= $maintenant ?></div>
        <a href="<?= BASE_URL ?>cloture/enAttente" class="btn btn-outline-light btn-sm mt-1">
            <i class="ti ti-refresh me-1"></i> Actualiser
        </a>
    </div>
</div>

<?php if (!empty($flashSuccess)): ?>
<div class="alert alert-success fade-in fade-in-1"><i class="ti ti-circle-check me-1"></i> <?= htmlspecialchars($flashSuccess) ?></div>
<?php endif; ?>

<?php if (empty($demandes)): ?>

    <div class="empty-state fade-in fade-in-2">
        <div class="empty-icon"><i class="ti ti-checks"></i></div>
        <h5>Toutes les demandes ont été traitées</h5>
        <p>Aucune demande n'attend de création dans Sage X3. La liste se mettra à jour automatiquement dès qu'une nouvelle demande sera validée.</p>
    </div>

<?php else: ?>

    <div class="data-table-wrap fade-in fade-in-2">
        <table class="table">
            <thead class="table-light"><tr><th>N°</th><th>Type</th><th>Demandeur</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($demandes as $i => $d): ?>
                <tr style="animation-delay: <?= $i * 0.05 ?>s;">
                    <td style="color: var(--text-secondary); font-weight: 500;">#<?= $d['id'] ?></td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($d['type_nom']) ?></td>
                    <td><?= htmlspecialchars($d['demandeur_prenom'] . ' ' . $d['demandeur_nom']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>demande/detail/<?= $d['id'] ?>" class="row-action-link">
                            Consulter <i class="ti ti-arrow-right"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php endif; ?>