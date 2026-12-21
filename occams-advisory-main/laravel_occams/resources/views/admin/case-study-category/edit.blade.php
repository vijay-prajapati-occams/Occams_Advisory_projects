@extends('layouts.admin_layout2')

@section('content')
<div class="main_content_iner">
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
                            <h4 style="color: #fff;">Edit Case Study Category</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <form id="categoryForm" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="name" placeholder="Name*" value="{{$category['name']}}" required>
                                        <label class="floating__label" data-content="Name"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="number" name="sequence" placeholder="Sequence*" value="{{$category['sequence']}}" required>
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
    </div>
</div>
@stop

@push('bottom_script')
    <script>
        $('#status').val('{{$category['active']}}');
        $('#categoryForm').submit(function(event) {
            event.preventDefault();

            var formData = $(this).serialize();

            $.ajax({
                type: 'POST',
                url: '{{route('admin.case-study-categories.update', $category['id'])}}',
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
@endpush
