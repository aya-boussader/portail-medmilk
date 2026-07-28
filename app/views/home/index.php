<div class="fade-in fade-in-1 mb-4" style="padding-top: 2.5rem; text-align:center;">
    <span class="hero-pill"><span class="dot"></span> Plateforme sécurisée & en ligne</span>
</div>

<div class="row align-items-center" style="padding-bottom: 3rem;">
    <div class="col-lg-6 fade-in fade-in-2">
        <h1 style="font-size: 3.4rem; font-weight: 800; letter-spacing: -1.5px; line-height: 1.08;">
            Validez vos demandes<br>
            <span style="background: var(--gradient-brand); -webkit-background-clip: text; background-clip: text; color: transparent;">en toute confiance</span>
        </h1>

        <p class="mt-4" style="color: #0F172A; font-size: 1.05rem; line-height: 1.7; max-width: 480px;">
            Une plateforme dédiée aux collaborateurs MEDMILK pour créer, valider
            et suivre les demandes de données de base de l'ERP Sage X3 — le tout
            de manière sécurisée.
        </p>

        <div class="mt-4 d-flex gap-3">
            <a href="<?= BASE_URL ?>auth/login" class="btn btn-primary btn-lg px-4">
                Se connecter <i class="ti ti-arrow-right ms-1"></i>
            </a>
        </div>

        <p class="mt-3" style="color: var(--text-muted); font-size: 0.85rem;">
            Les accès sont créés par le service Informatique. Contactez votre administrateur si besoin.
        </p>

        <div class="row g-3 mt-3" style="max-width: 480px;">
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-icon"><i class="ti ti-clipboard-check"></i></div>
                    <div class="stat-value" data-count="3000" data-suffix="+">0</div>
                    <div class="stat-label">Demandes validées</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-icon"><i class="ti ti-building"></i></div>
                    <div class="stat-value" data-count="25">0</div>
                    <div class="stat-label">Départements</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-card">
                    <div class="stat-icon"><i class="ti ti-bolt"></i></div>
                    <div class="stat-value" data-count="99.9" data-suffix="%">0%</div>
                    <div class="stat-label">Disponibilité</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 d-none d-lg-block fade-in fade-in-3">
        <div class="dash-mock float-anim" id="dash-mock">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <strong style="font-size:0.9rem;">Tableau de bord</strong>
                <span class="badge bg-success badge-pulse">En ligne</span>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-4"><div class="dash-kpi"><div class="v">128</div><div class="l">Total</div></div></div>
                <div class="col-4"><div class="dash-kpi"><div class="v">14</div><div class="l">En cours</div></div></div>
                <div class="col-4"><div class="dash-kpi"><div class="v">6%</div><div class="l">Rejet</div></div></div>
            </div>

            <div class="d-flex align-items-center gap-3 mb-3 p-2" style="background:var(--bg-card-feature); border-radius:12px;">
                <div class="dash-donut" id="dash-donut"><span>68%</span></div>
                <div class="flex-grow-1">
                    <div style="font-size:0.72rem; color:#64748B;">Taux de validation</div>
                    <div class="dash-sparkline mt-1" id="dash-sparkline">
                        <i data-h="40"></i><i data-h="65"></i><i data-h="50"></i>
                        <i data-h="80"></i><i data-h="60"></i><i data-h="95"></i>
                        <i data-h="75"></i>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between" style="font-size:0.72rem; color:#64748B; margin-bottom:4px;">
                    <span>Article Produit Fini</span><span>68%</span>
                </div>
                <div class="dash-bar"><span data-w="68"></span></div>
                <div class="d-flex justify-content-between mt-2" style="font-size:0.72rem; color:#64748B; margin-bottom:4px;">
                    <span>Fournisseur</span><span>42%</span>
                </div>
                <div class="dash-bar"><span data-w="42"></span></div>
            </div>

            <div class="dash-row"><span>#128 — Article Produit Fini</span><span class="badge bg-info">En validation</span></div>
            <div class="dash-row"><span>#127 — Client GMS</span><span class="badge bg-success">Clôturée</span></div>
            <div class="dash-row"><span>#126 — Fournisseur</span><span class="badge bg-warning">Rejetée</span></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Compteurs animés
    document.querySelectorAll('.stat-value').forEach(function(el) {
        const target = parseFloat(el.dataset.count);
        const suffix = el.dataset.suffix || '';
        const isDecimal = target % 1 !== 0;
        let start = null;
        const duration = 1200;
        function step(ts) {
            if (!start) start = ts;
            const progress = Math.min((ts - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const value = target * eased;
            el.textContent = (isDecimal ? value.toFixed(1) : Math.round(value)) + suffix;
            if (progress < 1) requestAnimationFrame(step);
        }
        setTimeout(function() { requestAnimationFrame(step); }, 500);
    });

    // Barres de progression + donut + sparkline animés au chargement
    setTimeout(function() {
        document.querySelectorAll('.dash-bar span[data-w]').forEach(function(el) {
            el.style.width = el.dataset.w + '%';
        });
        const donut = document.getElementById('dash-donut');
        if (donut) donut.style.background = 'conic-gradient(#2563EB 0% 68%, #E2E8F0 68% 100%)';
        document.querySelectorAll('#dash-sparkline i[data-h]').forEach(function(el) {
            el.style.height = el.dataset.h + '%';
        });
    }, 700);

    // Apparition au scroll
    const el = document.getElementById('features-row');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    if (el) observer.observe(el);
});
</script>

<div class="row g-4 reveal-on-scroll" id="features-row">
    <div class="col-md-3 col-6">
        <div class="card card-feature h-100">
            <div class="card-body">
                <div class="feature-icon-circle"><i class="ti ti-shield-check"></i></div>
                <h6>Circuit sécurisé</h6>
                <p style="font-size: 0.85rem;">Chaque demande suit un circuit d'approbation multi-niveaux avant intégration.</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-feature h-100">
            <div class="card-body">
                <div class="feature-icon-circle"><i class="ti ti-history"></i></div>
                <h6>Traçabilité complète</h6>
                <p style="font-size: 0.85rem;">Historique détaillé des validations, rejets et délais pour chaque demande.</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-feature h-100">
            <div class="card-body">
                <div class="feature-icon-circle"><i class="ti ti-mail"></i></div>
                <h6>Notifications email</h6>
                <p style="font-size: 0.85rem;">Notifications automatiques à chaque étape du circuit de validation.</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="card card-feature h-100">
            <div class="card-body">
                <div class="feature-icon-circle"><i class="ti ti-file-check"></i></div>
                <h6>Fiche PDF signée</h6>
                <p style="font-size: 0.85rem;">Génération automatique d'une fiche récapitulative une fois validée.</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const el = document.getElementById('features-row');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });
    if (el) observer.observe(el);
});
</script>