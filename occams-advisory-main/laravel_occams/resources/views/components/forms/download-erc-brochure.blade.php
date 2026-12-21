<div class="modal fade" id="download_now" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content popup_container">
            <div class="container">
                <div class="row">
                    <div class="pop-up-form col-md-12">
                        <form onsubmit="donwloadErcBrochureForm(this); return false;">
                            @csrf
                            <input type="hidden" name="page_url" value="{{request()->path()}}">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal"></button>
                            <h1>FREE LANDING INSIGHTS ON EMPLOYEE RETENTION CREDIT</h1>
                            <div class="pop-up-form-content">
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" required name="name" placeholder="Name*">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="Email" class="form-control" required name="email" placeholder="Email*">
                                    </div>
                                </div>
                                <div class="col-md-10">
                                    <button type="submit" name="download_now" class="pop-up-btn">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('bottom_script')
<script type="text/javascript">
    function donwloadErcBrochureForm(form){
        $.ajax({
            url: "{{url('/download-erc-brochure')}}",
            type: "POST",
            data: $(form).serialize(),
            success: function(res) {
                if(res.status == 200){
                    alert('Thank you! Please check your email for more details.')
                    location.reload();
                }else{
                    alert(res.message)
                }
            },
            error: function(error) {
                alert('Something went wrong, please try again later')
            }
        })

        // alert('Please wait');
    }
</script>
@endpush
