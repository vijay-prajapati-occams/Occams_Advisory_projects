@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .blogpost-external-link {
        display: inline-flex !important;
        width: auto !important;
        height: auto !important;
        margin-left: 6px !important;
        margin-right: 0 !important;
        padding: 0 !important;
        background: transparent !important;
        border: 0 !important;
        color: #f07030 !important;
        vertical-align: middle;
    }

    .blogpost-external-link:hover {
        background: transparent !important;
        color: #ff9a59 !important;
        transform: none !important;
    }

    .blogpost-actions {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 16px;
    }

    .blogpost-export-btn {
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

    .blogpost-export-btn:hover {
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
                                <h4 style="color: #fff;">All Blog Posts</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <div class="blogpost-actions">
                                    <a href="{{ route('admin.blogpost.export') }}" class="blogpost-export-btn">
                                        <i class="fas fa-file-export"></i>
                                        Export Blogs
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
                                                    <!-- <th>Sequence</th> -->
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
                                                @foreach ($blogposts as $blogpost)
                                                    <tr>
                                                        <td>
                                                            <span class="table-cell-title">
                                                                {{ $blogpost['name'] }}
                                                                <a href="{{ route('blog.show', $blogpost['slug']) }}" class="ti-new-window blogpost-external-link" target="_blank"></a>
                                                            </span>
                                                            <span class="table-cell-meta">{{ isset($blogpost['category']['name']) ? $blogpost['category']['name'] : 'Uncategorized' }} · {{ $blogpost['blogpost_date'] ? date('M d, Y', strtotime($blogpost['blogpost_date'])) : date('M d, Y', strtotime($blogpost['created_at'])) }}</span>
                                                        </td>
                                                        <td>{{ $blogpost['blogpost_date'] ? date('Y-m-d', strtotime($blogpost['blogpost_date'])) : optional($blogpost['created_at'])->format('Y-m-d') }}</td>
                                                        <td>{{ (isset($blogpost['category']['name']) ? $blogpost['category']['name'] : '') }}</td>
                                                        <!-- <td>{{ $blogpost['sequence'] }}</td> -->
                                                        <td><span class="metric-pill">{{ $blogpost['play_count'] }} Plays</span></td>

                                                        @can('publish')
                                                        <td>
                                                            <div class="custom-control custom-switch">
                                                                <input type="checkbox" class="custom-control-input"
                                                                    id="customSwitch{{ $blogpost['id'] }}"
                                                                    @if ($blogpost['active']) checked @endif
                                                                    onchange="updateStatus(this, '{{ $blogpost['id'] }}')">
                                                                <label class="custom-control-label"
                                                                    for="customSwitch{{ $blogpost['id'] }}"></label>
                                                            </div>

                                                            {{-- @if ($blogpost['active'])
													<label class="badge bg-success">Active</label>
													@else
													<label class="badge bg-danger">Inactive</label>
													@endif --}}
                                                        </td>
                                                        @endcan

                                                        @can('edit')
                                                        <td>
                                                            <a href="{{ route('admin.blogpost.edit', $blogpost['id']) }}"
                                                                class="ti-pencil-alt"></a>
                                                            <a href="javascript:void(0)" class="ti-trash delete-post" data-id="{{ $blogpost['id'] }}"></a>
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
        $(document).ready(function () {
            // Delete Post with SweetAlert Confirmation
            $('.delete-post').on('click', function (e) {
                e.preventDefault();

                let postId = $(this).data('id');
                let url = '{{ route("admin.blogpost.destroy", ":postId") }}'; // Route for deleting the post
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
                                _token: '{{ csrf_token() }}' // Send CSRF token for security
                            },
                            success: function (response) {
                                Swal.fire(
                                    'Deleted!',
                                    'Your post has been deleted.',
                                    'success'
                                );
                                location.reload();
                                // Remove the deleted post from the UI
                                // $(`button[data-id="${postId}"]`).closest('.col-md-4').fadeOut(300, function () {
                                //     $(this).remove();
                                // });
                            },
                            error: function () {
                                Swal.fire(
                                    'Failed!',
                                    'Failed to delete the post.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
    <link rel="stylesheet" type="text/css" href="{{ config('assets.datatable_css') }}">
    <script src="{{ config('assets.datatable_js') }}"></script>

    <script>
        // let table = new DataTable('.datatable');
        $('.datatable').DataTable({
            "order": [[1, 'desc']], // Sort by the first column (0-based index) in ascending order
            "drawCallback": function() {
                $('.delete-post').on('click', function (e) {
                    e.preventDefault();

                    let postId = $(this).data('id');
                    let url = '{{ route("admin.blogpost.destroy", ":postId") }}'; // Route for deleting the post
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
                                    _token: '{{ csrf_token() }}' // Send CSRF token for security
                                },
                                success: function (response) {
                                    Swal.fire(
                                        'Deleted!',
                                        'Your post has been deleted.',
                                        'success'
                                    );
                                    location.reload();
                                    // Remove the deleted post from the UI
                                    // $(`button[data-id="${postId}"]`).closest('.col-md-4').fadeOut(300, function () {
                                    //     $(this).remove();
                                    // });
                                },
                                error: function () {
                                    Swal.fire(
                                        'Failed!',
                                        'Failed to delete the post.',
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                });
            }
        });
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
                url: '{{ route('admin.blogpost.update-status', ['id' => '__ID__']) }}'.replace('__ID__', id),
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
