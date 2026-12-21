@extends('layouts.new-layout')

@section('title', "")

@section('meta_description', "")

@section('meta_keywords', "")

@push('top_css')

@endpush

@section('content')
<section>
	<video style="width:100%;max-height:100%" autoplay muted loop controls><source src="https://www.occamsadvisory.com/wp-content/uploads/2023/05/ERC-Video-White-Female-Actor-1-MP4.mp4" type="video/mp4"></video>

	<div class="container lp_10_txt lp_10_txt_space">
		<link href='https://fonts.googleapis.com/css?family=Saira Condensed' rel='stylesheet'>
		<div class="row">
			<h1 style="font-family: 'Saira Condensed'!important;font-size: 42px!important;font-weight: 700!important;">Attention – Business Owners</h1>
		</div>
		<div>
			<a href="#book_cnslt"><button class="slider_btn_org">Book an appointment<i class="fas fa-arrow-right"></i></button></a>
		</div>
	</div>
</section>

<div class="spacing_column"></div>

<div class="container">
	<div class="row">
		<div class="col-md-12 the-occams-way text-center home-globally">
			<h1><span class="text_line book_txt" id="book_cnslt">Book</span> <br>
				<span class="deep_insight">A Free Consultation</span>
			</h1>
		</div>
		<iframe src="https://calendly.com/occamsconnect/erc-experts-initial-15-minute-meeting-video-lp-10" width="320px" height="720px"
			frameborder="0" style=" border-radius: 22px; "></iframe>
	</div>
</div>

<!-- <div class="container-fluid contact_help mt-5 mb-5">
	<div class="container">
		<div class="row">
			<div class="col-md-6 left_help_card">
				<h1><strong>Unleash</strong> THE <br>OCCAMS WAY</h1>
				<h1 class="horizontal-line"></h1>
				<p>We offer a FREE 30-minute consultation to help you identify areas of your business or personal where
					you can get immediate results by using our evidence-based approach to superior to superior results.
				</p>

				<div class="appoinment_link pt-3 pb-3">
					<a href="#" class="apponmt-btn">Make An Appointment<i class="fas fa-arrow-right"></i></a>
				</div>

				<div class="icon pt-4 pb-5">
					<a href="https://fortune.com/ranking/americas-most-innovative-companies/2023/">
						<img src="https://www.occamsadvisory.com/wp-content/uploads/2023/03/fortune-icon.png" width="91"
							height="92" alt="">
					</a>
					<a href="https://www.ft.com/content/6ee8f978-a2e0-4644-b7c7-0718a334adb7">
						<img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/FT.png" width="81"
							height="92" alt="">
					</a>
					<a href="https://www.inc.com/inc5000/2021">
						<img src="https://www.occamsadvisory.com/wp-content/uploads/2022/05/I5000.png" width="101"
							height="92" alt="">
					</a>
				</div>
			</div>
			<div class="col-md-4 right_help_card mb-3 p-0">
				<div class="help_card col-md-12">

					<div class="help_card_text mobile_display_none">
						<h2 class="text_line">Get Instant Help</h2>
						<p class="p-l-r-50">Get in touch with our team via live chat. They are available 24×7</p>
					</div>
					<div class="row">

						<div class="col-md-6 m-b-20">
							<div class="icon_box">
								<p>
									<a href="tel:+2125311111"><img height="25" width="25"
											src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Icon-helpcard-phone.svg"
											alt=""></a>
								</p>
								<a href="#">Call</a>
							</div>
						</div>

						<div class="col-md-6 m-b-20">
							<div class="icon_box">
								<p>
									<a href=""><img height="25" width="25"
											src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Icon-helpcard-chat.svg"
											alt=""></a>
								</p>
								<a href="#">Chat Support</a>
							</div>

						</div>

						<div class="col-md-6">
							<div class="icon_box icon_box_book">
								<p>
									<a href="https://calendly.com/occamsconnect/get-to-know-15-minute-meeting-help-card?month=2023-08"
										target="_blank">
										<img height="25" width="25"
											src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Icon-helpcard-calendar.svg"
											alt=""></a>
								</p>
								<a href="#">Book a Free Consultation</a>
							</div>

						</div>
						<div class="col-md-6">
							<div class="icon_box">
								<p>
									<a href="mailto:info@occamsadvisory.com"><img height="25" width="25"
											src="https://www.occamsadvisory.com/wp-content/uploads/2022/06/svg/Icon-helpcard-mail.svg"
											alt=""></a>
								</p>
								<a href="#">Email</a>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div> -->
    <div class="spacing"></div>
    <x-help />
@stop

@push('bottom_script')

@endpush
