<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $posts = Blog::published()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->latest('published_at')->latest('id')
            ->paginate(9)
            ->withQueryString();

        $categories = Blog::published()->whereNotNull('category')
            ->distinct()->orderBy('category')->pluck('category');

        // The newest post is featured on the first page when no filter is applied.
        $featured = ! $category && $posts->onFirstPage() ? $posts->getCollection()->shift() : null;

        return view('blog.index', compact('posts', 'categories', 'category', 'featured'));
    }

    public function show(Blog $blog)
    {
        abort_unless(
            $blog->is_active && $blog->published_at && $blog->published_at->lte(now()),
            404
        );

        $related = Blog::published()->whereKeyNot($blog->id)
            ->orderByRaw('category = ? DESC', [$blog->category ?? ''])
            ->latest('published_at')
            ->take(3)->get();

        return view('blog.show', compact('blog', 'related'));
    }
}
