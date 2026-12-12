<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Models\SuccessStory;
use Illuminate\Http\Request;

class SuccessStoryController extends Controller
{
    use ReordersItems, TogglesActive, UploadsImages;

    protected string $model = SuccessStory::class;

    public function index()
    {
        $items = SuccessStory::orderBy('sort')->get();

        return view('admin.success-stories.index', compact('items'));
    }

    public function create()
    {
        return view('admin.success-stories.form', ['story' => new SuccessStory()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->uploadImage($request);
        $data['sort'] = (SuccessStory::max('sort') ?? 0) + 1; // new items go to the end

        SuccessStory::create($data);

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story added.');
    }

    public function edit(SuccessStory $success_story)
    {
        return view('admin.success-stories.form', ['story' => $success_story]);
    }

    public function update(Request $request, SuccessStory $success_story)
    {
        $data = $this->validated($request, false);
        $data['image'] = $this->uploadImage($request, 'image', $success_story->image);

        $success_story->update($data);

        return redirect()->route('admin.success-stories.index')->with('success', 'Success story updated.');
    }

    public function destroy(SuccessStory $success_story)
    {
        $success_story->delete();

        return back()->with('success', 'Success story deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'name'    => 'required|string|max:100',
            'role'    => 'required|string|max:150',
            'company' => 'nullable|string|max:150',
            'story'   => 'required|string',
            'image'   => ($creating ? 'required' : 'nullable') . '|image|max:4096',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']); // set separately after upload

        return $data;
    }
}
