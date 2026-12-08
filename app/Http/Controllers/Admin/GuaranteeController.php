<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Models\Guarantee;
use Illuminate\Http\Request;

class GuaranteeController extends Controller
{
    use ReordersItems;

    protected string $model = Guarantee::class;

    public function index()
    {
        $items = Guarantee::orderBy('sort')->get();

        return view('admin.guarantees.index', compact('items'));
    }

    public function create()
    {
        return view('admin.guarantees.form', ['guarantee' => new Guarantee()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort'] = (Guarantee::max('sort') ?? 0) + 1; // new items go to the end

        Guarantee::create($data);

        return redirect()->route('admin.guarantees.index')->with('success', 'Guarantee added.');
    }

    public function edit(Guarantee $guarantee)
    {
        return view('admin.guarantees.form', compact('guarantee'));
    }

    public function update(Request $request, Guarantee $guarantee)
    {
        $data = $this->validated($request);

        $guarantee->update($data);

        return redirect()->route('admin.guarantees.index')->with('success', 'Guarantee updated.');
    }

    public function destroy(Guarantee $guarantee)
    {
        $guarantee->delete();

        return back()->with('success', 'Guarantee deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'big'   => 'required|string|max:30',
            'title' => 'required|string|max:100',
            'text'  => 'required|string|max:300',
        ]);


        return $data;
    }
}
