<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function myProfile()
    {
        $user = auth()->user();
        if (! $user->memberProfile) {
            $user->memberProfile()->create([
                'first_name' => 'Rovic',
                'middle_name' => '',
                'last_name' => 'Lolong',
                'course' => 'BS Information Technology',
                'year_level' => '3rd Year',
                'mobile_number' => '09123456789',
                'membership_id' => 'CS-'.rand(1000, 9999),
                'address' => 'San Jose del Monte, Bulacan',
                'gender' => 'Male',
                'date_of_birth' => '2002-02-10',
            ]);
        }
        if (! $user->emergencyContact) {
            $user->emergencyContact()->create([
                'guardian_name' => 'Maria Lolong',
                'relationship' => 'Mother',
                'contact_number' => '09123456789',
                'province' => 'Bulacan',
                'city' => 'San Jose del Monte',
                'barangay' => 'Graceville',
                'street_address' => 'Sample Street',
            ]);
        }
        $user->load(['memberProfile', 'emergencyContact']);

        return view('member.profile.index', [
            'user' => $user,
            'profile' => $user->memberProfile,
            'emergency' => $user->emergencyContact,
        ]);
    }

    public function accountSettings()
    {
        $user = auth()->user()->load(['memberProfile', 'emergencyContact']);

        return view('member.profile-settings.account-settings', [
            'user' => $user,
            'profile' => $user->memberProfile,
            'emergency' => $user->emergencyContact,
        ]);
    }

    public function updatePersonal(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:4',
                'max:30',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'mobile_number' => 'required|regex:/^09\d{9}$/',
            'address' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female',
        ], [
            'username.unique' => 'Username already exists.',
        ]);

        $profile = $user->memberProfile;

        if (! $profile) {
            return back()->withErrors([
                'profile' => 'Member profile not found.',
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

        $profile->first_name =
            $parts[0] ?? $profile->first_name;

        $profile->middle_name =
            $parts[1] ?? '';

        $profile->last_name =
            $parts[2] ?? $profile->last_name;

        /*
        |--------------------------------------------------------------------------
        | Update Personal Information
        |--------------------------------------------------------------------------
        */

        $profile->mobile_number =
            $request->mobile_number;

        $profile->address =
            $request->address;

        $profile->date_of_birth =
            $request->date_of_birth;

        $profile->gender =
            $request->gender;

        $profile->save();

        /*
        |--------------------------------------------------------------------------
        | Update Username
        |--------------------------------------------------------------------------
        */

        $user->username =
            $request->username;

        $user->save();

        /*
        |--------------------------------------------------------------------------
        | Return
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Personal information updated successfully.'
        );
    }

    public function updateEmergency(Request $request)
    {
        $request->validate([
            'guardian_name' => 'required|string|max:255',
            'relationship' => 'required|string|max:255',
            'contact_number' => 'required|regex:/^09\d{9}$/',
            'province' => 'required|string|max:100',
            'city' => 'required|string|max:100',
            'barangay' => 'required|string|max:100',
            'street_address' => 'required|string|max:255',
        ]);

        auth()->user()->emergencyContact()->updateOrCreate(
            [
                'user_id' => auth()->id(),
            ],
            [
                'guardian_name' => $request->guardian_name,
                'relationship' => $request->relationship,
                'contact_number' => $request->contact_number,
                'province' => $request->province,
                'city' => $request->city,
                'barangay' => $request->barangay,
                'street_address' => $request->street_address,
            ]
        );

        return back()->with('success', 'Emergency contact updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);
        if (! Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Current password incorrect']);
        }
        auth()->user()->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password updated');
    }

    public function downloadQr(): StreamedResponse
    {
        $profile = auth()->user()->memberProfile;

        abort_unless(
            $profile &&
            $profile->qr_code_path,
            404
        );

        return Storage::disk(config('filesystems.default'))->download(
            $profile->qr_code_path,
            'Member_QR_Code_'.$profile->student_number.'.png'
        );
    }
}
