<?php

namespace App\Services;

use App\Models\AcademicPeriod;
use App\Models\MembershipHistory;
use App\Models\MembershipPayment;
use App\Models\User;

class MembershipHistoryService
{
    /*
    |--------------------------------------------------------------------------
    | Record Membership In Active Period
    |--------------------------------------------------------------------------
    |
    | Used when a membership payment is approved or renewed.
    |
    */

    public static function record(
        User $user,
        ?MembershipPayment $payment = null
    ): MembershipHistory {
        $academicPeriod = AcademicPeriod::where(
            'is_active',
            true
        )->first();

        if (! $academicPeriod) {
            throw new \RuntimeException(
                'No active academic period has been configured.'
            );
        }

        return self::recordForPeriod(
            $user,
            $academicPeriod,
            $payment
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Record Membership For Specific Period
    |--------------------------------------------------------------------------
    |
    | Creates or updates the member snapshot for a particular academic
    | period.
    |
    */

    public static function recordForPeriod(
        User $user,
        AcademicPeriod $academicPeriod,
        ?MembershipPayment $payment = null
    ): MembershipHistory {
        $user->loadMissing(
            'memberProfile'
        );

        $profile = $user->memberProfile;

        if (! $profile) {
            throw new \RuntimeException(
                'The user does not have a member profile.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Find Membership Payment
        |--------------------------------------------------------------------------
        |
        | When no payment is supplied, use the latest approved membership
        | payment belonging to the user.
        |
        */

        if (! $payment) {

            $payment = MembershipPayment::where(
                'user_id',
                $user->id
            )
                ->where(
                    'fee_type',
                    'membership'
                )
                ->where(
                    'payment_status',
                    'approved'
                )
                ->latest(
                    'approved_at'
                )
                ->first();
        }

        /*
        |--------------------------------------------------------------------------
        | Save Historical Snapshot
        |--------------------------------------------------------------------------
        |
        | A user can only have one membership record for each academic
        | period.
        |
        */

        return MembershipHistory::updateOrCreate(
            [
                'user_id' => $user->id,

                'academic_period_id' => $academicPeriod->id,
            ],
            [
                'student_number' => $profile->student_number,

                'membership_id' => $profile->membership_id,

                'first_name' => $profile->first_name,

                'middle_name' => $profile->middle_name,

                'last_name' => $profile->last_name,

                'course' => $profile->course,

                'year_level' => $profile->year_level,

                'section' => $profile->section,

                'role' => $user->role,

                'officer_position' => $user->role === 'officer'
                        ? $user->officer_position
                        : null,

                'membership_started_at' => $payment?->membership_started_at,

                'membership_expires_at' => $payment?->membership_expires_at,

                'status' => $user->status,
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Sync Existing Active Members
    |--------------------------------------------------------------------------
    |
    | Used whenever a new academic period becomes active.
    |
    | All currently active Members and Officers are copied into the
    | membership archive for the selected academic period.
    |
    | Admin and Applicant accounts are intentionally excluded.
    |
    */

    public static function syncActiveMembers(
        AcademicPeriod $academicPeriod
    ): int {
        $synced = 0;

        User::query()
            ->where(
                'status',
                'active'
            )
            ->whereIn(
                'role',
                [
                    'member',
                    'officer',
                ]
            )
            ->whereHas(
                'memberProfile'
            )
            ->with(
                'memberProfile'
            )
            ->orderBy('id')
            ->chunkById(
                100,
                function ($users) use (
                    $academicPeriod,
                    &$synced
                ) {

                    foreach ($users as $user) {

                        /*
                        |--------------------------------------------------------------------------
                        | Latest Approved Membership Payment
                        |--------------------------------------------------------------------------
                        */

                        $payment = MembershipPayment::where(
                            'user_id',
                            $user->id
                        )
                            ->where(
                                'fee_type',
                                'membership'
                            )
                            ->where(
                                'payment_status',
                                'approved'
                            )
                            ->latest(
                                'approved_at'
                            )
                            ->first();

                        /*
                        |--------------------------------------------------------------------------
                        | Do Not Rewrite Existing Historical Records
                        |--------------------------------------------------------------------------
                        |
                        | If this user already exists in this period, leave the
                        | historical snapshot unchanged.
                        |
                        */

                        $exists = MembershipHistory::where(
                            'user_id',
                            $user->id
                        )
                            ->where(
                                'academic_period_id',
                                $academicPeriod->id
                            )
                            ->exists();

                        if ($exists) {
                            continue;
                        }

                        self::recordForPeriod(
                            $user,
                            $academicPeriod,
                            $payment
                        );

                        $synced++;
                    }
                }
            );

        return $synced;
    }
}
