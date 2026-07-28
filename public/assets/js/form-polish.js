document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form.demande-form');
    if (!form) return;

    const typeId = form.dataset.typeId || 'generique';
    const draftKey = 'brouillon_demande_' + typeId;

    /* ===== 1. Transformer les cartes de section en accordéon ===== */
    const cards = Array.from(form.querySelectorAll(':scope > .card.mb-3'));
    const sections = [];

    cards.forEach(function (card, i) {
        const header = card.querySelector('.card-header');
        const body = card.querySelector('.card-body');
        if (!header || !body) return;

        const secId = 'form-sec-' + i;
        body.classList.add('collapse', 'show');
        body.id = secId;

        header.classList.add('section-toggle');
        header.setAttribute('data-bs-toggle', 'collapse');
        header.setAttribute('data-bs-target', '#' + secId);
        header.setAttribute('aria-expanded', 'true');
        header.setAttribute('role', 'button');
        header.setAttribute('tabindex', '0');

        const titleText = header.textContent.trim();
        header.innerHTML = '<span class="d-flex align-items-center gap-2"><i class="ti ti-folder" style="color:var(--text-muted);"></i><strong style="font-size:0.9rem;">' + titleText + '</strong></span><i class="ti ti-chevron-down chevron"></i>';

        card.classList.add('accordion-section');
        card.id = 'anchor-' + secId;
        card.setAttribute('data-section-anchor', titleText);

        sections.push({ id: secId, card: card, title: titleText, body: body });
    });

    /* ===== 2. Navigation rapide entre sections ===== */
    if (sections.length > 1) {
        const nav = document.createElement('div');
        nav.className = 'section-anchor-nav';
        sections.forEach(function (s, i) {
            const a = document.createElement('a');
            a.href = '#anchor-' + s.id;
            a.textContent = s.title;
            a.dataset.target = 'anchor-' + s.id;
            if (i === 0) a.classList.add('active');
            a.addEventListener('click', function (e) {
                e.preventDefault();
                document.getElementById('anchor-' + s.id).scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
            nav.appendChild(a);
        });
        form.parentNode.insertBefore(nav, form);

        const navLinks = nav.querySelectorAll('a');
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    navLinks.forEach(function (l) { l.classList.remove('active'); });
                    const link = nav.querySelector('[data-target="' + entry.target.id + '"]');
                    if (link) link.classList.add('active');
                }
            });
        }, { rootMargin: '-20% 0px -70% 0px' });
        sections.forEach(function (s) { observer.observe(s.card); });
    }

    /* ===== 3. Barre de progression — sur TOUS les champs, pas seulement required ===== */
    const progressWrap = document.createElement('div');
    progressWrap.className = 'form-progress-wrap';
    progressWrap.innerHTML =
        '<div class="form-progress-label"><span id="progress-text">0 champ complété</span><span id="progress-pct">0%</span></div>' +
        '<div class="form-progress-track"><div class="form-progress-fill" id="progress-fill"></div></div>';
    form.parentNode.insertBefore(progressWrap, form);

    const allFields = Array.from(form.querySelectorAll('input, select, textarea')).filter(function (f) {
        return f.name && f.type !== 'hidden' && f.type !== 'submit' && f.type !== 'button' && f.name !== 'type_id';
    });
    const requiredFields = allFields.filter(function (f) { return f.hasAttribute('required'); });

    function isFieldFilled(f) {
        return f.value && f.value.trim() !== '';
    }

    function updateProgress() {
        const total = allFields.length;
        const filled = allFields.filter(isFieldFilled).length;
        const pct = total > 0 ? Math.round((filled / total) * 100) : 100;
        document.getElementById('progress-fill').style.width = pct + '%';
        document.getElementById('progress-pct').textContent = pct + '%';
        document.getElementById('progress-text').textContent = filled + ' champ' + (filled > 1 ? 's' : '') + ' complété' + (filled > 1 ? 's' : '') + ' sur ' + total;
        return { total: total, filled: filled, requiredTotal: requiredFields.length, requiredFilled: requiredFields.filter(isFieldFilled).length };
    }

    /* ===== 4. Validation visuelle en direct + astérisque obligatoire (champs required uniquement) ===== */
    requiredFields.forEach(function (field) {
        const label = field.closest('.mb-3, .col-md-3, .col-md-4, .col-md-6, .col-md-12')?.querySelector('label');
        if (label && !label.querySelector('.field-required-mark')) {
            const mark = document.createElement('span');
            mark.className = 'field-required-mark';
            mark.textContent = '*';
            label.appendChild(mark);
        }

        const col = field.parentElement;
        if (col) col.classList.add('form-field-wrap');
        const icon = document.createElement('i');
        icon.className = 'ti field-status-icon';
        if (col) col.appendChild(icon);

        function refresh() {
            const filled = isFieldFilled(field);
            icon.classList.toggle('show', filled || field.dataset.touched === '1');
            icon.classList.toggle('ti-check', filled);
            icon.classList.toggle('valid', filled);
            icon.classList.toggle('ti-alert-triangle', !filled);
            icon.classList.toggle('invalid', !filled);
        }
        field.addEventListener('input', function () { refresh(); updateProgress(); });
        field.addEventListener('blur', function () { field.dataset.touched = '1'; refresh(); updateProgress(); });
        if (field.tagName === 'SELECT') {
            field.addEventListener('change', function () { field.dataset.touched = '1'; refresh(); updateProgress(); });
        }
    });

    // Tous les autres champs (non required) déclenchent aussi une mise à jour de la barre
    allFields.filter(function (f) { return !f.hasAttribute('required'); }).forEach(function (f) {
        if (f.tagName === 'SELECT') {
            f.addEventListener('change', function () { f.dataset.touched = '1'; updateProgress(); });
        } else {
            f.addEventListener('input', updateProgress);
        }
    });

    updateProgress();

    /* ===== 5. Brouillon (localStorage) ===== */
    const submitBtn = form.querySelector('button[type="submit"], button[name="action"][value="valider"]') || form.querySelector('button.btn-primary');

    function collectFormData() {
        const data = {};
        Array.from(form.elements).forEach(function (el) {
            if (!el.name) return;
            data[el.name] = el.value;
        });
        return data;
    }

    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'alert alert-success';
        toast.style.cssText = 'position:fixed; bottom:24px; right:24px; z-index:200; box-shadow:0 10px 26px rgba(15,23,42,0.12);';
        toast.innerHTML = '<i class="ti ti-circle-check me-1"></i> ' + message;
        document.body.appendChild(toast);
        setTimeout(function () { toast.remove(); }, 2800);
    }

    const draftBtn = document.createElement('button');
    draftBtn.type = 'button';
    draftBtn.className = 'btn btn-outline-light';
    draftBtn.innerHTML = '<i class="ti ti-device-floppy me-1"></i> Enregistrer comme brouillon';
    draftBtn.addEventListener('click', function () {
        localStorage.setItem(draftKey, JSON.stringify(collectFormData()));
        showToast('Brouillon enregistré sur cet appareil.');
    });

    if (submitBtn && submitBtn.parentElement) {
        submitBtn.parentElement.insertBefore(draftBtn, submitBtn);
    }

    const existingDraft = localStorage.getItem(draftKey);
    if (existingDraft) {
        const banner = document.createElement('div');
        banner.className = 'draft-banner';
        banner.innerHTML =
            '<span class="msg"><i class="ti ti-history"></i> Un brouillon enregistré a été trouvé pour cette demande.</span>' +
            '<span><button type="button" class="btn btn-sm btn-primary" id="restore-draft">Restaurer</button> ' +
            '<button type="button" class="btn btn-sm btn-outline-light" id="discard-draft">Ignorer</button></span>';
        form.parentNode.insertBefore(banner, form);

        document.getElementById('restore-draft').addEventListener('click', function () {
            const data = JSON.parse(existingDraft);
            Object.keys(data).forEach(function (name) {
                const el = form.elements[name];
                if (el) { el.value = data[name]; el.dataset.touched = '1'; }
            });
            updateProgress();
            banner.remove();
            showToast('Brouillon restauré.');
        });
        document.getElementById('discard-draft').addEventListener('click', function () {
            localStorage.removeItem(draftKey);
            banner.remove();
        });
    }

    /* ===== 6. Résumé avant soumission ===== */
    let confirmed = false;
    form.addEventListener('submit', function (e) {
        if (confirmed) {
            localStorage.removeItem(draftKey);
            return;
        }
        const action = e.submitter ? e.submitter.value : null;
        if (action === 'rejeter') return;

        e.preventDefault();
        const stats = updateProgress();
        const missing = stats.requiredTotal - stats.requiredFilled;

        let existing = document.getElementById('pre-submit-summary');
        if (existing) existing.remove();

        const card = document.createElement('div');
        card.id = 'pre-submit-summary';
        card.className = 'summary-card';
        card.innerHTML =
            '<h6><i class="ti ti-clipboard-check"></i> Résumé avant soumission</h6>' +
            '<div class="summary-row"><span>Sections</span><span>' + sections.length + '</span></div>' +
            '<div class="summary-row"><span>Champs complétés</span><span>' + stats.filled + ' / ' + stats.total + '</span></div>' +
            '<div class="summary-row"><span>Champs obligatoires</span><span class="' + (missing === 0 ? 'ok' : 'warn') + '">' + stats.requiredFilled + ' / ' + stats.requiredTotal + '</span></div>' +
            '<div class="summary-row"><span>Statut</span><span class="' + (missing === 0 ? 'ok' : 'warn') + '">' + (missing === 0 ? 'Prêt à être soumis' : missing + ' champ(s) obligatoire(s) restant(s)') + '</span></div>' +
            '<div class="mt-3 d-flex gap-2"><button type="button" class="btn btn-primary btn-sm" id="confirm-submit"><i class="ti ti-send me-1"></i> Confirmer et soumettre</button>' +
            '<button type="button" class="btn btn-outline-light btn-sm" id="cancel-submit">Revenir au formulaire</button></div>';

        form.insertBefore(card, form.firstChild);
        card.scrollIntoView({ behavior: 'smooth', block: 'center' });

        document.getElementById('confirm-submit').addEventListener('click', function () {
            confirmed = true;
            form.requestSubmit ? form.requestSubmit(submitBtn) : form.submit();
        });
        document.getElementById('cancel-submit').addEventListener('click', function () {
            card.remove();
        });
    });

    /* ===== 7. Barre d'actions persistante ===== */
    if (submitBtn) {
        const stickyBar = document.createElement('div');
        stickyBar.className = 'sticky-action-bar';
        stickyBar.innerHTML =
            '<div class="container">' +
            '<button type="button" class="btn btn-outline-light btn-sm" id="sticky-draft"><i class="ti ti-device-floppy me-1"></i> Brouillon</button>' +
            '<a href="javascript:history.back()" class="btn btn-outline-light btn-sm">Annuler</a>' +
            '<button type="button" class="btn btn-primary btn-sm" id="sticky-submit"><i class="ti ti-send me-1"></i> Soumettre la demande</button>' +
            '</div>';
        document.body.appendChild(stickyBar);

        document.getElementById('sticky-draft').addEventListener('click', function () { draftBtn.click(); });
        document.getElementById('sticky-submit').addEventListener('click', function () {
            submitBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(function () { submitBtn.click(); }, 350);
        });

        const sentinel = document.createElement('div');
        submitBtn.parentElement.parentElement.appendChild(sentinel);
        const barObserver = new IntersectionObserver(function (entries) {
            stickyBar.classList.toggle('visible', !entries[0].isIntersecting);
        });
        barObserver.observe(submitBtn);
    }
});