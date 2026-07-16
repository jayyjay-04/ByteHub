<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumPost;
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
        */

        if ($tab === 'hidden') {

            $reports->where('status', 'hidden');

        } elseif ($tab === 'deleted') {

            $reports->where('status', 'deleted');

        } elseif ($tab === 'resolved') {

            $reports->where('status', 'resolved');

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
            ->get();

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
    | Hide Post
    |--------------------------------------------------------------------------
    */

    public function hidePost($id)
    {

        $report = ForumReport::findOrFail($id);

        if ($report->post) {

            $report->post->update([

                'moderation_status' => 'hidden',

            ]);

        }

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
    | Delete Post
    |--------------------------------------------------------------------------
    */

    public function deletePost($id)
    {

        $report = ForumReport::findOrFail($id);

        if ($report->post) {

            $report->post->delete();

        }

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
| Suspend User
|--------------------------------------------------------------------------
*/

    public function suspendUser($id)
    {

        $report = ForumReport::findOrFail($id);

        $user = null;

        if ($report->post) {

            $user = $report->post->user;

        } elseif ($report->comment) {

            $user = $report->comment->user;

        }

        if ($user) {

            $user->update([

                'status' => 'suspended',

            ]);

        }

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
| Restore Post
|--------------------------------------------------------------------------
*/

    public function restorePost($id)
    {

        $report = ForumReport::findOrFail($id);

        if ($report->post_id) {

            $post = ForumPost::withTrashed()
                ->where('id', $report->forum_post_id)
                ->first();

            if ($post) {

                $post->restore();

                $post->update([

                    'moderation_status' => 'visible',

                ]);

            }

        }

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
