@extends('layouts.admin_layout2')

@section('content')
<div class="main_content_iner" id="insightApp">
	<div class="container-fluid p-0">
		<div class="row justify-content-center">
			<div class="col-lg-12">
				<a href="{{ url()->previous() }}" class="back-btn-admin">
					<span class="xyz-abc">
						<i class="fas fa-arrow-left"></i>
						Back
					</span>
				</a>
				<div class="white_card card_height_100 mb_30">
					<div class="white_card_header">
						<div class="box_header m-0">
							<img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
							<h4 style="color: #fff;">Add Author</h4>
						</div>
					</div>
					<div class="white_card_body">
						<div class="QA_section">
							<form id="form">
								@csrf
								<div class="row">
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="text" name="name" placeholder="Name*" required>
										<label class="floating__label" data-content="Name*"></label>
									</div>
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="text" name="designation" placeholder="Designation*" required>
										<label class="floating__label" data-content="Designation*"></label>
									</div>
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="url" name="meet_url" placeholder="Meet URL*">
										<label class="floating__label" data-content="Meet URL"></label>
									</div>
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="url" name="linkedin_url" placeholder="LinkedIn URL*" required>
										<label class="floating__label" data-content="LinkedIn URL*"></label>
									</div>
									<div class="floating col-sm-12">
										<select class="floating__input form-control" name="popup_profile" required>
											<option value="">-- Select --</option>
											<option value="1">Yes</option>
											<option value="0">No</option>
										</select>
										<label class="floating__label" data-content="Popup Profile"></label>
									</div>
									<div class="floating col-sm-12">
										<select id="groups" class="floating__input form-control" name="groups[]" multiple required>
											<option disabled value="">-- Select Group --</option>
											@foreach($groups as $group)
											<option value="{{$group['id']}}">{{$group['name']}}</option>
											@endforeach
										</select>
										<label class="floating__label" data-content="Group"></label>
									</div>
									<div class="floating col-sm-12">
										<textarea id="editor" class="floating__input form-control" name="life_biography" placeholder="Life Biography*"></textarea>
										<label class="floating__label" data-content="Life Biography"></label>
									</div>
									<div class="col-sm-12">
										<table class="table">
										<thead>
											<tr>
												<th style="width: 20px">#</th>
												<th>Industry Expertise</th>
												<th style="width: 5%">
													<button type="button" class="btn btn-primary" v-on:click="totalIndustyExpertise++">+</button>
												</th>
											</tr>
										</thead>
										<tbody class="sortable">
											<tr v-for="n in totalIndustyExpertise">
												<td>:::</td>
												<td>
													<div class="floating">
														<input class="floating__input form-control" type="text" v-bind:name="'industry_expertise['+n+'][expertise]'" placeholder="Industry Expertise*" required>
														<label class="floating__label" data-content="Industry Expertise"></label>
													</div>
												</td>
												<td>
													<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
												</td>
											</tr>
										</tbody>
									</table>
									</div>

									<div class="col-sm-12">
										<table class="table">
										<thead>
											<tr>
												<th style="width: 20px">#</th>
												<th>Practice Focus</th>
												<th style="width: 5%">
													<button type="button" class="btn btn-primary" v-on:click="totalPracticeFocus++">+</button>
												</th>
											</tr>
										</thead>
										<tbody class="sortable">
											<tr v-for="n in totalPracticeFocus">
												<td>:::</td>
												<td>
													<div class="floating">
														<input class="floating__input form-control" type="text" v-bind:name="'practice_focus['+n+'][focus]'" placeholder="Practice Focus" required>
														<label class="floating__label" data-content="Practice Focus"></label>
													</div>
												</td>
												<td>
													<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
												</td>
											</tr>
										</tbody>
									</table>
									</div>

									<div class="col-sm-12">
										<table class="table">
											<thead>
												<tr>
													<th style="width: 20px">#</th>
													<th>Education</th>
													<th style="width: 5%">
														<button type="button" class="btn btn-primary" v-on:click="totalEducation++">+</button>
													</th>
												</tr>
											</thead>
											<tbody class="sortable">
												<tr v-for="n in totalEducation">
													<td>:::</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="text" v-bind:name="'education['+n+'][education]'" placeholder="Education" required>
															<label class="floating__label" data-content="Education"></label>
														</div>
													</td>
													<td>
														<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
													</td>

												</tr>
											</tbody>
										</table>
									</div>

									<div class="col-sm-12">
										<table class="table">
											<thead>
												<tr>
													<th style="width: 20px">#</th>
													<th colspan="2">
														Professional Affiliations
													</th>
													<th style="width: 5%">
														<button type="button" class="btn btn-primary float-right" v-on:click="totalProfessionalAffiliations++">+</button>
													</th>
												</tr>
											</thead>
											<tbody class="sortable">
												<tr v-for="n in totalProfessionalAffiliations">
													<td>:::</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="text"
																v-bind:name="'professional_affiliations['+n+'][title]'"
																placeholder="Title" required>
															<label class="floating__label" data-content="Title"></label>
														</div>
													</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="text"
																v-bind:name="'professional_affiliations['+n+'][subtitle]'"
																placeholder="Subtitle" required>
															<label class="floating__label" data-content="Subtitle"></label>
														</div>
													</td>
													<td>
														<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
													</td>
												</tr>
											</tbody>
										</table>
									</div>

									<div class="floating col-sm-12">
                                        <label>Author Image:</label>
                                        <input type="file" class="floating__input form-control-file" name="author_image" required>
                                    </div>

                                    <div class="col-sm-12">
										<table class="table">
											<thead>
												<tr>
													<th style="width: 20px">#</th>
													<th colspan="2">
														External Publications
													</th>
													<th style="width: 5%">
														<button type="button" class="btn btn-primary float-right" v-on:click="totalExternalPublication++">+</button>
													</th>
												</tr>
											</thead>
											<tbody class="sortable">
												<tr v-for="n in totalExternalPublication">
													<td>:::</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="file"
																v-bind:name="'publication_images[]'"
																placeholder="Title" required>
															<label class="floating__label" data-content="Title"></label>
														</div>
													</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="url"
																v-bind:name="'publication_link[]'"
																placeholder="Link" required>
															<label class="floating__label" data-content="Link"></label>
														</div>
													</td>
													<td>
														<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
													</td>
												</tr>
											</tbody>
										</table>
									</div>

                                    <div class="col-sm-12">
                                        <button id="submit" type="submit" class="btn btn-primary">Submit</button>
                                    </div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<template>

</template>
@stop

@push('bottom_script')

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="{{asset('js/ckeditor/ckeditor.js')}}"></script>

<script type="text/javascript">
const {
    createApp,
    ref
} = Vue

createApp({
    data() {
        return {
            totalImages: 1,
            totalIndustyExpertise: 0,
            totalPracticeFocus: 0,
            totalEducation: 0,
            totalProfessionalAffiliations: 0,
            totalExternalPublication: 0,
        }
    }
}).mount('#insightApp')

</script>

<script>
$('#form').submit(function(event) {
    event.preventDefault();
    $('#editor').val(CKEDITOR.instances['editor'].getData());
    var form = $(this);
    var formData = new FormData(form[0]);
    $.ajax({
        type: 'POST',
        url: '{{ route('admin.authors.store') }}',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            location.reload();
        },
        error: function(error) {
            console.log(error.responseJSON);
            if (error.status == 422) {
                errorSwal(error.responseJSON.message);
            } else {
                errorSwal('Something went wrong!');
            }
        }
    });
});

</script>

<script>
	CKEDITOR.replace('editor', window.getCkEditorConfig({
        height: 320
    }))

  	$( function() {
    	$( ".sortable" ).sortable();
  	});

  	function remove(el) {
  		$(el).closest('tr').remove();
  	}
  </script>
@endpush
