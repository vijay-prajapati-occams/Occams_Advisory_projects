
<section class="bg-black">
    <div class="container mx-auto px-4 py-12">
   
        <div class="mb-6">
            <img src="./assets/images/Occams21M-White.svg" alt="Occams 21M Logo" class="">
        </div>

        <div class="border-t border-[#7c7c7c] pt-4 flex flex-wrap items-center gap-4 text-sm">
            <a href="terms-of-service" target="_blank" class="text-white hover:text-[var(--primary)] transition">
                Terms of Service
            </a>
            <span class="text-gray-500">|</span>
            <a href="privacy-policy" target="_blank" class="text-white hover:text-[var(--primary)] transition">
                Privacy Policy
            </a>
        </div>
    </div>
</section>





</body>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
    integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://unpkg.com/lenis@1.3.10/dist/lenis.min.js"></script>

<script>
    const lenis = new Lenis({
        autoRaf: true,
    });

    lenis.on('scroll', (e) => {
        console.log(e);
    });
</script>

<!-- accordian script   -->
<script>
    const SINGLE_OPEN = true;
    const STAGGER_MS = 40;
    const buttons = document.querySelectorAll('#values-accordion button[aria-controls]');


    function setExpanded(btn, expanded) {
        const panel = document.getElementById(btn.getAttribute('aria-controls'));
        const inner = panel.querySelector('[data-panel-inner]');

        btn.setAttribute('aria-expanded', expanded);

        inner.style.transitionDelay = expanded ? '120ms' : '0ms';
        inner.style.opacity = expanded ? '1' : '0';

        panel.style.transition = 'height 320ms cubic-bezier(.22,.61,.36,1)';
        panel.style.height = expanded ? (inner.offsetHeight + 8) + 'px' : '0px';
    }


    function recalcHeights() {
        buttons.forEach((btn) => {
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            const panel = document.getElementById(btn.getAttribute('aria-controls'));
            const inner = panel.querySelector('[data-panel-inner]');
            if (expanded) panel.style.height = (inner.offsetHeight + 8) + 'px';
        });
    }
    window.addEventListener('resize', recalcHeights);


    const firstBtn = buttons[0];
    setExpanded(firstBtn, true);

    buttons.forEach((btn, i) => {
        btn.addEventListener('click', () => {
            const isOpen = btn.getAttribute('aria-expanded') === 'true';

            if (i === 0 && isOpen) {
                return;
            }

            if (SINGLE_OPEN) {
                buttons.forEach((b, j) => {
                    if (b !== btn) {
                        setTimeout(() => setExpanded(b, false), STAGGER_MS * (j % 3));
                    }
                });
            }

            setExpanded(btn, !isOpen);
        });
    });
</script>

<script>
    const scrollDown = document.getElementById("scroll-down");

    window.addEventListener("scroll", () => {
        if (window.scrollY > 20) {
            scrollDown.classList.add("opacity-0");
            scrollDown.classList.add("pointer-events-none"); // optional (to avoid hover/clicks)
        } else {
            scrollDown.classList.remove("opacity-0");
            scrollDown.classList.remove("pointer-events-none");
        }
    });
</script>

<script>
    (function () {
        const MID = () => window.innerHeight / 2;

        const nodes = Array.from(document.querySelectorAll("[data-split]"));

        nodes.forEach(node => {
            const text = node.textContent;
            node.textContent = "";

            const frag = document.createDocumentFragment();
            const charSpans = [];

            for (let i = 0; i < text.length; i++) {
                const ch = text[i];

                if (ch === " ") {
                    // keep real space so the browser can wrap lines naturally
                    frag.appendChild(document.createTextNode(" "));
                    continue;
                }

                const span = document.createElement("span");
                span.className = "char char-muted text-gray-500"; // base muted look
                span.textContent = ch;
                charSpans.push(span);
                frag.appendChild(span);
            }

            node.appendChild(frag);
            node._chars = charSpans;
            node._activeCount = 0;
        });

        function clamp(v, a, b) { return Math.min(b, Math.max(a, v)); }

        function update() {
            const mid = MID();

            nodes.forEach(node => {
                const rect = node.getBoundingClientRect();
                // progress = 0 when top meets center, 1 when bottom meets center
                const progress = clamp((mid - rect.top) / Math.max(rect.height, 1), 0, 1);
                const target = Math.floor(progress * node._chars.length);

                if (target === node._activeCount) return; // nothing to do

                // only flip the changed range for better perf
                if (target > node._activeCount) {
                    for (let i = node._activeCount; i < target; i++) {
                        const s = node._chars[i];
                        s.classList.remove("char-muted", "text-gray-500");
                        s.classList.add("char-active", "text-gray-900", "font-semibold");
                    }
                } else {
                    for (let i = target; i < node._activeCount; i++) {
                        const s = node._chars[i];
                        s.classList.add("char-muted", "text-gray-500");
                        s.classList.remove("char-active", "text-gray-900", "font-semibold");
                    }
                }

                node._activeCount = target;
            });
        }

        // tiny helper styles (optional)
        const style = document.createElement("style");
        style.textContent = `
    .char { transition: opacity .18s ease-out, color .18s ease-out; }
    .char-muted { opacity:.25; }
    .char-active { opacity:1; }
  `;
        document.head.appendChild(style);

        // init
        update();
        let ticking = false;
        function onScroll() {
            if (!ticking) {
                requestAnimationFrame(() => { update(); ticking = false; });
                ticking = true;
            }
        }
        window.addEventListener("scroll", onScroll, { passive: true });
        window.addEventListener("resize", update);
    })();

</script>

<script>
    const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    // Smooth scroll on click
    document.querySelectorAll('a.navlink[href^="#"]').forEach(a => {
        a.addEventListener("click", (e) => {
            if (prefersReduced) return; // let browser jump
            const id = a.getAttribute("href").slice(1);
            const el = document.getElementById(id);
            if (!el) return;
            e.preventDefault();
            el.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    });

    const links = Array.from(document.querySelectorAll("a.navlink"));
    const sectionIds = links.map(l => l.getAttribute("href").slice(1));
    const sections = sectionIds
        .map(id => document.getElementById(id))
        .filter(Boolean);

    const byId = Object.fromEntries(links.map(l => [l.getAttribute("href").slice(1), l]));

    const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            const id = entry.target.id;

            if (entry.isIntersecting) {
                // add active to the visible one
                links.forEach(l => l.classList.remove("navlink-active"));
                byId[id]?.classList.add("navlink-active");
            } else {
                // if section not visible, remove its active state
                byId[id]?.classList.remove("navlink-active");
            }
        });
    }, {
        threshold: 0.3,
        rootMargin: "-80px 0px -40% 0px" // adjust to header height
    });

    sections.forEach(s => io.observe(s));
</script>


</html>