@extends('site.layout')

@section('body-class', 'page page--not-found')

@section('content')
    <section class="sec sec--first" style="min-height:60vh;display:grid;align-items:center">
        <div class="container container--narrow" style="text-align:center;display:grid;gap:1.25rem;justify-items:center">
            <p class="eyebrow">Error 404</p>
            <h1 class="sec-title">We could not find that page</h1>
            <p class="sec-sub">The page may have moved or no longer exists. Our travel packages are a good place to start again.</p>
            <div class="hero__actions" style="justify-content:center">
                <a class="btn" href="{{ $site->url->packages() }}">Browse packages</a>
                <a class="btn btn--ghost" href="{{ $site->url->home() }}">Back to home</a>
            </div>
        </div>
    </section>
@endsection
