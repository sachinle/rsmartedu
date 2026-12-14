/* Opens and closes the "Enquire Now!" pop-up (partials/enquiry-widget). */
(function () {
    var dialog = document.getElementById('rs-enquiry');
    if (!dialog) {
        return;
    }

    var lastFocus = null;

    function open() {
        lastFocus = document.activeElement;
        dialog.hidden = false;
        var first = dialog.querySelector('input:not([type=hidden]), select, button');
        if (first) {
            first.focus();
        }
    }

    function close() {
        dialog.hidden = true;
        if (lastFocus) {
            lastFocus.focus();
        }
    }

    document.querySelectorAll('[data-enquiry-open]').forEach(function (button) {
        button.addEventListener('click', open);
    });

    dialog.querySelectorAll('[data-enquiry-close]').forEach(function (button) {
        button.addEventListener('click', close);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !dialog.hidden) {
            close();
        }
    });
})();
