<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* ... Your Existing Styles ... */
    .checklist-form-container {
        position: relative;
        padding: 30px;
        background: #fff;
        border-radius: 12px;
        max-width: 100%;
        margin: 0 auto;
    }

    .checklist-form-container h1 {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        text-align: center;
        margin-bottom: 25px;
        margin-top: 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-stack {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .custom-input {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        font-size: 16px;
        transition: all 0.3s ease;
        background-color: #f9f9f9;
    }

    .custom-input:focus {
        outline: none;
        border-color: #F36B21;
        background-color: #fff;
        box-shadow: 0 0 0 3px rgba(243, 107, 33, 0.1);
    }

    .pop-up-btn {
        width: 100%;
        padding: 14px;
        background-color: #F36B21;
        color: white;
        border: none;
        border-radius: 8px;
        text-align: center;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.1s ease;
    }

    .pop-up-btn:hover {
        background-color: #d85a16;
    }

    .pop-up-btn:active {
        transform: scale(0.98);
    }

    .pop-up-btn:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }

    .custom-close {
        position: absolute;
        top: 15px;
        right: 15px;
        background: transparent;
        border: none;
        font-size: 24px;
        color: #999;
        cursor: pointer;
        line-height: 1;
        transition: color 0.3s;
    }

    .custom-close:hover {
        color: #333;
    }

    @media only screen and (max-width: 600px) {
        .modal-dialog {
            transform: translateY(45%) !important;
        }
    }

    /* FIX: Style adjustments for the Phone Input Library */
    .iti {
        width: 100%;
    }

    .iti__flag {
        background-image: url("https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/img/flags.png");
    }

    @media (-webkit-min-device-pixel-ratio: 2),
    (min-resolution: 192dpi) {
        .iti__flag {
            background-image: url("https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/img/flags@2x.png");
        }
    }
</style>

<div class="modal fade" id="download-eor-checkout" tabindex="-1" role="dialog" aria-labelledby="basicModal"
    aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content popup_container">
            <div class="container">
                <div class="row">
                    <div class=" col-md-12">

                        <form onsubmit="checklist(this); return false;" class="checklist-form-container">
                            @csrf
                            <input type="hidden" name="page_url" value="{{ request()->path() }}">
                            <button type="button" class="custom-close" data-bs-dismiss="modal" data-dismiss="modal"
                                aria-label="Close">&times;</button>

                            <h1>Free EOR Checklist</h1>

                            <div class="form-stack">
                                <div>
                                    <input type="text" class="custom-input" required name="name"
                                        placeholder="Your Name">
                                </div>

                                <div>
                                    <input type="email" id="email" class="custom-input" required name="email"
                                        placeholder="Work Email Address">
                                </div>

                                <div>
                                    <input type="tel" id="phone" class="custom-input" required name="phone">
                                </div>

                                <div>
                                    <button type="submit" name="download-eor-checkout" class="pop-up-btn">Download
                                        Now</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@push('bottom_script')
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>

    <script type="text/javascript">
        // --- A. Initialize Phone Input (Automatic ISD Detection) ---
        const phoneInput = document.querySelector("#phone");
        const iti = window.intlTelInput(phoneInput, {
            initialCountry: "auto",
            separateDialCode: true, // Shows +91 separate from input
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
            geoIpLookup: function(callback) {
                fetch("https://ipapi.co/json")
                    .then(function(res) {
                        return res.json();
                    })
                    .then(function(data) {
                        callback(data.country_code);
                    })
                    .catch(function() {
                        callback("us");
                    });
            }
        });

        // --- B. Force "Only Numbers" in Phone Input ---
        phoneInput.addEventListener('input', function(e) {
            var x = e.target.value.replace(/\D/g, '').match(/(\d{0,20})/);
            e.target.value = !x[2] ? x[1] : x[1];
        });


        // --- C. Main Form Submission Logic ---
        function checklist(form) {

            // 1. Validations

            // EMAIL VALIDATION (Regex)
            const emailField = document.getElementById('email');
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

            if (!emailRegex.test(emailField.value)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Email',
                    text: 'Please enter a valid email address.',
                    confirmButtonColor: '#F36B21'
                });
                return; // Stop execution
            }

            // PHONE VALIDATION (Using Library)
            if (!iti.isValidNumber()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Phone',
                    text: 'Please enter a valid phone number.',
                    confirmButtonColor: '#F36B21'
                });
                return; // Stop execution
            }

            // 2. Prepare Data (Get Full Number with ISD)
            // We need to overwrite the 'phone' field in the serialized data with the full number (e.g., +919876543210)
            let formData = $(form).serializeArray();

            // Find the phone field and update its value to the Full International Number
            formData.find(item => item.name === 'phone').value = iti.getNumber();


            // 3. UI: Change button to "Sending..."
            const btn = $(form).find('.pop-up-btn');
            const originalText = btn.text();
            btn.text('Sending...').prop('disabled', true);

            // 4. Send AJAX
            $.ajax({
                url: "{{ url('/checklist') }}",
                type: "POST",
                data: formData, // Send the modified data
                success: function(res) {
                    btn.text(originalText).prop('disabled', false);

                    if (res.status == 200) {
                        $('#download-eor-checkout').modal('hide');
                        $(form)[0].reset();

                        Swal.fire({
                            icon: 'success',
                            title: 'Sent Successfully!',
                            text: 'The checklist has been sent to your email.',
                            confirmButtonColor: '#F36B21',
                            confirmButtonText: 'Awesome!'
                        });

                        if (res.download_url) {
                            var link = document.createElement('a');
                            link.href = res.download_url;
                            link.setAttribute('download', 'eor-checklist.pdf');
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: res.message || 'Something went wrong.',
                            confirmButtonColor: '#F36B21'
                        });
                    }
                },
                error: function(error) {
                    btn.text(originalText).prop('disabled', false);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong, please try again later.',
                        confirmButtonColor: '#F36B21'
                    });
                }
            });
        }
    </script>
@endpush
