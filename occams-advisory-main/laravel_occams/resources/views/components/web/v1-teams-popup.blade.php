@foreach($authors as $author)
@if($author['popup_profile'] == 1)
<!-- large modal -->
<div class="modal fade" id="authorModal-{{ $author['id'] }}" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content popup_container">
            <div class="container no-padding">
                <div class="row">
                    <div class="col-md-5 popup_left">
                        <div class="mobile_popup">
                            <img src="{{asset($author['author_image'])}}">
                            <p style="text-align: center;">
                                <a href="{{$author['linkedin_url']}}" target="_blank" class="follow_linkdin">
                                    <span id="icon-bg"><i class="fa-brands fa-linkedin-in fa-lg"></i></span> | Follow on Linked In
                                </a>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal"></button>
                        <div class="et_pb_text_inner">
                            <h3 class="heading-4">{{ $author['name'] }}</h3>
                            <h4 class="subheadline_medium">{{ $author['designation'] }}</h4>
                            <div class="team_contain">
                                {!! $author['life_biography'] !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endforeach

