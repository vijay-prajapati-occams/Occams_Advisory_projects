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
                            <h4 style="color: #fff;">Edit Podcast</h4>
                        </div>
                    </div>
                    <div class="white_card_body">
                        <div class="QA_section">
                            <form id="form" enctype="multipart/form-data">
                            	@method('PUT')
                            	@csrf
                                <div class="row">
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="name" placeholder="Name*" value="{{$blogposts['name']}}" required>
                                        <label class="floating__label" data-content="Name"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="date" name="podcast_date" placeholder="Date*" 
                                            value="{{date('Y-m-d', strtotime($blogposts['blogpost_date']) )}}" 
                                            required>
                                        <label class="floating__label" data-content="Date"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="number" name="sequence" placeholder="Sequence*" value="{{$blogposts['sequence']}}" required>
                                        <label class="floating__label" data-content="Sequence"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="category_id" name="category_id" required>
											<option value="">Select Category</option>
											@foreach($categories as $category)
											<option value="{{$category['id']}}">{{$category['name']}}</option>
											@endforeach
										</select>
                                        <label class="floating__label" data-content="Category"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <textarea class="floating__input form-control" name="description" placeholder="Description*">{{ $blogposts['description'] }}</textarea>
                                        <label class="floating__label" data-content="Description"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <textarea id="editor" class="floating__input form-control" name="overview" placeholder="Overview*" required>
                                            @if(is_array(json_decode($blogposts['overview'], true)) && in_array('html_content', json_decode($blogposts['overview'], true)))
                                                {!! json_decode($blogposts['overview'], true)['html_content'] !!}
                                            @else
                                                {!! !is_array(json_decode($blogposts['overview'], true)) ? $blogposts['overview'] : '' !!}
                                            @endif
                                        </textarea>
                                        <label class="floating__label" data-content="Overview"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_title" value="{{$blogposts['seo_title']}}" 
                                            placeholder="SEO Title*">
                                        <label class="floating__label" data-content="SEO Title"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" name="seo_keywords" value="{{$blogposts['seo_keywords']}}"
                                            placeholder="SEO Keywords*">
                                        <label class="floating__label" data-content="SEO Kyewords"></label>
                                    </div>
                                    <div class="floating col-sm-12">
                                        <input class="floating__input form-control" type="text" value="{{$blogposts['seo_description']}}"
                                            name="seo_description" placeholder="SEO Description*">
                                        <label class="floating__label" data-content="SEO Description"></label>
                                    </div>

                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="is_recommended" name="is_recommended" required>
                                            <option value="1">Yes</option>
                                            <option value="0" selected>No</option>
                                        </select>
                                        <label class="floating__label" data-content="Is Recommended"></label>
                                    </div>

                                    @can('publish')
                                    <div class="floating col-sm-12">
                                        <select class="floating__input form-control" id="status" name="status" required>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <label class="floating__label" data-content="Status"></label>
                                    </div>
                                    @endcan
                                    
                                    <div class="floating col-sm-12">
                                        <label>Thumbnail:</label>
                                        <input type="file" class="floating__input form-control-file" name="thumbnail">
                                        @if(isset($blogposts['thumbnail']) && $blogposts['thumbnail'] != '')
                                            <img class="blog-feature-img" src="{{ $blogposts['thumbnail'] }}" width="200" height="150">
                                        @endif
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
                                            name="created_by" value="{{$blogposts['created_by']}}" placeholder="Author*"> -->
                                        <label class="floating__label" data-content="Author"></label>
                                    </div>
                                    <!-- Dynamic Sections Container -->

                                    <div class="col-sm-12 mt-4">
                                        <div id="sectionsContainer">
                                            @php
                                                $sections = [];
                                                if(isset(json_decode($blogposts['overview'])->sections) && !empty(json_decode($blogposts['overview'])->sections)) {
                                                    try {
                                                        $overviewData = json_decode($blogposts['overview'], true);
                                                        if(is_array($overviewData) && isset($overviewData['sections'])) {
                                                            $sections = $overviewData['sections'];
                                                        } else {
                                                            // If overview is not in JSON format with sections, create a default section
                                                            $sections = [['title' => '', 'content' => $blogposts['overview']]];
                                                        }
                                                    } catch (\Exception $e) {
                                                        // If JSON parsing fails, use the raw content
                                                        $sections = [['title' => '', 'content' => $blogposts['overview']]];
                                                    }
                                                }
                                                // Set the initial section index to the count of sections
                                                $initialSectionIndex = count($sections) > 0 ? count($sections) - 1 : 0;
                                            @endphp
                                            <!-- Initial Section -->
                                                @if(!empty($sections))
                                                    @foreach($sections as $index => $section)
                                                        <div class="form-section section-container" data-index="{{ $index}}">
                                                            <button type="button" class="btn btn-danger btn-sm remove-btn" style="float: inline-end;margin-bottom: 10px;" onclick="removeSection({{ $index }})">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                            <label for="title_0" class="form-label">Title</label>
                                                            <input type="text" 
                                                                class="form-control" 
                                                                id="title_{{$index}}" 
                                                                name="sections[{{$index}}][title]" 
                                                                placeholder="Enter title"
                                                                value="{{ isset($section['title']) ? $section['title'] : '' }}"
                                                                >
                                                        
                                                            <br/>
                                                            <label for="content_0" class="form-label">Content</label>
                                                            <textarea class="form-control text-editor" 
                                                                    id="content_{{$index}}" 
                                                                    name="sections[{{$index}}][content]" 
                                                                    rows="6"
                                                                    placeholder="Enter your content here...">
                                                                    {!! isset($section['content']) ? $section['content'] : '' !!}
                                                                </textarea>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="form-section section-container" data-index="0">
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

                                                @endif
                                        </div>
                                        
                                        <!-- Add More Button -->
                                        <div class="text-center mb-4">
                                            <button type="button" class="btn btn-primary" id="addSectionBtn">
                                                <i class="fas fa-plus me-2"></i>Add Another Section
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <button type="submit" class="btn btn-primary">Save</button>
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

<script src="{{asset('js/ckeditor/ckeditor.js')}}"></script>

<script type="text/javascript">
    let sectionIndex = {{ $initialSectionIndex ?? 0 }};
    let editors = {};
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

    // Initialize CKEditor for existing textareas
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize the main editor
        CKEDITOR.replace('editor', window.getCkEditorConfig({
            toolbar: blogToolbar,
            height: 300
        }));
        
        // Initialize editors for all content sections
        document.querySelectorAll('textarea[id^="content_"]').forEach(function(textarea) {
            const index = textarea.id.split('_')[1];
            initializeEditor(index);
        });
    });

    // Function to initialize CKEditor
    function initializeEditor(index) {
        // Destroy existing instance if it exists
        if (CKEDITOR.instances[`content_${index}`]) {
            CKEDITOR.instances[`content_${index}`].destroy();
        }
        
        CKEDITOR.replace(`content_${index}`, window.getCkEditorConfig({
            toolbar: blogToolbar,
            height: 300
        }));
        
        // Store the editor instance
        editors[index] = CKEDITOR.instances[`content_${index}`];
    }

    // Function to add a new section with optional initial values
    function addSection(title = '', content = '') {
        sectionIndex++;
        const container = document.getElementById('sectionsContainer');
        
        const newSection = document.createElement('div');
        newSection.className = 'form-section section-container';
        newSection.setAttribute('data-index', sectionIndex);
        
        newSection.innerHTML = `
                <button type="button" class="btn btn-danger btn-sm remove-btn" style="float: inline-end;margin-bottom: 10px;" onclick="removeSection(${sectionIndex})">
                    <i class="fas fa-times"></i>
                </button>
                <div>
                    <label for="title_${sectionIndex}" class="form-label">Title</label>
                    <input type="text" 
                            class="form-control" 
                            id="title_${sectionIndex}" 
                            name="sections[${sectionIndex}][title]" 
                            placeholder="Enter title"
                            required>
                </div>
                <br/>
                <label for="content_${sectionIndex}" class="form-label">Content</label>
                <textarea class="form-control text-editor" 
                            id="content_${sectionIndex}" 
                            name="sections[${sectionIndex}][content]" 
                            rows="6"
                            placeholder="Enter your content here..."></textarea>
        `;
        
        container.appendChild(newSection);
        
        // Initialize CKEditor for the new textarea
        setTimeout(() => {
            initializeEditor(sectionIndex);
        }, 100);
        
        // Smooth scroll to new section
        newSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    // Add new section button click handler
    document.getElementById('addSectionBtn').addEventListener('click', function() {
        addSection();
    });

    // Remove section
    function removeSection(sectionIndex) {
        // Destroy the editor instance
        if (editors[sectionIndex]) {
            editors[sectionIndex].destroy();
            delete editors[sectionIndex];
        }
        
        // Remove the section element
        const section = document.querySelector(`.section-container[data-index="${sectionIndex}"]`);
        if (section) {
            section.remove();
        }
        
        // Update section numbers
        updateSectionNumbers();
    }

    // Update section numbers
    // Update section numbers
    function updateSectionNumbers() {
        const sections = document.querySelectorAll('.section-container');
        sections.forEach((section, index) => {
            const header = section.querySelector('.card-header h5');
            if (header) {
                header.textContent = `Section ${index + 1}`;
            }
        });
    }

    // Form submission
    $("#form").submit(function(e) {
        e.preventDefault();
        
        // Update all CKEditor content to textareas before submission
        for (let instanceName in CKEDITOR.instances) {
            CKEDITOR.instances[instanceName].updateElement();
        }

        // Prepare sections data
        const sections = [];
        document.querySelectorAll('.section-container').forEach(function(section) {
            const index = section.getAttribute('data-index');
            const title = section.querySelector(`input[name="sections[${index}][title]"]`).value;
            const content = CKEDITOR.instances[`content_${index}`].getData();
            
            sections.push({
                title: title,
                content: content
            });
        });

        // Create overview JSON
        const overviewData = {
            sections: sections
        };

        // Create a hidden input for the sections data
        const hiddenInput = document.createElement('input');
        hiddenInput.type = 'hidden';
        hiddenInput.name = 'sections_data';
        hiddenInput.value = JSON.stringify(overviewData);
        this.appendChild(hiddenInput);
        
        // Update the main editor
        CKEDITOR.instances['editor'].updateElement();
        
        $('#submit').attr('disabled', 'disabled');
        $('#wait').show();
        
        var form = $(this);
        var formData = new FormData(form[0]);
        
        $.ajax({
            type: "POST",
            url: "{{ route('admin.blogpost.update', $blogposts['id']) }}",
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

    $('#category_id').val('{{$blogposts['blogpost_category_id']}}');
    $('#created_by').val('{{$blogposts['created_by']}}');
    $('#is_recommended').val('{{$blogposts['is_recommended']}}');
    $('#status').val('{{$blogposts['status']}}');
</script>

@endpush
