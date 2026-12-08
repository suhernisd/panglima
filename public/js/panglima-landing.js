
document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('landingMenuToggle');
    const landingNav = document.getElementById('landingNav');

    if (!menuToggle || !landingNav) {
        return;
    }

    menuToggle.addEventListener('click', function () {
        const isOpen = landingNav.classList.toggle('is-open');

        menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        menuToggle.innerHTML = isOpen
            ? '<i class="bi bi-x-lg"></i>'
            : '<i class="bi bi-list"></i>';
    });

    // Tutup menu setelah pengunjung memilih navigasi.
    landingNav.querySelectorAll('a').forEach(function (link) {
        link.addEventListener('click', function () {
            landingNav.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.innerHTML = '<i class="bi bi-list"></i>';
        });
    });

    // Tutup menu jika layar kembali ke ukuran desktop.
    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            landingNav.classList.remove('is-open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.innerHTML = '<i class="bi bi-list"></i>';
        }
    });
});
