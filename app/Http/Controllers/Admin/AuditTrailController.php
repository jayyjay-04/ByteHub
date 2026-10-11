<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Audit Trail List
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request
    ) {
        /*
        |--------------------------------------------------------------------------
        | Filter Values
        |--------------------------------------------------------------------------
        */

        $search = trim(
            (string) $request->get(
                'search',
                ''
            )
        );

        $sort = $request->get(
            'sort',
            'newest'
        );

        $who = $request->get(
            'who',
            'all'
        );

        $dateFrom = $request->get(
            'date_from'
        );

        $dateTo = $request->get(
            'date_to'
        );

        /*
        |--------------------------------------------------------------------------
        | Allowed Officer Positions
        |--------------------------------------------------------------------------
        |
        | The query-string values use the same officer_position format used
        | elsewhere in ByteHub.
        |
        | The display names are the values stored in audit_logs.actor.
        |
        */

        $officerPositions = [

            'president' => 'President',

            'vice_president_internal' => 'Vice President Internal',

            'secretary' => 'Secretary',

            'treasurer' => 'Treasurer',

            'pro' => 'PRO',

        ];

        /*
        |--------------------------------------------------------------------------
        | Allowed "Who" Values
        |--------------------------------------------------------------------------
        */

        $allowedWhoValues = array_merge(
            [
                'all',
                'admin',
                'officer',
            ],
            array_keys(
                $officerPositions
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Invalid Who Filter
        |--------------------------------------------------------------------------
        |
        | If somebody manually changes the URL to an unsupported value,
        | safely fall back to "all".
        |
        */

        if (
            ! in_array(
                $who,
                $allowedWhoValues,
                true
            )
        ) {

            $who = 'all';
        }

        /*
        |--------------------------------------------------------------------------
        | Allowed Sort Values
        |--------------------------------------------------------------------------
        */

        $allowedSortValues = [
            'newest',
            'oldest',
            'actor_asc',
            'actor_desc',
            'action_asc',
            'action_desc',
        ];

        if (
            ! in_array(
                $sort,
                $allowedSortValues,
                true
            )
        ) {

            $sort = 'newest';
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Date Range
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'date_from' => [
                'nullable',
                'date',
            ],

            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        */

        $query =
            AuditLog::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        |
        | Search by:
        |
        | - Admin
        | - Officer position
        | - Action
        |
        */

        if (
            $search !== ''
        ) {

            $query->where(
                function ($query) use ($search) {

                    $query
                        ->where(
                            'actor',
                            'like',
                            '%'.$search.'%'
                        )
                        ->orWhere(
                            'action',
                            'like',
                            '%'.$search.'%'
                        );

                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter By User / Officer Position
        |--------------------------------------------------------------------------
        |
        | Audit Trail contains administrative activities performed by:
        |
        | - Admin
        | - President
        | - Vice President Internal
        | - Secretary
        | - Treasurer
        | - PRO
        |
        | "All Officers" means every audit record except Admin.
        |
        */

        switch ($who) {

            /*
            |--------------------------------------------------------------------------
            | Admin
            |--------------------------------------------------------------------------
            */

            case 'admin':

                $query->where(
                    'actor',
                    'Admin'
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | All Officers
                |--------------------------------------------------------------------------
                */

            case 'officer':

                $query->where(
                    'actor',
                    '!=',
                    'Admin'
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | President
                |--------------------------------------------------------------------------
                */

            case 'president':

                $query->where(
                    'actor',
                    $officerPositions[
                        'president'
                    ]
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | Vice President Internal
                |--------------------------------------------------------------------------
                */

            case 'vice_president_internal':

                $query->where(
                    'actor',
                    $officerPositions[
                        'vice_president_internal'
                    ]
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | Secretary
                |--------------------------------------------------------------------------
                */

            case 'secretary':

                $query->where(
                    'actor',
                    $officerPositions[
                        'secretary'
                    ]
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | Treasurer
                |--------------------------------------------------------------------------
                */

            case 'treasurer':

                $query->where(
                    'actor',
                    $officerPositions[
                        'treasurer'
                    ]
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | PRO
                |--------------------------------------------------------------------------
                */

            case 'pro':

                $query->where(
                    'actor',
                    $officerPositions[
                        'pro'
                    ]
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | All
                |--------------------------------------------------------------------------
                */

            case 'all':
            default:

                break;
        }

        /*
        |--------------------------------------------------------------------------
        | From Date Filter
        |--------------------------------------------------------------------------
        */

        if ($dateFrom) {

            $query->whereDate(
                'created_at',
                '>=',
                $dateFrom
            );
        }

        /*
        |--------------------------------------------------------------------------
        | To Date Filter
        |--------------------------------------------------------------------------
        */

        if ($dateTo) {

            $query->whereDate(
                'created_at',
                '<=',
                $dateTo
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        switch ($sort) {

            /*
            |--------------------------------------------------------------------------
            | Latest Time
            |--------------------------------------------------------------------------
            */

            case 'newest':

                $query->orderBy(
                    'created_at',
                    'desc'
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | Earliest Time
                |--------------------------------------------------------------------------
                */

            case 'oldest':

                $query->orderBy(
                    'created_at',
                    'asc'
                );

                break;

                /*
                |--------------------------------------------------------------------------
                | User A-Z
                |--------------------------------------------------------------------------
                */

            case 'actor_asc':

                $query
                    ->orderBy(
                        'actor',
                        'asc'
                    )
                    ->orderBy(
                        'created_at',
                        'desc'
                    );

                break;

                /*
                |--------------------------------------------------------------------------
                | User Z-A
                |--------------------------------------------------------------------------
                */

            case 'actor_desc':

                $query
                    ->orderBy(
                        'actor',
                        'desc'
                    )
                    ->orderBy(
                        'created_at',
                        'desc'
                    );

                break;

                /*
                |--------------------------------------------------------------------------
                | Action A-Z
                |--------------------------------------------------------------------------
                */

            case 'action_asc':

                $query
                    ->orderBy(
                        'action',
                        'asc'
                    )
                    ->orderBy(
                        'created_at',
                        'desc'
                    );

                break;

                /*
                |--------------------------------------------------------------------------
                | Action Z-A
                |--------------------------------------------------------------------------
                */

            case 'action_desc':

                $query
                    ->orderBy(
                        'action',
                        'desc'
                    )
                    ->orderBy(
                        'created_at',
                        'desc'
                    );

                break;

                /*
                |--------------------------------------------------------------------------
                | Default
                |--------------------------------------------------------------------------
                */

            default:

                $query->orderBy(
                    'created_at',
                    'desc'
                );

                break;
        }

        /*
        |--------------------------------------------------------------------------
        | Paginate
        |--------------------------------------------------------------------------
        */

        $auditLogs =
            $query
                ->paginate(20)
                ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Summary Information
        |--------------------------------------------------------------------------
        |
        | These are system-wide totals.
        | Filters intentionally do not affect these cards.
        |
        */

        $totalActivities =
            AuditLog::count();

        $todayActivities =
            AuditLog::whereDate(
                'created_at',
                today()
            )->count();

        $latestActivity =
            AuditLog::latest(
                'created_at'
            )->first();

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.audit-trail.index',
            compact(
                'auditLogs',
                'search',
                'sort',
                'who',
                'dateFrom',
                'dateTo',
                'totalActivities',
                'todayActivities',
                'latestActivity'
            )
        );
    }
}
