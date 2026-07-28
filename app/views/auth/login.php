<div class="row justify-content-center align-items-center" style="min-height: 78vh;">
    <div class="col-md-6 d-flex justify-content-center">

        <div style="max-width: 480px; width: 100%;">

            <div class="text-center mb-4 fade-in fade-in-1">
                <span class="hero-pill"><span class="dot"></span> Plateforme sécurisée & interne</span>
            </div>

            <div class="text-center mb-4 fade-in fade-in-2">
                <h2 style="font-size: 2.1rem; font-weight: 800; letter-spacing: -0.03em; line-height: 1.15;">Bon retour</h2>
                <p class="mt-2" style="color: var(--text-secondary); font-size: 0.92rem;">Connectez-vous pour accéder au portail</p>
            </div>

            <div class="login-card fade-in fade-in-3">

                <?php if (!empty($erreur)): ?>
                    <div class="alert alert-danger py-2 px-3 mb-3" style="font-size: 0.88rem;"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>

                <form method="POST" action="<?= BASE_URL ?>auth/login">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <div class="input-icon-group">
                            <i class="ti ti-mail field-icon"></i>
                            <input type="email" name="email" class="form-control" placeholder="vous@medmilk.ma" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Mot de passe</label>
                        <div class="input-icon-group">
                            <i class="ti ti-lock field-icon"></i>
                            <input type="password" name="mot_de_passe" id="password-field" class="form-control" placeholder="••••••••" style="padding-right:42px;" required>
                            <button type="button" class="password-toggle" id="toggle-password" aria-label="Afficher le mot de passe">
                                <i class="ti ti-eye" id="toggle-password-icon"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('toggle-password');
    const field = document.getElementById('password-field');
    const icon = document.getElementById('toggle-password-icon');
    if (toggle && field) {
        toggle.addEventListener('click', function() {
            const isPassword = field.type === 'password';
            field.type = isPassword ? 'text' : 'password';
            icon.className = isPassword ? 'ti ti-eye-off' : 'ti ti-eye';
        });
    }
});
</script>