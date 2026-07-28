<h3 class="mb-4">Corriger la demande #<?= $demande['id'] ?></h3>

<form method="POST" action="<?= BASE_URL ?>demande/corriger/<?= $demande['id'] ?>">
    <div class="card mb-3">
        <div class="card-body row g-3">
            <?php foreach ($donnees as $champ => $valeur): ?>
            <div class="col-md-4">
                <label class="form-label"><?= htmlspecialchars($champ) ?></label>
                <input type="text" name="<?= htmlspecialchars($champ) ?>" value="<?= htmlspecialchars($valeur) ?>" class="form-control">
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <button type="submit" class="btn btn-warning">Resoumettre</button>
</form>