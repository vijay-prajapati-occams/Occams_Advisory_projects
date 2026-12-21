{{-- Only rendered when the agency has entered real testimonials (see PageComposer::shouldSkip). --}}
<section class="sec sec--tint {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center'])

        <div class="testimonials" data-reveal-group>
            @foreach ($section->rows('items') as $item)
                @continue(! $item->has('quote'))
                <figure class="testimonial" data-reveal-item>
                    <div>
                        @if ($item->get('rating'))
                            <p class="stars" role="img" aria-label="Rated {{ (int) $item->get('rating') }} out of 5">
                                @for ($i = 0; $i < (int) $item->get('rating'); $i++){{ icon('star') }}@endfor
                            </p>
                        @endif
                        <blockquote class="testimonial__quote" style="margin-top:1rem">“{{ $item->text('quote') }}”</blockquote>
                    </div>
                    <figcaption class="testimonial__by">
                        @if ($item->media('avatar'))
                            <img class="testimonial__avatar" src="{{ $item->media('avatar')->thumbUrl() }}" alt="" loading="lazy" width="46" height="46">
                        @endif
                        <span>
                            <span class="testimonial__name">{{ $item->text('name') }}</span>
                            @if ($item->has('detail'))
                                <span class="testimonial__detail">{{ $item->text('detail') }}</span>
                            @endif
                        </span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
