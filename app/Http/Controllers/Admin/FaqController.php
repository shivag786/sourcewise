<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    use ReordersItems, TogglesActive;

    protected string $model = Faq::class;

    public function index()
    {
        $items = Faq::orderBy('sort')->get();

        return view('admin.faqs.index', compact('items'));
    }

    public function create()
    {
        return view('admin.faqs.form', ['faq' => new Faq()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort'] = (Faq::max('sort') ?? 0) + 1; // new items go to the end

        Faq::create($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ added.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $data = $this->validated($request);

        $faq->update($data);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('success', 'FAQ deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => 'required|string|max:200',
            'answer'   => 'required|string',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
