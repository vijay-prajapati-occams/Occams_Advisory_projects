<div class="footer">
  <footer class="">
    <div class="container-fluid footer_copyright">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div id="footer-info">© 2023 Occams Advisory. All Right Reserved. Occams Advisory provides independent
              corporate services. All other trademarks, company names, product names and brand names are the property of
              their respective owners. For further details refer <a href="privacy-policy.php">Privacy Policy</a> &amp;
              <a href="terms-&-conditions.php">Terms of Use</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="download_now" tabindex="-1" role="dialog" aria-labelledby="basicModal"
      aria-hidden="true">
      <div class="modal-dialog modal-sm">
        <div class="modal-content popup_container">
          <div class="container">
            <div class="row">
              <div class="pop-up-form col-md-12">
                <form>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal"></button>
                  <h1>FREE LANDING INSIGHTS ON EMPLOYEE RETENTION CREDIT</h1>
                  <div class="pop-up-form-content">
                    <div class="row">
                      <div class="col-md-10">
                        <input type="text" class="form-control" placeholder="Name*">
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-10">
                        <input type="Email" class="form-control" placeholder="Email*">
                      </div>
                    </div>
                    <div class="col-md-10">
                      <button type="submit" class="pop-up-btn">Submit</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="home_video_popup" tabindex="-1" role="dialog" aria-labelledby="basicModal"
      aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content popup_container" style="background:unset;">
          <div class="">
            <video id="play_pause" control width="100%" height="100%" controls autoplay muted>
              <source src="https://www.occamsadvisory.com/wp-content/uploads/2023/08/ERC-Video.webmhd.webm"
                type="video/mp4">
            </video>
            <!-- <iframe width="100%" height="400" src="https://www.occamsadvisory.com/wp-content/uploads/2022/04/ERC_Web_V4.mp4" frameborder="0" allowfullscreen autoplay>
            </iframe> -->
          </div>
        </div>
      </div>
    </div>
  </footer>
</div>


<!-- <script src="assets/js/bootstrap.bundle.min.js"></script> -->
<script src="assets/js/popper.min.js"></script>
<script src="assets/js/slick.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"></script> -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/11.0.4/js/utils.js"></script>
<script src="http://kenwheeler.github.io/slick/slick/slick.js"></script>
<script src="https://alexandrebuffet.fr/codepen/slider/slick-animation.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
  integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
<script src="//code.tidio.co/f0hx9brbisijbxm6slajla7gkzmrbqbf.js" async></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var chatButtons = document.getElementsByClassName('chatButton');
    for (var i = 0; i < chatButtons.length; i++) {
      chatButtons[i].addEventListener('click', function () {
        tidioChatApi.display(true); // Displays the chat widget
        tidioChatApi.open(); // Opens the chat window
      });
    }
  });
</script>


<script>
  $(document).ready(function () {
    $(window).scroll(function () {
      // alert("3");
      if ($(document).scrollTop() > 50) {
        $(".navi_main").addClass("scrool_menu");
        $(".navi_main").removeClass("transparent_menu");
        $(".navi_main").css({ "background": "#fff" });
      } else {
        $(".navi_main").removeClass("scrool_menu");
        $(".navi_main").addClass("transparent_menu");
      }
    });
  });

  $('#home_video_popup').on('show.bs.modal', function (event) {
    $('#play_pause').trigger('play');
    $("#play_pause").prop('muted', false);
  });

  $('#home_video_popup').on('hidden.bs.modal', function (e) {
    // $(this).find('video').attr("src", "");
    $('#play_pause').trigger('pause');
  });

  // $("#home_video_popup").on('hidden.bs.modal', function (e) {
  //   alert();
  //      $("#home_video_popup source").attr("src",   $("#home_source_popup source").attr("src"));
  // });

  $(document).ready(function () {
    $(".card-header").click(function () {
      // self clicking close
      if ($(this).next(".card-body").hasClass("active")) {
        $(this).next(".card-body").removeClass("active").slideUp()
        $(this).children("span").removeClass("fa-minus").addClass("fa-plus")
      }
      else {
        $(".card_1 .card-body").removeClass("active").slideUp()
        $(".card_1 .card-header span").removeClass("fa-minus").addClass("fa-plus");
        $(this).next(".card-body").addClass("active").slideDown()
        $(this).children("span").removeClass("fa-plus").addClass("fa-minus")
      }
    })
  })


  $(document).ready(function () {
    $('.slider__main').slick({
      infinite: false,
      slidesToShow: 1,
      slidesToScroll: 1,
      arrows: false,
      dots: false,
    });
    $('.slider__thumbs').slick({
      infinite: true,
      // slidesToShow: 3,
      // slidesToScroll: 3,
      variableWidth: true,
      arrows: true,
      dots: true,
      centerPadding: '40px',
      slidesToShow: 1,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 2000,

    });

    $('.slider__thumbs .item').click(function (e) {
      e.preventDefault();
      var currentIndex = $(this).index();
      $('.slider__thumbs .item').removeClass('active');
      $(this).addClass('active');
      $('.slider__main').slick('slickGoTo', currentIndex);
    });
    $('.slider__main').on('swipe', function (event, slick, direction) {
      var currentIndex = $('.slider__main').slick('slickCurrentSlide');
      $('.slider__thumbs .item').removeClass('active');
      $('.slider__thumbs .item').eq(currentIndex).addClass('active');
      $('.slider__thumbs').slick('slickGoTo', currentIndex);
    });

    $('.slider--vdo .slider__main').on('beforeChange', function (event, slick, direction) {
      $('#v1')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' + '","args":""}', '*');
      $('#v2')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' + '","args":""}', '*');
      $('#v3')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' + '","args":""}', '*');
      $('#v4')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' + '","args":""}', '*');
      $('#v5')[0].contentWindow.postMessage('{"event":"command","func":"' + 'pauseVideo' + '","args":""}', '*');
    });

    $('.slider__thumbs .item').width($('.slider__main').width() / 3 - 20);
  })

  $(window).on('resize', function () {
    $('.slider__thumbs .item').width($('.slider__main').width() / 3 - 20);
  })
</script>
<!-- <script type="text/javascript">
  jQuery(document).ready(function ($) {

    $(".player").mb_YTPlayer();

});
</script> -->
<script type="text/javascript">
  $(document).ready(function () {
    $("#question_set_2").css("display", "none");
    $("#question_set_3").css("display", "none");
    // alert();
    $(".opt_1").click(function () {
      $("#question_set_1").css("display", "none");
      $("#question_set_2").css("display", "block");
    });

    $(".opt_2").click(function () {

      $("#question_set_2").css("display", "none");
      $("#question_set_3").css("display", "block");
    });
    $(".opt_set_1").click(function () {

      $(".quizz_box").css("display", "none");
      $("div").removeClass("quizz_box_mobile");
      $("#set_1").css("display", "flex");
    });
    $(".opt_set_2").click(function () {

      $(".quizz_box").css("display", "none");
      $("div").removeClass("quizz_box_mobile");
      $("#set_2").css("display", "flex");
    });
    $(".opt_set_3").click(function () {

      $("div").removeClass("quizz_box_mobile");
      $(".quizz_box").css("display", "none");
      $("#set_3").css("display", "flex");
    });
    $(".opt_set_4").click(function () {

      $("div").removeClass("quizz_box_mobile");
      $(".quizz_box").css("display", "none");
      $("#set_4").css("display", "flex");
    });
  });

  // chat bot
  document.addEventListener('DOMContentLoaded', function () {
    var chatButtons = document.getElementsByClassName('chatButton');
    // alert();
    for (var i = 0; i < chatButtons.length; i++) {
      chatButtons[i].addEventListener('click', function () {
        // alert();
        tidioChatApi.display(true); // Displays the chat widget
        tidioChatApi.open(); // Opens the chat window
      });
    }
  });
</script>

<script type="text/javascript">

  // alert();
  // });
  $(document).ready(function () {

    var current_fs, next_fs, previous_fs; //fieldsets
    var opacity;
    var current = 1;
    var steps = $("fieldset").length;

    setProgressBar(current);

    $(".next").click(function () {
      var field_1 = $("#field_1");
      var field_2 = $("#field_2");
      var field_3 = $("#field_3");
      var field_4 = $("#field_4");
      var field_5 = $("#field_5");
      if (field_1.val() == "default") {
        //If the "Please Select" option is selected display error.
        $(".error_field_1").css("display", "block");
        // alert("Please select How many W2 employees are on your payroll?");
        return false;
      }
      else if (field_3.val() == "default") {
        //If the "Please Select" option is selected display error.
        $(".error_field_3").css("display", "block");
        return false;
      }
      else if (field_4.val() == "default") {
        //If the "Please Select" option is selected display error.
        $(".error_field_4").css("display", "block");
        return false;
      }
      else if (field_5.val() == "default") {
        //If the "Please Select" option is selected display error.
        $(".error_field_5").css("display", "block");
        return false;
      }
      current_fs = $(this).parent();
      next_fs = $(this).parent().next();

      //Add Class Active
      $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");

      //show the next fieldset
      next_fs.show();
      //hide the current fieldset with style
      current_fs.animate({ opacity: 0 }, {
        step: function (now) {
          // for making fielset appear animation
          opacity = 1 - now;

          current_fs.css({
            'display': 'none',
            'position': 'relative'
          });
          next_fs.css({ 'opacity': opacity });
        },
        duration: 500
      });
      setProgressBar(++current);
    });

    $(".previous").click(function () {

      current_fs = $(this).parent();
      previous_fs = $(this).parent().prev();

      //Remove class active
      $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");

      //show the previous fieldset
      previous_fs.show();

      //hide the current fieldset with style
      current_fs.animate({ opacity: 0 }, {
        step: function (now) {
          // for making fielset appear animation
          opacity = 1 - now;

          current_fs.css({
            'display': 'none',
            'position': 'relative'
          });
          previous_fs.css({ 'opacity': opacity });
        },
        duration: 500
      });
      setProgressBar(--current);
    });

    function setProgressBar(curStep) {
      var percent = parseFloat(100 / steps) * curStep;
      percent = percent.toFixed();
      $(".progress-bar")
        .css("width", percent + "%")
    }

    // $(".submit").click(function(){
    // return false;
    // })

  });
</script>
<script type="text/javascript">
  // alert();
  function show1() {
    document.getElementById('individual_box').style.display = 'none';
    document.getElementById('business_box').style.display = 'block';
  }
  function show2() {
    document.getElementById('individual_box').style.display = 'block';
    document.getElementById('business_box').style.display = 'none';
  }



// function phoneMask() { 
//     var num = $(this).val().replace(/\D/g,''); 
//     $(this).val(
//         '' + '(' + num.substring(1,4) 
//         +(num.length>4?')':'') 
//         +(num.length>4?' '+num.substring(4,7):'') 
//         +(num.length>7?' '+num.substring(7,9):'') 
//         +(num.length>9?' '+num.substring(9,11):'') 
//     );
// }
// $('[type="tel"]').keyup(phoneMask);
//     $('[type="tel"]').inputmask('(999)-999-9999');  

</script>
</body>

</html>


<!-- ///////////////Slick Slider for video//////////////////////// -->
<script type="text/javascript">
  $('.videos-slider-2').slick({
    autoplay: false,
    slidesToScroll: 1,
    slidesToShow: 1,
    arrows: true,
    dots: false,
    asNavFor: '.slider-nav-thumbnails',
  });

  $('.slider-nav-thumbnails').slick({
    autoplay: false,
    slidesToShow: 4,
    slidesToScroll: 3,
    asNavFor: '.videos-slider-2',
    dots: true,
    focusOnSelect: true,
    arrows: true,
    variableWidth: true
  });

  // Remove active class from all thumbnail slides
  $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');

  // Set active class to first thumbnail slides
  $('.slider-nav-thumbnails .slick-slide').eq(0).addClass('slick-active');

  // On before slide change match active thumbnail to current slide
  $('.videos-slider-2').on('beforeChange', function (event, slick, currentSlide, nextSlide) {
    var mySlideNumber = nextSlide;
    $('.slider-nav-thumbnails .slick-slide').removeClass('slick-active');
    $('.slider-nav-thumbnails .slick-slide').eq(mySlideNumber).addClass('slick-active');
  });
</script>
<script type="text/javascript">
  jQuery(document).ready(function ($) {
    if ($(window).width() <= 600) {
      // jQuery('.one_stop').innerText("hello world");
      jQuery('.sub_menu_footer').hide();
      jQuery('.title_click').click(function () {
        jQuery('.sub_menu_footer').hide();
        jQuery('#sub_menu' + $(this).attr('target')).show();
        // alert('show')
      });
    }
  });
</script>
<!-- <script type="text/javascript">
  (function () {
    const second = 1000,
      minute = second * 60,
      hour = minute * 60,
      day = hour * 24;

    //I'm adding this section so I don't have to keep updating this pen every year 
    //remove this if you don't need it
    let today = new Date(),
      dd = String(today.getDate()).padStart(2, "0"),
      mm = String(today.getMonth() + 1).padStart(2, "0"),
      yyyy = today.getFullYear(),
      nextYear = yyyy + 1,
      dayMonth = "12/31/",
      birthday = dayMonth + yyyy;

    today = mm + "/" + dd + "/" + yyyy;
    if (today > birthday) {
      birthday = dayMonth + nextYear;
    }
    //end

    const countDown = new Date(birthday).getTime(),
      x = setInterval(function () {

        const now = new Date().getTime(),
          distance = countDown - now;

        document.getElementById("days").innerText = Math.floor(distance / (day)) + ' :',
          document.getElementById("hours").innerText = Math.floor((distance % (day)) / (hour)) + ' :',
          document.getElementById("minutes").innerText = Math.floor((distance % (hour)) / (minute)) + ' :',
          document.getElementById("seconds").innerText = Math.floor((distance % (minute)) / second);

        //do something later when date is reached
        if (distance < 0) {
          document.getElementById("headline").innerText = "It's my birthday!";
          document.getElementById("countdown").style.display = "none";
          document.getElementById("content").style.display = "block";
          clearInterval(x);
        }
        //seconds
      }, 0)
  }());
</script> -->