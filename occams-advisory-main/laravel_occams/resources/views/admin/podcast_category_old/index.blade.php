@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper">
	<section class="content-header">
		<h1>Podcast Categories</h1>
		<ol class="breadcrumb">
			<li>
				<a href="{{route('admin.podcast-categories.create')}}"><button class="btn btn-sm btn-primary">Add</button></a>
			</li>
		</ol>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">All Podcast Categories</h3>
					</div>
					<div class="box-body">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>Name</th>
									<th>Sequence</th>
									<th>Status</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
								@foreach($categories as $category)
								<tr>
									<td>{{$category['name']}}</td>
									<td>{{$category['sequence']}}</td>
									<td>
										@if($category['active'])
										<small class="label label-success">Active</small>
										@else
										<small class="label label-danger">Inactive</small>
										@endif
									</td>
									<td>
										<a href="{{route('admin.podcast-categories.edit', $category['id'])}}" class="fa fa-pencil"></a>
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