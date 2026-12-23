<div class="spacer-large"></div>

<!-- footer new  -->

<section class="new-footer">
  <div class="container-medium">
    <div class="footer-body">
      <img width="200" src="assets/images/debt-america-logo.png" alt="">
      <p>Copyright &copy; 2025 Debt Relief America</p>
    </div>
  </div>
</section>

<script src="https://cdn.prod.website-files.com/6634aeab2fd552b666b69c25/js/coastal-debt-resolve.fc24c1056.js"
  type="text/javascript"></script>

<script src="https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=6634aeab2fd552b666b69c25"
  type="text/javascript" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous">
  </script>


<script src="https://cdn.prod.website-files.com/6634aeab2fd552b666b69c25/js/coastal-debt-resolve.71f0afeef.js"
  type="text/javascript"></script>
<script type="text/javascript" id="" charset="">
  window.dataLayer = window.dataLayer || [];
  window.addEventListener("message", function (a) {
    a.data.event && 0 === a.data.event.indexOf("calendly") && window.dataLayer.push({
      event: "calendly",
      calendly_event: a.data.event.split(".")[1]
    })
  });
</script>
<script type="text/javascript" id="" charset="">
  jQuery(document).ready(function () {
    jQuery(document).bind("strattic-form-success", function (a) {
      var b = a.detail.form.id;
      a = a.detail.formattedData;
      window.dataLayer.push({
        event: "gravityFormSubmission",
        gfformID: b,
        gfformSubmission: a
      })
    })
  });
</script>
<iframe height="0" width="0" style="display: none; visibility: hidden;"></iframe>
<iframe allow="join-ad-interest-group" data-tagging-id="AW-11083155247" data-load-time="1730216267396" height="0"
  width="0"
  src="https://td.doubleclick.net/td/rul/11083155247?random=1730216267388&amp;cv=11&amp;fst=1730216267388&amp;fmt=3&amp;bg=ffffff&amp;guid=ON&amp;async=1&amp;gtm=45je4ao0v9138686763z89138672981za200zb9138672981&amp;gcd=13l3l3l3l1l1&amp;dma=0&amp;tag_exp=101533422~101823848~101925629&amp;u_w=1920&amp;u_h=1080&amp;url=https%3A%2F%2Fwww.coastaldebt.com%2F&amp;ref=https%3A%2F%2Fwww.coastaldebt.com%2Fget-started&amp;hn=www.googleadservices.com&amp;frm=0&amp;tiba=Business%20Debt%20Relief%20Solutions%20%7C%20Lower%20Payments%20%26%20Secure%20Future&amp;npa=0&amp;pscdl=noapi&amp;auid=1163306537.1729182735&amp;uaa=arm&amp;uab=64&amp;uafvl=Not)A%253BBrand%3B99.0.0.0%7CGoogle%2520Chrome%3B127.0.6533.89%7CChromium%3B127.0.6533.89&amp;uamb=0&amp;uam=&amp;uap=macOS&amp;uapv=14.5.0&amp;uaw=0&amp;fledge=1&amp;data=event%3Dgtag.config"
  style="display: none; visibility: hidden;"></iframe>
<script type="text/javascript" src="https://cdn.weglot.com/weglot.min.js"></script>
<script>
  Weglot.initialize({
    api_key: 'wg_4f96c2ae4cb1e71bf3ed8877369974d33'
  });
  Weglot.on('initialized', () => {
    const currentLang = Weglot.getCurrentLang();
    if (document.querySelector('.wg-element-wrapper.sw1 [lang=' + currentLang + ']')) {
      document.querySelector('.wg-element-wrapper.sw1 [lang=' + currentLang + ']').click();
    }
  });
  document.querySelectorAll('.wg-element-wrapper.sw1 [lang]').forEach((link) => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      setTimeout(() => Weglot.switchTo(this.getAttribute('lang')), 160);
    });
  });
</script>
<!-- Start of HubSpot Embed Code -->
<script type="text/javascript" id="hs-script-loader" async="" defer="" src="//js.hs-scripts.com/40985897.js"></script>
<!-- End of HubSpot Embed Code -->
<!-- [Attributes by Finsweet] Number Count-->
<script defer="" src="https://cdn.jsdelivr.net/npm/@finsweet/attributes-numbercount@1/numbercount.js"></script>
<!-- Start of LiveChat (www.livechat.com) code -->

<!-- End of LiveChat code -->
<script>
  //Range slider value capture
  document.getElementById('continueBtn').addEventListener('click', function () {
    var sliderValue = document.getElementById('rangeInput').value;
    sessionStorage.setItem('fromContinueButton', true);
    sessionStorage.setItem('sliderValue', sliderValue);
    window.location.href = '/get-started';
  });
</script>
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
  integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
  crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
  const swiper1 = new Swiper(".swiper", {
    direction: "horizontal",
    loop: true,
    slidesPerView: "auto",
    centeredSlides: true,
    mousewheel: {
      forceToAxis: true
    },
    speed: 800,
    navigation: {
      nextEl: ".button-next",
      prevEl: ".button-prev"
    },
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let rangeInput, calcCurrent, calcSum, tooltip;
    let previousLang = localStorage.getItem('wglang');

    function initElements() {
      rangeInput = document.getElementById('rangeInput');
      calcCurrent = document.getElementById('calcCurrent');
      calcSum = document.getElementById('calcSum');
      tooltip = document.querySelector('.hero_calc-tooltip');
    }

    function updateProgress() {
      const value = (rangeInput.value - rangeInput.min) / (rangeInput.max - rangeInput.min) * 100;
      rangeInput.style.setProperty('--progress', `${value}%`);
    }

    function updateDisplay() {
      var currentValue = rangeInput.value;
      var currentFormatted = Number(currentValue).toLocaleString();
      calcCurrent.textContent = currentFormatted;
      var sumValue = Number(currentValue * 0.27).toFixed(0);
      var sumFormatted = Number(sumValue).toLocaleString();
      calcSum.textContent = sumFormatted;
      var newValue = Number((currentValue - rangeInput.min) * 100 / (rangeInput.max - rangeInput.min));
      var newPosition = 10 - (newValue * 0.2);
      tooltip.style.left = `calc(${newValue}% + (${newPosition}px))`;
    }

    function setUpEvents() {
      rangeInput.addEventListener('input', function () {
        updateProgress();
        updateDisplay();
      });
    }

    function checkLanguageChange() {
      const currentLang = localStorage.getItem('wglang');
      if (currentLang !== previousLang) {
        initElements();
        setUpEvents();
        updateProgress();
        updateDisplay();
        previousLang = currentLang;
      }
    }
    initElements();
    setUpEvents();
    updateProgress();
    updateDisplay();
    // Periodically check if language has changed
    setInterval(checkLanguageChange, 500); // Check every 500 milliseconds
  });
</script>
<script>
  //Links to tabs
  var Webflow = Webflow || [];
  Webflow.push(() => {
    function changeTab(shouldScroll = false) {
      const hashSegments = window.location.hash.substring(1).split('/');
      const offset = 90; // Adjust this to your fixed header's height
      let lastTabTarget;
      for (const segment of hashSegments) {
        const tabTarget = document.querySelector(`[data-w-tab="${segment}"]`);
        if (tabTarget) {
          tabTarget.click();
          lastTabTarget = tabTarget;
        }
      }
      if (shouldScroll && lastTabTarget) {
        $('html, body').animate({
          scrollTop: $(lastTabTarget).offset().top - offset
        }, 800);
      }
    }
    const tabs = document.querySelectorAll('[data-w-tab]');
    tabs.forEach(tab => {
      const dataWTabValue = tab.dataset.wTab;
      const parsedDataTab = dataWTabValue.replace(/\s+/g, "-").toLowerCase();
      tab.dataset.wTab = parsedDataTab;
      tab.addEventListener('click', () => {
        history.pushState({}, '', `#${parsedDataTab}`);
      });
    });
    if (window.location.hash) {
      requestAnimationFrame(() => {
        changeTab(true);
      });
    }
    window.addEventListener('hashchange', () => {
      changeTab(true)
    });
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var reviewItems = document.querySelectorAll('#revSlider .reviews_collection-item');
    reviewItems.forEach(function (item) {
      item.setAttribute('role', 'listitem');
    });
  });
</script>
<!-- Keep UTMs -->
<script>
  function getQueryParams() {
    var query = window.location.search.substring(1);
    return query ? '?' + query : '';
  }

  function appendQueryParamsToLinks() {
    var queryParams = getQueryParams();
    if (queryParams) {
      var links = document.querySelectorAll('a[href^="/"]');
      links.forEach(function (link) {
        if (!link.href.includes('?')) {
          link.href += queryParams;
        }
      });
    }
  }
  window.onload = function () {
    appendQueryParamsToLinks();
  };
</script>

<script>
  document.querySelectorAll('.needs_tab-link').forEach(tab => {
    tab.addEventListener('click', (e) => {
      e.preventDefault();

      // Remove 'active' class from all tabs and panes
      document.querySelectorAll('.needs_tab-link').forEach(link => link.setAttribute('aria-selected', 'false'));
      document.querySelectorAll('.needs_tab-pane').forEach(pane => pane.style.display = 'none');

      // Add 'active' class to clicked tab and show related pane
      tab.setAttribute('aria-selected', 'true');
      const paneID = tab.getAttribute('href').substring(1);
      document.getElementById(paneID).style.display = 'block';
    });
  });

</script>

<!-- cdn  -->

<script type="text/javascript" src="//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
<script type="text/javascript">

  $('#revSlider').slick({
    centerMode: true,
    // centerPadding: '60px',
    autoplay: true,        // Enables autoplay
    autoplaySpeed: 2000,
    slidesToShow: 3,
    responsive: [
      {
        breakpoint: 768,
        settings: {
          arrows: false,
          centerMode: true,
          centerPadding: '40px',
          slidesToShow: 3
        }
      },
      {
        breakpoint: 480,
        settings: {
          arrows: false,
          centerMode: true,
          centerPadding: '40px',
          slidesToShow: 1
        }
      }
    ]
  });
</script>



<!-- jQuery CDN -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap JS CDN -->
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<!-- Slick Slider JS CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<!-- AOS Animation JS CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  $(document).ready(function () {
    AOS.init();  // Initialize AOS animations

    var slider = $('.rnd-qulify-slider');

    // Initialize Slick Slider
    slider.slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: false,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
      autoplaySpeed: 5000,
    });

    // Set initial active button state
    $('.slide-btn[data-slide-index="0"]').addClass('custom-active');

    // Update active button on slide change
    slider.on('afterChange', function (event, slick, currentSlide) {
      $('.slide-btn').removeClass('custom-active');
      $('.slide-btn[data-slide-index="' + currentSlide + '"]').addClass('custom-active');
    });

    // Button click handlers for manual slide navigation
    $('.slide-btn').click(function () {
      var slideIndex = $(this).data('slide-index');
      slider.slick('slickGoTo', slideIndex);
    });
  });
</script>

<script>
  $(document).ready(function () {

    var slider = $('.result-slider');

    // Initialize Slick Slider
    slider.slick({
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: false,
      arrows: true,
      prevArrow: '<button type="button" class="slick-prev"><i class="fa-solid fa-arrow-left"></i></button>',
      nextArrow: '<button type="button" class="slick-next"><i class="fa-solid fa-arrow-right"></i></button>',
      autoplaySpeed: 5000,
    }});
</script>



<div class="weglot-container wg-default weglot-container--left" data-switcher-id="1" id="weglot-switcher-1">
  <aside data-wg-notranslate="true" aria-label="Language selected: English"
    class="weglot_switcher country-selector default closed wg-list">
    <div data-l="en" role="combobox" aria-activedescendant="" aria-label="Language" tabindex="0" aria-expanded="false"
      aria-controls="weglot-listbox" class="wg-li en wgcurrent">
      <a target="_self" href="#" aria-label="EN" id="weglot-language-en" tabindex="-1"></a>
    </div>
    <ul role="listbox" id="weglot-listbox">
      <li data-l="es" role="none" id="wg-es" class="wg-li es">
        <a role="option" href="#" aria-label="ES" id="weglot-language-es" tabindex="-1"></a>
      </li>
    </ul>
  </aside>
</div>
<iframe owner="archetype" title="archetype" style="display: none; visibility: hidden;"></iframe>
<iframe allow="join-ad-interest-group" data-tagging-id="G-RW4S3DKJDK" data-load-time="1730216331105" height="0"
  width="0"
  src="https://td.doubleclick.net/td/ga/rul?tid=G-RW4S3DKJDK&amp;gacid=1256566822.1729182735&amp;gtm=45je4ao0v9138686763za200zb9138672981&amp;dma=0&amp;gcd=13l3l3l3l1l1&amp;npa=0&amp;pscdl=noapi&amp;aip=1&amp;fledge=1&amp;frm=0&amp;tag_exp=101533422~101823848~101925629&amp;z=1430455555"
  style="display: none; visibility: hidden;"></iframe>
<div id="chat-widget-container"
  style="opacity: 1; visibility: visible; z-index: 2147483639; position: fixed; bottom: 0px; width: 84px; height: 84px; max-width: 100%; max-height: calc(100% + 0px); min-height: 0px; min-width: 0px; background-color: transparent; border: 0px; overflow: hidden; right: 0px; transition: none !important;">
  <iframe
    allow="clipboard-read; clipboard-write; autoplay; microphone *; camera *; display-capture *; picture-in-picture *; fullscreen *;"
    src="https://secure.livechatinc.com/customer/action/open_chat?license_id=15855180&amp;group=0&amp;embedded=1&amp;widget_version=3&amp;unique_groups=0&amp;use_parent_storage=1"
    id="chat-widget" name="chat-widget" title="LiveChat chat widget" scrolling="no"
    style="width: 100%; height: 100%; min-height: 0px; min-width: 0px; margin: 0px; padding: 0px; background-image: none; background-position: 0% 0%; background-size: initial; background-attachment: scroll; background-origin: initial; background-clip: initial; background-color: rgba(0, 0, 0, 0); border-width: 0px; float: none; color-scheme: normal; position: absolute; inset: 0px; transition: none !important; display: none; visibility: hidden;"></iframe>
  <iframe id="chat-widget-minimized" name="chat-widget-minimized" title="LiveChat chat widget" scrolling="no"
    style="width: 100%; height: 100%; min-height: 0px; min-width: 0px; margin: 0px; padding: 0px; background-image: none; background-position: 0% 0%; background-size: initial; background-attachment: scroll; background-origin: initial; background-clip: initial; background-color: rgba(0, 0, 0, 0); border-width: 0px; float: none; color-scheme: normal; display: block;"></iframe>
  <div aria-live="polite" id="lc-aria-announcer-polite" tabindex="-1"
    style="height: 1px; width: 1px; margin: -1px; overflow: hidden; white-space: nowrap; border: 0px; padding: 0px; position: absolute;">
  </div>
  <div aria-live="assertive" id="lc-aria-announcer-assertive" tabindex="-1"
    style="height: 1px; width: 1px; margin: -1px; overflow: hidden; white-space: nowrap; border: 0px; padding: 0px; position: absolute;">
  </div>
</div>
</body>

</html>