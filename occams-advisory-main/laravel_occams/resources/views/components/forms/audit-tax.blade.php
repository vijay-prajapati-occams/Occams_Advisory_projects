@push('top_css')
    <style>
        .floating {
            color: #155DAB;
            font-size: 12px;
        }

        .floating select {
            font-size: 13px !important;
            color: #353535;
            padding-left: 1px !important;
        }

        @media only screen and (max-width: 600px) {
            .award-card {
                width: 327px !important;
            }
        }
    </style>
@endpush
<form id="msform" class="step_form audit_step_form mb-5" onsubmit="ercAuditForm(this);return false;">
    @csrf
    <input type="hidden" name="page_url" value="{{ request()->path() }}">
    <div class="sf-title text-center">
        <h4 class="mx-auto text-center"><b>Find out if you qualify!</b></h4>
    </div>
    <fieldset>
        <div class="form-card">
            <div class="row">
                <div class="floating col-sm-12">Have you claimed the ERC?
                    <select class="bank_account_type floating__input form-control" id="field_1"
                        name="w2_employees_audit" data-name="ercfee_ii_invoice_payment_type" required
                        style="border-bottom:1px solid #ced4da;">
                        <option value="default">Please Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                        <option value="Unsure">Unsure</option>
                        {{-- <option value="51 - 100">51-100</option>
                        <option value="101 - 500">101-500</option> --}}
                    </select>
                    <div class="error_field_1" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12">Have you received an audit or IDR from the IRS regarding your ERC?
                    <select class="bank_account_type floating__input form-control" id="field_3"
                        name="negative_impact_audit" data-name="ercfee_ii_invoice_payment_type" required>
                        <option value="default">Please Select</option>
                        <option value="Yes">Yes</option>
                        <option value="No">No</option>
                        <option value="Unsure">Unsure</option>
                    </select>
                    <div class="error_field_3" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12 pb-2 pt-3" >How many quarters did you claim?<br>
                   <div class="row pt-2">
                    <div class="col-md-6">
                        <input type="checkbox" id="Q1" name="q2_2020" value="q2_2020">
                        <label for="Q1">Q2 2020</label><br>
                    </div>
                    <div class="col-md-6">
                        <input type="checkbox" id="Q2" name="q3_2020" value="q3_2020">
                        <label for="Q2">Q3 2020</label><br>
                    </div>
                   </div>
                   <div class="row">
                    <div class="col-md-6">
                        <input type="checkbox" id="Q3" name="q4_2020" value="q4_2020">
                        <label for="Q3">Q4 2020</label><br>
                    </div>
                    <div class="col-md-6">
                        <input type="checkbox" id="Q4" name="q1_2021" value="q1_2021">
                        <label for="Q4">Q1 2021</label><br>
                    </div>
                   </div>
                   <div class="row">
                    <div class="col-md-6">
                        <input type="checkbox" id="Q4" name="q2_2021" value="q2_2021">
                        <label for="Q4">Q2 2021</label><br>
                    </div>
                    <div class="col-md-6">
                        <input type="checkbox" id="Q4" name="q3_2021" value="q3_2021">
                        <label for="Q4">Q3 2021</label><br>
                    </div>
                   </div>
                    <div class="error_field_4" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12 pb-2">In what state is the primary business located?
                    <select class="floating col-sm-12 bank_account_type form-control" name="state_audit" id="field_5" required>
                        <option value="default">Please Select</option>
                        <option value="Alabama">Alabama</option>
                        <option value="Alaska">Alaska</option>
                        <option value="Arizona">Arizona</option>
                        <option value="Arkansas">Arkansas</option>
                        <option value="California">California</option>
                        <option value="Colorado">Colorado</option>
                        <option value="Connecticut">Connecticut</option>
                        <option value="Delaware">Delaware</option>
                        <option value="Florida">Florida</option>
                        <option value="Georgia">Georgia</option>
                        <option value="Hawaii">Hawaii</option>
                        <option value="Idaho">Idaho</option>
                        <option value="Illinois">Illinois</option>
                        <option value="Indiana">Indiana</option>
                        <option value="Iowa">Iowa</option>
                        <option value="Kansas">Kansas</option>
                        <option value="Kentucky">Kentucky</option>
                        <option value="Louisiana">Louisiana</option>
                        <option value="Maine">Maine</option>
                        <option value="Maryland">Maryland</option>
                        <option value="Massachusetts">Massachusetts</option>
                        <option value="Michigan">Michigan</option>
                        <option value="Minnesota">Minnesota</option>
                        <option value="Mississippi">Mississippi</option>
                        <option value="Missouri">Missouri</option>
                        <option value="Montana">Montana</option>
                        <option value="Nebraska">Nebraska</option>
                        <option value="Nevada">Nevada</option>
                        <option value="New Hampshire">New Hampshire</option>
                        <option value="New Jersey">New Jersey</option>
                        <option value="New Mexico">New Mexico</option>
                        <option value="New York">New York</option>
                        <option value="North Carolina">North Carolina</option>
                        <option value="North Dakota">North Dakota</option>
                        <option value="Ohio">Ohio</option>
                        <option value="Oklahoma">Oklahoma</option>
                        <option value="Oregon">Oregon</option>
                        <option value="Pennsylvania">Pennsylvania</option>
                        <option value="Rhode Island">Rhode Island</option>
                        <option value="South Carolina">South Carolina</option>
                        <option value="South Dakota">South Dakota</option>
                        <option value="Tennessee">Tennessee</option>
                        <option value="Texas">Texas</option>
                        <option value="Utah">Utah</option>
                        <option value="Vermont">Vermont</option>
                        <option value="Virginia">Virginia</option>
                        <option value="Washington">Washington</option>
                        <option value="West Virginia">West Virginia</option>
                        <option value="Wisconsin">Wisconsin</option>
                        <option value="Wyoming">Wyoming</option>
                    </select>

                    <div class="error_field_5" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
                <div class="floating col-sm-12 pb-2">Who helped you claim the ERC?

                    <input class="form-control" required name="erc_claim_company_name" type="text" placeholder="Company Name*">
                    <label class="floating__label" data-content="Full Name *"></label>
                    <div class="error_field_5" style="color:red;    margin-top: -12px;font-size:11px;display: none;">
                        This field is
                        mandatory</div>
                </div>
            </div>
            <div class="">
                <div class="floating col-sm-12 col-md-12">
                    <input class="form-control" required name="full_name_audit" type="text" placeholder="Full Name*">
                    <label class="floating__label" data-content="Full Name *"></label>
                </div>
            </div>
            <div class="audit-form-email">
                <div class="floating col-sm-6 col-md-6">
                    <input class=" form-control" required name="email_audit" type="email" placeholder="Email *">
                    <label class="floating__label" data-content="Email *"></label>
                </div>

                <div class="floating col-sm-6 col-md-5">
                    <input class="form-control" placeholder="Phone" type="tel" name="phone_no_audit" id="phoneW"
                        {{-- pattern="(?:\(\d{3}\)|\d{3})[- ]?\d{3}[- ]?\d{4}"  --}} maxlength="14"
                        title="US based Phone Number in the format of: (123) 456-7890" required />
                </div>

            </div>
            <div class="text-center">
                <input type="submit" name="submit" class="action-button" id="contact-audi-submit" value="Submit"
                    style="width: 36%; text-align:center;" />
            </div>
    </fieldset>
</form>

@push('bottom_script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript">
        function ercAuditForm(form) {
            $.ajax({
                url: '{{ url('audit-tax') }}',
                type: 'post',
                data: $(form).serialize(),
                success: function(data) {
                    Swal.fire({
                        title: "Thank you!",
                        text: "Please Check your email for more details !",
                        icon: "success",
                        confirmButtonColor: '#FF6A00',

                    });
                },
                error: function() {
                    alert('Something went wrong, please try again later.')
                }
            });
            form.reset();
        }
    </script>

    <script type="text/javascript">
        $('.sticker_slick').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 1500,
            arrows: false, // Adds arrows to sides of slider
            dots: false// Adds the dots on the bottom
        });
    </script>
@endpush
