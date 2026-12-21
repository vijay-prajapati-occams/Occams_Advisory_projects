@if ($latestCaseStudies->count() > 0)
    <div class="case-study-recent">
        @foreach ($latestCaseStudies as $recentCaseStudy)
            <a href="{{ route('case-study.show', $recentCaseStudy->slug) }}" class="case-study-recent__item">
                <span class="case-study-recent__title">{{ $recentCaseStudy->name }}</span>
            </a>
        @endforeach
    </div>
@endif
