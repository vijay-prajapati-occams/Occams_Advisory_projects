@extends('layouts.new-layout')

@section('title', 'Maximize Your Savings with the Research & Development Tax Credit for 2024')

@section('meta_description',
    "Uncover the benefits of the R&D Tax Credit for 2024. From reducing both federal and state
    tax liabilities to enhancing your company's profitability, learn how this credit can have a significant impact on your
    business.")

@section('meta_keywords',
    'Research & Development Tax Credit 2024,R&D credit benefits,Federal and state tax
    savings,Effective tax rate reduction,Profit retention,Small business tax advantages,R&D tax incentives')

    @push('top_css')
        <style>
            .tax_img_cntr img {
                border-radius: 50%;
            }

            .accordian .card_1 .card-header h3 {
                font-size: 16px !important;
            }
        </style>
    @endpush

@section('content')
    <section class="main_bnr">
        <div class="container">
            <div class="row rnd_top_txt_left mb-150">
                <div class="col-md-8 res_dev">
                    <div class="">
                        <p><i>Claim your</i></p>
                        <h1><span>Research &</span><br><span>Development</span> </h1>
                        <h3>Tax Credit Now!</h3>
                        <div class="step_main_btn pt-3">

                            <a href="#sch_free_c" class="apponmt-btn-white book-free-transp"
                                style="background-color: #ffffff !important;font-weight: 500 !important;"><span
                                    class="btn-text-apponmt">Schedule a Free call<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-lg pb-3 form_padd_mob">
                    <form id="msform" class="step_form_rnd" onsubmit="researchAndDevelopmentForm(this);return false;">
                        @csrf
                        <div class="sf-title text-center">
                            <h4 class="mx-auto my-auto" style="color:#155DAB;"><b>Find out if you qualify!</b></h4>
                        </div>
                        <!-- <p id="form-head-title"><b>Step 1 of 2</b></p> -->
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div> <br>
                        <fieldset>
                            <div class="form-card">
                                <div class="row">
                                    <div class="floating col-sm-12 mb-3">Do you build or improve products, software, or
                                        processes? <span style="color:red;">*</span>
                                        <select class="bank_account_type floating__input form-control" id="field_1"
                                            name="field_1" data-name="ercfee_ii_invoice_payment_type" required
                                            style="border-bottom:1px solid #ced4da;">
                                            <option value="default">Please Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                            <option value="Unsure">Unsure</option>
                                        </select>
                                        <i class="fa fa-chevron-down"></i>
                                        <div class="error_field_1"
                                            style="color:red;    margin-top: -12px;font-size:11px;display: none;">This field
                                            is
                                            mandatory</div>
                                    </div>
                                    <div class="floating col-sm-12 mb-3">Is your work based on engineering, software, or
                                        hard
                                        science? <span style="color:red;">*</span>
                                        <select class="bank_account_type floating__input form-control" id="field_2"
                                            name="field_2" data-name="ercfee_ii_invoice_payment_type" required>
                                            <option value="default">Please Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                            <option value="Unsure">Unsure</option>
                                        </select>
                                        <i class="fa fa-chevron-down"></i>
                                        <div class="error_field_3"
                                            style="color:red;    margin-top: -12px;font-size:11px;display: none;">This field
                                            is
                                            mandatory</div>
                                    </div>
                                    <div class="floating col-sm-12 mb-3">Do you test different versions or prototypes? <span
                                            style="color:red;">*</span>
                                        <select class="bank_account_type floating__input form-control" id="field_3"
                                            name="field_3" data-name="ercfee_ii_invoice_payment_type" required>
                                            <option value="default">Please Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                            <option value="Unsure">Unsure</option>
                                        </select>
                                        <i class="fa fa-chevron-down"></i>
                                        <div class="error_field_4"
                                            style="color:red;    margin-top: -12px;font-size:11px;display: none;">This field
                                            is
                                            mandatory</div>
                                    </div>
                                    <div class="floating col-sm-12 mb-3">Are you asking questions like "How do we develop
                                        it?" or
                                        "Do we have the capability to develop it?" <span style="color:red;">*</span>
                                        <select class="floating col-sm-12 bank_account_type form-control" name="field_4"
                                            id="field_4" required>
                                            <option value="default">Please Select</option>
                                            <option value="Yes">Yes</option>
                                            <option value="No">No</option>
                                            <option value="Not Sure">Not Sure</option>
                                        </select>
                                        <i class="fa fa-chevron-down"></i>
                                        <div class="error_field_5"
                                            style="color:red;    margin-top: -12px;font-size:11px;display: none;">This field
                                            is
                                            mandatory</div>
                                    </div>
                                </div>
                            </div> <br> <input type="button" name="next" id="btn_next" class="next action-button"
                                style=" width: 30%;" value="Next" />
                        </fieldset>
                        <fieldset class="fieldset-2">
                            <div class="form-card form-card_2">
                                <div class="row">
                                    <div class="floating_rnd col-sm-12 col-md-12">
                                        <input class="floating__input form-control" required name="full_name" type="text"
                                            placeholder="Full Name here*">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="floating_rnd col-sm-12 col-md-12">
                                        <input class="floating__input form-control" required name="ees_number"
                                            type="number" placeholder="Number of EEs*">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="floating_rnd col-sm-12 col-md-12">
                                        <input class="floating__input form-control" required name="email_id"
                                            type="email" placeholder="Email*">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="floating_rnd col-sm-12 col-md-12">

                                        <input type="tel" id="mobile_code" name="phone_number"
                                            maxlength="20"
                                            inputmode="tel"
                                            class="form-control" placeholder="Phone Number (US)">
                                    </div>
                                </div>
                            </div>
                            <div class="terms-step-form">
                                <p>Terms of Service *</p>
                                <label class="" for="">
                                    <input type="checkbox" required id="" name=""
                                        value="By checking this, you agree to our Terms and Privacy policy.">
                                    By checking this, you
                                    agree to our Terms and Privacy policy.</label>
                                <label class="" for="">
                                    <input type="checkbox"
                                        value="Check this box if you want to receive future information from us regarding small businesses.">Check
                                    this box if you want to receive future information from us regarding small
                                    businesses.</label>
                            </div> <br>
                            <input type="button" name="previous" id="previous-page"
                                class="previous action-button-previous" value="Previous" style="width: 30%;" required/>
                            <input type="submit" name="submit" class="action-button" id="contact-submit"
                                value="Submit" style="width: 30%;" />
                    </form>
                </div>
            </div>
        </div>
        <div class="container mt-3">
            <div class="snd_sec">
                <div class="row">
                    <div class="col-md-1"></div>
                    <div class="col-md-10">
                        <h2>Save thousands of dollars in taxes</h2>
                        <h4>All thanks to the work you’re already doing.</h4>
                    </div>
                    <div class="col-md-1"></div>
                </div>
            </div>
        </div>
    </section>
    <section class="two_sec_spacing">
        <div class="container tax_credit_list">
            <div class="row">
                <div class="col-md-6 text-center trd_sec_img">
                    <img src="assets/images/Research-&-Development-Tax-Credit.gif" class="img-fluid">
                </div>
                <div class="col-md-6">
                    <div class="trd_sec">
                        <h1 class="mb-3">Why Fast-Growing Companies Choose Occams for <br> R&D Tax Credit</h1>
                        {{-- <h3>The R&D credit does the following:</h3> --}}
                        <ul class="fst_rnd_list">
                            <li>Instant Cash Flow: Reduce federal and state tax liabilities immediately.</li>
                            <li>Maximize Profit: Keep more of your revenue to reinvest in your team.</li>
                            <li>Startup Friendly: Offset up to $250k of FICA payroll taxes even if you aren't profitable
                                yet.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="blue_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-7">
                    <div class="tax_expert tax_exp_txt">
                        <h1>Talk with our</h1>
                        <h2>Tax Experts today!</h2>
                        <p>What if you could save thousands of dollars in taxes – all thanks to the work you’re already
                            doing? Through R&amp;D tax credits, you can.</p>
                        <div class="blue_btn_size">
                            <!-- <a href="#sch_free_c"><button class="blue_btn " fdprocessedid="i3o5s">Book a Free
                                                                                            Consultation<i class="fas fa-arrow-right"></i></button></a> -->
                            <a href="#sch_free_c" class="apponmt-btn-white book-free-transp"
                                style="background-color: #0087bd !important; color: #ffffff !important; border-radius: 20px; border: 2px solid #ffffff !important;"><span
                                    class="btn-text-apponmt">Book a Free
                                    Consultation<i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="row">
                        <div class="col-md-6 text-center tax_img_cntr">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Anupan-Stayasheel_1.webp"
                                alt=" Anupam Satyasheel" width="200" height="200">
                            <a href="https://www.linkedin.com/in/anupamsatyasheel/" target="_blank">
                                <p class="tax_expert_p"><i class="fa-brands fa-linkedin linked_anupam"></i> Anupam
                                    Satyasheel <br>22+ Years Experience</p>
                            </a>
                        </div>
                        <div class="col-md-6 text-center tax_img_cntr">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-9-copy_1.webp"
                                alt=" David King" width="200" height="200">
                            <a href="https://www.linkedin.com/in/thekingconsulting/" target="_blank">
                                <p class="tax_expert_p"><i class="fa-brands fa-linkedin"></i> David King <br>20+ Years
                                    Experience</p>
                            </a>
                        </div>
                        <div class="col-md-6 text-center tax_img_cntr">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/04/Occams-Day-1-Westin-12-copy_1.webp"
                                alt=" Josh Westfall" width="200" height="200">
                            <a href="https://www.linkedin.com/in/joshwestfall/" target="_blank">
                                <p class="tax_expert_p"><i class="fa-brands fa-linkedin"></i> Josh Westfall <br>5+ Years
                                    Experience</p>
                            </a>
                        </div>
                        <div class="col-md-6 text-center tax_img_cntr">
                            <img src="https://occamsadvisory.com/blog/wp-content/uploads/2024/03/Priyanka-B-1.webp"
                                alt=" Priyanka Bathwal" width="200" height="200">
                            <a href="https://www.linkedin.com/in/priyanka-bathwal-54708365/" target="_blank">
                                <p class="tax_expert_p"><i class="fa-brands fa-linkedin"></i> Priyanka Bathwal <br>12+
                                    Years
                                    Experience</p>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-md-1"></div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    <section class="eligible_sec_main">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center are-you-aligible-img">
                    <img src="assets/images/Are-You-Eligible.gif" class="">
                </div>
                <div class="col-md-6 txt_sec eligi_padd_mob">
                    <div>
                        <h1>Are You Eligible?</h1>
                        <h3>You Don't Need a Lab Coat to Qualify.</h3>
                        <p>If you’re solving technical problems, you’re doing R&D. From software startups to construction
                            firms,
                            if you are iterating on a design or process, the IRS owes you a credit. We specialize in finding
                            the
                            'hidden' R&D in your daily operations.</p>
                        <p>R&D tax credits can be carried forward to offset future income tax liability. Typically, credits
                            that cannot be used immediately will carry forward for up to 20 years. Also, companies can often
                            claim the R&D tax credit retroactively by filing amended returns.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    <section class="list_main_spacing">
        <div class="container point_sec">
            <div class="row">
                <h1>Examples of R&D activities include but are not limited to the following:</h1>
                <div class="col-md-2"></div>
                <div class="col-md-4 eligi_padd_mob">
                    <ul class="snd_rnd_list">
                        <li>Developing or engineering a new or improved product, process, formula, or software</li>
                        <li>Evaluating the feasibility of a product, process, formula, or software</li>
                        <li>Developing engineering architecture</li>
                        <li>Developing experimental models & prototypes</li>
                        <li>Testing an experimental product, process,formula, or software</li>
                        <li>Beta testing</li>
                        <li>Improving processes or the manufacturability of a product</li>
                    </ul>
                </div>
                <div class="col-md-4 eligi_padd_mob">
                    <ul class="snd_rnd_list">
                        <li>Technical design reviews</li>
                        <li>Participating in technical meetings</li>
                        <li>Documenting the results of research</li>
                        <li>Maintaining research equipment</li>
                        <li>Compiling research data</li>
                        <li>Fabricating experimental models</li>
                        <li>Experimenting with innovative technologies</li>
                        <li>Creating more efficient and environmentally </br>friendly designs</li>
                        <li>Supervising technical personnel engaged in R&D</li>
                    </ul>
                </div>
                <div class="col-md-2"></div>
            </div>
        </div>
    </section>
    <section class="grey_bg">
        <div class="container fth_sec">
            <div class="row">
                <h1 style="margin-bottom: 40px;">
                    R&D Tax Credit Criteria
                </h1>
            </div>
            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-4 rnd_box_3 criteria_box">
                    <div class="criteria_txt">
                        <img src="assets/images/Qualified-Purpose.gif" class="">
                        <h2>The Innovation Test</h2>
                        <hr>
                        <p>You are creating something new or making it better/faster/stronger.</p>
                    </div>
                </div>
                <div class="col-md-4 rnd_box_3 criteria_box">
                    <div class="criteria_txt">
                        <img src="assets/images/Technological-in-nature.gif">
                        <h2>The Science Test</h2>
                        <hr>
                        <p>Your work relies on code, engineering, or physical sciences.</p>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row">
                <div class="col-md-2"></div>
                <div class="col-md-4 rnd_box_3 criteria_box">
                    <div class=" criteria_txt">
                        <img src="assets/images/Technical-Uncertainty.gif">
                        <h2>The Uncertainty Test</h2>
                        <hr>
                        <p>The solution wasn't obvious when you started.</p>
                    </div>
                </div>
                <div class="col-md-4 rnd_box_3 criteria_box">
                    <div class="criteria_txt">
                        <img src="assets/images/Process-of-experimentation.gif">
                        <h2>The Trial-and-Error Test</h2>
                        <hr>
                        <p>You tested, prototyped, or compared different versions.</p>
                    </div>
                </div>
                <div class="col-md-2"></div>
            </div>
        </div>
    </section>
    <section>
        <div class="container mt-5 pt-5" id="sch_free_c">
            <div class="row">
                <div class="col-md-12 book-a-free text-center home-globally">
                    <h1><span class="text_line" style="font-size:24px; color:#ee783b; font-weight:550;">BOOK</span> <br>
                        <span style="font-size:36px; color:#0087bd; line-height:0.9 !important;">A Free Consultation</span>
                    </h1>
                    <p class="para_cal"
                        style="text-align:center;color: #afafaf; font-size: 14px; margin-bottom:0px !important; padding-bottom: 20px !important;">
                        Book a no-obligation 15-minute consult and join thousands of other business that we are helping
                        qualify for the program</p>
                </div>
                <iframe src="https://calendly.com/d/csr6-p3r-rt3/r-d-tax-credit-discovery-call" width="320px" height="720px"
                    frameborder="0" style=" border-radius: 22px;"></iframe>
                <script type="text/javascript" src="https://assets.calendly.com/assets/external/widget.js" async></script>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    <section class="org_bg">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <h1>Documentation</h1>
                    <h2>Claiming the R&D tax credit could become easier by maintaining proper documentation. <br>Learn what
                        documents you will need to get the claim.</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 doc_sec text-center">
                    <img src="assets/images/Documentation.gif">
                </div>
                <div class="col-md-6">
                    <ul class="doc_list">
                        <li>Payroll information and timesheets for employees directly involved in R&D and for employees or
                            managers supervising them</li>
                        <li>General ledger reports listing which business expenses and supplies were related to R&D</li>
                        <li>Copies of contracts and invoices paid to any contractors who do third-party research for you
                        </li>
                        <li>Timekeeping records for work plans, payroll, meetings, and any other activities to prove they
                            were related to R&D</li>
                        <li>Design drawings, test records, blueprints, progress reports, marketing materials and any other
                            documentation that shows the process and impact of your research</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    <section class="mobile_display_none">
        <div class="container blue_bg blu_sec">
            <div class="row">
                <div class="col-md-6">
                    <div>
                        <h2>Fostering America Innovation & Job Creation</h2>
                        <h4>White paper for 2026 on Research & Development Tax Credit.</h4>

                        <a href="" data-toggle="modal" data-target="#download_now" class="orange_button mt-2"
                            style="position: relative;top: 20px;"><span class="btn-text-orange">Download
                                for FREE<i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-6 book_img">
                    <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/04-2048x1365.png">
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    <section class="mobile_display_block rnd_book_sec">
        <div class="container">
            <div class="blue_bg_mobile">
                <div class="row">
                    <div class="blu_sec_mobile">
                        <div class="col-md-12 book_img_mobile">
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2023/07/04-2048x1365.png"
                                style="min-height: auto; width: 100%;">
                        </div>
                        <div class="col-md-12">
                            <h2>Fostering America Innovation & Job Creation</h2>
                            <h4>White paper for 2024 on Research & Development Tax Credit.</h4>
                        </div>
                        <div class="rnd_cta">
                            <div class="col-md-12">

                                <a href="" data-toggle="modal" data-target="#download_now"
                                    class="orange_button mt-2" style="position: relative; top: 5px; left: 50px;">
                                    <span class="btn-text-orange">Download
                                        for FREE<i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>
    <div class="container rnd_faq">
        <div class="row">
            <div class="col-md-12">
                <h1><strong>– FAQ’s</strong></h1>
                <div class="accordian pt-5">
                    <div class="card_1">
                        <div class="card-header">
                            <h3>What is the R&D tax credit?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Established in 1981, this incentive rewards US-businesses for investing in research and
                                development (R&D) activities. This incentive lowers the income tax liability for businesses
                                that develop new or improve existing products, processes, software, or formulas.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>How do I know if I qualify?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>The definition of qualified activities is pretty broad. Because of this, there is no cookie
                                cutter industry or company profile that determines eligibility. If you have developed a
                                product, process, software, or formula that relies on either physical, biological,
                                engineering, or computer science, it’s very likely you qualify.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>How much is it worth?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>On average, you get back <b>10% of every dollar</b> spent on wages, contractors, and cloud
                                infrastructure. For many clients, this is a 6-figure injection of capital.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>How do I use this credit?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>The R&D tax credit is designed to lower a company’s tax liability. For established
                                businesses, it is used as a direct dollar-for-dollar reduction of your income tax liability.
                            </p>
                            <p>If you’re a startup, you may have the option to use this credit against the employer’s
                                portion of social security taxes up to $250,000 per year. To be eligible as a qualified
                                startup, you must be within your first five years of gross receipt, and be under $5 million
                                in gross receipts for the tax year in consideration.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>I won’t have an income tax liability for this year. Is it still worth it to claim this
                                credit?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>Yes! These credits have a 20 year carry forward period to be used against future income tax
                                liabilities. </p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>How do I claim this credit?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>You claim this credit by filing an additional tax form along with your company’s annual tax
                                filing. Occams will prepare the necessary additional tax forms for you, and you will provide
                                them to your CPA to be filed alongside your annual filing.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>I’ve never claimed this credit before. Can I go back and claim for previous years?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>You can amend previous tax returns to claim any unclaimed credits. Based on the statute of
                                limitations for amending previous returns, you can go back up to 3 years to claim the R&D
                                credit.</p>
                            <p>In doing so, you may potentially get a refund based on income taxes you paid in those years,
                                or you can carry forward those credits to future years.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>I already have a CPA. Is this something they can do for me?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>We love working with CPAs. Think of your CPA as your General Practitioner and Occams as your
                                R&D Surgeon. We provide the specialized study and final forms; your CPA simply attaches them
                                to your return.</p>

                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>Is this a one-time thing?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>No. This credit can be claimed for every year in which you incur R&D expenses. There is no
                                limit to the number of times you can claim this credit, and there is no cap on the amount.
                            </p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>What is the process to claim the credit?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>There are two important parts to an R&D tax credit study: substantiation and calculation. Our
                                team of experts will help you build the case for why you qualified for the R&D credit
                                (substantiation), and work with you build the financial framework to calculate your credit.
                                We try to take on most of the heavy lifting so you don’t have to. The timeline varies from
                                company to company, but traditionally a study takes about 3-4 weeks.</p>
                        </div>
                    </div>
                    <div class="card_1">
                        <div class="card-header">
                            <h3>What do I do if I get audited?</h3>
                            <span class="fa fa-plus"></span>
                        </div>
                        <div class="card-body">
                            <p>As long as your filing does not contain errors, you are guaranteed to receive a credit based
                                on the expenses you claimed. However, the IRS may request documentation to prove that your
                                expenses meet the criteria for qualified research. This is what we’re building during our
                                process.</p>
                            <p>We make sure your R&D claim is bulletproof. Even if the IRS disagrees with the amount of your
                                credit, they won’t charge you penalties or interest, just the difference in calculation.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
    <div class="spacing"></div>

    {{-- <x-forms.download-erc-brochure /> --}}
    <x-forms.download-rnd-brochure />
    {{-- <x-forms.exit-popup /> --}}

@stop

@push('bottom_script')
    <script type="text/javascript">
        function researchAndDevelopmentForm(form) {
            const fullName = form.querySelector('[name="full_name"]');
            const eesNumber = form.querySelector('[name="ees_number"]');
            const email = form.querySelector('[name="email_id"]');
            const termsCheckbox = form.querySelector('.terms-step-form input[type="checkbox"][required]');

            if (!fullName || !eesNumber || !email || !termsCheckbox ||
                !fullName.value.trim() ||
                !eesNumber.value.trim() ||
                !email.value.trim() ||
                !termsCheckbox.checked) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Fields Missing',
                    text: 'Please complete all required fields in Step 2 before submitting.',
                    confirmButtonText: 'Close'
                });
                return;
            }

            const requiredSelects = form.querySelectorAll('select[required]');
            requiredSelects.forEach((select) => {
                select.setCustomValidity(select.value === 'default' ? 'Please select an option.' : '');
            });

            if (!form.checkValidity()) {
                form.reportValidity();
                Swal.fire({
                    icon: 'warning',
                    title: 'Required Fields Missing',
                    text: 'Please fill all required fields before submitting.',
                    confirmButtonText: 'Close'
                });
                return;
            }

            $.ajax({
                url: '{{ url('research-and-development') }}',
                type: 'post',
                data: $(form).serialize(),
                success: function(data) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: data.message || 'Email sent successfully!',
                        confirmButtonText: 'Close'
                    }).then(() => {
                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                            return;
                        }
                        form.reset();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: xhr.responseJSON?.message || 'Something went wrong, please try again later.',
                        confirmButtonText: 'Close'
                    });
                }
            });
        }
    </script>
@endpush
