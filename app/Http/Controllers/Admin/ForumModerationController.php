<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumReport;
use App\Models\User;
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

            'comment.user',

            'reviewer',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Tab Filters
        |--------------------------------------------------------------------------
        |
        | "suspended" is not a forum report status.
        | Suspended users are loaded separately below.
        |
        */

        if ($tab === 'hidden') {

            $reports->where('status', 'hidden');

        } elseif ($tab === 'deleted') {

            $reports->where('status', 'deleted');

        } elseif ($tab === 'resolved') {

            $reports->where('status', 'resolved');

        } elseif ($tab === 'suspended') {

            /*
            |----------------------------------------------------------------------
            | Suspended Users Tab
            |----------------------------------------------------------------------
            |
            | Do not filter reports here because this tab displays users,
            | not forum reports.
            |
            */

            $reports->whereRaw('1 = 0');
        }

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
        | Return Moderation Dashboard
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.forums.moderation',
            compact(
                'reports',
                'tab',
                'suspendedUsers'
            )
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
                'status' => 'hidden',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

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
                'status' => 'hidden',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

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
                'status' => 'deleted',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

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
                'status' => 'deleted',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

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
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with(
            'success',
            'User suspended successfully.'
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

            $report->post->restore();

            $report->post->update([
                'moderation_status' => 'visible',
            ]);

            $report->update([
                'status' => 'resolved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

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

            $report->comment->restore();

            $report->comment->update([
                'moderation_status' => 'visible',
            ]);

            $report->update([
                'status' => 'resolved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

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

        return back()->with(
            'success',
            'User unsuspended successfully.'
        );
    }
}
