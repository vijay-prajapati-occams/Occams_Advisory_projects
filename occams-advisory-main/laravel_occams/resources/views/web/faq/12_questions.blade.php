@extends('layouts.new-layout')

@section('title', "12 Popular Questions | Occams Advisory")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<div class="container">
  <div class="row">
    <div class="col-md-12">

      <div class="head_12 m-5">
        <h1>12 Popular Questions</h1>
      </div>


      <div class="accordian">
        <div class="card_1">
          <div class="card-header">
            <h3> I received my ERC money, but I made a mistake in applying for it. How do I return the money?</h3>
            <span class="fa fa-minus"></span>
          </div>
          <div class="card-body active">
            <p>You should create an amended Form 941-X correcting the error or multiple 941-Xs correcting the errors
              (Yes, this could mean that you are filing a 941-X amending a prior 941-X – no problem).</p>
            <ul>
              <li>You pay separately for each 941-X</li>
              <li>You can pay using the Electronic Federal Tax Payment System (EFTPS), by credit or debit card, or by a
                check or money order</li>
              <li>Send the 941-X via certified mail to the appropriate location listed on page 6 of the instructions.
                Note that there’s a special address on page 6 if you use a private delivery service such as FedEx or UPS
              </li>
            </ul>

          </div>
        </div>

        <div class="card_1">
          <div class="card-header">
            <h3>For the ERC aggregation rules, do I include all the business entities I own - even those with no
              employees?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>Yes. And this includes those real estate rentals that you treat as businesses rather than as passive
              investments. </p>
            <ul>
              <li>You pay separately for each 941-X</li>
              <li>You can pay using the Electronic Federal Tax Payment System (EFTPS), by credit or debit card, or by a
                check or money order</li>
              <li>Send the 941-X via certified mail to the appropriate location listed on page 6 of the instructions.
                Note that there’s a special address on page 6 if you use a private delivery service such as FedEx or UPS
              </li>
            </ul>
          </div>
        </div>

        <div class="card_1">
          <div class="card-header">
            <h3>We filed our 2020 and 2021 S corporation income tax returns. We are now preparing 941-Xs to claim the
              ERC, which will increase our reported income in those prior years. When do we amend the 2020 and 2021
              corporate returns to reduce the wages?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>You have until March 15, 2024 to amend the 2020 S corporation return. You could amend now, but we
              recommend waiting until you receive the ERC monies, for two reasons:</p>
            <ol>
              <li>You may not yet have the money needed to pay the increased federal income taxes caused by the ERC,
                which you will receive later</li>
              <li>You may not receive the money – this is unlikely, but possible for a variety of reasons</li>
            </ol>
          </div>
        </div>




        <div class="card_1">
          <div class="card-header">
            <h3>Under the ERC aggregation rules, we have two companies to aggregate. One of the companies started on
              July 1, 2019. How does that work? </h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>For the July 1, 2019, company, you use the gross receipts from the third quarter of 2019 as the gross
              receipts for quarters one, two, and three, and the gross receipts of the fourth quarter of 2019 for the
              fourth quarter.</p>
          </div>
        </div>


        <div class="card_1">
          <div class="card-header">
            <h3>In the quarter when I suffered a partial shutdown, does that shutdown also carry over to the next
              quarter? For example, for a shutdown in Q4 2020, does that carry over to Q1 2021?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>No, no, no. First, the ERC for a shutdown applies only to the time of the shutdown. Thus, there’s likely
              no full quarter for Q4 in your question. For example, if you were shut down for three weeks in Q4, you can
              qualify for the ERC under the shutdown rules for those three weeks only.</p>
          </div>
        </div>


        <div class="card_1">
          <div class="card-header">
            <h3>The North Carolina governor issued a state of emergency order requiring a shutdown. It lasted for one
              week. What’s my ERC qualification?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>You have one week of qualification under the shutdown order. But you may have much more should you
              qualify under the decline-in-gross-receipts test.</p>
          </div>
        </div>


        <div class="card_1">
          <div class="card-header">
            <h3>Ignoring the test for a “significant decline” in gross receipts, is the COVID-19 shutdown effect on a
              business defined only by gross receipts?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>No, for the government-ordered shutdown, you have three possibilities for determining the effect:</p>

            <ol>
              <li>Demonstrate by facts and circumstances that you suffered either a more-than-nominal effect or, in the
                case of a modification, an inability to provide goods and services.</li>
              <li>Use the safe harbor for nominal effect. This requires looking at either your 2019 quarterly receipts
                or your 2019 quarterly hours worked by employees.</li>
              <li>For the modification safe harbor, the IRS deems that the federal, state, or local COVID-19 government
                order had a more-than-nominal effect on your business if it reduced your ability to provide goods or
                services in the normal course of your business by not less than 10 percent.</li>
            </ol>
          </div>
        </div>

        <div class="card_1">
          <div class="card-header">
            <h3>Is the “ability to provide goods or services” demonstrated by production volume or unit sales?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>The IRS says this is a facts-and-circumstances test. To use this safe harbor means you need a reasonable
              basis that demonstrates a 10 percent or more reduction in your ability to provide goods or services.</p>
            <br>
            <p>Production volume and unit sales seem like good candidates to demonstrate the effect of the government
              order that modified your ability to provide goods and services.</p>

          </div>
        </div>

        <div class="card_1">
          <div class="card-header">
            <h3>To qualify under the modification of our business, does the supply of rubber need to suffer by not less
              than 10 percent?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>No. It’s the effect the COVID-19 government shutdown order had on your business’s ability to provide
              goods and services because it could not obtain the rubber.</p>
          </div>
        </div>

        <div class="card_1">
          <div class="card-header">
            <h3>If there was no shutdown order and no reduction in income or profit, could a business still qualify for
              the ERC?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>Possibly, but unlikely. Without a shutdown order, you have to compare the gross receipts quarter by
              quarter to those in 2019. You need a drop of more than 50 percent in 2020 and a drop of more than 20
              percent in 2021 to trigger any ERC.</p>
          </div>
        </div>

        <div class="card_1">
          <div class="card-header">
            <h3>If inside dining was more than 10 percent of revenues prior to the shutdown, does the business qualify
              for the ERC during the shutdown even if it has three times the profit and revenues?</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>You determine nominal effect by looking back at the 2019 numbers, and if the shutdown action affected not
              less than 10 percent of the quarterly revenues or hours of work, you earn the ERC for the time of the
              shutdown.13 For this test, you are not looking at 2020 or 2021. You look at 2019.</p> <br>
            <p>So, yes, you can qualify for the ERC even with larger profits and revenues.</p>
          </div>
        </div>

        <div class="card_1 mb-5">
          <div class="card-header">
            <h3>I am a home builder. My generally accepted accounting principles (GAAP) financials, which are based on
              the percentage-of-completion method, show that my total revenues in 2021 are significantly higher than
              those in 2019. But my 2021 quarterly income tax revenues compared with 2019, which are based on the
              completed-contract method, show a greater than 20 percent decline in quarters one and three. It seems
              wrong to me that I qualify for the ERC.</h3>
            <span class="fa fa-plus"></span>
          </div>
          <div class="card-body">
            <p>First, yes, you do qualify, because the ERC is based on Section 448(c) of the tax code, and that uses
              your tax accounting method.</p> <br>
            <p>Now that you know you qualify, you have two choices:</p>
            <ul>
              <li>Thank the government for the gift, claim the ERC, and take the money</li>
              <li>Satisfy your guilt by not claiming the ERC</li>
            </ul>
          </div>
        </div>

        <div class="m-b-180">
          <!-- <a href="faq"><button class="index-btn"> <i class="fas fa-arrow-left"></i> Back to index</button></a> -->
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