<h3 class="mb-1">Nouvelle demande — <?= htmlspecialchars($type['nom']) ?></h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de cette donnée.
</p>

<div class="alert alert-info">Ce type de demande ne nécessite aucune validation intermédiaire — elle sera transmise directement au Service Informatique.</div>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">

    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Code fournisseur</label>
                <input type="text" name="code_fournisseur" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <input type="text" name="categorie" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">N° CIN</label>
                <input type="text" name="cin" class="form-control" placeholder="ex : EE123456"></div>
            <div class="col-md-4"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">RIB</label>
                <input type="text" name="rib" class="form-control"></div>

            <div class="col-md-4">
                <label class="form-label">Type de producteur</label>
                <select name="type_producteur" id="select-type-producteur" data-no-ts="1"></select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Zone</label>
                <select name="zone" id="select-zone" data-no-ts="1"></select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tourniquet</label>
                <select name="tourniquet" id="select-tourniquet" data-no-ts="1"></select>
            </div>

            <div class="col-md-4"><label class="form-label">Type de Bac à Lait</label>
                <select name="type_bac_lait" class="form-select">
                    <option value="MEDMILK">MEDMILK</option>
                    <option value="AUTRE">AUTRE</option>
                </select></div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="ti ti-send me-1"></i> Soumettre la demande</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Type de producteur — choix ou saisie libre directement dans le champ
    var tsProducteur = new TomSelect('#select-type-producteur', {
        options: [
            { value: 'Cooperatif', text: 'Coopératif' },
            { value: 'Ferme', text: 'Ferme' },
            { value: 'Ramasseur', text: 'Ramasseur' },
        ],
        create: true,
        createOnBlur: true,
        persist: false,
        controlInput: '<input>',
        dropdownParent: 'body',
        placeholder: 'Choisir ou taper une valeur...',
    });

    // Zone — choix ou saisie libre
    var tsZone = new TomSelect('#select-zone', {
        options: [
            { value: 'HAOUZ', text: 'HAOUZ' },
            { value: 'DOUKALA', text: 'DOUKALA' },
            { value: 'TADLA', text: 'TADLA' },
        ],
        create: true,
        createOnBlur: true,
        persist: false,
        controlInput: '<input>',
        dropdownParent: 'body',
        placeholder: 'Choisir ou taper une valeur...',
    });

    // Tourniquet — dépend de la zone, choix ou saisie libre
    var tsTourniquet = new TomSelect('#select-tourniquet', {
        options: [],
        create: true,
        createOnBlur: true,
        persist: false,
        controlInput: '<input>',
        dropdownParent: 'body',
        placeholder: 'Sélectionnez d\'abord une zone',
    });
    tsTourniquet.disable();

    tsZone.on('change', function(value) {
        tsTourniquet.clear(true);
        tsTourniquet.clearOptions();

        var zonesConnues = ['HAOUZ', 'DOUKALA', 'TADLA'];
        if (!value) {
            tsTourniquet.disable();
            tsTourniquet.settings.placeholder = "Sélectionnez d'abord une zone";
            tsTourniquet.inputState();
            return;
        }

        if (zonesConnues.indexOf(value) !== -1) {
            [1, 2, 3].forEach(function(n) {
                tsTourniquet.addOption({ value: value + ' ' + n, text: value + ' ' + n });
            });
        }
        tsTourniquet.settings.placeholder = 'Choisir ou taper une valeur...';
        tsTourniquet.enable();
        tsTourniquet.refreshOptions(false);
    });
});
</script>