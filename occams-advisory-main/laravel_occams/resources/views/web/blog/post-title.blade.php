@if($latestBlogs->count() > 0)
    <div class="row">
        @if($latestBlogs && $latestBlogs->count() > 0)
            @foreach ($latestBlogs as $latestBlog)
                <div class="recnt-pst-txt">
<p><a href="{{ route('blog.show', $latestBlog->slug) }}">{{ $latestBlog->name }}</a></p>
                    <div class="divider-recnt-pst"></div>
                </div>
            @endforeach
        @endif
    </div>
@endif