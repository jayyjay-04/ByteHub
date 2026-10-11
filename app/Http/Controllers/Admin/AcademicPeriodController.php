<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Services\AuditTrailService;
use App\Services\MembershipHistoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicPeriodController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Academic Period List
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $academicPeriods = AcademicPeriod::query()
            ->orderByDesc('is_active')
            ->orderByDesc('academic_year')
            ->orderByDesc('created_at')
            ->get();

        $activePeriod = AcademicPeriod::where(
            'is_active',
            true
        )->first();

        return view(
            'admin.academic-periods.index',
            compact(
                'academicPeriods',
                'activePeriod'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Create Academic Period
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}-\d{4}$/',
            ],

            'semester' => [
                'required',
                Rule::in([
                    '1st Semester',
                    '2nd Semester',
                    'Summer',
                ]),
            ],

            'start_date' => [
                'nullable',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Validate Academic Year
        |--------------------------------------------------------------------------
        */

        [$startYear, $endYear] = explode(
            '-',
            $validated['academic_year']
        );

        if (
            (int) $endYear !==
            ((int) $startYear + 1)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_year' => 'Academic year must be consecutive, for example 2026-2027.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Period
        |--------------------------------------------------------------------------
        */

        $exists = AcademicPeriod::where(
            'academic_year',
            $validated['academic_year']
        )
            ->where(
                'semester',
                $validated['semester']
            )
            ->exists();

        if ($exists) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_year' => 'This academic year and semester already exist.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Create Academic Period
        |--------------------------------------------------------------------------
        */

        $academicPeriod = AcademicPeriod::create([
            'academic_year' => $validated['academic_year'],

            'semester' => $validated['semester'],

            'start_date' => $validated['start_date']
                ?? null,

            'end_date' => $validated['end_date']
                ?? null,

            'is_active' => false,
        ]);

        AuditTrailService::log(
            'Created academic period: '.
            $academicPeriod->academic_year.
            ' - '.
            $academicPeriod->semester
        );

        return back()->with(
            'success',
            'Academic period created successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Activate Academic Period
    |--------------------------------------------------------------------------
    |
    | Semester transition:
    |
    | 1. Close the previous active academic period.
    | 2. Keep its membership history untouched.
    | 3. Activate the selected academic period.
    | 4. Copy only CURRENTLY ACTIVE members and officers into the new period.
    |
    | User account statuses are NOT changed here.
    |
    */

    public function activate(
        AcademicPeriod $academicPeriod
    ) {
        /*
        |--------------------------------------------------------------------------
        | Already Active
        |--------------------------------------------------------------------------
        */

        if ($academicPeriod->is_active) {
            return back()->with(
                'success',
                'This academic period is already active.'
            );
        }

        $previousPeriod = AcademicPeriod::where(
            'is_active',
            true
        )->first();

        $syncedMembers = 0;

        DB::transaction(
            function () use (
                $academicPeriod,
                $previousPeriod,
                &$syncedMembers
            ) {

                /*
                |--------------------------------------------------------------------------
                | Close Previous Academic Period
                |--------------------------------------------------------------------------
                |
                | We only change the period itself.
                |
                | We DO NOT:
                | - change member account status
                | - delete membership history
                | - rewrite old archive records
                |
                */

                if (
                    $previousPeriod &&
                    $previousPeriod->id !==
                    $academicPeriod->id
                ) {

                    $updateData = [
                        'is_active' => false,
                    ];

                    /*
                    |--------------------------------------------------------------------------
                    | Automatically Store Closing Date
                    |--------------------------------------------------------------------------
                    |
                    | If the admin did not configure an end date, use the date the
                    | next semester was activated.
                    |
                    | If an end date already exists, keep the admin's date.
                    |
                    */

                    if (! $previousPeriod->end_date) {
                        $updateData['end_date'] =
                            now()->toDateString();
                    }

                    $previousPeriod->update(
                        $updateData
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | Safety Check
                |--------------------------------------------------------------------------
                |
                | Ensures no other period remains active.
                |
                */

                AcademicPeriod::where(
                    'id',
                    '!=',
                    $academicPeriod->id
                )
                    ->where(
                        'is_active',
                        true
                    )
                    ->update([
                        'is_active' => false,
                    ]);

                /*
                |--------------------------------------------------------------------------
                | Activate New Academic Period
                |--------------------------------------------------------------------------
                */

                $academicPeriod->update([
                    'is_active' => true,
                ]);

                /*
                |--------------------------------------------------------------------------
                | Sync Current Active Members
                |--------------------------------------------------------------------------
                |
                | MembershipHistoryService only copies:
                |
                | - status = active
                | - role = member or officer
                |
                | Inactive, suspended, pending and applicant accounts are skipped.
                |
                */

                $syncedMembers =
                    MembershipHistoryService::syncActiveMembers(
                        $academicPeriod
                    );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Audit Previous Period
        |--------------------------------------------------------------------------
        */

        if (
            $previousPeriod &&
            $previousPeriod->id !==
            $academicPeriod->id
        ) {
            AuditTrailService::log(
                'Closed academic period: '.
                $previousPeriod->academic_year.
                ' - '.
                $previousPeriod->semester
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Audit New Period
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Activated academic period: '.
            $academicPeriod->academic_year.
            ' - '.
            $academicPeriod->semester
        );

        /*
        |--------------------------------------------------------------------------
        | Success Message
        |--------------------------------------------------------------------------
        */

        $message =
            'Academic period activated successfully.';

        if ($previousPeriod) {
            $message .=
                ' The previous academic period was closed and its membership archive was preserved.';
        }

        if ($syncedMembers === 1) {
            $message .=
                ' 1 active member was added to the new semester archive.';
        } elseif ($syncedMembers > 1) {
            $message .=
                ' '.
                $syncedMembers.
                ' active members were added to the new semester archive.';
        } else {
            $message .=
                ' No new active members needed to be added.';
        }

        return back()->with(
            'success',
            $message
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Academic Period
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        AcademicPeriod $academicPeriod
    ) {
        $validated = $request->validate([
            'academic_year' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}-\d{4}$/',
            ],

            'semester' => [
                'required',
                Rule::in([
                    '1st Semester',
                    '2nd Semester',
                    'Summer',
                ]),
            ],

            'start_date' => [
                'nullable',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Validate Academic Year
        |--------------------------------------------------------------------------
        */

        [$startYear, $endYear] = explode(
            '-',
            $validated['academic_year']
        );

        if (
            (int) $endYear !==
            ((int) $startYear + 1)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_year' => 'Academic year must be consecutive, for example 2026-2027.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Period
        |--------------------------------------------------------------------------
        */

        $duplicate = AcademicPeriod::where(
            'academic_year',
            $validated['academic_year']
        )
            ->where(
                'semester',
                $validated['semester']
            )
            ->where(
                'id',
                '!=',
                $academicPeriod->id
            )
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'academic_year' => 'This academic year and semester already exist.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Period
        |--------------------------------------------------------------------------
        */

        $academicPeriod->update([
            'academic_year' => $validated['academic_year'],

            'semester' => $validated['semester'],

            'start_date' => $validated['start_date']
                ?? null,

            'end_date' => $validated['end_date']
                ?? null,
        ]);

        AuditTrailService::log(
            'Updated academic period: '.
            $academicPeriod->academic_year.
            ' - '.
            $academicPeriod->semester
        );

        return back()->with(
            'success',
            'Academic period updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Academic Period
    |--------------------------------------------------------------------------
    */

    public function destroy(
        AcademicPeriod $academicPeriod
    ) {
        /*
        |--------------------------------------------------------------------------
        | Active Period Cannot Be Deleted
        |--------------------------------------------------------------------------
        */

        if ($academicPeriod->is_active) {
            return back()->with(
                'error',
                'The active academic period cannot be deleted.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Historical Period Cannot Be Deleted
        |--------------------------------------------------------------------------
        */

        if (
            $academicPeriod
                ->membershipHistories()
                ->exists()
        ) {
            return back()->with(
                'error',
                'This academic period already contains membership history and cannot be deleted.'
            );
        }

        $periodName =
            $academicPeriod->academic_year.
            ' - '.
            $academicPeriod->semester;

        $academicPeriod->delete();

        AuditTrailService::log(
            'Deleted academic period: '.
            $periodName
        );

        return back()->with(
            'success',
            'Academic period deleted successfully.'
        );
    }
}
