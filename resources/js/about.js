document.addEventListener('DOMContentLoaded', () => {
    const statEls = document.querySelectorAll('.stat-num[data-target]');

    const animateCounter = (el) => {
        const target = +el.dataset.target;
        const suffix = el.dataset.suffix ?? '';
        const duration = 2000;
        const frameRate = 60;
        const totalFrames = Math.round((duration / 1000) * frameRate);
        let frame = 0;

        const counter = setInterval(() => {
            frame++;
            // Ease-out curve
            const progress = 1 - Math.pow(1 - frame / totalFrames, 3);
            const current = Math.round(target * progress);

            // Format thousands as K
            el.textContent = suffix === 'K+'
                ? (current >= 1000 ? (current / 1000).toFixed(0) + 'K+' : current)
                : current + suffix;

            if (frame === totalFrames) clearInterval(counter);
        }, 1000 / frameRate);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target); // Only animate once
            }
        });
    }, { threshold: 0.3 });

    statEls.forEach(el => observer.observe(el));
});

(function () {
    const hero    = document.getElementById('hero');
    const bg      = document.getElementById('hero-bg');
    const content = document.getElementById('hero-content');
    const orb1    = document.getElementById('orb-1-wrap');
    const orb2    = document.getElementById('orb-2-wrap');

    const SPEED_BG      =  0.40;
    const SPEED_CONTENT = -0.08;
    const SPEED_ORB1    =  0.20;
    const SPEED_ORB2    =  0.28;

    let ticking = false;

    function applyParallax() {
        const heroTop = hero.getBoundingClientRect().top;
        const heroH   = hero.offsetHeight;

        // Fully below viewport — skip (section not reached yet)
        if (heroTop > window.innerHeight) {
            ticking = false;
            return;
        }

        // Fully above viewport — hard reset everything and bail
        if (heroTop + heroH < 0) {
            bg.style.transform      = `translateY(0px) scale(1.1)`;
            content.style.transform = `translateY(0px)`;
            orb1.style.transform    = `translateY(0px)`;
            orb2.style.transform    = `translateY(0px)`;
            ticking = false;
            return;
        }

        // In view — apply parallax
        const scrolled = Math.max(0, -heroTop);

        bg.style.transform      = `translateY(${scrolled * SPEED_BG}px) scale(1.1)`;
        content.style.transform = `translateY(${scrolled * SPEED_CONTENT}px)`;
        orb1.style.transform    = `translateY(${scrolled * SPEED_ORB1}px)`;
        orb2.style.transform    = `translateY(${scrolled * SPEED_ORB2}px)`;

        ticking = false;
    }

    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(applyParallax);
            ticking = true;
        }
    }, { passive: true });

    applyParallax();
})();

const imgs = document.querySelectorAll('.parallax-img');

window.addEventListener('scroll', () => {
    imgs.forEach(img => {
        const rect = img.closest('div').getBoundingClientRect();
        const windowH = window.innerHeight;

        // How far the element is through the viewport (0 = just entered, 1 = just left)
        const progress = 1 - (rect.top + rect.height) / (windowH + rect.height);
        const clampedProgress = Math.min(Math.max(progress, 0), 1);

        // Scale from 1.1 (far) down to 1.0 (fully scrolled past)
        const scale = 1.1 - clampedProgress * 0.2;

        img.style.transform = `scale(${scale})`;
    });
});
