<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('roles')->orderBy('id')->get();

        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.departments.form', ['department' => new Department()]);
    }

    public function store(Request $request)
    {
        // IDs are not auto-increment in this table, so the admin enters one.
        $data = $request->validate([
            'id'    => 'required|integer|min:1|unique:departments,id',
            'slug'  => 'required|alpha_dash|max:10|unique:departments,slug',
            'label' => 'required|string|max:100',
        ]);

        Department::create($data);

        return redirect()->route('admin.departments.index')->with('success', 'Department added.');
    }

    public function edit(Department $department)
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'slug'  => ['required', 'alpha_dash', 'max:10', Rule::unique('departments', 'slug')->ignore($department->id)],
            'label' => 'required|string|max:100',
        ]);

        $department->update($data);

        return redirect()->route('admin.departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        // Its roles are removed too (ON DELETE CASCADE).
        $department->delete();

        return back()->with('success', 'Department and its roles deleted.');
    }
}
