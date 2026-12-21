<section class="sec {{ $section->visibilityClass() }}" id="{{ $section->domId }}">
    <div class="container">
        @include($site->view('partials.section-head'), ['section' => $section, 'modifier' => 'center'])

        <div class="video-grid" data-reveal-group>
            @foreach ($section->rows('videos') as $video)
                @continue(! $video->has('url'))
                <article class="video-card" data-reveal-item>
                    @include($site->view('partials.video-embed'), ['url' => $video->text('url'), 'title' => $video->text('title') ?: 'Video', 'poster' => $video->media('poster')])
                    @if ($video->has('title'))
                        <h3 class="feature__title">{{ $video->text('title') }}</h3>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
