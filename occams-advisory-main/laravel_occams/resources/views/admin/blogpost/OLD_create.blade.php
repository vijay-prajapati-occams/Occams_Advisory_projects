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
                                <h4 style="color: #fff;">Add Blog Post</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <form id="form" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="name"
                                                placeholder="Name*" required>
                                            <label class="floating__label" data-content="Name"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="date" name="podcast_date"
                                                placeholder="Date*" required>
                                            <label class="floating__label" data-content="Date"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="number" name="sequence"
                                                placeholder="Sequence*" required>
                                            <label class="floating__label" data-content="Sequence"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="category_id" name="category_id"
                                                required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <label class="floating__label" data-content="Category"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <textarea class="floating__input form-control" name="description" placeholder="Description*"></textarea>
                                            <label class="floating__label" data-content="Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <textarea id="editor" class="floating__input form-control" name="overview" placeholder="Overview*" required></textarea>
                                            <label class="floating__label" data-content="Overview"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_title"
                                                placeholder="SEO Title*">
                                            <label class="floating__label" data-content="SEO Title"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_keywords"
                                                placeholder="SEO Keywords*">
                                            <label class="floating__label" data-content="SEO Keywords"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text"
                                                name="seo_description" placeholder="SEO Description*">
                                            <label class="floating__label" data-content="SEO Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" name="is_recommended" required>
                                                <option value="1">Yes</option>
                                                <option value="0" selected>No</option>
                                            </select>
                                            <label class="floating__label" data-content="Is Recommended"></label>
                                        </div>
                                        @can('publish')
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="status" name="status"
                                                required>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                            <label class="floating__label" data-content="Status"></label>
                                        </div>
                                        @endcan
                                        <div class="floating col-sm-12">
                                            <label>Video File:</label>
                                            <input type="file" class="floating__input form-control-file"
                                                name="video_file">
                                        </div>
                                        <div class="floating col-sm-12">
                                            <label>Thumbnail:</label>
                                            <input type="file" class="floating__input form-control-file"
                                                name="thumbnail" required>
                                        </div>
                                        <div class="col-sm-12">
                                            @can('publish')
                                            <button type="submit" id="submit" class="btn btn-primary">Save</button>
                                            @else
                                            <button type="submit" id="submit" class="btn btn-primary">Save Draft</button>
                                            @endcan
                                            <p id="wait" style="display: none">Please wait...</p>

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
    <script src="{{ asset('js/ckeditor/ckeditor.js') }}"></script>

    <script type="text/javascript">
        CKEDITOR.replace('editor', window.getCkEditorConfig())

        $("#form").submit(function(e) {
            e.preventDefault(); // Prevent the form from submitting traditionally

            $('#submit').attr('disabled', 'disabled');
            $('#wait').show();
            $('#editor').val(CKEDITOR.instances['editor'].getData());
            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ route('admin.blogpost.store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(xhr, status, error) {
                    errorSwal(xhr.responseJSON.message);
                },
                complete: function() {
                    $('#submit').removeAttr('disabled');
                    $('#wait').hide();
                }
            });
        });
    </script>
 
@endpush
