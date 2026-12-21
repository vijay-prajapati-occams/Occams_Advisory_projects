@props([
    'themecolor' => '',
    'shadowcolor' => 'rgba(0,0,0,0.15)',
    'iconpath' => '',
    'cardhead' => '',
    'cardsubhead' => '',
])

@once
    <style>
        .icon-text-box-container {
            border-radius: 1.25rem;
            padding: 2rem 3rem;
        }

        .card-inner-text {
            padding-top: 20px;
        }

        .card-inner-text h2 {
            color: #111111;
        }

        .card-inner-text p {
            color: #838383;
            margin-bottom: 0px;
        }

        .icon-text-box-container:hover .card-inner-image img {
            transform: rotateY(180deg)
        }

        .card-inner-image img {
            transition: transform 0.6s ease;
        }

        .icon-text-box-container:hover .card-inner-image img {
            transform: rotateY(180deg);
        }

        .icon-text-box-container {
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .icon-text-box-container:hover {
            box-shadow: -1px 9px 20px 2px var(--shadow-color);
            transform: scale(1.02);
        }
    </style>
@endonce


@php
    $src = str_starts_with($iconpath, 'http') ? $iconpath : asset($iconpath);
@endphp

<div
    class="icon-text-box-container"
    style="background: {{ $themecolor }}; --shadow-color: {{ $shadowcolor }};"
>
    <div class="card-inner-image">
        <img
            src="{{ $src }}"
            alt="{{ $cardhead }}"
        >
    </div>

    <div class="card-inner-text">
        <h2 class="heading-lite">{{ $cardhead }}</h2>
        <p class='body-large'>{{ $cardsubhead }}</p>
    </div>
</div>
