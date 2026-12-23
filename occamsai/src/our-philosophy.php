<section class="sm:px-10 px-5 py-12.5">
    <div class="container mx-auto">
        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <div class="flex items-center justify-between mt-2 md:mb-8 mb-6">
            <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black">
                Our Philosophy
            </h1>

            <div class="md:flex hidden items-center gap-2">
                <button id="stackPrev" class="stack-arrow h-9 w-9 rounded-full grid place-items-center border
                    disabled:cursor-not-allowed bg-white text-[#DBDBDB] cursor-pointer linear-bg
                    transition-transform duration-300 hover:scale-[1.05]">
                    <i class="fa-solid fa-angle-left mt-0.5"></i>
                </button>

                <button id="stackNext" class="stack-arrow h-9 w-9 rounded-full grid place-items-center border
                    disabled:cursor-not-allowed bg-white text-[#DBDBDB] cursor-pointer linear-bg
                    transition-transform duration-300 hover:scale-[1.05]">
                    <i class="fa-solid fa-angle-right mt-0.5"></i>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6">
            <div class="col-span-12 md:col-span-10">
                <div id="stack" class="relative overflow-visible z-0" style="--peek: clamp(14px, 5vw, 90px);">
                    <img id="activeMedia" class="pointer-events-none absolute right-0 bottom-0 hidden 
                        object-contain md:block" src="./assets/images/build-note.png" alt="Build Note">

                    <div data-id="1" class="stack-card is-active absolute left-0 top-0 h-full w-full cursor-pointer 
                        select-none md:rounded-[30px] rounded-3xl transition-[transform,box-shadow] duration-420 
                        ease-[cubic-bezier(.2,.8,.2,1)] will-change-transform">

                        <div class="relative h-full w-full overflow-hidden md:rounded-[30px] rounded-3xl text-white 
                            linear-background">

                            <div class="back-body pointer-events-none h-full text-white px-5 md:py-12.5 
                                flex items-end flex-col">
                                <div class="badge-right pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    1
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase
                                    text-right">
                                    Simplicity as a form of <br class="md:flex hidden"> intelligence
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white 
                                    font-normal text-right'>
                                    We place clarity at the center of everything we create. Intelligence must be
                                    explained. It must be understood. It must carry reasoning that teams can follow
                                    without hesitation. We believe, when these conditions are met, organizations gain
                                    systems that support sound decisions and stable growth.
                                </p>
                            </div>

                            <div class="card-body pointer-events-none h-full text-white md:p-12.5 p-8 z-20 relative">
                                <div class="badge-left pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    1
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase">
                                    Simplicity as a form of <br class="md:flex hidden"> intelligence
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white font-normal'>
                                    We place clarity at the center of everything we create. Intelligence must be
                                    explained. It must be understood. It must carry reasoning that teams can follow
                                    without hesitation. We believe, when these conditions are met, organizations gain
                                    systems that support sound decisions and stable growth.
                                </p>
                            </div>

                            <div class="flex justify-end">
                                <img class="md:hidden w-52" src="./assets/images/build-note.png" alt="Build Note">
                            </div>
                        </div>
                    </div>

                    <div data-id="2" class="stack-card absolute left-0 top-0 h-full w-full cursor-pointer 
                        select-none md:rounded-[30px] rounded-3xl transition-[transform,box-shadow] duration-420 
                        ease-[cubic-bezier(.2,.8,.2,1)] will-change-transform">

                        <div class="relative h-full w-full overflow-hidden md:rounded-[30px] rounded-3xl text-white 
                            linear-background-secondary">

                            <div class="back-body pointer-events-none h-full text-white px-5 md:py-12.5 
                                flex items-end flex-col">
                                <div class="badge-right pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    2
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase
                                    text-right">
                                    Evidence over claims
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white 
                                    font-normal text-right'>
                                    A system is only useful when people can understand it. We design intelligence that
                                    leaders can trust and teams can integrate into daily work without confusion. If a
                                    system cannot explain itself, it cannot guide decisions responsibly.
                                </p>
                            </div>

                            <div class="card-body pointer-events-none h-full text-white md:p-12.5 p-8 z-20 relative">
                                <div class="badge-left pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    2
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase">
                                    Evidence over claims
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white font-normal'>
                                    A system is only useful when people can understand it. We design intelligence that
                                    leaders can trust and teams can integrate into daily work without confusion. If a
                                    system cannot explain itself, it cannot guide decisions responsibly.
                                </p>
                            </div>

                            <div class="flex justify-end">
                                <img class="md:hidden w-52" src="./assets/images/playbook.png" alt="Playbook">
                            </div>
                        </div>
                    </div>

                    <div data-id="3" class="stack-card absolute left-0 top-0 h-full w-full cursor-pointer 
                        select-none md:rounded-[30px] rounded-3xl transition-[transform,box-shadow] duration-420 
                        ease-[cubic-bezier(.2,.8,.2,1)] will-change-transform">

                        <div class="relative h-full w-full overflow-hidden md:rounded-[30px] rounded-3xl text-white 
                            linear-background">

                            <div class="back-body pointer-events-none h-full text-white px-5 md:py-12.5 
                                flex items-end flex-col">
                                <div class="badge-right pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    3
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase
                                    text-right">
                                    Intelligence must support <br class="md:flex hidden"> human responsibility
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white 
                                    font-normal text-right'>
                                    Intelligence should help people make stronger decisions. It should clarify judgment
                                    and create confidence in complex environments. We build systems where
                                    humans remain accountable and where the line between machine output and human choice
                                    is always visible.
                                </p>
                            </div>

                            <div class="card-body pointer-events-none h-full text-white md:p-12.5 p-8 z-20 relative">
                                <div class="badge-left pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    3
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase">
                                    Intelligence must support <br class="md:flex hidden"> human responsibility
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white font-normal'>
                                    Intelligence should help people make stronger decisions. It should clarify judgment
                                    and create confidence in complex environments. We build systems where
                                    humans remain accountable and where the line between machine output and human choice
                                    is always visible.
                                </p>
                            </div>

                            <div class="flex justify-end">
                                <img class="md:hidden w-52" src="./assets/images/field-guide.png" alt="Field Guide">
                            </div>
                        </div>
                    </div>

                    <div data-id="4" class="stack-card absolute left-0 top-0 h-full w-full cursor-pointer 
                        select-none md:rounded-[30px] rounded-3xl transition-[transform,box-shadow] duration-420 
                        ease-[cubic-bezier(.2,.8,.2,1)] will-change-transform">

                        <div class="relative h-full w-full overflow-hidden md:rounded-[30px] rounded-3xl text-white 
                            linear-background-secondary">
                            <div class="back-body pointer-events-none h-full text-white px-5 md:py-12.5 
                                flex items-end flex-col">
                                <div class="badge-right pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    4
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase
                                    text-right">
                                    Long-term value
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white 
                                    font-normal text-right'>
                                    We design systems that hold their value over time. Intelligence grows as
                                    organizations grow. It learns. It improves. It compounds. Our work focuses on
                                    stability, understanding, and reliability, not on short-lived excitement.
                                </p>
                            </div>

                            <div class="card-body pointer-events-none h-full text-white md:p-12.5 p-8 z-20 relative">
                                <div class="badge-left pointer-events-none mb-3 hidden h-10 w-10 items-center 
                                    justify-center rounded-full border-[1.5px] border-white/90 text-xs font-bold
                                    md:flex text-white">
                                    4
                                </div>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-white mt-5 uppercase">
                                    Long-term value
                                </h1>

                                <p class='lg:text-[26px] md:text-xl sm:text-lg text-base mt-4 text-white font-normal'>
                                    We design systems that hold their value over time. Intelligence grows as
                                    organizations grow. It learns. It improves. It compounds. Our work focuses on
                                    stability, understanding, and reliability, not on short-lived excitement.
                                </p>
                            </div>

                            <div class="flex justify-end">
                                <img class="md:hidden w-52" src="./assets/images/transparency.png" alt="Transparency">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function () {
        function initPhilosophyStack() {
            var stack = document.getElementById("stack");
            if (!stack || stack.dataset.stackInit === "true") return;

            stack.dataset.stackInit = "true";

            var cards = Array.prototype.slice.call(stack.querySelectorAll(".stack-card"));
            var activeMedia = document.getElementById("activeMedia");
            var prevBtn = document.getElementById("stackPrev");
            var nextBtn = document.getElementById("stackNext");

            if (!cards.length) return;

            var initialOrder = cards.map(function (card) {
                return card.dataset.id;
            });
            var order = initialOrder.slice();
            var index = 0;

            var IMG_MAP = {
                "1": "./assets/images/build-note-who-we-are-page.png",
                "2": "./assets/images/playbook.png",
                "3": "./assets/images/field-guide.png",
                "4": "./assets/images/transparency.png",
            };

            var shadowStack = [
                "3.55px 2.13px 8.51px 0px #8C8C8C1A",
                "14.19px 7.8px 16.32px 0px #8C8C8C17",
                "31.22px 17.74px 21.29px 0px #8C8C8C0D",
                "56.05px 31.93px 25.54px 0px #8C8C8C03",
                "87.27px 49.67px 28.38px 0px #8C8C8C00"
            ].join(", ");

            function setActiveOnly(activeId) {
                var mobile = window.matchMedia("(max-width: 767px)").matches;

                cards.forEach(function (card) {
                    var isActive = card.dataset.id === String(activeId);
                    var body = card.querySelector(".card-body");
                    var back = card.querySelector(".back-body");
                    var badgeLeft = card.querySelector(".badge-left");
                    var badgeRight = card.querySelector(".badge-right");

                    if (mobile) {
                        if (body) body.style.display = "block";
                        if (back) back.style.display = "none";
                        if (badgeLeft) badgeLeft.style.display = "flex";
                        if (badgeRight) badgeRight.style.display = "none";
                        return;
                    }

                    if (body) body.style.display = isActive ? "block" : "none";
                    if (back) back.style.display = isActive ? "none" : "flex";
                    if (badgeLeft) badgeLeft.style.display = isActive ? "flex" : "none";
                    if (badgeRight) badgeRight.style.display = isActive ? "none" : "flex";
                });

                if (!mobile && activeMedia) {
                    var activeCard = stack.querySelector('.stack-card[data-id="' + activeId + '"] > div');
                    activeMedia.src = IMG_MAP[String(activeId)] || IMG_MAP["1"];
                    if (activeCard) activeCard.appendChild(activeMedia);
                }
            }

            function setArrowState(btn, isDisabled) {
                if (!btn) return;
                btn.disabled = isDisabled;

                if (isDisabled) {
                    btn.classList.remove("linear-background", "text-white", "shadow-primary");
                    btn.classList.add("bg-white", "text-[#DBDBDB]", "border", "border-[#E4E4E7]");
                } else {
                    btn.classList.remove("bg-white", "text-[#DBDBDB]", "border", "border-[#E4E4E7]");
                    btn.classList.add("linear-background", "text-white", "shadow-primary");
                }
            }

            function updateArrows() {
                var lastIndex = initialOrder.length - 1;
                setArrowState(prevBtn, index === 0);
                setArrowState(nextBtn, index === lastIndex);
            }

            function layout() {
                var isMobile = window.matchMedia("(max-width: 767px)").matches;

                order = initialOrder.slice(index).concat(initialOrder.slice(0, index));

                if (isMobile) {
                    stack.style.height = "auto";
                    cards.forEach(function (card) {
                        card.style.position = "relative";
                        card.style.transform = "none";
                        card.style.width = "100%";
                        card.style.height = "auto";
                        card.style.marginBottom = "16px";
                        card.style.zIndex = "auto";
                        card.style.boxShadow = "none";
                    });

                    if (activeMedia) activeMedia.classList.add("hidden");
                    setActiveOnly(order[0]);
                    updateArrows();
                    return;
                }

                stack.style.height = "500px";
                if (activeMedia) activeMedia.classList.remove("hidden");

                order.slice().reverse().forEach(function (id) {
                    var card = stack.querySelector('.stack-card[data-id="' + id + '"]');
                    var pos = order.indexOf(id);
                    var isTop = pos === 0;

                    if (!card) return;

                    card.style.position = "absolute";
                    card.style.left = "0";
                    card.style.top = "0";
                    card.style.width = "100%";
                    card.style.height = "100%";
                    card.style.zIndex = 100 - pos;
                    card.style.transform = "translateX(calc(" + pos + " * var(--peek)))";
                    card.style.boxShadow = isTop ? shadowStack : "none";
                });

                setActiveOnly(order[0]);
                updateArrows();
            }

            function nextCard() {
                var lastIndex = initialOrder.length - 1;
                if (index >= lastIndex) return;
                index += 1;
                layout();
            }

            function prevCard() {
                if (index <= 0) return;
                index -= 1;
                layout();
            }

            function activateCard(cardId) {
                var nextIndex = initialOrder.indexOf(String(cardId));
                if (nextIndex === -1 || nextIndex === index) return;
                index = nextIndex;
                layout();
            }

            cards.forEach(function (card) {
                card.addEventListener("click", function () {
                    activateCard(card.dataset.id);
                });
            });

            if (nextBtn) {
                nextBtn.addEventListener("click", function (e) {
                    e.preventDefault();
                    nextCard();
                });
            }

            if (prevBtn) {
                prevBtn.addEventListener("click", function (e) {
                    e.preventDefault();
                    prevCard();
                });
            }

            document.addEventListener("keydown", function (e) {
                if (e.key === "ArrowRight") nextCard();
                if (e.key === "ArrowLeft") prevCard();
            });

            window.addEventListener("resize", layout);
            layout();
        }

        if (document.readyState === "loading") {
            document.addEventListener("DOMContentLoaded", initPhilosophyStack);
        } else {
            initPhilosophyStack();
        }
    })();
</script>
