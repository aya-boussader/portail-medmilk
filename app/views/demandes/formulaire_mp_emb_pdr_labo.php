<h3 class="mb-4">Nouvelle demande — <?= htmlspecialchars($type['nom']) ?></h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de cette donnée. Les sections seront ensuite validées par les différents départements concernés.
</p>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">
    <div class="card mb-3">
        <div class="card-header">Identification du produit</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Code Article système</label>
                <input type="text" name="code_article_systeme" class="form-control" required></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Informations Achat</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Désignation</label>
                <input type="text" name="designation" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Gestion en stock</label>
                <select name="gestion_stock" class="form-select">
                    <option value="oui">Oui</option>
                    <option value="non">Non</option>
                </select></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <input type="text" name="categorie" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">Level 0</label>
                <input type="text" name="level_0" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Level 1</label>
                <input type="text" name="level_1" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Level 2</label>
                <input type="text" name="level_2" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Level 3</label>
                <input type="text" name="level_3" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Informations Achats / Logistique <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Achat</span></div>    
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Fournisseur principal</label>
                <input type="text" name="fournisseur_principal" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Prix d'achat HT Brut</label>
                <input type="number" step="0.01" name="prix_achat_ht_brut" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Durée de vie</label>
                <input type="text" name="duree_vie" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Informations Comptabilité Analytique</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Axe Centre de coût</label>
                <input type="text" name="axe_centre_cout" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Axe Parc Auto</label>
                <input type="text" name="axe_parc_auto" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Axe Projet</label>
                <input type="text" name="axe_projet" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Stockage <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Finance</span></div>    
        <div class="card-body row g-3">
            <div class="col-md-3"><label class="form-label">Unité d'achat</label>
                <input type="text" name="unite_achat" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Unité de stockage</label>
                <input type="text" name="unite_stockage" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Stock minimum</label>
                <input type="number" name="stock_minimum" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Stock maximum</label>
                <input type="number" name="stock_maximum" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Compta Achat</label>
                <input type="text" name="compta_achat" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Nature achat</label>
                <input type="text" name="nature_achat" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">TVA</label>
                <input type="number" step="0.01" name="tva" class="form-control"></div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Soumettre la demande</button>
</form>