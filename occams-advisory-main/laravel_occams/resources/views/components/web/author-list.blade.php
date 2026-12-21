@foreach ($authors as $author)
    <div class="col-lg-4 col-md-6 col-sm-12 new-teams-box image-box-details" data-aos="fade-up" data-aos-duration="1000">
        <img src="{{ asset($author['author_image']) }}" class="img-fluid">
        <div class="detail-box">
            <h4 class="heading-4">{{ $author['name'] }}</h4>
            <p class="subheadline_medium">{{ $author['designation'] }}</p>
        </div>
        @if(!empty($author['life_biography']))
            @if($author['popup_profile'] == 1)
            <a href="" class="read-more-cta" data-toggle="modal" data-target="#authorModal-{{$author['id']}}">
                Read More
            </a>
            @else
            <a href="{{ url('teams/' . $author['slug']) }}" class="read-more-cta" target="_blank">
                Read More
            </a>
            @endif
        @endif

    </div>
@endforeach

<x-web.v1-teams-popup :authors="$authors"/>
