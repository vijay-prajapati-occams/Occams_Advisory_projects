<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/css/output.css">
    <title>
        <?php echo $title; ?>
    </title>
    <meta name="description" content=" <?php echo $meta; ?>" />
    <meta name="keywords" content="<?php echo $metakeyword; ?>">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script>

        function applyTheme() {
            const isDark = localStorage.getItem("theme") === "dark";
            document.documentElement.classList.toggle("dark", isDark);
            document.getElementById("themeToggle").innerText = isDark ? " ☀️" : "🌙";
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle("dark");
            localStorage.setItem("theme", isDark ? "dark" : "light");
            document.getElementById("themeToggle").innerText = isDark ? " ☀️" : " 🌙";
        }


        document.addEventListener("DOMContentLoaded", applyTheme);
    </script>
</head>

<body class="bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100 transition-all duration-300 background_image">



    <header
        class="container px-4 lg:px-8 mx-auto border border-[#EBEBEB] rounded-[3rem] py-3 mt-5 fixed top-0 left-0 right-0 z-50 bg-[rgba(255,255,255,0.11)] backdrop-blur-[23.4px]">
        <nav class="flex justify-between items-center">
            <!-- Logo Section -->
            <div class="main-logo">
                <a href="/" aria-label="Occams AI Home">
                    <img src="./assets/img/occams-digital-logo.png" alt="Occams AI Digital Agency Logo" width="150"
                        height="50" loading="eager" class="h-10 w-auto">
                </a>
            </div>

            <!-- Navigation Links (Desktop) -->
            <div class="nav-links hidden lg:flex">
                <ul class="flex space-x-6">
                    <li><a href="#" title="Home Page" class="hover:text-gray-600">Home</a></li>
                    <li><a href="#" title="Our Services" class="hover:text-gray-600">Services</a></li>
                    <li><a href="#" title="Our Portfolio" class="hover:text-gray-600">Portfolio</a></li>
                    <li><a href="#" title="Contact Us" class="hover:text-gray-600">Contact</a></li>
                    
                </ul>
               
            </div>

            <!-- CTA Section -->
            <div class="flex items-center space-x-4">
                
                <button id="themeToggle" onclick="toggleDarkMode()" class="p-2 rounded-full hover:bg-gray-100"
                    aria-label="Toggle Dark Mode">
                    🌙
                </button>
                <!-- <a href="#" class="signup-cta login-link px-4 py-2 rounded-md hover:bg-gray-100"
                    title="Login to Your Account">
                    Login
                </a> -->

              
                <button id="mobileMenuBtn" class="lg:hidden flex flex-col justify-between w-8 h-6 relative z-50"
                    aria-label="Toggle Menu">
                    <span class="block w-8 h-1 bg-black transition-transform duration-300 ease-in-out"></span>
                    <span class="block w-8 h-1 bg-black transition-opacity duration-300 ease-in-out"></span>
                    <span class="block w-8 h-1 bg-black transition-transform duration-300 ease-in-out"></span>
                </button>
            </div>
            <!-- <button id="mobileMenuBtn" class="lg:hidden flex flex-col justify-between w-8 h-6 relative z-50"
                    aria-label="Toggle Menu">
                    <span class="block w-8 h-1 bg-black transition-transform duration-300 ease-in-out"></span>
                    <span class="block w-8 h-1 bg-black transition-opacity duration-300 ease-in-out"></span>
                    <span class="block w-8 h-1 bg-black transition-transform duration-300 ease-in-out"></span>
                </button> -->
        </nav>

        <!-- Mobile Navigation Menu -->
        <div id="mobileMenu"
            class="hidden flex-col items-center absolute top-full left-0 w-full bg-white border border-gray-200 rounded-lg shadow-lg p-5 lg:hidden">
            <ul class="flex flex-col space-y-4 text-center">
                <li><a href="#" title="Home Page" class="hover:text-gray-600">Home</a></li>
                <li><a href="#" title="Our Services" class="hover:text-gray-600">Services</a></li>
                <li><a href="#" title="Our Portfolio" class="hover:text-gray-600">Portfolio</a></li>
                <li><a href="#" title="Contact Us" class="hover:text-gray-600">Contact</a></li>
            </ul>
        </div>
    </header>



    <script>
        const mobileMenuBtn = document.getElementById("mobileMenuBtn");
        const mobileMenu = document.getElementById("mobileMenu");
        const spans = mobileMenuBtn.querySelectorAll("span");

        mobileMenuBtn.addEventListener("click", function () {
            mobileMenu.classList.toggle("hidden");

            if (!mobileMenu.classList.contains("hidden")) {
                spans[0].classList.add("rotate-45", "translate-y-2");
                spans[1].classList.add("opacity-0");
                spans[2].classList.add("-rotate-45", "-translate-y-2");
            } else {
                spans[0].classList.remove("rotate-45", "translate-y-2");
                spans[1].classList.remove("opacity-0");
                spans[2].classList.remove("-rotate-45", "-translate-y-2");
            }
        });
    </script>

