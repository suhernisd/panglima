
document.addEventListener('DOMContentLoaded', function () {
    // SIDEBAR
    const sidebar = document.getElementById('leftSidebar');
    const toggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebar && toggle && overlay) {
        function openSidebar() {
            sidebar.classList.add('active');
            overlay.classList.add('active');

            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup menu');

            document.body.classList.add('sidebar-open');
        }

        function closeSidebar() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');

            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka menu');

            document.body.classList.remove('sidebar-open');
        }

        toggle.addEventListener('click', function () {
            if (sidebar.classList.contains('active')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        });

        overlay.addEventListener('click', closeSidebar);

        sidebar.querySelectorAll('.main-nav a').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 700) {
                closeSidebar();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSidebar();
                closeAccountDropdown();
            }
        });
    }

    // DROPDOWN AKUN
    const accountToggle = document.getElementById('accountMenuToggle');
    const accountDropdown = document.getElementById('accountDropdown');

    function closeAccountDropdown() {
        if (!accountToggle || !accountDropdown) return;

        accountDropdown.classList.remove('show');
        accountToggle.setAttribute('aria-expanded', 'false');
    }

    if (accountToggle && accountDropdown) {
        accountToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = accountDropdown.classList.toggle('show');

            accountToggle.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );
        });

        document.addEventListener('click', function (event) {
            if (
                !accountDropdown.contains(event.target) &&
                !accountToggle.contains(event.target)
            ) {
                closeAccountDropdown();
            }
        });

        accountDropdown.querySelectorAll('a, button').forEach(function (item) {
            item.addEventListener('click', closeAccountDropdown);
        });
    }
});
