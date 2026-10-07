<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditTrailController extends Controller
{
    public function index(Request $request)
    {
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

        $period = $request->get(
            'period',
            'all'
        );

        /*
        |--------------------------------------------------------------------------
        | Base Query
        |--------------------------------------------------------------------------
        */

        $query = AuditLog::query();

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        |
        | Search by:
        |
        | - Student number
        | - Officer position
        | - Admin
        | - Action
        |
        */

        if ($search !== '') {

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
        | Filter By User Type
        |--------------------------------------------------------------------------
        |
        | Admin
        | Officer
        | Member
        |
        */

        switch ($who) {

            case 'admin':

                $query->whereHas(
                    'user',
                    function ($query) {

                        $query->where(
                            'role',
                            'admin'
                        );

                    }
                );

                break;

            case 'officer':

                $query->whereHas(
                    'user',
                    function ($query) {

                        $query->where(
                            'role',
                            'officer'
                        );

                    }
                );

                break;

            case 'member':

                $query->whereHas(
                    'user',
                    function ($query) {

                        $query->where(
                            'role',
                            'member'
                        );

                    }
                );

                break;

            case 'all':
            default:

                /*
                 * No user type filter.
                 */

                break;

        }

        /*
        |--------------------------------------------------------------------------
        | Filter By Date / Time Period
        |--------------------------------------------------------------------------
        */

        switch ($period) {

            /*
             * Last 24 hours.
             */

            case 'day':

                $query->where(
                    'created_at',
                    '>=',
                    now()->subDay()
                );

                break;

                /*
                 * Last 7 days.
                 */

            case 'week':

                $query->where(
                    'created_at',
                    '>=',
                    now()->subWeek()
                );

                break;

                /*
                 * Last 1 month.
                 */

            case 'month':

                $query->where(
                    'created_at',
                    '>=',
                    now()->subMonth()
                );

                break;

                /*
                 * Last 1 year.
                 */

            case 'year':

                $query->where(
                    'created_at',
                    '>=',
                    now()->subYear()
                );

                break;

                /*
                 * All time.
                 */

            case 'all':
            default:

                break;

        }

        /*
        |--------------------------------------------------------------------------
        | Sorting
        |--------------------------------------------------------------------------
        */

        switch ($sort) {

            /*
             * Newest date/time first.
             */

            case 'newest':

                $query->orderBy(
                    'created_at',
                    'desc'
                );

                break;

                /*
                 * Oldest date/time first.
                 */

            case 'oldest':

                $query->orderBy(
                    'created_at',
                    'asc'
                );

                break;

                /*
                 * User A-Z.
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
                 * User Z-A.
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
                 * Action A-Z.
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
                 * Action Z-A.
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

        $auditLogs = $query
            ->paginate(20)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Summary Information
        |--------------------------------------------------------------------------
        |
        | These are system-wide totals.
        |
        | They are intentionally not affected by the active filters.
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
                'period',
                'totalActivities',
                'todayActivities',
                'latestActivity'
            )
        );
    }
}
