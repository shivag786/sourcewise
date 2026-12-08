<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;

/**
 * Saves drag-and-drop order. Expects ids[] in the new order.
 * The controller must set: protected string $model = SomeModel::class;
 */
trait ReordersItems
{
    public function reorder(Request $request)
    {
        $data = $request->validate([
            'ids'   => 'required|array',
            'ids.*' => 'integer',
        ]);

        $class = $this->model;
        foreach ($data['ids'] as $position => $id) {
            $class::whereKey($id)->update(['sort' => $position + 1]);
        }

        return $request->expectsJson()
            ? response()->json(['ok' => true])
            : back()->with('success', 'Order saved.');
    }
}
