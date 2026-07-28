<?php
$labelsStatut = ['soumise' => 'Soumise', 'en_validation' => 'En validation', 'rejetee' => 'Rejetée', 'validee' => 'Validée', 'cloturee' => 'Clôturée'];
$couleursStatut = ['soumise' => '#94A3B8', 'en_validation' => '#F59E0B', 'rejetee' => '#EF4444', 'validee' => '#3B82F6', 'cloturee' => '#22C55E'];

if ($delaiMoyen === null) {
    $delaiTexte = '—';
} elseif ($delaiMoyen < 24) {
    $delaiTexte = round($delaiMoyen, 1) . ' h';
} else {
    $jours = floor($delaiMoyen / 24);
    $heures = round($delaiMoyen % 24);
    $delaiTexte = $jours . ' j ' . $heures . ' h';
}
?>

<div class="dash-header fade-in fade-in-1">
    <h3>Tableau de bord de suivi</h3>
    <div class="export-actions">
        <button class="btn btn-outline-light btn-sm" onclick="window.print()"><i class="ti ti-file-type-pdf me-1"></i> Export PDF</button>
        <button class="btn btn-outline-light btn-sm" id="btn-export-csv"><i class="ti ti-file-spreadsheet me-1"></i> Export Excel</button>
    </div>
</div>

<!-- Filtres -->
<form method="GET" class="filters-bar fade-in fade-in-1">
    <div class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label">Période</label>
            <select name="periode" class="form-select" onchange="this.form.submit()">
                <option value="tout" <?= $periode === 'tout' ? 'selected' : '' ?>>Toute la période</option>
                <option value="today" <?= $periode === 'today' ? 'selected' : '' ?>>Aujourd'hui</option>
                <option value="7j" <?= $periode === '7j' ? 'selected' : '' ?>>7 derniers jours</option>
                <option value="30j" <?= $periode === '30j' ? 'selected' : '' ?>>30 derniers jours</option>
                <option value="annee" <?= $periode === 'annee' ? 'selected' : '' ?>>Cette année</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Type</label>
            <select name="type_id" class="form-select" onchange="this.form.submit()">
                <option value="">Tous</option>
                <?php foreach ($typesOptions as $id => $nom): ?>
                    <option value="<?= $id ?>" <?= $filtreType == $id ? 'selected' : '' ?>><?= htmlspecialchars($nom) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select" onchange="this.form.submit()">
                <option value="">Tous</option>
                <?php foreach ($labelsStatut as $val => $label): ?>
                    <option value="<?= $val ?>" <?= $filtreStatut === $val ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Demandeur</label>
            <select name="demandeur_id" class="form-select" onchange="this.form.submit()">
                <option value="">Tous</option>
                <?php foreach ($demandeursOptions as $id => $nom): ?>
                    <option value="<?= $id ?>" <?= $filtreDemandeur == $id ? 'selected' : '' ?>><?= htmlspecialchars($nom) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Département</label>
            <select name="departement" class="form-select" onchange="this.form.submit()">
                <option value="">Tous</option>
                <?php foreach ($departementsOptions as $dept): ?>
                    <option value="<?= htmlspecialchars($dept) ?>" <?= $filtreDept === $dept ? 'selected' : '' ?>><?= htmlspecialchars($dept) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <a href="<?= BASE_URL ?>dashboard/suivi" class="btn btn-outline-light w-100"><i class="ti ti-filter-off me-1"></i> Réinitialiser</a>
        </div>
    </div>
</form>

<!-- Résumé synthétique -->
<div class="summary-strip fade-in fade-in-2">
    Sur la période sélectionnée : <strong><?= $total ?></strong> demande<?= $total > 1 ? 's' : '' ?> ·
    <strong><?= $enCours ?></strong> en validation ·
    <strong><?= $cloturees ?></strong> clôturée<?= $cloturees > 1 ? 's' : '' ?> ·
    <strong><?= $rejetees ?></strong> rejetée<?= $rejetees > 1 ? 's' : '' ?> ·
    délai moyen de traitement : <strong><?= $delaiTexte ?></strong>
</div>

<!-- KPI -->
<div class="row g-4 mb-4">
    <div class="col-md-3 fade-in fade-in-2">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="ti ti-file-text"></i></div>
            <div class="kpi-title">Total des demandes</div>
            <div class="kpi-value" data-count="<?= $total ?>">0</div>
            <?php if ($deltaTotal !== null): ?>
                <div class="kpi-delta <?= $deltaTotal > 0 ? 'up' : ($deltaTotal < 0 ? 'down' : 'flat') ?>">
                    <i class="ti ti-<?= $deltaTotal > 0 ? 'trending-up' : ($deltaTotal < 0 ? 'trending-down' : 'minus') ?>"></i>
                    <?= $deltaTotal > 0 ? '+' : '' ?><?= $deltaTotal ?> vs période précédente
                </div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-3 fade-in fade-in-2">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="ti ti-clock"></i></div>
            <div class="kpi-title">En cours de validation</div>
            <div class="kpi-value" data-count="<?= $enCours ?>">0</div>
        </div>
    </div>
    <div class="col-md-3 fade-in fade-in-3">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="ti ti-x"></i></div>
            <div class="kpi-title">Taux de rejet</div>
            <div class="kpi-value" data-count="<?= $tauxRejet ?>" data-suffix="%"><?= 0 ?>%</div>
        </div>
    </div>
    <div class="col-md-3 fade-in fade-in-3">
        <div class="kpi-card">
            <div class="kpi-icon"><i class="ti ti-hourglass"></i></div>
            <div class="kpi-title">Délai moyen de traitement</div>
            <div style="font-size:2.2rem; font-weight:800; color:var(--text-primary); letter-spacing:-0.02em;"><?= $delaiTexte ?></div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-5 fade-in fade-in-3">
        <div class="card">
            <div class="card-header">Répartition par statut</div>
            <div class="card-body"><canvas id="chart-statut" height="170"></canvas></div>
        </div>
    </div>
    <div class="col-md-7 fade-in fade-in-3">
        <div class="card">
            <div class="card-header">Volume par type de demande</div>
            <div class="card-body"><canvas id="chart-type" height="170"></canvas></div>
        </div>
    </div>
</div>

<!-- Tableau -->
<div class="card fade-in fade-in-4">
    <div class="card-header">Activité récente</div>
    <div class="card-body">
        <div class="table-toolbar">
            <input type="text" id="table-search" class="form-control form-control-sm" placeholder="Rechercher (type, demandeur, statut...)" style="max-width:280px;">
            <span class="table-results-count" id="results-count"></span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-sm" id="activities-table">
            <thead class="table-light">
                <tr>
                    <th class="sortable-th" data-key="id">N° <i class="ti ti-arrows-sort sort-icon"></i></th>
                    <th class="sortable-th" data-key="type">Type <i class="ti ti-arrows-sort sort-icon"></i></th>
                    <th class="sortable-th" data-key="demandeur">Demandeur <i class="ti ti-arrows-sort sort-icon"></i></th>
                    <th class="sortable-th" data-key="statut">Statut <i class="ti ti-arrows-sort sort-icon"></i></th>
                    <th class="sortable-th" data-key="date">Date <i class="ti ti-arrows-sort sort-icon"></i></th>
                    <th></th>
                </tr>
            </thead>
            <tbody id="activities-tbody">
                <?php foreach ($demandes as $d): ?>
                <tr data-id="<?= $d['id'] ?>" data-type="<?= htmlspecialchars($d['type_nom']) ?>" data-demandeur="<?= htmlspecialchars($d['demandeur_prenom'] . ' ' . $d['demandeur_nom']) ?>" data-statut="<?= $d['statut'] ?>" data-date="<?= $d['date_creation'] ?>">
                    <td>#<?= $d['id'] ?></td>
                    <td><?= htmlspecialchars($d['type_nom']) ?></td>
                    <td><?= htmlspecialchars($d['demandeur_prenom'] . ' ' . $d['demandeur_nom']) ?></td>
                    <td><span class="badge" style="background-color:<?= $couleursStatut[$d['statut']] ?>22; color:<?= $couleursStatut[$d['statut']] ?>;"><?= $labelsStatut[$d['statut']] ?? $d['statut'] ?></span></td>
                    <td><?= $d['date_creation'] ?></td>
                    <td><a href="<?= BASE_URL ?>demande/detail/<?= $d['id'] ?>" class="row-action-link">Ouvrir <i class="ti ti-arrow-right"></i></a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="pagination-bar">
        <span id="pagination-info"></span>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-light" id="btn-prev-page"><i class="ti ti-chevron-left"></i></button>
            <button class="btn btn-outline-light" id="btn-next-page"><i class="ti ti-chevron-right"></i></button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// ===== Compteurs animés =====
document.querySelectorAll('.kpi-value[data-count]').forEach(function (el) {
    const target = parseFloat(el.dataset.count) || 0;
    const suffix = el.dataset.suffix || '';
    const isDecimal = target % 1 !== 0;
    let start = null;
    function step(ts) {
        if (!start) start = ts;
        const progress = Math.min((ts - start) / 900, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        const value = target * eased;
        el.textContent = (isDecimal ? value.toFixed(1) : Math.round(value)) + suffix;
        if (progress < 1) requestAnimationFrame(step);
    }
    setTimeout(function () { requestAnimationFrame(step); }, 250);
});

// ===== Graphiques =====
const ctxStatut = document.getElementById('chart-statut');
new Chart(ctxStatut, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_values($labelsStatut)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($parStatut)) ?>,
            backgroundColor: <?= json_encode(array_values($couleursStatut)) ?>,
            borderWidth: 0,
        }]
    },
    options: {
        animation: { duration: 700, easing: 'easeOutQuart' },
        plugins: {
            legend: { position: 'bottom', labels: { color: '#1E293B', font: { family: 'Inter', size: 11 }, padding: 14 } },
            tooltip: {
                callbacks: {
                    label: function (ctx) {
                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                        const pct = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                        return ctx.label + ' : ' + ctx.parsed + ' (' + pct + '%)';
                    }
                }
            }
        }
    }
});

const parType = <?= json_encode($parType) ?>;
new Chart(document.getElementById('chart-type'), {
    type: 'bar',
    data: {
        labels: Object.keys(parType),
        datasets: [{ label: 'Demandes', data: Object.values(parType), backgroundColor: '#2563EB', borderRadius: 6 }]
    },
    options: {
        animation: { duration: 700, easing: 'easeOutQuart' },
        scales: {
            x: { ticks: { color: '#64748B', font: { family: 'Inter', size: 10 } }, grid: { display: false } },
            y: { ticks: { color: '#64748B', stepSize: 1 }, grid: { color: '#F1F5F9' } }
        },
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: function (ctx) { return ctx.parsed.y + ' demande(s)'; } } }
        }
    }
});

// ===== Tableau : recherche, tri, pagination (client-side) =====
(function () {
    const tbody = document.getElementById('activities-tbody');
    const allRows = Array.from(tbody.querySelectorAll('tr'));
    const searchInput = document.getElementById('table-search');
    const resultsCount = document.getElementById('results-count');
    const paginationInfo = document.getElementById('pagination-info');
    const btnPrev = document.getElementById('btn-prev-page');
    const btnNext = document.getElementById('btn-next-page');
    const perPage = 10;
    let currentPage = 1;
    let sortKey = null, sortDir = 1;

    function getFiltered() {
        const q = searchInput.value.trim().toLowerCase();
        return allRows.filter(function (row) {
            if (!q) return true;
            return row.textContent.toLowerCase().includes(q);
        });
    }

    function render() {
        let rows = getFiltered();

        if (sortKey) {
            rows.sort(function (a, b) {
                let va = a.dataset[sortKey], vb = b.dataset[sortKey];
                if (sortKey === 'id') { va = parseInt(va); vb = parseInt(vb); }
                if (va < vb) return -1 * sortDir;
                if (va > vb) return 1 * sortDir;
                return 0;
            });
        }

        allRows.forEach(function (r) { r.style.display = 'none'; });

        const totalPages = Math.max(1, Math.ceil(rows.length / perPage));
        if (currentPage > totalPages) currentPage = totalPages;
        const startIdx = (currentPage - 1) * perPage;
        const pageRows = rows.slice(startIdx, startIdx + perPage);
        pageRows.forEach(function (r) { r.style.display = ''; tbody.appendChild(r); });

        resultsCount.textContent = rows.length + ' résultat' + (rows.length > 1 ? 's' : '');
        paginationInfo.textContent = 'Page ' + currentPage + ' / ' + totalPages;
        btnPrev.disabled = currentPage <= 1;
        btnNext.disabled = currentPage >= totalPages;
    }

    searchInput.addEventListener('input', function () { currentPage = 1; render(); });
    btnPrev.addEventListener('click', function () { currentPage--; render(); });
    btnNext.addEventListener('click', function () { currentPage++; render(); });

    document.querySelectorAll('.sortable-th').forEach(function (th) {
        th.addEventListener('click', function () {
            const key = th.dataset.key;
            if (sortKey === key) { sortDir *= -1; } else { sortKey = key; sortDir = 1; }
            document.querySelectorAll('.sortable-th').forEach(function (t) { t.classList.remove('sorted'); });
            th.classList.add('sorted');
            render();
        });
    });

    render();

    // ===== Export CSV (Excel) =====
    document.getElementById('btn-export-csv').addEventListener('click', function () {
        const rows = getFiltered();
        let csv = 'N°;Type;Demandeur;Statut;Date\n';
        rows.forEach(function (r) {
            csv += [r.dataset.id, r.dataset.type, r.dataset.demandeur, r.dataset.statut, r.dataset.date].join(';') + '\n';
        });
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'suivi_demandes_medmilk.csv';
        link.click();
    });
})();
</script>