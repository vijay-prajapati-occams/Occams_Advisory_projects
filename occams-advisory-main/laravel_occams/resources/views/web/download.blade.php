@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    {{-- transparent menu  css --}}

<style>
        .download-page-banner {
            background: url("https://occamsadvisory.com/blog/wp-content/uploads/2025/01/download-banner.webp");
            background-position: center;
            background-size: cover;
        }

        .brochures-box {
            row-gap: 20px;
        }
        .brochures-box h1{
            color: #000;
        }
    </style>
@endpush

@section('content')

    <section class="download-page-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 banner-title-box">
                    <h1 class="heading-2">Download</h1>
                </div>
            </div>
        </div>
    </section>



<div class="spacing"></div>
    <div class="spacing"></div>

    <section class="section" id="brochures">

        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <h1 class="heading-3 text-center">
                        <span class="new-color">Brochures</span>
                    </h1>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row brochures-box">

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Business Services & Growth
                            Incubation (BSGI)</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Financial Technology & Payment Solutions (FTPS)</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Capital Markets & Investment Banking (CMIB)</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Employee Retention Credit <br> (ERC)</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Research & Development <br> (R&D)</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Self-Employed Tax Credit <br> (SETC)</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>




            </div>
        </div>
    </section>


    <div class="spacing"></div>

    <section class="section" id="media-kit">

        <div class="container">
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <h1 class="heading-3 text-center">
                        <span class="new-color">Media Kit</span>
                    </h1>
                </div>
            </div>
        </div>


        <div class="container">
            <div class="row brochures-box">
                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">OCCAMS Main Logo</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>


                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">PPT Template</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 col-xs-12 col-sm-12">
                    <div class="leader-catg-card">
                        <h1 class="subheadline_medium">Font & Colour Codes</h1>

                        <p class="body-text-1">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Perferendis quam
                            harum sunt laboriosam
                            voluptate aspernatur fugiat quaerat suscipit temporibus laborum.</p>

                        <div>
                            <a href="#" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Download Now<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>




    </section>

    <div class="spacing"></div>
    <div class="spacing"></div>




@stop

@push('bottom_script')
    {{-- sticky sub navbar  --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tab = document.querySelector('.service-lp-tab');
            const tabOffSetTop = tab.offsetTop;

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > tabOffSetTop) {
                    tab.classList.add('sticky')
                } else {
                    tab.classList.remove('sticky')
                }
            });
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const currentUrl = encodeURIComponent(window.location.href); // Get and encode the current URL
            const facebookShareUrl = `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`;
            const twitterShareUrl = `https://twitter.com/intent/tweet?url=${currentUrl}&text=Check+out+this+page!`;
            const linkedinShareUrl =
                `https://www.linkedin.com/shareArticle?mini=true&url=${currentUrl}&title=Check+this+out!&summary=Found+this+amazing+page!`;

            document.querySelector('.facebook').href = facebookShareUrl;
            document.querySelector('.twitter').href = twitterShareUrl;
            document.querySelector('.linkedin').href = linkedinShareUrl;
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('.tab-btn');
            const sections = document.querySelectorAll('.section');

            // Add smooth scrolling on tab click
            buttons.forEach(button => {
                button.addEventListener('click', (event) => {
                    event.preventDefault();
                    const targetId = button.getAttribute('href');
                    const targetSection = document.querySelector(targetId);

                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 250, // Adjust if necessary
                            behavior: 'smooth'
                        });

                        buttons.forEach(btn => btn.classList.remove('service-active'));
                        button.classList.add('service-active');
                    }
                });
            });

            // Add active class based on section visibility
            window.addEventListener('scroll', () => {
                let currentSection = '';

                sections.forEach(section => {
                    const sectionTop = section.getBoundingClientRect().top + window.pageYOffset;
                    const sectionBottom = sectionTop + section.offsetHeight;

                    // Calculate viewport center
                    const viewportCenter = window.innerHeight / 2 + window.pageYOffset;

                    // Check if the viewport center is within the section
                    if (viewportCenter >= sectionTop && viewportCenter <= sectionBottom) {
                        currentSection = section.getAttribute('id');
                    }
                });

                buttons.forEach(button => {
                    button.classList.remove('service-active');
                    if (button.getAttribute('href') === `#${currentSection}`) {
                        button.classList.add('service-active');
                    }
                });
            });
        });
    </script>
@endpush
