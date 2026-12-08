<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Models\ComparisonRow;
use Illuminate\Http\Request;

class ComparisonRowController extends Controller
{
    use ReordersItems;

    protected string $model = ComparisonRow::class;

    public function index()
    {
        $items = ComparisonRow::orderBy('sort')->get();

        return view('admin.comparison-rows.index', compact('items'));
    }

    public function create()
    {
        return view('admin.comparison-rows.form', ['comparison_row' => new ComparisonRow()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort'] = (ComparisonRow::max('sort') ?? 0) + 1; // new items go to the end

        ComparisonRow::create($data);

        return redirect()->route('admin.comparison-rows.index')->with('success', 'Comparison row added.');
    }

    public function edit(ComparisonRow $comparison_row)
    {
        return view('admin.comparison-rows.form', compact('comparison_row'));
    }

    public function update(Request $request, ComparisonRow $comparison_row)
    {
        $data = $this->validated($request);

        $comparison_row->update($data);

        return redirect()->route('admin.comparison-rows.index')->with('success', 'Comparison row updated.');
    }

    public function destroy(ComparisonRow $comparison_row)
    {
        $comparison_row->delete();

        return back()->with('success', 'Comparison row deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'label'      => 'required|string|max:100',
            'us'         => 'required|string|max:100',
            'inhouse'    => 'required|string|max:100',
            'freelancer' => 'required|string|max:100',
        ]);

        $data['is_ok'] = $request->boolean('is_ok'); // checkbox

        return $data;
    }
}
