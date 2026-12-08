<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    use ReordersItems, TogglesActive;

    protected string $model = Testimonial::class;

    public function index()
    {
        $items = Testimonial::orderBy('sort')->get();

        return view('admin.testimonials.index', compact('items'));
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort'] = (Testimonial::max('sort') ?? 0) + 1; // new items go to the end

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $data = $this->validated($request);

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial updated.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimonial deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'quote' => 'required|string',
            'name'  => 'required|string|max:100',
            'title' => 'required|string|max:150',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
