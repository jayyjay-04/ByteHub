<?php

namespace App\Http\Controllers;

use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumReport;
use Illuminate\Http\Request;

class ForumReportController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Submit Post Report
    |--------------------------------------------------------------------------
    */

    public function store(Request $request, ForumPost $forumPost)
    {
        /*
        |--------------------------------------------------------------------------
        | Make sure the post is still available for reporting
        |--------------------------------------------------------------------------
        */

        if ($forumPost->trashed()) {
            return back()->with(
                'error',
                'This post is no longer available.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Prevent users from reporting their own post
        |--------------------------------------------------------------------------
        */

        if ($forumPost->user_id === auth()->id()) {
            return back()->with(
                'error',
                'You cannot report your own post.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Report
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'in:spam,inappropriate,harassment,hate_speech,false_information,other',
            ],

            'details' => [
                'nullable',
                'string',
                'max:300',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Reports
        |--------------------------------------------------------------------------
        */

        $existingReport = ForumReport::where(
            'reporter_id',
            auth()->id()
        )
            ->where(
                'forum_post_id',
                $forumPost->id
            )
            ->exists();

        if ($existingReport) {
            return back()->with(
                'error',
                'You have already reported this post.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Create Report
        |--------------------------------------------------------------------------
        */

        ForumReport::create([
            'reporter_id' => auth()->id(),
            'forum_post_id' => $forumPost->id,
            'forum_comment_id' => null,
            'reason' => $validated['reason'],
            'description' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Return
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Report submitted successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Comment Report
    |--------------------------------------------------------------------------
    */

    public function storeCommentReport(Request $request, ForumComment $comment)
    {
        /*
        |--------------------------------------------------------------------------
        | Prevent users from reporting their own comment
        |--------------------------------------------------------------------------
        */

        if ($comment->user_id === auth()->id()) {
            return back()->with(
                'error',
                'You cannot report your own comment.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Report
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'reason' => [
                'required',
                'string',
                'in:spam,inappropriate,harassment,hate_speech,false_information,other',
            ],

            'details' => [
                'nullable',
                'string',
                'max:300',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Prevent Duplicate Reports
        |--------------------------------------------------------------------------
        */

        $existingReport = ForumReport::where(
            'reporter_id',
            auth()->id()
        )
            ->where(
                'forum_comment_id',
                $comment->id
            )
            ->exists();

        if ($existingReport) {
            return back()->with(
                'error',
                'You have already reported this comment.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Create Report
        |--------------------------------------------------------------------------
        */

        ForumReport::create([
            'reporter_id' => auth()->id(),
            'forum_post_id' => null,
            'forum_comment_id' => $comment->id,
            'reason' => $validated['reason'],
            'description' => $validated['details'] ?? null,
            'status' => 'pending',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Return
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'success',
            'Comment reported successfully.'
        );
    }
}
