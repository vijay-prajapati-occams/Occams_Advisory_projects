@extends('layouts.admin_layout2')

@section('top_css')
    <style type="text/css">
        .ck-editor__editable {
            min-height: 250px !important;
        }
    </style>
@stop

@section('content')

    <div class="main_content_iner" id="eventApp">
        <div class="container-fluid p-0">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    {{-- <a href="{{ url()->previous() }}" class="back-btn-admin"> --}}
                    {{-- <span class="xyz-abc">
                        <i class="fas fa-arrow-left"></i>
                        Back
                    </span> --}}
                    </a>
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4 style="color: #fff;">Add Blog ( Step 1 )</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <form id="form" enctype="multipart/form-data">
                                    {{-- @csrf --}}
                                    <div class="row">
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="event_name"
                                                placeholder="Blog Titile" maxlength="70" required>
                                            <label class="floating__label" data-content="Blog Titile"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="slug"
                                                placeholder="Slug" required>
                                            <label class="floating__label" data-content="Slug"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <textarea id="editor" class="floating__input form-control" name="long_desc" rows="3"
                                                placeholder="Long Description" required></textarea>
                                            <label class="floating__label" data-content="Long Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="date" name="event_date"
                                                placeholder="Blog Date" required>
                                            <label class="floating__label" data-content="Blog Date"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <textarea class="floating__input form-control" name="short_desc" rows="3" placeholder="Short Description"
                                                maxlength="300" required></textarea>
                                            <label class="floating__label" data-content="Short Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_title"
                                                placeholder="SEO Title">
                                            <label class="floating__label" data-content="SEO Title"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_keywords"
                                                placeholder="SEO Keywords">
                                            <label class="floating__label" data-content="SEO Keywords"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text"
                                                name="seo_description" placeholder="SEO Description">
                                            <label class="floating__label" data-content="SEO Description"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="status" name="active"
                                                placeholder="Status" required>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                            <label class="floating__label" data-content="Status"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <label>Thumnail:</label>
                                            <input type="file" class="floating__input form-control-file"
                                                name="thumbnail" required>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <label>Banner:</label>
                                            <input type="file" class="floating__input form-control-file"
                                                name="banner_img" required>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="number" name=""
                                                placeholder="Total Images*" v-model="totalImages" min="0"
                                                required>
                                            <label class="floating__label" data-content="Total Images"></label>
                                        </div>

                                        <div class="col-sm-12">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <th>#</th>
                                                    <th>Image</th>
                                                    <th>Sequence</th>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="n in totalImages">
                                                        {{-- <td>@{{ n }}</td> --}}
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="file" name="images[]"
                                                                    class="form-control" required>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="text" name="img_sequence[]"
                                                                    class="form-control" v-bind:value=n>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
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
                <div class="col-md-3">

                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4 style="color: #fff;">Add Blog ( Final Step )</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <form id="form" enctype="multipart/form-data">
                                    {{-- @csrf --}}
                                    <div class="row">


                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="event_category_id"
                                                name="event_category_id" required>
                                                <option value="">Select Category</option>
                                                {{-- @foreach ($categories as $category)
                                                <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                            @endforeach --}}
                                            </select>
                                            <label class="floating__label" data-content="Category"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="event_category_id"
                                                name="event_category_id" required>
                                                <option value="">Select Author</option>
                                                {{-- @foreach ($categories as $category)
                                                <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                            @endforeach --}}
                                            </select>
                                            <label class="floating__label" data-content="Category"></label>
                                        </div>

                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary">Preview</button>
                                        </div>
                                        <div class="col-sm-12 mt-2">
                                            <button type="submit" class="btn btn-primary">Draft</button>
                                        </div>
                                        <div class="col-sm-12 mt-2">
                                            <button type="submit" class="btn btn-primary">Publish</button>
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
    </div>
@stop

@push('bottom_script')
    <script src="{{ asset('js/ckeditor/ckeditor.js') }}"></script>

    <script type="text/javascript">
        const {
            createApp,
            ref
        } = Vue

        createApp({
            data() {
                return {
                    totalImages: 0
                }
            }
        }).mount('#eventApp')
    </script>

    <script type="text/javascript">
        $("#form").submit(function(e) {
            e.preventDefault(); // Prevent the form from submitting traditionally

            // $('#editor').val(myEditor.getData());
            $('#editor').val(CKEDITOR.instances['editor'].getData());
            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ route('admin.blog.store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    errorSwal(error.responseJSON.message);
                }
            });
        });
    </script>

    <script>
        CKEDITOR.replace('editor', window.getCkEditorConfig())
    </script>
@endpush
