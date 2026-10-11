<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Services\AuditTrailService;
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
                'required',
                'date',
            ],

            'end_date' => [
                'required',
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

            'start_date' => $validated['start_date'],

            'end_date' => $validated['end_date'],

            'is_active' => false,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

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
    | 2. Preserve all existing membership history.
    | 3. Activate the selected academic period.
    | 4. Do NOT automatically copy members into the new semester.
    |
    | Members will only appear in the new semester archive after their
    | membership payment / renewal is approved.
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

        /*
        |--------------------------------------------------------------------------
        | Validate Dates
        |--------------------------------------------------------------------------
        */

        if (
            ! $academicPeriod->start_date ||
            ! $academicPeriod->end_date
        ) {
            return back()->with(
                'error',
                'This academic period must have both a start date and an end date before it can be activated.'
            );
        }

        if (
            $academicPeriod
                ->end_date
                ->copy()
                ->endOfDay()
                ->isPast()
        ) {
            return back()->with(
                'error',
                'This academic period has already ended and cannot be activated.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Reactivating Historical Period
        |--------------------------------------------------------------------------
        |
        | If a period already contains membership history and is inactive,
        | it is treated as a historical/frozen period.
        |
        */

        if (
            $academicPeriod
                ->membershipHistories()
                ->exists()
        ) {
            return back()->with(
                'error',
                'This academic period already contains membership history and cannot be reactivated.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Get Previous Active Period
        |--------------------------------------------------------------------------
        */

        $previousPeriod = AcademicPeriod::where(
            'is_active',
            true
        )->first();

        /*
        |--------------------------------------------------------------------------
        | Activate New Period
        |--------------------------------------------------------------------------
        */

        DB::transaction(
            function () use (
                $academicPeriod,
                $previousPeriod
            ) {

                /*
                |--------------------------------------------------------------------------
                | Close Previous Academic Period
                |--------------------------------------------------------------------------
                |
                | We only change the academic period itself.
                |
                | We do NOT:
                | - copy members
                | - delete membership history
                | - rewrite old historical records
                | - change member status here
                |
                */

                if (
                    $previousPeriod &&
                    $previousPeriod->id !==
                    $academicPeriod->id
                ) {
                    $previousPeriod->update([
                        'is_active' => false,
                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | Safety Check
                |--------------------------------------------------------------------------
                |
                | Ensures that only one academic period remains active.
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
                | Activate Selected Period
                |--------------------------------------------------------------------------
                */

                $academicPeriod->update([
                    'is_active' => true,
                ]);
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

        $message .=
            ' Members will be added to this semester only after their membership or renewal is approved.';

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
                'required',
                'date',
            ],

            'end_date' => [
                'required',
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
        | Protect Historical Period
        |--------------------------------------------------------------------------
        |
        | Once a period contains membership history, it should remain frozen.
        |
        */

        if (
            $academicPeriod
                ->membershipHistories()
                ->exists()
        ) {
            return back()->with(
                'error',
                'This academic period already contains membership history and can no longer be edited.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Update Period
        |--------------------------------------------------------------------------
        */

        $academicPeriod->update([
            'academic_year' => $validated['academic_year'],

            'semester' => $validated['semester'],

            'start_date' => $validated['start_date'],

            'end_date' => $validated['end_date'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | Delete Period
        |--------------------------------------------------------------------------
        */

        $periodName =
            $academicPeriod->academic_year.
            ' - '.
            $academicPeriod->semester;

        $academicPeriod->delete();

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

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
