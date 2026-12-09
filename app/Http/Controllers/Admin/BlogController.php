<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    use TogglesActive, UploadsImages;

    protected string $model = Blog::class;

    public function index()
    {
        $items = Blog::orderByRaw('published_at IS NULL DESC')->latest('published_at')->latest('id')->get();

        return view('admin.blogs.index', compact('items'));
    }

    public function create()
    {
        return view('admin.blogs.form', ['blog' => new Blog(['published_at' => now(), 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $this->uploadImage($request);

        Blog::create($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post added.');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validated($request, $blog);
        $data['image'] = $this->uploadImage($request, 'image', $blog->image);

        $blog->update($data);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return back()->with('success', 'Blog post deleted.');
    }

    private function validated(Request $request, ?Blog $blog = null): array
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'slug'             => 'nullable|string|max:200|alpha_dash',
            'category'         => 'nullable|string|max:100',
            'author'           => 'nullable|string|max:100',
            'excerpt'          => 'required|string|max:500',
            'body'             => 'required|string',
            'alt'              => 'nullable|string|max:200',
            'meta_title'       => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:300',
            'published_at'     => 'nullable|date',
            'image'            => ($blog?->image ? 'nullable' : 'required') . '|image|max:4096',
        ]);

        $data['slug'] = Blog::uniqueSlug($data['slug'] ?: $data['title'], $blog?->id);
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']); // set separately after upload

        return $data;
    }
}
