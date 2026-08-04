<h3 class="mb-1">Nouvelle demande — <?= htmlspecialchars($type['nom']) ?></h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de cette donnée. Les sections seront ensuite validées par les différents départements concernés.
</p>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">

    <div class="card mb-3">
        <div class="card-header">Informations générales</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Code Article</label>
                <input type="text" name="code_article" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Désignation</label>
                <input type="text" name="designation" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Code Barre</label>
                <input type="text" name="code_barre" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <input type="text" name="categorie" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Famille</label>
                <input type="text" name="famille" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Sous-famille</label>
                <input type="text" name="sous_famille" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Marque</label>
                <input type="text" name="marque" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Colisage <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Supply Chain</span></div>
        <div class="card-body row g-3">
            <div class="col-md-3"><label class="form-label">Volume (ML)</label>
                <input type="text" name="volume_ml" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Unité</label>
                <input type="text" name="unite" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Unité/Casier</label>
                <input type="number" name="unite_casier" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Casier/Palette</label>
                <input type="number" name="casier_palette" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Unité/Palette</label>
                <input type="number" name="unite_palette" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Tarifs <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Commercial</span></div>
        <div class="card-body row g-3">
            <div class="col-md-3"><label class="form-label">PU TTC</label>
                <input type="number" step="0.01" name="pu_ttc" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">TVA</label>
                <input type="number" step="0.01" name="tva" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Commission</label>
                <input type="text" name="commission" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Remise Dépositaires</label>
                <input type="text" name="remise_depositaires" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Remise BIM</label>
                <input type="text" name="remise_bim" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Tarif ACIMA</label>
                <input type="text" name="tarif_acima" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Tarif MARJANE</label>
                <input type="text" name="tarif_marjane" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Tarif CARREFOUR</label>
                <input type="text" name="tarif_carrefour" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Tarif KAZYON</label>
                <input type="text" name="tarif_kazyon" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Autres Tarifs</label>
                <input type="text" name="autres_tarifs_1" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Autres Tarifs</label>
                <input type="text" name="autres_tarifs_2" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Autres Tarifs</label>
                <input type="text" name="autres_tarifs_3" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Nomenclature des composants <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Qualité</span></div>
        <div class="card-body">
            <table class="table table-sm" id="composants-table">
                <thead><tr><th>Code Article</th><th>Désignation</th><th></th></tr></thead>
                <tbody id="composants-tbody">
                    <tr>
                        <td><input type="text" name="composant_code[]" class="form-control form-control-sm"></td>
                        <td><input type="text" name="composant_designation[]" class="form-control form-control-sm"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove-composant"><i class="ti ti-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" id="btn-ajouter-composant" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-plus me-1"></i> Ajouter composant
            </button>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Compta générale <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Comptabilité et Finance</span></div>
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label">Compte Comptable</label>
                <input type="text" name="compte_comptable" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Compte Analytique</label>
                <input type="text" name="compte_analytique" class="form-control"></div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="ti ti-send me-1"></i> Soumettre la demande</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var tbody = document.getElementById('composants-tbody');
    var btnAdd = document.getElementById('btn-ajouter-composant');

    if (btnAdd) {
        btnAdd.addEventListener('click', function() {
            var tr = document.createElement('tr');
            tr.innerHTML =
                '<td><input type="text" name="composant_code[]" class="form-control form-control-sm"></td>' +
                '<td><input type="text" name="composant_designation[]" class="form-control form-control-sm"></td>' +
                '<td><button type="button" class="btn btn-sm btn-outline-danger btn-remove-composant"><i class="ti ti-trash"></i></button></td>';
            tbody.appendChild(tr);
        });
    }

    if (tbody) {
        tbody.addEventListener('click', function(e) {
            var btn = e.target.closest('.btn-remove-composant');
            if (btn) {
                var rows = tbody.querySelectorAll('tr');
                if (rows.length > 1) btn.closest('tr').remove();
            }
        });
    }
});
</script>