<?php
$initiales = mb_strtoupper(mb_substr($demande['demandeur_prenom'], 0, 1) . mb_substr($demande['demandeur_nom'], 0, 1));
$statuts = [
    'soumise'       => ['label' => 'Soumise',       'classe' => 'status-soumise',       'icone' => 'ti-file'],
    'en_validation' => ['label' => 'En validation',  'classe' => 'status-en_validation', 'icone' => 'ti-clock'],
    'rejetee'       => ['label' => 'Rejetée',        'classe' => 'status-rejetee',       'icone' => 'ti-x'],
    'validee'       => ['label' => 'Validée',        'classe' => 'status-validee',       'icone' => 'ti-check'],
    'cloturee'      => ['label' => 'Clôturée',       'classe' => 'status-cloturee',      'icone' => 'ti-circle-check'],
];
$statutInfo = $statuts[$demande['statut']] ?? ['label' => $demande['statut'], 'classe' => 'status-soumise', 'icone' => 'ti-file'];

$actions = [
    'soumis'    => ['label' => 'Soumis',    'classe' => 'action-soumis',   'icone' => 'ti-send'],
    'valide'    => ['label' => 'Validé',    'classe' => 'action-valide',   'icone' => 'ti-check'],
    'rejete'    => ['label' => 'Rejeté',    'classe' => 'action-rejete',   'icone' => 'ti-x'],
    'resoumis'  => ['label' => 'Resoumis',  'classe' => 'action-resoumis', 'icone' => 'ti-refresh'],
    'cloture'   => ['label' => 'Clôturé',   'classe' => 'action-cloture',  'icone' => 'ti-flag'],
];

$sections = \App\Services\FormSections::getSections($demande['type_nom']);
$tauxRemise = \App\Services\FormSections::getTauxRemise($donnees);

// Construction de la timeline
$timelineSteps = [];
$soumisEntry = null;
foreach ($historique as $h) { if ($h['action'] === 'soumis') { $soumisEntry = $h; break; } }
$timelineSteps[] = ['label' => 'Soumise', 'date' => $soumisEntry['date'] ?? $demande['date_creation'], 'status' => 'done'];

foreach ($circuitEtapes as $etape) {
    $label = $etape['role_nom'] . ($etape['section_concernee'] ? ' (' . $etape['section_concernee'] . ')' : '');
    $valideEntry = null;
    foreach ($historique as $h) {
        if ($h['action'] === 'valide' && (int)$h['etape_ordre'] === (int)$etape['ordre']) { $valideEntry = $h; }
    }
    if ($valideEntry) {
        $status = 'done'; $date = $valideEntry['date'];
    } elseif ($demande['statut'] === 'rejetee' && (int)$demande['etape_courante'] === (int)$etape['ordre']) {
        $status = 'rejected'; $date = null;
    } elseif ($demande['statut'] === 'en_validation' && (int)$demande['etape_courante'] === (int)$etape['ordre']) {
        $status = 'current'; $date = null;
    } else {
        $status = 'pending'; $date = null;
    }
    $timelineSteps[] = ['label' => $label, 'date' => $date, 'status' => $status];
}

$timelineSteps[] = [
    'label' => 'Clôturée',
    'date' => $demande['statut'] === 'cloturee' ? ($demande['date_cloture'] ?? null) : null,
    'status' => $demande['statut'] === 'cloturee' ? 'done' : 'pending',
];
?>

<div class="fade-in fade-in-1 d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <h3 class="mb-0">Demande #<?= $demande['id'] ?> — <?= htmlspecialchars($demande['type_nom']) ?></h3>
    <?php if (!empty($demande['pdf_path'])): ?>
        <a href="<?= BASE_URL ?>demande/pdf/<?= $demande['id'] ?>" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="ti ti-file-type-pdf me-1"></i> Ouvrir la fiche PDF
        </a>
    <?php endif; ?>
</div>

<?php if (!empty($erreurValidation)): ?>
<div class="alert alert-danger fade-in fade-in-1"><?= htmlspecialchars($erreurValidation) ?></div>
<?php endif; ?>

<!-- Carte de contexte -->
<div class="context-card mb-4 fade-in fade-in-2">
    <div class="avatar-initials"><?= htmlspecialchars($initiales) ?></div>
    <div class="context-info">
        <div class="context-name"><?= htmlspecialchars($demande['demandeur_prenom'] . ' ' . $demande['demandeur_nom']) ?></div>
        <div class="context-meta"><?= htmlspecialchars($demandeurRole) ?> · Créée le <?= htmlspecialchars($demande['date_creation']) ?></div>
    </div>
    <span class="status-badge status-badge-lg <?= $statutInfo['classe'] ?>">
        <i class="ti <?= $statutInfo['icone'] ?>"></i> <?= $statutInfo['label'] ?>
    </span>
</div>

<?php if ($motifRejet): ?>
<div class="alert alert-danger fade-in fade-in-2">
    <strong>Motif du rejet :</strong> <?= htmlspecialchars($motifRejet) ?>
    <br><a href="<?= BASE_URL ?>demande/corriger/<?= $demande['id'] ?>" class="btn btn-sm btn-warning mt-2">
        <i class="ti ti-edit me-1"></i> Corriger et resoumettre
    </a>
</div>
<?php endif; ?>

<!-- Zone de décision -->
<?php if (!empty($peutValider)): ?>
<div class="card decision-card mb-4 fade-in fade-in-2">
    <div class="card-header">
        <i class="ti ti-user-check"></i> Votre décision
        <?php if ($etapeActuelle['section_concernee']): ?>
            <span class="badge bg-info ms-auto">Section à valider : <?= htmlspecialchars($etapeActuelle['section_concernee']) ?></span>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>validation/traiter/<?= $demande['id'] ?>" id="form-validation">
            <input type="hidden" name="signature_data" id="signature_data">

            <div id="erreur-signature" class="alert alert-danger py-2 px-3" style="display:none; font-size:0.9rem;">
                Veuillez signer avant de valider la demande.
            </div>

            <div class="mb-3">
                <label class="form-label">Signature (requise pour valider)</label>
                <div class="signature-zone" id="signature-zone">
                    <canvas id="signature-pad" style="width:100%; height:150px; display:block; touch-action:none; position:relative; z-index:1;"></canvas>
                    <div class="signature-placeholder" id="signature-placeholder">
                        <i class="ti ti-signature"></i>
                        <span>Signez ici</span>
                    </div>
                </div>
                <button type="button" id="btn-effacer-signature" class="btn btn-sm btn-outline-light mt-2">
                    <i class="ti ti-eraser me-1"></i> Effacer
                </button>
            </div>

            <div class="row g-2 align-items-center">
                <div class="col-auto">
                    <button type="submit" name="action" value="valider" id="btn-valider" class="btn btn-success btn-decision">
                        <i class="ti ti-check"></i> Valider
                    </button>
                </div>
                <div class="col">
                    <input type="text" name="motif" placeholder="Motif (obligatoire en cas de rejet)" class="form-control">
                </div>
                <div class="col-auto">
                    <button type="submit" name="action" value="rejeter" class="btn btn-danger btn-decision">
                        <i class="ti ti-x"></i> Rejeter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('signature-pad');
    if (!canvas) return;

    const zone = document.getElementById('signature-zone');
    const placeholder = document.getElementById('signature-placeholder');
    const pad = new SignaturePad(canvas, { backgroundColor: 'rgba(0,0,0,0)' });

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;
        canvas.getContext('2d').scale(ratio, ratio);
        pad.clear();
    }
    window.addEventListener('resize', resizeCanvas);
    setTimeout(resizeCanvas, 100);

    pad.addEventListener('beginStroke', function() {
        zone.classList.add('has-content');
        placeholder.style.opacity = '0';
    });

    document.getElementById('btn-effacer-signature').addEventListener('click', function() {
        pad.clear();
        zone.classList.remove('has-content');
        placeholder.style.opacity = '1';
        document.getElementById('erreur-signature').style.display = 'none';
    });

    document.getElementById('form-validation').addEventListener('submit', function(e) {
        const action = e.submitter ? e.submitter.value : null;
        if (action === 'valider') {
            if (pad.isEmpty()) {
                e.preventDefault();
                document.getElementById('erreur-signature').style.display = 'block';
                document.getElementById('signature-pad').scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            document.getElementById('signature_data').value = pad.toDataURL('image/png');
        }
    });
});
</script>
<?php endif; ?>

<?php if (!empty($peutCloturer)): ?>
<div class="card decision-card mb-4 fade-in fade-in-2">
    <div class="card-header"><i class="ti ti-stamp"></i> Clôture de la demande</div>
    <div class="card-body">
        <form method="POST" action="<?= BASE_URL ?>cloture/cloturer/<?= $demande['id'] ?>" class="row g-2 align-items-center"
      data-confirm="Cette demande sera définitivement clôturée après enregistrement du code Sage X3. Continuer ?">
            <div class="col">
                <input type="text" name="code_sage_x3" placeholder="Code créé dans Sage X3" class="form-control" required>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-decision"><i class="ti ti-check"></i> Clôturer</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Colonne principale : sections -->
    <div class="col-lg-8 fade-in fade-in-3">
        <?php if (!empty($sections)): ?>
            <?php foreach ($sections as $section => $champs): ?>
                <?php
                $estSectionActuelle = !empty($etapeActuelle) && $etapeActuelle['section_concernee'] === $section;
                $secId = 'sec-' . preg_replace('/[^a-z0-9]+/i', '-', strtolower($section));
                ?>
                <div class="card accordion-section <?= $estSectionActuelle ? 'section-highlight' : '' ?>">
                    <div class="section-toggle" data-bs-toggle="collapse" data-bs-target="#<?= $secId ?>" aria-expanded="true" aria-controls="<?= $secId ?>">
                        <span class="d-flex align-items-center gap-2">
                            <i class="ti ti-folder" style="color:var(--text-muted);"></i>
                            <strong style="font-size:0.9rem;"><?= htmlspecialchars($section) ?></strong>
                            <?php if ($estSectionActuelle): ?>
                                <span class="badge bg-info">À valider par vous</span>
                            <?php endif; ?>
                        </span>
                        <i class="ti ti-chevron-down chevron"></i>
                    </div>
                    <div class="collapse show" id="<?= $secId ?>">
                        <div class="card-body">
                        <?php if ($section === 'Nomenclature des composants'): ?>
                            <?php $composants = \App\Services\FormSections::getComposants($donnees); ?>
                            <?php if (!empty($composants)): ?>
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Code Article</th><th>Désignation</th></tr></thead>
                                <tbody>
                                    <?php foreach ($composants as [$code, $desig]): ?>
                                        <tr><td><?= htmlspecialchars($code) ?></td><td><?= htmlspecialchars($desig) ?></td></tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php else: ?>
                                <p style="color:var(--text-muted); font-size:0.85rem; margin:0;">Aucun composant renseigné.</p>
                            <?php endif; ?>
                        <?php elseif ($section === 'Taux de remise' && empty($champs)): ?>
                            <?php $lignesTarif = \App\Services\FormSections::getLignesTarif($donnees); ?>
                            <?php if (!empty($lignesTarif)): ?>
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Article</th><th>Code Article</th><th>Famille</th><th>Sous famille</th><th>Remise (%)</th><th>Tarifs</th></tr></thead>
                                <tbody>
                                    <?php foreach ($lignesTarif as [$art, $code, $fam, $sfam, $rem, $prix]): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($art) ?></td><td><?= htmlspecialchars($code) ?></td>
                                            <td><?= htmlspecialchars($fam) ?></td><td><?= htmlspecialchars($sfam) ?></td>
                                            <td><?= htmlspecialchars($rem) ?></td><td><?= htmlspecialchars($prix) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                            <?php else: ?>
                                <p style="color:var(--text-muted); font-size:0.85rem; margin:0;">Aucune ligne tarifaire renseignée.</p>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php foreach ($champs as $cle => $label): ?>
                                <div class="data-field">
                                    <div class="label"><?= htmlspecialchars($label) ?></div>
                                    <div class="value"><?= htmlspecialchars($donnees[$cle] ?? '') ?: '<span style="color:var(--text-muted);">—</span>' ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (!empty($tauxRemise)): ?>
                <div class="card mb-3">
                    <div class="card-header"><i class="ti ti-percentage me-1"></i> Taux de remise</div>
                    <div class="card-body">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr><th>Article</th><th>Code Article</th><th>Famille</th><th>Sous famille</th><th>Remise (%)</th><th>Tarifs</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tauxRemise as [$article, $codeArticle, $famille, $sousFamille, $remise, $tarif]): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($article) ?></td>
                                        <td><?= htmlspecialchars($codeArticle) ?></td>
                                        <td><?= htmlspecialchars($famille) ?></td>
                                        <td><?= htmlspecialchars($sousFamille) ?></td>
                                        <td><?= htmlspecialchars($remise) ?></td>
                                        <td><?= htmlspecialchars($tarif) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <table class="table table-sm">
                        <?php foreach ($donnees as $champ => $valeur): ?>
                            <tr><td><strong><?= htmlspecialchars($champ) ?></strong></td><td><?= htmlspecialchars($valeur ?: '—') ?></td></tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        <?php endif; ?>

        <h6 class="mt-4 mb-3"><i class="ti ti-history me-1"></i> Historique détaillé</h6>
        <div class="data-table-wrap">
            <table class="table">
                <thead class="table-light"><tr><th>Date</th><th>Action</th><th>Par</th><th>Motif</th></tr></thead>
                <tbody>
                    <?php foreach ($historique as $i => $h): ?>
                    <?php $a = $actions[$h['action']] ?? ['label' => $h['action'], 'classe' => 'action-soumis', 'icone' => 'ti-file']; ?>
                    <tr style="animation-delay: <?= $i * 0.04 ?>s;">
                        <td style="color:var(--text-secondary);"><?= $h['date'] ?></td>
                        <td><span class="action-badge <?= $a['classe'] ?>"><i class="ti <?= $a['icone'] ?>"></i> <?= $a['label'] ?></span></td>
                        <td><?= htmlspecialchars($h['prenom'] . ' ' . $h['nom']) ?></td>
                        <td style="color:var(--text-secondary);"><?= htmlspecialchars($h['motif'] ?? '-') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Colonne latérale : timeline -->
    <div class="col-lg-4 fade-in fade-in-4">
        <div class="card">
            <div class="card-header"><i class="ti ti-route me-1"></i> Suivi de la demande</div>
            <div class="card-body">
                <div class="timeline">
                    <?php foreach ($timelineSteps as $step): ?>
                    <div class="timeline-item <?= $step['status'] ?>">
                        <div class="timeline-title"><?= htmlspecialchars($step['label']) ?></div>
                        <?php if ($step['date']): ?>
                            <div class="timeline-date"><?= htmlspecialchars($step['date']) ?></div>
                        <?php elseif ($step['status'] === 'current'): ?>
                            <div class="timeline-date" style="color:var(--primary); font-weight:600;">En cours</div>
                        <?php elseif ($step['status'] === 'rejected'): ?>
                            <div class="timeline-date" style="color:var(--danger); font-weight:600;">Rejetée</div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>