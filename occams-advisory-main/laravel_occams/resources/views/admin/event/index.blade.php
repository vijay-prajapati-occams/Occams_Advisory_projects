@extends('layouts.admin_layout2')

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
                            <h4 style="color: #fff;">All Events</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <div class="row">
                                <div class="col-md-12">
									<table class="brand-table datatable">
										<thead>
											<tr>
												<th>ID</th>
												<th>Date</th>
												<th>Name</th>
												<th>URL</th>
												<th>Location</th>
                                                
                                                @can('edit')
												<th>Action</th>
                                                @endcan
											</tr>
										</thead>
										<tbody>
											@foreach($events as $event)
											<tr>
												<td>{{$event['id']}}</td>
												<td>{{date('Y-m-d', strtotime($event['event_date']))}}</td>
												<td>
                                                    <span class="table-cell-title">{{$event['event_name']}}</span>
                                                    <span class="table-cell-meta">{{ $event['location'] ?: 'Location pending' }} · {{ date('M d, Y', strtotime($event['event_date'])) }}</span>
                                                </td>
												<td>{{$event['slug']}}</td>
												<td>{{$event['location']}}</td>

                                                @can('edit')
												<td>
													<a href="{{route('admin.events.edit', $event['id'])}}" class="ti-pencil-alt"></a>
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

    <script type="text/javascript">
    	function updateStatus(el, id) {
            let status = 0;
            if( $(el).is(":checked") ) {
                status = 1;
            }

            let data = {active: status, _token: '{{csrf_token()}}'}

            $.ajax({
                url: '{{url('admin/podcasts/update-status')}}/'+id,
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
