<?php
$title = "Occams Digital";
include "header.php";
?>


<main>

    <section class="hero-section hero-bg ">

        <div class="container mx-auto px-4 lg:px-8 pt-[130px] ">
            <div class="grid">
                <h1 class="heading_1">Elevate Your</h1>
                <h2 class="large_heading text-[var(--primary)]">Market Presence</h2>
                <div class="mt-6">
                    <a href="#"
                        class="dark-cta cta-font inline-flex items-center gap-2 text-white bg-blue-600 px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Begin Your Transformation
                        <span>
                            <img src="./assets/img/cta-arrow.png" alt="Arrow Icon" class="">
                        </span>
                    </a>
                </div>
            </div>

        </div>

    </section>

    <div class="spacing"></div>


    <!-- form section  -->

    <section>

        <div class="container px-4 lg:px-0 mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-5 rounded-2xl overflow-hidden">
                <div class="form-video col-span-3 sm:col-span-3 md:col-span-3 relative w-full">
                    <!-- Background Video -->
                    <video autoplay loop muted playsinline class="relative w-full h-full object-cover">
                        <source src="./assets/video/form-video.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>

                    <!-- Overlay Content -->
                    <div class="absolute bottom-[36px] left-0 p-[0px_40px_20px_20px] lg:p-[0px_250px_20px_40px] w-full">
                        <h1 class="text-white heading_3">
                            Harness our elite digital marketing and design expertise to propel your brand into the
                            future.
                        </h1>
                    </div>
                </div>



                <div class="form-box  col-span-2 border-l-2 border-[var(--light-gray)] border-dotted bg-black p-[40px]">


                    <div class="form-inner-box">

                        <div class="form-heading mb-8">
                            <h1 class="heading_3 text-white">Partner with the Best</h1>
                            <p class="body-copy-1 text-white mb mt-5">Fill out the form to set up a consultation. Let’s
                                craft a
                                future where your brand leads and others follow.</p>
                        </div>


                        <form action="" class="od-form">
                            <div class="form-group">
                                <input type="text" name="name" placeholder="NAME" class="form-input">
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" placeholder="E-MAIL" class="form-input">
                            </div>
                            <div class="form-group">
                                <input type="tel" name="phone" placeholder="PHONE NUMBER" class="form-input">
                            </div>
                            <div class="form-group">
                                <input type="url" name="website" placeholder="WEBSITE URL" class="form-input">
                            </div>
                            <div class="form-group">
                                <input type="text" name="company_name" placeholder="COMPANY NAME" class="form-input">
                            </div>
                            <div class="mt-[40px]">
                                <a href="#"
                                    class="light-cta cta-font inline-flex items-center gap-2 text-whitepx-4 py-2 rounded-lg hover:bg-blue-700 transition bg-white">
                                    Begin Your Transformation
                                    <span>
                                        <img src="./assets/img/white-arrow.png" alt="Arrow Icon" class="">
                                    </span>
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="sessior-box absolute -left-[15px] bottom-[99px]">
                        <img src="./assets/img/sessor.svg" alt="">
                    </div>
                </div>


            </div>
        </div>

    </section>

    <!-- <div class="spacing"></div> -->

    <!-- orange line section  -->

    <section class="orange-background">
        <div class="container px-4  mx-auto">
            <div class="grid grid-cols-1">
                <div class="orange-line-head">
                    <h1 class="heading_3 pt-[45px] pr-[213px] pb-[29px] pl-[0px] sm:pt-[30px] sm:pr-[100px] sm:pb-[20px] sm:pl-[0px] ">Experience the pinnacle of digital excellence with Occams Digital</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- card section  -->

    <div class="spacing hidden lg:block"></div>

    <section class="card-section-background">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                <div class="first-card ">
                    <div class="relative">
                        <div class="text-right  text-[150px] horizontal-line"><span class="card-number">01</span></div>
                    </div>
                    <h1 class="heading_4 text-right pl-[430px]">Advanced Digital Marketing & Social Media</h1>
                    <p class="body-copy-1 text-right lg:pl-[360px] my-[20px]">Dominate your market with bespoke SEO,
                        PPC, and social media
                        campaigns
                        designed using
                        cutting-edge technology and data-driven insights.</p>
                    <img class="rounded-2xl" src="./assets/img/first-card.jpg" alt="card image">
                </div>


                <div class="second-card ">
                    <div class="relative">
                        <img class="rounded-2xl" src="./assets/img/second-card.jpg" alt="card image">
                        <div class="relative">
                            <div class="text-left  text-[150px]"><span
                                    class="card-number horizontal-line-right">02</span>
                            </div>
                        </div>

                    </div>
                    <h1 class="heading_4 text-left pr-[430px]">Elite Brand Identity & Design</h1>
                    <p class="body-copy-1 text-left lg:pr-[360px] my-[20px]">Create a lasting impression with a
                        luxurious brand identity crafted by top-tier designers who understand the nuances of prestige.
                    </p>
                </div>

                <div class="third-card ">
                    <div class="relative">
                        <div class="text-right  text-[150px]"><span class="card-number horizontal-line">03</span></div>

                    </div>
                    <h1 class="heading_4 text-right pl-[430px]">State-of-the-Art Web Design & Development</h1>
                    <p class="body-copy-1 text-right lg:pl-[360px] my-[20px]">Engage and convert your audience with an
                        exquisitely designed website that offers seamless user experiences across all devices.</p>
                    <!-- <img class="rounded-2xl" src="./assets/img/third-card.jpg" alt="card image"> -->
                    <!-- <div> -->
                    <!-- <video class="custom-video w-full aspect-[16/9] " src="./assets/video/card-video.mp4" autoplay muted loop></video> -->
                    <div class="relative w-full pb-[56.25%]"> <!-- 16:9 Aspect Ratio -->
                        <video class=" top-0 left-0 w-full h-full" src="./assets/video/card-video.mp4" autoplay
                            muted loop></video>
                    </div>

                    <!-- </div> -->
                    <a href="#" class="underline hidden lg:block ">View All</a>
                </div>

                <div class="fourth-card ">
                    <div class="relative">
                        <img class="rounded-2xl" src="./assets/img/third-card.jpg" alt="card image">
                        <a href="#" class="underline lg:hidden ">View All</a>
                        <div class="relative">
                            <div class="text-left  text-[150px]"><span
                                    class="card-number horizontal-line-right">04</span>
                            </div>
                        </div>

                    </div>
                    <h1 class="heading_4 text-left pr-[430px]">Innovative Motion Graphics & Media </h1>
                    <p class="body-copy-1 text-left lg:pr-[360px] my-[20px]">Tell your brand’s story through stunning
                        motion graphics and high-end video production that captivates and inspires.</p>
                </div>



            </div>
        </div>
    </section>

    <!-- <div class="spacing"></div> -->

    <!-- Imagine the Possibilities  section  -->

    <section class="possibility-section">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 py-10">
                <div class="flex items-center">

                    <h1 class="heading_2 pr-[50px] border-r-4 border-black">Imagine the <br> Possibilities </h1>
                    <p class="heading_4 pl-[50px]">Explore how Occams Digital can <br> transform businesses with <br>
                        strategic
                        foresight:</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div>
                    <img class="rounded-2xl" src="./assets/img/tech-image.jpg" alt="tech image">
                    <p class="body-copy-1">A local retailer expands its reach with our tailored SEO and SEM strategies,
                        seeing a 50%
                        increase in online traffic and sales.</p>
                </div>
                <div>
                    <img class="rounded-2xl" src="./assets/img/computer-image.jpg" alt="tech image">
                    <p class="body-copy-1">A local retailer expands its reach with our tailored SEO and SEM strategies,
                        seeing a 50%
                        increase in online traffic and sales.</p>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>
    <div class="spacing"></div>

    <!-- last section -->

    <section>
        <div class="container mx-auto px-4 lg:px-0 consultation-section">
            <div class="grid grid-cols-1">
                <div class="text-white py-[30px] px-[50px]">
                    <h1 class="heading_2 lg:pr-[530px]">Are You Ready to Redefine Your Brand?</h1>
                    <div class="mt-6">
                        <a style="background-color: var(--primary);" href="#"
                            class="dark-cta cta-font inline-flex items-center gap-2 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            Begin Your Transformation
                            <span>
                                <img src="./assets/img/cta-arrow.png" alt="Arrow Icon" class="">
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>


</main>

<div class="spacing"></div>





<?php
include "footer.php"
    ?>