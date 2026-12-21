@extends('layouts.admin_layout2')

@section('content')

<div class="main_content_iner" id="insightApp">
    <div class="container-fluid p-0">
        <div class="row justify-content-center">
            <div class="col-lg-5">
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
                            <h4 style="color: #fff;">Edit Insight</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">

                            <form id="form">
                                @method('PUT')
                                @csrf
                                <div class="row">
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="name" placeholder="Name*" value="{{$insight['name']}}" required>
                                        <label class="floating__label" data-content="Name"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="number" name="sequence" placeholder="Sequence*" value="{{$insight['sequence']}}" required>
                                        <label class="floating__label" data-content="Sequence"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="video_url" placeholder="Video URL*"
                                            value="{{$insight['video_url']}}">
                                        <label class="floating__label" data-content="Video URL"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="insight_category_id" name="insight_category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{$category['id']}}">{{$category['name']}}</option>
                                            @endforeach
                                        </select>
                                        <label class="floating__label" data-content="Category"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_title" placeholder="SEO Title*" value="{{$insight['seo_title']}}">
                                        <label class="floating__label" data-content="SEO Title"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_keywords" placeholder="SEO Keywords*" value="{{$insight['seo_keywords']}}">
                                        <label class="floating__label" data-content="SEO Kyewords"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_description" placeholder="SEO Description*" value="{{$insight['seo_description']}}">
                                        <label class="floating__label" data-content="SEO Description"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <select id="free" class="floating__input form-control" name="free" required>
                                            <option value="1">Freemium</option>
                                            <option value="0" selected>Premium</option>
                                        </select>
                                        <label class="floating__label" data-content="Free"></label>
                                    </div>

                                    @can('publish')
                                    <div class="floating col-sm-12">
                                        <select id="status" class="floating__input form-control" id="status" name="active" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <label class="floating__label" data-content="Status"></label>
                                    </div>
                                    @endcan

                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="number" name="" placeholder="Total Images*" v-model="totalImages" min="0">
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
                                                    <td>@{{n}}</td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="file" name="images[]" class="form-control" required>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="text" name="img_sequence[]" class="form-control" v-bind:value=n>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="submit" id="submit" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="white_card card_height_100 mb_30">
                    <div class="white_card_header">
                        <div class="box_header m-0">
                            <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                            <h4 style="color: #fff;">Insight Images</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <form id="imgForm">
                                        @method('put')
                                        @csrf
                                        <table class="table table-bordered">
                                            <thead>
                                                <th>#</th>
                                                <th>Image</th>
                                                <th>Sequence</th>
                                                <th>Action</th>
                                            </thead>
                                            <tbody>
                                                @foreach($insightImages as $key => $image)
                                                <tr>
                                                    <td>{{$image['id']}}</td>
                                                    <td>
                                                        <img src="{{asset($image['image_path'])}}" width="150">
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <input type="text" name="img_sequence[{{$image['id']}}]" class="form-control" value="{{$image['sequence']}}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="form-group">
                                                            <select class="form-control" name="status[{{$image['id']}}]">
                                                                <option value="1" @if($image['active']) selected @endif>Active</option>
                                                                <option value="0" @if($image['active'] == 0) selected @endif>Inactive</option>
                                                            </select>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                        <button class="btn btn-primary pull-right">Save</button>
                                    </form>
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
    <script type="text/javascript">
        const { createApp, ref } = Vue

        createApp({
            data() {
                return {
                    totalImages: 0
                }
            }
        }).mount('#insightApp')
    </script>

    <script>
        $('#status').val('{{$insight['active']}}');
        $('#free').val('{{$insight['is_free']}}');
        $('#insight_category_id').val('{{$insight['insight_category_id']}}');

        $('#form').submit(function(event) {
            event.preventDefault();
            
            submitBtn.disabled($('#submit'))

            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{route('admin.insights.update', $insight['id'])}}',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    if(error.status == 422){
                        errorSwal(error.responseJSON.message);
                    }else{
                        errorSwal('Something went wrong!');
                    }
                },
                complete: function() {
                    submitBtn.enabled();
                }
            });
        });

        $('#imgForm').submit(function(event) {
            event.preventDefault();

            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: 'POST',
                url: '{{route('admin.insight-images.update')}}',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(error) {
                    if(error.status == 422){
                        errorSwal(error.responseJSON.message);
                    }else{
                        errorSwal('Something went wrong!');
                    }
                }
            });
        });
    </script>
@endpush
