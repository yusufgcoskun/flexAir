import AOS from 'aos';

document.addEventListener("DOMContentLoaded", function () {

    // ── AOS ──────────────────────────────────────────────
    AOS.init({ duration: 1000, once: false, offset: 100 });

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

    // ── Mobile Menu Toggle ───────────────────────────────
    const btn  = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    if (btn && menu) {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            menu.classList.toggle('open');
        });
        // Dışarı tıklayınca kapat
        document.addEventListener('click', (e) => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove('open');
            }
        });
    }

    // ── Active Link Highlighting ─────────────────────────
    const currentPath = window.location.pathname.replace(/\/$/, '') || '/';

    document.querySelectorAll('.nav-link').forEach(link => {
        const href = link.getAttribute('href')?.replace(/\/$/, '') || '';
        if (href && href !== '#' && currentPath === href) link.classList.add('active');
    });

    document.querySelectorAll('.mobile-nav-link').forEach(link => {
        const href = link.getAttribute('href')?.replace(/\/$/, '') || '';
        if (href && href !== '#' && currentPath === href) link.classList.add('mobile-active');
    });

    // Aktif sayfanın parent sub menüsünü otomatik aç
    document.querySelectorAll('.mobile-active').forEach(activeLink => {
        let parent = activeLink.closest('.mobile-sub');
        while (parent) {
            parent.style.maxHeight = parent.scrollHeight + 'px';
            parent.style.opacity = '1';
            // Chevron'u döndür
            const btn = document.getElementById('btn_' + parent.id);
            if (btn) {
                const chev = document.getElementById('chev_' + parent.id);
                if (chev) chev.style.transform = 'rotate(180deg)';
            }
            parent = parent.parentElement?.closest('.mobile-sub');
        }
    });
});

// ── Mobile Sub Menu Toggle ───────────────────────────
window.toggleMobileSubmenu = function (uid) {
    const sub  = document.getElementById(uid);
    const chev = document.getElementById('chev_' + uid);
    if (!sub) return;

    const isOpen = sub.style.maxHeight && sub.style.maxHeight !== '0px';

    if (isOpen) {
        sub.style.maxHeight = '0';
        sub.style.opacity   = '0';
        if (chev) chev.style.transform = '';
    } else {
        sub.style.maxHeight = sub.scrollHeight + 'px';
        sub.style.opacity   = '1';
        if (chev) chev.style.transform = 'rotate(180deg)';
    }
};