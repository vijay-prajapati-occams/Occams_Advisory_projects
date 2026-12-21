@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .insight-external-link {
        display: inline-flex !important;
        width: auto !important;
        height: auto !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        border: 0 !important;
        color: #f07030 !important;
    }

    .insight-external-link:hover {
        background: transparent !important;
        color: #ff9a59 !important;
        transform: none !important;
    }
</style>
@endsection

@section('content')

<div class="main_content_iner" id="insightApp">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <a href="{{ url()->previous() }}" class="back-btn-admin">
                    <span class="xyz-abc">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </span>
                </a>
                <div class="white_card card_height_100 mb_30">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                            <h4 style="color: #fff;">All Insights</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <table class="brand-table datatable">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Title</th>
                                                <th>Date of Published</th>
                                                <th>Category</th>
                                                <th>Popularity</th>

                                                @can('publish')
                                                <th>Publish</th>
                                                @endcan

                                                <th>Go to Link</th>

                                                @can('edit')
                                                <th>Action</th>
                                                <th>Edit</th>
                                                @endcan
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($insights as $insight)
                                            <tr>
                                                <td>{{$insight['id']}}</td>
                                                <td>
                                                    <span class="table-cell-title">{{$insight['name']}}</span>
                                                    <span class="table-cell-meta">{{$insight['category_name'] ?: 'Uncategorized'}} · {{ date('M d, Y', strtotime($insight['created_at'])) }}</span>
                                                </td>
                                                <td>{{$insight['created_at']}}</td>
                                                <td>{{$insight['category_name']}}</td>
                                                <td><span class="metric-pill">{{$insight['view_count']}} Views</span></td>

                                                @can('publish')
                                                <td>
                                                    <div class="custom-control custom-switch">
                                                        <input type="checkbox" class="custom-control-input" id="customSwitch{{$insight['id']}}" @if($insight['active']) checked @endif
                                                            onchange="updateStatus(this, '{{$insight['id']}}')">
                                                        <label class="custom-control-label" for="customSwitch{{$insight['id']}}"></label>
                                                    </div>
                                                </td>
                                                @endcan
                                                
                                                <td>
                                                    <a href="{{url('insights/'.$insight['slug'])}}" class="ti-new-window insight-external-link" target="_blank"></a>
                                                </td>

                                                @can('edit')
                                                <td>
                                                    <select onchange="updateAccess(this, '{{$insight['id']}}')">
                                                        <option value="1" @if($insight['is_free'] == 1) selected @endif)>Freemium</option>
                                                        <option value="0" @if($insight['is_free'] == 0) selected @endif>Premium</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <a href="{{route('admin.insights.edit', $insight['id'])}}" class="ti-pencil-alt"></a>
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
    <link rel="stylesheet" type="text/css" href="{{config('assets.datatable_css')}}">
    <script src="{{config('assets.datatable_js')}}"></script>

    <script>
        let table = new DataTable('.datatable');
    </script>

    <script>
        function updateStatus(el, id) {
            let status = 0;
            if( $(el).is(":checked") ) {
                status = 1;
            }

            let data = {active: status, _token: '{{csrf_token()}}'}

            $.ajax({
                url: '{{url('admin/insights/update-status')}}/'+id,
                type: 'PATCH',
                data: data,
                success: function(res) {
                    alert(res.message);
                },
                error: function() {
                    alert('Soemthing went wrong!');
                }
            })
        }

        function updateAccess(el, id) {
            let isFree = $(el).val();
            let data = {is_free: isFree, _token: '{{csrf_token()}}'}

            $.ajax({
                url: '{{url('admin/insights/update-access')}}/'+id,
                type: 'PATCH',
                data: data,
                success: function(res) {
                    alert(res.message);
                },
                error: function() {
                    alert('Soemthing went wrong!');
                }
            })
        }
    </script>
@endpush
