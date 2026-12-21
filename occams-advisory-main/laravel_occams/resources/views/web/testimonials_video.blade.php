@extends('layouts.new-layout')

@section('title', '')

@section('meta_description', '')

@section('meta_keywords', '')

@push('top_css')
<style>
    .video-box video{
        border-radius: 10px;
    }
</style>
@endpush

@section('content')
    <div class="container mt-2 mb-4">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="video-box">
                    <video controls="" style="width: 100%;">
                        <source type="video/mp4"
                            src="https://occamsadvisory.com/wp-content/uploads/2023/09/Business_owner_Review_V3.mp4">
                    </video>
                </div>
            </div>
        </div>
    </div>
@stop

@push('bottom_script')
@endpush
