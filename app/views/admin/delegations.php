<div class="fade-in fade-in-1 mb-2">
    <h3 class="mb-1">Gestion des délégations</h3>
    <p style="color:var(--text-secondary); font-size:0.88rem; margin-bottom:0;">
        <?= $counts['active'] ?> active<?= $counts['active'] > 1 ? 's' : '' ?> · <?= $counts['planifiee'] ?> planifiée<?= $counts['planifiee'] > 1 ? 's' : '' ?> · <?= $counts['expiree'] ?> expirée<?= $counts['expiree'] > 1 ? 's' : '' ?>
    </p>
</div>

<div class="card mb-4 fade-in fade-in-2">
    <div class="card-header"><i class="ti ti-user-exclamation me-1"></i> Créer une délégation</div>
    <div class="card-body">
        <form method="POST" class="row g-3" id="form-create-delegation">
            <div class="col-md-3">
                <label class="form-label">Validateur absent</label>
                <select name="validateur_absent_id" id="select-absent" required></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Remplaçant</label>
                <select name="remplacant_id" id="select-remplacant" required></select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date début</label>
                <input type="date" name="date_debut" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">Date fin</label>
                <input type="date" name="date_fin" class="form-control" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" id="btn-create-delegation"><i class="ti ti-plus me-1"></i> Créer</button>
            </div>
        </form>
    </div>
</div>

<h6 class="mb-3"><i class="ti ti-list me-1"></i> Délégations en cours et passées</h6>

<?php if (empty($delegations)): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="ti ti-users-group"></i></div>
        <h5>Aucune délégation enregistrée</h5>
        <p>Créez votre première délégation pour permettre à un remplaçant de valider à la place d'un collaborateur absent.</p>
    </div>
<?php else: ?>
<div class="data-table-wrap">
    <table class="table">
        <thead class="table-light"><tr><th>Absent</th><th>Remplaçant</th><th>Du</th><th>Au</th><th>Statut</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($delegations as $i => $d): ?>
            <tr style="animation-delay: <?= $i * 0.05 ?>s;">
                <td><?= htmlspecialchars($d['absent_prenom'] . ' ' . $d['absent_nom']) ?></td>
                <td><?= htmlspecialchars($d['remplacant_prenom'] . ' ' . $d['remplacant_nom']) ?></td>
                <td><?= htmlspecialchars($d['date_debut']) ?></td>
                <td><?= htmlspecialchars($d['date_fin']) ?></td>
                <td>
                    <?php if ($d['actif']): ?><span class="badge bg-success">Active</span>
                    <?php else: ?><span class="badge bg-secondary">Inactive</span><?php endif; ?>
                </td>
                <td>
                    <?php if ($d['actif']): ?>
                    <form method="POST" action="<?= BASE_URL ?>admin/delegationToggle/<?= $d['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="ti ti-x me-1"></i>Désactiver</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const users = <?= json_encode(array_map(function ($u) {
        return [
            'value' => $u['id'],
            'text' => $u['prenom'] . ' ' . $u['nom'],
            'role' => $u['role_nom'],
            'initials' => mb_strtoupper(mb_substr($u['prenom'], 0, 1) . mb_substr($u['nom'], 0, 1)),
        ];
    }, $utilisateurs)) ?>;

    function renderOption(data, escape) {
        return '<div class="d-flex align-items-center gap-2 py-1">' +
            '<div class="option-avatar">' + escape(data.initials) + '</div>' +
            '<div><div class="option-user-name">' + escape(data.text) + '</div><div class="option-user-role">' + escape(data.role) + '</div></div>' +
            '</div>';
    }

    const commonConfig = {
        options: users, valueField: 'value', labelField: 'text', searchField: ['text', 'role'],
        controlInput: '<input>',
        dropdownParent: 'body',
        render: { option: renderOption, item: function (data, escape) { return '<div>' + escape(data.text) + '</div>'; } }
    };

    const tsAbsent = new TomSelect('#select-absent', Object.assign({}, commonConfig));
    const tsRemplacant = new TomSelect('#select-remplacant', Object.assign({}, commonConfig));

    function syncExclusion() {
        const absentVal = tsAbsent.getValue();
        const remplacantVal = tsRemplacant.getValue();

        Object.keys(tsRemplacant.options).forEach(function (id) { tsRemplacant.updateOption(id, Object.assign({}, tsRemplacant.options[id], { disabled: false })); });
        Object.keys(tsAbsent.options).forEach(function (id) { tsAbsent.updateOption(id, Object.assign({}, tsAbsent.options[id], { disabled: false })); });

        if (absentVal && tsRemplacant.options[absentVal]) {
            tsRemplacant.updateOption(absentVal, Object.assign({}, tsRemplacant.options[absentVal], { disabled: true }));
            if (remplacantVal === absentVal) tsRemplacant.clear();
        }
        if (remplacantVal && tsAbsent.options[remplacantVal]) {
            tsAbsent.updateOption(remplacantVal, Object.assign({}, tsAbsent.options[remplacantVal], { disabled: true }));
        }
        tsRemplacant.refreshOptions(false);
        tsAbsent.refreshOptions(false);
    }
    tsAbsent.on('change', syncExclusion);
    tsRemplacant.on('change', syncExclusion);

    document.getElementById('form-create-delegation').addEventListener('submit', function () {
        const btn = document.getElementById('btn-create-delegation');
        btn.disabled = true;
        btn.innerHTML = '<i class="ti ti-loader-2" style="display:inline-block;animation:spin 0.7s linear infinite;"></i> Création...';
    });
});
</script>