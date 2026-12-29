@extends('layouts.admin')

@section('title', 'Edit Blog: ' . $blog->title)

@push('styles')
<!-- Summernote Lite CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
<style>
    .note-editor {
        border-radius: 0.75rem !important;
        overflow: hidden;
        border-color: #CBD5E1 !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
    .note-toolbar {
        background-color: #F8FAFC !important;
        border-bottom-color: #E2E8F0 !important;
        padding: 6px 10px !important;
    }
    .note-btn {
        border-radius: 0.375rem !important;
        background: #ffffff !important;
        border: 1px solid #E2E8F0 !important;
    }
    .note-editable {
        background-color: #ffffff;
        color: #1e293b;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        line-height: 1.7;
    }
    .note-editable h1 { font-size: 1.75rem; font-weight: 800; margin: 1rem 0 0.5rem; }
    .note-editable h2 { font-size: 1.5rem; font-weight: 700; margin: 1rem 0 0.5rem; }
    .note-editable h3 { font-size: 1.25rem; font-weight: 700; margin: 0.75rem 0 0.4rem; }
    .note-editable h4 { font-size: 1.1rem; font-weight: 600; margin: 0.75rem 0 0.35rem; }
    .note-editable ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .note-editable ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 0.75rem; }
    .note-editable blockquote { border-left: 4px solid #70B53E; padding: 0.5rem 1rem; background: #F8FAFC; color: #475569; margin: 0.75rem 0; }
    .note-editable table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
    .note-editable table th, .note-editable table td { border: 1px solid #CBD5E1; padding: 0.5rem 0.75rem; }
    .note-editable a { color: #4F8A28; text-decoration: underline; }
    .note-editable img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 0.5rem 0; }
</style>
@endpush

@section('content')
<div class="max-w-5xl bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
        <h3 class="text-lg font-bold text-slate-900">Edit Blog: {{ $blog->title }}</h3>
        <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="text-xs font-semibold text-[var(--primary-dark)] hover:underline inline-flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Preview on Frontend
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 bg-rose-50 border-l-4 border-rose-500 text-rose-800 p-4 rounded-xl text-xs space-y-1">
            @foreach($errors->all() as $error)
                <div><i class="fa-solid fa-circle-exclamation mr-1.5"></i> {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form id="blog-form" action="{{ route('admin.blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Blog Title <span class="text-rose-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $blog->title) }}" required class="w-full text-xs px-3 py-2.5 border rounded-lg border-slate-300 focus:ring-2 focus:ring-[var(--primary)] focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">URL Slug</label>
            <input type="text" value="/blog/{{ $blog->slug }}" disabled class="w-full text-xs px-3 py-2 border rounded-lg border-slate-200 bg-slate-100 font-mono text-slate-500">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Featured Image</label>
            <input type="file" name="image" id="blog-image-input" accept="image/*" class="w-full text-xs px-3 py-2 border rounded-lg border-slate-300 bg-slate-50 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-[var(--primary-dark)] file:text-white hover:file:bg-[var(--primary)] cursor-pointer">
            <p class="text-[11px] text-slate-400 mt-1">Leave empty to keep existing image. Supported: JPG, PNG, JPEG, GIF, WEBP, SVG (Max 4MB).</p>
            <div id="image-preview-wrap" class="mt-3 {{ $blog->image ? '' : 'hidden' }}">
                <img id="image-preview" src="{{ $blog->image ? asset($blog->image) : '' }}" alt="{{ $blog->title }}" class="h-36 w-auto object-cover rounded-xl border border-slate-200 shadow-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Description / Blog Content <span class="text-rose-500">*</span></label>
            <textarea id="blog-description-editor" name="description" rows="14" class="w-full text-xs p-3 border rounded-lg border-slate-300">{{ old('description', $blog->description) }}</textarea>
            <p id="editor-error" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Please enter blog content.</p>
        </div>

        <!-- SEO, ARO & GEO Targeting Section -->
        <div class="pt-5 border-t border-slate-200 space-y-4">
            <h4 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-bullseye text-[var(--primary-dark)]"></i>
                <span>SEO, ARO (Audience Optimization) &amp; GEO Targeting</span>
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Meta Title (SEO / ARO)</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $blog->meta_title) }}" placeholder="e.g. Industrial Valve Guide for Oil & Gas Plants" class="w-full text-xs px-3 py-2.5 border rounded-lg border-slate-300 focus:ring-2 focus:ring-[var(--primary)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">SEO Keywords</label>
                    <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $blog->meta_keywords) }}" placeholder="e.g. industrial valves, petrochemical spares, oem parts" class="w-full text-xs px-3 py-2.5 border rounded-lg border-slate-300 focus:ring-2 focus:ring-[var(--primary)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">GEO Region (Location Targeting)</label>
                    <input type="text" name="geo_region" value="{{ old('geo_region', $blog->geo_region) }}" placeholder="e.g. GB-ESS, US-TX, IN-MH" class="w-full text-xs px-3 py-2.5 border rounded-lg border-slate-300 focus:ring-2 focus:ring-[var(--primary)] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">GEO Place Name</label>
                    <input type="text" name="geo_placename" value="{{ old('geo_placename', $blog->geo_placename) }}" placeholder="e.g. Loughton, United Kingdom" class="w-full text-xs px-3 py-2.5 border rounded-lg border-slate-300 focus:ring-2 focus:ring-[var(--primary)] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Meta Description</label>
                <textarea name="meta_description" rows="3" placeholder="Concise summary for search engines (recommended 140-160 characters)..." class="w-full text-xs px-3 py-2.5 border rounded-lg border-slate-300 focus:ring-2 focus:ring-[var(--primary)] focus:outline-none">{{ old('meta_description', $blog->meta_description) }}</textarea>
            </div>
        </div>

        <div class="flex items-center">
            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $blog->is_active) ? 'checked' : '' }} class="rounded text-[var(--primary-dark)] focus:ring-[var(--primary)] mr-2">
            <label for="is_active" class="text-xs font-semibold text-slate-700">Publish / Active on Frontend</label>
        </div>

        <div class="pt-4 border-t flex gap-3">
            <button type="submit" class="bg-[var(--primary-dark)] hover:bg-[var(--primary)] text-white font-bold text-xs px-6 py-2.5 rounded-xl transition shadow-sm">Update Blog</button>
            <a href="{{ route('admin.blogs.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs px-4 py-2.5 rounded-xl transition">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function() {
        const $editor = $('#blog-description-editor');

        $editor.summernote({
            placeholder: 'Write your blog article here with headings, bold, lists, colors, tables, links, images...',
            tabsize: 2,
            height: 440,
            toolbar: [
                ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontname', ['fontname']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onImageUpload: function(files) {
                    for (let i = 0; i < files.length; i++) {
                        uploadBlogContentImage(files[i]);
                    }
                }
            }
        });

        function uploadBlogContentImage(file) {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('_token', '{{ csrf_token() }}');

            $.ajax({
                url: '{{ route("admin.blogs.upload-image") }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    if (res.url) {
                        $editor.summernote('insertImage', res.url);
                    }
                },
                error: function() {
                    alert('Image upload failed. Please check file type/size (Max 4MB).');
                }
            });
        }

        $('#blog-image-input').on('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#image-preview').attr('src', e.target.result);
                    $('#image-preview-wrap').removeClass('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        $('#blog-form').on('submit', function(e) {
            if ($editor.summernote('codeview.isActivated')) {
                $editor.summernote('codeview.deactivate');
            }
            const code = $editor.summernote('code').trim();
            const textOnly = $('<div>').html(code).text().trim();
            if (!textOnly && code.indexOf('<img') === -1 && code.indexOf('<iframe') === -1) {
                e.preventDefault();
                $('#editor-error').removeClass('hidden');
                return false;
            }
            $('#editor-error').addClass('hidden');
            $editor.val(code);
        });
    });
</script>
@endpush
