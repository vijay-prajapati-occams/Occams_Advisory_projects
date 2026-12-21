@extends('layouts.admin_layout2')

@section('top_css')
<style>
    .podcast-form-shell {
        display: grid;
        gap: 22px;
    }

    .podcast-form-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        width: fit-content;
    }

    .podcast-form-wrap {
        display: grid;
        gap: 18px;
    }

    .podcast-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .podcast-form-grid .podcast-form-col-span {
        grid-column: 1 / -1;
    }

    .podcast-form-field label,
    .podcast-form-file label {
        display: block;
        margin-bottom: 8px;
        color: #a7b7ca;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .podcast-form-control {
        width: 100%;
        min-height: 56px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.035);
        color: #f4f7fb;
        padding: 0 16px;
        box-shadow: none;
    }

    .podcast-form-control::placeholder {
        color: #8ea0b7;
    }

    .podcast-form-control:focus {
        outline: none;
        border-color: rgba(244, 123, 57, 0.28);
        box-shadow: 0 0 0 4px rgba(244, 123, 57, 0.08);
        background: rgba(255, 255, 255, 0.045);
    }

    textarea.podcast-form-control {
        min-height: 120px;
        padding-top: 14px;
        padding-bottom: 14px;
    }

    .podcast-form-file input[type="file"] {
        width: 100%;
        min-height: 56px;
        border-radius: 16px;
        border: 1px dashed rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.025);
        color: #dfe8f2;
        padding: 12px 14px;
    }

    .podcast-editor-shell {
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
        background: rgba(255, 255, 255, 0.025);
    }

    .podcast-editor-shell .cke {
        border: 0 !important;
        box-shadow: none !important;
    }

    .podcast-editor-shell .cke_top,
    .podcast-editor-shell .cke_bottom {
        background: #f3f6fb !important;
        border-color: rgba(19, 28, 40, 0.1) !important;
        box-shadow: none !important;
    }

    .podcast-editor-shell .cke_chrome {
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
    }

    .podcast-editor-shell .cke_contents {
        background: rgba(255, 255, 255, 0.02) !important;
    }

    .podcast-editor-shell .cke_toolgroup,
    .podcast-editor-shell .cke_combo_button {
        border-color: rgba(19, 28, 40, 0.12) !important;
        background: #ffffff !important;
        box-shadow: none !important;
    }

    .podcast-editor-shell .cke_button,
    .podcast-editor-shell .cke_button * ,
    .podcast-editor-shell .cke_combo_button,
    .podcast-editor-shell .cke_combo_button *,
    .podcast-editor-shell .cke_toolgroup,
    .podcast-editor-shell .cke_toolgroup * {
        opacity: 1 !important;
    }

    .podcast-editor-shell .cke_button_label,
    .podcast-editor-shell .cke_combo_text {
        color: #475569 !important;
    }

    .podcast-editor-shell .cke_button_icon {
        filter: brightness(0.35) contrast(1.35) !important;
        opacity: 1 !important;
    }

    .podcast-editor-shell .cke_button_disabled .cke_button_icon,
    .podcast-editor-shell .cke_combo_disabled .cke_combo_open,
    .podcast-editor-shell .cke_combo_disabled .cke_combo_text {
        filter: brightness(0.65) contrast(1.1) !important;
        opacity: 0.55 !important;
    }

    .podcast-editor-shell .cke_button_arrow,
    .podcast-editor-shell .cke_combo_arrow {
        border-top-color: #475569 !important;
    }

    .podcast-editor-shell .cke_path_item,
    .podcast-editor-shell .cke_path_empty {
        color: #64748b !important;
        text-shadow: none !important;
    }

    .podcast-editor-shell .cke_button:hover,
    .podcast-editor-shell .cke_button:focus,
    .podcast-editor-shell .cke_combo_button:hover,
    .podcast-editor-shell .cke_combo_button:focus {
        background: #eef2f7 !important;
    }

    .podcast-editor-shell .cke_button_on,
    .podcast-editor-shell .cke_combo_on a.cke_combo_button {
        background: #e2e8f0 !important;
        border-color: rgba(71, 85, 105, 0.18) !important;
    }

    .podcast-editor-shell .cke_wysiwyg_frame,
    .podcast-editor-shell .cke_wysiwyg_div {
        background: transparent !important;
    }

    .podcast-form-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .podcast-form-wait {
        color: #8fa3bd;
        margin: 0;
    }

    .podcast-upload-progress {
        width: min(420px, 100%);
        display: none;
        gap: 10px;
    }

    .podcast-upload-progress.is-visible {
        display: grid;
    }

    .podcast-upload-progress__meta {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        color: #dbe6f3;
        font-size: 13px;
    }

    .podcast-upload-progress__track {
        width: 100%;
        height: 10px;
        overflow: hidden;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
    }

    .podcast-upload-progress__fill {
        width: 0%;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #f47b39 0%, #0087bd 100%);
        transition: width 0.2s ease;
    }

    .podcast-upload-progress__hint {
        color: #8fa3bd;
        font-size: 13px;
        margin: 0;
    }

    @media (max-width: 992px) {
        .podcast-form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')

    <div class="main_content_iner" id="insightApp">
        <div class="container-fluid p-0">
            <div class="podcast-form-shell">
                <div class="col-lg-12">
                    <a href="{{ url()->previous() }}" class="back-btn-admin podcast-form-back">
                        <span class="xyz-abc">
                            <i class="fas fa-arrow-left"></i>
                            Back
                        </span>
                    </a>
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4 style="color: #fff;">Add Podcast</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div>
                                <h2 class="brand-section-title">Publishing Setup</h2>
                                <p class="brand-section-subtitle">Create a podcast entry with cleaner metadata, publishing controls, and SEO fields.</p>
                            </div>

                            <div class="QA_section podcast-form-wrap">
                                <form id="form" enctype="multipart/form-data" class="podcast-form-grid">
                                    @csrf
                                        <div class="podcast-form-field">
                                            <label>Name</label>
                                            <input class="podcast-form-control" type="text" name="name"
                                                placeholder="Name" required>
                                        </div>

                                        <div class="podcast-form-field">
                                            <label>Date</label>
                                            <input class="podcast-form-control" type="date" name="podcast_date"
                                                required>
                                        </div>

                                        <div class="podcast-form-field">
                                            <label>Sequence</label>
                                            <input class="podcast-form-control" type="number" name="sequence"
                                                placeholder="Sequence" required>
                                        </div>
                                        <div class="podcast-form-field">
                                            <label>Category</label>
                                            <select class="podcast-form-control" id="category_id" name="category_id"
                                                required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="podcast-form-field podcast-form-col-span">
                                            <label>Description</label>
                                            <textarea class="podcast-form-control" name="description" placeholder="Description"></textarea>
                                        </div>

                                        <div class="podcast-form-field podcast-form-col-span">
                                            <label>Overview</label>
                                            <div class="podcast-editor-shell">
                                                <textarea id="editor" class="podcast-form-control" name="overview" placeholder="Overview" required></textarea>
                                            </div>
                                        </div>

                                        <div class="podcast-form-field">
                                            <label>SEO Title</label>
                                            <input class="podcast-form-control" type="text" name="seo_title"
                                                placeholder="SEO Title">
                                        </div>
                                        <div class="podcast-form-field">
                                            <label>SEO Keywords</label>
                                            <input class="podcast-form-control" type="text" name="seo_keywords"
                                                placeholder="SEO Keywords">
                                        </div>
                                        <div class="podcast-form-field podcast-form-col-span">
                                            <label>SEO Description</label>
                                            <input class="podcast-form-control" type="text"
                                                name="seo_description" placeholder="SEO Description">
                                        </div>

                                        <div class="podcast-form-field">
                                            <label>Is Recommended</label>
                                            <select class="podcast-form-control" name="is_recommended" required>
                                                <option value="1">Yes</option>
                                                <option value="0" selected>No</option>
                                            </select>
                                        </div>
                                        @can('publish')
                                        <div class="podcast-form-field">
                                            <label>Status</label>
                                            <select class="podcast-form-control" id="status" name="status"
                                                required>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                        </div>
                                        @endcan
                                        <div class="podcast-form-file">
                                            <label>Video File:</label>
                                            <input type="file"
                                                name="video_file">
                                        </div>
                                        <div class="podcast-form-field">
                                            <label>YouTube URL</label>
                                            <input class="podcast-form-control" type="url" name="youtube_url"
                                                placeholder="https://www.youtube.com/watch?v=...">
                                        </div>
                                        <div class="podcast-form-file">
                                            <label>Thumbnail:</label>
                                            <input type="file"
                                                name="thumbnail" required>
                                        </div>
                                        <div class="podcast-form-actions podcast-form-col-span">
                                            @can('publish')
                                            <button type="submit" class="brand-btn js-podcast-submit">Save</button>
                                            @else
                                            <button type="submit" class="brand-btn js-podcast-submit">Save Draft</button>
                                            @endcan
                                            <p id="wait" class="podcast-form-wait" style="display: none">Please wait...</p>
                                            <div id="uploadProgress" class="podcast-upload-progress" aria-live="polite">
                                                <div class="podcast-upload-progress__meta">
                                                    <span id="uploadProgressLabel">Preparing upload...</span>
                                                    <strong id="uploadProgressPercent">0%</strong>
                                                </div>
                                                <div class="podcast-upload-progress__track">
                                                    <div id="uploadProgressBar" class="podcast-upload-progress__fill"></div>
                                                </div>
                                                <p id="uploadProgressHint" class="podcast-upload-progress__hint">Large video files can take a little time to upload.</p>
                                            </div>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@push('bottom_script')
    <script src="{{ asset('js/ckeditor/ckeditor.js') }}"></script>

    <script type="text/javascript">
        CKEDITOR.replace('editor', window.getCkEditorConfig({
            height: 320,
            uiColor: '#1c2431'
        }));

        CKEDITOR.on('instanceReady', function (event) {
            if (!event.editor || event.editor.name !== 'editor') {
                return;
            }

            const body = event.editor.document.getBody();
            body.setStyle('background-color', '#141b25');
            body.setStyle('color', '#e7eef7');
            body.setStyle('font-size', '15px');
            body.setStyle('padding', '16px');
        });

        const $form = $('#form');
        const $submitButton = $form.find('.js-podcast-submit');
        const $wait = $('#wait');
        const $progress = $('#uploadProgress');
        const $progressBar = $('#uploadProgressBar');
        const $progressPercent = $('#uploadProgressPercent');
        const $progressLabel = $('#uploadProgressLabel');
        const $progressHint = $('#uploadProgressHint');

        function getErrorMessage(xhr) {
            if (xhr.status === 413) {
                return xhr.responseJSON?.message ?? 'The uploaded file is too large for the server to accept.';
            }

            if (xhr.responseJSON?.errors) {
                const firstFieldErrors = Object.values(xhr.responseJSON.errors)[0];

                if (Array.isArray(firstFieldErrors) && firstFieldErrors.length) {
                    return firstFieldErrors[0];
                }
            }

            if (xhr.responseJSON?.message) {
                return xhr.responseJSON.message;
            }

            if (xhr.responseText) {
                const parser = new DOMParser();
                const html = parser.parseFromString(xhr.responseText, 'text/html');
                const title = html.querySelector('title')?.textContent?.trim();

                if (title) {
                    return title;
                }
            }

            return 'Something went wrong while saving the podcast.';
        }

        function setUploadProgress(percent, label, hint) {
            const safePercent = Math.max(0, Math.min(100, percent));

            $progress.addClass('is-visible');
            $progressBar.css('width', safePercent + '%');
            $progressPercent.text(safePercent + '%');
            $progressLabel.text(label);
            if (hint) {
                $progressHint.text(hint);
            }
        }

        function resetUploadState() {
            $submitButton.removeAttr('disabled');
            $wait.hide();
            $progress.removeClass('is-visible');
            $progressBar.css('width', '0%');
            $progressPercent.text('0%');
            $progressLabel.text('Preparing upload...');
            $progressHint.text('Large video files can take a little time to upload.');
        }

        $("#form").submit(function(e) {
            e.preventDefault(); // Prevent the form from submitting traditionally

            $submitButton.attr('disabled', 'disabled');
            $wait.show();
            $('#editor').val(CKEDITOR.instances['editor'].getData());
            var form = $(this);
            var formData = new FormData(form[0]);
            const hasUploadFile = Boolean(form.find('input[type="file"]').filter(function() {
                return this.files && this.files.length > 0;
            }).length);

            setUploadProgress(
                0,
                hasUploadFile ? 'Uploading files...' : 'Saving podcast...',
                hasUploadFile ? 'Your media upload is starting now.' : 'No file selected, finalizing your podcast entry.'
            );

            $.ajax({
                type: "POST",
                url: "{{ route('admin.podcasts.store') }}",
                data: formData,
                processData: false,
                contentType: false,
                xhr: function() {
                    const xhr = $.ajaxSettings.xhr();

                    if (xhr.upload) {
                        xhr.upload.addEventListener('progress', function(event) {
                            if (!event.lengthComputable) {
                                return;
                            }

                            const percent = Math.round((event.loaded / event.total) * 100);
                            setUploadProgress(
                                percent,
                                percent < 100 ? 'Uploading files...' : 'Upload complete, saving podcast...',
                                percent < 100 ? 'Please keep this window open until the upload finishes.' : 'Almost there, we are storing your podcast details now.'
                            );
                        });
                    }

                    return xhr;
                },
                success: function(response) {
                    location.reload();
                },
                error: function(xhr, status, error) {
                    errorSwal(getErrorMessage(xhr));
                },
                complete: function() {
                    resetUploadState();
                }
            });
        });
    </script>
 
@endpush
