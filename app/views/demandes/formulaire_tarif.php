<h3 class="mb-1">Nouvelle demande — Tarif</h3>
<p class="form-header-desc mb-4">
    Ajoutez une ou plusieurs lignes tarifaires. Utilisez le bouton « Ajouter une ligne » pour en saisir davantage.
</p>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">

    <div class="card mb-3">
        <div class="card-header">Taux de remise</div>
        <div class="card-body">
            <table class="table table-sm" id="tarif-table">
                <thead>
                    <tr><th>Article</th><th>Code Article</th><th>Famille</th><th>Sous famille</th><th>Remise (%)</th><th>Tarifs (Prix)</th><th></th></tr>
                </thead>
                <tbody id="tarif-tbody">
                    <tr>
                        <td><input type="text" name="tarif_article[]" class="form-control form-control-sm" placeholder="ex : lait"></td>
                        <td><input type="text" name="tarif_code_article[]" class="form-control form-control-sm"></td>
                        <td><input type="text" name="tarif_famille[]" class="form-control form-control-sm"></td>
                        <td><input type="text" name="tarif_sous_famille[]" class="form-control form-control-sm"></td>
                        <td><input type="text" name="tarif_remise[]" class="form-control form-control-sm" placeholder="ex : 12%"></td>
                        <td><input type="number" step="0.01" name="tarif_prix[]" class="form-control form-control-sm"></td>
                        <td><button type="button" class="btn btn-sm btn-outline-danger btn-remove-tarif"><i class="ti ti-trash"></i></button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" id="btn-ajouter-tarif" class="btn btn-outline-primary btn-sm">
                <i class="ti ti-plus me-1"></i> Ajouter une ligne
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="ti ti-send me-1"></i> Soumettre la demande</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var tbody = document.getElementById('tarif-tbody');
    var btnAdd = document.getElementById('btn-ajouter-tarif');

    btnAdd.addEventListener('click', function() {
        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td><input type="text" name="tarif_article[]" class="form-control form-control-sm"></td>' +
            '<td><input type="text" name="tarif_code_article[]" class="form-control form-control-sm"></td>' +
            '<td><input type="text" name="tarif_famille[]" class="form-control form-control-sm"></td>' +
            '<td><input type="text" name="tarif_sous_famille[]" class="form-control form-control-sm"></td>' +
            '<td><input type="text" name="tarif_remise[]" class="form-control form-control-sm"></td>' +
            '<td><input type="number" step="0.01" name="tarif_prix[]" class="form-control form-control-sm"></td>' +
            '<td><button type="button" class="btn btn-sm btn-outline-danger btn-remove-tarif"><i class="ti ti-trash"></i></button></td>';
        tbody.appendChild(tr);
    });

    tbody.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-remove-tarif');
        if (btn) {
            var rows = tbody.querySelectorAll('tr');
            if (rows.length > 1) btn.closest('tr').remove();
        }
    });
});
</script>