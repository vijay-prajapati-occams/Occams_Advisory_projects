@extends('layouts.admin_layout2')


@section('header_content')

@can('create')
<ul>
    <li class="">
        <a href="{{route('admin.insight-categories.create')}}" class="send_doc">Add Category</a>
    </li>
</ul>
@endcan

@stop


@section('content')

<div class="main_content_iner" id="insightApp">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="white_card card_height_100 mb_30">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                            <h4 style="color: #fff;">All Insight Categories</h4>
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
											@foreach($categories as $category)
											<tr>
												<td>{{$category['name']}}</td>
												<td>{{$category['sequence']}}</td>
												<td>
													@if($category['active'])
													<span class="status-badge status-badge--active">Active</span>
													@else
													<span class="status-badge status-badge--inactive">Inactive</span>
													@endif
												</td>

												@can('edit')
												<td>
													<a href="{{route('admin.insight-categories.edit', $category['id'])}}" class="ti-pencil-alt"></a>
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
