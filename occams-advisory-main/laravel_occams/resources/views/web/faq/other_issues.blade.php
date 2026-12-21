@extends('layouts.new-layout')

@section('title', "Other Issues | Occams Advisory")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">


            <div class="head_12 m-5">
                <h1>Other Issues</h1>
            </div>

            <div class="accordian">


                <div class="card_1">
                    <div class="card-header">
                        <h3>93. May an Eligible Employer elect to forego the Employee Retention Credit?</h3>
                        <span class="fa fa-minus"></span>
                    </div>
                    <div class="card-body active">
                        <p>
                            Yes. Any Eligible Employer may elect not to apply the Employee Retention Credit for any
                            calendar quarter by not claiming the credit on the employer’s employment tax return.
                        </p>
                    </div>
                </div>

                <div class="card_1 mb-5">
                    <div class="card-header">
                        <h3>94. May an Eligible Employer change an election to forego the Employee Retention Credit?
                        </h3>
                        <span class="fa fa-minus"></span>
                    </div>
                    <div class="card-body">
                        <p>
                            Yes. If an Eligible Employer elected not to claim the Employee Retention Credit in one
                            calendar quarter, the Eligible Employer is not prohibited from claiming the credit in a
                            subsequent calendar quarter for qualified wages paid in that subsequent quarter provided it
                            meets the requirements to claim the credit. In addition, an Eligible Employer can file a
                            claim for refund and make an interest-free adjustment for a prior quarter to claim the
                            Employee Retention Credit to which it was entitled in a prior quarter, following the rules
                            and procedures for making such claims or adjustments. See the instructions to Form 941-X,
                            Adjusted Employer’s Quarterly Federal Tax Return or Claim for Refund. However, qualified
                            wages paid during the first quarter of 2020 should be reported on the employer’s second
                            quarter Form 941, Employer’s Quarterly Tax Return. Therefore, an employer should not file a
                            Form 941-X to make an adjustment for qualified wages paid during the first quarter of 2020.
                            <a href="https://www.irs.gov/newsroom/covid-19-related-employee-retention-credits-how-to-claim-the-employee-retention-credit-faqs#how-does-eligible-employer-report-qualified-wages-paid-in-first-quarter-2020" target="_blank">See How does an Eligible Employer report qualified wages paid in the first
                                quarter of 2020?</a>
                        </p>
                        <p>
                            <b>Example:</b> Employer H paid qualified wages during the second quarter of 2020 but did not claim
                            an Employee Retention Credit on its second quarter 2020 Form 941, Employer’s Quarterly Tax
                            Return. If Employer H subsequently decides to claim the credit for the second quarter of
                            2020, Employer H should file a Form 941-X within the appropriate timeframe to make an
                            adjustment. Employer H should not use its third quarter 2020 Form 941 to claim an Employee
                            Retention Credit for qualified wages paid in the second quarter of 2020.
                        </p>
                    </div>
                </div>

                <div class="m-b-180">
                <!-- <a href="faq"><button class="index-btn"> <i class="fas fa-arrow-left"></i>  Back to index</button></a> -->
                <a href="faq" class="back-to-index"> <span class="back-to-index-text"><i class="fas fa-arrow-left"></i>
                    Back to index</span></a>
                </div> 

            </div>
        </div>
    </div>
</div>
@stop

@push('bottom_script')

@endpush