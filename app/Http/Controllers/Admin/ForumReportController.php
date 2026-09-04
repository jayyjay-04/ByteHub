<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumReport;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Report Forum Post
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {

        dd('REPORT STORE REACHED', $request->all());

        $request->validate([

            'forum_post_id' => [
                'required',
                'exists:forum_posts,id',
            ],

            'reason' => [
                'required',
                'string',
            ],

            'details' => [
                'nullable',
                'string',
                'max:300',
            ],

        ]);

        $post = ForumPost::findOrFail(
            $request->forum_post_id
        );

        /*
        |--------------------------------------------------------------------------
        | Prevent Users From Reporting Their Own Post
        |--------------------------------------------------------------------------
        */

        if ($post->user_id === Auth::id()) {

            abort(403);

        }

        /*
        |--------------------------------------------------------------------------
        | Create Report
        |--------------------------------------------------------------------------
        */

        ForumReport::create([

            'reporter_id' => Auth::id(),

            'forum_post_id' => $post->id,

            'forum_comment_id' => null,

            'reason' => $request->reason,

            'description' => $request->details,

            'status' => 'pending',

            'action_taken' => 'no_action',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Notify Moderators
        |--------------------------------------------------------------------------
        */

        NotificationService::notifyAdmins(

            'Forum Report',

            Auth::user()->memberProfile->fullName()
                .' reported a forum post.',

            'forum',

            route('admin.forums.moderation')

        );

        return back()->with(

            'success',

            'Post reported successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Report Forum Comment
    |--------------------------------------------------------------------------
    */

    public function storeCommentReport(Request $request)
    {
        $request->validate([

            'reason' => [
                'required',
                'string',
            ],

            'details' => [
                'nullable',
                'string',
                'max:300',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Get Comment ID From Route
        |--------------------------------------------------------------------------
        |
        | The route is:
        |
        | /forums/comments/{comment}/report
        |
        */

        $comment = $request->route('comment');

        if ($comment instanceof ForumComment) {

            $forumComment = $comment;

        } else {

            $forumComment = ForumComment::findOrFail($comment);

        }

        /*
        |--------------------------------------------------------------------------
        | Prevent Users From Reporting Their Own Comment
        |--------------------------------------------------------------------------
        */

        if ($forumComment->user_id === Auth::id()) {

            abort(403);

        }

        /*
        |--------------------------------------------------------------------------
        | Create Report
        |--------------------------------------------------------------------------
        */

        ForumReport::create([

            'reporter_id' => Auth::id(),

            'forum_post_id' => null,

            'forum_comment_id' => $forumComment->id,

            'reason' => $request->reason,

            'description' => $request->details,

            'status' => 'pending',

            'action_taken' => 'no_action',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Notify Moderators
        |--------------------------------------------------------------------------
        */

        NotificationService::notifyAdmins(

            'Forum Report',

            Auth::user()->memberProfile->fullName()
                .' reported a forum comment.',

            'forum',

            route('admin.forums.moderation')

        );

        return back()->with(

            'success',

            'Comment reported successfully.'

        );
    }
}
