@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .podcast-list-shell {
        display: grid;
        gap: 22px;
    }

    .podcast-list-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        width: fit-content;
        margin-bottom: 6px;
    }

    .podcast-list-topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }

    .podcast-list-note {
        color: #8fa3bd;
        font-size: 14px;
        margin: 8px 0 0;
    }

    .podcast-list-table-wrap {
        border-radius: 22px;
        background: rgba(255, 255, 255, 0.025);
        border: 1px solid rgba(255, 255, 255, 0.05);
        padding: 18px;
    }

    .podcast-list-name {
        color: inherit;
    }

    .podcast-list-action {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.04);
        color: #dbe3ef !important;
        text-decoration: none !important;
    }

    .podcast-list-action:hover {
        background: rgba(255, 255, 255, 0.10);
        color: #ffffff !important;
    }

    .podcast-list-action-form {
        display: inline-flex;
        margin: 0;
    }

    .podcast-list-action--delete {
        background: rgba(240, 112, 48, 0.12);
        border-color: rgba(240, 112, 48, 0.2);
        color: #ffbc99 !important;
        cursor: pointer;
    }

    .podcast-list-action--delete:hover {
        background: rgba(240, 112, 48, 0.22);
        color: #ffffff !important;
    }

    .podcast-list-muted {
        color: #8fa3bd;
    }

    .podcast-list-shell .dataTables_wrapper .dataTables_length label,
    .podcast-list-shell .dataTables_wrapper .dataTables_filter label,
    .podcast-list-shell .dataTables_wrapper .dataTables_info {
        color: #d4dfec !important;
    }

    .podcast-list-shell .dataTables_wrapper .dataTables_length select,
    .podcast-list-shell .dataTables_wrapper .dataTables_filter input {
        min-height: 46px;
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.03) !important;
        color: #f4f7fb !important;
        padding: 0 14px;
    }

    .podcast-list-shell .dataTables_wrapper .dataTables_filter input {
        margin-left: 10px;
    }

    .podcast-list-shell .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 42px;
        min-height: 42px;
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        border-radius: 12px !important;
        border: 1px solid rgba(255, 255, 255, 0.06) !important;
        background: rgba(255, 255, 255, 0.035) !important;
        color: #d9e5f2 !important;
        margin-left: 8px;
    }

    .podcast-list-shell .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .podcast-list-shell .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #f07030 !important;
        color: #fff !important;
        border-color: transparent !important;
    }

    .podcast-list-shell .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .podcast-list-shell .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: rgba(255, 255, 255, 0.025) !important;
        color: #71839a !important;
        border-color: rgba(255, 255, 255, 0.04) !important;
    }
</style>
@endsection

@section('content')

    <div class="main_content_iner" id="insightApp">
        <div class="container-fluid p-0">
            <div class="podcast-list-shell">
                <div class="col-lg-12">
                    <div class="podcast-list-topbar">
                        <a href="{{ url()->previous() }}" class="back-btn-admin podcast-list-back">
                            <span class="xyz-abc">
                                <i class="fas fa-arrow-left"></i>
                                Back
                            </span>
                        </a>
                    </div>
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4 style="color: #fff;">All Podcasts</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div>
                                <h2 class="brand-section-title">Publishing Directory</h2>
                                <p class="podcast-list-note">Review published podcast records, update live status, and edit each entry with cleaner operational control.</p>
                            </div>

                            <div class="QA_section podcast-list-table-wrap">
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="brand-table datatable">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Date of Published</th>
                                                    <th>Category</th>
                                                    <th>Sequence</th>
                                                    <th>Popularity</th>

                                                    @can('publish')
                                                    <th>Publish</th>
                                                    @endcan

                                                    @canany(['edit', 'delete'])
                                                    <th>Action</th>
                                                    @endcanany
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($podcasts as $podcast)
                                                    <tr>
                                                        <td>
                                                            <span class="table-cell-title">{{ $podcast['name'] }}</span>
                                                            <span class="table-cell-meta">{{ $podcast['category']['name'] ?? 'Uncategorized' }} · {{ date('M d, Y', strtotime($podcast['created_at'])) }}</span>
                                                        </td>
                                                        <td class="podcast-list-muted">{{ $podcast['created_at'] }}</td>
                                                        <td class="podcast-list-muted">{{ $podcast['category']['name'] }}</td>
                                                        <td class="podcast-list-muted">{{ $podcast['sequence'] }}</td>
                                                        <td><span class="metric-pill">{{ $podcast['play_count'] }} Plays</span></td>

                                                        @can('publish')
                                                        <td>
                                                            <div class="custom-control custom-switch podcast-list-switch">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customSwitch{{ $podcast['id'] }}"
                                                                    @if ($podcast['active']) checked @endif
                                                                    onchange="updateStatus(this, '{{ $podcast['id'] }}')">
                                                                <label class="custom-control-label"
                                                                    for="customSwitch{{ $podcast['id'] }}"></label>
                                                            </div>

                                                            {{-- @if ($podcast['active'])
													<label class="badge bg-success">Active</label>
													@else
													<label class="badge bg-danger">Inactive</label>
													@endif --}}
                                                        </td>
                                                        @endcan

                                                        @canany(['edit', 'delete'])
                                                        <td>
                                                            @can('edit')
                                                            <a href="{{ route('admin.podcasts.edit', $podcast['id']) }}"
                                                                class="podcast-list-action" title="Edit podcast">
                                                                <i class="fas fa-pen"></i>
                                                            </a>
                                                            @endcan

                                                            @can('delete')
                                                            <form method="POST"
                                                                action="{{ route('admin.podcasts.destroy', $podcast['id']) }}"
                                                                class="podcast-list-action-form"
                                                                onsubmit="return confirm('Are you sure you want to delete this podcast?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="podcast-list-action podcast-list-action--delete"
                                                                    title="Delete podcast">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                            @endcan
                                                        </td>
                                                        @endcanany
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
    <link rel="stylesheet" type="text/css" href="{{ config('assets.datatable_css') }}">
    <script src="{{ config('assets.datatable_js') }}"></script>

    <script>
        let table = new DataTable('.datatable');
    </script>

    <script type="text/javascript">
        function updateStatus(el, id) {
            let status = 0;
            if ($(el).is(":checked")) {
                status = 1;
            }

            let data = {
                active: status,
                _token: '{{ csrf_token() }}'
            }

            $.ajax({
                url: '{{ url('admin/podcasts/update-status') }}/' + id,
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
