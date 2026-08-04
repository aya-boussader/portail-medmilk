<div class="fade-in fade-in-1 mb-4">
    <h3 class="mb-1">Mes délégations</h3>
    <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0;">
        Désignez un collègue pour valider à votre place pendant une absence, et consultez qui vous a désigné en retour.
    </p>
</div>

<div class="card mb-4 fade-in fade-in-2">
    <div class="card-header"><i class="ti ti-user-exclamation me-1"></i> Me faire remplacer</div>
    <div class="card-body">
        <?php if (empty($collegues)): ?>
            <p style="color: var(--text-secondary); font-size: 0.88rem; margin:0;">
                Aucun autre utilisateur actif n'est disponible pour le moment.
            </p>
        <?php else: ?>
        <form method="POST" class="row g-3" id="form-create-delegation">
            <div class="col-md-5">
                <label class="form-label">Remplaçant</label>
                <select name="remplacant_id" id="select-remplacant-mes" required></select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date début</label>
                <input type="date" name="date_debut" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date fin</label>
                <input type="date" name="date_fin" class="form-control" required>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" id="btn-create-delegation"><i class="ti ti-plus"></i></button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<h6 class="mb-3"><i class="ti ti-list me-1"></i> Historique de mes délégations</h6>
<?php if (empty($delegations)): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="ti ti-users-group"></i></div>
        <h5>Aucune délégation créée</h5>
        <p>Vous n'avez encore désigné aucun remplaçant.</p>
    </div>
<?php else: ?>
<div class="data-table-wrap mb-4">
    <table class="table">
        <thead class="table-light"><tr><th>Remplaçant</th><th>Du</th><th>Au</th><th>Statut</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($delegations as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['remplacant_prenom'] . ' ' . $d['remplacant_nom']) ?></td>
                <td><?= htmlspecialchars($d['date_debut']) ?></td>
                <td><?= htmlspecialchars($d['date_fin']) ?></td>
                <td><?php if ($d['actif']): ?><span class="badge bg-success">Active</span><?php else: ?><span class="badge bg-secondary">Inactive</span><?php endif; ?></td>
                <td>
                    <?php if ($d['actif']): ?>
                    <form method="POST" action="<?= BASE_URL ?>delegation/toggle/<?= $d['id'] ?>">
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

<h6 class="mb-3"><i class="ti ti-user-shield me-1"></i> Validateurs qui m'ont désigné comme remplaçant</h6>
<?php if (empty($delegationsRemplacant)): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="ti ti-shield-off"></i></div>
        <h5>Personne ne vous a désigné pour le moment</h5>
        <p>Vous apparaîtrez ici dès qu'un collègue vous désignera comme remplaçant.</p>
    </div>
<?php else: ?>
<div class="data-table-wrap">
    <table class="table">
        <thead class="table-light"><tr><th>Validateur absent</th><th>Du</th><th>Au</th><th>Statut</th></tr></thead>
        <tbody>
            <?php foreach ($delegationsRemplacant as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['absent_prenom'] . ' ' . $d['absent_nom']) ?></td>
                <td><?= htmlspecialchars($d['date_debut']) ?></td>
                <td><?= htmlspecialchars($d['date_fin']) ?></td>
                <td><?php if ($d['actif']): ?><span class="badge bg-success">Active</span><?php else: ?><span class="badge bg-secondary">Inactive</span><?php endif; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php if (!empty($collegues)): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var users = <?= json_encode(array_map(function ($u) {
        return [
            'value' => $u['id'],
            'text' => $u['prenom'] . ' ' . $u['nom'],
            'role' => $u['role_nom'],
            'initials' => mb_strtoupper(mb_substr($u['prenom'], 0, 1) . mb_substr($u['nom'], 0, 1)),
        ];
    }, $collegues)) ?>;

    new TomSelect('#select-remplacant-mes', {
        options: users,
        valueField: 'value',
        labelField: 'text',
        searchField: ['text', 'role'],
        controlInput: '<input>',
        dropdownParent: 'body',
        render: {
            option: function (data, escape) {
                return '<div class="d-flex align-items-center gap-2 py-1">' +
                    '<div class="option-avatar">' + escape(data.initials) + '</div>' +
                    '<div><div class="option-user-name">' + escape(data.text) + '</div><div class="option-user-role">' + escape(data.role) + '</div></div>' +
                    '</div>';
            },
            item: function (data, escape) { return '<div>' + escape(data.text) + '</div>'; }
        }
    });

    document.getElementById('form-create-delegation').addEventListener('submit', function () {
        var btn = document.getElementById('btn-create-delegation');
        btn.disabled = true;
        btn.innerHTML = '<i class="ti ti-loader-2" style="display:inline-block;animation:spin 0.7s linear infinite;"></i>';
    });
});
</script>
<?php endif; ?>