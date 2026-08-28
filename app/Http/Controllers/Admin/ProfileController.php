<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Account Settings
    |--------------------------------------------------------------------------
    */

    public function accountSettings()
    {
        $user = auth()->user();

        $adminProfile = $user->adminProfile;

        if (! $adminProfile) {
            $adminProfile = $user->adminProfile()->create([
                'first_name' => '',
                'middle_name' => null,
                'last_name' => '',
                'mobile_number' => null,
                'facebook_link' => null,
            ]);
        }

        return view('admin.profile-settings.account-settings', [
            'user' => $user,
            'profile' => $adminProfile,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Update Personal Information
    |--------------------------------------------------------------------------
    */

    public function updatePersonal(Request $request)
    {
        $request->validate([
            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'username' => [
                'required',
                'string',
                'min:4',
                'max:30',
                'unique:users,username,'.auth()->id(),
            ],

            'mobile_number' => [
                'nullable',
                'regex:/^09\d{9}$/',
            ],

            'facebook_link' => [
                'nullable',
                'url',
                'starts_with:https://',
            ],
        ]);

        $user = auth()->user();

        $profile = $user->adminProfile;

        if (! $profile) {
            $profile = $user->adminProfile()->create([
                'first_name' => '',
                'middle_name' => null,
                'last_name' => '',
                'mobile_number' => null,
                'facebook_link' => null,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Split Full Name
        |--------------------------------------------------------------------------
        */

        $parts = preg_split(
            '/\s+/',
            trim($request->full_name),
            3
        );

        $profile->first_name = $parts[0] ?? '';
        $profile->middle_name = $parts[1] ?? null;
        $profile->last_name = $parts[2] ?? ($parts[1] ?? '');

        /*
        |--------------------------------------------------------------------------
        | Update Admin Information
        |--------------------------------------------------------------------------
        */

        $profile->mobile_number = $request->mobile_number;
        $profile->facebook_link = $request->facebook_link;

        $profile->save();

        /*
        |--------------------------------------------------------------------------
        | Update Username
        |--------------------------------------------------------------------------
        */

        $user->username = $request->username;
        $user->save();

        return back()->with(
            'success',
            'Personal information updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => [
                'required',
            ],

            'new_password' => [
                'required',
                'confirmed',
                'min:8',
                'regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&^#()_\-+=])[A-Za-z\d@$!%*?&^#()_\-+=]{8,}$/',
            ],
        ]);

        $user = auth()->user();

        if (! Hash::check(
            $request->current_password,
            $user->password
        )) {

            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        $user->update([
            'password' => Hash::make(
                $request->new_password
            ),
        ]);

        return back()->with(
            'success',
            'Password updated successfully.'
        );
    }
}
