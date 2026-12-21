{{-- Explore Wild 404: off the map. --}}
@extends('site.layout')

@section('body-class', 'page page--not-found')

@section('content')
    <section class="sec sec--first xw-404">
        <div class="xw-topo xw-topo--center" aria-hidden="true"></div>
        <div class="container xw-404__inner">
            <p class="xw-404__code" aria-hidden="true">4<span>{{ icon('compass') }}</span>4</p>
            <p class="eyebrow">Error 404</p>
            <h1 class="sec-title">We could not find that page</h1>
            <p class="sec-sub">The page may have moved or no longer exists. Our travel packages are a good place to start again.</p>
            <div class="hero__actions">
                <a class="btn btn--lg" href="{{ $site->url->packages() }}">Browse packages {{ icon('arrow-right', 'icon--arrow') }}</a>
                <a class="btn btn--lg btn--ghost" href="{{ $site->url->home() }}">Back to home</a>
            </div>
        </div>
    </section>
@endsection
