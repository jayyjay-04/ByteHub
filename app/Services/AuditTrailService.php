<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Str;

class AuditTrailService
{
    /*
    |--------------------------------------------------------------------------
    | Log Activity
    |--------------------------------------------------------------------------
    |
    | Only Admin and Officer actions are recorded.
    |
    */

    public static function log(
        string $action,
        ?User $user = null
    ): void {
        /*
        |--------------------------------------------------------------------------
        | Current User
        |--------------------------------------------------------------------------
        */

        $user =
            $user ?? auth()->user();

        /*
        |--------------------------------------------------------------------------
        | No Logged-in User
        |--------------------------------------------------------------------------
        */

        if (! $user) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Only Admin and Officer
        |--------------------------------------------------------------------------
        */

        if (
            ! in_array(
                $user->role,
                [
                    'admin',
                    'officer',
                ],
                true
            )
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | Save Audit Log
        |--------------------------------------------------------------------------
        */

        AuditLog::create([

            'user_id' => $user->id,

            'actor' => self::getActorLabel(
                $user
            ),

            'action' => $action,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Actor Label
    |--------------------------------------------------------------------------
    */

    private static function getActorLabel(
        User $user
    ): string {
        /*
        |--------------------------------------------------------------------------
        | Admin
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'admin'
        ) {
            return 'Admin';
        }

        /*
        |--------------------------------------------------------------------------
        | Officer
        |--------------------------------------------------------------------------
        */

        if (
            $user->role === 'officer'
        ) {
            $position =
                $user->officer_position;

            if (
                ! is_string($position) ||
                trim($position) === ''
            ) {
                return 'Officer';
            }

            /*
            |--------------------------------------------------------------------------
            | Special Officer Labels
            |--------------------------------------------------------------------------
            */

            return match ($position) {

                'president' => 'President',

                'vice_president_internal' => 'Vice President Internal',

                'secretary' => 'Secretary',

                'treasurer' => 'Treasurer',

                'pro' => 'PRO',

                default => Str::headline(
                    $position
                ),
            };
        }

        return 'User';
    }
}
