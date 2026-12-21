<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<form id="form" onsubmit="submitContactForm(this); return false">
    @csrf
    <input type="hidden" name="page_url" value="{{request()->path()}}">
    <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">
            <input type="text" name="first_name" required class="form-control" placeholder="First name*">
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <input type="text" name="last_name" required class="form-control" placeholder="Last name*">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">
            <input type="text" name="company_name" required class="form-control" placeholder="Company Name*">
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <input type="text" name="website_url" required class="form-control" placeholder="Website/URL">
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-sm-12 col-xs-12">
            <input type="text" name="email_id" required class="form-control" placeholder="Email*">
        </div>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <!-- <input type="text" class="form-control" placeholder="Phone Number"> -->
            <input type="tel" id="mobile_code" required name="phone_number" class="form-control" placeholder="Phone Number" name="name">
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <div class="">
                <textarea class="form-control" required id="exampleFormControlTextarea1" name="how_can_we_help" rows="3" placeholder="How can we help?"></textarea>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12">
            <div class="" id="hear_about_us">
                <label for="exampleFormControlSelect1" id="hear_about_us">How did you hear about us
                    ?*</label>
                <select name="hear_about_us" required class="form-control" id="exampleFormControlSelect1">
                    <option>Social Media (linkedin,FB,etc)</option>
                    <option>Search Engine(Google,Bing,etc)</option>
                    <option>Friend or relative</option>
                    <option>News Publication</option>
                </select>
                <i class="fa fa-chevron-down"></i>
            </div>
        </div>
    </div> <br>
    <div style="color: #868686 !important;">
        <h6>Who requires this service?</h6>
        <div class="form-check">
            <input class="form-check-input" name="service" required value="a business" type="radio" id="exampleRadios2" onclick="$('#business_box').show();$('#individual_box').hide();" required />
            a business
            <input lass="form-check-input" name="service" required value="an individual or a family" type="radio" id="exampleRadios2" onclick="$('#business_box').hide();$('#individual_box').show();" required />
            an individual or a family
        </div>
    </div> <br>
    <div class="form-group hear_about_us1" id="business_box">
        <label for="exampleFormControlSelect1" class="">I am a business, need help
            with</label>
        <select name="business_need" required class="form-control" id="exampleFormControlSelect1">
            <option>Business Growth</option>
            <option>Employment Retention Tax Credit</option>
            <option>R&D Tax Credits</option>
            <option>Payment Processing</option>
            <option>Tax Planning</option>
            <option>Higher Efficiency</option>
            <option>Business Funding </option>
            <option>Marketing & Sales</option>
            <option>Expand Overseas</option>
            <option>Sell a Business</option>
            <option>Acquire a Business</option>
            <option>Better Payroll</option>
            <option>Incorporate Business </option>
            <option>Something Else</option>
        </select>
        <i class="fa fa-chevron-down"></i>
    </div>
    <div class="form-group hear_about_us2" id="individual_box">
        <label for="exampleFormControlSelect1" id="">I am an individual or a family,
            need help with</label>
        <select name="individual" required class="form-control" id="exampleFormControlSelect1">
            <option>Dream Retirement</option>
            <option>Get Out of Debt</option>
            <option>Better Insurance</option>
            <option>Save for College</option>
            <option>Better Taxes</option>
            <option>Invest Better</option>
            <option>Improve Credit</option>
            <option>Something Else</option>
        </select>
        <i class="fa fa-chevron-down"></i>
    </div>
    <div><br>
        <h6>Terms of Service</h6>
        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" required type="checkbox" value="" id="invalidCheck" required>
                <label class="form-check-label" for="invalidCheck">
                    By checking this, you agree to our <a href="terms-&-conditions" target="_blank">Terms</a> and <a href="privacy-policy" target="_blank">Privacy
                        policy</a> Privacy policy.
                </label>
                <div class="invalid-feedback">
                    You must agree before submitting.
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="form-check">
                <input class="form-check-input" required type="checkbox" value="" id="subscribed" required>
                <label class="form-check-label" for="subscribed">
                    Check this box if you want to receive future information from us regarding small
                    businesses.
                </label>
                <div class="invalid-feedback">
                    You must agree before submitting.
                </div>
            </div>
        </div>
    </div>
    <div class="pb-4 contact-btn-space">
        <div class="g-recaptcha" data-sitekey="{{env('GOOGLE_RECAPTCHA_KEY')}}"></div>

        <input  type="submit" name="submit" value="Submit" id="contact_form_btn" />
        {{-- <button type="submit" classslide></button> --}}
    </div>
</form>


@push('bottom_script')

<script type="text/javascript">
    function submitContactForm(form){
        $.ajax({
            url: "{{url('/contact')}}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                if(res.status == 200){
                    alert('Email sent successfully!')
                    location.reload();
                }else{
                    alert(res.message);
                }
            },
            error: function(error) {
                alert('Something went wrong, please try again later')
            }
        })
    }
</script>

@endpush
