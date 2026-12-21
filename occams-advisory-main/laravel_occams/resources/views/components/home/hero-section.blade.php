  @push('top_css')
      <style>
          .hero-timeline {
              display: flex;
              gap: 8px;
              position: absolute;
              bottom: 36px;
              left: 50%;
              transform: translateX(-50%);
              width: min(560px, calc(100% - 48px));
              z-index: 4;
          }

          .hero-tl-seg {
              flex: 1;
              height: 3px;
              background: rgba(255, 255, 255, 0.28);
              border-radius: 2px;
              overflow: hidden;
              cursor: pointer;
          }

          .hero-tl-fill {
              height: 100%;
              width: 0%;
              background: #fff;
              border-radius: 2px;
          }

          .hero-tl-seg.is-done .hero-tl-fill {
              width: 100%;
          }

          .hero-tl-seg.is-active .hero-tl-fill {
              animation: heroTlFill 4s linear forwards;
          }

          @keyframes heroTlFill {
              from {
                  width: 0%;
              }

              to {
                  width: 100%;
              }
          }

          .home_slick-carousel {
              position: relative !important;
              max-width: 1100px;
              margin: 0 auto;
              text-align: center;
          }

          .spacing-custom {
              padding: 50px 0px;
          }

          .home-banner {
              position: relative;
              overflow: hidden;
              height: 100vh;
              height: 100svh;
              padding: 120px 0 96px;
          }

          .hero-bg-base,
          .hero-bg-top {
              position: absolute;
              inset: 0;
              background-size: cover;
              background-position: center top;
              background-repeat: no-repeat;
          }

          .hero-bg-base {
              z-index: 0;
          }

          .hero-bg-top {
              z-index: 1;
              opacity: 0;
              transition: opacity 1s ease;
          }

          .hero-overlay {
              position: absolute;
              inset: 0;
              z-index: 2;
              background: linear-gradient(to bottom,
                      rgba(0, 0, 0, 0.55) 0%,
                      rgba(0, 0, 0, 0.45) 60%,
                      rgba(0, 0, 0, 0.65) 100%);
          }

          .home-banner .container {
              position: relative;
              width: 100%;
              z-index: 3;
          }

          .home-banner .row,
          .home-banner .home-testi-box,
          .home-banner .testimonial_box {
              min-height: inherit;
          }

          .home-banner .testimonial_box {
              padding: 0 12px;
          }

          .home-banner .testimonial_box blockquote {
              max-width: auto;
              margin: 0 auto;
              text-align: center;
          }

          .home-banner .testimonial_box h5 {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              gap: 10px;
              flex-wrap: wrap;
          }

          .hero-eyebrow-icon {
              width: 22px;
              height: 22px;
              object-fit: contain;
              display: inline-block;
              flex: 0 0 auto;
          }

          .home-banner .testimonial_box h5,
          .home-banner .testimonial_box h1,
          .home-banner .testimonial_box p {
              margin-left: auto;
              margin-right: auto;
          }

          .home-banner .testimonial_box .headline-h1 {
              max-width: 1000px;
              line-height: 1.05;
          }

          .home-banner .testimonial_box .body-text-2 {
              max-width: 900px;
          }

          .home-banner .testimonial_box .orange_button,
          .home-banner .testimonial_box .regular-btn-icon {
              display: inline-flex;
              align-items: center;
              justify-content: center;
              margin: 18px auto 0;
              max-width: min(100%, 460px);
              text-align: center;
              white-space: normal;
          }

          .company-btn {
              background-color: #F47B39;
              padding: 15px 15px 15px 30px;
              text-decoration: none;
          }

          .company-btn:hover {
              transform: scale(1.05);
          }

          .company-btn:hover .icon {
              transform: rotate(44deg);
          }

          @media (max-width: 991.98px) {
              .home-banner {
                  padding: 110px 0 88px;
                  background-position: center;
              }

              .home_slick-carousel {
                  max-width: 100%;
              }

              .home-banner .testimonial_box blockquote {
                  max-width: 100%;
              }

              .hero-timeline {
                  bottom: 24px;
              }
          }

          @media (max-width: 767.98px) {
              .home-banner {
                  padding: 108px 0 84px;
              }

              .home-banner .testimonial_box {
                  padding: 0;
              }

              .home-banner .testimonial_box h5 {
                  font-size: 0.95rem;
                  line-height: 1.4;
                  gap: 8px;
              }

              .home-banner .testimonial_box .headline-h1 {
                  font-size: clamp(2.1rem, 8vw, 3.35rem);
                  line-height: 1.06;
              }

              .home-banner .testimonial_box .body-text-2 {
                  font-size: 1rem;
                  line-height: 1.6;
                  max-width: 100%;
              }

              .home-banner .testimonial_box .regular-btn-icon {
                  width: auto;
                  max-width: 100%;
                  padding-left: 18px;
                  padding-right: 18px;
              }

              .hero-timeline {
                  width: calc(100% - 32px);
                  bottom: 18px;
                  gap: 6px;
              }
          }

          @media (max-width: 479.98px) {
              .home-banner {
                  padding: 96px 0 76px;
              }

              .home-banner .testimonial_box .headline-h1 {
                  font-size: clamp(1.9rem, 9vw, 2.65rem);
              }

              .home-banner .testimonial_box .body-text-2 {
                  font-size: 0.95rem;
              }

              .hero-timeline {
                  width: calc(100% - 24px);
              }
          }
      </style>
  @endpush

  @php
          $slides = [
          [
              'eyebrow_icon' => asset('assets/images/2026/icons/Integrated-Advisory-slider.svg'),
              'eyebrow' => 'Integrated Advisory',
              'title' => 'Built for the space between Wall Street and Main Street.',
              'text' => 'Where the work is most consequential and the right advisory is hardest to find. Serving founders and operators running $10M to $500M businesses.',
              'cta_label' => 'Who We Are',
              'cta_url' => url('who-we-are'),
              'bg_image' => asset('assets/images/2026/business-incubation.webp'),
          ],
          [
              'eyebrow_icon' => asset('assets/images/2026/icons/lets-talk-slider.svg'),
              'eyebrow' => "Let's Talk",
              'title' => 'Thirty minutes. No pitch deck. No sales pressure.',
              'text' => 'Tell us about your business. We will tell you where the leverage is, and whether we are the right firm to help you find it.',
              'cta_label' => 'Get in Touch',
              'cta_url' => url('https://calendly.com/occams-connect1/initial-30-minute-free-consultation'),
              'bg_image' => asset('assets/images/2026/innovation.webp'),
          ],
          [
              'eyebrow_icon' => asset('assets/images/2026/icons/Our-Track-Record-slider.svg'),
              'eyebrow' => 'Our Track Record',
              'title' => 'Ten times Inc. 5000. Twice Fortune Most Innovative.',
              'text' => 'Founded in 2012. Active across 120+ countries. Serving businesses from their first entity to their final transaction.',
              'cta_label' => 'Our Story',
              'cta_url' => url('awards'),
              'bg_image' => asset('assets/images/2026/ai-powered.webp'),
          ],
          [
              'eyebrow_icon' => asset('assets/images/2026/icons/The-Occams-Way-slider.svg'),
              'eyebrow' => 'The Occams Way',
              'title' => "The simplest answer is most often the right one.",
              'text' => 'We strip out what does not serve the work. No unnecessary layers between you and what matters.',
              'cta_label' => 'Our Philosophy',
              'cta_url' => url('who-we-are#our_philo'),
              'bg_image' => asset('assets/images/2026/occams-digital.webp'),
          ],
      ];
  @endphp

  <section class="home-banner  d-flex flex-column justify-content-center relative">
      <div class="hero-bg-base" id="heroBgBase"></div>
      <div class="hero-bg-top" id="heroBgTop"></div>
      <div class="hero-overlay"></div>
      <div class="container">
          <div class="row">
              <div class="col-lg-12 col-md-12 home-testi-box">
                  <div class="testimonial_box">
                      <div class="home_slick-carousel resp_bnr_txt">
                          @foreach ($slides as $slide)
                              <div class="hero-slide" data-bg-image="{{ $slide['bg_image'] }}">
                                  <blockquote>
                                      <h5 class="heading-6" style="color: white;">
                                          @if (!empty($slide['eyebrow_icon']))
                                              <img src="{{ $slide['eyebrow_icon'] }}" alt=""
                                                  class="hero-eyebrow-icon">
                                          @endif
                                          {{ $slide['eyebrow'] }}
                                      </h5>
                                      <h1 class="heading-2">{{ $slide['title'] }}</h1>
                                      <p class="body-text">{{ $slide['text'] }}</p>
                                     <div>
                                         <a href="{{ $slide['cta_url'] }}"
                                          class="d-inline-flex align-items-center text-white rounded-pill gap-2 regular-btn-icon cta-medium mt-2">
                                          {{ $slide['cta_label'] }}
                                          <img src="{{ asset('assets/images/2026/icons/arrow.svg') }}"
                                              alt="Arrow Right" class="icon" />
                                      </a>
                                     </div>
                                  </blockquote>
                              </div>
                          @endforeach
                      </div>
                  </div>
              </div>
          </div>
      </div>

      <div class="hero-timeline" id="heroTimeline">
          @foreach ($slides as $index => $slide)
              <div class="hero-tl-seg {{ $index === 0 ? 'is-active' : '' }}" data-slide="{{ $index }}">
                  <div class="hero-tl-fill"></div>
              </div>
          @endforeach
      </div>
  </section>


  @push('bottom_script')
      <script>
          $(document).ready(function() {
              var $heroCarousel = $('.home_slick-carousel');
              var bgBase = document.getElementById('heroBgBase');
              var bgTop = document.getElementById('heroBgTop');
              var crossfadeTimer = null;
              var tlSegs = Array.from(document.querySelectorAll('#heroTimeline .hero-tl-seg'));
              var slideImages = $heroCarousel.find('.hero-slide').map(function() {
                  return $(this).data('bg-image');
              }).get();

              function getSlideImage(index, slick) {
                  if (slick && slick.$slides && slick.$slides[index]) {
                      return $(slick.$slides[index]).data('bg-image');
                  }

                  return slideImages[index] || slideImages[0] || '';
              }

              function updateTimeline(activeIndex) {
                  // Pass 1: strip all classes and stop any running animation
                  tlSegs.forEach(function(seg) {
                      seg.classList.remove('is-active', 'is-done');
                      void seg.querySelector('.hero-tl-fill').offsetWidth; // reflow kills animation
                  });

                  // Pass 2: apply new state
                  tlSegs.forEach(function(seg, i) {
                      if (i < activeIndex) seg.classList.add('is-done');
                      if (i === activeIndex) seg.classList.add('is-active');
                  });
              }

              $heroCarousel.on('init', function(e, slick) {
                  var initialImage = getSlideImage(slick.currentSlide, slick);
                  if (initialImage) {
                      bgBase.style.backgroundImage = 'url(' + initialImage + ')';
                  }
                  updateTimeline(slick.currentSlide || 0);
              });

              $heroCarousel.slick({
                  infinite: true,
                  slidesToShow: 1,
                  slidesToScroll: 1,
                  autoplay: true,
                  autoplaySpeed: 4000,
                  arrows: false,
                  dots: false
              });

              $heroCarousel.on('beforeChange', function(e, slick, current, next) {
                  clearTimeout(crossfadeTimer);

                  var nextImage = getSlideImage(next, slick);
                  if (!nextImage) {
                      return;
                  }

                  bgTop.style.transition = 'none';
                  bgTop.style.opacity = '0';
                  bgTop.style.backgroundImage = 'url(' + nextImage + ')';

                  bgTop.offsetHeight;

                  bgTop.style.transition = 'opacity 1s ease';
                  bgTop.style.opacity = '1';

                  crossfadeTimer = setTimeout(function() {
                      bgBase.style.backgroundImage = bgTop.style.backgroundImage;
                      bgTop.style.transition = 'none';
                      bgTop.style.opacity = '0';
                  }, 1050);
              });

              $heroCarousel.on('afterChange', function(e, slick, current) {
                  updateTimeline(current);
              });

              tlSegs.forEach(function(seg) {
                  seg.addEventListener('click', function() {
                      var idx = parseInt(seg.getAttribute('data-slide'), 10);
                      $heroCarousel.slick('slickGoTo', idx);
                  });
              });
          });
      </script>
  @endpush
