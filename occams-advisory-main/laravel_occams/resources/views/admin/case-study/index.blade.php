@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .case-study-external-link {
        display: inline-flex !important;
        width: auto !important;
        height: auto !important;
        margin-left: 6px !important;
        padding: 0 !important;
        background: transparent !important;
        border: 0 !important;
        color: #f07030 !important;
        vertical-align: middle;
    }

    .case-study-external-link:hover {
        background: transparent !important;
        color: #ff9a59 !important;
        transform: none !important;
    }

    .case-study-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 16px;
    }

    .case-study-export-btn {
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

    .case-study-export-btn:hover {
        color: #fff;
        background: #d85f22;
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
                                <h4 style="color: #fff;">All Case Studies</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <div class="case-study-actions">
                                    <a href="{{ route('admin.case-studies.export') }}" class="case-study-export-btn">
                                        <i class="fas fa-file-export"></i>
                                        Export Case Studies
                                    </a>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <table class="brand-table datatable">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Date of Published</th>
                                                    <th>Category</th>
                                                    <th>Popularity</th>
                                                    @can('publish')
                                                        <th>Publish</th>
                                                    @endcan
                                                    @can('edit')
                                                        <th>Action</th>
                                                    @endcan
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($caseStudies as $caseStudy)
                                                    <tr>
                                                        <td>
                                                            <span class="table-cell-title">
                                                                {{ $caseStudy['name'] }}
                                                                <a href="{{ route('case-study.show', $caseStudy['slug']) }}" class="ti-new-window case-study-external-link" target="_blank"></a>
                                                            </span>
                                                            <span class="table-cell-meta">
                                                                {{ isset($caseStudy['category']['name']) ? $caseStudy['category']['name'] : 'Uncategorized' }}
                                                                ·
                                                                {{ $caseStudy['case_study_date'] ? date('M d, Y', strtotime($caseStudy['case_study_date'])) : date('M d, Y', strtotime($caseStudy['created_at'])) }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $caseStudy['case_study_date'] ? date('Y-m-d', strtotime($caseStudy['case_study_date'])) : optional($caseStudy['created_at'])->format('Y-m-d') }}</td>
                                                        <td>{{ isset($caseStudy['category']['name']) ? $caseStudy['category']['name'] : '' }}</td>
                                                        <td><span class="metric-pill">{{ $caseStudy['play_count'] }} Views</span></td>
                                                        @can('publish')
                                                            <td>
                                                                <div class="custom-control custom-switch">
                                                                    <input type="checkbox" class="custom-control-input"
                                                                        id="customSwitch{{ $caseStudy['id'] }}"
                                                                        @if ($caseStudy['active']) checked @endif
                                                                        onchange="updateStatus(this, '{{ $caseStudy['id'] }}')">
                                                                    <label class="custom-control-label" for="customSwitch{{ $caseStudy['id'] }}"></label>
                                                                </div>
                                                            </td>
                                                        @endcan
                                                        @can('edit')
                                                            <td>
                                                                <a href="{{ route('admin.case-studies.edit', $caseStudy['id']) }}" class="ti-pencil-alt"></a>
                                                                <a href="javascript:void(0)" class="ti-trash delete-post" data-id="{{ $caseStudy['id'] }}"></a>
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
    <script>
        function confirmDelete(postId) {
            let url = '{{ route("admin.case-studies.destroy", ":postId") }}';
            url = url.replace(':postId', postId);

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function () {
                            Swal.fire('Deleted!', 'Case study has been deleted.', 'success');
                            location.reload();
                        },
                        error: function () {
                            Swal.fire('Failed!', 'Failed to delete the case study.', 'error');
                        }
                    });
                }
            });
        }

        $(document).ready(function () {
            $(document).on('click', '.delete-post', function (e) {
                e.preventDefault();
                confirmDelete($(this).data('id'));
            });

            $('.datatable').DataTable({
                "order": [[1, 'desc']],
            });
        });

        function updateStatus(checkbox, id) {
            let isActive = checkbox.checked ? 1 : 0;

            $.ajax({
                url: '{{ route('admin.case-studies.update-status', ['id' => '__ID__']) }}'.replace('__ID__', id),
                type: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}',
                    active: isActive
                },
                success: function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Updated',
                        text: 'Case study status updated successfully!',
                        timer: 1500,
                        showConfirmButton: false
                    });
                },
                error: function () {
                    checkbox.checked = !checkbox.checked;
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: 'Failed to update case study status.'
                    });
                }
            });
        }
    </script>
    <link rel="stylesheet" type="text/css" href="{{ config('assets.datatable_css') }}">
    <script src="{{ config('assets.datatable_js') }}"></script>
@endpush
