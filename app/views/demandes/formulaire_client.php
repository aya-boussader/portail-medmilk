<?php
$estGMS = strpos($type['nom'], 'GMS') !== false;
$estDepositaire = strpos($type['nom'], 'Dépositaire') !== false;
$labelIdentite = $estDepositaire ? 'Distributeur' : 'Nom et Prénom';
?>

<h3 class="mb-4">Nouvelle demande — <?= htmlspecialchars($type['nom']) ?></h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de cette donnée. Les sections seront ensuite validées par les différents départements concernés.
</p>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">
    <div class="card mb-3">
        <div class="card-header">Informations générales</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label"><?= $labelIdentite ?></label>
                <input type="text" name="identite" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <input type="text" name="categorie" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">I.C.E / C.I.N</label>
                <input type="text" name="ice_cin" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Agence</label>
                <input type="text" name="agence" class="form-control" required></div>
            <?php if ($estGMS): ?>
            <div class="col-md-4"><label class="form-label">Code EDI</label>
                <input type="text" name="code_edi" class="form-control" required></div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Conditions tarifs<span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Directeur Commercial</span></div>
        <div class="card-body">
            <table class="table table-sm">             
                    <tr>
                        <th>Article</th>
                        <th>Code Article</th>
                        <th>Famille</th>
                        <th>Sous famille</th>
                        <th>Remise (%)</th>
                        <th>Tarifs (Prix)</th>
                    </tr>
                </thead>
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

    <div class="card mb-3">
        <div class="card-header">Conditions financières <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Directeur Financier</span></div>        
        <div class="card-body row g-3">
            <div class="col-md-<?= $estDepositaire ? 6 : 4 ?>"><label class="form-label">Plafond de crédit</label>
                <input type="text" name="plafond_credit" class="form-control" required></div>
            <div class="col-md-<?= $estDepositaire ? 6 : 4 ?>"><label class="form-label">Chèque de caution</label>
                <input type="text" name="cheque_caution" class="form-control" required></div>
            <?php if (!$estDepositaire): ?>
            <div class="col-md-4"><label class="form-label">Payeur</label>
                <input type="text" name="payeur" class="form-control" required></div>
            <?php endif; ?>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Soumettre la demande</button>
</form>