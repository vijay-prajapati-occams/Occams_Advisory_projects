<style>
    .eor-form-inner-box {
        margin-top: 60px;
        padding: 45px;
        width: 100%;
        color: #868686;
        font-size: 13px;
        font-weight: 600;
        background: #fff;
        border-radius: 26px;
        box-shadow: 6px 6px 25px rgba(0, 0, 0, 0.3);
    }

    .eor-submit-btn {
        background-color: #FF6A00;
        text-decoration: none;
        color: #fff;
        border-radius: 25px;
        padding: 10px 28px;
        border: none;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .eor-submit-btn:hover {
        background-color: #e65c00;
        /* darker orange on hover */
    }
</style>

<div class="eor-form-inner-box ">
    <h1 class="heading-4 text-center mb-4">
        <span class="new-color">We'd like to know more about you</span>
    </h1>
    <form onsubmit="submitEorForm(this);return false;">
        @csrf
        <input type="hidden" name="page_url" value="{{ request()->fullUrl() }}">

        <div class="row mb-3">
            <div class="col">
                <input type="text" required class="form-control" name="full_name" placeholder="Full name*">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <input type="email" required class="form-control" name="email" placeholder="Email*">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <input type="tel" required class="form-control" name="phone_number" placeholder="Phone Number*"
                    inputmode="tel">
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <input type="text" required class="form-control" name="company_name" placeholder="Company Name*">
            </div>
        </div>

        <div class="pb-4">
            <input type="submit" class=" cta-font eor-submit-btn" id="eor-submit-btn" value="Submit" style="" />
        </div>
    </form>
</div>



@push('bottom_script')

    <script type="text/javascript">
    function submitEorForm(form) {
        $.ajax({
            url: "{{ url('/eor') }}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                alert(res?.message || 'Email sent successfully!');
                form.reset(); // <-- This clears all input fields
            },
            error: function(error) {
                alert('Something went wrong, please try again later');
            }
        });
    }
</script>
@endpush
