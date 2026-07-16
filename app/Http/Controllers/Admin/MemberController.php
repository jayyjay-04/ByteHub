<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Members List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = MemberProfile::with([
            'user',
            'emergencyContact',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('student_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {

                        $user->where(
                            'email',
                            'like',
                            "%{$search}%"
                        );

                    });

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Filters
        |--------------------------------------------------------------------------
        */

        if ($request->filled('year_level')) {

            $query->where(
                'year_level',
                $request->year_level
            );

        }

        if ($request->filled('section')) {

            $query->where(
                'section',
                $request->section
            );

        }

        if ($request->filled('status')) {

            $query->whereHas('user', function ($q) use ($request) {

                $q->where(
                    'status',
                    $request->status
                );

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Role Filter
        |--------------------------------------------------------------------------
        */

        if ($request->filled('role')) {

            $query->whereHas('user', function ($q) use ($request) {

                $q->where(
                    'role',
                    $request->role
                );

            });

        }

        $members = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Stats
        |--------------------------------------------------------------------------
        */

        $totalMembers = MemberProfile::count();

        $activeMembers = MemberProfile::whereHas(
            'user',
            fn ($q) => $q->where('status', 'active')
        )->count();

        $pendingMembers = MemberProfile::whereHas(
            'user',
            fn ($q) => $q->where('status', 'pending')
        )->count();

        $adminMembers = MemberProfile::whereHas(
            'user',
            fn ($q) => $q->where('role', 'admin')
        )->count();

        return view('admin.members.index', compact(
            'members',
            'totalMembers',
            'activeMembers',
            'pendingMembers',
            'adminMembers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Member
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'mobile_number' => 'required|regex:/^09[0-9]{9}$/',
            'facebook_link' => 'nullable|url',
            'course' => 'required|string|max:255',
            'year_level' => 'required|string|max:255',
            'section' => 'required|string|max:255',
            'status' => 'required|in:active,pending,suspended,expired',
            'role' => 'nullable|in:admin,officer,member,applicant',

        ]);

        $member = MemberProfile::with([
            'user',
            'user.payment',
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Officer Restriction
        |--------------------------------------------------------------------------
        */

        if ($this->officerRestricted($member)) {

            return back()->with(
                'error',
                'You are not allowed to edit this account.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Only Admin Can Change Roles
        |--------------------------------------------------------------------------
        */

        if (
            auth()->user()->role !== 'admin' &&
            $request->filled('role')
        ) {

            return back()->with(
                'error',
                'Only admins can modify account roles.'
            );
        }

        DB::transaction(function () use ($request, $member) {

            /*
            |--------------------------------------------------------------------------
            | Update Profile
            |--------------------------------------------------------------------------
            */

            $member->update([

                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
                'mobile_number' => $request->mobile_number,
                'facebook_link' => $request->facebook_link,
                'course' => $request->course,
                'year_level' => $request->year_level,
                'section' => $request->section,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Sync Role Based On Status
            |--------------------------------------------------------------------------
            */

            $newRole = $member->user->role;
            $paymentStatus = 'pending';

            if ($request->status === 'active') {

                if (
                    auth()->user()->role === 'admin' &&
                    $request->filled('role')
                ) {

                    $newRole = $request->role;

                }

                $paymentStatus = 'approved';

            } else {

                $newRole = 'applicant';

                if (
                    $request->status === 'pending'
                ) {

                    $paymentStatus = 'pending';

                } else {

                    $paymentStatus = 'rejected';

                }

            }

            /*
            |--------------------------------------------------------------------------
            | Update User Table
            |--------------------------------------------------------------------------
            */

            $member->user->update([

                'status' => $request->status,

                'role' => $newRole,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Sync Payment Table
            |--------------------------------------------------------------------------
            */

            if ($member->user->payment) {

                $member->user->payment->update([

                    'payment_status' => $paymentStatus,

                ]);

            }

        });

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'Member updated successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Member
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $member = MemberProfile::with([
            'user',
            'emergencyContact',
            'user.payment',
        ])->findOrFail($id);

        if ($this->officerRestricted($member)) {

            return back()->with(
                'error',
                'You cannot delete this account.'
            );

        }

        if ($member->user->id === auth()->id()) {

            return back()->with(
                'error',
                'You cannot delete your own account.'
            );

        }

        if ($member->user->role === 'admin') {

            return back()->with(
                'error',
                'Admin accounts cannot be deleted.'
            );

        }

        DB::transaction(function () use ($member) {

            if ($member->emergencyContact) {

                $member->emergencyContact->delete();

            }

            if ($member->user->payment) {

                $member->user->payment->delete();

            }

            $member->delete();
            $member->user->delete();

        });

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'User deleted successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Suspend Member
    |--------------------------------------------------------------------------
    */

    public function suspend($id)
    {
        $member = MemberProfile::with('user')->findOrFail($id);

        if ($this->officerRestricted($member)) {

            return back()->with(
                'error',
                'You cannot modify this account.'
            );

        }

        if ($member->user->id === auth()->id()) {

            return back()->with(
                'error',
                'You cannot suspend your own account.'
            );

        }

        $member->user->update([

            'status' => 'suspended',

        ]);

        return back()->with(
            'success',
            'Account suspended successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Activate Member
    |--------------------------------------------------------------------------
    */

    public function activate($id)
    {
        $member = MemberProfile::with('user')->findOrFail($id);

        if ($this->officerRestricted($member)) {

            return back()->with(
                'error',
                'You cannot modify this account.'
            );

        }

        if ($member->user->id === auth()->id()) {

            return back()->with(
                'error',
                'You cannot modify your own account.'
            );

        }

        $member->user->update([

            'status' => 'active',

        ]);

        return back()->with(
            'success',
            'Account activated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Approve Applicant
    |--------------------------------------------------------------------------
    */

    public function approve($id)
    {
        $member = MemberProfile::with('user')->findOrFail($id);

        if ($this->officerRestricted($member)) {

            return back()->with(
                'error',
                'You cannot modify this account.'
            );

        }

        $member->user->update([

            'role' => 'member',
            'status' => 'active',

        ]);

        return back()->with(
            'success',
            'Applicant approved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Officer Restriction Check
    |--------------------------------------------------------------------------
    */

    private function officerRestricted($member)
    {
        if (auth()->user()->role !== 'officer') {

            return false;

        }

        return in_array(
            $member->user->role,
            [
                'admin',
                'officer',
            ]
        );
    }
}
