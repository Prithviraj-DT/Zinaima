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


