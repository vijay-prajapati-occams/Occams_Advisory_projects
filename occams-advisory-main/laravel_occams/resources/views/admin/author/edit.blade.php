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
							<h4 style="color: #fff;">Edit Author</h4>
						</div>
					</div>
					<div class="white_card_body">
						<div class="QA_section">
							<form id="form">
								@csrf
								@method('PUT')
								<div class="row">
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="text" name="name" placeholder="Name*" 
											value="{{$author['name']}}" 
											required>
										<label class="floating__label" data-content="Name*"></label>
									</div>
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="text" name="designation" placeholder="Designation*"
											value="{{$author['designation']}}" 
											required>
										<label class="floating__label" data-content="Designation*"></label>
									</div>
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="url" name="meet_url" placeholder="Meet URL*"
											value="{{$author['meet_url']}}">
										<label class="floating__label" data-content="Meet URL"></label>
									</div>
									<div class="floating col-sm-12">
										<input class="floating__input form-control" type="url" name="linkedin_url" placeholder="LinkedIn URL*"
											value="{{$author['linkedin_url']}}" 
											required>
										<label class="floating__label" data-content="LinkedIn URL*"></label>
									</div>
									<div class="floating col-sm-12">
										<select id="popup_profile" class="floating__input form-control" name="popup_profile" required>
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
										<textarea id="editor" class="floating__input form-control" name="life_biography" placeholder="Life Biography*" required>{{$author['life_biography']}}</textarea>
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
											@if($expertiseArr)
											@foreach($expertiseArr as $expertise)
											<tr>
												<td>:::</td>
												<td>
													<div class="floating">
														<input class="floating__input form-control" type="text" name="industry_expertise[{{uniqid()}}][expertise]" placeholder="Industry Expertise*" 
														value="{{$expertise['expertise']}}" 
														required>
														<label class="floating__label" data-content="Industry Expertise"></label>
													</div>
												</td>
												<td>
													<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
												</td>
											</tr>
											@endforeach
											@endif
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
											@if($focusArr)
											@foreach($focusArr as $focus)
											<tr>
												<td>:::</td>
												<td>
													<div class="floating">
														<input class="floating__input form-control" type="text" name="practice_focus[{{uniqid()}}][focus]" value="{{$focus['focus']}}" placeholder="Practice Focus" required>
														<label class="floating__label" data-content="Practice Focus"></label>
													</div>
												</td>
												<td>
													<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
												</td>
											</tr>
											@endforeach
											@endif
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
												@if($educationArr)
												@foreach($educationArr as $education)
												<tr>
													<td>:::</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="text" name="education[{{uniqid()}}][education]" placeholder="Education" value="{{$education['education']}}" required>
															<label class="floating__label" data-content="Education"></label>
														</div>
													</td>
													<td>
														<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
													</td>
												</tr>
												@endforeach
												@endif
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
												@if($affiliationArr)
												@foreach($affiliationArr as $affiliation)
													@php
													$affiliationId = uniqid();
													@endphp
												<tr>
													<td>:::</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="text" 
																name="professional_affiliations[{{$affiliationId}}][title]" 
																placeholder="Title" value="{{$affiliation['title']}}" required>
															<label class="floating__label" data-content="Title"></label>
														</div>
													</td>
													<td>
														<div class="floating">
															<input class="floating__input form-control" type="text"
																name="professional_affiliations[{{$affiliationId}}][subtitle]"
																placeholder="Subtitle" value="{{$affiliation['subtitle']}}" required>
															<label class="floating__label" data-content="Subtitle"></label>
														</div>
													</td>
													<td>
														<button type="button" class="btn btn-danger" onclick="remove(this)">-</button>
													</td>
												</tr>
												@endforeach
												@endif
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
                                        <label>Author Image: <a href="{{asset($author['author_image'])}}" target="_blank">view</a></label>
                                        <input type="file" class="floating__input form-control-file" name="author_image">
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
                                        <button id="submit" type="submit" class="btn btn-primary">Update</button>
                                    </div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="row mt-5">
			<div class="col-12">
				<div class="white_card card_height_100 mb_30">
					<div class="white_card_header">
						<div class="box_header m-0">
							<img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
							<h4 style="color: #fff;">Publication Images</h4>
						</div>
					</div>
					<div class="white_card_body">
						<div class="col-sm-12">
							<form id="publicationImgForm">
								@csrf
								@method('PUT')
								<table class="table">
									<tbody class="sortable">
										@foreach($publicationImages as $image)
										<tr>
											<td>:::</td>
											<td>
												<img src="{{asset($image->image_path)}}" width="300">
											</td>
											<td>
												<div class="floating">
													<input class="floating__input form-control" type="url"
													name="publication_link[{{$image['id']}}]"
													value="{{$image['image_link']}}"
													placeholder="Link" required>
													<label class="floating__label" data-content="Link"></label>
												</div>
											</td>
											<td>
												<button type="button" class="btn btn-danger" onclick="deletePublicationImage({{$image['id']}})">
													<i class="fa fa-trash-can"></i>
												</button>
											</td>
										</tr>
										@endforeach
									</tbody>
								</table>
								<button type="submit" class="btn btn-primary">Update</button>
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
$('#popup_profile').val('{{$author['popup_profile']}}');
$('#groups').val({!! json_encode($authorGroupIds) !!});

$('#form').submit(function(event) {
    event.preventDefault();
    $('#editor').val(CKEDITOR.instances['editor'].getData());
    var form = $(this);
    var formData = new FormData(form[0]);
    $.ajax({
        type: 'POST',
        url: '{{ route('admin.authors.update', $author['id']) }}',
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

$('#publicationImgForm').submit(function(event) {
    event.preventDefault();
    var form = $(this);
    var formData = new FormData(form[0]);
    $.ajax({
        type: 'POST',
        url: '{{ url('admin/authors/publication-image-sequence') }}',
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            // location.reload();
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

function deletePublicationImage(id)
{
	if(confirm('Are you sure?'))
	{
		$.ajax({
	        type: 'POST',
	        url: '{{ url('admin/authors/publication-image') }}/'+id,
	        data: {'_method': 'DELETE','_token': '{{csrf_token()}}'},
	        success: function(response) {
	            location.reload();
	        },
	        error: function(error) {
	            if (error.status == 422) {
	                errorSwal(error.responseJSON.message);
	            } else {
	                errorSwal('Something went wrong!');
	            }
	        }
	    });
	}
}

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
