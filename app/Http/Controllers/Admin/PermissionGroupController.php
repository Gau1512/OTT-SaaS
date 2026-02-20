<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PermissionGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionGroupController extends Controller
{
    public function index()
    {
        $groups = PermissionGroup::latest()->paginate(10);
        return view('admin.permission-groups.index', compact('groups'));
    }

    public function create()
    {
        return view('admin.permission-groups.create_edit');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:permission_groups,name'
        ]);

        PermissionGroup::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect()->route('admin.permission-groups.index')
            ->with('success','Permission Group Created');
    }

public function edit(PermissionGroup $permission_group)
{
    $group = $permission_group; // rename for blade
    return view('admin.permission-groups.create_edit', compact('group'));
}

   public function update(Request $request, PermissionGroup $permission_group)
{
    $request->validate([
        'name' => 'required'
    ]);

    $permission_group->update([
        'name' => $request->name,
        'slug' => Str::slug($request->name)
    ]);

    return redirect()->route('admin.permission-groups.index')
        ->with('success','Permission Group Updated');
}

    public function destroy(PermissionGroup $permission_group)
    {
        $permission_group->delete();
        return back()->with('success','Permission Group Deleted');
    }
}
