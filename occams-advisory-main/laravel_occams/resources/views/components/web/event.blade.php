@php
    use App\Models\Event;
    use Illuminate\Support\Str;

    $events = Event::query()
        ->where('active', 1)
        ->whereNotNull('event_date')
        ->orderByDesc('event_date')
        ->orderByDesc('id')
        ->take(3)
        ->get();

    $resolveImage = function ($thumbnail) {
        if (blank($thumbnail)) {
            return 'https://www.occamsadvisory.com/blog-assets/wp-content/uploads/2024/12/Occams_Logo_SVG.svg';
        }

        $thumbnail = str_replace('revamp.', '', $thumbnail);

        if (Str::startsWith($thumbnail, ['http://', 'https://'])) {
            return $thumbnail;
        }

        return url($thumbnail);
    };
@endphp

<style>
    .event-component-grid .spacing-on-mobile {
        display: flex;
        margin-bottom: 30px;
    }

    .event-component-grid .deep_card {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
    }

    .event-component-grid .event-img-mobile img {
        width: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
    }

    .event-component-grid .event-text {
        display: flex;
        flex-direction: column;
        flex: 1;
        height: 100%;
    }

    .event-component-grid .subheadline_medium {
        min-height: 84px;
    }

    .event-component-grid .body-text-1 {
        flex: 1;
    }

    .event-component-grid .orange_button {
        margin-top: auto;
        align-self: flex-start;
    }

    @media only screen and (max-width: 767px) {
        .event-component-grid .subheadline_medium {
            min-height: auto;
        }
    }
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12 the-occams-way text-center home-globally">
            <h1 data-aos="zoom-in-up" data-aos-duration="800">
                <span class="new-color heading-3">Our Events</span>
            </h1>
        </div>
    </div>
</div>

<div class="container">
    <div class="row event-component-grid">
        @forelse ($events as $index => $event)
            <div class="col-md-6 col-lg-4 col-sm-12 spacing-on-mobile {{ $index === 2 ? 'd-block d-sm-none d-md-none d-lg-block' : '' }}"
                data-aos="fade-up" data-aos-duration="{{ 500 + ($index * 300) }}"
                @if ($index > 0) data-aos-delay="{{ $index * 150 }}" @endif>

                <div class="deep_card">
                    <div class="event-img-mobile">
                        <img src="{{ $resolveImage($event->thumbnail) }}" alt="{{ $event->event_name }}"
                            class="img-fluid">
                    </div>
                    <div class="event-text-mobile event-text event-text-teams">
                        <p>{{ date('d F Y', strtotime($event->event_date)) }} | {{ $event->location }}</p>
                        <h1 class="subheadline_medium">{{ $event->event_name }}</h1>
                        <h6 class="body-text-1">{{ Str::limit(strip_tags($event->short_desc), 180) }}</h6>
                        <div class="text-left">
                            <a href="{{ url('events/' . $event->slug) }}" target="_blank" class="orange_button"><span
                                    class="btn-text-orange cta-font">Read More
                                    <i class="fas fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-12 text-center">
                <p class="body-text-1">No events available right now.</p>
            </div>
        @endforelse
    </div>

    <div class="text-end mt-3">
        <a href="{{ url('events') }}" target="_blank">Browse All</a>
    </div>
</div>
