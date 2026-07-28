<div class="fade-in fade-in-1 mb-2">
    <h3 class="mb-1">Gestion des utilisateurs</h3>
    <p style="color:var(--text-secondary); font-size:0.88rem; margin-bottom:0;">
        <?= $counts['total'] ?> utilisateurs · <?= $counts['actifs'] ?> actifs · <?= $counts['desactives'] ?> désactivés · <?= $counts['admins'] ?> administrateur<?= $counts['admins'] > 1 ? 's' : '' ?>
    </p>
</div>

<div class="card mb-4 fade-in fade-in-2">
    <div class="card-header d-flex align-items-center gap-2"><i class="ti ti-user-plus"></i> Créer un utilisateur</div>
    <div class="card-body">
        <form method="POST" class="row g-3" id="form-create-user">
            <div class="col-md-3"><input type="text" name="nom" placeholder="Nom" class="form-control" required></div>
            <div class="col-md-3"><input type="text" name="prenom" placeholder="Prénom" class="form-control" required></div>
            <div class="col-md-3"><input type="email" name="email" placeholder="vous@medmilk.ma" class="form-control" required></div>
            <div class="col-md-3"><input type="password" name="mot_de_passe" placeholder="Mot de passe" class="form-control" required></div>
            <div class="col-md-3">
                <select name="role_id" id="role-select-create" class="form-select" required>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100" id="btn-create-user"><i class="ti ti-plus me-1"></i> Créer</button>
            </div>
        </form>
    </div>
</div>

<div class="card fade-in fade-in-3">
    <div class="card-header">Comptes existants (<?= $counts['total'] ?>)</div>
    <div class="card-body pb-0">
        <div class="table-toolbar">
            <div class="d-flex gap-2 flex-wrap">
                <input type="text" id="user-search" class="form-control form-control-sm" placeholder="Rechercher un utilisateur..." style="min-width:220px;">
                <select id="filter-role" class="form-select form-select-sm" style="width:auto;">
                    <option value="">Tous les rôles</option>
                    <?php foreach ($roles as $r): ?>
                        <option value="<?= htmlspecialchars($r['nom']) ?>"><?= htmlspecialchars($r['nom']) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="filter-statut" class="form-select form-select-sm" style="width:auto;">
                    <option value="">Tous les statuts</option>
                    <option value="1">Actif</option>
                    <option value="0">Désactivé</option>
                </select>
            </div>
            <span class="table-results-count" id="user-results-count"></span>
        </div>
    </div>

    <?php if (empty($utilisateurs)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="ti ti-users"></i></div>
            <h5>Aucun utilisateur</h5>
            <p>Aucun compte n'a encore été créé sur le portail.</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-sm mb-0" id="users-table">
            <thead class="table-light"><tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th></th></tr></thead>
            <tbody id="users-tbody">
                <?php foreach ($utilisateurs as $u): ?>
                <tr data-nom="<?= htmlspecialchars(strtolower($u['prenom'] . ' ' . $u['nom'])) ?>" data-email="<?= htmlspecialchars(strtolower($u['email'])) ?>" data-role="<?= htmlspecialchars($u['role_nom']) ?>" data-actif="<?= $u['actif'] ?>">
                    <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><?= htmlspecialchars($u['role_nom']) ?></td>
                    <td>
                        <?php if ($u['actif']): ?><span class="badge bg-success">Actif</span>
                        <?php else: ?><span class="badge bg-secondary">Désactivé</span><?php endif; ?>
                    </td>
                    <td class="d-flex gap-2 justify-content-end">
                        <a href="<?= BASE_URL ?>admin/utilisateurEdit/<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="ti ti-edit me-1"></i>Modifier</a>
                        <form method="POST" action="<?= BASE_URL ?>admin/utilisateurToggle/<?= $u['id'] ?>">
                            <?php if ($u['actif']): ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="ti ti-user-off me-1"></i>Désactiver</button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-sm btn-outline-primary"><i class="ti ti-user-check me-1"></i>Réactiver</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination-bar">
        <span id="users-pagination-info"></span>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-light" id="users-prev"><i class="ti ti-chevron-left"></i></button>
            <button class="btn btn-outline-light" id="users-next"><i class="ti ti-chevron-right"></i></button>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new TomSelect('#role-select-create', { controlInput: null, dropdownParent: 'body' });

    document.getElementById('form-create-user').addEventListener('submit', function() {
        const btn = document.getElementById('btn-create-user');
        btn.disabled = true;
        btn.innerHTML = '<i class="ti ti-loader-2" style="display:inline-block;animation:spin 0.7s linear infinite;"></i> Création...';
    });

    const tbody = document.getElementById('users-tbody');
    if (!tbody) return;
    const allRows = Array.from(tbody.querySelectorAll('tr'));
    const search = document.getElementById('user-search');
    const filterRole = document.getElementById('filter-role');
    const filterStatut = document.getElementById('filter-statut');
    const resultsCount = document.getElementById('user-results-count');
    const paginationInfo = document.getElementById('users-pagination-info');
    const btnPrev = document.getElementById('users-prev');
    const btnNext = document.getElementById('users-next');
    const perPage = 10;
    let page = 1;

    function getFiltered() {
        const q = search.value.trim().toLowerCase();
        return allRows.filter(function(r) {
            if (q && !r.dataset.nom.includes(q) && !r.dataset.email.includes(q)) return false;
            if (filterRole.value && r.dataset.role !== filterRole.value) return false;
            if (filterStatut.value !== '' && r.dataset.actif !== filterStatut.value) return false;
            return true;
        });
    }
    function render() {
        const rows = getFiltered();
        allRows.forEach(function(r) { r.style.display = 'none'; });
        const totalPages = Math.max(1, Math.ceil(rows.length / perPage));
        if (page > totalPages) page = totalPages;
        rows.slice((page - 1) * perPage, page * perPage).forEach(function(r) { r.style.display = ''; });
        resultsCount.textContent = rows.length + ' résultat' + (rows.length > 1 ? 's' : '');
        paginationInfo.textContent = 'Page ' + page + ' / ' + totalPages;
        btnPrev.disabled = page <= 1;
        btnNext.disabled = page >= totalPages;
    }
    [search, filterRole, filterStatut].forEach(function(el) { el.addEventListener('input', function() { page = 1; render(); }); });
    btnPrev.addEventListener('click', function() { page--; render(); });
    btnNext.addEventListener('click', function() { page++; render(); });
    render();
});
</script>