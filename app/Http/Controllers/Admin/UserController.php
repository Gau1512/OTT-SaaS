<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\OttPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:users.view')->only('index');
        $this->middleware('permission:users.create')->only(['create','store']);
        $this->middleware('permission:users.update')->only(['edit','update']);
        $this->middleware('permission:users.delete')->only('destroy');
    }

    /*
    |--------------------------------------------------------------------------
    | LIST USERS
    |--------------------------------------------------------------------------
    */
   public function index()
{
    $authUser = auth()->user();

    $users = User::with(['roles','ottPlatforms']) // ← plural
        ->where('created_by', $authUser->id)
        ->latest()
        ->paginate(10);

    return view('admin.users.index', compact('users'));
}

    /*
    |--------------------------------------------------------------------------
    | CREATE FORM
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $type = request('type');
        return view('admin.users.create_edit', [
            'roles'    => $this->getAssignableRoles(),
            'user'     => new User(),
            'platform' => null,
            'type'     => $type
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE USER
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'company_name' => 'required|string|max:255',
            'mobile'       => 'required|string|max:20',
            'country'      => 'required|string|max:100',
            'timezone'     => 'required|string|max:100',
            'role'         => 'required'
        ]);

        $authRole = auth()->user()->getRoleNames()->first();

        if ($request->role === $authRole) {
            return back()->with('error', 'You cannot create a user with the same role as yourself.');
        }

        $user = User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'company_name' => $request->company_name,
            'mobile'       => $request->mobile,
            'country'      => $request->country,
            'timezone'     => $request->timezone,
            'created_by'   => auth()->id(),
        ]);

        $user->assignRole($request->role);

        /*
        |--------------------------------------------------------------------------
        | CREATE OTT PLATFORM IF ROLE = PUBLISHER
        |--------------------------------------------------------------------------
        */
        if ($request->role === 'publisher') {

            $request->validate([
                'platform_name'    => 'required|string|max:255',
                'subdomain'        => 'required|string|max:255',
                'default_language' => 'required|string|max:100',
                'content_category' => 'required|string|max:100',
            ]);

            OttPlatform::create([
                'user_id'          => $user->id,
                'platform_name'    => $request->platform_name,
                'subdomain'        => $request->subdomain,
                'custom_domain'    => $request->custom_domain,
                'web_enabled'      => $request->has('web_enabled'),
                'android_enabled'  => $request->has('android_enabled'),
                'ios_enabled'      => $request->has('ios_enabled'),
                'smart_tv_enabled' => $request->has('smart_tv_enabled'),
                'default_language' => $request->default_language,
                'content_category' => $request->content_category,
            ]);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success','User Created Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT FORM
    |--------------------------------------------------------------------------
    */
    public function edit(User $user)
    {
        $this->protectSuperAdmin($user);
        $this->checkOwnership($user);

         $platform = $user->ottPlatforms()->latest()->first();
        // echo '<pre>'; print_r($platform); echo '</pre>'; // Debugging line

        return view('admin.users.create_edit', [
            'user'     => $user,
            'roles'    => $this->getAssignableRoles(),
            'platform' => $platform
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE USER
    |--------------------------------------------------------------------------
    */
   public function update(Request $request, User $user)
{
    $this->checkOwnership($user);

    $request->validate([
        'name'         => 'required|string|max:255',
        'email'        => 'required|email|unique:users,email,' . $user->id,
        'company_name' => 'required|string|max:255',
        'mobile'       => 'required|string|max:20',
        'country'      => 'required|string|max:100',
        'timezone'     => 'required|string|max:100',
        'role'         => 'required'
    ]);

    $authRole = auth()->user()->getRoleNames()->first();

    // Prevent assigning same role as logged-in user
    if ($request->role === $authRole) {
        return back()->with('error', 'You cannot assign the same role as yourself.');
    }

    // Update basic user info
    $user->update([
        'name'         => $request->name,
        'email'        => $request->email,
        'company_name' => $request->company_name,
        'mobile'       => $request->mobile,
        'country'      => $request->country,
        'timezone'     => $request->timezone,
    ]);

    if ($request->filled('password')) {
        $user->update([
            'password' => Hash::make($request->password)
        ]);
    }

    $user->syncRoles([$request->role]);

    /*
    |--------------------------------------------------------------------------
    | UPDATE / CREATE OTT PLATFORM IF ROLE = PUBLISHER
    |--------------------------------------------------------------------------
    */
    if ($request->role === 'publisher') {

        // Get latest platform (multi-tenant safe)
        $platform = $user->ottPlatforms()->latest()->first();

        $request->validate([
            'platform_name'    => 'required|string|max:255',
            'subdomain'        => 'required|string|max:255|unique:ott_platforms,subdomain,' . ($platform->id ?? 'NULL'),
            'default_language' => 'required|string|max:100',
              'content_category' => 'required|array',
                 'content_category.*' => 'string',
        ]);

        if ($platform) {

            // Update existing platform
            $platform->update([
                'platform_name'    => $request->platform_name,
                'subdomain'        => $request->subdomain,
                'custom_domain'    => $request->custom_domain,
                'web_enabled'      => $request->has('web_enabled'),
                'android_enabled'  => $request->has('android_enabled'),
                'ios_enabled'      => $request->has('ios_enabled'),
                'smart_tv_enabled' => $request->has('smart_tv_enabled'),
                'default_language' => $request->default_language,
                'content_category' => $request->content_category,
            ]);

        } else {

            // Create new platform if none exists
            \App\Models\OttPlatform::create([
                'user_id'          => $user->id,
                'platform_name'    => $request->platform_name,
                'subdomain'        => $request->subdomain,
                'custom_domain'    => $request->custom_domain,
                'web_enabled'      => $request->has('web_enabled'),
                'android_enabled'  => $request->has('android_enabled'),
                'ios_enabled'      => $request->has('ios_enabled'),
                'smart_tv_enabled' => $request->has('smart_tv_enabled'),
                'default_language' => $request->default_language,
                'content_category' => $request->content_category,
            ]);
        }
    }

    return redirect()
        ->route('admin.users.index')
        ->with('success','User Updated Successfully');
}

    /*
    |--------------------------------------------------------------------------
    | DELETE USER
    |--------------------------------------------------------------------------
    */
    public function destroy(User $user)
    {
        $this->checkOwnership($user);

        if (auth()->id() === $user->id) {
            return back()->with('error','You cannot delete yourself.');
        }

        $this->protectSuperAdmin($user);

        $user->delete();

        return back()->with('success','User Deleted Successfully');
    }

    /*
    |--------------------------------------------------------------------------
    | PROTECT SUPERADMIN
    |--------------------------------------------------------------------------
    */
    private function protectSuperAdmin(User $user)
    {
        if (
            $user->hasRole('superadmin') &&
            !auth()->user()->hasRole('superadmin')
        ) {
            abort(403, 'You cannot modify Superadmin.');
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ASSIGNABLE ROLES
    |--------------------------------------------------------------------------
    */
private function getAssignableRoles()
{
    $authUser = auth()->user();

    // Superadmin can create admin/editor only (publisher has separate form)
    if ($authUser->hasRole('superadmin')) {
        return Role::whereNotIn('name', ['superadmin', 'publisher'])->get();
    }

    // Publisher can create admin/editor only
    if ($authUser->hasRole('publisher')) {
        return Role::whereNotIn('name', ['superadmin', 'publisher'])->get();
    }

    // Admin can create editor only
    if ($authUser->hasRole('admin')) {
        return Role::where('name', 'editor')->get();
    }

    return collect();
}

    /*
    |--------------------------------------------------------------------------
    | CHECK OWNERSHIP
    |--------------------------------------------------------------------------
    */
    private function checkOwnership(User $user)
    {
        $authUser = auth()->user();

        if (
            !$authUser->hasRole('superadmin') &&
            $user->created_by !== $authUser->id
        ) {
            abort(403, 'Unauthorized access.');
        }
    }
}
