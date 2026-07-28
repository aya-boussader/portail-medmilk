document.addEventListener('DOMContentLoaded', function () {
    if (typeof TomSelect === 'undefined') return;

    document.querySelectorAll('select.form-select, select.form-control').forEach(function (el) {
        if (el.tomselect) return;
        if (el.dataset.noTs === '1') return; // échappatoire si jamais besoin d'exclure un select précis

        new TomSelect(el, {
            controlInput: null,
            dropdownParent: 'body',
            allowEmptyOption: true,
        });
    });
});