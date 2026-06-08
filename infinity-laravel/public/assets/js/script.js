// Validare client-side simplă pentru formulare cu clasa .needs-validation
(function () {
    'use strict';
    document.querySelectorAll('.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();

// Confirmare ștergere
document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
        if (!confirm(el.dataset.confirm)) {
            e.preventDefault();
        }
    });
});

// Auto-update cantitate coș
document.querySelectorAll('.cart-qty-input').forEach(function (input) {
    let timer;
    input.addEventListener('change', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            input.closest('form').submit();
        }, 300);
    });
});
