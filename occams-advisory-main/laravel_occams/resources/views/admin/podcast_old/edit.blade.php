@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper">
	<section class="content-header">
		<h1>Podcasts</h1>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-6">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Add Podcast</h3>
					</div>
					<div class="box-body">
						<form id="form" enctype="multipart/form-data">
							@method('PUT')
							<!-- Name Field -->
							<div class="form-group">
								<label for="name">Name:</label>
								<input type="text" class="form-control" id="name" name="name" value="{{$podcast['name']}}" required>
							</div>
							<!-- Sequence Field -->
							<div class="form-group">
								<label for="sequence">Sequence:</label>
								<input type="number" class="form-control" id="sequence" name="sequence" value="{{$podcast['sequence']}}" required>
							</div>
							<!-- Category ID Field (Select Tag) -->
							<div class="form-group">
								<label for="category_id">Category:</label>
								<select class="form-control" id="category_id" name="category_id" required>
									<option value="">Select Category</option>
									@foreach($categories as $category)
									<option value="{{$category['id']}}">{{$category['name']}}</option>
									@endforeach
								</select>
							</div>
							<div class="form-group">
								<label for="status">Status:</label>
								<select class="form-control" id="status" name="status" required>
									<option value="1">Active</option>
									<option value="0">Inactive</option>
									<!-- Add more options as needed -->
								</select>
							</div>
							
							<div class="form-group">
								<label>Audio File:</label>
								<input type="file" class="form-control-file" name="audio_file">
							</div>
							<button type="submit" class="btn btn-primary">Submit</button>
						</form>
					</div>
					
				</div>
			</div>
		</div>
	</section>
</div>
@stop

@push('bottom_script')
<script type="text/javascript">

	$('#category_id').val('{{$podcast['podcast_category_id']}}');

	$('#status').val('{{$podcast['active']}}');

	$("#form").submit(function(e) {
        e.preventDefault(); // Prevent the form from submitting traditionally

        var form = $(this);
        var formData = new FormData(form[0]);

        $.ajax({
            type: "POST",
            url: "{{route('admin.podcasts.update', $podcast['id'])}}",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function(xhr, status, error) {
                errorSwal(error.message);
            }
        });
    });
</script>

@endpush