<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\MemberProfile;
use App\Models\MembershipHistory;
use App\Models\User;
use App\Services\AuditTrailService;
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

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where(

                    'first_name',

                    'like',

                    "%{$search}%"

                )

                    ->orWhere(

                        'last_name',

                        'like',

                        "%{$search}%"

                    )

                    ->orWhere(

                        'student_number',

                        'like',

                        "%{$search}%"

                    )

                    ->orWhereHas(

                        'user',

                        function ($user) use ($search) {

                            $user->where(

                                'email',

                                'like',

                                "%{$search}%"

                            );

                        }

                    )

                    ->orWhereRaw(

                        "CONCAT(first_name, ' ', last_name) LIKE ?",

                        ["%{$search}%"]

                    )

                    ->orWhereRaw(

                        "CONCAT(last_name, ' ', first_name) LIKE ?",

                        ["%{$search}%"]

                    );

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

            $query->whereHas(

                'user',

                function ($q) use ($request) {

                    $q->where(

                        'status',

                        $request->status

                    );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Role Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('role')) {

            $query->whereHas(

                'user',

                function ($q) use ($request) {

                    $q->where(

                        'role',

                        $request->role

                    );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Sort

        |--------------------------------------------------------------------------

        */

        $sort = $request->input(

            'sort',

            'az'

        );

        $roleOrder = "

            CASE

                WHEN users.role = 'admin' THEN 1



                WHEN users.role = 'officer'

                    AND users.officer_position = 'president'

                    THEN 2



                WHEN users.role = 'officer'

                    AND users.officer_position = 'vice_president_internal'

                    THEN 3



                WHEN users.role = 'officer'

                    AND users.officer_position = 'secretary'

                    THEN 4



                WHEN users.role = 'officer'

                    AND users.officer_position = 'treasurer'

                    THEN 5



                WHEN users.role = 'officer'

                    AND users.officer_position = 'pro'

                    THEN 6



                WHEN users.role = 'member'

                    THEN 7



                WHEN users.role = 'applicant'

                    THEN 8



                ELSE 9

            END

        ";

        $query->join(

            'users',

            'member_profiles.user_id',

            '=',

            'users.id'

        )

            ->select(

                'member_profiles.\*'

            )

            ->orderByRaw(

                $roleOrder

            );

        if ($sort === 'oldest') {

            $query->orderBy(

                'member_profiles.created_at',

                'asc'

            );

        } elseif ($sort === 'newest') {

            $query->orderBy(

                'member_profiles.created_at',

                'desc'

            );

        } elseif ($sort === 'za') {

            $query

                ->orderBy(

                    'member_profiles.last_name',

                    'desc'

                )

                ->orderBy(

                    'member_profiles.first_name',

                    'desc'

                );

        } else {

            $query

                ->orderBy(

                    'member_profiles.last_name',

                    'asc'

                )

                ->orderBy(

                    'member_profiles.first_name',

                    'asc'

                );

        }

        $members = $query

            ->paginate(10)

            ->withQueryString();

        /*

        |--------------------------------------------------------------------------

        | Dynamic Section Filter Options

        |--------------------------------------------------------------------------

        */

        $sectionQuery = MemberProfile::query()

            ->whereNotNull('section')

            ->where(

                'section',

                '!=',

                ''

            );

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

        $totalMembers =

            MemberProfile::count();

        $activeMembers =

            MemberProfile::whereHas(

                'user',

                fn ($q) => $q->where(

                    'status',

                    'active'

                )

            )->count();

        $pendingMembers =

            MemberProfile::whereHas(

                'user',

                fn ($q) => $q->where(

                    'status',

                    'pending'

                )

            )->count();

        $adminMembers =

            MemberProfile::whereHas(

                'user',

                fn ($q) => $q->where(

                    'role',

                    'admin'

                )

            )->count();

        /*
        |--------------------------------------------------------------------------
        | Current Officer Position Holders
        |--------------------------------------------------------------------------
        |
        | Used by the edit-member modal so the UI can detect whether the
        | selected officer position is already occupied.
        |
        */

        $officerPositionHolders = User::query()
            ->where('role', 'officer')
            ->whereNotNull('officer_position')
            ->with('memberProfile')
            ->get()
            ->mapWithKeys(function ($user) {
                $profile = $user->memberProfile;

                return [
                    $user->officer_position => [
                        'user_id' => $user->id,
                        'member_profile_id' => $profile?->id,
                        'name' => $profile
                            ? trim($profile->first_name.' '.$profile->last_name)
                            : $user->email,
                    ],
                ];
            });

        return view(

            'admin.members.index',

            compact(

                'members',

                'sections',

                'totalMembers',

                'activeMembers',

                'pendingMembers',

                'adminMembers',

                'officerPositionHolders'

            )

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Authorization: Archived Member Viewing

    |--------------------------------------------------------------------------

    */

    private function authorizeArchivedMemberViewing(): void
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

    | Archived Members

    |--------------------------------------------------------------------------

    */

    /*

    |--------------------------------------------------------------------------

    | Membership History Archive

    |--------------------------------------------------------------------------

    |

    | Historical membership records grouped by academic year and semester.

    | This is separate from soft-deleted member accounts.

    |

    */

    public function membershipArchive(Request $request)
    {

        $this->authorizeArchivedMemberViewing();

        $periods = AcademicPeriod::query()

            ->orderByDesc('academic_year')

            ->orderByRaw("

            CASE

                WHEN semester = '2nd Semester' THEN 1

                WHEN semester = '1st Semester' THEN 2

                WHEN semester = 'Summer' THEN 3

                ELSE 4

            END

        ")

            ->get();

        /*

        |--------------------------------------------------------------------------

        | Selected Academic Period

        |--------------------------------------------------------------------------

        */

        $selectedPeriod = null;

        if ($request->filled('academic_period_id')) {

            $selectedPeriod = AcademicPeriod::find(

                $request->academic_period_id

            );

        }

        if (! $selectedPeriod) {

            $selectedPeriod = AcademicPeriod::where(

                'is_active',

                true

            )->first();

        }

        /*

        |--------------------------------------------------------------------------

        | Archive Query

        |--------------------------------------------------------------------------

        */

        $query = MembershipHistory::query()

            ->with([

                'academicPeriod',

                'user',

            ]);

        if ($selectedPeriod) {

            $query->where(

                'academic_period_id',

                $selectedPeriod->id

            );

        } else {

            /*

            |--------------------------------------------------------------------------

            | No Period Configured Yet

            |--------------------------------------------------------------------------

            */

            $query->whereRaw('1 = 0');

        }

        /*

        |--------------------------------------------------------------------------

        | Search

        |--------------------------------------------------------------------------

        */

        if ($request->filled('search')) {

            $search = trim(

                $request->search

            );

            $query->where(

                function ($q) use ($search) {

                    $q->where(

                        'student_number',

                        'like',

                        "%{$search}%"

                    )

                        ->orWhere(

                            'membership_id',

                            'like',

                            "%{$search}%"

                        )

                        ->orWhere(

                            'first_name',

                            'like',

                            "%{$search}%"

                        )

                        ->orWhere(

                            'middle_name',

                            'like',

                            "%{$search}%"

                        )

                        ->orWhere(

                            'last_name',

                            'like',

                            "%{$search}%"

                        )

                        ->orWhereRaw(

                            "CONCAT(first_name, ' ', last_name) LIKE ?",

                            ["%{$search}%"]

                        )

                        ->orWhereRaw(

                            "CONCAT(last_name, ' ', first_name) LIKE ?",

                            ["%{$search}%"]

                        );

                }

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Year Level Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('year_level')) {

            $query->where(

                'year_level',

                $request->year_level

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Section Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('section')) {

            $query->where(

                'section',

                $request->section

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Role Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('role')) {

            $query->where(

                'role',

                $request->role

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Status Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('status')) {

            $query->where(

                'status',

                $request->status

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Sort

        |--------------------------------------------------------------------------

        */

        $sort = $request->input(

            'sort',

            'az'

        );

        if ($sort === 'za') {

            $query

                ->orderBy(

                    'last_name',

                    'desc'

                )

                ->orderBy(

                    'first_name',

                    'desc'

                );

        } elseif ($sort === 'newest') {

            $query->orderBy(

                'created_at',

                'desc'

            );

        } elseif ($sort === 'oldest') {

            $query->orderBy(

                'created_at',

                'asc'

            );

        } else {

            $query

                ->orderBy(

                    'last_name',

                    'asc'

                )

                ->orderBy(

                    'first_name',

                    'asc'

                );

        }

        $members = $query

            ->paginate(15)

            ->withQueryString();

        /*

        |--------------------------------------------------------------------------

        | Section Filter Options

        |--------------------------------------------------------------------------

        */

        $sections = collect();

        if ($selectedPeriod) {

            $sectionQuery = MembershipHistory::where(

                'academic_period_id',

                $selectedPeriod->id

            )

                ->whereNotNull('section')

                ->where(

                    'section',

                    '!=',

                    ''

                );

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

        }

        /*

        |--------------------------------------------------------------------------

        | Statistics

        |--------------------------------------------------------------------------

        */

        $totalMembers = 0;

        $activeMembers = 0;

        $officers = 0;

        $regularMembers = 0;

        if ($selectedPeriod) {

            $statsQuery = MembershipHistory::where(

                'academic_period_id',

                $selectedPeriod->id

            );

            $totalMembers = (

                clone $statsQuery

            )->count();

            $activeMembers = (

                clone $statsQuery

            )

                ->where(

                    'status',

                    'active'

                )

                ->count();

            $officers = (

                clone $statsQuery

            )

                ->where(

                    'role',

                    'officer'

                )

                ->count();

            $regularMembers = (

                clone $statsQuery

            )

                ->where(

                    'role',

                    'member'

                )

                ->count();

        }

        return view(

            'admin.members.membership-archive',

            compact(

                'periods',

                'selectedPeriod',

                'members',

                'sections',

                'totalMembers',

                'activeMembers',

                'officers',

                'regularMembers'

            )

        );

    }

    public function archived()
    {

        $this->authorizeArchivedMemberViewing();

        $members = MemberProfile::onlyTrashed()

            ->with('user')

            ->orderBy(

                'deleted_at',

                'desc'

            )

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

        $this->authorizeRestoreMembers();

        $member = MemberProfile::onlyTrashed()

            ->withTrashed()

            ->with('user')

            ->findOrFail($id);

        $memberName =

            trim(

                $member->first_name.' '.

                $member->last_name

            );

        DB::transaction(

            function () use ($member) {

                $member->restore();

                $member->user->restore();

            }

        );

        /*

        |--------------------------------------------------------------------------

        | Audit Trail

        |--------------------------------------------------------------------------

        */

        AuditTrailService::log(

            'Restored member: '.$memberName

        );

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

        $memberName =

            trim(

                $member->first_name.' '.

                $member->last_name

            );

        DB::transaction(

            function () use ($member) {

                if ($member->emergencyContact) {

                    $member

                        ->emergencyContact

                        ->forceDelete();

                }

                $member

                    ->user

                    ->forceDelete();

                $member

                    ->forceDelete();

            }

        );

        /*

        |--------------------------------------------------------------------------

        | Audit Trail

        |--------------------------------------------------------------------------

        */

        AuditTrailService::log(

            'Permanently deleted member: '.$memberName

        );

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

    public function update(
        Request $request,
        $id
    ) {
        $request->validate([
            'status' => 'nullable|in:active,pending,suspended,inactive',
            'role' => 'nullable|in:admin,officer,member,applicant',
            'officer_position' => [
                'nullable',
                'in:president,vice_president_internal,secretary,treasurer,pro',
            ],
            'transfer_position' => [
                'nullable',
                'boolean',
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
        | Determine New Values
        |--------------------------------------------------------------------------
        */

        $newRole = $member->user->role;
        $newStatus = $member->user->status;
        $newOfficerPosition = $member->user->officer_position;

        if ($request->filled('status')) {
            $newStatus = $request->status;
        }

        if (
            auth()->user()->role === 'admin' &&
            $request->filled('role')
        ) {
            $newRole = $request->role;
        }

        if (
            auth()->user()->role === 'admin' &&
            $newRole === 'officer' &&
            $request->filled('officer_position')
        ) {
            $newOfficerPosition = $request->officer_position;
        }

        /*
        |--------------------------------------------------------------------------
        | Officer Position Validation
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('officer_position') &&
            $newRole !== 'officer'
        ) {
            return back()->with(
                'error',
                'Officer positions can only be assigned to officer accounts.'
            );
        }

        if (
            $newRole === 'officer' &&
            empty($newOfficerPosition)
        ) {
            return back()->with(
                'error',
                'No officer position chosen.'
            );
        }

        if ($newRole !== 'officer') {
            $newOfficerPosition = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Status Permission
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('status') &&
            $request->status === 'suspended' &&
            ! $this->canSuspendMembers()
        ) {
            return back()->with(
                'error',
                'Only admins, the president, VP Internal, and secretary can suspend members.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Administrator Protection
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
        | Keep Role And Status Consistent
        |--------------------------------------------------------------------------
        */

        if ($newRole === 'applicant') {
            $newStatus = 'pending';
        }

        if (
            in_array($newRole, ['member', 'officer'], true) &&
            $newStatus === 'pending'
        ) {
            $newStatus = 'active';
        }

        /*
        |--------------------------------------------------------------------------
        | Position Transfer Detection
        |--------------------------------------------------------------------------
        */

        $positionHolder = null;

        if (
            $newRole === 'officer' &&
            ! empty($newOfficerPosition)
        ) {
            $positionHolder = User::where('role', 'officer')
                ->where('officer_position', $newOfficerPosition)
                ->where('id', '!=', $member->user->id)
                ->with('memberProfile')
                ->first();

            if (
                $positionHolder &&
                ! $request->boolean('transfer_position')
            ) {
                $positionName = match ($newOfficerPosition) {
                    'president' => 'President',
                    'vice_president_internal' => 'Vice President Internal',
                    'secretary' => 'Secretary',
                    'treasurer' => 'Treasurer',
                    'pro' => 'PRO',
                    default => 'This officer position',
                };

                return back()->with(
                    'error',
                    "{$positionName} is currently occupied. Use Transfer Position to transfer the position."
                );
            }
        }

        $newOfficerName = trim(
            $member->first_name.' '.$member->last_name
        );

        $previousOfficerName = null;

        if (
            $positionHolder &&
            $positionHolder->memberProfile
        ) {
            $previousOfficerName = trim(
                $positionHolder->memberProfile->first_name.' '.
                $positionHolder->memberProfile->last_name
            );
        }

        $positionName = match ($newOfficerPosition) {
            'president' => 'President',
            'vice_president_internal' => 'Vice President Internal',
            'secretary' => 'Secretary',
            'treasurer' => 'Treasurer',
            'pro' => 'PRO',
            default => null,
        };

        /*
        |--------------------------------------------------------------------------
        | Update Member / Transfer Position
        |--------------------------------------------------------------------------
        */

        DB::transaction(
            function () use (
                $member,
                $newRole,
                $newStatus,
                $newOfficerPosition,
                $positionHolder
            ) {
                if ($positionHolder) {
                    $positionHolder->update([
                        'role' => 'member',
                        'officer_position' => null,
                    ]);
                }

                $member->user->update([
                    'role' => $newRole,
                    'officer_position' => $newOfficerPosition,
                    'status' => $newStatus,
                ]);
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        if (
            $positionHolder &&
            $positionName
        ) {
            AuditTrailService::log(
                'Transferred '.
                $positionName.
                ' position from '.
                ($previousOfficerName ?: 'previous officer').
                ' to '.
                $newOfficerName
            );

            return redirect()
                ->route('admin.members.index')
                ->with(
                    'success',
                    $positionName.
                    ' position transferred successfully to '.
                    $newOfficerName.'.'
                );
        }

        AuditTrailService::log(
            'Updated member: '.$newOfficerName
        );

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

        $member = MemberProfile::with(

            'user'

        )->findOrFail($id);

        if (

            $member->user->id ===

            auth()->id()

        ) {

            return back()->with(

                'error',

                'You cannot archive your own account.'

            );

        }

        if (

            $member->user->role ===

            'admin'

        ) {

            return back()->with(

                'error',

                'Admin accounts cannot be archived.'

            );

        }

        $memberName =

            trim(

                $member->first_name.' '.

                $member->last_name

            );

        DB::transaction(

            function () use ($member) {

                $member->delete();

                $member

                    ->user

                    ->delete();

            }

        );

        /*

        |--------------------------------------------------------------------------

        | Audit Trail

        |--------------------------------------------------------------------------

        */

        AuditTrailService::log(

            'Archived member: '.$memberName

        );

        return redirect()

            ->route(

                'admin.members.index'

            )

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

        $member = MemberProfile::with(

            'user'

        )->findOrFail($id);

        if (

            $member->user->id ===

            auth()->id()

        ) {

            return back()->with(

                'error',

                'You cannot suspend your own account.'

            );

        }

        if (

            $member->user->role ===

            'admin'

        ) {

            return back()->with(

                'error',

                'The administrator account cannot be suspended.'

            );

        }

        $member->user->update([

            'status' => 'suspended',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Audit Trail

        |--------------------------------------------------------------------------

        */

        AuditTrailService::log(

            'Suspended member: '.

            trim(

                $member->first_name.' '.

                $member->last_name

            )

        );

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

        $member = MemberProfile::with(

            'user'

        )->findOrFail($id);

        if (

            $member->user->id ===

            auth()->id()

        ) {

            return back()->with(

                'error',

                'You cannot modify your own account.'

            );

        }

        $member->user->update([

            'status' => 'active',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Audit Trail

        |--------------------------------------------------------------------------

        */

        AuditTrailService::log(

            'Activated member: '.

            trim(

                $member->first_name.' '.

                $member->last_name

            )

        );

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

        $member = MemberProfile::with(

            'user'

        )->findOrFail($id);

        $member->user->update([

            'role' => 'member',

            'status' => 'active',

            'officer_position' => null,

        ]);

        /*

        |--------------------------------------------------------------------------

        | Audit Trail

        |--------------------------------------------------------------------------

        */

        AuditTrailService::log(

            'Approved applicant: '.

            trim(

                $member->first_name.' '.

                $member->last_name

            )

        );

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

    | Authorization: Archive Management

    |--------------------------------------------------------------------------

    */

    private function authorizeArchiveManagement(): void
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

    | Authorization: Restore Members

    |--------------------------------------------------------------------------

    */

    private function authorizeRestoreMembers(): void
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

    | Authorization: Permanent Deletion

    |--------------------------------------------------------------------------

    */

    private function authorizePermanentDeletion(): void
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

    | Authorization: Can Suspend

    |--------------------------------------------------------------------------

    */

    private function canSuspendMembers(): bool
    {

        $user = auth()->user();

        return

            $user->role === 'admin'

            ||

            (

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

            );

    }
}
