<h3 class="mb-4">Paramètres SMTP</h3>

<?php if (!empty($flashSuccess)): ?>
<div class="alert alert-success"><i class="ti ti-circle-check me-1"></i> Paramètres mis à jour avec succès.</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST" class="row g-3">
            <div class="col-md-8"><label class="form-label">Serveur SMTP</label>
                <input type="text" name="smtp_host" value="<?= htmlspecialchars($config['smtp_host']) ?>" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Port</label>
                <input type="number" name="smtp_port" value="<?= htmlspecialchars($config['smtp_port']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Compte expéditeur</label>
                <input type="email" name="smtp_user" value="<?= htmlspecialchars($config['smtp_user']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Nom affiché de l'expéditeur</label>
                <input type="text" name="smtp_from_name" value="<?= htmlspecialchars($config['smtp_from_name']) ?>" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Mot de passe</label>
                <input type="password" name="smtp_pass" class="form-control" placeholder="Laisser vide pour conserver le mot de passe actuel"></div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-1"></i> Enregistrer</button>
            </div>
        </form>
    </div>
</div>