<div class="dash-header fade-in fade-in-1">
    <div>
        <h3 class="mb-1">Demandes en attente de votre validation</h3>
        <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0;">
            Consultez les demandes qui nécessitent votre approbation et validez-les rapidement.
        </p>
    </div>
    <span class="pending-badge <?= $badgeClasse ?>">
        <i class="ti <?= $badgeIcone ?>"></i>
        <?= count($demandes) ?> demande<?= count($demandes) > 1 ? 's' : '' ?> en attente
    </span>
</div>

<?php if (empty($demandes)): ?>

    <div class="empty-state fade-in fade-in-2">
        <div class="empty-icon"><i class="ti ti-circle-check"></i></div>
        <h5>Vous êtes à jour !</h5>
        <p>Aucune demande n'attend actuellement votre validation. Les nouvelles demandes apparaîtront automatiquement dès leur création.</p>
    </div>

<?php else: ?>

    <div class="data-table-wrap fade-in fade-in-2">
        <table class="table">
            <thead class="table-light">
                <tr><th>N°</th><th>Type</th><th>Demandeur</th><th>Date</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($demandes as $i => $d): ?>
                <tr style="animation-delay: <?= $i * 0.05 ?>s;">
                    <td style="color: var(--text-secondary); font-weight: 500;">#<?= $d['id'] ?></td>
                    <td style="font-weight: 500;"><?= htmlspecialchars($d['type_nom']) ?></td>
                    <td><?= htmlspecialchars($d['demandeur_prenom'] . ' ' . $d['demandeur_nom']) ?></td>
                    <td style="color: var(--text-secondary);"><?= $d['date_creation'] ?></td>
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