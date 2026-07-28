<?php
function typeIconAdmin($nom) {
    if (strpos($nom, 'Produit Fini') !== false) return 'ti-milk';
    if (strpos($nom, 'MP/EMB') !== false) return 'ti-box';
    if (strpos($nom, 'Amont Laitier') !== false) return 'ti-truck';
    if (strpos($nom, 'Fournisseur') !== false) return 'ti-truck-delivery';
    if (strpos($nom, 'Client') !== false) return 'ti-users';
    return 'ti-file-text';
}
?>

<div class="fade-in fade-in-1 mb-4">
    <h3 class="mb-1">Paramétrage des circuits de validation</h3>
    <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: 0;">
        Définissez, pour chaque type de demande, l'ordre des validateurs du circuit d'approbation.
    </p>
</div>

<div class="card mb-4 fade-in fade-in-2">
    <div class="card-body">
        <label class="form-label">Type de demande</label>
        <select id="type-select" class="form-select" style="max-width:360px;">
            <?php foreach ($types as $t): ?>
                <option value="<?= $t['id'] ?>" data-icon="<?= typeIconAdmin($t['nom']) ?>" <?= $t['id'] == $typeId ? 'selected' : '' ?>><?= htmlspecialchars($t['nom']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<form method="POST" action="<?= BASE_URL ?>admin/circuits/<?= $typeId ?>" class="fade-in fade-in-3">
    <div id="etapes-container">
        <?php foreach ($etapes as $i => $e): ?>
        <div class="card mb-2 circuit-step-row">
            <div class="card-body d-flex align-items-center gap-3 flex-wrap">
                <div class="step-number"><?= $i + 1 ?></div>
                <div style="flex:1; min-width:220px;">
                    <select name="role_id[]" class="form-select role-select">
                        <?php foreach ($roles as $r): ?>
                            <option value="<?= $r['id'] ?>" <?= $r['id'] == $e['role_id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex:1; min-width:200px;">
                    <input type="text" name="section[]" value="<?= htmlspecialchars($e['section_concernee'] ?? '') ?>" placeholder="Section concernée (optionnel)" class="form-control section-input-optional">
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger btn-supprimer-etape" aria-label="Supprimer cette étape">
                    <i class="ti ti-trash"></i>
                </button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <button type="button" id="btn-ajouter-etape" class="btn btn-outline-primary btn-sm mt-2">
        <i class="ti ti-plus me-1"></i> Ajouter un validateur
    </button>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Enregistrer le circuit</button>
    </div>
</form>

<template id="template-role-options">
    <?php foreach ($roles as $r): ?>
        <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['nom']) ?></option>
    <?php endforeach; ?>
</template>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new TomSelect('#type-select', {
        controlInput: null,
        dropdownParent: 'body',
        onChange: function(value) { window.location.href = '<?= BASE_URL ?>admin/circuits/' + value; },
        render: {
            option: function(data, escape) {
                const icon = data.$option ? data.$option.dataset.icon : 'ti-file-text';
                return '<div class="d-flex align-items-center gap-2"><i class="ti ' + escape(icon) + '" style="color:var(--text-muted);"></i>' + escape(data.text) + '</div>';
            },
            item: function(data, escape) {
                const icon = data.$option ? data.$option.dataset.icon : 'ti-file-text';
                return '<div class="d-flex align-items-center gap-2"><i class="ti ' + escape(icon) + '"></i>' + escape(data.text) + '</div>';
            }
        }
    });

    function initRoleSelect(el) {
        if (el.tomselect) return;
        new TomSelect(el, { controlInput: null, dropdownParent: 'body' });
    }
    document.querySelectorAll('.role-select').forEach(initRoleSelect);

    document.getElementById('btn-ajouter-etape').addEventListener('click', function() {
        const container = document.getElementById('etapes-container');
        const optionsHtml = document.getElementById('template-role-options').innerHTML;
        const row = document.createElement('div');
        row.className = 'card mb-2 circuit-step-row';
        row.innerHTML =
            '<div class="card-body d-flex align-items-center gap-3 flex-wrap">' +
            '<div class="step-number"></div>' +
            '<div style="flex:1; min-width:220px;"><select name="role_id[]" class="form-select role-select">' + optionsHtml + '</select></div>' +
            '<div style="flex:1; min-width:200px;"><input type="text" name="section[]" placeholder="Section concernée (optionnel)" class="form-control section-input-optional"></div>' +
            '<button type="button" class="btn btn-sm btn-outline-danger btn-supprimer-etape" aria-label="Supprimer cette étape"><i class="ti ti-trash"></i></button>' +
            '</div>';
        container.appendChild(row);
        initRoleSelect(row.querySelector('.role-select'));
        renumeroter();
    });

    document.getElementById('etapes-container').addEventListener('click', function(e) {
        const btn = e.target.closest('.btn-supprimer-etape');
        if (btn) {
            const row = btn.closest('.circuit-step-row');
            const sel = row.querySelector('.role-select');
            if (sel && sel.tomselect) sel.tomselect.destroy();
            row.remove();
            renumeroter();
        }
    });

    function renumeroter() {
        document.querySelectorAll('.circuit-step-row .step-number').forEach(function(el, i) { el.textContent = i + 1; });
    }
});
</script>