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

/* ══ Process Orb ══ */
(function () {
    const canvas = document.getElementById("process-orb");
    if (!canvas || typeof THREE === "undefined") return;

    const DPR = Math.min(devicePixelRatio, 2);
    const SIZE = 170;
    canvas.width = SIZE * DPR;
    canvas.height = SIZE * DPR;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, 1, 0.1, 100);
    camera.position.z = 5.2;

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
    });
    renderer.setSize(SIZE, SIZE);
    renderer.setPixelRatio(DPR);
    renderer.setClearColor(0x000000, 0);

    /* ── Core Z wireframe ── */
    const zShape = new THREE.Shape();
    zShape.moveTo(-0.75, 0.75);
    zShape.lineTo(0.75, 0.75);
    zShape.lineTo(0.75, 0.45);
    zShape.lineTo(-0.3, -0.45);
    zShape.lineTo(0.75, -0.45);
    zShape.lineTo(0.75, -0.75);
    zShape.lineTo(-0.75, -0.75);
    zShape.lineTo(-0.75, -0.45);
    zShape.lineTo(0.3, 0.45);
    zShape.lineTo(-0.75, 0.45);
    zShape.lineTo(-0.75, 0.75);

    const extrudeSettings = {
        steps: 1,
        depth: 0.3,
        bevelEnabled: true,
        bevelThickness: 0.05,
        bevelSize: 0.05,
        bevelSegments: 3,
    };
    const zGeo = new THREE.ExtrudeGeometry(zShape, extrudeSettings);
    zGeo.computeBoundingBox();
    zGeo.translate(
        0,
        0,
        -0.5 * (zGeo.boundingBox.max.z - zGeo.boundingBox.min.z),
    );

    const icoMat = new THREE.MeshBasicMaterial({
        color: 0x068fff,
        wireframe: true,
        transparent: true,
        opacity: 0.55,
    });
    const ico = new THREE.Mesh(zGeo, icoMat);
    scene.add(ico);

    /* ── Inner glow sphere ── */
    scene.add(
        Object.assign(
            new THREE.Mesh(
                new THREE.SphereGeometry(0.62, 20, 20),
                new THREE.MeshBasicMaterial({
                    color: 0x068fff,
                    transparent: true,
                    opacity: 0.09,
                }),
            ),
        ),
    );

    /* ── Back-face outer haze ── */
    scene.add(
        Object.assign(
            new THREE.Mesh(
                new THREE.SphereGeometry(0.98, 20, 20),
                new THREE.MeshBasicMaterial({
                    color: 0xff00cd,
                    transparent: true,
                    opacity: 0.05,
                    side: THREE.BackSide,
                }),
            ),
        ),
    );

    /* ── Rings ── */
    const mkRing = (r, tube, color, opacity, rx = 0, ry = 0, rz = 0) => {
        const m = new THREE.Mesh(
            new THREE.TorusGeometry(r, tube, 8, 110),
            new THREE.MeshBasicMaterial({ color, transparent: true, opacity }),
        );
        m.rotation.set(rx, ry, rz);
        scene.add(m);
        return m;
    };

    const ring1 = mkRing(1.32, 0.022, 0x068fff, 0.8, Math.PI * 0.08);
    const ring2 = mkRing(
        1.54,
        0.015,
        0xff00cd,
        0.55,
        Math.PI * 0.5,
        Math.PI * 0.3,
    );
    const ring3 = mkRing(
        1.14,
        0.01,
        0xffffff,
        0.22,
        Math.PI * 0.35,
        0,
        Math.PI * 0.6,
    );

    /* ── Particle halo ── */
    const N = 160;
    const pPos = new Float32Array(N * 3);
    const pCol = new Float32Array(N * 3);
    const cA = new THREE.Color(0x068fff),
        cB = new THREE.Color(0xff00cd);
    for (let i = 0; i < N; i++) {
        const r = 1.75 + Math.random() * 0.65;
        const th = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);
        pPos[i * 3] = r * Math.sin(phi) * Math.cos(th);
        pPos[i * 3 + 1] = r * Math.sin(phi) * Math.sin(th);
        pPos[i * 3 + 2] = r * Math.cos(phi) * 0.55;
        const c = (Math.random() < 0.65 ? cA : cB).clone();
        pCol[i * 3] = c.r;
        pCol[i * 3 + 1] = c.g;
        pCol[i * 3 + 2] = c.b;
    }
    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute("position", new THREE.BufferAttribute(pPos, 3));
    pGeo.setAttribute("color", new THREE.BufferAttribute(pCol, 3));
    const particles = new THREE.Points(
        pGeo,
        new THREE.PointsMaterial({
            size: 0.07,
            vertexColors: true,
            transparent: true,
            opacity: 0.95,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            sizeAttenuation: true,
        }),
    );
    scene.add(particles);

    /* ── Tiny bright flares ── */
    const fN = 18;
    const fPos = new Float32Array(fN * 3);
    for (let i = 0; i < fN; i++) {
        const r = 1.0 + Math.random() * 0.4;
        const th = Math.random() * Math.PI * 2;
        fPos[i * 3] = r * Math.cos(th);
        fPos[i * 3 + 1] = (Math.random() - 0.5) * r * 0.7;
        fPos[i * 3 + 2] = r * Math.sin(th) * 0.5;
    }
    const fGeo = new THREE.BufferGeometry();
    fGeo.setAttribute("position", new THREE.BufferAttribute(fPos, 3));
    const flares = new THREE.Points(
        fGeo,
        new THREE.PointsMaterial({
            size: 0.16,
            color: 0xffffff,
            transparent: true,
            opacity: 0.6,
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            sizeAttenuation: true,
        }),
    );
    scene.add(flares);

    /* ── Animation ── */
    const clock = new THREE.Clock();
    (function tick() {
        requestAnimationFrame(tick);
        const t = clock.getElapsedTime();

        ico.rotation.y = t * 0.48;
        ico.rotation.x = 0.2 + Math.sin(t * 0.8) * 0.15;
        ico.rotation.z = -0.15;
        icoMat.opacity = 0.35 + Math.sin(t * 1.9) * 0.2;

        ring1.rotation.z = t * 0.38;
        ring2.rotation.z = -t * 0.28;
        ring2.rotation.y = t * 0.18 + Math.PI * 0.3;
        ring3.rotation.y = -t * 0.32;
        ring3.rotation.x = Math.PI * 0.35 + Math.sin(t * 0.5) * 0.2;

        particles.rotation.y = t * 0.08;
        particles.rotation.x = t * 0.04;

        flares.rotation.y = -t * 0.22;

        renderer.render(scene, camera);
    })();
})();

// Animate bar + counter, then slide up
const bar = document.getElementById("loader-bar");
const counter = document.getElementById("loader-counter");
const loader = document.getElementById("loader");

// Double check Lenis is stopped once initialized
if (window.lenis) window.lenis.stop();

bar.style.transition = "width 2.6s cubic-bezier(0.4,0,0.2,1) 0.6s";
requestAnimationFrame(() => {
    bar.style.width = "100%";
});

const start = performance.now();
const duration = 3200;
(function tick(now) {
    const p = Math.min((now - start) / duration, 1);
    const v = p < 0.8 ? (p / 0.8) * 85 : 85 + ((p - 0.8) / 0.2) * 15;
    counter.textContent = String(Math.round(v)).padStart(3, "0");
    if (p < 1) {
        requestAnimationFrame(tick);
    } else {
        counter.textContent = "100";
        setTimeout(() => {
            loader.style.transition =
                "transform 1s cubic-bezier(0.76,0,0.24,1)";
            loader.style.transform = "translateY(-100%)";

            // Restore scroll
            document.documentElement.classList.remove("no-scroll");
            document.body.classList.remove("no-scroll");
            if (window.lenis) window.lenis.start();

            setTimeout(() => loader.remove(), 1000);
        }, 300);
    }
})(start);

(function () {
    const cells = Array.from(document.querySelectorAll(".g-cell[data-images]"));
    if (!cells.length) return;

    // Build col/row map for diagonal wave delay
    const colEls = document.querySelectorAll(".g-cell:first-child")?.length;
    cells.forEach((cell) => {
        const col = Array.from(
            cell.parentElement.parentElement.children,
        ).indexOf(cell.parentElement);
        const row = Array.from(cell.parentElement.children).indexOf(cell);
        cell._col = col;
        cell._row = row;
        cell._imgs = JSON.parse(cell.dataset.images);
        cell._idx = 0;
        // Set initial image
        cell.innerHTML = `<img src="${cell._imgs[0]}" class="w-full h-full object-cover grayscale brightness-80 kit-in" alt="">`;
    });

    // Each cell gets its own random interval
    const INTERVALS = [2000, 5500, 3200, 7000, 2800, 6200, 4500, 8000];

    function startCell(cell, i) {
        const interval = INTERVALS[i % INTERVALS.length];

        function swap() {
            const oldImg = cell.querySelector("img:not(.kit-out)");
            if (!oldImg) return;

            cell._idx = (cell._idx + 1) % cell._imgs.length;

            const newImg = document.createElement("img");
            newImg.src = cell._imgs[cell._idx];
            newImg.className =
                "w-full h-full object-cover grayscale brightness-80 kit-enter";

            cell.appendChild(newImg);

            // Force reflow
            newImg.offsetHeight;

            newImg.classList.remove("kit-enter");
            newImg.classList.add("kit-in");

            oldImg.classList.remove("kit-in");
            oldImg.classList.add("kit-out");

            setTimeout(() => {
                if (oldImg.parentNode) oldImg.remove();
            }, 1500);
        }

        // Stagger first fire so they don't all start at once
        setTimeout(
            () => {
                swap();
                setInterval(swap, interval);
            },
            1000 + i * 800,
        ); // 300ms apart on first load
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (e.isIntersecting) {
                    cells.forEach((cell, i) => startCell(cell, i));
                    observer.disconnect();
                }
            });
        },
        { threshold: 0.2 },
    );
    const section = cells[0].closest("section");
    if (section) observer.observe(section);
})();

/* ══ FAQ ══ */
function toggleFaq(btn) {
    const item = btn.closest(".faq-item"),
        isOpen = item.classList.contains("open");
    document
        .querySelectorAll(".faq-item.open")
        .forEach((i) => i.classList.remove("open"));
    if (!isOpen) item.classList.add("open");
}

/* ══ Swiper ══ */
const dup = (el) => {
    const w = el.querySelector(".swiper-wrapper"),
        k = Array.from(w.children);
    for (let i = 0; i < 6; i++)
        k.forEach((c) => w.appendChild(c.cloneNode(true)));
};
const base = {
    direction: "vertical",
    loop: true,
    slidesPerView: "auto",
    spaceBetween: 16,
    speed: 10000,
    allowTouchMove: false,
    autoplay: { delay: 0, disableOnInteraction: false },
};
document.querySelectorAll(".swiper-up").forEach((el) => {
    dup(el);
    new Swiper(el, base);
});
document.querySelectorAll(".swiper-down").forEach((el) => {
    dup(el);
    new Swiper(el, {
        ...base,
        autoplay: {
            delay: 0,
            disableOnInteraction: false,
            reverseDirection: true,
        },
    });
});
