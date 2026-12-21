/**
 * Interactive destination globe (Three.js).
 *
 * A stylised dotted sphere with a marker per destination and animated great-circle route lines
 * between them. Drag (or use the arrow keys on the canvas) to rotate; hovering or focusing a
 * destination in the adjacent list spins the globe to it. No textures are downloaded.
 *
 * Performance / lifecycle:
 *   - renders only while visible (IntersectionObserver) and while the tab is active
 *   - device-pixel-ratio capped at 2, geometry counts reduced on small screens
 *   - every geometry, material and listener is disposed in destroy()
 */
import {
    AdditiveBlending, BufferAttribute, BufferGeometry, CatmullRomCurve3, Color, Group, Line, LineBasicMaterial, Mesh,
    MeshBasicMaterial, PerspectiveCamera, Points, PointsMaterial, Scene, SphereGeometry, Vector3, WebGLRenderer,
} from 'three';

interface GlobePoint {
    name: string;
    lat: number;
    lng: number;
    url?: string;
}

const RADIUS = 1;

function toVector(lat: number, lng: number, radius = RADIUS): Vector3 {
    const phi = ((90 - lat) * Math.PI) / 180;
    const theta = ((lng + 180) * Math.PI) / 180;

    return new Vector3(-radius * Math.sin(phi) * Math.cos(theta), radius * Math.cos(phi), radius * Math.sin(phi) * Math.sin(theta));
}

function cssColor(name: string, fallback: string): Color {
    const value = getComputedStyle(document.documentElement).getPropertyValue(name).trim();

    return new Color(/^#[0-9a-f]{6}$/i.test(value) ? value : fallback);
}

export function mountGlobe(root: HTMLElement): () => void {
    const stage = root.querySelector<HTMLElement>('[data-globe-canvas]');
    let points: GlobePoint[] = [];

    try {
        points = JSON.parse(root.dataset.points ?? '[]');
    } catch {
        points = [];
    }

    if (!stage || !points.length) {
        root.classList.add('is-static');
        return () => undefined;
    }

    const small = window.innerWidth < 720;
    const accent = cssColor('--c-accent', '#d9622b');
    const ink = cssColor('--c-on-primary', '#ffffff');

    const renderer = new WebGLRenderer({ antialias: !small, alpha: true, powerPreference: 'low-power' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setClearColor(0x000000, 0);

    const canvas = renderer.domElement;
    canvas.setAttribute('role', 'img');
    canvas.setAttribute('aria-label', `Globe showing ${points.map((p) => p.name).join(', ')}. Use the destination list to explore.`);
    canvas.tabIndex = 0;
    stage.append(canvas);

    const scene = new Scene();
    const camera = new PerspectiveCamera(38, 1, 0.1, 100);
    camera.position.set(0, 0, 3.4);

    const globe = new Group();
    scene.add(globe);

    const disposables: Array<{ dispose: () => void }> = [];
    const track = <T extends { dispose: () => void }>(item: T): T => { disposables.push(item); return item; };

    // Dotted sphere (Fibonacci lattice: even distribution, no texture).
    const dotCount = small ? 2200 : 4200;
    const positions = new Float32Array(dotCount * 3);
    for (let i = 0; i < dotCount; i++) {
        const y = 1 - (i / (dotCount - 1)) * 2;
        const r = Math.sqrt(1 - y * y);
        const t = i * Math.PI * (3 - Math.sqrt(5));
        positions.set([Math.cos(t) * r * RADIUS, y * RADIUS, Math.sin(t) * r * RADIUS], i * 3);
    }
    const dotGeometry = track(new BufferGeometry());
    dotGeometry.setAttribute('position', new BufferAttribute(positions, 3));
    const dotMaterial = track(new PointsMaterial({ color: ink, size: small ? 0.016 : 0.012, transparent: true, opacity: 0.42, sizeAttenuation: true }));
    globe.add(new Points(dotGeometry, dotMaterial));

    // Soft inner sphere so far-side dots are hidden.
    const core = new Mesh(
        track(new SphereGeometry(RADIUS * 0.985, 48, 48)),
        track(new MeshBasicMaterial({ color: cssColor('--c-primary', '#14532d'), transparent: true, opacity: 0.92 })),
    );
    globe.add(core);

    // Destination markers + pulsing halos.
    const markerGeometry = track(new SphereGeometry(0.022, 16, 16));
    const haloGeometry = track(new SphereGeometry(0.05, 16, 16));
    const markerMaterial = track(new MeshBasicMaterial({ color: accent }));
    const halos: Mesh[] = [];
    const vectors = points.map((point) => toVector(point.lat, point.lng, RADIUS * 1.005));

    vectors.forEach((vector) => {
        const marker = new Mesh(markerGeometry, markerMaterial);
        marker.position.copy(vector);
        globe.add(marker);

        const halo = new Mesh(haloGeometry, track(new MeshBasicMaterial({ color: accent, transparent: true, opacity: 0.35, blending: AdditiveBlending, depthWrite: false })));
        halo.position.copy(vector);
        globe.add(halo);
        halos.push(halo);
    });

    // Animated route arcs between consecutive destinations.
    const routes: Array<{ line: Line; total: number }> = [];
    const routeMaterial = track(new LineBasicMaterial({ color: accent, transparent: true, opacity: 0.85 }));

    for (let i = 0; i < vectors.length - 1 && i < 8; i++) {
        const start = vectors[i];
        const end = vectors[i + 1];
        const mid = start.clone().add(end).multiplyScalar(0.5).normalize().multiplyScalar(RADIUS * (1.12 + start.distanceTo(end) * 0.22));
        const curve = new CatmullRomCurve3([start, mid, end]);
        const geometry = track(new BufferGeometry().setFromPoints(curve.getPoints(64)));
        geometry.setDrawRange(0, 0);
        const line = new Line(geometry, routeMaterial);
        globe.add(line);
        routes.push({ line, total: 65 });
    }

    // --- Interaction ---------------------------------------------------------------------------
    let targetX = 0.25;
    let targetY = 0;
    let rotX = targetX;
    let rotY = targetY;
    let autoRotate = true;
    let dragging = false;
    let lastX = 0;
    let lastY = 0;

    const focusPoint = (index: number): void => {
        const point = points[index];
        if (!point) return;
        autoRotate = false;
        targetY = (-(point.lng + 90) * Math.PI) / 180;
        targetX = (point.lat * Math.PI) / 180;
        // Take the shortest way round.
        while (targetY - rotY > Math.PI) targetY -= Math.PI * 2;
        while (targetY - rotY < -Math.PI) targetY += Math.PI * 2;
    };

    if (points[0]) {
        focusPoint(0);
        rotX = targetX;
        rotY = targetY + 0.6;
        autoRotate = true;
    }

    const onPointerDown = (event: PointerEvent): void => {
        dragging = true;
        autoRotate = false;
        lastX = event.clientX;
        lastY = event.clientY;
        canvas.setPointerCapture(event.pointerId);
        canvas.style.cursor = 'grabbing';
    };
    const onPointerMove = (event: PointerEvent): void => {
        if (!dragging) return;
        targetY += (event.clientX - lastX) * 0.006;
        targetX = Math.max(-1.1, Math.min(1.1, targetX + (event.clientY - lastY) * 0.004));
        lastX = event.clientX;
        lastY = event.clientY;
    };
    const onPointerUp = (event: PointerEvent): void => {
        dragging = false;
        canvas.style.cursor = 'grab';
        if (canvas.hasPointerCapture(event.pointerId)) canvas.releasePointerCapture(event.pointerId);
    };
    const onKeydown = (event: KeyboardEvent): void => {
        const step = 0.25;
        if (event.key === 'ArrowLeft') { targetY -= step; autoRotate = false; }
        else if (event.key === 'ArrowRight') { targetY += step; autoRotate = false; }
        else if (event.key === 'ArrowUp') { targetX = Math.max(-1.1, targetX - step); autoRotate = false; event.preventDefault(); }
        else if (event.key === 'ArrowDown') { targetX = Math.min(1.1, targetX + step); autoRotate = false; event.preventDefault(); }
    };

    canvas.addEventListener('pointerdown', onPointerDown);
    canvas.addEventListener('pointermove', onPointerMove);
    canvas.addEventListener('pointerup', onPointerUp);
    canvas.addEventListener('pointercancel', onPointerUp);
    canvas.addEventListener('keydown', onKeydown);

    const links = Array.from(root.querySelectorAll<HTMLElement>('[data-globe-link]'));
    const linkHandlers = links.map((link, index) => {
        const handler = (): void => {
            links.forEach((other) => other.classList.toggle('is-active', other === link));
            focusPoint(index);
        };
        link.addEventListener('mouseenter', handler);
        link.addEventListener('focus', handler);
        return handler;
    });

    // --- Render loop: only while visible -------------------------------------------------------
    let frame = 0;
    let running = false;
    let visible = false;
    const started = performance.now();

    const resize = (): void => {
        const size = stage.clientWidth;
        if (!size) return;
        renderer.setSize(size, size, false);
        camera.aspect = 1;
        camera.updateProjectionMatrix();
    };

    const render = (now: number): void => {
        if (!running) return;
        frame = requestAnimationFrame(render);

        const elapsed = (now - started) / 1000;
        if (autoRotate) targetY += 0.0016;

        rotX += (targetX - rotX) * 0.06;
        rotY += (targetY - rotY) * 0.06;
        globe.rotation.x = rotX;
        globe.rotation.y = rotY;

        halos.forEach((halo, i) => {
            const pulse = (Math.sin(elapsed * 2 + i * 1.3) + 1) / 2;
            halo.scale.setScalar(0.8 + pulse * 0.9);
            (halo.material as MeshBasicMaterial).opacity = 0.4 - pulse * 0.3;
        });

        routes.forEach((route, i) => {
            const progress = Math.min(1, Math.max(0, (elapsed - 0.6 - i * 0.5) / 1.6));
            route.line.geometry.setDrawRange(0, Math.floor(route.total * progress));
        });

        renderer.render(scene, camera);
    };

    const sync = (): void => {
        const shouldRun = visible && !document.hidden;
        if (shouldRun && !running) {
            running = true;
            frame = requestAnimationFrame(render);
        } else if (!shouldRun && running) {
            running = false;
            cancelAnimationFrame(frame);
        }
    };

    const visibility = new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; sync(); }, { threshold: 0.05 });
    visibility.observe(stage);
    document.addEventListener('visibilitychange', sync);

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(stage);
    resize();

    stage.classList.add('is-ready');
    root.classList.add('is-enhanced');

    const destroy = (): void => {
        running = false;
        cancelAnimationFrame(frame);
        visibility.disconnect();
        resizeObserver.disconnect();
        document.removeEventListener('visibilitychange', sync);
        canvas.removeEventListener('pointerdown', onPointerDown);
        canvas.removeEventListener('pointermove', onPointerMove);
        canvas.removeEventListener('pointerup', onPointerUp);
        canvas.removeEventListener('pointercancel', onPointerUp);
        canvas.removeEventListener('keydown', onKeydown);
        links.forEach((link, index) => {
            link.removeEventListener('mouseenter', linkHandlers[index]);
            link.removeEventListener('focus', linkHandlers[index]);
        });
        disposables.forEach((item) => item.dispose());
        renderer.dispose();
        canvas.remove();
    };

    window.addEventListener('pagehide', destroy, { once: true });

    return destroy;
}
