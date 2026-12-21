@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper" id="insightApp">
	<section class="content-header">
		<h1>Insights</h1>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-6">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Edit Insight</h3>
					</div>
					<div class="box-body">
						<form id="form">
                            @method('PUT')
                            <div class="form-group">
                                <label for="categoryName">Name:</label>
                                <input type="text" class="form-control" id="categoryName" name="name" value="{{$insight['name']}}" required>
                            </div>
                            <div class="form-group">
                                <label for="sequence">Sequence:</label>
                                <input type="number" class="form-control" id="sequence" name="sequence" value="{{$insight['sequence']}}" required>
                            </div>
                            <div class="form-group">
                                <label>Free:</label>
                                <select id="free" class="form-control" name="free" required>
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status">Status:</label>
                                <select class="form-control" id="status" name="active" required>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="status">Add Images:</label>
                                <input type="number" name="" class="form-control" min="0" max="20" v-model="totalImages">
                            </div>

                            <table class="table table-bordered">
                                <thead>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Sequence</th>
                                </thead>
                                <tbody>
                                    <tr v-for="n in totalImages">
                                        <td>@{{n}}</td>
                                        <td>
                                            <div class="form-group">
                                                <input type="file" name="images[]" class="form-control" required>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <input type="text" name="img_sequence[]" class="form-control" v-bind:value=n>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </form>
					</div>
					
				</div>
			</div>

            <div class="col-md-6">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title">Insight Images</h3>
                    </div>
                    <div class="box-body">
                        <form id="imgForm">
                            @method('put')
                            <table class="table table-bordered">
                                <thead>
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Sequence</th>
                                    <th>Action</th>
                                </thead>
                                <tbody>
                                    @foreach($insightImages as $key => $image)
                                    <tr>
                                        <td>{{$image['id']}}</td>
                                        <td>
                                            <img src="{{asset($image['image_path'])}}" width="150">
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <input type="text" name="img_sequence[{{$image['id']}}]" class="form-control" value="{{$image['sequence']}}">
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <select class="form-control" name="status[{{$image['id']}}]">
                                                    <option value="1" @if($image['active']) selected @endif>Active</option>
                                                    <option value="0" @if($image['active'] == 0) selected @endif>Inactive</option>
                                                </select>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <button class="btn btn-primary pull-right">Submit</button>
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
        const { createApp, ref } = Vue

        createApp({
            data() {
                return {
                    totalImages: 0
                }
            }
        }).mount('#insightApp')    
    </script>

    <script>
        $('#status').val('{{$insight['active']}}');
        $('#free').val('{{$insight['is_free']}}');
        
        $('#form').submit(function(event) {
            event.preventDefault();

            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{route('admin.insights.update', $insight['id'])}}',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    if(error.status == 422){
                        errorSwal(error.responseJSON.message);
                    }else{
                        errorSwal('Something went wrong!');
                    }
                }
            });
        });

        $('#imgForm').submit(function(event) {
            event.preventDefault();

            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{route('admin.insight-images.update')}}',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    if(error.status == 422){
                        errorSwal(error.responseJSON.message);
                    }else{
                        errorSwal('Something went wrong!');
                    }
                }
            });
        });
    </script>
@endpush