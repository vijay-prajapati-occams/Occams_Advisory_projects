@extends('layouts.new-layout')

@section('title', "Maximize Business Growth with Occam's Advisory Services")

@section('meta_description', "Occam's Advisory! Discover our expert consulting services for innovative strategies & measurable results.")

@section('meta_keywords', "")

@push('top_css')
<style type="text/css">
  #countdown li {
  display: inline-block;
  font-size: 1.5em;
  list-style-type: none;
  padding: 8px 14px 35px 18px;
  }
  #countdown li span {
  display: block;
  font-size: 4.5rem;
  }
  #countdown{
  background-color: #ff6a00;
  border-radius: 20px 20px 20px 20px;
  text-align: center;
  color: #fff;
  box-shadow: -5px 18px 29px -4px rgba(255,106,0,0.69);
  }
</style>
@endpush

@section('content')
<div class="container-fluid webinar mobile_display_none">
  <div class="container">
    <div class="row">
      <div class="col-md-6 ourspeak_content">
        <h1>Our <br>Speakers</h1>
        <h3>We can determine if your business qualifies as ERC eligible employer, both small and large businesses.</h3>
        	<div class="blue_btn_size" style="padding-top: 22px;">
            <a href="#sch_free_c"><button class="blue_btn " fdprocessedid="i3o5s">Register Now<i class="fas fa-arrow-right"></i></button></a>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="container-fluid webinar-mobile mobile_display_block">
  <div class="container">
    <div class="row">
      <div class="col-md-6 ourspeak_content_mob">
        <h1>Our Speakers</h1>
        <h2>We can determine if your business qualifies as ERC eligible employer, both small and large businesses.</h2>
      </div>
    </div>
  </div>
</div>

<div class="container mobile_display_none">
	<div class="row webinar_org_txt">
		<h1>The deadline for Registration of ERC Webinar</h1>
	</div>
</div>

<div class="container mobile_display_none services">
  <div class="row">
    <div class="col-md-8 mx-auto">
      <div id="countdown">
        <ul>
          <li><span id="days"></span>Day(s)</li>
          <li><span id="hours"></span>Hour(s)</li>
          <li><span id="minutes"></span>Minute(s)</li>
          <li><span id="seconds"></span>Second(s)</li>
        </ul>
      </div>
    </div>
  </div>
</div>


<div class="container award_spacing mobile_display_none">
	<div class="row">
		<div class="col-md-12 webinar_award_img">
		<div class="col-md img_webinar">
			<img src="https://www.occamsadvisory.com/wp-content/uploads/2022/01/AI-Awards1.png" class="img-fluid">
		</div>
		<div class="col-md img_webinar">
			<img src="https://www.occamsadvisory.com/wp-content/uploads/2021/12/startupill_1.png" class="img-fluid">
		</div>
		<div class="col-md img_webinar">
			<img src="https://www.occamsadvisory.com/wp-content/uploads/2022/04/FTA-2022.png" class="img-fluid">
		</div>
		<div class="col-md img_webinar">
			<img src="https://www.occamsadvisory.com/wp-content/uploads/2021/08/INC-5000-2.png" class="img-fluid">
		</div>
		<div class="col-md img_webinar">
			<img src="https://www.occamsadvisory.com/wp-content/uploads/2021/08/CFO-2.png" class="img-fluid">
		</div>
		</div>
	</div>
</div>

<div class="container">
	<div class="row">
		<div class="col-md-12">
			<div class="sticker_slick">
				<a href="https://fortune.com/ranking/americas-most-innovative-companies/2023/" target="_blank"><img
						src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Group-7255.png" alt=""
						class="img-fluid" height="90" width="254"></a>
				<a href="https://www.ft.com/content/6ee8f978-a2e0-4644-b7c7-0718a334adb7"><img
						src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/Group-7250-1.png" height="80"
						width="243" class="img-fluid"></a>
				<a href="https://www.inc.com/inc5000/2021" target="_blank"><img
						src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Group-7243.png" alt=""
						class="img-fluid" height="117" width="230" class="img-fluid"></a>
				<a href="https://www.acquisition-international.com/redefining-business-advisory-services/"
					target="_blank"><img
						src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Group-7235-1.png" height="106"
						width="236" class="img-fluid"></a>
				<a href="https://startupill.com/60-best-san-diego-fintech-startups-the-future-of-fintech/"
					target="_blank"><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Group-7240.png"
						alt="" height="112" width="259" class="img-fluid"></a>
				<a href="https://financial-risk-and-compliance.cfotechoutlook.com/vendors/top-risk-and-compliance-consulting-services-companies-2019.html"
					target="_blank"><img src="https://www.occamsadvisory.com/wp-content/uploads/2023/02/Group-7239.png"
						alt="" height="76" width="219" class="img-fluid"></a>
			</div>
		</div>
	</div>
</div>

<div class="spacing"></div>

<div class="container">
	<div class="row">
		<div class="col-md-6 webi_summ">
			<h1>WEBINAR SUMMARY</h1>
			<h3>Join the conversation with our leading industry experts.</h3>
		</div>
		<div class="col-md-6 webi_summ_p">
			<p>COVID-19 has caused a major economic shock. The consequences shed light on both the financial fragility of many small businesses, and the significant impact COVID-19 had on these businesses. However we are here for you to support with all hands on deck and help you apply for Govt-aided funds.</p>
			<p>This webinar will cover every aspect of the tax credits and how you can qualify for up to $26000 per employee (No need to pay back). The possibilities are endless if you have a team of leading industry experts to guide you. SAVE YOUR SEAT NOW!!</p>
		</div>
	</div>
</div>

<div class="spacing"></div>

<section class="webi_grey">
	<div class="container">
		<div class="row">
			<div class="col-md-6 our_speak mobile_display_block">
				<h1>OUR <br>SPEAKERS</h1>
				<p>Join the conversation and save your seat to listen to the experts on how you can apply and qualify of Govt-aided ERC</p>
			</div>
			<div class="col-md-6 webi_img_cnt">
				<div class="row">
					<div class="col-md-6 webi_img">
						<img src="https://occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-3-2.png">
					</div>
					<div class="col-md-6 img_content">
						<h2>Anupam Satyasheel</h2>
						<h3>Entrepreneur and 25+ years of corporate experience under his belt | Tax credit expert.</h3>	
					</div>
				</div>
				<div class="row">
					<div class="col-md-6 webi_img">
						<img src="https://occamsadvisory.com/wp-content/uploads/2022/01/Mask-Group-5-1.png">
					</div>
					<div class="col-md-6 img_content">
						<h2>David King</h2>
						<h3>CEO – Personal Finance | 25 years of experience| Tax Credit expert.</h3>	
					</div>
				</div>
			</div>
			<div class="col-md-6 our_speak mobile_display_none">
				<h1>OUR <br>SPEAKERS</h1>
				<p>Join the conversation and save your seat to listen to the experts on how you can apply and qualify of Govt-aided ERC</p>
				<a href="#"><button class="grey_btn " fdprocessedid="i3o5s">Register Now<i class="fas fa-arrow-right"></i></button></a>
			</div>
			<div class="mobile_display_block text-center">
				<a href="#"><button class="grey_btn " fdprocessedid="i3o5s">Register Now<i class="fas fa-arrow-right"></i></button></a>
			</div>
            
		</div>
	</div>
</section>
<section class="webi_bg_img">
<div class="container erc-lp-support pt-5 pb-3">
    <div class="row">
        <div class="tax_video col-md-7">
            <video class="video_scroll" controls="">
                <source src="https://www.occamsadvisory.com/wp-content/uploads/2023/08/ERC-Video.webmhd.webm" type="video/mp4">
            </video>
        </div>

        <div class="col-md-5 facts_mob_align">
            <h1><span class="erc-blue-color">ERC Facts</span> <span> |
                </span><span class="erc-orange-color"> No need to
                    Repay</span></h1>
            <ul class="erc_fact">
                <li>Businesses partially impacted by suspension orders may still qualify.</li>
                <li>Qualify for up to <b style="color: #666; font-family: Lato,arial, sans-serif;">$26,000</b> per employee</li>
                <li>Over <b style="color: #666; font-family: Lato,arial, sans-serif;">16 Million</b> businesses qualify</li>
                <li>A firm of 20 Employees can possibly claim <b style="color: #666; font-family: Lato,arial, sans-serif;">$500,000</b></li>
                <li>In 2021, 56% of firms showed a decrease in demand</li>
                <li><b style="color: #666; font-family: Lato,arial, sans-serif;">1 Billion+</b> ERC’s claimed for small-businesses</li>
                <li>The credit can be <b style="color: #666; font-family: Lato,arial, sans-serif;">claimed retroactively</b> starting 2020</li>
            </ul>
            <div class="pt-2">
                <a href="#check_your_business_eligibility"><button class="erc-fact-btn"> Check Your Business
                        Eligibility<i class="fas fa-arrow-right"></i></button></a>
            </div>
        </div>
    </div>
</div>

<div class="spacing_column"></div>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>– FAQ’s</h1>
            <div class="accordian pt-5">
                <div class="card_1">
                    <div class="card-header">
                        <h3>What is the Employee Retention Tax Credit (ERTC) and how is it different from the Payroll Protection Program (PPP)?</h3>
                        <span class="fa fa-minus"></span>
                    </div>
                    <div class="card-body">
                        <p>The <b>Coronavirus Aid, Relief, and Economic Security Act</b> (also known as the <b>CARES
                                Act</b> ) was
                            signed into law on March 27, 2020. It included two programs to assist businesses with
                            keeping workers employed: the <b>Payroll Protection Program (PPP)</b> administered by
                            the <i>Small
                                Business Adminstration</i> and <b>Employee Retention Tax Credit (ERTC)</b>
                            administered by the
                            Internal Revenue Service. </p><br>

                        <p>PPP funds are distributed based on 2.5 months of payroll and a minimum of 80% of the
                            funds must be used on payroll to be eligible for forgiveness. Additionally, PPP funds
                            are not taxable as revenue and you may still take deductions for the payroll covered by
                            PPP.</p><br>

                        <p>ERTC tax credits, however, are credits (or refunds) for a percentage of payroll in each
                            quarter that you qualify. There are specific rules for determining eligibility by
                            quarter, and limiting the dollars that can be claimed for each employee.</p>

                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>ERC eligibility requirements</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Employer eligibility is largely determined by one of two key factors, at least one of
                            which must apply in the calendar quarter the employer wishes to utilize the credit: Full
                            or partial closure due to a government order. A business is eligible for the ERC if they
                            were forced to fully or partially suspend operations (FPSO) or reduce business because
                            of a government COVID-19 order. Credit applies only for the part of the quarter the
                            business is suspended, not the entire quarter. There are certain businesses that
                            generally do not meet this description and would not qualify:</p>
                        <p>Those considered essential, unless they have supply of critical material or goods
                            disrupted in a manner that affects their ability to continue to operate. Businesses
                            shuttered but continuing their operations largely as normal (telework). A significant
                            decline in gross receipts</p>
                        <p>For tax year 2020, the business must have seen a 50 percent drop in gross receipts when
                            comparing a quarter in 2020 with the corresponding quarter in 2019.Beginning in 2021,
                            businesses must have seen more than a 20 percent drop in gross receipts in Q1 and Q2
                            compared to the same quarter in 2019. A new business is allowed to use gross receipts
                            for the quarter in which it started business as a reference for any quarter in which it
                            did not have 2019 figures.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>What are “qualified wages” and how to claim credits?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Qualified wages are compensation paid by an employer to some or all FTE’s in the relevant
                            quarter. Qualified wages include the employer’s qualified health plan expenses that are
                            allocable to the wages.The ERC is applied to employer’s contribution to Social Security
                            & Medicare taxes and is fully refundable. In order to claim ERC, you must calculate
                            total qualified wages and the related health insurance costs for each quarter, and
                            retroactively claim the credit through Form 941-X.</p><br>
                        <p><b>The Million Dollar Question is . . . Do They Have The Time?</b></p>
                        <ul>
                            <li>Do they have the time to dig into the text of American Rescue Plan Act of 2021</li>
                            <li>And its accompanying referenced laws like: <b>CARES Act, Families First Act, Payroll
                                    &
                                    Healthcare Enhancement Act, PPP Payroll Flexibility Act</b> and the
                                <b>Consolidated
                                    Appropriations Act. </b>
                            </li>
                            <li>Time to read the <b>IRS Interpretations and FAQ’s</b>? And cross-reference those
                                definitions with that of PPP which was separately defined and dissimilarly
                                interpreted in the <b>Small Business Administration’s Bulletins and IFRs?</b></li>
                            <li>Do they have the time to ensure accuracy in eligibility determination, maximize your
                                computation and create the supporting documentation you’ll need to support an IRS
                                audit of employer taxes?</li>
                        </ul>
                        <p>So far, we have not found a bookkeeper who is able to take all this on, while handling
                            the day-to-day of bookkeeping. If yours can, then take them up on their offer. We’re
                            happy to take a second look.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How does the number of employees factor into the ERC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>The rules are different depending on how many employees you have. The updated 2021
                            program bumped these categories up from 100 full-time employees (FTE’s) in 2019 to 500
                            FTE’s in 2019. Employers with 500 or fewer FTE’s in 2019 can apply the ERC towards all
                            qualified wages paid to employees during those quarters, whether or not employees were
                            working at the time. Employers with more than 500 full-time employees can apply the ERC
                            towards qualified wages paid to employees who were not working during a quarter because
                            the business suspended operations or had a significant decline in gross receipts. These
                            employers can only count wages up to the amount that the employee would have been paid
                            for working an equivalent duration during the 30 days immediately preceding the period
                            of economic hardship.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>I got PPP funds already. Can I also get ERTC?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Initially with the <b>CARES Act,</b> employers could choose to apply for PPP or claim
                            ERTC credits, but not both.</p><br>
                        <p>PPP was more beneficial than ERTC for most businesses (for reasons we won’t go into here)
                            and so most businesses with under 500 employees received forgivable PPP Loans.</p><br>
                        <p>On March 11, 2021, <b>The American Rescue Plan Act of 2021</b> was signed into law and
                            included many modifications and expansions to existing elements of previous stimulus
                            programs.</p><br>
                        <p>Noteworthy modifications for business owners included:</p>
                        <ul>
                            <li><b>Businesses who applied for and received PPP funds could now also claim ERTC
                                    credits.</b></li>
                            <li>ERTC credits could be <b>retroactively claimed</b> for businesses that qualified in
                                2020.</li>
                            <li>ERTC credits were extended through 9/30/21 with lower qualification requirements.
                            </li>
                            <li>The per-employee cap on qualifying wages increased from $10,000 for all of 2020 to
                                $10,000 per quarter for the first 3 quarters of 2021.</li>
                            <li>The refundable credit amount increased from 50% of qualifying wages in 2020 to 70%
                                in 2021.</li>
                        </ul>
                        <p>So the short answer is <b>“Yes”</b> . . . you can claim ERTC even if you received PPP
                            funds.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>How do I apply for ERTC tax credits?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Unlike the <b>Payroll Protection Program</b> (administered by the Small Business
                            Administration), there is actually no “application process” for the <b>Employee
                                Retention Tax Credits.</b></p><br>
                        <p>You simply claim the ERTC tax credit like you would any other tax credit – by asserting
                            to the IRS that you can legally claim the credit.</p><br>
                        <p>When you claim a child tax credit, you do so by asserting this fact on your Form 1020
                            Personal Income Tax Return.</p><br>
                        <p>The difference is that when you claim an ERTC tax credit, you do so on your Form 941
                            Employer Quarterly Tax Filing.</p><br>
                        <p>For prior quarters, you must file an amended form (the Form 941-X) to reduce your current
                            quarter’s tax contribution and request a refund of excess credits (which is highly
                            likely).</p><br>
                        <p>Another perk of ERTC, is that since you can often estimate these credits in advance of
                            distributing cash for payroll, you can file a Form 7200 to receive a cash advance to
                            avoid waiting until the end of the quarter to apply for the refund.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>My revenue in Q1 2021 is back to pre-pandemic levels - so I must be ineligible - right?
                        </h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Even though you may feel like revenue is back to normal, there are some items you want to
                            consider before passing on this ERTC assessment.</p><br>
                        <p>First, even if revenues have returned to “normal” in 2021, you <b>may have qualified in
                                2020 and you can retroactively claim those credits.</b> That eligibility criteria in
                            2020 was based on revenue declines from 2019, or if your business was partially or fully
                            closed due to governmental mandate.</p><br>
                        <p>Second, while your revenue may have returned to “normal” in Q1 2021, remember that <b>we
                                are comparing your Q1 2021 to Q1 2019.</b> If 2019 was a year of growth for your
                            business, then your revenue levels 2 years ago may have been much less than Q1 2020.</p>
                        <br>
                        <p>And lastly, if your revenues were down in <b>Q4 2020 by just 20% compared to Q4 2019,</b>
                            then you may also be eligible for Q1 2021. There is a safe harbor provision that few
                            advisors are talking about, and it means that many businesses are qualifying for $7,000
                            per employee in Q1 2021.</p><br>
                        <p>I know, it seems too good to be true, but the government wants to incentivize and reward
                            you for keeping US residents employed and money flowing through our economy as we
                            rebuild bigger and stronger than before.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>I thought payroll taxes deferred in 2020 had to be re-paid. Does ERTC work the same way?
                        </h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>You are most likely referring to a provision of the <b>CARES Act</b> that allowed
                            employers to defer the deposit and payment of the employer’s share of Social Security
                            taxes. Those deferrals must then be repaid – with at least 50% of the balance due by
                            12/31/21 and the remaining balance due by 12/31/22.</p><br>
                        <p>ERTC credits are <b>NOT</b> a deferral. They are dollar-for-dollar credits against wages
                            you’ve paid. Not taxes you’ve paid, but actual wages.</p><br>
                        <p>These credits can offset future tax contributions or you can receive a refund check –
                            it’s your choice.</p>
                        <p>And you will <b>NOT</b> have to re-pay these funds (unless, of course, you don’t provide
                            adequate documentation in the course of an audit).</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Why isn't my bank talking about this?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Your banker was probably very helpful when it came to getting your PPP funds because they
                            were effectively signing you to an SBA-guaranteed loan. The SBA paid the bank
                            administrative fees based on the PPP loans they made, and so they were incentivized to
                            educate you about the program and get all your paperwork in order.</p><br>
                        <p>Compared to the ERTC, the PPP program was also a rather simple calculation. 2 ½ times
                            your average monthly payroll including health insurance and state unemployment taxes.
                        </p><br>
                        <p>From the conversations we’ve had with bankers, they have no interest in involving
                            themselves in your employment tax compliance. For them it is a liability and beyond
                            their scope of services.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>Will my Tax CPA handle this for me since they handle my income tax returns?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Whether your tax accountant is a CPA or EA, he or she most likely only prepares your
                            Federal and State Income Tax Returns. However, ERTC credits are claimed against
                            Employment Taxes on Form 941, and cash advanced through Form 7200.</p><br>
                        <p>The complexity of the ERTC program is a beast unto itself and every tax accountant we’ve
                            talked to has said they focus on staying up-to-date on the ever-evolving income tax
                            code, and they can’t now become experts in the ERTC program as well.</p><br>
                        <p>If your tax accountant is comfortable determining your eligibility by quarter and year,
                            computing your credits, and preparing contemporaneous documentation to support an IRS
                            audit, then you should certainly let them handle all of this.</p><br>
                        <p>If you want a second set of eyes on this, we’re happy to take a look.</p>
                    </div>
                </div>

                <div class="card_1">
                    <div class="card-header">
                        <h3>What about my Payroll Service Provider? Shouldn't they be on top of this?</h3>
                        <span class="fa fa-plus"></span>
                    </div>
                    <div class="card-body">
                        <p>Your Payroll Service does an excellent job of executing the fundamentals of paying your
                            employees, paying your employment taxes and filing your quarterly reports.</p><br>
                        <p>But computing your ERTC credits requires visibility into your P&L and PPP forgiveness
                            applications. Not only that, but the complex requirements around eligibility and
                            allocating ERTC credits at the employee-level while accounting for annual and quarterly
                            qualifying wage gaps and . . . well, you can probably tell why Payroll Services are not
                            offering to do all of this for you.</p><br>
                        <p>The Payroll Services that we’ve worked with so far are happy to provide the payroll
                            registers that we need to perform the allocations. And they are happy to file the
                            <b>Amended Form 941-X</b> with the IRS on our client’s behalf.
                        </p><br>
                        <p>But that’s the extent of it.</p><br>
                        <p>In fact, most wise Payroll Services are asking clients to sign an indemnification waiver
                            before submitting a Form 941-X because the Payroll Service can take no responsibility
                            for the accuracy of the ERTC credits you are claiming.</p><br>
                        <p>For them to involve themselves in the intricacies of this calculation, it is a liability
                            and beyond their scope of services.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container pt-3 pb-5">
    <div class="row">
        <div class="col-md-12 text-center">
            <a href="faq"><button id="browse_btn"> <i class="fas fa-arrow-right"></i>Browse All
                    FAQ's</button></a>
        </div>
    </div>
</div>
</section>
@stop

@push('bottom_script')
<script type="text/javascript">
	
	$('.sticker_slick').slick({
		infinite: true,
		slidesToShow: 1,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 1500,

		arrows: false, // Adds arrows to sides of slider
		dots: true // Adds the dots on the bottom
	});
</script>
@endpush
