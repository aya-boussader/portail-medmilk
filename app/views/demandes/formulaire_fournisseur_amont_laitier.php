<h3 class="mb-4">Nouvelle demande — <?= htmlspecialchars($type['nom']) ?></h3>
<p class="form-header-desc mb-4">
    Complétez les informations nécessaires à la création de cette donnée. Les sections seront ensuite validées par les différents départements concernés.
</p>

<div class="alert alert-info">Ce type de demande ne nécessite aucune validation intermédiaire — elle sera transmise directement au Service Informatique.</div>

<form method="POST" action="<?= BASE_URL ?>demande/soumettre/<?= $type['id'] ?>" class="demande-form" data-type-id="<?= $type['id'] ?>">
    <div class="card mb-3">
        <div class="card-body row g-3">
            <div class="col-md-4"><label class="form-label">Code fournisseur</label>
                <input type="text" name="code_fournisseur" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Nom</label>
                <input type="text" name="nom" class="form-control" ></div>
            <div class="col-md-4"><label class="form-label">Prénom</label>
                <input type="text" name="prenom" class="form-control" ></div>
            <div class="col-md-4"><label class="form-label">Catégorie</label>
                <input type="text" name="categorie" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">N° CIN</label>
                <input type="text" name="cin" class="form-control" placeholder="ex : EE123456" required></div>
            <div class="col-md-4"><label class="form-label">Adresse</label>
                <input type="text" name="adresse" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">RIB</label>
                <input type="text" name="rib" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Type de producteur</label>
                <select name="type_producteur" class="form-select">
                    <option value="Cooperatif">Coopératif</option>
                    <option value="Ferme">Ferme</option>
                    <option value="Ramasseur">Ramasseur</option>
                </select></div>
            <div class="col-md-4"><label class="form-label">Zone</label>
                <input type="text" name="zone" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Type de Bac à Lait</label>
                <select name="type_bac_lait" class="form-select">
                    <option value="MEDMILK">MEDMILK</option>
                    <option value="AUTRE">AUTRE</option>
                </select></div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Soumettre la demande</button>
</form>