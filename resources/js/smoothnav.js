document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();

        const targetId = this.getAttribute('href');
        const targetElement = document.querySelector(targetId);

        if (targetElement) {
            const offset = 80;
            const targetPosition = targetElement.getBoundingClientRect().top + window.pageYOffset - offset;
            const startPosition = window.pageYOffset;
            const distance = targetPosition - startPosition;
            
            // --- HIZ AYARI BURASI ---
            const duration = 1000; // Milisaniye cinsinden süre (1000ms = 1 saniye)
            // ------------------------

            let start = null;

            function step(timestamp) {
                if (!start) start = timestamp;
                const progress = timestamp - start;
                
                // İlerleme yüzdesini hesapla ve "ease-in-out" (ivme) ekle
                const run = easeInOutQuad(progress, startPosition, distance, duration);
                
                window.scrollTo(0, run);
                
                if (progress < duration) {
                    window.requestAnimationFrame(step);
                }
            }

            // Yumuşak geçiş için ivme fonksiyonu (Matematiksel formül)
            function easeInOutQuad(t, b, c, d) {
                t /= d / 2;
                if (t < 1) return c / 2 * t * t + b;
                t--;
                return -c / 2 * (t * (t - 2) - 1) + b;
            }

            window.requestAnimationFrame(step);

            // Mobil menü açıksa kapat
            if (typeof menu !== 'undefined') {
                menu.classList.remove('open');
            }
        }
    });
});