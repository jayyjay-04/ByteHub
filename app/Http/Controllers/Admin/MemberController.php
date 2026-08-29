<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MemberProfile;
use App\Models\User;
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
    | Archive Member
    |--------------------------------------------------------------------------
    */

    public function archived()
    {
        $members = MemberProfile::onlyTrashed()
            ->with('user')
            ->latest()
            ->get();

        return view(
            'admin.members.partials.archived-members-table',
            compact('members')
        );
    }

    public function restore($id)
    {
        $member = MemberProfile::onlyTrashed()
            ->withTrashed()
            ->with('user')
            ->findOrFail($id);

        DB::transaction(function () use ($member) {

            $member->restore();

            $member->user->restore();

        });

        return back()->with(
            'success',
            'Member restored successfully.'
        );
    }

    public function forceDelete($id)
    {
        $member = MemberProfile::onlyTrashed()
            ->with([
                'user',
                'user.payments',
            ])
            ->findOrFail($id);

        DB::transaction(function () use ($member) {

            if ($member->emergencyContact) {

                $member->emergencyContact->forceDelete();

            }

            $member->user->forceDelete();

            $member->forceDelete();

        });

        return back()->with(
            'success',
            'Member permanently deleted.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Member
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([

            'status' => 'nullable|in:active,pending,suspended,inactive',

            'role' => 'nullable|in:admin,officer,member,applicant',

        ]);

        $member = MemberProfile::with([
            'user',
            'user.payments',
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

        /*
        |--------------------------------------------------------------------------
        | Prevent Changes To The Only Administrator
        |--------------------------------------------------------------------------
        */

        if (
            $member->user->role === 'admin' &&
            $request->filled('role') &&
            $request->role !== 'admin'
        ) {

            return back()->with(
                'error',
                'The administrator account cannot be changed to another role.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Suspending The Only Administrator
        |--------------------------------------------------------------------------
        */

        if (
            $member->user->role === 'admin' &&
            $request->filled('status') &&
            $request->status === 'suspended'
        ) {

            return back()->with(
                'error',
                'The administrator account cannot be suspended.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Creating A Second Administrator
        |--------------------------------------------------------------------------
        */

        if (
            auth()->user()->role === 'admin' &&
            $request->filled('role') &&
            $request->role === 'admin' &&
            $member->user->role !== 'admin' &&
            User::where('role', 'admin')->exists()
        ) {

            return back()->with(
                'error',
                'Only one administrator account is allowed in the system.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Update Member
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($request, $member) {

            $newRole = $member->user->role;

            $newStatus = $member->user->status;

            /*
            |--------------------------------------------------------------------------
            | Update Requested Status
            |--------------------------------------------------------------------------
            */

            if ($request->filled('status')) {

                $newStatus = $request->status;

            }

            /*
            |--------------------------------------------------------------------------
            | Update Requested Role
            |--------------------------------------------------------------------------
            */

            if (
                auth()->user()->role === 'admin' &&
                $request->filled('role')
            ) {

                $newRole = $request->role;

            }

            /*
            |--------------------------------------------------------------------------
            | Keep Role And Status Consistent
            |--------------------------------------------------------------------------
            */

            if ($newRole === 'applicant') {

                $newStatus = 'pending';

            }

            if ($newRole === 'member' && $newStatus === 'pending') {

                $newStatus = 'active';

            }

            /*
            |--------------------------------------------------------------------------
            | Update User Table
            |--------------------------------------------------------------------------
            */

            $member->user->update([

                'role' => $newRole,

                'status' => $newStatus,

            ]);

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
        $member = MemberProfile::with('user')->findOrFail($id);

        if ($this->officerRestricted($member)) {

            return back()->with(
                'error',
                'You cannot archive this account.'
            );

        }

        if ($member->user->id === auth()->id()) {

            return back()->with(
                'error',
                'You cannot archive your own account.'
            );

        }

        if ($member->user->role === 'admin') {

            return back()->with(
                'error',
                'Admin accounts cannot be archived.'
            );

        }

        DB::transaction(function () use ($member) {

            $member->delete();

            $member->user->delete();

        });

        return redirect()
            ->route('admin.members.index')
            ->with(
                'success',
                'Member archived successfully.'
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

        if ($member->user->role === 'admin') {

            return back()->with(
                'error',
                'The administrator account cannot be suspended.'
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
