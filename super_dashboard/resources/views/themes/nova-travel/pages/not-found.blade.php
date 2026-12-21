{{-- Nova Travel 404: friendly, with a way straight back into the catalogue. --}}
@extends('site.layout')

@section('body-class', 'page page--not-found')

@php
    $lostDestinations = $site->catalog->destinations()->take(4);
@endphp

@section('content')
    <section class="sec sec--first nv-lost">
        <div class="container">
            <div class="nv-lost__card">
                <p class="nv-lost__code">
                    <span class="sr-only">Error 404</span>
                    <span aria-hidden="true">4</span><span class="nv-lost__compass" aria-hidden="true">{{ icon('compass') }}</span><span aria-hidden="true">4</span>
                </p>
                <h1 class="sec-title">We could not find that page</h1>
                <p class="sec-sub">The page may have moved or no longer exists. Our travel packages are a good place to start again.</p>

                <form class="nv-lost__search" method="GET" action="{{ $site->url->packages() }}" role="search" aria-label="Search packages">
                    <label class="sr-only" for="lost-q">Search packages</label>
                    <div class="nv-input-icon">
                        {{ icon('search') }}
                        <input class="input" type="search" id="lost-q" name="q" maxlength="80" placeholder="Search packages…">
                    </div>
                    <button class="btn" type="submit">Search</button>
                </form>

                <div class="hero__actions">
                    <a class="btn" href="{{ $site->url->packages() }}">Browse packages {{ icon('arrow-right', 'icon--arrow') }}</a>
                    <a class="btn btn--ghost" href="{{ $site->url->home() }}">Back to home</a>
                </div>

                @if ($lostDestinations->isNotEmpty())
                    <div class="nv-lost__quick">
                        <span id="lost-destinations">Popular destinations</span>
                        <ul class="nv-chips" aria-labelledby="lost-destinations">
                            @foreach ($lostDestinations as $destination)
                                <li><a class="nv-chip" href="{{ $site->url->packages(['destination' => $destination->slug]) }}">{{ $destination->name }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
