@extends('layouts.admin_layout2')

@section('content')
<div class="main_content_iner">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <a href="{{ route('admin.team-groups.index') }}" class="back-btn-admin">
                    <span class="xyz-abc">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </span>
                </a>
                <div class="white_card card_height_100 mb_30">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                            <h4 style="color: #fff;">Edit Group</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <form id="form" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="name" placeholder="Name*" value="{{$group['name']}}" required>
                                        <label class="floating__label" data-content="Name"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="slug" placeholder="Slug*" required value="{{$group['slug']}}">
                                        <label class="floating__label" data-content="Slug"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="view_file" placeholder="View File*" required value="{{$group['view_file']}}">
                                        <label class="floating__label" data-content="View File"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="number" name="sequence" placeholder="Sequence*" value="{{$group['sequence']}}" required>
                                        <label class="floating__label" data-content="Sequence"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="status" name="active" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <label class="floating__label" data-content="Status"></label>
                                    </div>

                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 justify-content-center">
            <div class="col-lg-12">
                <div class="white_card card_height_100 mb_30">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                            <h4 style="color: #fff;">Authors</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <form action="{{url('admin/team-groups/update-authors')}}" method="POST">
                                @csrf
                                @method('PATCH')
                                
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Author</th>
                                        </tr>
                                    </thead>
                                    <tbody class="sortable">
                                        @foreach($group_authors as $groupAuthor)
                                        <tr>
                                            <td>
                                                :::
                                            </td>
                                            <td>
                                                <input type="hidden" name="group_author_id[]" value="{{$groupAuthor['id']}}">
                                                {{$groupAuthor['name']}}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <button class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('bottom_script')

    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <script>
        $('#status').val('{{$group['active']}}');
        $('#form').submit(function(event) {
            event.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '{{route('admin.team-groups.update', $group['id'])}}',
                data: formData,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    console.log(error.responseJSON);
                    if(error.status == 422){
                        Swal.fire(
                            'Error!',
                            error.responseJSON.message,
                            'error'
                        )
                    }else{
                        Swal.fire(
                            'Error!',
                            'Something went wrong!',
                            'error'
                        )
                    }
                }
            });
        });
    </script>

    <script type="text/javascript">
        $( function() {
            $( ".sortable" ).sortable();
        });
    </script>
@endpush
