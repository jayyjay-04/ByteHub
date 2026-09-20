<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Services\ForumContentFilterService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;

class ForumCommentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Store Comment
    |--------------------------------------------------------------------------
    */

    public function store(
        StoreCommentRequest $request,
        ForumPost $forumPost,
        ForumContentFilterService $contentFilter
    ) {
        if (
            $forumPost->is_locked ||
            $forumPost->moderation_status !== 'visible'
        ) {
            abort(403);
        }

        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Automatic Content Censorship
        |--------------------------------------------------------------------------
        */

        $validated['content'] = $contentFilter->censor(
            $validated['content']
        );

        ForumComment::create([
            'forum_post_id' => $forumPost->id,
            'user_id' => Auth::id(),
            'content' => $validated['content'],
            'moderation_status' => 'visible',
        ]);

        $forumPost->update([
            'last_activity_at' => now(),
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

    public function reply(
        StoreCommentRequest $request,
        ForumComment $forumComment,
        ForumContentFilterService $contentFilter
    ) {
        if ($forumComment->parent_comment_id !== null) {
            return back()->withErrors([
                'reply' => 'Replies cannot have replies.',
            ]);
        }

        if (
            $forumComment->post->is_locked ||
            $forumComment->post->moderation_status !== 'visible' ||
            $forumComment->moderation_status !== 'visible'
        ) {
            abort(403);
        }

        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Automatic Content Censorship
        |--------------------------------------------------------------------------
        */

        $validated['content'] = $contentFilter->censor(
            $validated['content']
        );

        ForumComment::create([
            'forum_post_id' => $forumComment->forum_post_id,
            'user_id' => Auth::id(),
            'parent_comment_id' => $forumComment->id,
            'content' => $validated['content'],
            'moderation_status' => 'visible',
        ]);

        $forumComment->post->update([
            'last_activity_at' => now(),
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
                route('forums.show', $forumComment->post)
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

    public function update(
        StoreCommentRequest $request,
        ForumComment $forumComment,
        ForumContentFilterService $contentFilter
    ) {
        abort_if(
            Auth::id() !== $forumComment->user_id,
            403
        );

        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Automatic Content Censorship
        |--------------------------------------------------------------------------
        */

        $validated['content'] = $contentFilter->censor(
            $validated['content']
        );

        $forumComment->update([
            'content' => $validated['content'],
            'is_edited' => true,
            'edited_at' => now(),
        ]);

        $forumComment->post->update([
            'last_activity_at' => now(),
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
        /*
        |--------------------------------------------------------------------------
        | Delete Permission
        |--------------------------------------------------------------------------
        |
        | Users can delete their own comments.
        | Admin, President and VP Internal can moderate comments.
        |
        */

        $canModerate = Auth::user()->role === 'admin'
            || (
                Auth::user()->role === 'officer'
                && in_array(
                    Auth::user()->officer_position,
                    [
                        'president',
                        'vice_president_internal',
                    ],
                    true
                )
            );

        abort_if(
            Auth::id() !== $forumComment->user_id && ! $canModerate,
            403
        );

        $forumComment->delete();

        return back()->with(
            'success',
            'Comment deleted successfully.'
        );
    }
}
