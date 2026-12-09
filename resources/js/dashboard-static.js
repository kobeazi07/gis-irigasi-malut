const shell = document.querySelector('.dashboard-shell');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const mobileMenu = document.getElementById('dashboard-mobile-menu');

sidebarToggle.addEventListener('click', () => {
    const collapsed = shell.toggleAttribute('data-sidebar-collapsed');
    sidebarToggle.setAttribute('aria-expanded', String(!collapsed));
    sidebarToggle.setAttribute('aria-label', collapsed ? 'Perluas sidebar' : 'Ciutkan sidebar');
});

matchMedia('(min-width: 48rem)').addEventListener('change', (event) => {
    if (event.matches && mobileMenu.open) {
        mobileMenu.close();
        sidebarToggle.focus();
    }
});
