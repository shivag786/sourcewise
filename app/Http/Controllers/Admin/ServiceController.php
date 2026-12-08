<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    use ReordersItems, TogglesActive, UploadsImages;

    protected string $model = Service::class;

    public function index()
    {
        $items = Service::orderBy('sort')->get();

        return view('admin.services.index', compact('items'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->uploadImage($request);
        $data['sort'] = (Service::max('sort') ?? 0) + 1; // new items go to the end

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service added.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, false);
        $data['image'] = $this->uploadImage($request, 'image', $service->image);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return back()->with('success', 'Service deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'num'         => 'required|string|max:5',
            'title'       => 'required|string|max:100',
            'alt'         => 'required|string|max:200',
            'description' => 'required|string',
            'tags'        => 'nullable|string', // typed as: Backend, Frontend, QA
            'image' => ($creating ? 'required' : 'nullable') . '|image|max:4096',
        ]);

        // "Backend, Frontend, QA" -> ["Backend","Frontend","QA"]
        $data['tags'] = array_values(array_filter(array_map('trim', explode(',', $data['tags'] ?? ''))));
        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']); // set separately after upload

        return $data;
    }
}
