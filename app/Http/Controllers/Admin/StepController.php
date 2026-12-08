<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Models\Step;
use Illuminate\Http\Request;

class StepController extends Controller
{
    use ReordersItems;

    protected string $model = Step::class;

    public function index()
    {
        $items = Step::orderBy('sort')->get();

        return view('admin.steps.index', compact('items'));
    }

    public function create()
    {
        return view('admin.steps.form', ['step' => new Step()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort'] = (Step::max('sort') ?? 0) + 1; // new items go to the end

        Step::create($data);

        return redirect()->route('admin.steps.index')->with('success', 'Step added.');
    }

    public function edit(Step $step)
    {
        return view('admin.steps.form', compact('step'));
    }

    public function update(Request $request, Step $step)
    {
        $data = $this->validated($request);

        $step->update($data);

        return redirect()->route('admin.steps.index')->with('success', 'Step updated.');
    }

    public function destroy(Step $step)
    {
        $step->delete();

        return back()->with('success', 'Step deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'num'   => 'required|string|max:5',
            'when'  => 'required|string|max:50',
            'title' => 'required|string|max:100',
            'text'  => 'required|string|max:300',
        ]);


        return $data;
    }
}
