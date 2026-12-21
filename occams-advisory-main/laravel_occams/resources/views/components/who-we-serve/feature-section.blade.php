@props([
    'id' => null,
    'title',
    'subtitle' => null,
    'description' => null,
    'image' => null,
    'imageAlt' => '',
    'reverse' => false,
    'placeholderClass' => null,
])

@once
    @push('top_css')
        <style>
            .who-we-serve-feature {
                padding: 4.5rem 0;
                scroll-margin-top: 8rem;
            }

            .who-we-serve-feature__row {
                align-items: center;
                row-gap: 2rem;
            }

            .who-we-serve-feature__media,
            .who-we-serve-feature__content {
                width: 100%;
            }

            .who-we-serve-feature__media {
                border-radius: 1.5rem;
                overflow: hidden;
                background: #1e2737;
                min-height: 25rem;
            }

            .who-we-serve-feature__media img {
                display: block;
                width: 100%;
                height: 100%;
                min-height: 25rem;
                object-fit: cover;
            }

            .who-we-serve-feature__content {
                color: #4b5563;
            }

            .who-we-serve-feature__title {
                color: #1e293b;
                margin-bottom: 1rem;
            }

            .who-we-serve-feature__subtitle {
                color: #374151;
                margin-bottom: 1.25rem;
            }

            .who-we-serve-feature__description {
                margin-bottom: 0;
            }

            @media (max-width: 767.98px) {
                .who-we-serve-feature {
                    padding: 3rem 0;
                    scroll-margin-top: 6rem;
                }

                .who-we-serve-feature__media,
                .who-we-serve-feature__media img {
                    min-height: 18rem;
                }
            }
        </style>
    @endpush
@endonce

<section @if ($id) id="{{ $id }}" @endif {{ $attributes->class(['who-we-serve-feature']) }}>
    <div class="container">
        <div class="row who-we-serve-feature__row">
            <div class="col-12 col-md-6 {{ $reverse ? 'order-md-2' : '' }}">
                <div class="who-we-serve-feature__media {{ $placeholderClass }}">
                    @if ($image)
                        <img src="{{ $image }}" alt="{{ $imageAlt }}">
                    @endif
                </div>
            </div>

            <div class="col-12 col-md-6 {{ $reverse ? 'order-md-1' : '' }}">
                <div class="who-we-serve-feature__content">
                    <h2 class="who-we-serve-feature__title heading-2">{{ $title }}</h2>

                    @if ($subtitle)
                        <p class="who-we-serve-feature__subtitle headline-h5">{{ $subtitle }}</p>
                    @endif

                    @if ($description)
                        <p class="who-we-serve-feature__description body-large">{{ $description }}</p>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</section>
