<form id="msform" class="step_form" onsubmit="ercTaxForm(this);return false;">
    @csrf
    <input type="hidden" name="page_url" value="{{request()->path()}}">
    {{-- <div>Step 1 of 2</div> --}}
    <!-- <p id="form-head-title"><b>Step 1 of 2</b></p> -->
    <!-- progressbar -->
    <!-- <fieldset> -->
        <div class="sf-title text-center">
            <h4 class="mx-auto text-center"><b>Find out if you qualify!</b></h4>
        </div>
    <div class="progress">
        <!-- <p id="form-head-title"><b>Step 1 of 2</b></p> -->
        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100"></div>
    </div> <br> <!-- fieldsets -->
    <fieldset>

        <div class="form-card">
            <div class="row">
                <div class="floating col-sm-12">How many W2 employees are on your payroll? *
                    <select class="bank_account_type floating__input form-control" id="field_1" name="w2_employees" data-name="ercfee_ii_invoice_payment_type" required style="border-bottom:1px solid #ced4da;">
                        <option value="default">Please Select</option>
                        <option value="5 - 10">5 - 10</option>
                        <option value="11 - 50 ">11- 50</option>
                        <option value="51 - 100">51-100</option>
                        <option value="101 - 500">101-500</option>
                    </select>
                    <div class="error_field_1" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12">Every business was impacted via delays and
                    shutdowns. Please select Yes if your business was negatively impacted in
                    anyway, even if it was minor. *
                    <select class="bank_account_type floating__input form-control" id="field_3" name="negative_impact" data-name="ercfee_ii_invoice_payment_type" required>
                        <option value="default">Please Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                        <option value="Unsure">Unsure</option>
                    </select>
                    <div class="error_field_3" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12">Did your business experience a decline in gross
                    receipts for any quarter in 2020 or 2021 compared to 2019? *
                    <select class="bank_account_type floating__input form-control" id="field_4" name="decline" data-name="ercfee_ii_invoice_payment_type" required>
                        <option value="default">Please Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                        <option value="Unsure">Unsure</option>
                    </select>
                    <div class="error_field_4" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12">Did your business receive PPP loans in 2020 or
                    2021? *
                    <select class="floating col-sm-12 bank_account_type form-control" name="loans" id="field_5" required>
                        <option value="default">Please Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                        <option value="Not Sure">Not Sure</option>
                    </select>
                    <div class="error_field_5" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
            </div>
        </div> <input type="button" name="next" id="btn_next" class="next action-button" style=" width: 30%;" value="Next" />
    </fieldset>
    <fieldset class="fieldset-2">
        <!-- <p id="form-head-title"><b>Step 2 of 2</b></p> -->
        <div class="form-card form-card_2">
            <div class="row">
                <div class="floating col-sm-12 col-md-12">
                    <input class="floating__input form-control" required name="full_name" type="text" placeholder="Full Name*">
                    <label class="floating__label" data-content="Full Name *"></label>
                </div>
            </div>
            <div class="row">
                <!-- <p id="form-head-title"><b>Step 2 of 2</b></p> -->
                <div class="floating col-sm-12 col-md-12">
                    <input class="floating__input form-control" required name="email" type="email" placeholder="Email *">
                    <label class="floating__label" data-content="Email *"></label>
                </div>

            </div>
            <div class="row">
                <div class="floating col-sm-12 col-md-12">
                    <label for="wphone">Phone Number:</label>
                    <input type="tel" name="phone_no" id="phoneW" {{-- pattern="(?:\(\d{3}\)|\d{3})[- ]?\d{3}[- ]?\d{4}"  --}} maxlength="14" title="US based Phone Number in the format of: (123) 456-7890" required />
                </div>

            </div>
            <div class="row">
                <div class="col-sm-12">
                </div>
            </div>
        </div>
        <div class="terms-step-form">
            <p>Terms of Service *</p>

            <label class="" for="">
                <input type="checkbox" id="" required name="terms" value="By checking this, you agree to our Terms and Privacy policy:- Yes">
                By checking this, you agree to our Terms and Privacy policy.</label>
            <label class="" for="">
                <input type="checkbox" required value="Check this box if you want to receive future information from us regarding small businesses:- yes" name="service">
                Check
                this box if you want to receive future information from us regarding small
                businesses.</label>
        </div>
        <input type="button" name="previous" id="previous-page" class="previous action-button-previous" value="Previous" style="width: 30%;" />
        <input type="submit" name="submit" class="next action-button" id="contact-submit" value="Submit" style="width: 30%;" />
</form>

@push('bottom_script')
<script type="text/javascript">
    function ercTaxForm(form)
    {
        $.ajax({
            url: '{{url('erc-tax')}}',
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
