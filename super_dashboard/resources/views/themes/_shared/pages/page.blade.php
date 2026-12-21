{{-- Generic CMS page: renders the page's sections in order. --}}
@extends('site.layout')

@section('body-class', 'page page--'.$page->type->value)

@section('content')
    @foreach ($sections as $section)
        @include($site->view('sections.'.$section->type), ['section' => $section])
    @endforeach

    @if (session('inquiry_notice') && $page->type->value === 'thank_you')
        <div class="sr-only" role="status">{{ session('inquiry_notice') }}</div>
    @endif
@endsection
