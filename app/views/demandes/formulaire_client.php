<h3 class="mb-1">Nouvelle demande — Client</h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de ce client. Selon la catégorie choisie, certains champs s'affichent automatiquement.
</p>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">

    <div class="card mb-3">
        <div class="card-header">Informations générales</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Nom / Distributeur</label>
                <input type="text" name="identite" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <select name="categorie" id="categorie-client-select" class="form-select" required>
                    <option value="Dépositaire">Dépositaire</option>
                    <option value="CHR">CHR</option>
                    <option value="GMS">GMS</option>
                </select></div>
            <div class="col-md-4"><label class="form-label">Identifiant fiscal</label>
                <input type="text" name="identifiant_fiscal" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Patente</label>
                <input type="text" name="patente" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Téléphone</label>
                <input type="text" name="tel" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Identifiant externe</label>
                <input type="text" name="identifiant_externe" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Agence</label>
                <input type="text" name="agence" class="form-control"></div>
            <div class="col-md-4" id="wrap-code-edi" style="display:none;">
                <label class="form-label">Code EDI</label>
                <input type="text" name="code_edi" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Conditions financières <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Directeur Financier</span></div>
        <div class="card-body row g-3">
            <div class="col-md-6"><label class="form-label">Plafond de crédit</label>
                <input type="text" name="plafond_credit" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Chèque de caution</label>
                <input type="text" name="cheque_caution" class="form-control"></div>
            <div class="col-md-6" id="wrap-payeur-site" style="display:none;">
                <label class="form-label">Payeur/Site</label>
                <select name="payeur_site" id="payeur-site-select" class="form-select">
                    <option value="Payeur">Payeur</option>
                    <option value="Site">Site</option>
                </select>
            </div>
        </div>
    </div>

    <div class="card mb-3" id="card-taux-remise">
        <div class="card-header">Taux de remise <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Directeur Commercial</span></div>
        <div class="card-body">
            <table class="table table-sm">
                <thead><tr><th>Article</th><th>Code Article</th><th>Famille</th><th>Sous famille</th><th>Remise (%)</th><th>Tarifs (Prix)</th></tr></thead>
                <tbody>
                    <?php for ($i = 1; $i <= 10; $i++): ?>
                    <tr>
                        <td><input type="text" name="remise_article_<?= $i ?>" class="form-control form-control-sm" placeholder="ex : lait"></td>
                        <td><input type="text" name="remise_code_article_<?= $i ?>" class="form-control form-control-sm"></td>
                        <td><input type="text" name="remise_famille_<?= $i ?>" class="form-control form-control-sm"></td>
                        <td><input type="text" name="remise_sous_famille_<?= $i ?>" class="form-control form-control-sm"></td>
                        <td><input type="text" name="remise_taux_<?= $i ?>" class="form-control form-control-sm" placeholder="ex : 12%"></td>
                        <td><input type="number" step="0.01" name="remise_tarif_<?= $i ?>" class="form-control form-control-sm"></td>
                    </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="ti ti-send me-1"></i> Soumettre la demande</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var catSel = document.getElementById('categorie-client-select');
    var wrapPayeurSite = document.getElementById('wrap-payeur-site');
    var wrapEdi = document.getElementById('wrap-code-edi');
    var payeurSiteSel = document.getElementById('payeur-site-select');
    var cardTauxRemise = document.getElementById('card-taux-remise');

    function updateTauxRemiseVisibility() {
        var cat = catSel.value;
        if (cat === 'CHR' || cat === 'GMS') {
            cardTauxRemise.style.display = (payeurSiteSel.value === 'Site') ? 'none' : '';
        } else {
            cardTauxRemise.style.display = '';
        }
    }

    function updateCategorie() {
        var v = catSel.value;
        var estChrGms = (v === 'CHR' || v === 'GMS');
        wrapPayeurSite.style.display = estChrGms ? '' : 'none';
        wrapEdi.style.display = (v === 'GMS') ? '' : 'none';
        updateTauxRemiseVisibility();
    }

    catSel.addEventListener('change', updateCategorie);
    payeurSiteSel.addEventListener('change', updateTauxRemiseVisibility);
    updateCategorie();
});
</script>