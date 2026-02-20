<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\OttPlatform;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Profile Page
    |--------------------------------------------------------------------------
    */

public function index()
{
    $user = Auth::user();
    $platform = OttPlatform::where('user_id', $user->id)->first();

    return view('pages.profile', compact('user','platform'));
}

    /*
    |--------------------------------------------------------------------------
    | Update Basic Profile Info
    |--------------------------------------------------------------------------
    */

  public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name'         => 'required|string|max:255',
        'email'        => 'required|email|unique:users,email,' . $user->id,
        'company_name' => 'nullable|string|max:255',
        'mobile'       => 'nullable|string|max:20',
        'country'      => 'nullable|string|max:100',
        'timezone'     => 'nullable|string|max:100',
        'avatar'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    if ($request->hasFile('avatar')) {

        if ($user->avatar && Storage::exists('public/avatars/' . $user->avatar)) {
            Storage::delete('public/avatars/' . $user->avatar);
        }

        $file = $request->file('avatar');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->storeAs('public/avatars', $filename);

        $user->avatar = $filename;
    }

    $user->update([
        'name'         => $request->name,
        'email'        => $request->email,
        'company_name' => $request->company_name,
        'mobile'       => $request->mobile,
        'country'      => $request->country,
        'timezone'     => $request->timezone,
    ]);

    return back()->with('success','Profile updated successfully');
}


    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8|confirmed'
        ]);

        $user = Auth::user();

        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect ❌'
            ]);
        }

        // Prevent same password
        if (Hash::check($request->new_password, $user->password)) {
            return back()->withErrors([
                'new_password' => 'New password cannot be same as old password'
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password changed successfully ');
    }

    /*
    |--------------------------------------------------------------------------
    | Remove Avatar
    |--------------------------------------------------------------------------
    */

    public function removeAvatar()
    {
        $user = Auth::user();

        if ($user->avatar && Storage::exists('public/avatars/' . $user->avatar)) {
            Storage::delete('public/avatars/' . $user->avatar);
        }

        $user->avatar = null;
        $user->save();

        return back()->with('success', 'Profile picture removed');
    }


    public function updatePlatform(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'platform_name'    => 'required|string|max:255',
        'subdomain'        => 'required|string|max:255',
        'custom_domain'    => 'nullable|string|max:255',
        'default_language' => 'required|string|max:100',
        'content_category' => 'required|string|max:100',
    ]);

    $platform = OttPlatform::firstOrCreate(
        ['user_id' => $user->id],
        []
    );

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

    return back()->with('success','OTT Platform Updated Successfully 🚀');
}

}
