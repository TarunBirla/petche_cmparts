@extends('layouts.app')

@section('title', $blog->meta_title ?: ($blog->title . ' - Sparelyx Blog'))
@section('meta_description', $blog->meta_description ?: \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($blog->description))), 155))
@if($blog->meta_keywords)
    @section('meta_keywords', $blog->meta_keywords)
@endif
@section('canonical_url', route('blogs.show', $blog->slug))
@section('og_type', 'article')
@if($blog->image)
    @section('og_image', asset($blog->image))
@endif

@section('structured_data')
@if($blog->geo_region)
<meta name="geo.region" content="{{ $blog->geo_region }}">
@endif
@if($blog->geo_placename)
<meta name="geo.placename" content="{{ $blog->geo_placename }}">
@endif
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BlogPosting",
  "headline": "{{ addslashes($blog->meta_title ?: $blog->title) }}",
  "description": "{{ addslashes($blog->meta_description ?: \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($blog->description))), 160)) }}",
  @if($blog->meta_keywords)
  "keywords": "{{ addslashes($blog->meta_keywords) }}",
  @endif
  @if($blog->image)
  "image": "{{ asset($blog->image) }}",
  @endif
  @if($blog->geo_placename || $blog->geo_region)
  "spatialCoverage": {
    "@type": "Place",
    "name": "{{ addslashes(trim(($blog->geo_placename ?? '') . ($blog->geo_placename && $blog->geo_region ? ', ' : '') . ($blog->geo_region ?? ''))) }}"
  },
  @endif
  "datePublished": "{{ $blog->created_at->toIso8601String() }}",
  "dateModified": "{{ $blog->updated_at->toIso8601String() }}",
  "publisher": {
    "@type": "Organization",
    "name": "Sparelyx",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('images/logo.png') }}"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ route('blogs.show', $blog->slug) }}"
  }
}
</script>
@endsection

@push('styles')
<style>
    .blog-content { font-size: 0.95rem; color: #334155; line-height: 1.8; word-wrap: break-word; overflow-wrap: break-word; }
    .blog-content h1 { font-size: 1.75rem; font-weight: 800; color: #0F172A; margin-top: 1.75rem; margin-bottom: 0.75rem; line-height: 1.3; }
    .blog-content h2 { font-size: 1.45rem; font-weight: 700; color: #0F172A; margin-top: 1.5rem; margin-bottom: 0.625rem; line-height: 1.35; }
    .blog-content h3 { font-size: 1.2rem; font-weight: 700; color: #4F8A28; margin-top: 1.25rem; margin-bottom: 0.5rem; line-height: 1.4; }
    .blog-content h4 { font-size: 1.05rem; font-weight: 600; color: #0F172A; margin-top: 1rem; margin-bottom: 0.4rem; }
    .blog-content h5 { font-size: 0.95rem; font-weight: 600; color: #0F172A; margin-top: 0.875rem; margin-bottom: 0.35rem; }
    .blog-content h6 { font-size: 0.875rem; font-weight: 600; color: #334155; margin-top: 0.75rem; margin-bottom: 0.3rem; }
    .blog-content p { margin-bottom: 1rem; line-height: 1.8; }
    .blog-content strong, .blog-content b { font-weight: 700; }
    .blog-content em, .blog-content i { font-style: italic; }
    .blog-content u { text-decoration: underline; }
    .blog-content s, .blog-content strike { text-decoration: line-through; }
    .blog-content ul { list-style-type: disc; padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .blog-content ol { list-style-type: decimal; padding-left: 1.5rem; margin-bottom: 1.25rem; }
    .blog-content li { margin-bottom: 0.4rem; line-height: 1.7; }
    .blog-content a { color: #4F8A28; text-decoration: underline; font-weight: 600; }
    .blog-content a:hover { color: #3D6D1F; }
    .blog-content table { width: 100%; border-collapse: collapse; margin: 1.25rem 0; display: block; overflow-x: auto; }
    .blog-content table th, .blog-content table td { border: 1px solid #CBD5E1; padding: 0.625rem 0.875rem; text-align: left; }
    .blog-content table th { background-color: #F8FAFC; font-weight: 700; color: #0F172A; }
    .blog-content blockquote { border-left: 4px solid #70B53E; padding: 0.75rem 1.25rem; font-style: italic; color: #475569; margin: 1.25rem 0; background-color: #F8FAFC; border-radius: 0 0.5rem 0.5rem 0; }
    .blog-content img { max-width: 100%; height: auto; border-radius: 0.75rem; margin: 1.25rem 0; }
    .blog-content iframe { max-width: 100%; border-radius: 0.75rem; margin: 1.25rem 0; }
    .blog-content hr { border: 0; border-top: 1px solid #E2E8F0; margin: 1.75rem 0; }
    .blog-content pre { background: #0F172A; color: #E2E8F0; padding: 1rem; border-radius: 0.75rem; overflow-x: auto; margin: 1.25rem 0; font-size: 0.85rem; }
    .blog-content code { background: #F1F5F9; padding: 0.15rem 0.35rem; border-radius: 0.25rem; font-size: 0.875em; }
    .blog-content pre code { background: transparent; padding: 0; color: inherit; }
</style>
@endpush

@section('content')

<!-- Breadcrumb -->
<div class="bg-slate-100 border-b border-slate-200 py-3 px-4 text-xs text-slate-600">
    <div class="max-w-5xl mx-auto flex items-center space-x-2 flex-wrap">
        <a href="{{ route('home') }}" class="hover:text-primary">Home</a>
        <span>/</span>
        <a href="{{ route('blogs.index') }}" class="hover:text-primary">Blogs</a>
        <span>/</span>
        <span class="text-slate-900 font-semibold line-clamp-1">{{ $blog->title }}</span>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <article class="bg-white rounded-2xl border border-token shadow-sm overflow-hidden">
        @if($blog->image)
            <div class="w-full max-h-[480px] overflow-hidden bg-slate-100 border-b border-token">
                <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full max-h-[480px] object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-[var(--text-muted)] mb-4">
                <span class="inline-flex items-center gap-1.5 bg-[var(--primary-light)] text-[var(--primary-dark)] px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar"></i> {{ $blog->created_at->format('F d, Y') }}
                </span>
                @if($blog->updated_at->gt($blog->created_at))
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-regular fa-clock"></i> Updated {{ $blog->updated_at->format('M d, Y') }}
                    </span>
                @endif
                @if($blog->geo_placename || $blog->geo_region)
                    <span class="inline-flex items-center gap-1.5 bg-slate-100 text-slate-700 px-3 py-1 rounded-full">
                        <i class="fa-solid fa-location-dot text-primary"></i>
                        {{ trim(($blog->geo_placename ?? '') . ($blog->geo_placename && $blog->geo_region ? ' (' . $blog->geo_region . ')' : ($blog->geo_region ?? ''))) }}
                    </span>
                @endif
            </div>

            <h1 class="font-display text-2xl sm:text-4xl font-extrabold text-[var(--text)] leading-tight mb-6">
                {{ $blog->title }}
            </h1>

            <div class="blog-content pt-6 border-t border-token">
                {!! $blog->description !!}
            </div>

            @if($blog->meta_keywords)
                <div class="mt-8 pt-5 border-t border-token flex flex-wrap items-center gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[var(--text-muted)] mr-1">
                        <i class="fa-solid fa-tags text-primary mr-1"></i> Keywords:
                    </span>
                    @foreach(array_filter(array_map('trim', explode(',', $blog->meta_keywords))) as $keyword)
                        <span class="text-[11px] font-semibold bg-[var(--primary-light)] text-[var(--primary-dark)] px-3 py-1 rounded-full border border-[var(--primary)]/20">{{ $keyword }}</span>
                    @endforeach
                </div>
            @endif

            <div class="mt-10 pt-6 border-t border-token flex flex-wrap justify-between items-center gap-4">
                <a href="{{ route('blogs.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[var(--primary-dark)] bg-[var(--primary-light)] hover:bg-primary hover:text-white px-4 py-2.5 rounded-xl transition">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Back to All Blogs</span>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 text-xs font-bold bg-primary hover:bg-[var(--primary-dark)] text-white px-5 py-2.5 rounded-xl transition">
                    <i class="fa-solid fa-envelope text-[10px]"></i>
                    <span>Have a Question? Contact Us</span>
                </a>
            </div>
        </div>
    </article>

    @if($recentBlogs->count() > 0)
        <section class="mt-12">
            <h2 class="font-display text-xl sm:text-2xl font-bold text-[var(--text)] mb-6">Recent Articles</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($recentBlogs as $recent)
                    <a href="{{ route('blogs.show', $recent->slug) }}" class="bg-white rounded-2xl border border-token overflow-hidden shadow-sm hover:shadow-md hover:border-primary transition group flex flex-col">
                        <div class="h-32 bg-slate-100 overflow-hidden">
                            @if($recent->image)
                                <img src="{{ asset($recent->image) }}" alt="{{ $recent->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-primary/40">
                                    <i class="fa-solid fa-newspaper text-3xl"></i>
                                </div>
                            @endif
                        </div>
                        <div class="p-4 flex flex-col flex-grow">
                            <span class="text-[10px] font-semibold text-primary uppercase mb-1">{{ $recent->created_at->format('M d, Y') }}</span>
                            <h3 class="font-bold text-xs text-[var(--text)] group-hover:text-primary transition line-clamp-2 leading-snug">
                                {{ $recent->title }}
                            </h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>

@endsection
