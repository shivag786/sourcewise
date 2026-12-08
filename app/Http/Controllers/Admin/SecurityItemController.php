<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\ReordersItems;
use App\Models\SecurityItem;
use Illuminate\Http\Request;

class SecurityItemController extends Controller
{
    use ReordersItems;

    protected string $model = SecurityItem::class;

    public function index()
    {
        $items = SecurityItem::orderBy('sort')->get();

        return view('admin.security-items.index', compact('items'));
    }

    public function create()
    {
        return view('admin.security-items.form', ['security_item' => new SecurityItem()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['sort'] = (SecurityItem::max('sort') ?? 0) + 1; // new items go to the end

        SecurityItem::create($data);

        return redirect()->route('admin.security-items.index')->with('success', 'Security item added.');
    }

    public function edit(SecurityItem $security_item)
    {
        return view('admin.security-items.form', compact('security_item'));
    }

    public function update(Request $request, SecurityItem $security_item)
    {
        $data = $this->validated($request);

        $security_item->update($data);

        return redirect()->route('admin.security-items.index')->with('success', 'Security item updated.');
    }

    public function destroy(SecurityItem $security_item)
    {
        $security_item->delete();

        return back()->with('success', 'Security item deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:100',
            'text'  => 'required|string|max:300',
            'icon'  => 'required|string', // raw SVG <path>/<rect> markup
        ]);


        return $data;
    }
}
