@push('top_css')
    <style>
        .footer-icon-box a,
        .footer-icon-box a:hover,
        .footer-icon-box a:focus,
        .footer-icon-box a:active,
        .footer-icon-box i,
        .footer-icon-box i:hover,
        .footer-icon-box i:focus,
        .footer-icon-box i:active {
            background: transparent !important;
            box-shadow: none !important;
            border: 0 !important;
        }
    </style>
@endpush

{{-- footer new  --}}



<div class="footer">
    <footer class="">
        <div class="container footer-space  mobile_display_none">
            <div class="row justify-content-between align-items-start">

                {{-- Col 1: Logo + Address + Social --}}
                <div class="col-lg-3 col-md-6 mobile_footer_col">
                    <div class="footer-oa-logo">
                        <img class="footer-logo-oa"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg"
                            height="45px" alt="Occams Advisory">
                    </div>



                    <h4 class="title subheadline_medium">Connect With Us</h4>
                    <div class="textwidget footer-icon-box custom-html-widget pt-1 p_b_m">
                        <a href="https://twitter.com/occamsadvisory" target="_blank"><i class="fa-brands fa-x-twitter footer_icon_color"></i></a>
                        <a href="https://www.facebook.com/occamsadvisory" target="_blank"><i class="fa-brands fa-facebook footer_icon_color"></i></a>
                        <a href="https://www.linkedin.com/company/2558181" target="_blank"><i class="fa-brands fa-linkedin footer_icon_color"></i></a>
                         <a href="https://www.youtube.com/@occams_advisory" target="_blank"><i class="fa-brands fa-youtube footer_icon_color"></i></a>
                        <a href="https://www.tiktok.com/@occamsadvisory" target="_blank"><i class="fa-brands fa-tiktok footer_icon_color"></i></a>
                        <a href="https://www.reddit.com/user/occamsadvisory/" target="_blank"><i class="fa-brands fa-reddit footer_icon_color"></i></a>
                    </div>
                </div>

                {{-- Col 2: Company --}}
                <div class="col-lg-2 col-md-6 mobile_footer_col">
                    <h4 class="title subheadline_medium">Company</h4>
                    <ul class="menu sub_menu_footer">
                        <li><a class="body-text" href="{{ url('who-we-are') }}">Who We Are</a></li>
                        <li><a class="body-text" href="{{ url('how-we-work') }}">How We Work</a></li>
                        <li><a class="body-text" href="{{ url('partner-with-occams') }}">Partner with Occams</a></li>
                        <li><a class="body-text" href="{{ url('career') }}">Career</a></li>
                        <li><a class="body-text" href="{{ url('operating-subscription') }}">Occams OS</a></li>
                        <li><a class="body-text" href="{{ url('industries') }}">Industries</a></li>
                    </ul>
                </div>

                {{-- Col 3: Capabilities --}}
                <div class="col-lg-3 col-md-6 mobile_footer_col">
                    <h4 class="title subheadline_medium">Capabilities</h4>
                    <ul class="menu sub_menu_footer">
                        <li><a class="body-text" href="{{ url('capabilities/strategy-&-advisory') }}">Strategy &amp; Advisory</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/foundation-&-operations') }}">Foundation &amp; Operations</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/capital-markets-&-investment-banking') }}">Capital Markets &amp; Investment Banking</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/taxstrategy-&-specialty-credits') }}">Tax Strategy &amp; Specialty Credits</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/payments-&-financial-technology') }}">Payments &amp; Financial Technology</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/brand-digital-&-growth') }}">Brand, Digital &amp; Growth</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/applied-intelligence') }}">Applied Intelligence</a></li>
                        <li><a class="body-text" href="{{ url('capabilities/bitcoin-native-capital') }}">Bitcoin-Native Capital</a></li>
                    </ul>
                </div>

                {{-- Col 4: Insights --}}
                <div class="col-lg-2 col-md-6 mobile_footer_col">
                    <h4 class="title subheadline_medium">Insights</h4>
                    <ul class="menu sub_menu_footer">
                        <li><a class="body-text" href="https://www.occamsadvisory.com/blog/">Blogs</a></li>
                        <li><a class="body-text" href="{{ url('podcasts') }}">Podcast</a></li>
                        <li><a class="body-text" href="{{ url('events') }}">Events</a></li>
                        <li><a class="body-text" href="{{ url('case-studies') }}">Case Studies</a></li>
                        <li><a class="body-text" href="{{ url('awards') }}">Awards &amp; Recognitions</a></li>
                        <li><a class="body-text" href="#">Media Mentions</a></li>
                        <li><a class="body-text" href="{{ url('testimonials') }}">Testimonials</a></li>
                        <li><a class="body-text" href="https://occamsadvisory.com/blog/press-release/">Press Release</a></li>
                    </ul>
                </div>

            </div>
        </div>
        <div class="mobile_display_block">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="col-lg-3 mobile_footer_col">
                            <div class="footer-oa-logo">
                                <img class="footer-logo-oa"
                                    src="https://occamsadvisory.com/wp-content/uploads/2023/09/Occams_Logo_SVG.svg"
                                    height="45px" alt="Occams Advisory">
                            </div>

                            <div class="spacing-footer-row"></div>

                            <h4 class="title">Connect With Us</h4>
                            <div class="textwidget footer-icon-box custom-html-widget pt-1 p_b_m">
                                <a href="https://twitter.com/occamsadvisory" target="_blank"><i class="fa-brands fa-x-twitter footer_icon_color"></i></a>
                                <a href="https://www.facebook.com/occamsadvisory" target="_blank"><i class="fa-brands fa-facebook footer_icon_color"></i></a>
                                <a href="https://www.linkedin.com/company/2558181" target="_blank"><i class="fa-brands fa-linkedin footer_icon_color"></i></a>
                                 <a href="https://www.youtube.com/@occams_advisory" target="_blank"><i class="fa-brands fa-youtube footer_icon_color"></i></a>
                                <a href="https://www.tiktok.com/@occamsadvisory" target="_blank"><i class="fa-brands fa-tiktok footer_icon_color"></i></a>
                                <a href="https://www.reddit.com/user/occamsadvisory/" target="_blank"><i class="fa-brands fa-reddit footer_icon_color"></i></a>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="spacing"></div>

        <div class="container footer_copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div id="footer-info">© <script>document.write(new Date().getFullYear());</script> Occams Advisory. All Rights Reserved. Occams Advisory provides
                            independent
                            corporate services. All other trademarks, company names, product names and brand names
                            are the property of
                            their respective owners. For further details refer
                            <a href="https://www.iubenda.com/privacy-policy/89600218"
                                class="iubenda-white iubenda-noiframe iubenda-embed iubenda-noiframe "
                                title="Privacy Policy ">Privacy Policy</a>
                            <script type="text/javascript">
                                (function(w, d) {
                                    var loader = function() {
                                        var s = d.createElement("script"),
                                            tag = d.getElementsByTagName("script")[0];
                                        s.src = "https://cdn.iubenda.com/iubenda.js";
                                        tag.parentNode.insertBefore(s, tag);
                                    };
                                    if (w.addEventListener) {
                                        w.addEventListener("load", loader, false);
                                    } else if (w.attachEvent) {
                                        w.attachEvent("onload", loader);
                                    } else {
                                        w.onload = loader;
                                    }
                                })(window, document);
                            </script> &amp;
                            <a href="https://www.iubenda.com/terms-and-conditions/89600218"
                                class="iubenda-white iubenda-noiframe iubenda-embed iubenda-noiframe "
                                title="Terms and Conditions ">Terms and Conditions</a>
                            <script type="text/javascript">
                                (function(w, d) {
                                    var loader = function() {
                                        var s = d.createElement("script"),
                                            tag = d.getElementsByTagName("script")[0];
                                        s.src = "https://cdn.iubenda.com/iubenda.js";
                                        tag.parentNode.insertBefore(s, tag);
                                    };
                                    if (w.addEventListener) {
                                        w.addEventListener("load", loader, false);
                                    } else if (w.attachEvent) {
                                        w.attachEvent("onload", loader);
                                    } else {
                                        w.onload = loader;
                                    }
                                })(window, document);
                            </script>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="spacing"></div>

        <div class="modal fade" id="rnd_download_now" tabindex="-1" role="dialog" aria-labelledby="basicModal"
            aria-hidden="true">
            <div class="modal-dialog modal-sm">
                <div class="modal-content popup_container">
                    <div class="container">
                        <div class="row">
                            <div class="pop-up-form col-md-12">
                                <form action="" method="post">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        data-dismiss="modal"></button>
                                    <h1>FREE LANDING INSIGHTS ON EMPLOYEE RETENTION CREDIT</h1>
                                    <div class="pop-up-form-content">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="text" class="form-control" name="name_field"
                                                    placeholder="Name*">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <input type="Email" class="form-control" name="email_field"
                                                    placeholder="Email*">
                                            </div>
                                        </div>
                                        <div class="col-md-10">
                                            <button type="submit" name="rnd_download_now"
                                                class="pop-up-btn">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </footer>
</div>



{{-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> --}}
<script src='https://occamsadvisory.com/assets/js/api.js' async defer></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var elements = document.getElementsByClassName('four-line');
        for (var i = 0; i < elements.length; i++) {
            var element = elements[i];
            // Check if the content has less than 4 lines
            if (element.offsetHeight / parseFloat(getComputedStyle(element).lineHeight) <= 4) {
                // Add empty lines to maintain the height
                for (var j = 0; j < 4 - (element.offsetHeight / parseFloat(getComputedStyle(element)
                        .lineHeight)); j++) {
                    var line = document.createElement('div');
                    line.innerHTML = '&nbsp;'; // Add a non-breaking space
                    element.appendChild(line);
                }
            }
        }
    });
</script>


{{-- tab section js  --}}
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

<script src="//code.tidio.co/f0hx9brbisijbxm6slajla7gkzmrbqbf.js" async></script>
