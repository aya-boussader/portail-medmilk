<div class="fade-in fade-in-1 mb-3">
    <a href="<?= BASE_URL ?>admin/utilisateurs" class="row-action-link" style="gap:0.4rem;">
        <i class="ti ti-arrow-left"></i> Retour à la liste des utilisateurs
    </a>
</div>

<h3 class="fade-in fade-in-1 mb-4">Modifier l'utilisateur</h3>

<div class="row g-4">
    <div class="col-lg-8 fade-in fade-in-2">
        <div class="card">
            <div class="card-body">
                <form method="POST" class="row g-3" id="form-edit-user" novalidate>
                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" id="field-nom" value="<?= htmlspecialchars($utilisateur['nom']) ?>" class="form-control" required>
                        <div class="invalid-feedback-custom" data-for="field-nom"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prénom</label>
                        <input type="text" name="prenom" id="field-prenom" value="<?= htmlspecialchars($utilisateur['prenom']) ?>" class="form-control" required>
                        <div class="invalid-feedback-custom" data-for="field-prenom"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="field-email" value="<?= htmlspecialchars($utilisateur['email']) ?>" class="form-control" required>
                        <div class="invalid-feedback-custom" data-for="field-email"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rôle</label>
                        <select name="role_id" id="field-role" class="form-select" required>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= $r['id'] ?>" <?= $r['id'] == $utilisateur['role_id'] ? 'selected' : '' ?>><?= htmlspecialchars($r['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nouveau mot de passe</label>
                        <div class="input-icon-group">
                            <i class="ti ti-lock field-icon"></i>
                            <input type="password" name="mot_de_passe" id="field-password" class="form-control" style="padding-right:42px;">
                            <button type="button" class="password-toggle" id="toggle-password-edit" aria-label="Afficher le mot de passe">
                                <i class="ti ti-eye" id="toggle-password-edit-icon"></i>
                            </button>
                        </div>
                        <div style="font-size:0.78rem; color:var(--text-muted); margin-top:0.35rem;">
                            Laisser vide pour conserver le mot de passe actuel.
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2 mt-2">
                        <button type="submit" class="btn btn-primary" id="btn-save-user" style="min-width:180px;">
                            <i class="ti ti-device-floppy me-1"></i> Enregistrer
                        </button>
                        <a href="<?= BASE_URL ?>admin/utilisateurs" class="btn btn-outline-light">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 fade-in fade-in-3">
        <div class="card">
            <div class="card-header"><i class="ti ti-info-circle me-1"></i> Informations système</div>
            <div class="card-body">
                <div class="data-field">
                    <div class="label">Date de création</div>
                    <div class="value"><?= htmlspecialchars($utilisateur['date_creation'] ?? '—') ?></div>
                </div>
                <div class="data-field">
                    <div class="label">Créé par</div>
                    <div class="value"><?= !empty($utilisateur['cree_par_prenom']) ? htmlspecialchars($utilisateur['cree_par_prenom'] . ' ' . $utilisateur['cree_par_nom']) : '—' ?></div>
                </div>
                <div class="data-field">
                    <div class="label">Dernière modification</div>
                    <div class="value"><?= htmlspecialchars($utilisateur['date_modification'] ?? '—') ?></div>
                </div>
                <div class="data-field">
                    <div class="label">Modifié par</div>
                    <div class="value"><?= !empty($utilisateur['modifie_par_prenom']) ? htmlspecialchars($utilisateur['modifie_par_prenom'] . ' ' . $utilisateur['modifie_par_nom']) : '—' ?></div>
                </div>
                <div class="data-field">
                    <div class="label">Dernière connexion</div>
                    <div class="value"><?= htmlspecialchars($utilisateur['derniere_connexion'] ?? '—') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toast de succès si redirection après sauvegarde
    <?php if (!empty($flashSuccess)): ?>
    (function () {
        const toast = document.createElement('div');
        toast.className = 'alert alert-success';
        toast.style.cssText = 'position:fixed; bottom:24px; right:24px; z-index:200; box-shadow:0 10px 26px rgba(15,23,42,0.12);';
        toast.innerHTML = '<i class="ti ti-circle-check me-1"></i> Utilisateur mis à jour avec succès.';
        document.body.appendChild(toast);
        setTimeout(function () { toast.remove(); }, 3200);
    })();
    <?php endif; ?>

    // Afficher/masquer mot de passe
    const toggle = document.getElementById('toggle-password-edit');
    const field = document.getElementById('field-password');
    const icon = document.getElementById('toggle-password-edit-icon');
    toggle.addEventListener('click', function () {
        const isPwd = field.type === 'password';
        field.type = isPwd ? 'text' : 'password';
        icon.className = isPwd ? 'ti ti-eye-off' : 'ti ti-eye';
    });

    // Validation en temps réel
    const form = document.getElementById('form-edit-user');
    const rules = {
        'field-nom': { required: true, message: 'Ce champ est obligatoire.' },
        'field-prenom': { required: true, message: 'Ce champ est obligatoire.' },
        'field-email': { required: true, email: true, message: 'Adresse email invalide.' },
    };

    function validateField(id) {
        const field = document.getElementById(id);
        const rule = rules[id];
        const feedback = document.querySelector('.invalid-feedback-custom[data-for="' + id + '"]');
        let valid = true, msg = '';

        if (rule.required && !field.value.trim()) { valid = false; msg = 'Ce champ est obligatoire.'; }
        else if (rule.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) { valid = false; msg = 'Adresse email invalide.'; }

        field.classList.toggle('is-invalid', !valid);
        field.classList.toggle('is-valid', valid && field.value.trim() !== '');
        if (feedback) { feedback.textContent = valid ? '' : msg; feedback.style.display = valid ? 'none' : 'block'; }
        return valid;
    }

    Object.keys(rules).forEach(function (id) {
        const field = document.getElementById(id);
        field.addEventListener('input', function () { validateField(id); });
        field.addEventListener('blur', function () { validateField(id); });
    });

    form.addEventListener('submit', function (e) {
        let allValid = true;
        Object.keys(rules).forEach(function (id) { if (!validateField(id)) allValid = false; });
        if (!allValid) {
            e.preventDefault();
            return;
        }
        const btn = document.getElementById('btn-save-user');
        btn.disabled = true;
        btn.innerHTML = '<i class="ti ti-loader-2" style="display:inline-block;animation:spin 0.7s linear infinite;"></i> Enregistrement...';
    });
});
</script>