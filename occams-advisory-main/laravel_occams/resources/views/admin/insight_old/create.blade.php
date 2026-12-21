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
						<h3 class="box-title">Add Insight</h3>
					</div>
					<div class="box-body">
						<form id="form">
                            <div class="form-group">
                                <label>Name:</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="sequence">Sequence:</label>
                                <input type="number" class="form-control" id="sequence" name="sequence" required>
                            </div>
                            <div class="form-group">
                                <label>Free:</label>
                                <select class="form-control" name="free" required>
                                    <option value="1">Yes</option>
                                    <option value="0" selected>No</option>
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
                                <label for="status">Total Images:</label>
                                <input type="number" name="" class="form-control" min="1" max="20" v-model="totalImages">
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
                    totalImages: 1
                }
            }
        }).mount('#insightApp')    
    </script>

    <script>
        $('#form').submit(function(event) {
            event.preventDefault();

            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{route('admin.insights.store')}}',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    console.log(error.responseJSON);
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