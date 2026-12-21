@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper">
	<section class="content-header">
		<h1>Podcasts</h1>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">All Podcasts</h3>
					</div>
					<div class="box-body">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>Name</th>
									<th>Category</th>
									<th>Sequence</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach($podcasts as $podcast)
								<tr>
									<td>{{$podcast['name']}}</td>
									<td>{{$podcast['category']['name']}}</td>
									<td>{{$podcast['sequence']}}</td>
									<td>
										@if($podcast['active'])
										<label class="label label-success">Active</label>
										@else
										<label class="label label-danger">Inactive</label>
										@endif
									</td>
									<td>
										<a href="{{route('admin.podcasts.edit', $podcast['id'])}}"><button class="btn btn-xs btn-primary">Edit</button></a>
										
										{{-- <button class="btn btn-danger">Delete</button> --}}
									</td>
								</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
@stop