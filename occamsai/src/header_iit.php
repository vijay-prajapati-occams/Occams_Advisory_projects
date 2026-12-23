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
        @media (max-width: 1025px) {
            .header-desktop-nav {
                display: none !important;
            }

            .header-hamburger {
                display: flex !important;
            }
        }

        @media (min-width: 1026px) {
            .header-desktop-nav {
                display: flex !important;
            }

            .header-hamburger {
                display: none !important;
            }
        }
    </style>
</head>

<body class="overflow-x-hidden">
    <?php if (empty($hideMainHeader)): ?>
        <header class="fixed top-0 left-0 right-0 z-40 w-full sm:px-10 px-5">
            <div class='container mx-auto flex justify-between lg:h-28 h-25 w-full items-center'>
                <a id="logo-wrapper" href="/" class="inline-block my-auto">
                    <img id="logo" class="max-w-max" alt="Occams Ai"
                        src="<?= isset($logo) && $logo ? $logo : './assets/iit/occams-ai-iit.svg'; ?>"
                        data-default="<?= isset($logo) && $logo ? $logo : './assets/iit/occams-ai-iit.svg'; ?>">
                </a>

                <a href='#' class="flex linear-bg rounded-[5px] sm:text-base sm:h-12 items-center sm:font-medium
                    text-xs justify-center text-white bg-[#F06B25] shadow-primary sm:px-5 hover:text-white!
                    hover:shadow-primary transition-transform duration-300 hover:scale-[1.05] px-3 h-9">
                    Platinum Sponsor
                </a>
            </div>
        </header>
    <?php endif; ?>

    <section class="fixed bottom-10 w-full right-0 z-50">
        <div class="sm:px-10 px-5">
            <div id="expertPanel" class="sm:px-10 px-5 hidden absolute w-full right-0 bottom-20">
                <div class='flex justify-end'>
                    <div class="rounded-[26px] w-[320px] bg-white shadow-lg p-6">
                        <h4 class='lg:text-[22px] md:text-lg text-base text-black font-semibold'>
                            Speak to an Expert
                        </h4>

                        <p class="text-base text-[#ADADAD]">Choose how you'd like to connect</p>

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
                <button id="fabBtn" class="relative rounded-full linear-background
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
    </section>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const lenis = new Lenis({
            autoRaf: true,
        });
    </script>

    <script>
        const logo = document.getElementById("logo");
        const logoWrapper = document.getElementById("logo-wrapper");

        const DEFAULT_LOGO = logo.dataset.default;
        const DARK_LOGO = "./assets/images/occams-ai.svg";

        window.addEventListener("scroll", () => {
            if (window.scrollY > 80) {
                logoWrapper.classList.add(
                    "bg-white", "transition-all", "duration-300", "md:pt-3", "md:pb-3.5", "shadow-lg",
                    "border", "border-[#E3E3E3]", "px-4", "md:px-5", "pt-2", "pb-3", "rounded-full",
                );
                logo.classList.add("lg:h-12", "sm:h-10", "h-6.25");
                logo.classList.remove("lg:h-12", "h-10");
                logoWrapper.classList.remove("bg-transparent");
                logo.src = DARK_LOGO;
            } else {
                logoWrapper.classList.remove(
                    "bg-white", "transition-all", "duration-300", "md:pt-3", "md:pb-3.5", "shadow-lg",
                    "border", "border-[#E3E3E3]", "px-4", "md:px-5", "pt-3", "pb-3.5", "rounded-full",
                );
                logo.classList.remove("lg:h-12", "sm:h-10", "h-6.25");
                logo.classList.add("lg:h-12", "sm:h-10", "h-6.25");
                logoWrapper.classList.add("bg-transparent");
                logo.src = DEFAULT_LOGO;
            }
        });

        window.dispatchEvent(new Event("scroll"));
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