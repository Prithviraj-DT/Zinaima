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

    // Sliding Hover Effect for Why Cards
    const whyGrid = document.getElementById('why-grid');
    const whyHover = document.getElementById('why-hover');
    const whyCards = document.querySelectorAll('.why-card');

    if (whyGrid && whyHover) {
        whyCards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                const rect = card.getBoundingClientRect();
                const gridRect = whyGrid.getBoundingClientRect();

                whyHover.style.width = `${rect.width}px`;
                whyHover.style.height = `${rect.height}px`;
                whyHover.style.left = `${rect.left - gridRect.left}px`;
                whyHover.style.top = `${rect.top - gridRect.top}px`;
                whyHover.style.opacity = '1';
            });
        });

        whyGrid.addEventListener('mouseleave', () => {
            whyHover.style.opacity = '0';
        });
    }
});

(function () {
  const stack = document.getElementById('why-stack');
  if (!stack) return;

  const cards = Array.from(stack.querySelectorAll('.why-stack-card'));
  const total = cards.length;
  const TILTS = [-6, 6, -6, 6, -6, 6];
  const DUR = 700;
  const EASE = `transform ${DUR}ms cubic-bezier(.77,0,.175,1), opacity ${DUR}ms ease`;

  let active    = 0;
  let animating = false;
  let pageLocked = false;
  let savedY    = 0;

  // ── Init ──
  function initCards() {
    cards.forEach((card, i) => {
      card.style.transition = 'none';
      card.style.zIndex     = total - i;
      if (i === 0) {
        card.style.transform = `translateY(0px) rotate(${TILTS[0]}deg) scale(1)`;
        card.style.opacity   = '1';
      } else {
        card.style.transform = `translateY(100px) rotate(${TILTS[i] * 0.4}deg) scale(${1 - i * 0.04})`;
        card.style.opacity   = '0';
      }
    });
  }

  function refreshWaiting() {
    cards.forEach((card, i) => {
      if (i <= active) return;
      const behind = i - active;
      card.style.transition = EASE;
      card.style.zIndex     = total - behind;
      card.style.transform  = `translateY(${80 + (behind - 1) * 18}px) rotate(${TILTS[i] * 0.4}deg) scale(${1 - behind * 0.04})`;
      card.style.opacity    = behind <= 2 ? (0.5 - (behind - 1) * 0.15) : 0;
    });
  }

  initCards();
  refreshWaiting();

  // ── Page lock — keeps window.scrollY frozen ──
  function lockPage() {
    if (pageLocked) return;
    pageLocked = true;
    if (window.lenis) window.lenis.stop();
  }

  function unlockPage() {
    if (!pageLocked) return;
    pageLocked = false;
    if (window.lenis) window.lenis.start();
  }

  // Prevent native touchmove when locked, but allow exit at bounds
  let touchY = 0;
  window.addEventListener('touchstart', e => { 
      touchY = e.touches[0].clientY; 
  }, { passive: true });

  window.addEventListener('touchmove', (e) => {
    if (pageLocked) {
      const dy = touchY - e.touches[0].clientY;
      // If swiping down (scroll up) at first card, unlock and let it scroll
      if (dy < -10 && active === 0 && !animating) {
         unlockPage();
         return;
      }
      // If swiping up (scroll down) at last card, unlock and let it scroll
      if (dy > 10 && active === total - 1 && !animating) {
         unlockPage();
         return;
      }
      e.preventDefault();
    }
  }, { passive: false });

  // ── Scroll Intersection Logic ──
  let lastTop = null;
  let exitDir = null;     // 'up' | 'down' | null

  function checkScroll() {
      if (pageLocked) return;
      const rect = stack.getBoundingClientRect();
      
      if (lastTop !== null) {
          const crossedDown = lastTop >= 0 && rect.top < 0;   // stack scrolled past top going down
          const crossedUp   = lastTop <= 0 && rect.top > 0;   // stack scrolled past top going up

          // Scrolling DOWN into the stack
          if (crossedDown && (active < total - 1 || exitDir === 'up')) {
              exitDir = null;
              if (window.lenis) {
                  window.lenis.scrollTo(stack, { immediate: true });
                  requestAnimationFrame(() => lockPage());
              } else {
                  window.scrollTo({ top: window.scrollY + rect.top });
                  lockPage();
              }
          }
          // Scrolling UP into the stack (only if we exited downward before)
          else if (crossedUp && exitDir === 'down') {
              exitDir = null;
              if (window.lenis) {
                  window.lenis.scrollTo(stack, { immediate: true });
                  requestAnimationFrame(() => lockPage());
              } else {
                  window.scrollTo({ top: window.scrollY + rect.top });
                  lockPage();
              }
          }
      }
      lastTop = rect.top;
  }
  
  if (window.lenis) {
      window.lenis.on('scroll', checkScroll);
  } else {
      window.addEventListener('scroll', checkScroll, { passive: true });
  }

  // ── Card actions ──
  function nextCard() {
    const out = cards[active];
    out.style.zIndex      = total + 2;
    out.style.transition  = EASE;
    out.style.transform   = `translateY(-110%) rotate(${TILTS[active]}deg) scale(1)`;
    out.style.opacity     = '0';

    active++;
    const inn = cards[active];
    inn.style.zIndex      = total + 1;
    inn.style.transition  = EASE;
    inn.style.transform   = `translateY(0px) rotate(${TILTS[active]}deg) scale(1)`;
    inn.style.opacity     = '1';
    refreshWaiting();
  }

  function prevCard() {
    const cur = cards[active];
    cur.style.transition  = EASE;
    cur.style.transform   = `translateY(100px) rotate(${TILTS[active] * 0.4}deg) scale(0.96)`;
    cur.style.opacity     = '0';

    active--;
    const prev = cards[active];
    prev.style.zIndex     = total + 1;
    prev.style.transition = EASE;
    prev.style.transform  = `translateY(0px) rotate(${TILTS[active]}deg) scale(1)`;
    prev.style.opacity    = '1';
    refreshWaiting();
  }

  // ── Wheel ──
  window.addEventListener('wheel', (e) => {
    if (!pageLocked) return;
    
    const goingDown = e.deltaY > 0;

    if (goingDown) {
      if (active < total - 1) {
        e.preventDefault();
        if (animating) return;
        animating = true;
        setTimeout(() => animating = false, DUR + 60);
        nextCard();
      } else {
        // At last card, going down
        if (animating) {
           e.preventDefault();
           return;
        }
        exitDir = 'down';
        unlockPage();
      }
    } else {
      if (active > 0) {
        e.preventDefault();
        if (animating) return;
        animating = true;
        setTimeout(() => animating = false, DUR + 60);
        prevCard();
      } else {
        // At first card, going up
        if (animating) {
           e.preventDefault();
           return;
        }
        exitDir = 'up';
        unlockPage();
      }
    }
  }, { passive: false });

  // ── Touch ──
  window.addEventListener('touchend', e => {
    if (!pageLocked) return;
    const dy = touchY - e.changedTouches[0].clientY;
    if (Math.abs(dy) < 30) return;

    if (dy > 0 && active < total - 1) {
      if (animating) return;
      animating = true;
      setTimeout(() => animating = false, DUR + 60);
      nextCard();
    } else if (dy < 0 && active > 0) {
      if (animating) return;
      animating = true;
      setTimeout(() => animating = false, DUR + 60);
      prevCard();
    }
  }, { passive: false });

})();
