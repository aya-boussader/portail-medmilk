<h3 class="mb-1">Nouvelle demande — <?= htmlspecialchars($type['nom']) ?></h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de cette donnée. Les sections seront ensuite validées par les différents départements concernés.
</p>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">

    <div class="card mb-3">
        <div class="card-header">Informations générales</div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Code fournisseur</label>
                <input type="text" name="code_fournisseur" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Raison sociale</label>
                <input type="text" name="raison_sociale" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <input type="text" name="categorie" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Nom et poste du contact</label>
                <input type="text" name="nom_poste_contact" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Adresse livraison</label>
                <input type="text" name="adresse_livraison" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Identifiant fiscal</label>
                <input type="text" name="identifiant_fiscal" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Patente</label>
                <input type="text" name="patente" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">ICE</label>
                <input type="text" name="ice" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Registre de commerce</label>
                <input type="text" name="registre_commerce" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Fax</label>
                <input type="text" name="fax" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Pays</label>
                <input type="text" name="pays" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Ville</label>
                <input type="text" name="ville" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">TEL Mobile</label>
                <input type="text" name="tel_mobile" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">TEL Fixe</label>
                <input type="text" name="tel_fixe" class="form-control"></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Modalités de règlement</div>
        <div class="card-body row g-3">
            <div class="col-md-3"><label class="form-label">Mode de paiement</label>
                <select name="mode_paiement" class="form-select" required>
                    <option value="Espece">Espèce</option>
                    <option value="Cheque">Chèque</option>
                    <option value="Virement">Virement</option>
                    <option value="Effet_lettre_change">Effet/Lettre de change</option>
                </select></div>
            <div class="col-md-3"><label class="form-label">Délai de paiement</label>
                <input type="text" name="delai_paiement" class="form-control"></div>
            <div class="col-md-3"><label class="form-label">Devise de règlement</label>
                <select name="devise_reglement" class="form-select" required>
                    <option value="Comptant">Comptant</option>
                    <option value="MAD">MAD</option>
                    <option value="EUR">EUR</option>
                </select></div>
            <div class="col-md-3"><label class="form-label">Catégorie fournisseur</label>
                <select name="categorie_fournisseur" class="form-select" required>
                    <option value="FL">FL - Fournisseur local</option>
                    <option value="EI">EI - Fournisseur import</option>
                    <option value="FG">FG - Fournisseur Groupe</option>
                    <option value="EL">EL - Eleveur</option>
                </select></div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">Informations facultatives <span class="dept-badge dept-badge-todo"><i class="ti ti-clock"></i> À valider par Finance</span></div>
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Banque</label>
                <input type="text" name="banque" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Agence</label>
                <input type="text" name="agence" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">RIB</label>
                <input type="text" name="rib" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Ville</label>
                <input type="text" name="ville_facultatif" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Commentaire</label>
                <input type="text" name="commentaire" class="form-control"></div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary"><i class="ti ti-send me-1"></i> Soumettre la demande</button>
</form>