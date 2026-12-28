@extends('layouts.app')

@section('title', 'Blogs & Technical Insights - Sparelyx')
@section('meta_description', 'Read industrial, petrochemical, oil & gas spare parts guides, maintenance tips, and technical updates from Sparelyx.')

@section('content')

<!-- Header Banner -->
<div class="bg-[var(--primary-dark)] text-white py-12 px-4">
    <div class="max-w-7xl mx-auto text-center sm:text-left">
        <span class="inline-block bg-white/15 text-white border border-white/25 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
            Latest Articles
        </span>
        <h1 class="font-display text-3xl sm:text-4xl font-extrabold">Our Blogs &amp; Technical Insights</h1>
        <p class="text-white/80 text-xs sm:text-sm mt-1">Guides, news, and engineering insights from Sparelyx industrial specialists.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($blogs->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($blogs as $blog)
                <article class="bg-white rounded-2xl border border-token overflow-hidden shadow-sm hover:shadow-xl hover:border-primary transition-all duration-300 flex flex-col h-full group">
                    <a href="{{ route('blogs.show', $blog->slug) }}" class="block overflow-hidden bg-slate-100 h-52">
                        @if($blog->image)
                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-[var(--primary-dark)]/5 text-primary/40">
                                <i class="fa-solid fa-newspaper text-5xl"></i>
                            </div>
                        @endif
                    </a>

                    <div class="p-6 flex flex-col flex-grow">
                        <div class="text-[11px] font-semibold text-primary uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar"></i>
                            <span>{{ $blog->created_at->format('M d, Y') }}</span>
                        </div>

                        <h2 class="font-display font-bold text-lg text-[var(--text)] leading-snug mb-3 group-hover:text-primary transition line-clamp-2">
                            <a href="{{ route('blogs.show', $blog->slug) }}">{{ $blog->title }}</a>
                        </h2>

                        <p class="text-xs sm:text-sm text-[var(--text-muted)] leading-relaxed mb-5 line-clamp-3 flex-grow">
                            {{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($blog->description)), 140) }}
                        </p>

                        <div class="pt-4 border-t border-token mt-auto">
                            <a href="{{ route('blogs.show', $blog->slug) }}" class="inline-flex items-center gap-2 text-xs font-bold text-primary hover:text-[var(--primary-dark)] transition">
                                <span>Read Full Article</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $blogs->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl border border-token p-12 text-center shadow-sm">
            <div class="w-16 h-16 bg-[var(--primary-light)] text-primary rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">
                <i class="fa-solid fa-newspaper"></i>
            </div>
            <h2 class="font-display font-bold text-xl text-[var(--text)] mb-1">No Blogs Published Yet</h2>
            <p class="text-xs sm:text-sm text-[var(--text-muted)] max-w-md mx-auto">We are preparing fresh technical articles and industrial insights. Please check back soon.</p>
            <a href="{{ route('home') }}" class="inline-block mt-5 bg-primary hover:bg-[var(--primary-dark)] text-white text-xs font-bold px-5 py-2.5 rounded-xl transition">Back to Home</a>
        </div>
    @endif
</div>

@endsection
