import AOS from 'aos';
import { initSlider } from './slider.js';

document.addEventListener("DOMContentLoaded", function () {

    AOS.init({ duration: 1000, once: false, offset: 100 });

    // Slider
    initSlider('#hero-slider');

    // ── Navbar Scroll ─────────────────────────────────────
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

    // ── Desktop Sub Menu ──────────────────────────────────
    // Her .desktop-sub-wrap için bağımsız timer — nested'da parent timer iptal edilir
    document.querySelectorAll('.desktop-sub-wrap').forEach(wrap => {
        const panel   = wrap.querySelector(':scope > .desktop-sub-panel');
        const trigger = wrap.querySelector(':scope > .desktop-sub-trigger');
        if (!panel) return;

        let timer;

        const open = () => {
            clearTimeout(timer);
            // Sadece aynı seviyedeki kardeş panelleri kapat
            const siblings = wrap.parentElement.querySelectorAll(':scope > .desktop-sub-wrap > .desktop-sub-panel');
            siblings.forEach(p => { if (p !== panel) p.classList.add('hidden'); });
            panel.classList.remove('hidden');
        };

        const close = () => {
            timer = setTimeout(() => panel.classList.add('hidden'), 150);
        };

        trigger.addEventListener('mouseenter', open);
        trigger.addEventListener('mouseleave', close);
        panel.addEventListener('mouseenter', () => clearTimeout(timer)); // panel içine girilince iptal et
        panel.addEventListener('mouseleave', close);
    });

    // ── Mobile Menu ───────────────────────────────────────
    const btn  = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    if (btn && menu) {
        btn.addEventListener('click', e => {
            e.stopPropagation();
            menu.classList.toggle('open');
        });
        document.addEventListener('click', e => {
            if (!menu.contains(e.target) && !btn.contains(e.target)) {
                menu.classList.remove('open');
            }
        });
    }

    // ── Active links ──────────────────────────────────────
    const currentPath = window.location.pathname.replace(/\/$/, '') || '/';

    document.querySelectorAll('.nav-link[href]').forEach(link => {
        const href = (link.getAttribute('href') || '').replace(/\/$/, '');
        if (href && href !== '#' && currentPath === href) link.classList.add('active');
    });

    document.querySelectorAll('.mobile-nav-link').forEach(link => {
        const href = (link.getAttribute('href') || '').replace(/\/$/, '');
        if (href && href !== '#' && currentPath === href) link.classList.add('mobile-active');
    });
});

window.toggleMobileSubmenu = function (uid) {
    const sub  = document.getElementById(uid);
    const chev = document.getElementById('chev_' + uid);
    if (!sub) return;

    // Menü şu an açık mı kapalı mı kontrol et
    const isOpen = sub.style.maxHeight && sub.style.maxHeight !== '0px';
    
    // Açılacak olan alt menünün içerik yüksekliğini al
    const currentHeight = sub.scrollHeight;

    if (isOpen) {
        // Tıklanan menüyü kapat
        sub.style.maxHeight = '0';
        sub.style.opacity   = '0';
        if (chev) chev.style.transform = '';
    } else {
        // Tıklanan menüyü aç
        sub.style.maxHeight = currentHeight + 'px';
        sub.style.opacity   = '1';
        if (chev) chev.style.transform = 'rotate(180deg)';
    }

    // ── 🔄 İÇ İÇE (NESTED) MENÜ YÜKSEKLİK BALONU ──────────────────────
    // Eğer bu menü başka bir mobil alt menünün içerisindeyse, 
    // yukarıya doğru tüm üst katmanların max-height sınırlarını dinamik olarak esnetiyoruz.
    let parent = sub.parentElement ? sub.parentElement.closest('.mobile-sub') : null;
    while (parent) {
        const parentHeight = parseInt(parent.style.maxHeight) || 0;
        
        if (!isOpen) {
            // İçteki menü açılıyorsa, üst menünün sınırını da o kadar GENİŞLET
            parent.style.maxHeight = (parentHeight + currentHeight) + 'px';
        } else {
            // İçteki menü kapanıyorsa, üst menünün sınırını o kadar DARALT
            parent.style.maxHeight = Math.max(0, parentHeight - currentHeight) + 'px';
        }
        
        // Bir üst ebeveyne geç (varsa)
        parent = parent.parentElement ? parent.parentElement.closest('.mobile-sub') : null;
    }
};

// Eski isimlendirmeyle çağıran bir yer kalmışsa kırılmasın diye koruma:
window.toggleMobileSub = window.toggleMobileSubmenu;