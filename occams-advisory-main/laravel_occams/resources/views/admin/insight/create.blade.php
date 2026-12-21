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
                                <h4 style="color: #fff;">Add Insight</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <form id="form">
                                    @csrf
                                    <div class="row">
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="name"
                                                placeholder="Name*" required>
                                            <label class="floating__label" data-content="Name"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="number" name="sequence"
                                                placeholder="Sequence*" required>
                                            <label class="floating__label" data-content="Sequence"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="video_url"
                                                placeholder="Video URL*">
                                            <label class="floating__label" data-content="Video URL"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="insight_category_id"
                                                name="insight_category_id" required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <label class="floating__label" data-content="Category"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_title"
                                                placeholder="SEO Title*">
                                            <label class="floating__label" data-content="SEO Title"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_keywords"
                                                placeholder="SEO Keywords*">
                                            <label class="floating__label" data-content="SEO Kyewords"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text"
                                                name="seo_description" placeholder="SEO Description*">
                                            <label class="floating__label" data-content="SEO Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" name="free" required>
                                                <option value="1">Freemium</option>
                                                <option value="0" selected>Premium</option>
                                            </select>
                                            <label class="floating__label" data-content="Free"></label>
                                        </div>
                                        
                                        @can('publish')
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="status" name="active"
                                                required>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                            <label class="floating__label" data-content="Status"></label>
                                        </div>
                                        @endcan

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="number" name=""
                                                placeholder="Total Images*" v-model="totalImages" min="1" required>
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
                                                        <td>@{{ n }}</td>
                                                        <td>
                                                            <div class="form-group">
                                                                <input type="file" name="images[]" class="form-control"
                                                                    required>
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
    <script type="text/javascript">
        const {
            createApp,
            ref
        } = Vue

        createApp({
            data() {
                return {
                    totalImages: 1
                }
            }
        }).mount('#insightApp')
    </script>

    <script>
        $('#form').submit(function(event) {
            event.preventDefault();

            $('#submit').attr('disabled', 'disabled');
            $('#wait').show();

            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{ route('admin.insights.store') }}',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    console.log(error.responseJSON);
                    if (error.status == 422) {
                        errorSwal(error.responseJSON.message);
                    } else {
                        errorSwal('Something went wrong!');
                    }
                },
                complete: function() {
                    $('#submit').removeAttr('disabled');
                    $('#wait').hide();
                }
            });
        });
    </script>
@endpush
