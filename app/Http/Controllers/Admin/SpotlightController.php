<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Models\Spotlight;
use Illuminate\Http\Request;

class SpotlightController extends Controller
{
    use ReordersItems, TogglesActive, UploadsImages;

    protected string $model = Spotlight::class;

    public function index()
    {
        $items = Spotlight::orderBy('sort')->get();

        return view('admin.spotlights.index', compact('items'));
    }

    public function create()
    {
        return view('admin.spotlights.form', ['spotlight' => new Spotlight()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->uploadImage($request);
        $data['sort'] = (Spotlight::max('sort') ?? 0) + 1; // new items go to the end

        Spotlight::create($data);

        return redirect()->route('admin.spotlights.index')->with('success', 'Spotlight added.');
    }

    public function edit(Spotlight $spotlight)
    {
        return view('admin.spotlights.form', compact('spotlight'));
    }

    public function update(Request $request, Spotlight $spotlight)
    {
        $data = $this->validated($request, false);
        $data['image'] = $this->uploadImage($request, 'image', $spotlight->image);

        $spotlight->update($data);

        return redirect()->route('admin.spotlights.index')->with('success', 'Spotlight updated.');
    }

    public function destroy(Spotlight $spotlight)
    {
        $spotlight->delete();

        return back()->with('success', 'Spotlight deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'label'  => 'required|string|max:100',
            'h1'     => 'required|string|max:150',
            'h2'     => 'required|string|max:150',
            'body'   => 'required|string',
            'checks' => 'nullable|string', // textarea, one tick-point per line
            'cta'    => 'required|string|max:100',
            'alt'    => 'required|string|max:200',
            'tags'   => 'required|string|max:200', // plain text, e.g. Bookkeeping · AP/AR · Payroll
            'image' => ($creating ? 'required' : 'nullable') . '|image|max:4096',
        ]);

        // one line per tick-point -> JSON array
        $data['checks'] = array_values(array_filter(array_map('trim', preg_split('/\R/', $data['checks'] ?? ''))));
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']); // set separately after upload

        return $data;
    }
}
