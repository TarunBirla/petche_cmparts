<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::where('is_active', true)->latest()->paginate(9);
        return view('frontend.blogs.index', compact('blogs'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $recentBlogs = Blog::where('is_active', true)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.blogs.show', compact('blog', 'recentBlogs'));
    }
}
