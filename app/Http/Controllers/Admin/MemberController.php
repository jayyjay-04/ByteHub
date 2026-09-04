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

        /*
|--------------------------------------------------------------------------
| Sort
|--------------------------------------------------------------------------
*/

        $sort = $request->input('sort', 'az');

        if ($sort === 'za') {

            $query
                ->orderBy('last_name', 'desc')
                ->orderBy('first_name', 'desc');

        } else {

            $query
                ->orderBy('last_name', 'asc')
                ->orderBy('first_name', 'asc');

        }

        $members = $query
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Dynamic Section Filter Options
        |--------------------------------------------------------------------------
        |
        | Sections are based on existing member profiles.
        | If a year level is selected, only sections belonging
        | to that year level are displayed.
        |
        */

        $sectionQuery = MemberProfile::query()
            ->whereNotNull('section')
            ->where('section', '!=', '');

        if ($request->filled('year_level')) {

            $sectionQuery->where(
                'year_level',
                $request->year_level
            );
        }

        $sections = $sectionQuery
            ->select('section')
            ->distinct()
            ->orderBy('section')
            ->pluck('section');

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
            'sections',
            'totalMembers',
            'activeMembers',
            'pendingMembers',
            'adminMembers'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Archived Members
    |--------------------------------------------------------------------------
    */

    public function archived()
    {
        $this->authorizeArchiveManagement();

        $members = MemberProfile::onlyTrashed()
            ->with('user')
            ->latest()
            ->get();

        return view(
            'admin.members.partials.archived-members-table',
            compact('members')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Restore Member
    |--------------------------------------------------------------------------
    */

    public function restore($id)
    {
        $this->authorizeArchiveManagement();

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

    /*
    |--------------------------------------------------------------------------
    | Permanently Delete Member
    |--------------------------------------------------------------------------
    */

    public function forceDelete($id)
    {
        $this->authorizePermanentDeletion();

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

            'officer_position' => [
                'nullable',
                'in:president,vice_president_internal,secretary,treasurer,pro',
            ],

        ]);

        $member = MemberProfile::with([
            'user',
            'user.payments',
        ])->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | General Member Management Permission
        |--------------------------------------------------------------------------
        */

        $this->authorizeMemberManagement();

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
        | Only Admin Can Assign Officer Positions
        |--------------------------------------------------------------------------
        */

        if (
            auth()->user()->role !== 'admin' &&
            $request->filled('officer_position')
        ) {

            return back()->with(
                'error',
                'Only admins can assign officer positions.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Officer Position Validation
        |--------------------------------------------------------------------------
        |
        | Officer positions can only belong to officer accounts.
        |
        */

        $requestedRole = $request->filled('role')
            ? $request->role
            : $member->user->role;

        if (
            $request->filled('officer_position') &&
            $requestedRole !== 'officer'
        ) {

            return back()->with(
                'error',
                'Officer positions can only be assigned to officer accounts.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status Permission
        |--------------------------------------------------------------------------
        |
        | Only Admin and President can suspend or otherwise perform
        | restricted status management.
        |
        */

        if (
            $request->filled('status') &&
            $request->status === 'suspended' &&
            ! $this->canSuspendMembers()
        ) {

            return back()->with(
                'error',
                'Only admins and the president can suspend members.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Changes To Administrator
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
        | Prevent Suspending Administrator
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

            $newOfficerPosition =
                $member->user->officer_position;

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
            | Update Requested Officer Position
            |--------------------------------------------------------------------------
            */

            if (
                auth()->user()->role === 'admin' &&
                $newRole === 'officer' &&
                $request->filled('officer_position')
            ) {

                $newOfficerPosition =
                    $request->officer_position;

            }

            /*
            |--------------------------------------------------------------------------
            | Remove Officer Position From Non-Officers
            |--------------------------------------------------------------------------
            */

            if ($newRole !== 'officer') {

                $newOfficerPosition = null;

            }

            /*
            |--------------------------------------------------------------------------
            | Officer Accounts Must Have A Position
            |--------------------------------------------------------------------------
            */

            if (
                $newRole === 'officer' &&
                empty($newOfficerPosition)
            ) {

                abort(
                    422,
                    'An officer position is required for officer accounts.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Keep Role And Status Consistent
            |--------------------------------------------------------------------------
            */

            if ($newRole === 'applicant') {

                $newStatus = 'pending';

            }

            if (
                $newRole === 'member' &&
                $newStatus === 'pending'
            ) {

                $newStatus = 'active';

            }

            /*
            |--------------------------------------------------------------------------
            | Update User
            |--------------------------------------------------------------------------
            */

            $member->user->update([

                'role' => $newRole,

                'officer_position' => $newOfficerPosition,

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
    | Archive Member
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $this->authorizeArchiveManagement();

        $member = MemberProfile::with('user')
            ->findOrFail($id);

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
        $this->authorizeSuspendMembers();

        $member = MemberProfile::with('user')
            ->findOrFail($id);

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
        $this->authorizeMemberManagement();

        $member = MemberProfile::with('user')
            ->findOrFail($id);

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
        $this->authorizeMemberManagement();

        $member = MemberProfile::with('user')
            ->findOrFail($id);

        $member->user->update([

            'role' => 'member',

            'status' => 'active',

            'officer_position' => null,

        ]);

        return back()->with(
            'success',
            'Applicant approved successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: General Member Management
    |--------------------------------------------------------------------------
    */

    private function authorizeMemberManagement(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;

        }

        if (
            $user->role === 'officer' &&
            in_array(
                $user->officer_position,
                [
                    'president',
                    'vice_president_internal',
                    'secretary',
                ],
                true
            )
        ) {

            return;

        }

        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Suspend Members
    |--------------------------------------------------------------------------
    */

    private function authorizeSuspendMembers(): void
    {
        $user = auth()->user();

        if ($user->role === 'admin') {

            return;

        }

        if (
            $user->role === 'officer' &&
            $user->officer_position === 'president'
        ) {

            return;

        }

        abort(403);
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Archive Management
    |--------------------------------------------------------------------------
    */

    private function authorizeArchiveManagement(): void
    {
        $this->authorizeSuspendMembers();
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Permanent Deletion
    |--------------------------------------------------------------------------
    */

    private function authorizePermanentDeletion(): void
    {
        if (auth()->user()->role !== 'admin') {

            abort(403);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Authorization: Can Suspend
    |--------------------------------------------------------------------------
    */

    private function canSuspendMembers(): bool
    {
        $user = auth()->user();

        return $user->role === 'admin'
            || (
                $user->role === 'officer' &&
                $user->officer_position === 'president'
            );
    }
}
