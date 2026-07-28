<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class ForumCommentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Comment
    |--------------------------------------------------------------------------
    */

    public function store(StoreCommentRequest $request, ForumPost $forumPost)
    {
        if ($forumPost->is_locked) {

            abort(403);

        }

        $validated = $request->validated();

        ForumComment::create([

            'forum_post_id' => $forumPost->id,

            'user_id' => Auth::id(),

            'content' => $validated['content'],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Notify Post Owner
        |--------------------------------------------------------------------------
        */

        if ($forumPost->user_id !== Auth::id()) {

            NotificationService::notifyUser(

                $forumPost->user_id,

                'New Comment',

                auth()->user()->memberProfile->fullName().
                ' commented on your discussion "'.
                $forumPost->title.
                '".',

                'forum',

                route('forums.show', $forumPost)

            );

        }

        return back()->with(

            'success',

            'Comment posted successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Reply
    |--------------------------------------------------------------------------
    */

    public function reply(StoreCommentRequest $request, ForumComment $forumComment)
    {
        if ($forumComment->parent_comment_id !== null) {

            return back()->withErrors([

                'reply' => 'Replies cannot have replies.',

            ]);

        }

        if ($forumComment->post->is_locked) {

            abort(403);

        }

        $validated = $request->validated();

        ForumComment::create([

            'forum_post_id' => $forumComment->forum_post_id,

            'user_id' => Auth::id(),

            'parent_comment_id' => $forumComment->id,

            'content' => $validated['content'],

        ]);

        /*
        |--------------------------------------------------------------------------
        | Notify Comment Owner
        |--------------------------------------------------------------------------
        */

        if ($forumComment->user_id !== Auth::id()) {

            NotificationService::notifyUser(

                $forumComment->user_id,

                'New Reply',

                auth()->user()->memberProfile->fullName().
                ' replied to your comment.',

                'forum',

                route('forums.show', $forumComment->forum_post_id)

            );

        }

        return back()->with(

            'success',

            'Reply added successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Comment
    |--------------------------------------------------------------------------
    */

    public function update(StoreCommentRequest $request, ForumComment $forumComment)
    {
        abort_if(

            Auth::id() !== $forumComment->user_id,

            403

        );

        $validated = $request->validated();

        $forumComment->update([

            'content' => $validated['content'],

            'is_edited' => true,

            'edited_at' => now(),

        ]);

        return back()->with(

            'success',

            'Comment updated successfully.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Comment
    |--------------------------------------------------------------------------
    */

    public function destroy(ForumComment $forumComment)
    {
        abort_if(

            Auth::id() !== $forumComment->user_id &&

            ! in_array(

                Auth::user()->role,

                ['admin', 'officer']

            ),

            403

        );

        $forumComment->delete();

        return back()->with(

            'success',

            'Comment deleted successfully.'

        );
    }
}
