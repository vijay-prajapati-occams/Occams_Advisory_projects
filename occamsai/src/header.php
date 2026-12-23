<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/output.css">
    <link rel="shortcut icon" href="./assets/icons/Fevicon.png" type="png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://unpkg.com/lenis@1.3.17/dist/lenis.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.17/dist/lenis.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet" />

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"
        integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script type="text/javascript">
        var _iub = _iub || [];
        _iub.csConfiguration = {
            "siteId": 3935348,
            "cookiePolicyId": 26305627,
            "lang": "en",
            "storage": {
                "useSiteId": true
            }
        };
    </script>

    <script type="text/javascript" src="https://cs.iubenda.com/autoblocking/3935348.js"></script>
    <script type="text/javascript" src="//cdn.iubenda.com/cs/gpp/stub.js"></script>

    <title>
        <?php echo $title; ?>
    </title>

    <meta name="description" content=" <?php echo $meta; ?>" />
    <meta name="keywords" content="<?php echo $metakeyword; ?>">

    <style>
        /* Hamburger menu shows at 1025px and below */
        @media (max-width: 1280px) {
            .header-desktop-nav {
                display: none !important;
            }

            .header-desktop-contact {
                display: none !important;
            }

            .header-hamburger {
                display: flex !important;
            }
        }

        @media (min-width: 1281px) {
            .header-desktop-nav {
                display: flex !important;
            }

            .header-desktop-contact {
                display: flex !important;
            }

            .header-hamburger {
                display: none !important;
            }
        }

        /* ---- Mobile menu: grouped / accordion navigation ----
           Plain CSS rather than utilities so it renders without a Tailwind rebuild. */
        /* Keep the sheet on screen once a group expands on a short viewport */
        #mobile-menu {
            max-height: calc(100vh - 7rem);
            overflow-y: auto;
        }

        .m-nav {
            display: flex;
            flex-direction: column;
        }

        .m-nav-link {
            display: block;
            padding: 10px 4px;
            color: #1A1A1A;
            font-weight: 500;
            line-height: 1.3;
        }

        .m-nav-link:hover {
            color: #F06B21;
        }

        /* Collapsible group */
        .m-acc-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 10px 4px;
            background: none;
            border: 0;
            font: inherit;
            font-weight: 500;
            color: #1A1A1A;
            text-align: left;
            cursor: pointer;
        }

        .m-acc-trigger i {
            font-size: 13px;
            color: #9A9A9A;
            transition: transform 0.3s ease;
        }

        .m-acc.is-open .m-acc-trigger {
            color: #F06B21;
        }

        .m-acc.is-open .m-acc-trigger i {
            transform: rotate(180deg);
            color: #F06B21;
        }

        .m-acc-panel {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.28s ease;
        }

        .m-acc.is-open .m-acc-panel {
            grid-template-rows: 1fr;
        }

        .m-acc-panel>div {
            overflow: hidden;
        }

        .m-acc-panel .m-nav-link {
            padding: 8px 4px 8px 14px;
            margin-left: 6px;
            border-left: 2px solid #EDEDED;
            font-weight: 400;
            color: #555555;
        }

        .m-acc-panel .m-nav-link:hover {
            border-left-color: #F06B21;
            color: #F06B21;
        }

        /* Contact CTA pinned at the end of the sheet */
        .m-nav-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 14px;
            padding: 12px 20px;
            border-radius: 5px;
            background: #F06B25;
            color: #FFFFFF;
            font-weight: 500;
        }

        .m-nav-cta:hover {
            color: #FFFFFF;
            opacity: 0.92;
        }

        /* Current page, set by script on load */
        .m-nav-link.is-current {
            color: #F06B21;
            font-weight: 600;
        }

        .m-acc-panel .m-nav-link.is-current {
            border-left-color: #F06B21;
        }

    </style>
</head>

<body class="overflow-x-hidden">
    <?php if (empty($hideMainHeader)): ?>
        <header class="fixed top-0 left-0 right-0 z-40 w-full sm:px-10 px-5 bg-white shadow-secondary">
            <div class='container mx-auto flex justify-between lg:h-25 h-20 w-full items-center'>
                <a id="logo-wrapper" href="/" class="inline-block my-auto">
                    <img id="logo" class="lg:h-12 h-10" alt="Occams Ai"
                        src="<?= isset($logo) && $logo ? $logo : './assets/images/occams-ai.svg'; ?>"
                        data-default="<?= isset($logo) && $logo ? $logo : './assets/images/occams-ai.svg'; ?>">
                </a>

                <div class="header-desktop-nav hidden lg:flex items-center xl:gap-7.5 lg:gap-6 gap-8 text-[#474747]
                font-medium text-base">
                    <a href='/' data-nav="home">Home</a>

                    <div class="relative group cursor-pointer">
                        <div class="flex items-center gap-1.5 px-4 py-2 rounded-lg transition-all nav-trigger
                        group-hover:border-[#FF6A00]">
                            <span class="block inter">About Us</span>

                            <i class="fa-solid fa-angle-down transition-all duration-300 ease-out 
                            group-hover:rotate-180 nav-arrow"></i>
                        </div>

                        <div class="absolute left-0 p-[15px_20px_13px_20px] bg-white text-[#474747] rounded-xl 
                        opacity-0 group-hover:opacity-100 w-max invisible group-hover:visible transition-all 
                        duration-200 z-50 top-12 border border-[#E4E4E7]">
                            <div class="flex flex-col space-y-2">
                                <a href="who-we-are" class="flex items-center gap-2.5 pr-5">Who We Are</a>
                                <a href="brand" class="flex items-center gap-2.5 pr-5">Brand Story</a>
                                <a href="our-leaders" class="flex items-center gap-2.5 pr-5">Our Leaders</a>
                                <a href="our-team" class="flex items-center gap-2.5 pr-5">Our Team</a>
                            </div>
                        </div>
                    </div>

                    <a href='product'>Product</a>
                    <a href='insights'>Insights</a>
                    <a href='career'>Career</a>

                    <!-- <a href="./ieepa-tariff-refund-calculator/" target="_blank">IEEPA Refund Estimator
                        <img src="./assets/images/new.gif" style="width: 50px;height: 50px;position: absolute;top: 0;">
                    </a> -->

                    <a href="signal-in-the-noise">Signal in the Noise</a>

                    <a href="iit/">IIT 2026</a>
                </div>

                <a href='contact' class="header-desktop-contact lg:flex linear-bg rounded-[5px] text-base h-12 items-center 
                    font-medium justify-center text-white bg-[#F06B25] shadow-primary px-5 hidden
                    hover:shadow-primary transition-transform duration-300 hover:scale-[1.05]">
                    Contact Us
                </a>

                <button id="menu-toggle" class="header-hamburger lg:hidden flex items-center justify-center cursor-pointer">
                    <span id="toggle-wrapper" class="relative inline-flex items-center justify-center cursor-pointer">
                        <img id="hamburger-icon" class="h-9.75 max-w-max" src="./assets/icons/menu_icon_dark.png"
                            alt="Menu Icon">

                        <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2" class="absolute w-9.75 h-9.75 transition-all 
                            duration-300 ease-in-out opacity-0 rotate-90 text-black">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </span>
                </button>

                <div id="mobile-menu" class="hidden absolute top-21 -right-full w-[65%] sm:w-1/2 bg-white border-[#E3E3E3] 
                    border rounded-2xl shadow-lg p-6 z-50 transition-all duration-300 ease-in-out">
                    <nav class="m-nav">
                        <a href="/" class="m-nav-link">Home</a>

                        <!-- Company: mirrors the desktop "About Us" dropdown -->
                        <div class="m-acc">
                            <button type="button" class="m-acc-trigger" aria-expanded="false">
                                <span>About Us</span>
                                <i class="fa-solid fa-angle-down"></i>
                            </button>

                            <div class="m-acc-panel">
                                <div>
                                    <a href="who-we-are" class="m-nav-link">Who We Are</a>
                                    <a href="brand" class="m-nav-link">Brand Story</a>
                                    <a href="our-leaders" class="m-nav-link">Our Leaders</a>
                                    <a href="our-team" class="m-nav-link">Our Team</a>
                                </div>
                            </div>
                        </div>

                        <a href="product" class="m-nav-link">Product</a>
                        <a href="insights" class="m-nav-link">Insights</a>
                        <a href="career" class="m-nav-link">Career</a>

                        <a href="signal-in-the-noise" class="m-nav-link">Signal in the Noise</a>

                        <a href="iit/" class="m-nav-link">IIT 2026</a>

                        <a href="contact" class="m-nav-cta">Contact Us</a>
                    </nav>
                </div>
            </div>
        </header>
    <?php endif; ?>


    <section class="fixed bottom-10 w-full right-0 z-50 pointer-events-none">
        <div class="sm:px-10 px-5">
            <div class=''>
                <div id="expertPanel" class="sm:px-10 px-5 hidden absolute w-full right-0 bottom-20 pointer-events-auto">
                    <div class=' flex justify-end'>
                        <div class="rounded-[26px] w-[320px] bg-white shadow-lg p-6">
                            <h4 class='lg:text-[22px] md:text-lg text-base text-black font-semibold'>
                                Speak to an Expert
                            </h4>

                            <p class="text-base text-[#ADADAD]">
                                Choose how you'd like to connect
                            </p>

                            <div class="mt-5 space-y-4">
                                <a href="https://calendly.com/d/cyjn-9q3-y8t/occams-ai-qualification-strategy-call"
                                    target="_blank" class="group flex items-center gap-4 rounded-2xl light-blue-linear 
                                    transition duration-300 p-4 hover:scale-[1.05]">
                                    <div class="h-12 w-12 shrink-0 rounded-xl bg-white grid place-items-center">
                                        <img src='./assets/icons/calendar.png' alt='Calendar' />
                                    </div>

                                    <div class="leading-tight">
                                        <p class="md:text-lg text-base font-medium text-black">
                                            Schedule Meeting
                                        </p>

                                        <p class="text-sm text-black font-light">
                                            Book a consultation at your convenience
                                        </p>
                                    </div>
                                </a>

                                <a href="tel:+14437202000" class="group items-center rounded-2xl light-blue-linear 
                                    transition duration-300 p-4 hover:scale-[1.05] gap-4 flex">
                                    <div class="h-12 w-12 shrink-0 rounded-xl bg-white grid place-items-center">
                                        <img src='./assets/icons/phone.png' alt='Phone' />
                                    </div>

                                    <div class="leading-tight">
                                        <p class="md:text-lg text-base font-medium text-black">
                                            Call Now
                                        </p>

                                        <p class="text-sm text-black font-light">
                                            Dial <span>+1 443-720-2000</span>
                                        </p>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="w-full flex justify-end">
                    <button id="fabBtn" class="relative rounded-full linear-background pointer-events-auto
                        cursor-pointer hover:scale-[1.05] linear-bg transition-all duration-300
                        animate-[expertPulse_2s_infinite] h-15 w-15">
                        <span id="fabIcon" class="relative flex items-center justify-center">
                            <svg id="iconUser" class="h-9 w-9 text-white" viewBox="0 0 24 24" fill="none">
                                <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Z" stroke="currentColor" stroke-width="2" />
                                <path d="M4.5 20a7.5 7.5 0 0 1 15 0" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>

                            <svg id="iconX" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2"
                                class="hidden h-9 w-9 transition-all duration-300 ease-in-out text-white">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const toggleBtn = document.getElementById("menu-toggle");
        const mobileMenu = document.getElementById("mobile-menu");
        const hamburgerIcon = document.getElementById("hamburger-icon");
        const closeIcon = document.getElementById("close-icon");

        toggleBtn.addEventListener("click", () => {
            if (mobileMenu.classList.contains("hidden")) {
                mobileMenu.classList.remove("hidden");
                setTimeout(() => {
                    mobileMenu.classList.remove("right-[-100%]");
                    mobileMenu.classList.add("right-5");
                }, 10);

                hamburgerIcon.classList.remove("opacity-100", "rotate-0");
                hamburgerIcon.classList.add("opacity-0", "rotate-90");

                closeIcon.classList.remove("opacity-0", "rotate-90");
                closeIcon.classList.add("opacity-100", "rotate-0");
            } else {
                mobileMenu.classList.remove("right-5");
                mobileMenu.classList.add("right-[-100%]");
                setTimeout(() => {
                    mobileMenu.classList.add("hidden");
                }, 300);

                hamburgerIcon.classList.remove("opacity-0", "rotate-90");
                hamburgerIcon.classList.add("opacity-100", "rotate-0");

                closeIcon.classList.remove("opacity-100", "rotate-0");
                closeIcon.classList.add("opacity-0", "rotate-90");
            }
        })
    </script>

    <script>
        // Mobile menu accordions: one group open at a time, and the group holding the
        // current page opens on load so the user can see where they are.
        document.addEventListener("DOMContentLoaded", function() {
            const groups = Array.from(document.querySelectorAll("#mobile-menu .m-acc"));
            if (!groups.length) return;

            function setOpen(group, open) {
                group.classList.toggle("is-open", open);
                group.querySelector(".m-acc-trigger").setAttribute("aria-expanded", String(open));
            }

            groups.forEach(group => {
                group.querySelector(".m-acc-trigger").addEventListener("click", () => {
                    const willOpen = !group.classList.contains("is-open");
                    groups.forEach(other => setOpen(other, other === group && willOpen));
                });
            });

            const parts = window.location.pathname.split("/").filter(Boolean);
            const currentPage = parts.length === 0 || parts[parts.length - 1] === "src" ?
                "home" : parts[parts.length - 1];

            document.querySelectorAll("#mobile-menu .m-nav-link").forEach(link => {
                const href = link.getAttribute("href");
                if (!href || href === "#") return;

                const slug = href === "/" ? "home" : href.replace(/^\/+/, "").replace(/\/$/, "");
                if (slug !== currentPage) return;

                link.classList.add("is-current");

                const parentGroup = link.closest(".m-acc");
                if (parentGroup) setOpen(parentGroup, true);
            });
        });
    </script>

    <script>
        const lenis = new Lenis({
            autoRaf: true,
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const parts = window.location.pathname.split("/").filter(Boolean);
            const currentPage = parts.length === 0 || parts[parts.length - 1] === "src" ? "home" :
                parts[parts.length - 1];

            const navLinks = document.querySelectorAll(
                'header .lg\\:flex > a, header .group a'
            );

            navLinks.forEach(link => {
                const href = link.getAttribute("href");
                if (!href || href === "#") return;

                const slug = href === "/" ? "home" : href.replace(/^\/+/, "");

                if (slug === currentPage) {
                    link.classList.add("nav-active");

                    const parentGroup = link.closest(".group");
                    if (parentGroup) {
                        const trigger = parentGroup.querySelector(".nav-trigger");
                        const arrow = parentGroup.querySelector(".fa-angle-down");

                        if (trigger) {
                            trigger.classList.add("nav-active");
                        }

                        if (arrow) {
                            arrow.classList.add("rotate-180");
                        }
                    }
                }
            });
        });
    </script>

    <script>
        const fabBtn = document.getElementById("fabBtn");
        const panel = document.getElementById("expertPanel");
        const iconUser = document.getElementById("iconUser");
        const iconX = document.getElementById("iconX");

        let isOpen = false;

        function openPanel() {
            isOpen = true;
            iconUser.classList.add("hidden");
            iconX.classList.remove("hidden");
            panel.classList.remove("hidden");
        }

        function closePanel() {
            isOpen = false;

            iconX.classList.add("hidden");
            iconUser.classList.remove("hidden");
            setTimeout(() => {
                panel.classList.add("hidden");
            }, 230);
        }

        fabBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            isOpen ? closePanel() : openPanel();
        });

        document.addEventListener("click", (e) => {
            if (!isOpen) return;
            const clickedInside = panel.contains(e.target) || fabBtn.contains(e.target);
            if (!clickedInside) closePanel();
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && isOpen) closePanel();
        });
    </script>
</body>

</html>
