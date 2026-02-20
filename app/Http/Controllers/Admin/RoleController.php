<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:roles.view')->only('index');
        $this->middleware('permission:roles.create')->only(['create','store']);
        $this->middleware('permission:roles.update')->only(['edit','update']);
        $this->middleware('permission:roles.delete')->only('destroy');
    }

    public function index()
    {
        $roles = Role::with('permissions')->paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();

        return view('admin.roles.create_edit', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        $role = Role::create([
            'name' => $request->name,
        ]);

        if ($request->permissions) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('admin.roles.index')
            ->with('success','Role Created Successfully');
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.roles.create_edit',
            compact('role','permissions','rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        if($role->name === 'superadmin'){
            return back()->with('error','Superadmin role cannot be modified');
        }

        $request->validate([
            'name' => 'required',
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        $role->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.roles.index')
            ->with('success','Role Updated Successfully');
    }

    public function destroy(Role $role)
    {
        if($role->name === 'superadmin'){
            abort(403);
        }

        $role->delete();

        return back()->with('success','Role Deleted');
    }
}
