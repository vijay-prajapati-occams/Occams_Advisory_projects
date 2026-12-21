@extends('layouts.new-layout')

@section('title', 'self Employed Tax Credit')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
    <style>
        .setc-banner {
            background-color: #0087BD;

        }

        .setc-head {
            padding: 50px 0px;
        }

        .setc-head h1 {
            text-align: center;
            color: white;
            font-size: 65px;
            font-weight: 700;
        }

        .setc-head h2 {
            text-align: center;
            color: white;
            font-size: 30px;
            font-weight: 500;
        }

        .setc-note {
            display: flex;
            justify-content: center;
            gap: 100px;

        }

        .setc-note-left h1 {
            color: black;
        }

        .blue-text {
            color: #0087BD;
        }

        .setc-note-right {
            background-color: #0087BD;
            border-radius: 12px;
            padding: 10px 30px 0px 30px;
        }

        .setc-note-right h1 {
            color: white;
            font-size: 30px;
            font-weight: 600;
        }

        .setc-note-right p {
            color: white;
            padding: 0px !important;
            margin: 0px !important;
        }

        .setc-quest h1 {
            font-size: 40px;
            font-weight: 600;
        }

        .setc-quest p {
            color: black;
            font-size: 21px;
            line-height: 33px;
        }

        .setc-eligible-head h1 {
            text-align: center;
            font-size: 65px;
            font-weight: 700;
        }

        .setc-eligible-head h2 {
            text-align: center;
            color: black;
            font-size: 30px;
            font-weight: 400;
        }

        .setc-list p {
            font-size: 30px;
            color: black;
            font-weight: 600;
            padding: 0px !important;
            margin: 0px !important;
        }

        .setc-list ul {
            padding: 0px 0px 0px 23px;
            font-size: 20px;
            font-weight: 400;
        }

        .setc-list ul li {
            line-height: 40px
        }

        .grey-text {
            color: grey;
            font-weight: 700;
        }

        .grey-text-two {
            color: grey;
        }

        .qualify-list {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .qualify-list-box {
            box-shadow: 0px 0px 10px 0px grey;
            border-radius: 12px;
            padding: 16px 18px 0px 30px;
        }

        .qualify-list-box h1 {
            font-size: 30px;
            font-weight: 700;
        }

        .qualify-list-box p {
            font-size: 16px
        }

        .text-underline-span {
            text-decoration: underline;
        }

        .who-qualify {
            background-color: #0087BD;
            border-radius: 12px;
            padding: 10px 10px 10px 10px;
        }

        .who-qualify h2 {
            color: white;
            text-align: center;
            font-size: 25px;
        }

        .who-qualify h1 {
            color: white;
            font-size: 30px;
            text-align: center;

        }

        .detc-deadline-head {
            display: flex;
            justify-content: space-between;
        }

        .detc-deadline h1 {
            color: black;
            font-size: 22px;
            padding-top: 25px;
        }

        .check-qualify p {
            padding: 0px !important;
            margin: 0px !important;
            font-size: 25px;
            font-weight: 600;
            text-align: center;
        }

        .check-qualify h1 {
            font-size: 60px;
            font-weight: 700;
            text-align: center;
        }

        .check-box-setc p {
            font-size: 21px;
            line-height: 30px;
            color: black;
            padding: 0px !important;
            margin: 0px !important;
        }

        .check-box-setc-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .quest-box-secnd {
            padding-top: 30px;
        }

        .quest-box-secnd h1 {
            font-size: 35px;
            font-weight: 600;
        }

        .quest-box-secnd p {
            padding: 0px !important;
            margin: 0px !important;
            font-size: 20px;
        }

        .setc-last-sec-section {
            background-color: #0087BD;
        }

        .setc-last-sec {
            padding: 40px 80px;

        }

        .setc-last-sec h1 {
            font-size: 60px;
            text-align: center;
            font-weight: 600;
            color: white;
        }

        .setc-last-sec h2 {
            font-size: 40px;
            text-align: center;
            font-weight: 600;
            color: white;
            padding-bottom: 30px;
        }

        .setc-last-sec p {
            color: white;
            font-size: 20px;
            text-align: left;
            line-height: 30px;
        }
    </style>
@endpush

@section('content')
    <section class="setc-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto setc-head">
                    <h1>What is SETC?</h1>
                    <h2>The <b>Self-Employed Tax Credit (SETC)</b> is a result of the <b>Families First Coronavirus Response
                            Act (FFCRA)</b>. The FFCRA was created to provide compensation for the Self-employed and Solo
                        Proprietors who paid taxes and were unable to work due to the effects of COVID-19 in 2020 or 2021.
                    </h2>
                </div>
            </div>
        </div>
    </section>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto setc-note">
                <div class="col-md-6 setc-note-left">
                    <h1>This includes if you had to miss <span class="blue-text">any</span> day of work because... </h1>
                </div>
                <div class="col-md-5  setc-note-right">
                    <h1>Please Note</h1>
                    <p>No COVID-19 tests are required, and we at Occams have all the government orders to support your
                        claim by State, City, and County.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="setc-quest">
                    <h1>You Had Symptoms</h1>
                    <p>You had COVID-19 symptoms, COVID-19 related illness, had COVID-19, were told to
                        quarantine because of government orders, took time off for COVID-19 vaccination
                        appointments, experienced side effects from the COVID-19 vaccines, or were exposed
                        to or affected by COVID-19.</p>
                </div>

                <div class="setc-quest">
                    <h1>You Had to Care for Someone Else</h1>
                    <p>You had to care for someone (a friend, a neighbor, or relative) who had COVID-
                        19 symptoms, had COVID-19 related illness, had COVID-19, were told to quarantine
                        because of government orders, took them to their vaccine appointments, had to
                        care for them due to the side effects from COVID-19 vaccines, or were exposed to or
                        affected by COVID-19.
                    </p>
                </div>

                <div class="setc-quest">
                    <h1>You Had to Care for Your Child / Children</h1>
                    <p>You had to care for a child or children (under the age of 18) whose school or
                        childcare closed or moved to remote/virtual learning due to COVID-19, were sick
                        with COVID-19 at home, took them to their vaccine appointments, had to care for
                        them due to the side effects from COVID-19 vaccines, were advised to quarantine
                        due to COVID-19, or were exposed to or affected by COVID-19.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto setc-eligible-head">
                <h1>Who Qualifies for SETC?</h1>
                <h2>All Individuals with Non-W2 Income Qualify.</h2>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto qualify-list">
                <div class="col-md-6 setc-list">
                    <p>This Includes:</p>
                    <ul>
                        <li>Self Employed</li>
                        <li>1099 Contractors</li>
                        <li>Sole Proprietors</li>
                        <li>Single Member LLC</li>
                        <li>Filed Schedule C or SE</li>
                        <li>Self-Employed Couples <br>
                            who filed jointly</li>
                    </ul>
                </div>
                <div class="col-md-5 qualify-list-box">
                    <h1>Do you fall into one of <br>
                        these categories?</h1>
                    <p><span class="grey-text">Great!</span> 90% of those mentioned above
                        who had to take time off work in 2020 or
                        2021 due to COVID-related circumstances
                        qualify for the SETC refund.</p>
                </div>

            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-8 mx-auto who-qualify">
                <h2>If you are one of those who qualify...</h2>
                <h1>You could receive up to <span class="text-underline-span">$32,220</span> for individuals and
                    <span class="text-underline-span">$64,440</span> for couples who filed jointly.
                </h1>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <h1><span class="blue-text">Apply</span> Before the Deadline and Before Funds Run Out</h1>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto detc-deadline-head">
                    <div class="col-md-5 detc-deadline">
                        <h1><span class="grey-text-two">First Deadline to Apply: </span> <br>April 15th, 2024</h1>
                        <h1><span class="grey-text-two">Missing the first deadline means losing
                                46% of your refund. <b>That’s nearly half of
                                    the money owed to you!</b></span></h1>
                    </div>
                    <div class="col-md-6 detc-deadline">
                        <h1><span class="grey-text-two">Moreover, the IRS has allocated a limited
                                amount of funds for the SETC refund,
                                meaning <b>it’s first come, first serve.</b> </span></h1>
                        <h1><span class="grey-text-two">When this allocated money runs out,
                                there will be no more refunds available,
                                even if you are eligible.
                            </span></h1>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <h1 class="blue-text text-center mt-4">This is why it’s so important you file ASAP.</h1>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto check-qualify">
                <p><span class="blue-text">It takes only 5 minutes</span></p>
                <h1>Checking if You Qualify</h1>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto check-box-setc-head ">
                    <div class="col-md-7 check-box-setc">
                        <p>Visit <a
                                href="https://portal.occamsadvisory.com/eligibility/?ref=43613">https://portal.occamsadvisory.com/eligibility/?ref=43613</a>
                            or click
                            the button to see if you, like 90% of self-employed and
                            sole proprietors, qualify in just 3 steps.</p>
                    </div>
                    <div class="col-md-3">
                        <a href="https://portal.occamsadvisory.com/eligibility/?ref=43613" target="_blank"
                            class="blue-button"><span class="btn-text">Check If You Qualify Now<i
                                    class="fas fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 1: </span>Answer a Quick & Easy Questionnaire</h1>
                    <p>Fill out our super fast and easy questionnaire by clicking the button above</p>
                </div>

                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 2: </span>Input the Dollar Amount Closest to Your Net
                        Income for 2020 and 2021</h1>
                    <p>If your net income for 2019 was higher than 2020, use that instead. This is a strategy
                        in the SETC tax code used to secure you a higher refund.
                    </p>
                </div>

                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 3: </span>Input the Number of Days You Missed Work Due to
                        COVID-19 For Each Year</h1>
                    <p>You are allowed to allocate up to 110 days for caring for your child and up to 20 days
                        for personal care and taking care of someone else. Remember, two half days can
                        count as one day. Each day of work missed due to COVID-19 related circumstances
                        will increase your SETC amount, so be sure to account for it all. And remember, as
                        we’ve said before, no COVID test is required. </p>
                    <br>
                    <p>When using our SETC Calculator and in our questionnaire to input days, you’ll notice
                        many more ways to qualify and see first hand how the estimate for your SETC refund
                        will change in real time as you select days. Remember, this is only an estimate. In order
                        to know your exact SETC refund amount, we’ll need to look at your application and
                        calculate based on the tax returns you provide.</p>
                </div>

            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <dib class="col-md-10 mx-auto d-flex justify-content-end">
                <div class="col-md-5  setc-note-right">
                    <h1>And Don’t Forget...</h1>
                    <p style="padding-bottom: 10px !important;">No COVID-19 tests are required, and we at Occams have all the government orders to
                        support your claim by State, City, and Country.
                    </p>
                </div>
            </dib>
        </div>
    </div>

    <div class="spacing"></div>

    <section class="setc-banner">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto setc-head">
                    <h1>How to Apply with Occams</h1>
                    <h2>We have simplified the application process for you. Once you submit your questionnaire, and
                        receive your estimate, you’ll be ready to begin the filing process which can be found here:</h2>

                </div>
            </div>
            <div class="row">
                <div class="col-md-10 mx-auto mb-5 d-flex justify-content-center">
                    <a href="https://portal.occamsadvisory.com/eligibility/?ref=43613" target="_blank"
                        class="blue-button"><span class="btn-text">Check If You Qualify Now<i
                                class="fas fa-arrow-right"></i></span></a>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">
                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 1: </span>: Submit Your Tax Returns with Your ID</h1>
                    <p>The first step is collecting and submitting your 2019, 2020, and 2021 tax returns
                        along with a a valid US ID. Your refund will be calculated based on the number of days
                        you had to miss work due to COVID and the taxes you have already paid for these
                        years. If you made amendments to your 2019, 2020, or 2021 returns already, known as
                        1040x, then we’ll ask for you to upload those as well.
                    </p>
                </div>

                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 2: </span>: Sign Our Client Agreement</h1>
                    <p>Signing our agreement authorizes us to do your calculations, review, and put together
                        your SETC application. Signing the agreement ensures you will receive our 100% money
                        back guarantee, and give you the option to select our A++ and AA+ Errors & Omissions
                        Professional Liability Insurance, Audit Defense Protection, and 150+ page Due Dilligence
                        Report that includes a copy of your application. </p>
                </div>

                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 3: </span>: We’ll Review & Amend Your Return in 24-48 Hours</h1>
                    <p>Next, our expert staff will then review and amend your return within 24-48 hours. Our
                        experts are fast, but extremely thorough. If all is in order, you’ll receive your exact
                        SETC refund amount in two days or less. </p>
                </div>

                <div class="quest-box-secnd">
                    <h1><span class="grey-text-two">Step 4: </span>: Approve Our Small Fee Based On Your SETC Amount</h1>
                    <p>The last step is to approve our small fee based on your guaranteed SETC refund amount.
                        You’ll have flexible payment options available via Paypal.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="spacing"></div>

    <section class="setc-last-sec-section">
        <div class="container">
            <div class="row">
                <div class="col-md-10 mx-auto setc-last-sec">
                    <h1>And That’s It!</h1>
                    <h2>Its that easy to get your <br>
                        SETC Refund from the IRS</h2>

                    <p><b>The Key Takeaway: DON’T MISS THE DEADLINE!</b></p>

                    <p>There’s a lot of info in this small guide and we want to
                        make sure you understand that the most important
                        takeaway is that you make certain NOT to miss that first
                        deadline on <b>April 15th, 2024.</b> We know funds are limited
                        and it’s first come first serve, but losing 46% of your
                        refund because you missed the deadline is also a big
                        loss.</p>

                    <p>We can’t stress enough how essential it is to get your
                        SETC filed professionally, expediently, and accurately.
                        With Occams, you have a top-rated licensed, registered,
                        and IRS compliant tax accounting firm on your side. </p>

                    <p>We deliver on all of the above, and much more.</p>

                    <p>We never want you to take our word for it, or of the
                        thousands of reviews of our happy clients. Give us a
                        chance to show you why we’re one of the best.</p>
                </div>
            </div>
        </div>
    </section>
    <div class="spacing"></div>

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto">

                <div class="setc-last-sec">
                    <h1 style="color: black;">Frequently Asked Questions</h1>
                </div>
                <div class="accordian">


                    <div class="card_1">
                        <div class="card-header">
                            <h3>DoI have to be self-employed to file for the tax credit refund?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body active">
                            <p>Absolutely! This particular tax credit refund is designed with self-employed individuals in
                                mind. It's also a great fit for small business owners, freelancers, and anyone working as a
                                1099 contractor. It's all about giving a helping hand to those who run their own show in the
                                business world.</p>
                        </div>
                    </div>


                    <div class="card_1">
                        <div class="card-header">
                            <h3>Can I claim SETC tax credits if I am also a W2 employee?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Yes, you can! If you've got self-employment income alongside your W2 earnings in 2020 or
                                2021, you're in the running for SETC tax credits. Just remember, if you received FFCRA wages
                                through your employer, we'll need to adjust your SETC credit accordingly to avoid double
                                benefits. And if your employee benefits don't cover everything, you might still be able to
                                claim extra credits based on your self-employment.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Is the Self-Employed Tax Credit (SETC) taxable?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>No, it's not. Here's the good news: unlike Paycheck Protection Program (PPP) and the Employee
                                Retention Tax Credit (ERTC), the Self-Employed Tax Credit (SETC) is not considered taxable
                                income. This means when you claim SETC, it doesn't add to your tax burden the way PPP and
                                ERTC might have. It's a financial perk without the extra tax strings attached.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Does filing for SETC tax credits impact filing my 2023 income taxes?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Actually, no. Filing for the SETC tax credit won't affect your 2023 income tax filings at
                                all. To access these credits, our in-house team of accountants will amend your previously
                                filed taxes for 2020 and/or 2021. This means the process is retroactive and doesn't touch
                                your 2023 tax situation. It's a separate adjustment to your past filings, ensuring that your
                                2023 taxes remain unaffected.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>If the tax payer and spouse both have self-employed income, can they both get the max
                                $32,220 if they each qualify for the max?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Absolutely! If both spouses have self-employed income and individually qualify, they can each
                                receive the maximum SETC of $32,220. However, it's important to note that they cannot share
                                qualifying COVID days for children. Each spouse must meet the eligibility criteria based on
                                their own separate self-employed activities and COVID-impacted days. This allows both
                                individuals to fully benefit from the credit, provided their individual circumstances align
                                with the SETC requirements.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>How much of a tax credit can I expect to receive?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The size of your SETC tax credit hinges on a few key elements:</p>
                            <ul>
                                <li>Your Schedule C or SE Net Income: This is drawn from your 2019, 2020, and 2021 tax
                                    returns. Your net income plays a major role in shaping the credit amount.</li>
                                <li>Days Affected by COVID-19: This includes any days you were sick or had to quarantine due
                                    to COVID-19.</li>
                                <li>Caring for a COVID-19 Affected person: If you spent time caring for someone impacted by
                                    COVID-19, this is factored in.</li>
                                <li>Remote/Virtual learning, School Closures: If schools or daycare centers were closed or
                                    unavailable and you had to care for a minor child, this too influences your credit.</li>
                            </ul>
                            <p>These elements collectively contribute to determining the tax credit you can expect. For a
                                precise calculation, you might want to use a specialized tax credit calculator or consult a
                                tax expert.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What are the fees I have to pay Occams and how do I pay them?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The Client fee is a percentage of your total SETC refund. Our team of tax professionals will
                                qualify, calculate and prepare all required paperwork ensuring your SETC application is
                                filed within IRS compliance. We consider all tax codes and tax laws required to do this
                                properly.</p>

                            <p>Fees are due once your application is complete and ready to file. Fees can be paid all at
                                once or you can opt to pay in installments through PayPal.</p>

                            <p>For fees equaling $1,500 or less, choose to pay over 6 months interest free or in (4)
                                interest free installments starting at the time of filing, with (3) subsequent repayments
                                every 15 days.</p>

                            <p>For larger refunds with Client fees greater than $1,500, you can finance your payments
                                monthly with PayPal Pay Later. The “Pay Monthly” installment application is quick and
                                simple.</p>

                            <p>With this option you may select to pay over the course of 6, 12, or 24 months. You must also
                                have a PayPal account in good standing or open a PayPal account to apply. If you do not see
                                monthly option available on your account, please contact PayPal directly.</p>

                            <p>Please note: It is not required to have a PayPal account to make a payment upfront, you can
                                use your debit card or credit card at checkout.</p>

                            <p>Our Guarantee: If you do not receive your tax credit for any reason, we will reimburse you
                                any fees paid.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is PayPal Pay Later and what are my advantages?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Paying with PayPal pay later is quick and simple. It offers an affordable option for clients
                                to pay over 2, 6, 12, or 24 months. Even though Clients generally receive their SETC checks
                                in less than 4 months, they are not required to pay off their PayPal installments.</p>

                            <p>Many clients opt to choose a 24 month pay later plan. An invoice of $2,000 on this plan would
                                have an estimated monthly payment of $85. SETC checks arrive within 4 months so the
                                estimated monthly payments amount would total $340 before checks arrive.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Do I absolutely need a PayPal account to pay the fees?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>To pay your Client fee without logging into a PayPal account, you may simply select the
                                “debit or credit card” button in the Client portal invoice page.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the difference between SETC and FFCRA?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>While SETC (Self-Employed Tax Credit) and FFCRA (Families First Coronavirus Response Act) are
                                both born from the same legislative umbrella aimed at providing COVID-19 relief, there's a
                                neat distinction in their applicability:</p>

                            <ul>
                                <li>SETC: A Special Focus for the Self-Employed</li>
                                <li>FFCRA: The Employee-Oriented Counterpart</li>
                            </ul>

                            <p>So, while they share a common goal of easing the COVID-19 burden, SETC and FFCRA divvy up
                                their support based on your employment status SETC for the self-starters and FFCRA for the
                                employed brigade</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Will I have to do a lot of paperwork to file by SETC with you?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Not at all. It's really straightforward – just select your days in our questionnaire. Then,
                                upload your 2019 to 2021 tax returns and a copy of your driver’s license, and sign our
                                agreement. That's it! We handle the rest, ensuring a smooth and stress-free process for you.
                            </p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the FFCRA tax credit program?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The FFCRA (Families First Coronavirus Response Act) is a federal response to COVID-19,
                                originally passed in March 2020. It started by aiding employers with W-2 employees, offering
                                paid sick leave and unemployment benefits. By December 2020, under the CARES Act, it
                                expanded to include the self-employed, freelancers, and gig workers, providing them with tax
                                credits for lost work due to COVID-19. This broadened its scope, making it a comprehensive
                                support system during the pandemic.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>How much is the FFCRA credit?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The FFCRA tax credit can reach up to a substantial $32,220.00, with its calculation rooted in
                                your self-employed net earnings for both 2020 and 2021.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Why haven't I heard of the FFCRA tax credits before?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>It's not uncommon to be in the dark about the FFCRA tax credits. Initially, the focus of the
                                FFCRA was on employers with W-2 employees. When the CARES Act came into play later in the
                                same year, expanding these tax credits to include the self-employed, it didn't get the
                                spotlight it deserved.</p>

                            <p>This lack of widespread publicity is a key reason why many self-employed individuals remain
                                unaware of their entitlement to these credits. In fact, research indicates that over 80% of
                                self-employed persons are still in the dark about their eligibility for the FFCRA tax
                                credits.</p>

                            <p>Staying abreast of such updates is crucial, especially when they can have a significant
                                financial impact.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Is this similar to the PPP program?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The PPP (Paycheck Protection Program) and the FFCRA (Families First Coronavirus Response Act)
                                are indeed both responses to the economic fallout of COVID-19, but they cater to different
                                needs.</p>

                            <p>PPP's Role: The PPP is all about bolstering small businesses. It does this by offering loans,
                                which can be forgiven if used primarily for payroll and other eligible expenses. It's
                                essentially a financial lifeline for businesses to keep their teams employed during the
                                pandemic's challenging times.</p>

                            <p>FFCRA's Focus: On the other hand, FFCRA is not about loans but about providing tax credits.
                                These credits are applied to taxes that individuals, especially the self-employed and
                                employers, have already paid. Unlike the PPP, which is designed to support businesses
                                directly, FFCRA is more individual-focused, offering relief to people impacted by COVID-19
                                related work disruptions.</p>

                            <p>While both play crucial roles in pandemic relief, their mechanisms of support differ
                                significantly - one through loans for businesses and the other through tax credits for
                                individuals</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Is the SETC tax credit based on gross self-employed income or net self-employed income?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>When determining eligibility for the SETC (Self-Employed Tax Credit), it's your net
                                self-employed income that's under the microscope. This means you need to have a positive net
                                income, which is your earnings after all allowable business deductions, for either 2019,
                                2020, or 2021. Additionally, your eligibility hinges on having specific days that qualify
                                under the COVID-related criteria. It's this combination of positive net income and
                                qualifying days that shapes your eligibility for the SETC.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>How is the credit amount determined?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The amount of the tax credit you can receive is determined through a combination of specific
                                criteria:</p>
                            <p>Income and Days Affected by COVID-19: Your average daily self-employment income and the
                                number of days you missed work due to COVID-related issues, like quarantine or symptoms, are
                                pivotal. This is used to calculate your potential credit.</p>
                            <p>Child Care Credit Calculation: If you took leave for childcare, your credit is the lesser of
                                your average daily self-employment income or $511 per day.</p>
                            <p>Self-Employment Work Interruption Credit: If you missed work due to personal COVID-19 issues
                                or caregiving, the credit is the lesser of two-thirds of your daily income or $200 per day.
                            </p>
                            <p>Net Income and Caregiving Factors: Your net income reported on Schedule C for the tax years
                                2019-2021, the days you were sick or quarantined, and the time spent caregiving due to
                                COVID-19, including periods when schools or daycare were closed, all play a role in the
                                calculation.</p>
                            <p>Our Client Portal simplifies this process, guiding you through these factors and helping
                                calculate your maximum FFCRA tax credit. For a quick estimate, our online Tax Credit
                                Calculator can provide an accurate assessment of your eligibility and the likely credit
                                amount.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the average FFCRA refund people receive?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>The average FFCRA refund received by Occams customers typically stands at around $15,000.
                                This figure, specific to Occams clientele, offers insight into the substantial relief
                                that the FFCRA program has provided to individuals affected by the pandemic. It's important
                                to note that this amount can vary based on individual circumstances, but for Occams
                                customers, $15,000 is the average benchmark.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>How will I receive my FFCRA refund?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Get ready for a nice surprise in your mailbox! The IRS will dispatch a check for your 2020
                                and/or 2021 FFCRA tax credit directly to the address linked with your Occams account. It's
                                like getting a special delivery just for you. But, keep in mind, if you've got any
                                outstanding tax dues, the IRS will play the balancing act - using your refund to square off
                                these liabilities first.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>How long does it take to receive a refund?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Eagerly awaiting your refund? Let's break down the timeline: Once you've filed for your FFCRA
                                credit, the IRS typically takes up to three weeks to give you a nod of acceptance. Think of
                                it as the IRS giving your application a thumbs up. But the real countdown begins after this
                                acceptance – it can take 16 to 20 weeks for your refund to make its grand entrance, via
                                check.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What if I have questions or need assistance during the process?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>If you find yourself with questions or in need of assistance as you navigate through the
                                process, don't worry, we've got your back! Our dedicated customer service team is like your
                                personal support squad, ready to jump in and make sure your experience is as smooth and
                                stress-free as possible.</p>

                            <p>No matter where you are in the process, if you hit a snag or just need some clarification,
                                we're only a message or a call away. Our team is always on standby, eager to assist you with
                                any inquiries or concerns. Reach out to us through our designated channels, and we'll be
                                right there to guide you, ensuring you have all the information and support you need. We're
                                here to make your journey through this process as straightforward and hassle-free as we can.
                                Your peace of mind is our top priority!</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Is there an extensive amount of paperwork to complete?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>No need to worry about overwhelming paperwork. Our process is straightforward and secure:</p>

                            <p>Effortless Agreement Signing: You'll receive a secure email to sign our “Client Agreement”
                                electronically. Quick and easy!</p>

                            <p>Minimal Documentation: Just upload your tax returns for 2019, 2020, and 2021, along with your
                                driver’s license and a secondary photo ID for compliance.</p>

                            <p>We Handle the Details: Once your documents are uploaded, our team takes over, managing
                                everything from amendments to maximizing your entitlements.</p>

                            <p>Already Filed Your Taxes? If you've filed your 2020 and 2021 returns but need amendments for
                                additional credits, we're here to help with that too.</p>

                            <p>That's it! We aim to make this process as seamless and efficient as possible for you.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Are there any deadlines for claiming the FFCRA tax credits?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Clock's ticking, but there's still time! Here's the lowdown on those crucial FFCRA tax credit
                                deadlines:</p>

                            <p>2020 Returns: The magic date for your 2020 tax return is April 15, 2024. It's your key
                                opportunity to claim those FFCRA credits for 2020.</p>

                            <p>2021 Returns: For your 2021 tax return, circle April 15, 2025, in your calendar. That's your
                                deadline to get those credits for 2021.</p>

                            <p>And here's a handy rule of thumb: You've got either three years from the original due date of
                                your return or two years from when you paid the tax (whichever comes later) to make any
                                amendments for claiming or adjusting your FFCRA credits. So, if you're looking to tweak your
                                2020 or 2021 returns for some extra credit, keep these dates in mind.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Is FFCRA a loan or a grant!</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>FFCRA (Families First Coronavirus Response Act) isn't a loan and not quite a grant either.
                                Think of it as a tax credit – a way to get back some of the taxes you've already paid.
                                Here’s how it stands out:</p>

                            <p>Refund, Not a Loan: Since it's a tax credit, it functions as a refund of taxes you've already
                                contributed, not as a borrowed amount you need to repay.</p>

                            <p>Mimics Paid Leave Expenses: The structure of FFCRA credits mirrors the kind of support that
                                mandatory paid leave provides to employees. It’s geared to cover expenses similar to those
                                incurred during paid leave.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Does filing for FFCRA tax credits have any impact on filing my 2023 income taxes?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Worry not about your 2023 tax filings when claiming FFCRA tax credits – they're like two
                                ships passing in the night, not affecting each other. Here's the lowdown:</p>

                            <p>Separate Lanes: Filing for FFCRA credits is a journey back in time, revisiting your 2020 and
                                2021 tax filings. It's all about making tweaks to those years, not the upcoming 2023 tax
                                season.</p>

                            <p>Expert Navigation: Our CPA crew is like your time-travel team, diving into your past filings
                                (2020 and 2021) to skillfully amend them for FFCRA credits. They ensure everything's
                                shipshape without causing ripples in your 2023 tax voyage.</p>

                            <p>Smooth Sailing for 2023: Your 2023 tax filing remains unaffected, cruising along its usual
                                course. So, you can breathe easy and focus on the here and now, knowing your past and future
                                tax journeys are well taken care of.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>

                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Who qualifies for the FFCRA tax credits?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>To be eligible for FFCRA tax credits, here's what you need:</p>

                            <p>Your Work Profile: You should be self-employed - think sole proprietors, independent business
                                owners, 1099 contractors, freelancers, gig workers, or single-member LLCs.</p>

                            <p>Tax Filing Details: You must have filed a Schedule SE with your IRS Tax Form 1040 for either
                                2020 or 2021, showing positive net income and having paid self-employment tax on your
                                earnings.</p>

                            <p>COVID-Related Work Absence: The key reason for missing work should be COVID-19 related, like
                                being under a government-imposed quarantine or isolation order, or following a doctor's
                                recommendation to self-quarantine.</p>

                            <p>If you tick these boxes, you're likely in the zone for FFCRA tax credits. Need more info or
                                have other questions? Just let me know!</p>
                        </div>
                    </div>



                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>



                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What qualifies as a reason for claiming FFCRA?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>To qualify for FFCRA tax credits, it's essential that your work as a self-employed individual
                                was interrupted due to specific COVID-related reasons. These include:</p>

                            <p>Quarantine Orders: Being unable to work because of quarantine or isolation orders imposed by
                                a government agency</p>

                            <p>Self-Quarantine Advice: Following a recommendation by a healthcare provider to
                                self-quarantine.</p>

                            <p>Symptoms and Diagnosis: Experiencing COVID-19 symptoms and seeking a medical diagnosis or
                                awaiting test results.</p>

                            <p>Vaccination and Side Effects: Missing work due to getting vaccinated against COVID-19 or
                                dealing with its side effects.</p>

                            <p>Virtual school and School Closure Challenges: Caring for children during school or daycare
                                closures caused by the pandemic.</p>

                            <p>Caring for Affected Others: Providing care for a family member who is dealing with COVID-19
                                related issues.</p>

                            <p>These criteria cover a broad spectrum of COVID-19 impacts, from health concerns to caregiving
                                responsibilities, ensuring comprehensive support through the FFCRA.</p>

                            <p>If you have more questions or specific aspects you'd like further information on, feel free
                                to ask!</p>
                        </div>
                    </div>



                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>



                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>Are there any limitations for the SETC?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>Absolutely, there are a few key limitations to the Self-Employed Tax Credit (SETC) that are
                                worth keeping in mind:</p>

                            <p>Not a Full Payout with Other Benefits: If you've already received wages from an employer for
                                sick or family leave in 2020 or 2021, don't expect to hit the SETC jackpot. Your SETC amount
                                gets trimmed down by the FFCRA wages you pocketed.</p>

                            <p>Unemployment Benefits Affect the Equation: Also, if you received unemployment benefits during
                                these years, your SETC calculation needs to sidestep these days. It's all about ensuring
                                you're not double-dipping from the benefit pool.</p>

                            <p>Residency Matters: And remember, SETC isn't just for anyone. You need to be a U.S. citizen,
                                permanent resident, or a qualifying resident alien to get in on this.</p>

                            <p>Income Limits in Play: There's also an income ceiling to consider. Earning beyond a certain
                                threshold might nudge you out of the SETC eligibility zone.</p>

                            <p>Geographical Variations: Different countries have their own spin on SETC rules. It's wise to
                                consult a tax professional or dig into your country's tax guidelines to see where you stand.
                            </p>

                            <p>So, while SETC offers a valuable financial cushion, it's not a one-size-fits-all deal.
                                Knowing these limitations helps you realistically assess what you can expect from this
                                credit.</p>
                        </div>
                    </div>


                    {{-- <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>


                    <div class="card_1 mb-5">
                        <div class="card-header">
                            <h3>What is the IRS' definition of being considered "self-employed"?</h3>
                            <span class="fa fa-minus"></span>
                        </div>
                        <div class="card-body">
                            <p>You're considered self-employed by the IRS if:</p>

                            <p>You operate as a sole proprietor or independent contractor. You're a member of a partnership
                                conducting a trade or business. You run any form of business yourself, including part-time
                                or gig work.</p>

                            <p>Note: Self-employment income on Form 1040-SE is key for SETC eligibility. General partners'
                                income counts from all business income, while limited partners' income is only from
                                guaranteed service payments. For amendments, you can use 2019 or 2020 income for 2020, and
                                2020 or 2021 income for 2021 filings.</p>
                        </div>
                    </div>
 --}}


                    <div class="m-b-180">
                    </div>
                </div>
            </div>
        </div>
    @stop

    @push('bottom_script')
    @endpush
