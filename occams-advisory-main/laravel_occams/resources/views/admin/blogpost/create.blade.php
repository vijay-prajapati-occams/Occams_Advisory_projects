@extends('layouts.admin_layout2')

@section('content')
<style>
        .form-section {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: #f8f9fa;
            position: relative;
        }
        .remove-btn {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .add-section-btn {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .add-section-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
        }
        .section-title {
            color: #495057;
            font-weight: 600;
            margin-bottom: 15px;
        }
    </style>
    <div class="main_content_iner" id="insightApp">
        <div class="container-fluid p-0">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <a href="{{ url()->previous() }}" class="back-btn-admin">
                        <span class="xyz-abc">
                            <i class="fas fa-arrow-left"></i>
                            Back
                        </span>
                    </a>
                    <div class="white_card card_height_100 mb_30">
                        <div class="white_card_header">
                            <div class="box_header m-0">
                                <img src="img/icon/White/ProfileWhite.svg" class="page-title-img" alt="">
                                <h4 style="color: #fff;">Add Blog Post</h4>
                            </div>
                        </div>
                        <div class="white_card_body">
                            <div class="QA_section">
                                <form id="form" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row">
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="name"
                                                placeholder="Name*" required>
                                            <label class="floating__label" data-content="Name"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="date" name="podcast_date"
                                                placeholder="Date*" required>
                                            <label class="floating__label" data-content="Date"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="number" name="sequence"
                                                placeholder="Sequence*" required>
                                            <label class="floating__label" data-content="Sequence"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="category_id" name="category_id"
                                                required>
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <label class="floating__label" data-content="Category"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <textarea class="floating__input form-control" name="description" placeholder="Description*"></textarea>
                                            <label class="floating__label" data-content="Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <textarea id="editor" class="floating__input form-control" name="overview" placeholder="Overview*" required></textarea>
                                            <label class="floating__label" data-content="Overview"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_title"
                                                placeholder="SEO Title*">
                                            <label class="floating__label" data-content="SEO Title"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text" name="seo_keywords"
                                                placeholder="SEO Keywords*">
                                            <label class="floating__label" data-content="SEO Keywords"></label>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <input class="floating__input form-control" type="text"
                                                name="seo_description" placeholder="SEO Description*">
                                            <label class="floating__label" data-content="SEO Description"></label>
                                        </div>

                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" name="is_recommended" required>
                                                <option value="1">Yes</option>
                                                <option value="0" selected>No</option>
                                            </select>
                                            <label class="floating__label" data-content="Is Recommended"></label>
                                        </div>
                                        @can('publish')
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="status" name="status"
                                                required>
                                                <option value="1">Active</option>
                                                <option value="0">Inactive</option>
                                            </select>
                                            <label class="floating__label" data-content="Status"></label>
                                        </div>
                                        @endcan
                                        <!-- <div class="floating col-sm-12">
                                            <label>Video File:</label>
                                            <input type="file" class="floating__input form-control-file"
                                                name="video_file">
                                        </div> -->
                                        <div class="floating col-sm-12">
                                            <label>Thumbnail:</label>
                                            <input type="file" class="floating__input form-control-file"
                                                name="thumbnail" required>
                                        </div>
                                        <div class="floating col-sm-12">
                                            <select class="floating__input form-control" id="created_by" name="created_by"
                                                required>
                                                <option value="">Select Author</option>
                                                @foreach ($authors as $author)
                                                    <option value="{{ $author['id'] }}">{{ $author['name'] }}</option>
                                                @endforeach
                                            </select>
                                            <!-- <input class="floating__input form-control" type="text"
                                                name="created_by" placeholder="Author*"> -->
                                            <label class="floating__label" data-content="Author"></label>
                                        </div>
                                        <div id="sectionsContainer" class="floating col-sm-12">
                                            <div class="form-section">
                                                <label for="title_0" class="form-label">Title</label>
                                                <input type="text" 
                                                    class="form-control" 
                                                    id="title_0" 
                                                    name="sections[0][title]" 
                                                    placeholder="Enter title"
                                                    >
                                            
                                                <br/>
                                                <label for="content_0" class="form-label">Content</label>
                                                <textarea class="form-control text-editor" 
                                                        id="content_0" 
                                                        name="sections[0][content]" 
                                                        rows="6"
                                                        placeholder="Enter your content here..."></textarea>
                                            </div>    
                                        </div>
                                        <div class="text-center mb-4">
                                            <button type="button" 
                                                    class="btn btn-primary" 
                                                    id="addSectionBtn">
                                                <i class="fas fa-plus me-2"></i>Add
                                            </button>
                                        </div>
                                        <div class="col-sm-12">
                                            @can('publish')
                                            <button type="submit" id="submit" class="btn btn-primary">Save</button>
                                            @else
                                            <button type="submit" id="submit" class="btn btn-primary">Save Draft</button>
                                            @endcan
                                            <p id="wait" style="display: none">Please wait...</p>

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
        const blogToolbar = [
            { name: 'document', items: ['Source', '-', 'Preview'] },
            { name: 'clipboard', items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo'] },
            { name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll'] },
            '/',
            { name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat'] },
            { name: 'paragraph', items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote'] },
            { name: 'links', items: ['Link', 'Unlink'] },
            { name: 'insert', items: ['Image', 'Table', 'HorizontalRule'] },
            '/',
            { name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize'] },
            { name: 'colors', items: ['TextColor', 'BGColor'] }
        ];

        CKEDITOR.replace('editor', window.getCkEditorConfig({
            height: 320,
            toolbar: blogToolbar
        }))

        $("#form").submit(function(e) {
            e.preventDefault(); // Prevent the form from submitting traditionally

            // Update all CKEditor content to textareas before submission
            Object.keys(editors).forEach(key => {
                if (editors[key]) {
                    const textarea = document.querySelector(`#content_${key}`);
                    if (textarea) {
                        textarea.value = editors[key].getData();
                    }
                }
            });

            $('#submit').attr('disabled', 'disabled');
            $('#wait').show();
            $('#editor').val(CKEDITOR.instances['editor'].getData());
            var form = $(this);
            var formData = new FormData(form[0]);

            $.ajax({
                type: "POST",
                url: "{{ route('admin.blogpost.store') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    location.reload();
                },
                error: function(xhr, status, error) {
                    errorSwal(xhr.responseJSON.message);
                },
                complete: function() {
                    $('#submit').removeAttr('disabled');
                    $('#wait').hide();
                }
            });
        });
    </script>
    <script>
        let sectionCount = 0;
        let editors = {};

        // Initialize CKEditor for existing textareas
        document.addEventListener('DOMContentLoaded', function() {
            initializeEditor(0);
        });

        // Function to initialize CKEditor
        function initializeEditor(sectionIndex) {
            // Use CKEditor 4 instead of CKEditor 5
            CKEDITOR.replace(`content_${sectionIndex}`, window.getCkEditorConfig({
                toolbar: blogToolbar,
                height: 300
            }));
            
            // Store the editor instance
            editors[sectionIndex] = CKEDITOR.instances[`content_${sectionIndex}`];
        }

        // Add new section
        document.getElementById('addSectionBtn').addEventListener('click', function() {
            sectionCount++;
            const container = document.getElementById('sectionsContainer');
            
            const newSection = document.createElement('div');
            newSection.className = 'form-section';
            newSection.setAttribute('data-section', sectionCount);
            
            newSection.innerHTML = `
                <button type="button" class="btn btn-danger btn-sm remove-btn" onclick="removeSection(${sectionCount})">
                    <i class="fas fa-times"></i>
                </button>
                <div>
                    <label for="title_${sectionCount}" class="form-label">Title</label>
                    <input type="text" 
                            class="form-control" 
                            id="title_${sectionCount}" 
                            name="sections[${sectionCount}][title]" 
                            placeholder="Enter title"
                            required>
                </div>
                <br/>
                <label for="content_${sectionCount}" class="form-label">Content</label>
                <textarea class="form-control text-editor" 
                            id="content_${sectionCount}" 
                            name="sections[${sectionCount}][content]" 
                            rows="6"
                            placeholder="Enter your content here..."></textarea>
            `;
            
            container.appendChild(newSection);
            
            // Initialize CKEditor for the new textarea
            setTimeout(() => {
                initializeEditor(sectionCount);
            }, 100);
            
            // Smooth scroll to new section
            newSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        // Remove section
        function removeSection(sectionIndex) {
            // Destroy the editor instance
            if (editors[sectionIndex]) {
                editors[sectionIndex].destroy();
                delete editors[sectionIndex];
            }
            
            // Remove the section element
            const section = document.querySelector(`[data-section="${sectionIndex}"]`);
            if (section) {
                section.remove();
            }
            
            // Update section titles
            updateSectionTitles();
        }

        // Update section titles after removal
        function updateSectionTitles() {
            const sections = document.querySelectorAll('.form-section');
            sections.forEach((section, index) => {
                const title = section.querySelector('.section-title');
                if (title) {
                    title.textContent = `Section ${index + 1}`;
                }
            });
        }

        // Form submission handler
        // document.getElementById('dynamicForm').addEventListener('submit', function(e) {
        //     // Update editor content to textareas before submission
        //     Object.keys(editors).forEach(key => {
        //         if (editors[key]) {
        //             const textarea = document.querySelector(`#content_${key}`);
        //             if (textarea) {
        //                 textarea.value = editors[key].getData();
        //             }
        //         }
        //     });
        // });
    </script>
 
@endpush
