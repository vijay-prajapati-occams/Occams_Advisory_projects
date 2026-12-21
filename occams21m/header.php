<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="./assets/images/fevicon.svg" type="image/x-icon">
    <link href="./assets/css/output.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <!-- fontawsome cdn   -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Occams | 21M</title>
</head>

<body class="overflow-x-hidden">



    <header class="absolute fixed top-0 left-0 right-0 z-40 w-full py-[39px] px-4">
        <div class='container mx-auto flex justify-between items-center px-4'>
            <div
                class="flex items-center  px-8 py-5 rounded-[50px] bg-[#FFFFFF1A] backdrop-blur-[12px] shadow-md border border-white">
                <img src="./assets/images/Occams21M.svg" alt="Occams21M">
            </div>

            <nav class="hidden lg:block shadow-white">
                <ul class="flex gap-[50px] bg-[#FFFFFF1A] backdrop-blur-[12px] px-8 py-5 
                    rounded-[50px] border border-white shadow-md ">
                    <li><a href="#about" class="navlink  text-black navigation-font ">About</a></li>
                    <li><a href="#service" class="navlink  text-black navigation-font ">Services</a></li>
                    <li><a href="#thesis" class="navlink  text-black navigation-font ">Thesis</a></li>
                    <li><a href="#contact" class="navlink  text-black navigation-font ">Contact Us</a></li>
                </ul>
            </nav>

            <button id="menu-toggle" class="lg:hidden flex items-center justify-center md:px-[40px] px-4 py-5 
              rounded-[50px] bg-[#FFFFFF1A] shadow-md backdrop-blur-[12px] cursor-pointer border border-white">
                <img class="w-[90%] md:w-[100%] id="hamburger-icon" src="./assets/images/toggle.png" alt="toggle">

                <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2"
                    class="absolute w-10 h-10 text-black transition-all duration-300 ease-in-out opacity-0 rotate-90">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div id="mobile-menu" class="hidden absolute top-[130px] right-[-100%] w-[80%] md:w-1/2 bg-white 
              rounded-[30px] shadow-lg p-6 z-50 transition-all duration-300 ease-in-out">
                <ul class="flex flex-col gap-5">
                    <li><a href="#about" class=" text-black navigation-font">About</a></li>
                    <li><a href="#service" class=" text-black navigation-font">Services</a></li>
                    <li><a href="#thesis" class=" text-black navigation-font">Thesis</a></li>
                    <li><a href="#contact" class=" text-black navigation-font">Contact Us</a></li>
                </ul>
            </div>
    </header>

    <!-- Go To Top Button -->
    <button id="backToTop" class="hidden fixed bottom-6 right-6 z-50 rounded-full bg-black text-white p-3 shadow-lg transition
         hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-black cursor-pointer">
        ↑
    </button>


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
        const btn = document.getElementById("backToTop");

        // Show/hide button
        window.addEventListener("scroll", () => {
            if (window.scrollY > 300) {
                btn.classList.remove("hidden");
            } else {
                btn.classList.add("hidden");
            }
        });

        // Smooth scroll to top
        btn.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: "smooth" });
        });
    </script>


</body>

</html>