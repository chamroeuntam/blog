@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex flex-column">
    <!-- Main Content -->
    <main class="flex-grow-1 container py-5">
        <div class="mx-auto" style="max-width: 900px;">
            <h1 class="mb-4 fw-bold display-5">Create New Post</h1>
            @if(session('success'))
                <div class="alert alert-success align-items-center" role="alert">
                    <strong class="me-2">Success!</strong>
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close ms-auto" aria-label="Close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <!-- Left column -->
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="post-title" class="form-label fw-bold">Post Title</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="post-title" placeholder="e.g., My First Blog Post" value="{{ old('title') }}"/>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label fw-bold">Category</label>
                            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror">
                                <option value="">Select category</option>
                                <option value="Technology" {{ old('category') == 'Technology' ? 'selected' : '' }}>Technology</option>
                                <option value="World News" {{ old('category') == 'WorldNews' ? 'selected' : '' }}>World News</option>
                                <option value="Lifestyle" {{ old('category') == 'Lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                                <option value="Travel" {{ old('category') == 'Travel' ? 'selected' : '' }}>Travel</option>
                                <option value="Business" {{ old('category') == 'Business' ? 'selected' : '' }}>Business</option>
                            </select>
                            @error('category')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Featured Image</label>
                            <div class="file-input-container" id="file-input-container">
                                <input type="file" id="featured-image" name="featured_image" accept="image/*"/>
                                <div class="placeholder" id="file-placeholder">
                                    <span class="fw-bold material-symbols-outlined fs-1 text-primary">Upload Image</span>
                                    <p class="mt-2 mb-0 text-secondary">Drag &amp; drop or <span class="fw-semibold text-primary">click to upload</span></p>
                                </div>
                                <img alt="Image Preview" class="image-preview" id="image-preview"/>
                            </div>
                            @error('image')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <!-- Right column -->
                    <div class="col-12 col-md-6">
                        <div class="mb-3">
                            <label for="content" class="form-label fw-bold">Content</label>
                            <textarea name="content" class="form-control @error('content') is-invalid @enderror" id="content" placeholder="Write your amazing story..." rows="10">{{ old('content') }}</textarea>
                            @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="tags" class="form-label fw-bold">Tags</label>
                            <div id="tags-container" class="mb-2"></div>
                            <input type="text" id="tags" class="form-control" placeholder="Add a tag and press Enter"/>
                            <input type="hidden" name="tags" id="tags-input" value="{{ old('tags') }}"/>
                            @error('tags')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <!-- Action buttons -->
                    <div class="col-12 d-flex justify-content-end gap-3 mt-2">
                        <button type="button" class="btn btn-outline-secondary px-4">Save Draft</button>
                        <button type="submit" class="btn btn-primary px-4">Publish Post</button>
                    </div>
                    
                    
                </div>
            </form>
        </div>
    </main>
</div>
<!-- Bootstrap JS bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Image preview and container state
    const featuredImageEl = document.getElementById('featured-image');
    const preview = document.getElementById('image-preview');
    const fileContainer = document.getElementById('file-input-container');
    featuredImageEl.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            preview.src = URL.createObjectURL(file);
            fileContainer.classList.add('has-image');
        } else {
            preview.src = '';
            fileContainer.classList.remove('has-image');
        }
    });

    // Drag & drop handling so dropping a file updates the input and preview
    ['dragenter', 'dragover'].forEach(evt => {
        fileContainer.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            fileContainer.classList.add('drag-over');
        });
    });
    ['dragleave', 'dragend', 'drop'].forEach(evt => {
        fileContainer.addEventListener(evt, function(e) {
            e.preventDefault();
            e.stopPropagation();
            if (evt !== 'dragover') fileContainer.classList.remove('drag-over');
        });
    });
    fileContainer.addEventListener('drop', function(e) {
        const dt = e.dataTransfer;
        if (dt && dt.files && dt.files.length) {
            // use DataTransfer to set the input files programmatically
            const file = dt.files[0];
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            featuredImageEl.files = dataTransfer.files;
            // trigger change handler
            featuredImageEl.dispatchEvent(new Event('change'));
        }
    });

    // Tag input logic
    const tagsInput = document.getElementById('tags');
    const tagsContainer = document.getElementById('tags-container');
    const hiddenTagsInput = document.getElementById('tags-input');
    // initialize tags from old input or default
    let tagsList = [];
    @if(old('tags'))
        tagsList = @json(array_values(array_filter(explode(',', old('tags')))));
    @else
        tagsList = ['Technology'];
    @endif

    function removeTag(tag) {
        tagsList = tagsList.filter(t => t !== tag);
        renderTags();
    }

    function renderTags() {
        tagsContainer.innerHTML = '';
        tagsList.forEach(tag => {
            const chip = document.createElement('span');
            chip.className = 'chip';
            chip.dataset.tag = tag;
            chip.innerHTML = `
                <span>${tag}</span>
                <span class="material-symbols-outlined chip-close" onclick="removeTag('${tag}')">close</span>
            `;
            tagsContainer.appendChild(chip);
        });
        // sync hidden input
        hiddenTagsInput.value = tagsList.join(',');
    }

    tagsInput.addEventListener('keydown', function(e) {
        if ((e.key === 'Enter' || e.key === ',') && tagsInput.value.trim()) {
            e.preventDefault();
            let newTag = tagsInput.value.trim().replace(/,/g, '');
            if (newTag && !tagsList.includes(newTag)) {
                tagsList.push(newTag);
                renderTags();
            }
            tagsInput.value = '';
        }
    });

    // render initially
    renderTags();

    // ensure tags are synced before form submit (in case of browser quirks)
    document.querySelector('form').addEventListener('submit', function() {
        hiddenTagsInput.value = tagsList.join(',');
    });
</script>
<style>
    body { font-family: 'Kantumruy Pro', 'Plus Jakarta Sans', sans-serif; }
    .chip {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        background: #e7f1ff;
        color: #0d6efd;
        margin-right: 0.25rem;
        margin-bottom: 0.25rem;
        cursor: pointer;
    }
    .chip-close {
        margin-left: 0.4rem;
        cursor: pointer;
        font-size: 1rem;
        color: #0d6efd;
    }
    .file-input-container {
        position: relative;
        border: 2px dashed #ced4da;
        border-radius: 0.75rem;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s, padding 0.15s;
        overflow: hidden;
        min-height: 140px;
    }
    .file-input-container:hover {
        border-color: #0d6efd;
    }
    .file-input-container.drag-over {
        border-color: #0b5ed7;
        background: rgba(13,110,253,0.03);
    }
    .file-input-container input[type="file"] {
        position: absolute;
        inset: 0; /* top:0; right:0; bottom:0; left:0; */
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 5; /* keep input above placeholder and image so clicks hit it */
    }
    .file-input-container .placeholder { margin: 0; background-color: transparent; pointer-events: none; }
    .file-input-container img.image-preview {
        display: none;
        width: 100%;
        height: 100%;
        max-height: none;
        object-fit: cover;
        border-radius: 0.5rem;
        pointer-events: none; /* allow clicks to pass through to the invisible input */
    }
    /* When an image is present we collapse padding and show image filling the box */
    .file-input-container.has-image {
        padding: 0.25rem;
        border-style: solid;
    }
    .file-input-container.has-image .placeholder { display: none; }
    .file-input-container.has-image img.image-preview { display: block; }
</style>
@endsection