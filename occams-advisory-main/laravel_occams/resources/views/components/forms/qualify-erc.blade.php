<form id="msform" class="erc_serven_form" onsubmit="submitQualifyErc(this);return false;">
    <input type="hidden" name="page_url" value="{{request()->path()}}">
    @csrf
    <fieldset>
        <label for="exampleFormControlInput1" class="erc-form-head">What is your legal business
            name?</label>
        <input type="text" class="form-control" name="business_name" id="exampleFormControlInput1"> <br>
        <input type="button" name="next" id="btn_next" class="next action-button" style=" width: 30%;" value="Next" />
    </fieldset>
    <fieldset class="fieldset-2">
        <div class="row">
            <label for="exampleFormControlInput1" class="erc-form-head">When did you start your
                business?</label>
            <select class="form-select" required name="select_month" aria-label="Default select example">
                <option selected>January</option>
                <option value="1">February</option>
                <option value="2">March</option>
                <option value="3">April</option>
                <option value="3">May</option>
                <option value="3">June</option>
                <option value="3">July</option>
                <option value="3">August</option>
                <option value="3">September</option>
                <option value="3">October</option>
                <option value="3">November</option>
                <option value="3">Decenmeber</option>
            </select>
            <input type="text" class="form-control" name="select_year" id="exampleFormControlInput1" placeholder="Year">
        </div> <br>
        <input type="button" required name="previous" id="previous-page" class="previous action-button-previous" value="Previous" style="width: 30%;" />
        <input type="button" required name="next" id="btn_next" class="next action-button" style=" width:30%; float: right;" value="Next" />
    </fieldset>
    <fieldset class="fieldset-3">
        <label for="exampleFormControlInput1" required class="erc-form-head">How many W-2 employees did you employ on
            average in 2020? *</label>
        <input type="text" class="form-control" required name="w2_2020" id="exampleFormControlInput1" placeholder="Average number of 2020 employees" style="height: 50px;"> <br>
        <input type="button" name="previous" required id="previous-page" class="previous action-button-previous" value="Previous" style="width: 30%;" />
        <input type="button" name="next" id="btn_next" class="next action-button" style=" width:30%; float: right;" value="Next" />
    </fieldset>
    <fieldset class="filedset-4">
        <label for="exampleFormControlInput1" required class="erc-form-head">How many W-2 employees did you employ on
            average in 2021? *</label>
        <input type="text" class="form-control"required  name="w2_2021" id="exampleFormControlInput1" placeholder="Average number of 2021 employees" style="height: 50px;"> <br>
        <input type="button" name="previous" required id="previous-page" class="previous action-button-previous" value="Previous" style="width: 30%;" />
        <input type="button" name="next" id="btn_next" class="next action-button" style=" width:30%; float: right;" value="Next" />
    </fieldset>
    <fieldset class="fieldset-5">
        <input type="text" required class="form-control" id="exampleFormControlInput1" name="full_name" placeholder="Full name here*" style="height: 50px;"> <br>
        <input type="text" required class="form-control" name="email_id" id="exampleFormControlInput1" placeholder="Please Enter your Email*" style="height: 50px;"> <br>
        <input type="button" required name="previous" id="previous-page" class="previous action-button-previous" value="Previous" style="width: 30%;" />
        <input type="submit" name="submit" class="next action-button" id="contact-submit" value="Submit" style="width: 30%; float: right;" />
    </fieldset>
</form>

@push('bottom_script')
<script type="text/javascript">
    $('.next').click(function(){
        current_fs = $(this).parent();
        next_fs = $(this).parent().next();
        next_fs.show();
        current_fs.animate({ opacity: 0 }, {
            step: function(now) {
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
    });

    $(".previous").click(function () {
        current_fs = $(this).parent();
        previous_fs = $(this).parent().prev();
        previous_fs.show();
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
    })

    function submitQualifyErc(form)
    {
        $.ajax({
            url: '{{url('erc-qualify')}}',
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
