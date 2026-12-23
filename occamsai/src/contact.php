<?php $title = "Occams | Ai";
$meta = "Occams | Ai";
$metakeyword = "";
include "header.php";
?>

<!-- Hero Section   -->
<section class="hero-background lg:bg-center bg-right sm:px-10 px-5 lg:mt-25 mt-20 h-[72vh] flex items-center">
    <div class="container mx-auto py-45">
        <h1 class="lg:text-[56px] sm:text-4xl text-2xl font-bold text-white text-center">
            Contact Occams AI
        </h1>

        <p class='lg:text-[24px] md:text-xl text-lg text-white font-normal text-center pt-3'>
            Get answers to your questions about anything Occams AI
        </p>
    </div>
</section>

<!-- Send Us A Message Section -->
<section class="sm:px-10 px-5 pt-12.5">
    <div class="container mx-auto">
        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-2">
            Send Us A Message
        </h1>

        <hr class="border border-[#bbbbbb45] md:mt-8 mt-5" />

        <form id="contactForm" method="POST" action="/contact-handler.php" class="md:max-w-7xl mx-auto md:mt-8 mt-5">
            <div class="grid grid-cols-1 md:grid-cols-2 md:gap-6 gap-5">
                <div>
                    <label class="block text-base font-normal text-black mb-1.5">
                        First Name <span class="text-red-600">*</span>
                    </label>

                    <input name="first_name" placeholder="Enter First Name" required class="w-full h-15 text-base 
                        rounded-lg border text-[#828383] outline-none border-[#828383] bg-white px-4 focus:ring-3
                        transition-all duration-200 focus:border-[#F99D3C] focus:ring-[#F99D3C]/30">
                </div>

                <div>
                    <label class="block text-base font-normal text-black mb-1.5">
                        Last Name <span class="text-red-600">*</span>
                    </label>

                    <input name="last_name" placeholder="Enter Last Name" required class="w-full h-15 text-base border
                        px-4 text-[#828383] outline-none border-[#828383] bg-white focus:ring-[#F99D3C]/30
                        focus:ring-3 focus:border-[#F99D3C] rounded-lg transition-all duration-200">
                </div>

                <div>
                    <label class="block text-base font-normal text-black mb-1.5">
                        Company Name <span class="text-red-600">*</span>
                    </label>

                    <input name="company_name" placeholder="Enter Company Name" required class="w-full h-15 text-base
                        rounded-lg border text-[#828383] border-[#828383] bg-white focus:border-[#F99D3C]
                        px-4 outline-none focus:ring-3 focus:ring-[#F99D3C]/30 transition-all duration-200">
                </div>

                <div>
                    <label class="block text-base font-normal text-black mb-1.5">
                        URL / Website <span class="text-red-600">*</span>
                    </label>

                    <input name="website" type="url" placeholder="https://www.example.com/" required class="w-full h-15
                        rounded-lg border text-[#828383] outline-none border-[#828383] bg-white px-4 focus:ring-3
                        transition-all focus:border-[#F99D3C] focus:ring-[#F99D3C]/30 text-base duration-200">
                </div>

                <div>
                    <label class="block text-base font-normal text-black mb-1.5">
                        Email<span class="text-red-600">*</span>
                    </label>

                    <input name="email" type="email" placeholder="abc@example.com" required class="w-full h-15 text-base 
                        rounded-lg border text-[#828383] outline-none border-[#828383] bg-white px-4 focus:ring-3
                        transition-all duration-200 focus:border-[#F99D3C] focus:ring-[#F99D3C]/30">
                </div>

                <div>
                    <label class="block text-base font-normal text-black mb-1.5">
                        Phone Number <span class="text-red-600">*</span>
                    </label>

                    <input name="phone" type="tel" inputmode="numeric" maxlength="12" placeholder="+1-XXX-XXX-XXXX"
                        required oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)" class="w-full h-15 
                        text-base rounded-lg border text-[#828383] outline-none border-[#828383] bg-white px-4 
                        focus:ring-3 focus:border-[#F99D3C] focus:ring-[#F99D3C]/30 transition-all duration-200 
                        appearance-none">
                </div>
            </div>

            <div class="md:mt-5 mt-4">
                <label class="block text-base font-normal text-black mb-1.5">
                    How Can We Help?
                </label>

                <textarea required id="helpTextarea" name="help" placeholder="Leave us a messages.." class="w-full min-h-28 
                    text-base rounded-lg px-4 py-3 text-[#828383] outline-none border border-[#828383] bg-white
                    focus:ring-3 transition-all duration-200 focus:border-[#F99D3C] focus:ring-[#F99D3C]/30"
                    maxlength="500"></textarea>

                <span id="charCount" class="text-base font-normal text-[#828383]">
                    0/500 Characters
                </span>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 md:gap-6 gap-5">
                <div class="relative md:mt-4.5 mt-3.5">
                    <label class="block text-base font-normal text-black mb-1.5">
                        How Did You Hear About Us? <span class="text-red-600">*</span>
                    </label>

                    <select id="hearSelect" name="hear_about" required class="w-full h-15 rounded-lg border
                        px-4 pr-14 border-[#828383] bg-white text-[#828383] text-base outline-none 
                        appearance-none focus:ring-3 focus:ring-[#F99D3C]/30 focus:border-[#F99D3C] transition-all
                        duration-200">
                        <option value="" disabled selected>Select An Option</option>
                        <option value="social_media">Social Media (LinkedIn, FB, etc)</option>
                        <option value="search_engine">Search Engine (Google, Bing, etc)</option>
                        <option value="friend">Friend or Relative</option>
                        <option value="news">News Publication</option>
                    </select>

                    <i id="selectArrow" class="fa-solid fa-chevron-down pointer-events-none absolute right-5
                        top-1/2 -translate-y-1/6 text-[#828383] transition-transform duration-300">
                    </i>
                </div>

                <div class="lg:mt-5">
                    <p class="block text-base font-normal text-black mb-2">
                        Who Requires This Service? <span class="text-red-600">*</span>
                    </p>

                    <div class="flex sm:items-center items-start sm:flex-row flex-col gap-4 lg:h-15">
                        <label class="flex items-center gap-2.5 text-base text-black">
                            <input type="radio" name="requires_service" value="business" required class="w-5 h-5
                            accent-[#F06B25]"> A business
                        </label>

                        <label class="flex items-center gap-2.5 text-base text-black">
                            <input type="radio" name="requires_service" value="individual" class="w-5 h-5 
                            accent-[#F06B25]"> An Individual or a family
                        </label>
                    </div>
                </div>
            </div>

            <div class="md:mt-7 mt-5">
                <p class="block text-base font-normal text-black mb-2">
                    Terms Of Service <span class="text-red-600">*</span>
                </p>

                <div class="inline-flex  flex-col gap-2.5">
                    <label class="flex sm:items-center items-start gap-2.5 text-base text-[#474747]">
                        <input type="checkbox" name="agree_terms" required class="w-5 h-5 sm:mt-0 mt-1 
                            shrink-0 accent-[#F06B25]">
                        <span>
                            By checking this, you agree to our
                             <a href="https://www.iubenda.com/privacy-policy/26305627" title="Privacy Policy"
                            class="iubenda-white iubenda-noiframe iubenda-embed iubenda-noiframe">
                            Privacy Policy
                        </a>

                        <script
                            type="text/javascript">(function (w, d) { var loader = function () { var s = d.createElement("script"), tag = d.getElementsByTagName("script")[0]; s.src = "https://cdn.iubenda.com/iubenda.js"; tag.parentNode.insertBefore(s, tag); }; if (w.addEventListener) { w.addEventListener("load", loader, false); } else if (w.attachEvent) { w.attachEvent("onload", loader); } else { w.onload = loader; } })(window, document);</script>
                        & <span class="mr-px"></span>
                        <a href="https://www.iubenda.com/privacy-policy/26305627/cookie-policy" title="Cookie Policy"
                            class="iubenda-white iubenda-noiframe iubenda-embed iubenda-noiframe">
                            Cookie Policy
                        </a>

                        <script
                            type="text/javascript">(function (w, d) { var loader = function () { var s = d.createElement("script"), tag = d.getElementsByTagName("script")[0]; s.src = "https://cdn.iubenda.com/iubenda.js"; tag.parentNode.insertBefore(s, tag); }; if (w.addEventListener) { w.addEventListener("load", loader, false); } else if (w.attachEvent) { w.attachEvent("onload", loader); } else { w.onload = loader; } })(window, document);</script>

                        </span>
                    </label>

                    <label class="flex sm:items-center items-start gap-2.5 text-base text-[#474747]">
                        <input type="checkbox" name="receive_info" class="w-5 h-5 sm:mt-0 mt-1 
                            shrink-0 accent-[#F06B25]">
                        Receive future information regarding small businesses
                    </label>
                </div>
            </div>

            <button type="submit" class="rounded-[5px] h-12 flex items-center font-medium cursor-pointer
                px-10 bg-[#F06B25] text-white justify-center shadow-primary text-base hover:shadow-primary 
                transition-transform duration-300 hover:scale-[1.05] linear-bg mt-7">
                Submit
            </button>
        </form>
    </div>
</section>

<div class="spacing"></div>

<!-- Location Global Presence Section -->
<section class="sm:px-10 px-5">
    <div class="container mx-auto">
        <img src='./assets/images/world-reach.png' class="-mb-1 w-full" alt='World Reach'>
    </div>
</section>

<section style="background-image: url('./assets/images/WorldReach_BG.png')"
    class="bg-cover bg-center sm:px-10 px-5 lg:pb-45">
    <div class='container mx-auto py-12.5'>
        <img src='./assets/icons/diamond_gradient.svg' class='lg:h-9 h-8' alt='Diamond Gradient'>

        <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black mt-2">
            Location Global Presence
        </h1>

        <hr class="border border-[#bbbbbb45] md:mt-8 mt-5" />
    </div>
</section>

<section class="sm:px-10 px-5 -mt-57.5">
    <div class='container mx-auto'>
        <div class="relative light-blue-linear-secondary h-auto lg:p-12.5 sm:p-10 p-8">
            <img src="./assets/images/products.png" alt="Products" class="absolute right-3 top-0 md:w-auto w-48">

            <div class="relative z-10">
                <div class="flex md:flex-row flex-col lg:gap-8 gap-5">
                    <h1 class="lg:text-[26px] text-2xl font-bold text-black">
                        Locations
                    </h1>

                    <p class='lg:text-[24px] md:text-xl text-lg text-black font-light'>
                        Software built on clear logic, transparent reasoning, and measurable outcomes. Each product
                        addresses patterns that repeat across industries.
                    </p>
                </div>

                <div class="mt-8 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <div class="md:rounded-[30px] rounded-3xl bg-white px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col gap-4">

                        <div class="flex sm:flex-row flex-col justify-between gap-4">
                            <div class="inline-block sm:order-0 order-1">
                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-light text-black">
                                    USA
                                </h1>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black">
                                    Florida
                                </h1>
                            </div>

                            <img src="./assets/images/florida-location.svg" alt="Florida Location"
                                class="md:w-auto w-20 sm:order-1 order-0">
                        </div>

                        <p class='lg:text-lg sm:text-base text-[15px] text-[#474747] font-normal max-w-70'>
                            2170 Main St, Ste. 203, Sarasota, FL 34237
                        </p>

                        <a href='#' class="h-12.5 w-12.5 rounded-[5px] bg-[#F06B21] flex items-center justify-center
                            shrink-0 shadow-primary hover:scale-[1.05] hover:shadow-primary transition-transform  
                            duration-300 linear-bg">
                            <img src="./assets/icons/arrow-home.svg" alt="Arrow" class="md:mt-0 mt-1">
                        </a>
                    </div>

                    <div class="md:rounded-[30px] rounded-3xl bg-white px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col gap-4">

                        <div class="flex sm:flex-row flex-col justify-between gap-4">
                            <div class="inline-block sm:order-0 order-1">
                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-light text-black">
                                    India
                                </h1>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black">
                                    Mumbai
                                </h1>
                            </div>

                            <img src="./assets/images/mumbai-location.svg" alt="Mumbai Location"
                                class="md:w-auto w-20 sm:order-1 order-0">
                        </div>

                        <p class='lg:text-lg sm:text-base text-[15px] text-[#474747] font-normal max-w-70'>
                            2A 4040, Oberoi Garden Estates, Chandivali Farm Road, Andheri East, Mumbai 400072
                        </p>

                        <a href='#' class="h-12.5 w-12.5 rounded-[5px] bg-[#F06B21] flex items-center justify-center
                            shrink-0 shadow-primary hover:scale-[1.05] hover:shadow-primary transition-transform
                            duration-300 linear-bg">
                            <img src="./assets/icons/arrow-home.svg" alt="Arrow" class="md:mt-0 mt-1">
                        </a>
                    </div>

                    <div class="md:rounded-[30px] rounded-3xl bg-white px-6 xl:px-10 lg:py-10 py-6 border-b-[3px]
                        shadow-secondary border-b-[#0788BE] flex justify-between flex-col gap-4">

                        <div class="flex sm:flex-row flex-col justify-between gap-4">
                            <div class="inline-block sm:order-0 order-1">
                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-light text-black">
                                    India
                                </h1>

                                <h1 class="lg:text-4xl sm:text-3xl text-2xl font-bold text-black">
                                    Delhi
                                </h1>
                            </div>

                            <img src="./assets/images/delhi-location.svg" alt="Delhi Location"
                                class="md:w-auto w-20 sm:order-1 order-0">
                        </div>

                        <p class='lg:text-lg sm:text-base text-[15px] text-[#474747] font-normal max-w-70'>
                            A-41, Mathura Rd, Block B, Mohan Cooperative Industrial Estate, Saidabad, New Delhi,
                            Delhi 110044
                        </p>

                        <a href='#' class="h-12.5 w-12.5 rounded-[5px] bg-[#F06B21] flex items-center justify-center
                            shrink-0 shadow-primary hover:scale-[1.05] hover:shadow-primary transition-transform
                            duration-300 linear-bg">
                            <img src="./assets/icons/arrow-home.svg" alt="Arrow" class="md:mt-0 mt-1">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include 'footer.php';
?>

<script>
    document.getElementById('contactForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const form = this;
        const formData = new FormData(form);

        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerText = 'Sending...';

        fetch(form.action, {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Message Sent!',
                        text: data.message || 'We will contact you soon.',
                        confirmButtonColor: '#F99D3C'
                    });

                    form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: data.message || 'Something went wrong.',
                        confirmButtonColor: '#F99D3C'
                    });
                }
            })
            .catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Server Error',
                    text: 'Please try again later.',
                    confirmButtonColor: '#F99D3C'
                });
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerText = 'Submit';
            });
    });
</script>

<script>
    const radios = document.querySelectorAll('input[name="requires_service"]');
    const businessField = document.getElementById('businessField');
    const individualField = document.getElementById('individualField');

    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.value === 'business') {
                businessField.classList.remove('hidden');
                individualField.classList.add('hidden');
            } else {
                individualField.classList.remove('hidden');
                businessField.classList.add('hidden');
            }
        });
    });
</script>

<script>
    const textarea = document.getElementById("helpTextarea");
    const counter = document.getElementById("charCount");
    const maxLength = 500;

    textarea.addEventListener("input", () => {
        const used = textarea.value.length;
        counter.textContent = `${used}/${maxLength} Characters`;
    });
</script>

<style>
    .hero-background {
        background-image: url('./assets/images/contact-page-banner.webp');
        background-size: cover;
        background-repeat: no-repeat;
    }

    .spacing {
        padding: 50px 0px;
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
    }
</style>