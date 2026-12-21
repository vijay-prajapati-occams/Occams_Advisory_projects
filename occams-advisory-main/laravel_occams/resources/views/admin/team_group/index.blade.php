@extends('layouts.admin_layout2')


@section('header_content')

@can('create')
<ul>
    <li class="">
        <a href="{{route('admin.team-groups.create')}}" class="send_doc">Add Group</a>
    </li>
</ul>
@endcan

@stop


@section('content')

<div class="main_content_iner">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="white_card card_height_100 mb_30">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                            <h4 style="color: #fff;">All Team Groups</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="brand-table">
										<thead>
											<tr>
												<th>Name</th>
												<th>Sequence</th>
												<th>Status</th>

												@can('edit')
												<th>Action</th>
												@endcan

											</tr>
										</thead>
										<tbody>
											@foreach($groups as $group)
											<tr>
												<td>{{$group['name']}}</td>
												<td>{{$group['sequence']}}</td>
												<td>
													@if($group['active'])
													<span class="status-badge status-badge--active">Active</span>
													@else
													<span class="status-badge status-badge--inactive">Inactive</span>
													@endif
												</td>

												@can('edit')
												<td>
													<a href="{{route('admin.team-groups.edit', $group['id'])}}" class="ti-pencil-alt"></a>
												</td>
												@endcan


											</tr>
											@endforeach
										</tbody>
									</table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('bottom_script')
    
@endpush
