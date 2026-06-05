/**
 * FlexAir Hero Slider
 * resources/js/slider.js
 */

export function initSlider(containerSelector = '#hero-slider') {
    const container = document.querySelector(containerSelector);
    if (!container) return;

    const slides      = Array.from(container.querySelectorAll('.slide'));
    const dotsWrap    = container.querySelector('.slider-dots');
    const prevBtn     = container.querySelector('.slider-prev');
    const nextBtn     = container.querySelector('.slider-next');
    const totalSlides = slides.length;

    if (totalSlides === 0) return;
    if (totalSlides === 1) {
        // Tek slide — kontrolleri gizle
        container.querySelector('.slider-controls')?.classList.add('hidden');
        dotsWrap?.classList.add('hidden');
        slides[0].classList.add('active');
        return;
    }

    let current    = 0;
    let timer      = null;
    let isAnimating = false;
    const AUTO_DELAY = 5000;
    const ANIM_DUR   = 600;

    // Dot'ları oluştur
    if (dotsWrap) {
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = 'slider-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/80 transition-all duration-300';
            dot.setAttribute('aria-label', `Slide ${i + 1}`);
            dot.addEventListener('click', () => goTo(i));
            dotsWrap.appendChild(dot);
        });
    }

    function updateDots() {
        if (!dotsWrap) return;
        dotsWrap.querySelectorAll('.slider-dot').forEach((d, i) => {
            d.classList.toggle('bg-white', i === current);
            d.classList.toggle('w-6',      i === current);
            d.classList.toggle('bg-white/40', i !== current);
            d.classList.toggle('w-2.5',    i !== current);
        });
    }

    function goTo(index, dir = null) {
        if (isAnimating || index === current) return;
        isAnimating = true;

        const prev    = current;
        const next    = (index + totalSlides) % totalSlides;
        const forward = dir !== null ? dir > 0 : (next > prev || (prev === totalSlides - 1 && next === 0));

        const outClass = forward  ? 'slide-out-left'  : 'slide-out-right';
        const inClass  = forward  ? 'slide-in-right'  : 'slide-in-left';

        slides[prev].classList.add(outClass);
        slides[next].classList.add(inClass, 'active');

        // Bir tick sonra "entering" class ekle (CSS transition başlasın)
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                slides[next].classList.add('entering');
            });
        });

        setTimeout(() => {
            slides[prev].classList.remove('active', outClass);
            slides[next].classList.remove(inClass, 'entering');
            current     = next;
            isAnimating = false;
            updateDots();
        }, ANIM_DUR);
    }

    function next() { goTo((current + 1) % totalSlides, 1); }
    function prev() { goTo((current - 1 + totalSlides) % totalSlides, -1); }

    function startAuto() {
        stopAuto();
        timer = setInterval(next, AUTO_DELAY);
    }
    function stopAuto() {
        if (timer) { clearInterval(timer); timer = null; }
    }

    prevBtn?.addEventListener('click', () => { stopAuto(); prev(); startAuto(); });
    nextBtn?.addEventListener('click', () => { stopAuto(); next(); startAuto(); });

    // Swipe (dokunmatik)
    let touchStartX = 0;
    container.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    container.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) { stopAuto(); diff > 0 ? next() : prev(); startAuto(); }
    });

    // Klavye
    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft')  { stopAuto(); prev(); startAuto(); }
        if (e.key === 'ArrowRight') { stopAuto(); next(); startAuto(); }
    });

    // Hover'da durdur
    container.addEventListener('mouseenter', stopAuto);
    container.addEventListener('mouseleave', startAuto);

    // Başlat
    slides[0].classList.add('active');
    updateDots();
    startAuto();
}