<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Http\Controllers\Admin\Concerns\TogglesActive;
use App\Http\Controllers\Admin\Concerns\UploadsImages;
use App\Models\CaseStudy;
use Illuminate\Http\Request;

class CaseStudyController extends Controller
{
    use ReordersItems, TogglesActive, UploadsImages;

    protected string $model = CaseStudy::class;

    public function index()
    {
        $items = CaseStudy::orderBy('sort')->get();

        return view('admin.case-studies.index', compact('items'));
    }

    public function create()
    {
        return view('admin.case-studies.form', ['case_study' => new CaseStudy()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->uploadImage($request);
        $data['sort'] = (CaseStudy::max('sort') ?? 0) + 1; // new items go to the end

        CaseStudy::create($data);

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study added.');
    }

    public function edit(CaseStudy $case_study)
    {
        return view('admin.case-studies.form', compact('case_study'));
    }

    public function update(Request $request, CaseStudy $case_study)
    {
        $data = $this->validated($request, false);
        $data['image'] = $this->uploadImage($request, 'image', $case_study->image);

        $case_study->update($data);

        return redirect()->route('admin.case-studies.index')->with('success', 'Case study updated.');
    }

    public function destroy(CaseStudy $case_study)
    {
        $case_study->delete();

        return back()->with('success', 'Case study deleted.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $data = $request->validate([
            'label'    => 'required|string|max:100',
            'industry' => 'required|string|max:100',
            'client'   => 'required|string|max:100',
            'dept'     => 'required|string|max:100',
            'lead'     => 'required|string|max:200',
            'rest'     => 'required|string|max:300',
            'alt'      => 'required|string|max:200',
            'image' => ($creating ? 'required' : 'nullable') . '|image|max:4096',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        unset($data['image']); // set separately after upload

        return $data;
    }
}
