<div id="dy-popup-overlay" class="">
    <div id="dy-popup-1" class="dy-popup-container">
        <div class="dy-popup-close"></div>
        <div class="dy-popup-col">
            <div class="container text-center" id="">
                <div class="row">
                    <div class="col-md-6 exit_popup_left">
                        <h2>Don’t Leave Just Yet!</h2>
                        <p>Enter your email below to receive news letter sent to your email.</p>
                        <form id="msform" onsubmit="exitPopupForm(this);return false;">
                            <input type="hidden" name="page_url" value="{{request()->path()}}">
                            @csrf
                            <input type="Email" class="exit_email" required placeholder="Enter your email" name="email"> <br> <br>
                            <!-- <input type="submit" name="submit2" class="slider_btn_org" value="Subscribe Now"/> -->
                            <!-- <button name="submit2" type="submit" class="slider_btn_org">Subscribe Now<i
                  class="fas fa-arrow-right"></i></button> -->
                            <button name="submit2" type="submit" class="orange_button" style="font-family:unset !important;">
                                <span class="btn-text-orange">Subscribe Now<i class="fas fa-arrow-right"></i></span></button>
                        </form>
                        <div class="no_thanks_btn">
                            <a class="dy-popup-optout" href="#">No thanks</a>
                        </div>
                    </div>
                    <div class="col-md-6 exit_popup_right">
                        <h2>Don't Miss Out on Your Savings!</h2>
                        <!-- <h3>Tax Experts today!</h3>
            <h4>Don't Miss Out on Your Savings!</h4> -->
                        <p>Before you go, remember that our tax experts are here to help your business seize all the benefits that ERC and R&D tax credits have to offer. Leverage our expertise to navigate the complexities and maximize your savings.
                        </p>
                        <!-- <a href="https://calendly.com/occamsconnect/erc-initial-15-minute-meeting-pop-up-form"
              target="_blank"><button class="schedule_free_btn"> Book Free
                Consultation<i class="fas fa-arrow-right"></i></button></a> -->
                        <a href="https://calendly.com/occams-connect1/tax-credit-experts-initial-15-minute-meeting" class="apponmt-btn-white" style="color: #0087bd !important; font-family:unset !important;"><span class="btn-text-apponmt">Book Free
                                Consultation<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('bottom_script')
  <script type="text/javascript">
    $(document).on("mouseout", evt => {
      if (evt.toElement === null && evt.relatedTarget === null) {
        $(evt.currentTarget).off("mouseout");
        $("#dy-popup-overlay").css('display', 'flex');

        // $(window).scrollTop(-150);

        $("html, body").animate({
          scrollTop: 0
        });
      }
    });

    $("#dy-popup-1 .dy-popup-close, #dy-popup-1 .dy-popup-optout").click(function () {
        $("#dy-popup-overlay").remove();
    });

    function exitPopupForm(form)
    {
        $.ajax({
            url: '{{url('exit-popup')}}',
            type: 'post',
            data: $(form).serialize(),
            success: function (data) {
                alert('Email sent successfully!');
            },
            error: function() {
                alert('Something went wrong, please try again later.')
            }
        });
    }
  </script>
@endpush
