@extends('layouts.admin_layout2')

@section('top_css')
<style type="text/css">
    #eventApp .event-form .floating {
        gap: 0;
    }

    #eventApp .event-form .floating__label {
        display: none !important;
    }

    #eventApp .event-form .floating__input {
        margin-top: 0 !important;
    }
</style>
@stop

@section('content')

<div class="main_content_iner" id="eventApp">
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
                            <h4 style="color: #fff;">Edit Events</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <form id="form" enctype="multipart/form-data" class="event-form">
                            	@csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="event_name" value="{{$event['event_name']}}" maxlength="70" placeholder="Event Name" required>
                                        <label class="floating__label" data-content="Event Name">Event Name</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="slug" value="{{$event['slug']}}" placeholder="Slug" required>
                                        <label class="floating__label" data-content="Slug">Slug</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="event_category_id"
                                            name="event_category_id" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                            @endforeach
                                        </select>
                                        <label class="floating__label" data-content="Category">Category</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="date" name="event_date" value="{{date('Y-m-d', strtotime($event['event_date']))}}" required>
                                        <label class="floating__label" data-content="Event Date">Event Date</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="location" value="{{$event['location']}}" placeholder="Location" required>
                                        <label class="floating__label" data-content="Location">Location</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <textarea class="floating__input form-control" name="short_desc" rows="3" maxlength="300" placeholder="Short Description" required>{{$event['short_desc']}}</textarea>
                                        <label class="floating__label" data-content="Short Description">Short Description</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <textarea id="editor" class="floating__input form-control" name="long_desc" rows="3" placeholder="Long Description" required>{{$event['long_desc']}}</textarea>
                                        <label class="floating__label" data-content="Long Description">Long Description</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="registration_link" value="{{$event['registration_link']}}" placeholder="Registration Link">
                                        <label class="floating__label" data-content="Registration Link">Registration Link</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="date" name="registration_expires_at" value="{{date('Y-m-d', strtotime($event['registration_expires_at']))}}">
                                        <label class="floating__label" data-content="Registration Expires At">Registration Expires At</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_title" value="{{$event['seo_title']}}" placeholder="SEO Title">
                                        <label class="floating__label" data-content="SEO Title">SEO Title</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_keywords" value="{{$event['seo_keywords']}}" placeholder="SEO Keywords">
                                        <label class="floating__label" data-content="SEO Keywords">SEO Keywords</label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_description" value="{{$event['seo_description']}}" placeholder="SEO Description">
                                        <label class="floating__label" data-content="SEO Description">SEO Description</label>
                                    </div>
                                    @can('publish')
                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="status" name="active" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <label class="floating__label" data-content="Status">Status</label>
                                    </div>
                                    @endcan

                                    <div class="floating col-sm-12">
                                        <label>Thumnail:</label>
                                        <input type="file" class="floating__input form-control-file" name="thumbnail">
                                    </div>
                                    <div class="floating col-sm-12">
                                        <label>Banner:</label>
                                        <input type="file" class="floating__input form-control-file" name="banner_img">
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="number" name="" v-model="totalImages" placeholder="Total Images" min="0" required>
                                        <label class="floating__label" data-content="Total Images">Total Images</label>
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
                                                            <input type="text" name="img_sequence[]" class="form-control" v-bind:value=n required>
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
                            <h4 style="color: #fff;">Event Images</h4>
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
                                                @foreach($eventImages as $key => $image)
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
                                        <button class="btn btn-primary pull-right">Submit</button>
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
<script src="{{asset('js/ckeditor/ckeditor.js')}}"></script>

<script type="text/javascript">
    const { createApp, ref } = Vue

    createApp({
        data() {
            return {
                totalImages: 0
            }
        }
    }).mount('#eventApp')
</script>

<script type="text/javascript">

    $('#status').val('{{$event['active']}}');
    $('#event_category_id').val('{{$event['event_category_id']}}');

	$("#form").submit(function(e) {
        e.preventDefault(); // Prevent the form from submitting traditionally
        submitBtn.disabled($('#submit'));
        $('#editor').val(CKEDITOR.instances['editor'].getData());

        var form = $(this);
        var formData = new FormData(form[0]);

        $.ajax({
            type: "POST",
            url: "{{route('admin.events.update', $event['id'])}}",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                location.reload();
            },
            error: function(error) {
                errorSwal(error.responseJSON.message);
            },
            complete: function(){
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
                url: '{{route('admin.event-images.update')}}',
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

<script>
    CKEDITOR.replace('editor', window.getCkEditorConfig({
        height: 320
    }))
</script>

@endpush
