@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .podcast-category-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .podcast-category-add {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(244, 123, 57, 0.96) 0%, rgba(0, 135, 189, 0.96) 100%);
        color: #fff !important;
        font-weight: 700;
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.18);
    }

    .podcast-category-note {
        color: #8fa3bd;
        font-size: 14px;
        margin: 8px 0 0;
    }

    .podcast-category-table-wrap {
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 18px;
    }

    .podcast-category-action {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: rgba(0, 135, 189, 0.1);
        color: #84ddff !important;
        border: 1px solid rgba(0, 135, 189, 0.16);
    }

    .podcast-category-action:hover {
        background: rgba(244, 123, 57, 0.14);
        border-color: rgba(244, 123, 57, 0.2);
        color: #ffc39f !important;
    }
</style>
@endsection


@section('header_content')
@can('create')
<ul>
    <li class="">
        <a href="{{route('admin.podcast-categories.create')}}" class="podcast-category-add">
            <i class="fas fa-plus"></i>
            Add Category
        </a>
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
                            <h4 style="color: #fff;">All Podcast Categories</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="podcast-category-toolbar">
                            <div>
                                <h2 class="brand-section-title">Category Directory</h2>
                                <p class="podcast-category-note">Manage podcast and webinar categories with clearer status and ordering visibility.</p>
                            </div>
                        </div>

                        <div class="QA_section podcast-category-table-wrap">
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
													<span class="brand-badge brand-badge--blue">Active</span>
													@else
													<span class="brand-badge brand-badge--orange">Inactive</span>
													@endif
												</td>

												@can('edit')
												<td>
													<a href="{{route('admin.podcast-categories.edit', $category['id'])}}" class="podcast-category-action">
                                                        <i class="fas fa-pen"></i>
                                                    </a>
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
