@extends('layouts.new-layout')

@section('title', "Occam's Advisory FAQs | Answers to Your Business Consulting Questions")

@section('meta_description', "Find answers to your questions about business consulting with Occam's Advisory's comprehensive FAQs, covering a range of topics to support your success.")

@section('meta_keywords', "")

@push('top_css')
<style>
	.drop-in {
		animation: drop-in 1s ease 200ms backwards;
	}

	.drop-in-2 {
		animation: drop-in 1200ms ease 500ms backwards;
	}

	@keyframes drop-in {
		from {
			opacity: 0;
			transform: translateX(-100px);
		}

		to {
			opacity: 1;
			transform: translate(0px);
		}
	}
</style>
@endpush

@section('content')

<div class="container-fluid faq_home services mobile_display_none">
    <div class="container">
        <div class="row service_content">
            <div class="col-md-6">
                <h1 class="horizontal-line drop-in">FAQ’s</h1>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid faq_home-mobile services mobile_display_block">
    <div class="container">
        <div class="row service_content">
            <div class="col-md-6">
                <h1 class="horizontal-line drop-in">FAQ’s</h1>
            </div>
        </div>
    </div>
</div>



<div class="container">

    <div class="row">

        <div class="faq_home_text col-md-6">
            <P>
                The Coronavirus Aid, Relief, and Economic Security (CARES) Act* includes several significant business
                tax and non-tax provisions. Here is the most comprehensive list of 100+ FAQs compiled in conjunction with
                Internal Revenue Services website
            </P>
        </div>
    </div>


    <div class="row main">

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="voluntary-disclosure-program">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>What is Voluntary Disclosure Program?</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="2023-irs-updates">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>2023 IRS Updates</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="12_questions">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>12 Popular Questions</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="related-employee-retention-credit-general-information-faq">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>General Information</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="employee-retention-credit-determining-which-employer-are-eligible-to-claim-the-employee-retention-credit-faq">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Which Employers are Eligible to Claim the Employee Retention Credit</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="faq-single-employer-under-the-aggregation-rule">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Which Entities are Considered a Single Employer Under the Aggregation Rules</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="faq-types-of-governmental-orders">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>What Types of Governmental Orders Related to COVID-19 May be Taken into Account for Purposes
                            of the Employee Retention Credit</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="faq-fully-or-partially-suspended-businesses">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>When an Employer’s Trade or Business Operations are Considered to be Fully or Partially
                            Suspended Due to a Governmental Order</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
            <a href="faq-erc-eligibility">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>When an Employer is Considered to have a Significant Decline in Gross Receipts</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
        <a href="faq-erc-eligibility">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Maximum Amount of an Eligible Employer’s Employee Retention Credit</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
        <a href="related-employee-retention-credits-determining-qualified-wages-faq">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Determining Qualified Wages</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
        <a href="related-employee-retention-credits-amount-of-allocable-qualified-health-plan-expenses-faq">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Determining the Amount of Allocable Qualified Health Plan Expenses</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-4 col-sm-6 mb-4">
        <a href="related-employee-retention-credit-how-to-claim-the-employee-retention-credit-faqs">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>How to Claim the Employee Retention Credit</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-4 col-sm-6 mb-4">
        <a href="related-employee-retention-credits-interaction-with-other-credit-and-relief-provisions-faqs">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Interaction with Other Credit and Relief Provisions</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4">
        <a href="related-employee-retention-credits-special-issue-for-employee-income-and-deduction-faqs">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Special Issues for Employees: Income and Deduction</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-4 col-sm-6 mb-4">
            <a href="related-employee-retention-credits-special-issue-for-employee-income-and-deduction-faqs">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Related Employee Retention Credits: General Information FAQs</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-md-4 col-sm-6 mb-4">
        <a href="special-issues-for-employers-faqs">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Special Issues for Employers: Use of Third Party Payers</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-4 col-sm-6 mb-4 pb-5">
            <a href="other_issues">
                <div class="faq_service_box">
                    <div class="faq_service_text_inner">
                        <h2>Other Issues</h2>
                        <P>
                            <img src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Service_Right_Button.svg"
                                alt="">
                        </P>
                    </div>
                </div>
            </a>
        </div>

        <!-- </div> -->

    </div>
</div>


@stop

@push('bottom_script')

@endpush
