@extends('layouts.admin_layout')

@section('body')
<div class="content-wrapper">
	<section class="content-header">
		<h1>Users</h1>
	</section>
	<section class="content">
		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Users</h3>
					</div>
					<div class="box-body">
						<table class="table table-bordered">
							<thead>
								<tr>
									<th>#</th>
									<th>Email</th>
								</tr>
							</thead>
							<tbody>
								@foreach($users as $user)
								<tr>
									<td>{{$user['id']}}</td>
									<td>{{$user['email']}}</td>
								</tr>
								@endforeach
							</tbody>
						</table>

						{{ $users->links() }}
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
@stop