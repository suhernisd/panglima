
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('profileAvatarToggle');
    const menu = document.getElementById('profileAvatarMenu');

    if (!toggle || !menu) return;

    toggle.addEventListener('click', function (event) {
        event.stopPropagation();

        const isOpen = menu.classList.toggle('show');
        toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    document.addEventListener('click', function (event) {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        }
    });
});
