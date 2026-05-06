import AOS from 'aos';

document.addEventListener("DOMContentLoaded", function() {

    // ── AOS ──────────────────────────────────────────────
    AOS.init({
        duration: 1000,
        once: false,
        offset: 100,
    });

    // ── Mobile Menu Toggle ───────────────────────────────
    const btn  = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    if (btn && menu) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('open');
        });
    }

    // ── Navbar Scroll Effect ─────────────────────────────
    const nav = document.getElementById('navbar');
    if (nav) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                nav.classList.add('shadow-lg', 'bg-white');
                nav.classList.remove('bg-white/90');
            } else {
                nav.classList.remove('shadow-lg', 'bg-white');
                nav.classList.add('bg-white/90');
            }
        });
    }

    // ── Active Link Highlighting ─────────────────────────
    const currentPath = window.location.pathname.replace(/\/$/, '') || '/';

    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href')?.replace(/\/$/, '') || '';
        if (href && currentPath === href) link.classList.add('active');
    });

    document.querySelectorAll('.mobile-nav-link').forEach(link => {
        const href = link.getAttribute('href')?.replace(/\/$/, '') || '';
        if (href && currentPath === href) link.classList.add('mobile-active');
    });

});