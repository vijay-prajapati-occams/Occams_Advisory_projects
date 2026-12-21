@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper">
	<section class="content-header">
		<h1>Insights</h1>
		<ol class="breadcrumb">
			<li>
				<a href="{{route('admin.insights.create')}}"><button class="btn btn-sm btn-primary">Add</button></a>
			</li>
		</ol>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">All Insights</h3>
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
								@foreach($insights as $insight)
								<tr>
									<td>{{$insight['name']}}</td>
									<td>{{$insight['sequence']}}</td>
									<td>
										@if($insight['active'])
										<small class="label label-success">Active</small>
										@else
										<small class="label label-danger">Inactive</small>
										@endif

										@if($insight['is_free'])
										<small class="label label-success">Free</small>
										@else
										<small class="label label-danger">Free</small>
										@endif
									</td>
									<td>
										<a href="{{route('admin.insights.edit', $insight['id'])}}" class="fa fa-pencil"></a>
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