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

/* ══════════════════════════════════════════
   THREE.JS — SCROLL-DRIVEN PARTICLE NEBULA
   Like activetheory.net: camera flies through
   a particle field as you scroll the page.
══════════════════════════════════════════ */
(function () {
    const canvas = document.getElementById("three-canvas");
    if (!canvas || typeof THREE === "undefined") return;

    const W = window.innerWidth,
        H = window.innerHeight;
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(65, W / H, 1, 4000);
    camera.position.z = 380;

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
    });
    renderer.setSize(W, H);
    renderer.setPixelRatio(Math.min(devicePixelRatio, 2));
    renderer.setClearColor(0, 0);

    /* Soft glow sprite */
    const glowTex = (() => {
        const c = document.createElement("canvas");
        c.width = c.height = 128;
        const ctx = c.getContext("2d");
        const g = ctx.createRadialGradient(64, 64, 0, 64, 64, 64);
        g.addColorStop(0, "rgba(255,255,255,1)");
        g.addColorStop(0.15, "rgba(255,255,255,.85)");
        g.addColorStop(0.4, "rgba(255,255,255,.25)");
        g.addColorStop(1, "rgba(255,255,255,0)");
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, 128, 128);
        return new THREE.CanvasTexture(c);
    })();

    /* Build a particle cloud */
    function mkPoints(count, { spread, depth, colorA, colorB, size, mode }) {
        const pos = new Float32Array(count * 3);
        const col = new Float32Array(count * 3);
        const cA = new THREE.Color(colorA);
        const cB = new THREE.Color(colorB);

        for (let i = 0; i < count; i++) {
            let x, y, z;
            if (mode === "galaxy") {
                const arm = (i % 2) * Math.PI;
                const r = Math.pow(Math.random(), 0.55) * spread;
                const theta = arm + r * 0.009 + Math.random() * 0.9;
                x = Math.cos(theta) * r + (Math.random() - 0.5) * r * 0.35;
                y = (Math.random() - 0.5) * r * 0.18;
                z = Math.sin(theta) * r * 0.55 + (Math.random() - 0.5) * depth;
            } else if (mode === "halo") {
                const r = Math.pow(Math.random(), 0.4) * spread;
                const th = Math.random() * Math.PI * 2;
                const phi = Math.acos(2 * Math.random() - 1);
                x = r * Math.sin(phi) * Math.cos(th);
                y = r * Math.sin(phi) * Math.sin(th) * 0.45;
                z = r * Math.cos(phi) * 0.55 + (Math.random() - 0.5) * depth;
            } else {
                x = (Math.random() - 0.5) * spread;
                y = (Math.random() - 0.5) * spread * 0.4;
                z = (Math.random() - 0.5) * depth;
            }
            pos[i * 3] = x;
            pos[i * 3 + 1] = y;
            pos[i * 3 + 2] = z;
            const t = Math.random();
            const c = cA.clone().lerp(cB, t);
            col[i * 3] = c.r;
            col[i * 3 + 1] = c.g;
            col[i * 3 + 2] = c.b;
        }

        const geo = new THREE.BufferGeometry();
        geo.setAttribute("position", new THREE.BufferAttribute(pos, 3));
        geo.setAttribute("color", new THREE.BufferAttribute(col, 3));
        return new THREE.Points(
            geo,
            new THREE.PointsMaterial({
                size,
                map: glowTex,
                vertexColors: true,
                transparent: true,
                opacity: 0.85,
                depthWrite: false,
                blending: THREE.AdditiveBlending,
            }),
        );
    }

    /* Layers */
    const galaxy = mkPoints(2800, {
        spread: 550,
        depth: 350,
        colorA: "#068FFF",
        colorB: "#068FFF",
        size: 2.8,
        mode: "galaxy",
    });
    const halo = mkPoints(1200, {
        spread: 900,
        depth: 600,
        colorA: "#FF00CD",
        colorB: "#068FFF",
        size: 1.6,
        mode: "halo",
    });
    const dust = mkPoints(3500, {
        spread: 1400,
        depth: 900,
        colorA: "#ffffff",
        colorB: "#068FFF",
        size: 0.9,
        mode: "scatter",
    });
    const flares = mkPoints(60, {
        spread: 700,
        depth: 450,
        colorA: "#ffffff",
        colorB: "#FF00CD",
        size: 7,
        mode: "scatter",
    });

    /* Warp streaks */
    const wN = 200;
    const wPos = new Float32Array(wN * 6);
    for (let i = 0; i < wN; i++) {
        const x = (Math.random() - 0.5) * 1400,
            y = (Math.random() - 0.5) * 900,
            z = (Math.random() - 0.5) * 1200;
        wPos[i * 6] = x;
        wPos[i * 6 + 1] = y;
        wPos[i * 6 + 2] = z;
        wPos[i * 6 + 3] = x;
        wPos[i * 6 + 4] = y;
        wPos[i * 6 + 5] = z - 0.1;
    }
    const warpGeo = new THREE.BufferGeometry();
    warpGeo.setAttribute("position", new THREE.BufferAttribute(wPos, 3));
    const warpMat = new THREE.LineBasicMaterial({
        color: 0x068fff,
        transparent: true,
        opacity: 0,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    const warpLines = new THREE.LineSegments(warpGeo, warpMat);

    const group = new THREE.Group();
    group.add(galaxy, halo, dust, flares, warpLines);
    scene.add(group);

    /* ── Logo sprite in center of nebula ── */
    const logoTexture = new THREE.TextureLoader().load(
        "https://digitrell.com/img/icon_digitrell.png",
    );
    const logoMat = new THREE.SpriteMaterial({
        map: logoTexture,
        transparent: true,
        opacity: 0.9,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });
    const logo = new THREE.Sprite(logoMat);
    logo.scale.set(80, 80, 1); // size — increase to make bigger
    logo.position.set(0, 0, 0); // center of scene
    group.add(logo);

    /* State */
    let scrollY = 0,
        lastScrollY = 0,
        velocity = 0;
    const mouse = { x: 0, y: 0, lx: 0, ly: 0 };
    let heroH = document.querySelector("section")?.offsetHeight || H;

    window.addEventListener("scroll", () => (scrollY = window.scrollY), {
        passive: true,
    });
    window.addEventListener("mousemove", (e) => {
        mouse.x = (e.clientX / window.innerWidth - 0.5) * 2;
        mouse.y = -(e.clientY / window.innerHeight - 0.5) * 2;
    });

    const clock = new THREE.Clock();

    function tick() {
        requestAnimationFrame(tick);
        const t = clock.getElapsedTime();

        /* Scroll velocity */
        const dy = scrollY - lastScrollY;
        velocity = velocity * 0.87 + dy * 0.45;
        lastScrollY = scrollY;

        /* Mouse lerp */
        mouse.lx += (mouse.x - mouse.lx) * 0.045;
        mouse.ly += (mouse.y - mouse.ly) * 0.045;

        /* Scroll progress (0 = top of hero, 1 = bottom of hero) */
        const progress = Math.min(scrollY / heroH, 1.3);

        /* Logo rotation driven by scroll + ambient spin */
        logo.material.rotation = t * 0.3 + progress * Math.PI * 4;
        logo.material.opacity = Math.max(0, (1 - progress * 1.5) * 0.9);

        /* Camera flies forward through the nebula */
        camera.position.x += (mouse.lx * 55 - camera.position.x) * 0.04;
        camera.position.y += (mouse.ly * 35 - camera.position.y) * 0.04;
        camera.position.z +=
            (380 - progress * 680 - velocity * 1.8 - camera.position.z) * 0.06;
        camera.lookAt(group.position);

        /* Ambient rotation */
        group.rotation.y = t * 0.022 + mouse.lx * 0.18;
        group.rotation.x = t * 0.008 + mouse.ly * 0.1;

        /* Warp z-stretch on fast scroll */
        const warpF = Math.min(Math.abs(velocity) * 0.055, 5);
        group.scale.set(1, 1, 1 + warpF);

        /* Warp line opacity & stretch */
        warpMat.opacity = Math.min(Math.abs(velocity) * 0.015, 0.6);
        const wAttr = warpGeo.attributes.position;
        for (let i = 0; i < wN; i++)
            wAttr.setZ(i * 2 + 1, wAttr.getZ(i * 2) - velocity * 0.8);
        wAttr.needsUpdate = true;

        /* Fade out as solid sections cover canvas */
        const vis = Math.max(0, 1 - progress * 1.15);
        galaxy.material.opacity = vis * 0.85;
        halo.material.opacity = vis * 0.75;
        dust.material.opacity = vis * 0.55;
        flares.material.opacity = vis * 0.9;

        renderer.render(scene, camera);
    }
    tick();

    window.addEventListener("resize", () => {
        camera.aspect = window.innerWidth / window.innerHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight);
        heroH =
            document.querySelector("section")?.offsetHeight ||
            window.innerHeight;
    });
})();
