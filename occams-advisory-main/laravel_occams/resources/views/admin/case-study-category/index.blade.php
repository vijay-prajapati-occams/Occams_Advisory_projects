@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .case-study-admin-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 18px;
    }

    .case-study-admin-add {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 8px;
        background: #f07030;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
    }

    .case-study-admin-add:hover {
        color: #fff;
        background: #d85f22;
    }

    .case-study-delete-form {
        display: inline;
    }

    .case-study-delete-btn {
        border: 0;
        background: transparent;
        color: inherit;
        cursor: pointer;
        padding: 0;
    }
</style>
@endsection

@section('header_content')
@can('create')
<ul>
    <li class="">
        <a href="{{route('admin.case-study-categories.create')}}" class="send_doc">Add Category</a>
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
                            <h4 style="color: #fff;">All Case Study Categories</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            @can('create')
                            <div class="case-study-admin-actions">
                                <a href="{{ route('admin.case-study-categories.create') }}" class="case-study-admin-add">
                                    <i class="fas fa-plus"></i>
                                    Add Category
                                </a>
                            </div>
                            @endcan
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="brand-table">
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
													<span class="status-badge status-badge--active">Active</span>
													@else
													<span class="status-badge status-badge--inactive">Inactive</span>
													@endif
												</td>
												<td>
													@can('edit')
													<a href="{{route('admin.case-study-categories.edit', $category['id'])}}" class="ti-pencil-alt"></a>
													@endcan
													@can('delete')
													<form class="case-study-delete-form" method="POST" action="{{ route('admin.case-study-categories.destroy', $category['id']) }}" onsubmit="return confirm('Are you sure you want to delete this category?');">
														@csrf
														@method('DELETE')
														<button type="submit" class="ti-trash case-study-delete-btn"></button>
													</form>
													@endcan
												</td>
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
