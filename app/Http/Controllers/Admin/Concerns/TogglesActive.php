<?php

namespace App\Http\Controllers\Admin\Concerns;

/**
 * Flips is_active on/off.
 * The controller must set: protected string $model = SomeModel::class;
 */
trait TogglesActive
{
    public function toggle($id)
    {
        $class = $this->model;
        $item = $class::findOrFail($id);
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('success', $item->is_active ? 'Shown on site.' : 'Hidden from site.');
    }
}
