<div class="modal fade" id="download_now" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content popup_container">
            <div class="container">
                <div class="row">
                    <div class="pop-up-form col-md-12">
                        <form onsubmit="donwloadRndBrochureForm(this); return false;">
                            @csrf
                            <input type="hidden" name="page_url" value="{{ request()->path() }}">
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                data-dismiss="modal"></button>
                            <h1>FREE LANDING INSIGHTS ON RESEARCH AND DEVELOPMENT</h1>
                            <div class="pop-up-form-content">
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" required name="name"
                                            placeholder="Name*">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-10">
                                        <input type="Email" class="form-control" required name="email"
                                            placeholder="Email*">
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
    {{-- <script type="text/javascript">
    function donwloadRndBrochureForm(form){
        $.ajax({
            url: "{{url('/download-rnd-brochure')}}",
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

    }
</script> --}}

    <script>
        function donwloadRndBrochureForm(form) {

            const submitBtn = form.querySelector('.pop-up-btn');

            /* Disable Button + Loader UX 😎 */
            submitBtn.disabled = true;
            submitBtn.innerText = "Sending...";

            $.ajax({
                url: "{{ url('/download-rnd-brochure') }}",
                type: "POST",
                data: $(form).serialize(),

                success: function(res) {

                    submitBtn.disabled = false;
                    submitBtn.innerText = "Submit";

                    if (res.status == 200) {

                        const pdfUrl = res.download_url || "{{ asset('assets/documents/rnd-white-paper.pdf') }}";

                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: res.message,
                            confirmButtonText: 'Close'
                        }).then(() => {

                            const link = document.createElement('a');
                            link.href = pdfUrl;
                            link.download = 'R&D-White-Paper.pdf';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);

                            $('#download_now').modal('hide'); // smoother UX
                            form.reset(); // reset fields

                        });

                    } else {

                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: res.message
                        });

                    }
                },

                error: function() {

                    submitBtn.disabled = false;
                    submitBtn.innerText = "Submit";

                    Swal.fire({
                        icon: 'error',
                        title: 'Server Error 😵',
                        text: 'Something went wrong, please try again later'
                    });
                }
            });
        }
    </script>
@endpush
