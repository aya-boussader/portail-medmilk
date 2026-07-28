function showConfirmModal(message, onConfirm) {
    const overlay = document.createElement('div');
    overlay.className = 'confirm-overlay';
    overlay.innerHTML =
        '<div class="confirm-box">' +
        '<div class="confirm-icon"><i class="ti ti-alert-triangle"></i></div>' +
        '<h6>Confirmation requise</h6>' +
        '<p>' + message + '</p>' +
        '<div class="confirm-actions">' +
        '<button type="button" class="btn btn-outline-light" id="confirm-cancel">Annuler</button>' +
        '<button type="button" class="btn btn-primary" id="confirm-ok">Confirmer</button>' +
        '</div></div>';
    document.body.appendChild(overlay);
    requestAnimationFrame(function () { overlay.classList.add('visible'); });

    function close() {
        overlay.classList.remove('visible');
        setTimeout(function () { overlay.remove(); }, 250);
    }
    overlay.querySelector('#confirm-cancel').addEventListener('click', close);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    overlay.querySelector('#confirm-ok').addEventListener('click', function () {
        close();
        onConfirm();
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (form.dataset.confirmed === '1') return;
            e.preventDefault();
            showConfirmModal(form.dataset.confirm, function () {
                form.dataset.confirmed = '1';
                form.requestSubmit ? form.requestSubmit() : form.submit();
            });
        });
    });
});