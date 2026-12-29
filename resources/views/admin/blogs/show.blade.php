@extends('layouts.admin')

@section('title', 'Blog Details: ' . $blog->title)

@push('styles')
<style>
    .blog-preview-content { font-size: 0.95rem; color: #334155; line-height: 1.75; }
    .blog-preview-content h1 { font-size: 1.65rem; font-weight: 800; color: #0F172A; margin: 1.25rem 0 0.6rem; }
    .blog-preview-content h2 { font-size: 1.4rem; font-weight: 700; color: #0F172A; margin: 1.15rem 0 0.5rem; }
    .blog-preview-content h3 { font-size: 1.15rem; font-weight: 700; color: #4F8A28; margin: 1rem 0 0.4rem; }
    .blog-preview-content p { margin-bottom: 0.9rem; }
    .blog-preview-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
    .blog-preview-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1rem; }
    .blog-preview-content a { color: #4F8A28; text-decoration: underline; }
    .blog-preview-content blockquote { border-left: 4px solid #70B53E; padding: 0.5rem 1rem; background: #F8FAFC; margin: 1rem 0; }
    .blog-preview-content table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
    .blog-preview-content table th, .blog-preview-content table td { border: 1px solid #CBD5E1; padding: 0.5rem 0.75rem; }
    .blog-preview-content img { max-width: 100%; height: auto; border-radius: 0.75rem; margin: 1rem 0; }
</style>
@endpush

@section('content')
<div class="max-w-5xl space-y-6">
    <!-- Top Bar -->
    <div class="flex flex-wrap justify-between items-center gap-3">
        <a href="{{ route('admin.blogs.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 px-4 py-2 rounded-xl transition">
            <i class="fa-solid fa-arrow-left"></i> Back to Blogs
        </a>
        <div class="flex gap-2">
            <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs px-4 py-2 rounded-xl transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Live
            </a>
            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="bg-[var(--primary-dark)] hover:bg-[var(--primary)] text-white font-bold text-xs px-4 py-2 rounded-xl transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-pen"></i> Edit Blog
            </a>
        </div>
    </div>

    <!-- SEO, ARO & GEO Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <h3 class="text-base font-extrabold text-slate-900 mb-4 pb-3 border-b border-slate-200 flex items-center gap-2">
            <i class="fa-solid fa-bullseye text-[var(--primary-dark)]"></i>
            <span>SEO, ARO (Audience Optimization) &amp; GEO Targeting</span>
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Meta Title (SEO / ARO)</span>
                <span class="font-semibold text-slate-900">{{ $blog->meta_title ?: '— Not Set —' }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">SEO Keywords</span>
                <span class="font-semibold text-slate-900">{{ $blog->meta_keywords ?: '— Not Set —' }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">GEO Region (Location Targeting)</span>
                <span class="font-semibold text-slate-900">{{ $blog->geo_region ?: '— Not Set —' }}</span>
            </div>

            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">GEO Place Name</span>
                <span class="font-semibold text-slate-900">{{ $blog->geo_placename ?: '— Not Set —' }}</span>
            </div>

            <div class="md:col-span-2 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Meta Description</span>
                <span class="text-slate-800 leading-relaxed">{{ $blog->meta_description ?: '— Not Set —' }}</span>
            </div>
        </div>
    </div>

    <!-- Blog Content Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        @if($blog->image)
            <div class="w-full max-h-[380px] overflow-hidden bg-slate-100 border-b border-slate-200">
                <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full max-h-[380px] object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-8">
            <div class="flex flex-wrap items-center gap-3 text-xs mb-3">
                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $blog->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                    {{ $blog->is_active ? 'Active' : 'Draft / Hidden' }}
                </span>
                <span class="font-mono text-slate-500">/blog/{{ $blog->slug }}</span>
                <span class="text-slate-400">Updated {{ $blog->updated_at->format('M d, Y') }}</span>
            </div>

            <h1 class="text-2xl font-extrabold text-slate-900 mb-5">{{ $blog->title }}</h1>

            <div class="blog-preview-content pt-5 border-t border-slate-200">
                {!! $blog->description !!}
            </div>
        </div>
    </div>
</div>
@endsection
