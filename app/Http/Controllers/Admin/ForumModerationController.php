<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumReport;
use App\Models\User;
use App\Services\AuditTrailService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumModerationController extends Controller
{
    /*

    |--------------------------------------------------------------------------

    | Moderation Dashboard

    |--------------------------------------------------------------------------

    */

    public function index(Request $request)
    {

        $tab = $request->tab ?? 'all';

        /*

        |--------------------------------------------------------------------------

        | Report Query

        |--------------------------------------------------------------------------

        */

        $reports = ForumReport::with([

            'reporter',

            'post' => function ($query) {

                $query->withTrashed();

            },

            'post.user',

            'post.category',

            'comment' => function ($query) {

                $query->withTrashed();

            },

            'comment.user',

            'reviewer',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Report Status Filter

        |--------------------------------------------------------------------------

        |

        | Supported values:

        | all

        | pending

        | resolved

        | dismissed

        |

        */

        if ($request->filled('report_status') && $request->report_status !== 'all') {

            $reports->where(

                'status',

                $request->report_status

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Tab Status Filter

        |--------------------------------------------------------------------------

        |

        | If no specific report status filter is selected,

        | the Pending / Resolved / Dismissed tabs filter automatically.

        |

        */

        if (

            ! $request->filled('report_status') ||

            $request->report_status === 'all'

        ) {

            if (in_array($tab, ['pending', 'resolved', 'dismissed'], true)) {

                $reports->where('status', $tab);

            }

        }

        /*

        |--------------------------------------------------------------------------

        | Report Reason Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('reason') && $request->reason !== 'all') {

            $reports->where(

                'reason',

                $request->reason

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Action Taken Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('action_taken') && $request->action_taken !== 'all') {

            $reports->where(

                'action_taken',

                $request->action_taken

            );

        }

        /*

        |--------------------------------------------------------------------------

        | User Status Filter

        |--------------------------------------------------------------------------

        |

        | The reported user can come from either a forum post

        | or a forum comment.

        |

        */

        if ($request->filled('user_status') && $request->user_status !== 'all') {

            $userStatus = $request->user_status;

            $reports->where(function ($query) use ($userStatus) {

                $query->whereHas(

                    'post.user',

                    function ($userQuery) use ($userStatus) {

                        $userQuery->where(

                            'status',

                            $userStatus

                        );

                    }

                )->orWhereHas(

                    'comment.user',

                    function ($userQuery) use ($userStatus) {

                        $userQuery->where(

                            'status',

                            $userStatus

                        );

                    }

                );

            });

        }

        /*

        |--------------------------------------------------------------------------

        | Date From Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('date_from')) {

            $reports->whereDate(

                'created_at',

                '>=',

                $request->date_from

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Date To Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('date_to')) {

            $reports->whereDate(

                'created_at',

                '<=',

                $request->date_to

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Legacy Tab Handling

        |--------------------------------------------------------------------------

        |

        | The new adviser-required filters replace the old

        | Hidden / Deleted tabs.

        |

        | The Suspended Users tab remains separate.

        |

        */

        if ($tab === 'suspended') {

            $reports->whereRaw('1 = 0');

        }

        /*

        |--------------------------------------------------------------------------

        | Get Reports

        |--------------------------------------------------------------------------

        */

        $reports = $reports

            ->latest()

            ->get();

        /*

        |--------------------------------------------------------------------------

        | Suspended Users

        |--------------------------------------------------------------------------

        */

        $suspendedUsers = User::where(

            'status',

            'suspended'

        )

            ->latest()

            ->get();

        /*

        |--------------------------------------------------------------------------

        | Filter Values

        |--------------------------------------------------------------------------

        |

        | These are passed to the Blade view so the selected

        | filters can remain visible after submitting.

        |

        */

        $filters = [

            'report_status' => $request->report_status ?? 'all',

            'reason' => $request->reason ?? 'all',

            'action_taken' => $request->action_taken ?? 'all',

            'user_status' => $request->user_status ?? 'all',

            'date_from' => $request->date_from,

            'date_to' => $request->date_to,

        ];

        /*

        |--------------------------------------------------------------------------

        | Return Moderation Dashboard

        |--------------------------------------------------------------------------

        */

        return view(

            'admin.forums.moderation',

            compact(

                'reports',

                'tab',

                'suspendedUsers',

                'filters'

            )

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Generate Forum Moderation Report

    |--------------------------------------------------------------------------

    */

    public function generateReport(Request $request)
    {

        /*

        |--------------------------------------------------------------------------

        | Base Report Query

        |--------------------------------------------------------------------------

        */

        $reports = ForumReport::with([

            'reporter.memberProfile',

            'post' => function ($query) {

                $query->withTrashed();

            },

            'post.user.memberProfile',

            'post.category',

            'comment' => function ($query) {

                $query->withTrashed();

            },

            'comment.user.memberProfile',

            'comment.post.category',

            'reviewer',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Tab

        |--------------------------------------------------------------------------

        */

        $tab = $request->input(

            'tab',

            'all'

        );

        /*

        |--------------------------------------------------------------------------

        | Report Status Filter

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('report_status') &&

            $request->report_status !== 'all'

        ) {

            $reports->where(

                'status',

                $request->report_status

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Tab Status Filter

        |--------------------------------------------------------------------------

        |

        | When Report Status is set to All, the selected tab

        | still determines the status of the generated report.

        |

        */

        if (

            ! $request->filled('report_status') ||

            $request->report_status === 'all'

        ) {

            if (

                in_array(

                    $tab,

                    ['pending', 'resolved', 'dismissed'],

                    true

                )

            ) {

                $reports->where(

                    'status',

                    $tab

                );

            }

        }

        /*

        |--------------------------------------------------------------------------

        | Report Reason Filter

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('reason') &&

            $request->reason !== 'all'

        ) {

            $reports->where(

                'reason',

                $request->reason

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Action Taken Filter

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('action_taken') &&

            $request->action_taken !== 'all'

        ) {

            $reports->where(

                'action_taken',

                $request->action_taken

            );

        }

        /*

        |--------------------------------------------------------------------------

        | User Status Filter

        |--------------------------------------------------------------------------

        */

        if (

            $request->filled('user_status') &&

            $request->user_status !== 'all'

        ) {

            $userStatus = $request->user_status;

            $reports->where(function ($query) use ($userStatus) {

                $query->whereHas(

                    'post.user',

                    function ($userQuery) use ($userStatus) {

                        $userQuery->where(

                            'status',

                            $userStatus

                        );

                    }

                )->orWhereHas(

                    'comment.user',

                    function ($userQuery) use ($userStatus) {

                        $userQuery->where(

                            'status',

                            $userStatus

                        );

                    }

                );

            });

        }

        /*

        |--------------------------------------------------------------------------

        | Date From Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('date_from')) {

            $reports->whereDate(

                'created_at',

                '>=',

                $request->date_from

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Date To Filter

        |--------------------------------------------------------------------------

        */

        if ($request->filled('date_to')) {

            $reports->whereDate(

                'created_at',

                '<=',

                $request->date_to

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Get Filtered Reports

        |--------------------------------------------------------------------------

        */

        $reports = $reports

            ->latest()

            ->get();

        /*

        |--------------------------------------------------------------------------

        | Filter Labels

        |--------------------------------------------------------------------------

        */

        $statusLabels = [

            'all' => 'All',

            'pending' => 'Pending',

            'resolved' => 'Resolved',

            'dismissed' => 'Dismissed',

        ];

        $reasonLabels = [

            'all' => 'All',

            'spam' => 'Spam',

            'inappropriate' => 'Inappropriate',

            'harassment' => 'Harassment',

            'hate_speech' => 'Hate Speech',

            'false_information' => 'False Information',

            'other' => 'Other',

        ];

        $actionLabels = [

            'all' => 'All',

            'no_action' => 'No Action',

            'post_hidden' => 'Post Hidden',

            'post_deleted' => 'Post Deleted',

            'user_suspended' => 'User Suspended',

        ];

        $userStatusLabels = [

            'all' => 'All',

            'active' => 'Active',

            'suspended' => 'Suspended',

        ];

        /*

        |--------------------------------------------------------------------------

        | Determine Effective Report Status

        |--------------------------------------------------------------------------

        */

        $effectiveStatus = $request->input(

            'report_status',

            'all'

        );

        if (

            $effectiveStatus === 'all' &&

            in_array(

                $tab,

                ['pending', 'resolved', 'dismissed'],

                true

            )

        ) {

            $effectiveStatus = $tab;

        }

        /*

        |--------------------------------------------------------------------------

        | Applied Filters

        |--------------------------------------------------------------------------

        */

        $filters = [

            'report_status' => $statusLabels[$effectiveStatus]

                ?? 'All',

            'reason' => $reasonLabels[

                    $request->input(

                        'reason',

                        'all'

                    )

                ]

                ?? 'All',

            'action_taken' => $actionLabels[

                    $request->input(

                        'action_taken',

                        'all'

                    )

                ]

                ?? 'All',

            'user_status' => $userStatusLabels[

                    $request->input(

                        'user_status',

                        'all'

                    )

                ]

                ?? 'All',

            'date_from' => $request->filled('date_from')

                ? Carbon::parse(

                    $request->date_from

                )->format('F d, Y')

                : 'All',

            'date_to' => $request->filled('date_to')

                ? Carbon::parse(

                    $request->date_to

                )->format('F d, Y')

                : 'All',

        ];

        /*

        |--------------------------------------------------------------------------

        | Generate PDF

        |--------------------------------------------------------------------------

        */

        $pdf = Pdf::loadView(

            'admin.reports.forum-moderation',

            [

                'reports' => $reports,

                'filters' => $filters,

            ]

        )->setPaper(

            'a4',

            'landscape'

        );

        /*

        |--------------------------------------------------------------------------

        | Stream PDF

        |--------------------------------------------------------------------------

        */

        return $pdf->stream(

            'Forum_Moderation_Report.pdf'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Hide Reported Content

    |--------------------------------------------------------------------------

    */

    public function hidePost($id)
    {

        $report = ForumReport::with([

            'post',

            'comment',

        ])->findOrFail($id);

        /*

        |--------------------------------------------------------------------------

        | Hide Reported Post

        |--------------------------------------------------------------------------

        */

        if ($report->post) {

            $report->post->update([

                'moderation_status' => 'hidden',

            ]);

            $report->update([

                'status' => 'resolved',

                'action_taken' => 'post_hidden',

                'reviewed_by' => Auth::id(),

                'reviewed_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Audit Trail
            |--------------------------------------------------------------------------
            */

            AuditTrailService::log(
                'Hidden a forum post'
            );

            return back()->with(

                'success',

                'Post hidden successfully.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Hide Reported Comment

        |--------------------------------------------------------------------------

        */

        if ($report->comment) {

            $report->comment->update([

                'moderation_status' => 'hidden',

            ]);

            $report->update([

                'status' => 'resolved',

                'action_taken' => 'post_hidden',

                'reviewed_by' => Auth::id(),

                'reviewed_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Audit Trail
            |--------------------------------------------------------------------------
            */

            AuditTrailService::log(
                'Hidden a forum comment'
            );

            return back()->with(

                'success',

                'Comment hidden successfully.'

            );

        }

        return back()->with(

            'error',

            'The reported content could not be found.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Delete Reported Content

    |--------------------------------------------------------------------------

    */

    public function deletePost($id)
    {

        $report = ForumReport::with([

            'post',

            'comment',

        ])->findOrFail($id);

        /*

        |--------------------------------------------------------------------------

        | Delete Reported Post

        |--------------------------------------------------------------------------

        */

        if ($report->post) {

            $report->post->delete();

            $report->update([

                'status' => 'resolved',

                'action_taken' => 'post_deleted',

                'reviewed_by' => Auth::id(),

                'reviewed_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Audit Trail
            |--------------------------------------------------------------------------
            */

            AuditTrailService::log(
                'Deleted a forum post'
            );

            return back()->with(

                'success',

                'Post deleted successfully.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Delete Reported Comment

        |--------------------------------------------------------------------------

        */

        if ($report->comment) {

            $report->comment->delete();

            $report->update([

                'status' => 'resolved',

                'action_taken' => 'post_deleted',

                'reviewed_by' => Auth::id(),

                'reviewed_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Audit Trail
            |--------------------------------------------------------------------------
            */

            AuditTrailService::log(
                'Deleted a forum comment'
            );

            return back()->with(

                'success',

                'Comment deleted successfully.'

            );

        }

        return back()->with(

            'error',

            'The reported content could not be found.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Suspend User

    |--------------------------------------------------------------------------

    */

    public function suspendUser($id)
    {

        $report = ForumReport::with([

            'post.user',

            'comment.user',

        ])->findOrFail($id);

        $user = null;

        /*

        |--------------------------------------------------------------------------

        | Get Reported User

        |--------------------------------------------------------------------------

        */

        if ($report->post && $report->post->user) {

            $user = $report->post->user;

        } elseif ($report->comment && $report->comment->user) {

            $user = $report->comment->user;

        }

        /*

        |--------------------------------------------------------------------------

        | Make Sure User Exists

        |--------------------------------------------------------------------------

        */

        if (! $user) {

            return back()->with(

                'error',

                'The reported user could not be found.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Prevent Duplicate Suspension

        |--------------------------------------------------------------------------

        */

        if ($user->status === 'suspended') {

            return back()->with(

                'error',

                'This user is already suspended.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Suspend User

        |--------------------------------------------------------------------------

        */

        $user->update([

            'status' => 'suspended',

        ]);

        /*

        |--------------------------------------------------------------------------

        | Update Report

        |--------------------------------------------------------------------------

        */

        $report->update([

            'status' => 'resolved',

            'action_taken' => 'user_suspended',

            'reviewed_by' => Auth::id(),

            'reviewed_at' => now(),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Suspended a forum user'
        );

        return back()->with(

            'success',

            'User suspended successfully.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Dismiss Report

    |--------------------------------------------------------------------------

    */

    public function dismissReport($id)
    {

        $report = ForumReport::findOrFail($id);

        /*

        |--------------------------------------------------------------------------

        | Prevent Dismissing Already Processed Reports

        |--------------------------------------------------------------------------

        */

        if ($report->status !== 'pending') {

            return back()->with(

                'error',

                'This report has already been processed.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Dismiss Report

        |--------------------------------------------------------------------------

        */

        $report->update([

            'status' => 'dismissed',

            'action_taken' => 'no_action',

            'reviewed_by' => Auth::id(),

            'reviewed_at' => now(),

        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Dismissed a forum report'
        );

        return back()->with(

            'success',

            'Report dismissed successfully.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Restore Reported Content

    |--------------------------------------------------------------------------

    */

    public function restorePost($id)
    {

        $report = ForumReport::with([

            'post',

            'comment',

        ])->findOrFail($id);

        /*

        |--------------------------------------------------------------------------

        | Restore Reported Post

        |--------------------------------------------------------------------------

        */

        if ($report->post) {

            if ($report->post->trashed()) {

                $report->post->restore();

            }

            $report->post->update([

                'moderation_status' => 'visible',

            ]);

            $report->update([

                'status' => 'resolved',

                'reviewed_by' => Auth::id(),

                'reviewed_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Audit Trail
            |--------------------------------------------------------------------------
            */

            AuditTrailService::log(
                'Restored a forum post'
            );

            return back()->with(

                'success',

                'Post restored successfully.'

            );

        }

        /*

        |--------------------------------------------------------------------------

        | Restore Reported Comment

        |--------------------------------------------------------------------------

        */

        if ($report->comment) {

            if ($report->comment->trashed()) {

                $report->comment->restore();

            }

            $report->comment->update([

                'moderation_status' => 'visible',

            ]);

            $report->update([

                'status' => 'resolved',

                'reviewed_by' => Auth::id(),

                'reviewed_at' => now(),

            ]);

            /*
            |--------------------------------------------------------------------------
            | Audit Trail
            |--------------------------------------------------------------------------
            */

            AuditTrailService::log(
                'Restored a forum comment'
            );

            return back()->with(

                'success',

                'Comment restored successfully.'

            );

        }

        return back()->with(

            'error',

            'The reported content could not be found.'

        );

    }

    /*

    |--------------------------------------------------------------------------

    | Unsuspend User

    |--------------------------------------------------------------------------

    */

    public function unsuspendUser($id)
    {

        $user = User::findOrFail($id);

        $user->update([

            'status' => 'active',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Audit Trail
        |--------------------------------------------------------------------------
        */

        AuditTrailService::log(
            'Unsuspended a forum user'
        );

        return back()->with(

            'success',

            'User unsuspended successfully.'

        );

    }
}
