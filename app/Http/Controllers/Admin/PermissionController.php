<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\PermissionGroup;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::with('group')->latest()->paginate(15);
        return view('admin.permissions.index', compact('permissions'));
    }

    public function create()
    {
        $groups = PermissionGroup::all();
        return view('admin.permissions.create_edit', compact('groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permissions,name',
            'group_id' => 'required|exists:permission_groups,id'
        ]);

        Permission::create([
            'name' => $request->name,
            'group_id' => $request->group_id
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success','Permission Created');
    }

    public function edit(Permission $permission)
    {
        $groups = PermissionGroup::all();
        return view('admin.permissions.create_edit', compact('permission','groups'));
    }

    public function update(Request $request, Permission $permission)
    {
        $request->validate([
            'name' => 'required',
            'group_id' => 'required'
        ]);

        $permission->update([
            'name' => $request->name,
            'group_id' => $request->group_id
        ]);

        return redirect()->route('admin.permissions.index')
            ->with('success','Permission Updated');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();
        return back()->with('success','Permission Deleted');
    }
}
