import "./bootstrap";
import Lenis from "lenis";

// Initialize Lenis for buttery smooth scrolling across the entire site
window.lenis = new Lenis({
    autoRaf: true,
});

// If the page is in a loading state, stop Lenis immediately
if (document.documentElement.classList.contains("no-scroll")) {
    window.lenis.stop();
}

// Global Mouse Cursor Trail Logic
document.addEventListener("DOMContentLoaded", () => {
    if (window.innerWidth > 640) {
        const trailContainer = document.createElement("div");
        trailContainer.className =
            "pointer-events-none fixed inset-0 z-[10000] transition-opacity duration-300";
        document.body.appendChild(trailContainer);

        const dots = [];
        const coords = { x: -100, y: -100 };
        let lastMoveTime = Date.now();

        for (let i = 0; i < 20; i++) {
            const dot = document.createElement("div");

            // Calculate gradient from blue (#068FFF) to pink (#FF00CD)
            const ratio = Math.pow(i / 19, 0.4);
            const r = Math.round(6 + (255 - 6) * ratio);
            const g = Math.round(143 + (0 - 143) * ratio);
            const b = Math.round(255 + (205 - 255) * ratio);

            dot.className = `absolute rounded-full blur-[1px]`;
            dot.style.backgroundColor = `rgb(${r}, ${g}, ${b})`;
            const size = Math.max(2, 5); // smooth scaling
            dot.style.width = `${size}px`;
            dot.style.height = `${size}px`;
            dot.style.opacity = Math.max(0, 1 - i / 15);
            dot.style.left = "0px";
            dot.style.top = "0px";

            dot.x = coords.x;
            dot.y = coords.y;

            trailContainer.appendChild(dot);
            dots.push(dot);
        }

        window.addEventListener("mousemove", (e) => {
            coords.x = e.clientX;
            coords.y = e.clientY;
            lastMoveTime = Date.now();
            trailContainer.style.opacity = "1";
        });

        function animateTrail() {
            if (Date.now() - lastMoveTime > 150) {
                trailContainer.style.opacity = "0";
            }

            let x = coords.x;
            let y = coords.y;

            dots.forEach((dot, index) => {
                dot.x += (x - dot.x) * 0.45;
                dot.y += (y - dot.y) * 0.45;
                dot.style.transform = `translate(calc(${dot.x}px - 50%), calc(${dot.y}px - 50%))`;
                x = dot.x;
                y = dot.y;
            });

            requestAnimationFrame(animateTrail);
        }

        animateTrail();
    }
});

// Global Image Follower Logic (used on about & services pages)
(function () {
    const follower = document.getElementById('img-follower');
    const followerImg = document.getElementById('img-follower-src');
    const followerService = document.getElementById('img-follower-service');
    const followerServiceImg = document.getElementById('img-follower-service-src');

    if (!follower || !followerImg) return;

    let targetX = 0, targetY = 0;
    let currentX = 0, currentY = 0;
    let isLerping = false;
    let prevMouseX = 0;
    let targetTilt = 0;
    let currentTilt = 0;

    function lerp(start, end, amt) {
        return (1 - amt) * start + amt * end;
    }

    function updateFollower() {
        currentX = lerp(currentX, targetX, 0.1);
        currentY = lerp(currentY, targetY, 0.1);

        follower.style.transform = `translate3d(${currentX}px, ${currentY}px, 0)`;

        if (isLerping) {
            requestAnimationFrame(updateFollower);
        }
    }

    document.querySelectorAll('.hover-img-card').forEach(card => {
        const imgSrc = card.dataset.image;

        card.addEventListener('mouseenter', (e) => {
            followerImg.src = imgSrc;
            follower.style.opacity = '1';

            targetX = e.clientX + 20;
            targetY = e.clientY - 60;
            currentX = targetX;
            currentY = targetY;

            if (!isLerping) {
                isLerping = true;
                updateFollower();
            }
        });

        card.addEventListener('mousemove', (e) => {
            let x = e.clientX + 20;
            let y = e.clientY - 60;
            if (x + 192 > window.innerWidth) x = e.clientX - 192 - 20;
            if (y + 128 > window.innerHeight) y = e.clientY - 128 + 60;

            targetX = x;
            targetY = y;
        });

        card.addEventListener('mouseleave', () => {
            follower.style.opacity = '0';
            isLerping = false;
        });
    });

    if (!followerService || !followerServiceImg) return;

    let vx = 0;
    let vy = 0;
    let tiltV = 0;

    const stiffness = 0.01;
    const damping = 0.68;

    const tiltStiffness = 0.01;
    const tiltDamping = 0.82;

    function updateServiceFollower() {
        if (!isLerping) return;

        const dx = targetX - currentX;
        const dy = targetY - currentY;

        vx += dx * stiffness;
        vy += dy * stiffness;

        vx *= damping;
        vy *= damping;

        currentX += vx;
        currentY += vy;

        const dt = targetTilt - currentTilt;

        tiltV += dt * tiltStiffness;
        tiltV *= tiltDamping;

        currentTilt += tiltV;

        followerService.style.left = currentX + 'px';
        followerService.style.top = currentY + 'px';
        followerService.style.transform = `rotate(${currentTilt}deg)`;

        requestAnimationFrame(updateServiceFollower);
    }

    document.querySelectorAll('.hover-service-img').forEach(card => {
        const imgSrc = card.dataset.image;

        card.addEventListener('mouseenter', (e) => {
            followerServiceImg.src = imgSrc;
            followerService.style.opacity = '1';

            targetX = e.clientX + 20;
            targetY = e.clientY - 60;
            currentX = targetX;
            currentY = targetY;

            if (!isLerping) {
                isLerping = true;
                updateServiceFollower();
            }
        });

        card.addEventListener('mousemove', (e) => {
            let x = e.clientX + 20;
            let y = e.clientY - 60;
            if (x + 288 > window.innerWidth) x = e.clientX - 288 - 20;
            if (y + 192 > window.innerHeight) y = e.clientY - 192 + 60;

            const deltaX = e.clientX - (prevMouseX || e.clientX);
            prevMouseX = e.clientX;

            const tilt = Math.max(-12, Math.min(12, deltaX * 0.8));
            targetTilt = tilt;

            targetX = x;
            targetY = y;
        });

        card.addEventListener('mouseleave', () => {
            followerService.style.opacity = '0';
            isLerping = false;
        });
    });
})();
