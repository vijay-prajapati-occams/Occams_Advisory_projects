<?php
$title = "Debt Relief America";
$meta = "";
$metakeyword = "";
include "header.php";
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<style>
    .step-content {
        display: none;
    }

    .step-content.active {
        display: block;
    }

    .button-selected {
        background-color: #000 !important;
        color: #fff !important;
    }

    .step-form-inner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        height: 55vh;
    }

    .step-form-inner h1 {
        letter-spacing: -4px;
        text-transform: capitalize;
        padding-right: 4.5rem;
        font-size: 6.5rem;
        line-height: .9;
    }

    .step-form-inner h3 {
        letter-spacing: -1.5px;
        font-size: 3.125rem;
        font-weight: 500;
        line-height: 1;
        margin: 35px 0px;
    }

    .cta-button {
        background-color: #f2f4f9;
        color: #000;
        border-radius: 12px;
        font-size: 16px;
        padding: 8px 16px;
        font-weight: 500;
        transition: all 0.5s ease-in-out;
    }

    .cta-button:hover {
        background-color: #000;
        color: #fff;
    }

    .next-button {
        border: 1px solid #3052ff;
        background-color: #3052ff;
        color: #fff;
        text-align: center;
        text-transform: capitalize;
        border-radius: 4rem;
        justify-content: center;
        align-items: center;
        padding: .75rem 2.5rem;
        font-weight: 400;
        transition: all .3s;
        margin-top: 20px;
    }

    .next-button:hover {
        background-color: #fff;
        color: #3052ff;
        border: 1px solid #3052ff;
    }

    .step-form-inner form input {
        background-color: #f2f4f9;
        color: #000;
        border: 1px solid #eee;
        border-radius: 2rem;
        min-height: 3rem;
        margin-bottom: .75rem;
        padding: .5rem 1rem;
        width: 100%;

    }
</style>


<div class="container" id="get-started-form">
    <div class="row">
        <div class="step-form-inner">
            <!-- Left Side Content -->
            <div class="col-lg-6">
                <div id="content-step-1" class="step-content active">
                    <h1>Let’s get started</h1>
                </div>
                <div id="content-step-2" class="step-content">
                    <h1>Soon, you'll get back on track</h1>
                </div>
                <div id="content-step-3" class="step-content">
                    <h1>Great, we’re almost ready</h1>
                </div>
            </div>

            <!-- Right Side with Progress Bar and Questions -->
            <div class="col-lg-5">
                <!-- Progress Bar -->
                <div class="progress mb-3">
                    <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 33%;"
                        aria-valuenow="33" aria-valuemin="0" aria-valuemax="100">Step 1 of 3</div>
                </div>

                <!-- <form class="mt-4" id="multiStepForm" method="POST"> -->
                <div id="question-step-1" class="step-content active">
                    <h3>How much debt does your business have?</h3>
                    <div id="button-container" class="mb-3">
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">Under
                            $20k</button>
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">$20K
                            -
                            $50K</button>
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">$50K
                            -
                            $100K</button>
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">$100K+</button>
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">$500K+</button>
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">$1M+</button>
                        <button type="button" class="btn cta-button m-1" onclick="selectOption(this)">$5M+</button>
                    </div>
                    <button type="button" class="btn next-button" onclick="nextStep(2)">Next Step</button>
                </div>
                <div id="question-step-2" class="step-content">
                    <h3>Do you have any unsecured business loans or MCAs?</h3>
                    <button type="button" class="btn cta-button m-1" onclick="handleYesNoClick(true)">Yes</button>
                    <button type="button" class="btn cta-button m-1" onclick="handleYesNoClick(false)">No</button>

                    <p id="thank-you-message" class="no-text" style="display: none;">Thank you for your interest in
                        Debt Relief America Resolve. Unfortunately, at this time, we are only able to assist businesses
                        with
                        multiple MCAs with debt amounts of more than $20,000.</p>

                    <div class="mt-3">
                        <button type="button" class="btn next-button" onclick="nextStep(1)">Previous</button>
                        <button type="button" class="btn next-button" id="next-step-2">Next Step</button>
                    </div>
                </div>
                <div id="question-step-3" class="step-content">
                    <form method="POST">
                        <div class="row">
                            <div class="col-lg-12">
                                <input type="text" placeholder="Company Name" name="company_name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" placeholder="First Name" name="first_name" required>
                            </div>
                            <div class="col-lg-6">
                                <input type="text" placeholder="Last Name" name="last_name" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <input type="email" placeholder="Email" name="email_id" required>
                            </div>
                            <div class="col-lg-6">
                                <input type="tel" placeholder="Phone Number" name="phone_number" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12 d-flex">
                                <input style="width:12%;" type="checkbox" name="check_box" id="check_box" required>
                                <label style="font-size:12px; padding-left:30px;" for="check_box">
                                    By selecting the checkbox, you consent to receive communications by text message
                                    or
                                    emails from Debt Relief America Resolve. Message and data rates may apply. Carriers
                                    are
                                    not
                                    liable for delayed or undelivered messages. Message frequency varies per user.
                                    You
                                    can unsubscribe anytime. Click for our privacy policy.
                                </label>
                            </div>
                        </div>

                        <button type="button" class="btn next-button" onclick="nextStep(2)">Previous</button>
                        <button type="submit" class="btn next-button" name="submit">Finish</button>

                    </form>


                </div>
                <!-- </form> -->
            </div>
        </div>
    </div>
</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>


<script>
    const applyNow = document.querySelector('#apply-now-btn');

    applyNow.setAttribute('disabled', 'true');

    applyNow.removeAttribute('href');

    applyNow.style.opacity = '0.5';
    applyNow.style.cursor = 'not-allowed';
</script>

<script>
    let selectedOption = null;

    function selectOption(button) {
        const buttons = document.querySelectorAll('#button-container .btn');
        buttons.forEach(btn => btn.classList.remove('button-selected'));
        button.classList.add('button-selected');
        selectedOption = button.textContent;
    }

    function handleYesNoClick(isYes) {
        const thankYouMessage = document.getElementById('thank-you-message');
        const nextButton = document.getElementById('next-step-2');

        if (isYes) {
            thankYouMessage.style.display = 'none';
            nextButton.textContent = 'Next Step';
        } else {
            thankYouMessage.style.display = 'block';
            nextButton.textContent = 'Contact Us Anyway';
        }

        // Ensure nextStep(3) is called only once and avoid re-binding
        nextButton.onclick = () => nextStep(3);
    }

    function nextStep(step) {
        if (step === 2 && !selectedOption) {
            alert('Please select an option before proceeding.');
            return;
        }

        document.querySelectorAll('.step-content').forEach(content => content.classList.remove('active'));
        document.getElementById(`content-step-${step}`).classList.add('active');
        document.getElementById(`question-step-${step}`).classList.add('active');

        updateProgressBar(step);
    }

    function updateProgressBar(step) {
        const progressBar = document.getElementById('progress-bar');
        const progressPercentage = step * 33; // Assuming each step is roughly 33%
        progressBar.style.width = `${progressPercentage}%`;
        progressBar.setAttribute('aria-valuenow', progressPercentage);
        progressBar.textContent = `Step ${step} of 3`;
    }

    document.getElementById('multiStepForm').onsubmit = function (event) {
        event.preventDefault();
        alert('Thank you! Your form has been successfully submitted.');
        this.submit(); // Submit form after the alert
    };

</script>



<?php
include "footer.php";
?>

<?php

if (isset($_POST['submit'])) {
    // $mailto = "bipin.singh@occamsadvisory.com, ritu.goel@mindclaire.com";
    $mailto = "Info@debtreliefamerica";
    $fromEmail = "Info@debtreliefamerica";

    // Sanitize input data
    $company_name = htmlspecialchars($_POST['company_name']);
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email_id = htmlspecialchars($_POST['email_id']);
    $phone_number = htmlspecialchars($_POST['phone_number']);


    $subject = "Enquiry Debt Relief America";

    // Email body I will receive
    $message = "Company Name: " . $company_name . "\n\n"
        . "First Name: " . $first_name . "\n\n"
        . "Last Name : " . $last_name . "\n\n"
        . "Email Id  : " . $email_id . "\n\n"
        . "Phone Number: " . $phone_number . "\n\n";

    // Email headers
    $headers = "From: " . $fromEmail;

    // PHP mailer function
    $result1 = mail($mailto, $subject, $message, $headers);


    if ($result1) {
        echo "<script>alert('Your message was sent successfully!');</script>";
    } else {
        echo "<script>alert('Sorry! Message was not sent, try again later.');</script>";
    }
}
?>