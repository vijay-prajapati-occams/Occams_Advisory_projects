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
                            <h4 style="color: #fff;">All Authors</h4>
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
												<th>Name</th>
												<th>Designation</th>
                                                <th>Website</th>

                                                @canany(['edit', 'publish', 'delete'])
                                                <th>Action</th>
                                                @endcanany
											</tr>
										</thead>
										<tbody>
                                            @foreach($authors as $author)
											<tr>
                                                <td>{{ $author['id'] }}</td>
                                                <td>
                                                    <span class="table-cell-title">{{ $author['name'] }}</span>
                                                    <span class="table-cell-meta">{{ $author['designation'] ?: 'Team member' }} · Author Profile</span>
                                                </td>
                                                <td>{{ $author['designation'] }}</td>
                                                <td>
                                                    @if($author['active'])
                                                    <span class="badge bg-success">Visible</span>
                                                    @else
                                                    <span class="badge bg-secondary">Hidden</span>
                                                    @endif
                                                </td>

                                                @canany(['edit', 'publish', 'delete'])
                                                <td>
                                                    <div class="d-flex align-items-center" style="gap: 14px;">
                                                        @can('edit')
                                                        <a href="{{ route('admin.authors.edit', $author['id']) }}" class="ti-pencil-alt" title="Edit author"></a>
                                                        @endcan
                                                        @can('publish')
                                                        <a href="javascript:void(0);"
                                                            class="fa {{ $author['active'] ? 'fa-eye-slash text-warning' : 'fa-eye text-success' }} js-toggle-author-status"
                                                            data-url="{{ route('admin.authors.update-status', $author['id']) }}"
                                                            data-name="{{ $author['name'] }}"
                                                            data-active="{{ $author['active'] ? 1 : 0 }}"
                                                            title="{{ $author['active'] ? 'Hide author from website' : 'Show author on website' }}"></a>
                                                        @endcan
                                                        @can('delete')
                                                        <a href="javascript:void(0);"
                                                            class="fa fa-trash text-danger js-delete-author"
                                                            data-url="{{ route('admin.authors.destroy', $author['id']) }}"
                                                            data-name="{{ $author['name'] }}"
                                                            title="Delete author"></a>
                                                        @endcan
                                                    </div>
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
	<link rel="stylesheet" type="text/css" href="{{config('assets.datatable_css')}}">
    <script src="{{config('assets.datatable_js')}}"></script>

    <script>
        let table = new DataTable('.datatable');
    </script>

    <script>
        $(document).on('click', '.js-delete-author', function() {
            const url = $(this).data('url');
            const name = $(this).data('name');

            Swal.fire({
                title: 'Delete author?',
                text: 'This will permanently remove ' + name + ' from the CMS.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#F47B39',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Delete'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: url,
                    type: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        successSwal(response.message || 'Author deleted successfully.');
                        window.setTimeout(function() {
                            location.reload();
                        }, 700);
                    },
                    error: function(xhr) {
                        errorSwal(xhr.responseJSON?.message || 'Unable to delete author.');
                    }
                });
            });
        });

        $(document).on('click', '.js-toggle-author-status', function() {
            const $button = $(this);
            const url = $button.data('url');
            const name = $button.data('name');
            const isActive = Number($button.data('active')) === 1;
            const nextState = isActive ? 0 : 1;

            Swal.fire({
                title: isActive ? 'Hide author?' : 'Show author?',
                text: isActive
                    ? name + ' will be hidden from the website.'
                    : name + ' will become visible on the website.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#F47B39',
                cancelButtonColor: '#64748b',
                confirmButtonText: isActive ? 'Hide' : 'Show'
            }).then((result) => {
                if (!result.isConfirmed) {
                    return;
                }

                $.ajax({
                    url: url,
                    type: 'PATCH',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    data: {
                        active: nextState
                    },
                    success: function(response) {
                        successSwal(response.message || 'Author status updated successfully.');
                        window.setTimeout(function() {
                            location.reload();
                        }, 700);
                    },
                    error: function(xhr) {
                        errorSwal(xhr.responseJSON?.message || 'Unable to update author visibility.');
                    }
                });
            });
        });
    </script>
@endpush
