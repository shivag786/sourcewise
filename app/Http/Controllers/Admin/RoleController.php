<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    // GET admin/departments/{department}/roles
    public function index(Department $department)
    {
        $roles = $department->roles()->orderBy('name')->get();

        return view('admin.roles.index', compact('department', 'roles'));
    }

    // GET admin/departments/{department}/roles/create
    public function create(Department $department)
    {
        return view('admin.roles.form', ['department' => $department, 'role' => new Role()]);
    }

    // POST admin/departments/{department}/roles
    public function store(Request $request, Department $department)
    {
        $data = $request->validate(['name' => 'required|string|max:100']);

        $department->roles()->create($data);

        return redirect()->route('admin.departments.roles.index', $department)->with('success', 'Role added.');
    }

    // GET admin/roles/{role}/edit
    public function edit(Role $role)
    {
        return view('admin.roles.form', ['department' => $role->department, 'role' => $role]);
    }

    // PUT admin/roles/{role}
    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:100',
            'department_id' => 'required|exists:departments,id', // lets you move a role to another department
        ]);

        $role->update($data);

        return redirect()->route('admin.departments.roles.index', $role->department_id)->with('success', 'Role updated.');
    }

    // DELETE admin/roles/{role}
    public function destroy(Role $role)
    {
        $role->delete();

        return back()->with('success', 'Role deleted.');
    }
}
