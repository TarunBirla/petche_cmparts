@extends('layouts.admin')

@section('title', 'Manage Blogs')

@section('content')
<div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-6">
    <div>
        <h3 class="text-lg font-bold text-slate-900">Blogs Directory</h3>
        <p class="text-xs text-slate-500">Create, edit, and publish blog articles with featured images and rich editor content.</p>
    </div>
    <a href="{{ route('admin.blogs.create') }}" class="bg-[var(--primary-dark)] hover:bg-[var(--primary)] text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-md transition inline-flex items-center gap-2 self-start sm:self-auto">
        <i class="fa-solid fa-plus"></i>
        <span>Add New Blog</span>
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-left text-xs">
        <thead class="bg-slate-50 text-slate-600 font-bold uppercase tracking-wider border-b">
            <tr>
                <th class="p-4 w-20">Image</th>
                <th class="p-4">Blog Title</th>
                <th class="p-4">SEO / ARO &amp; GEO</th>
                <th class="p-4">Status</th>
                <th class="p-4">Last Updated</th>
                <th class="p-4 text-center">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($blogs as $blog)
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="p-4">
                        @if($blog->image)
                            <img src="{{ asset($blog->image) }}" alt="{{ $blog->title }}" class="w-14 h-10 object-cover rounded-lg border border-slate-200">
                        @else
                            <div class="w-14 h-10 bg-slate-100 text-slate-400 rounded-lg border border-slate-200 flex items-center justify-center">
                                <i class="fa-regular fa-image text-sm"></i>
                            </div>
                        @endif
                    </td>
                    <td class="p-4 font-bold text-slate-900 text-sm">
                        <a href="{{ route('admin.blogs.show', $blog->id) }}" class="hover:text-[var(--primary-dark)] transition">
                            {{ $blog->title }}
                        </a>
                        <p class="text-[11px] font-mono font-normal text-slate-400 mt-0.5">/blog/{{ $blog->slug }}</p>
                    </td>
                    <td class="p-4 text-[11px] text-slate-600 space-y-1 max-w-xs">
                        <div><strong class="text-slate-800">Meta Title:</strong> {{ $blog->meta_title ? \Illuminate\Support\Str::limit($blog->meta_title, 40) : '—' }}</div>
                        <div><strong class="text-slate-800">Keywords:</strong> {{ $blog->meta_keywords ? \Illuminate\Support\Str::limit($blog->meta_keywords, 45) : '—' }}</div>
                        <div><strong class="text-slate-800">GEO:</strong> {{ trim(($blog->geo_region ?? '') . ($blog->geo_region && $blog->geo_placename ? ' / ' : '') . ($blog->geo_placename ?? '')) ?: '—' }}</div>
                        <div class="line-clamp-1"><strong class="text-slate-800">Desc:</strong> {{ $blog->meta_description ? \Illuminate\Support\Str::limit($blog->meta_description, 50) : '—' }}</div>
                    </td>
                    <td class="p-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $blog->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                            {{ $blog->is_active ? 'Active' : 'Draft / Hidden' }}
                        </span>
                    </td>
                    <td class="p-4 text-slate-500 text-[11px]">{{ $blog->updated_at->format('M d, Y') }}</td>
                    <td class="p-4 text-center">
                        <div class="inline-flex gap-2">
                            <a href="{{ route('admin.blogs.show', $blog->id) }}" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-3 py-1.5 rounded-lg font-semibold transition">Show</a>
                            <a href="{{ route('blogs.show', $blog->slug) }}" target="_blank" class="bg-sky-50 hover:bg-sky-100 text-sky-700 px-3 py-1.5 rounded-lg font-semibold transition">Live</a>
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-1.5 rounded-lg font-semibold transition">Edit</a>
                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" method="POST" onsubmit="return confirm('Delete this blog post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 px-3 py-1.5 rounded-lg font-semibold transition">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-slate-400">
                        <i class="fa-solid fa-newspaper text-3xl mb-2 block text-slate-300"></i>
                        No blogs created yet. Click <strong>Add New Blog</strong> to publish your first article.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $blogs->links() }}</div>
@endsection
