@extends('site.layout')

@section('body-class', 'page page--not-found')

@section('content')
    <section class="sec sec--first ae-404">
        <div class="container ae-404__grid">
            <p class="ae-404__code" aria-hidden="true">404</p>
            <div class="ae-404__body">
                <div class="ae-head__meta">
                    <p class="eyebrow">Error 404</p>
                    <span class="ae-head__rule" aria-hidden="true"></span>
                </div>
                <h1 class="sec-title">We could not find that page</h1>
                <p class="sec-sub">The page may have moved or no longer exists. Our travel packages are a good place to start again.</p>
                <div class="hero__actions">
                    <a class="btn" href="{{ $site->url->packages() }}">Browse packages {{ icon('arrow-right', 'icon--arrow') }}</a>
                    <a class="btn btn--ghost" href="{{ $site->url->home() }}">Back to home</a>
                </div>
                @if ($links = $site->menu('header'))
                    <nav class="ae-404__nav" aria-label="Site pages">
                        <ul>
                            @foreach ($links as $link)
                                <li>
                                    <a href="{{ $link->url }}">
                                        <span class="ae-num" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span>{{ $link->label }}</span>
                                        {{ icon('arrow-up-right') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </nav>
                @endif
            </div>
        </div>
    </section>
@endsection
