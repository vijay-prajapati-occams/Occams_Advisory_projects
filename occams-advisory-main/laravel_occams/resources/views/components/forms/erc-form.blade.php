<div class="container-fluid erc-first-page-form" id="apply_now">
    <div class="row">
        <div class="erc-first-page-form-title col-md-12 text-center pt-3 pb-4">
            <h1>Apply Now</h1>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 text-center">
            <form onsubmit="submitErcForm(this);return false;">
                @csrf
                <input type="hidden" name="page_url" value="{{request()->path()}}">
                <div class="row">
                    <div class="col">
                        <input type="text" required class="form-control" name="full_name" placeholder="Full name*">
                    </div>
                </div><br>
                <div class="row">
                    <div class="col">
                        <input type="text" required class="form-control" name="business_name" placeholder="Business name*">
                    </div>
                </div> <br>
                <div class="row">
                    <div class="col">
                        <input type="text" required class="form-control" name="phone_number" placeholder="Phone*">
                    </div>
                    <div class="col">
                        <input type="text" required class="form-control" name="email" placeholder="Email*">
                    </div>
                </div>
                <div class="form-group">
                    <label for="exampleFormControlTextarea1"></label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" required name="text_area" rows="5" placeholder="Tell us a litle bit about your company"></textarea>
                </div><br>
                <div class="pb-4">
                    <input type="submit" name="submit" required class="next action-button" id="first-erc-btn" value="Submit" style="width: 30%;" />
                </div>
            </form>
        </div>
        <div class="col-md-6 erc-form-contact pb-5 mobile_display_none">
            <p>Send us an email at</p>
            <p style="text-decoration: underline;">connect@occamsadvisory.com </p>
            <p>or fill out our contact form to get started.</p>
        </div>
    </div>
</div>

@push('bottom_script')
<script type="text/javascript">
    function submitEorForm(form){
        $.ajax({
            url: "{{url('/eor')}}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                alert('Email sent successfully!')
            },
            error: function(error) {
                alert('Something went wrong, please try again later')
            }
        })
    }
</script>
@endpush
