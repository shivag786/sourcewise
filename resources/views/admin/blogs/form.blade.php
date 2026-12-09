@extends('admin.layout')
@section('title', $blog->exists ? 'Edit blog post' : 'Add blog post')
@if ($blog->exists && str_starts_with($blog->status, 'Published'))
    @section('actions')<a class="btn ghost" href="{{ route('blog.show', $blog) }}" target="_blank" rel="noopener"><x-admin.icon name="external" />View post</a>@endsection
@endif

@section('content')
    <a class="back" href="{{ route('admin.blogs.index') }}"><x-admin.icon name="back" />Back to list</a>
    <form method="POST" enctype="multipart/form-data" class="card form"
          action="{{ $blog->exists ? route('admin.blogs.update', $blog) : route('admin.blogs.store') }}">
        @csrf
        @if ($blog->exists) @method('PUT') @endif

        <x-admin.input name="title" label="Title" :value="$blog->title" />
        <x-admin.input name="slug" label="URL slug" :value="$blog->slug"
                       help="Part of the web address: /blog/your-slug. Leave empty to make one from the title." />
        <div class="grid2">
            <x-admin.input name="category" label="Category" :value="$blog->category" list="blog-categories" help="e.g. Hiring, Finance, Guides" />
            <x-admin.input name="author" label="Author" :value="$blog->author" />
        </div>
        <datalist id="blog-categories">
            @foreach (\App\Models\Blog::whereNotNull('category')->distinct()->orderBy('category')->pluck('category') as $cat)
                <option value="{{ $cat }}">
            @endforeach
        </datalist>

        <x-admin.input name="excerpt" label="Short summary" :value="$blog->excerpt" rows="3"
                       help="Shown on the blog list and in search results. One or two sentences." />
        <x-admin.input name="body" label="Article" :value="$blog->body" rows="18"
                       help="Plain text: leave an empty line between paragraphs. HTML (<h2>, <p>, <ul>, <a>…) also works." />

        <x-admin.image :current="$blog->image" label="Cover image" />
        <x-admin.input name="alt" label="Image description" :value="$blog->alt" />

        <div class="grid2">
            <x-admin.input name="published_at" label="Publish date" type="datetime-local"
                           :value="$blog->published_at?->format('Y-m-d\TH:i')"
                           help="Empty = draft. A future date = goes live then." />
            <div class="field" style="align-content:end; padding-bottom:6px">
                <x-admin.checkbox name="is_active" label="Show on website" :checked="$blog->exists ? $blog->is_active : true" />
            </div>
        </div>

        <details>
            <summary style="cursor:pointer; font-weight:700">Search engine settings (optional)</summary>
            <div style="display:grid; gap:22px; margin-top:18px">
                <x-admin.input name="meta_title" label="SEO title" :value="$blog->meta_title" help="Leave empty to use the post title." />
                <x-admin.input name="meta_description" label="SEO description" :value="$blog->meta_description" rows="2" help="Leave empty to use the short summary." />
            </div>
        </details>

        @include('admin.partials.form-actions', ['back' => route('admin.blogs.index')])
    </form>
@endsection
