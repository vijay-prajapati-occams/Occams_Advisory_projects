@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper">
	<section class="content-header">
		<h1>Podcast Category</h1>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-6">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Edit Podcast Category</h3>
					</div>
					<div class="box-body">
						<form id="categoryForm">
                            @method('PUT')
                            <div class="form-group">
                                <label for="categoryName">Category Name</label>
                                <input type="text" class="form-control" id="categoryName" name="name" value="{{$category['name']}}" required>
                            </div>
                            <div class="form-group">
                                <label for="sequence">Sequence</label>
                                <input type="number" class="form-control" id="sequence" name="sequence" value="{{$category['sequence']}}" required>
                            </div>
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="active" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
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
    <script>
        $('#status').val('{{$category['active']}}');
        $('#categoryForm').submit(function(event) {
            event.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '{{route('admin.podcast-categories.update', $category['id'])}}',
                data: formData,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    console.log(error.responseJSON);
                    if(error.status == 422){
                        Swal.fire(
                            'Error!',
                            error.responseJSON.message,
                            'error'
                        )
                    }else{
                        Swal.fire(
                            'Error!',
                            'Something went wrong!',
                            'error'
                        ) 
                    }
                }
            });
        });
    </script>
@endpush